@extends(auth()->check() ? auth()->user()->getDashboardLayout() : 'layouts.app')

@section('title', 'Messages & Trade Chat — Mart')
@section('header_title', 'Messages & Communications')
@section('header_subtitle', 'Direct chat between Buyers, Suppliers, and Support Admin')

@section('content')
@if(!auth()->check())
<div class="bg-slate-50 border-b border-slate-200 py-6 mb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-2xl font-black text-slate-900 tracking-tight">Messages & Trade Communications</h1>
        <p class="text-slate-600 text-xs sm:text-sm mt-1">Direct communication channel between international buyers and manufacturers.</p>
    </div>
</div>
@endif

<div class="{{ auth()->check() ? 'space-y-4' : 'max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6' }}"
     x-data="{
        search: '',
        showNewContacts: {{ ($contacts->isEmpty() && !$activeContact) ? 'true' : 'false' }},
        matches(text) {
            if (!this.search.trim()) return true;
            return text.toLowerCase().includes(this.search.trim().toLowerCase());
        }
     }">

    <!-- Info Bar explaining who you can chat with -->
    <div class="bg-blue-50/70 border border-blue-200 rounded-2xl px-4 py-3 flex flex-col sm:flex-row sm:items-center justify-between gap-2 text-xs text-blue-950">
        <div class="flex items-center space-x-2">
            <i class="fa-solid fa-circle-info text-brand-700"></i>
            <span>
                @if(auth()->user()->isBuyer())
                    You can chat directly with any <strong>Supplier / Manufacturer</strong> or <strong>Super Admin</strong> about products, quotes, or orders.
                @elseif(auth()->user()->isSupplier())
                    You can chat with <strong>Buyers</strong> (from enquiries, orders, or directory) and <strong>Super Admin</strong> here.
                @else
                    Admin Messaging Console: Communicate with any <strong>Buyer</strong>, <strong>Supplier</strong>, or <strong>Logistics/Customs Partner</strong>.
                @endif
            </span>
        </div>
        @if($availableContacts->isNotEmpty())
            <button type="button"
                    @click="showNewContacts = !showNewContacts"
                    class="self-start sm:self-auto px-3 py-1.5 rounded-xl bg-brand-700 hover:bg-brand-800 text-white font-bold text-[11px] transition flex items-center space-x-1.5 flex-shrink-0 cursor-pointer">
                <i class="fa-solid fa-plus"></i>
                <span x-text="showNewContacts ? 'Hide Directory' : 'Start New Chat ({{ $availableContacts->count() }})'"></span>
            </button>
        @endif
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden grid grid-cols-1 md:grid-cols-12 min-h-[580px]">

        <!-- Left Contacts Sidebar (4 Cols) -->
        <div class="md:col-span-4 border-r border-slate-200 flex flex-col {{ ($activeContact && request()->filled('user_id')) ? 'hidden md:flex' : 'flex' }}">
            <div class="p-4 border-b border-slate-100 space-y-2.5">
                <div class="flex items-center justify-between">
                    <h2 class="text-xs font-extrabold text-slate-500 uppercase tracking-wider">Conversations ({{ $contacts->count() }})</h2>
                    @if($availableContacts->isNotEmpty())
                        <button type="button" @click="showNewContacts = !showNewContacts" class="text-[11px] font-bold text-brand-700 hover:underline cursor-pointer">
                            <span x-text="showNewContacts ? 'Active Chats' : '+ New Chat'"></span>
                        </button>
                    @endif
                </div>
                <div class="relative">
                    <input type="text" x-model="search" placeholder="Search name, company, role..." class="w-full pl-8 pr-3 py-2 rounded-xl bg-slate-50 border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    <i class="fa-solid fa-magnifying-glass absolute left-2.5 top-2.5 text-slate-400 text-xs"></i>
                </div>
            </div>

            <div class="flex-1 overflow-y-auto max-h-[500px] divide-y divide-slate-100">
                <!-- Selected New Contact (if opened via ?user_id= before first message sent) -->
                @if($activeContact && !$contacts->contains('id', $activeContact->id))
                    <a href="{{ route('messages.index', ['user_id' => $activeContact->id]) }}"
                       class="block p-4 bg-brand-50/70 border-l-4 border-brand-700 transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-full bg-brand-700 text-white font-bold flex items-center justify-center text-xs flex-shrink-0">
                                {{ strtoupper(substr($activeContact->name, 0, 1)) }}
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-center mb-0.5">
                                    <strong class="text-xs font-bold text-slate-900 truncate">{{ $activeContact->name }}</strong>
                                    <span class="px-1.5 py-0.5 rounded bg-brand-100 text-brand-800 text-[9px] font-extrabold uppercase">New</span>
                                </div>
                                <p class="text-[11px] text-slate-600 truncate">{{ $activeContact->company->company_name ?? ucfirst(str_replace('_', ' ', $activeContact->role)) }}</p>
                            </div>
                        </div>
                    </a>
                @endif

                <!-- Active Conversations -->
                @foreach($contacts as $contact)
                    @php
                        $roleLabel = ucwords(str_replace('_', ' ', $contact->role));
                        $searchText = $contact->name . ' ' . ($contact->company->company_name ?? '') . ' ' . $roleLabel . ' ' . ($contact->country ?? '');
                    @endphp
                    <a href="{{ route('messages.index', ['user_id' => $contact->id]) }}"
                       x-show="matches(@js($searchText))"
                       class="block p-4 hover:bg-slate-50 transition {{ ($activeContact && $activeContact->id === $contact->id) ? 'bg-brand-50/60 border-l-4 border-brand-700' : '' }}">
                        <div class="flex items-center space-x-3">
                            <div class="relative w-10 h-10 rounded-full {{ $contact->role === 'supplier' ? 'bg-emerald-100 text-emerald-700' : ($contact->role === 'buyer' ? 'bg-sky-100 text-sky-700' : 'bg-purple-100 text-purple-700') }} font-bold flex items-center justify-center text-xs flex-shrink-0">
                                {{ strtoupper(substr($contact->name, 0, 1)) }}
                                @if(($contact->unread_count ?? 0) > 0)
                                    <span class="absolute -top-1 -right-1 w-4 h-4 rounded-full bg-rose-600 text-white text-[9px] font-black flex items-center justify-center">{{ $contact->unread_count }}</span>
                                @endif
                            </div>
                            <div class="flex-1 min-w-0">
                                <div class="flex justify-between items-baseline mb-0.5 gap-1">
                                    <strong class="text-xs font-bold text-slate-900 truncate">{{ $contact->name }}</strong>
                                    <span class="text-[9px] px-1.5 py-0.5 rounded bg-slate-100 text-slate-600 font-bold uppercase flex-shrink-0">{{ $roleLabel }}</span>
                                </div>
                                <p class="text-[11px] text-slate-500 truncate">{{ $contact->company->company_name ?? $contact->country }}</p>
                                @if($contact->last_message)
                                    <p class="text-[10px] {{ ($contact->unread_count ?? 0) > 0 ? 'font-bold text-slate-800' : 'text-slate-400' }} truncate mt-0.5">
                                        {{ $contact->last_message->sender_id === Auth::id() ? 'You: ' : '' }}{{ \Illuminate\Support\Str::limit($contact->last_message->message, 45) }}
                                    </p>
                                @endif
                            </div>
                        </div>
                    </a>
                @endforeach

                @if($contacts->isEmpty() && !$activeContact)
                    <div class="p-5 text-center bg-slate-50/70">
                        <p class="text-xs font-bold text-slate-700">No conversations started yet</p>
                        <p class="text-[11px] text-slate-500 mt-1">Select any contact below to start chatting directly.</p>
                    </div>
                @endif

                <!-- Start New Chat Contact Directory -->
                @if($availableContacts->isNotEmpty())
                    <div x-show="showNewContacts || search.trim().length > 0" class="bg-slate-50/70">
                        <div class="px-4 py-2 bg-slate-100 border-y border-slate-200 text-[10px] font-extrabold text-slate-500 uppercase tracking-wider">
                            Start New Chat ({{ $availableContacts->count() }} Available)
                        </div>
                        @foreach($availableContacts as $avail)
                            @php
                                $availRole = ucwords(str_replace('_', ' ', $avail->role));
                                $availSearch = $avail->name . ' ' . ($avail->company->company_name ?? '') . ' ' . $availRole . ' ' . ($avail->country ?? '');
                            @endphp
                            <a href="{{ route('messages.index', ['user_id' => $avail->id]) }}"
                               x-show="matches(@js($availSearch))"
                               class="flex items-center space-x-3 p-3.5 border-b border-slate-100 hover:bg-white transition">
                                <div class="w-9 h-9 rounded-full {{ $avail->role === 'supplier' ? 'bg-emerald-100 text-emerald-700' : ($avail->role === 'buyer' ? 'bg-sky-100 text-sky-700' : 'bg-purple-100 text-purple-700') }} font-bold flex items-center justify-center text-xs flex-shrink-0">
                                    {{ strtoupper(substr($avail->name, 0, 1)) }}
                                </div>
                                <div class="flex-1 min-w-0">
                                    <div class="flex items-center justify-between gap-1">
                                        <strong class="text-xs font-bold text-slate-900 truncate">{{ $avail->name }}</strong>
                                        <span class="text-[9px] px-1.5 py-0.5 rounded bg-white border border-slate-200 text-slate-600 font-bold uppercase flex-shrink-0">{{ $availRole }}</span>
                                    </div>
                                    <p class="text-[10px] text-slate-500 truncate">{{ $avail->company->company_name ?? ($avail->country ?? 'Marketplace User') }}</p>
                                </div>
                                <i class="fa-solid fa-comment-medical text-brand-600 text-xs flex-shrink-0"></i>
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Right Chat Window (8 Cols) -->
        <div class="md:col-span-8 flex flex-col bg-slate-50/50 {{ (!$activeContact && request()->filled('user_id') === false && $contacts->isNotEmpty()) ? 'hidden md:flex' : 'flex' }}">
            @if($activeContact)
                <!-- Chat Header -->
                <div class="p-4 bg-white border-b border-slate-200 flex items-center justify-between gap-3">
                    <div class="flex items-center space-x-3 min-w-0">
                        <a href="{{ route('messages.index', ['browse' => 1]) }}" class="md:hidden p-2 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 text-xs">
                            <i class="fa-solid fa-arrow-left"></i>
                        </a>
                        <div class="w-10 h-10 rounded-full bg-brand-700 text-white font-bold flex items-center justify-center text-xs flex-shrink-0">
                            {{ strtoupper(substr($activeContact->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0">
                            <div class="flex items-center space-x-2">
                                <strong class="text-sm font-extrabold text-slate-900 truncate">{{ $activeContact->name }}</strong>
                                <span class="px-2 py-0.5 rounded text-[9px] font-extrabold uppercase {{ $activeContact->role === 'supplier' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : ($activeContact->role === 'buyer' ? 'bg-sky-50 text-sky-700 border border-sky-200' : 'bg-purple-50 text-purple-700 border border-purple-200') }}">
                                    {{ ucwords(str_replace('_', ' ', $activeContact->role)) }}
                                </span>
                            </div>
                            <span class="text-xs text-slate-500 truncate block">
                                {{ $activeContact->company->company_name ?? 'Perlcon Member' }}
                                @if($activeContact->country) • {{ $activeContact->country }} @endif
                            </span>
                        </div>
                    </div>
                    <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200 flex-shrink-0">
                        Direct Chat
                    </span>
                </div>

                @if(isset($contextProduct) && $contextProduct)
                    <div class="px-4 py-2.5 bg-blue-50 border-b border-blue-100 flex items-center justify-between text-xs text-blue-900">
                        <span>Product Reference: <strong>{{ $contextProduct->name }}</strong></span>
                        <a href="{{ route('products.show', $contextProduct->slug) }}" class="font-bold text-brand-700 hover:underline">View Product &rarr;</a>
                    </div>
                @endif

                @if(isset($contextOrder) && $contextOrder)
                    <div class="px-4 py-2.5 bg-amber-50 border-b border-amber-100 flex items-center justify-between text-xs text-amber-900">
                        <span>Order Reference: <strong class="font-mono">#{{ $contextOrder->order_number }}</strong></span>
                        <a href="{{ route('orders.show', $contextOrder->id) }}" class="font-bold text-amber-800 hover:underline">View Order &rarr;</a>
                    </div>
                @endif

                <!-- Messages Bubbles Body -->
                <div id="chatMessagesBody" class="flex-1 p-5 sm:p-6 overflow-y-auto space-y-4 max-h-[420px]">
                    @if($messages->isEmpty())
                        <div class="h-full flex flex-col items-center justify-center text-center py-12 text-slate-400">
                            <div class="w-14 h-14 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-brand-700 text-xl mb-3 shadow-sm">
                                <i class="fa-solid fa-paper-plane"></i>
                            </div>
                            <p class="text-xs font-bold text-slate-700">Start chatting with {{ $activeContact->name }}</p>
                            <p class="text-[11px] text-slate-500 mt-1 max-w-sm">Send your first message below to discuss product specs, delivery charges, pricing, or order status.</p>
                        </div>
                    @else
                        @foreach($messages as $msg)
                            @php $isMe = ($msg->sender_id === Auth::id()); @endphp
                            <div class="flex {{ $isMe ? 'justify-end' : 'justify-start' }}">
                                <div class="max-w-md {{ $isMe ? 'bg-brand-700 text-white rounded-2xl rounded-tr-none' : 'bg-white text-slate-800 rounded-2xl rounded-tl-none border border-slate-200 shadow-sm' }} p-3.5 text-xs">
                                    <p class="leading-relaxed whitespace-pre-line">{{ $msg->message }}</p>
                                    <span class="text-[9px] {{ $isMe ? 'text-blue-200' : 'text-slate-400' }} block text-right mt-1.5 font-mono">
                                        {{ $msg->created_at->format('d M, H:i') }}
                                        @if($isMe && $msg->is_read) &check;&check; @endif
                                    </span>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>

                <!-- Message Reply Box Form -->
                <div class="p-4 bg-white border-t border-slate-200">
                    <form action="{{ route('messages.send') }}" method="POST" class="flex gap-2">
                        @csrf
                        <input type="hidden" name="receiver_id" value="{{ $activeContact->id }}">
                        @if(isset($contextOrder) && $contextOrder)
                            <input type="hidden" name="order_id" value="{{ $contextOrder->id }}">
                        @endif
                        <input type="text"
                               name="message"
                               required
                               value="{{ (isset($contextProduct) && $contextProduct && $messages->isEmpty()) ? 'Hi, I have a question regarding ' . $contextProduct->name . ' (' . ($contextProduct->sku ?? 'product') . ').' : '' }}"
                               placeholder="Type your message to {{ $activeContact->name }}..."
                               class="flex-1 px-4 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        <button type="submit" class="px-5 sm:px-6 py-2.5 bg-brand-700 hover:bg-brand-800 text-white font-bold rounded-xl text-xs transition shadow-sm flex items-center space-x-1.5 cursor-pointer">
                            <i class="fa-solid fa-paper-plane"></i>
                            <span>Send</span>
                        </button>
                    </form>
                </div>
            @else
                <div class="flex-1 flex flex-col items-center justify-center p-8 text-center text-slate-400">
                    <div class="w-16 h-16 rounded-2xl bg-white border border-slate-200 flex items-center justify-center text-brand-700 text-2xl mb-4 shadow-sm">
                        <i class="fa-solid fa-comments"></i>
                    </div>
                    <h3 class="text-sm font-extrabold text-slate-800 mb-1">Select a Contact to Message</h3>
                    <p class="text-xs text-slate-500 max-w-sm">Choose an existing conversation on the left or click <strong>Start New Chat</strong> to message a supplier, buyer, or admin directly.</p>
                </div>
            @endif
        </div>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var box = document.getElementById('chatMessagesBody');
    if (box) {
        box.scrollTop = box.scrollHeight;
    }
});
</script>
@endsection
