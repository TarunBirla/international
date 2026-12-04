<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Message;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class MessageController extends Controller
{
    /**
     * Inbox / Conversations list + New Chat contact directory
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $userId = $user->id;

        // Fetch all messages involving the current user ordered newest first
        $allThreads = Message::where('sender_id', $userId)
            ->orWhere('receiver_id', $userId)
            ->orderBy('created_at', 'desc')
            ->get();

        $orderedContactIds = [];
        $lastMessageByContact = [];
        $unreadCountByContact = [];

        foreach ($allThreads as $msg) {
            $otherId = ($msg->sender_id === $userId) ? $msg->receiver_id : $msg->sender_id;
            if ($otherId === $userId) {
                continue;
            }
            if (!isset($lastMessageByContact[$otherId])) {
                $orderedContactIds[] = $otherId;
                $lastMessageByContact[$otherId] = $msg;
            }
            if ($msg->receiver_id === $userId && !$msg->is_read) {
                $unreadCountByContact[$otherId] = ($unreadCountByContact[$otherId] ?? 0) + 1;
            }
        }

        $contactsMap = User::whereIn('id', $orderedContactIds)
            ->with('company')
            ->get()
            ->keyBy('id');

        $contacts = collect($orderedContactIds)
            ->map(function ($id) use ($contactsMap, $lastMessageByContact, $unreadCountByContact) {
                $contact = $contactsMap->get($id);
                if (!$contact) {
                    return null;
                }
                $contact->setAttribute('last_message', $lastMessageByContact[$id] ?? null);
                $contact->setAttribute('unread_count', $unreadCountByContact[$id] ?? 0);
                return $contact;
            })
            ->filter()
            ->values();

        // Build "Start New Chat" directory based on user role
        $availableQuery = User::where('id', '!=', $userId)
            ->whereNotIn('id', $orderedContactIds)
            ->where('status', 'active')
            ->with('company');

        if ($user->isBuyer()) {
            $availableQuery->whereIn('role', ['supplier', 'super_admin', 'admin']);
        } elseif ($user->isSupplier()) {
            $availableQuery->whereIn('role', ['buyer', 'super_admin', 'admin']);
        }

        $availableContacts = $availableQuery
            ->orderByRaw("CASE WHEN role IN ('super_admin','admin') THEN 0 ELSE 1 END")
            ->orderBy('name')
            ->get();

        // Determine active conversation
        $requestedUserId = $request->query('user_id');
        $activeContact = null;

        if ($requestedUserId && (int) $requestedUserId !== $userId) {
            $activeContact = User::with('company')->find($requestedUserId);
            // If requested user isn't already in contacts, show them in active chat cleanly
            if ($activeContact && !$contacts->contains('id', $activeContact->id)) {
                $availableContacts = $availableContacts->reject(fn ($u) => $u->id === $activeContact->id)->values();
            }
        } elseif ($contacts->isNotEmpty() && !$request->boolean('browse')) {
            $activeContact = $contacts->first();
        }

        $activeContactId = $activeContact?->id;

        // Optional product or order context when starting a chat
        $contextProduct = $request->filled('product_id')
            ? Product::find($request->query('product_id'))
            : null;
        $contextOrder = $request->filled('order_id')
            ? Order::find($request->query('order_id'))
            : null;

        $messages = collect();
        if ($activeContact) {
            $messages = Message::where(function ($q) use ($userId, $activeContactId) {
                $q->where('sender_id', $userId)->where('receiver_id', $activeContactId);
            })->orWhere(function ($q) use ($userId, $activeContactId) {
                $q->where('sender_id', $activeContactId)->where('receiver_id', $userId);
            })->orderBy('created_at', 'asc')->get();

            // Mark received messages in this thread as read
            Message::where('sender_id', $activeContactId)
                ->where('receiver_id', $userId)
                ->where('is_read', false)
                ->update(['is_read' => true, 'read_at' => now()]);

            // Clear unread badge on active contact in the list
            $contacts->each(function ($c) use ($activeContactId) {
                if ($c->id === $activeContactId) {
                    $c->setAttribute('unread_count', 0);
                }
            });
        }

        return view('messages.index', compact(
            'contacts',
            'availableContacts',
            'activeContact',
            'messages',
            'contextProduct',
            'contextOrder'
        ));
    }

    /**
     * Send Message
     */
    public function send(Request $request)
    {
        $validated = $request->validate([
            'receiver_id' => 'required|exists:users,id|different:' . Auth::id(),
            'message' => 'required|string|max:5000',
            'enquiry_id' => 'nullable|exists:enquiries,id',
            'rfq_id' => 'nullable|exists:rfqs,id',
            'order_id' => 'nullable|exists:orders,id',
        ]);

        Message::create([
            'sender_id' => Auth::id(),
            'receiver_id' => $validated['receiver_id'],
            'enquiry_id' => $validated['enquiry_id'] ?? null,
            'rfq_id' => $validated['rfq_id'] ?? null,
            'order_id' => $validated['order_id'] ?? null,
            'message' => trim($validated['message']),
            'is_read' => false,
        ]);

        return redirect()
            ->route('messages.index', ['user_id' => $validated['receiver_id']])
            ->with('success', 'Message sent.');
    }
}
