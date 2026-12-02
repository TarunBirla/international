<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use App\Models\Product;
use App\Models\Wishlist;
use App\Models\CartItem;

class WishlistController extends Controller
{
    /**
     * Display user's wishlist (DB when logged in, session when guest)
     */
    public function index()
    {
        if (Auth::check() && Schema::hasTable('wishlists')) {
            $wishlistProductIds = Wishlist::where('user_id', Auth::id())
                ->latest()
                ->pluck('product_id')
                ->toArray();
        } else {
            $wishlistProductIds = array_values(array_unique(array_map('intval', session()->get('wishlist', []))));
        }

        $products = collect();
        if (!empty($wishlistProductIds)) {
            $products = Product::whereIn('id', $wishlistProductIds)
                ->with(['company', 'category', 'supplier'])
                ->get()
                ->sortBy(function ($product) use ($wishlistProductIds) {
                    return array_search($product->id, $wishlistProductIds);
                })
                ->values();
        }

        return view('wishlist.index', compact('products', 'wishlistProductIds'));
    }

    /**
     * Toggle product in wishlist (supports both standard POST & AJAX JSON)
     */
    public function toggle(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $productId = (int) $validated['product_id'];
        $product = Product::findOrFail($productId);
        $added = false;

        if (Auth::check() && Schema::hasTable('wishlists')) {
            $existing = Wishlist::where('user_id', Auth::id())
                ->where('product_id', $productId)
                ->first();

            if ($existing) {
                $existing->delete();
                $added = false;
            } else {
                Wishlist::create([
                    'user_id' => Auth::id(),
                    'product_id' => $productId,
                ]);
                $added = true;
            }

            $count = Wishlist::where('user_id', Auth::id())->count();
        } else {
            $wishlist = array_values(array_unique(array_map('intval', session()->get('wishlist', []))));
            if (in_array($productId, $wishlist, true)) {
                $wishlist = array_values(array_diff($wishlist, [$productId]));
                $added = false;
            } else {
                array_unshift($wishlist, $productId);
                $added = true;
            }
            session()->put('wishlist', $wishlist);
            $count = count($wishlist);
        }

        $message = $added
            ? "{$product->name} added to your wishlist."
            : "{$product->name} removed from your wishlist.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'added' => $added,
                'count' => $count,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Remove a product from wishlist
     */
    public function remove($productId)
    {
        $productId = (int) $productId;

        if (Auth::check() && Schema::hasTable('wishlists')) {
            Wishlist::where('user_id', Auth::id())->where('product_id', $productId)->delete();
        } else {
            $wishlist = array_values(array_unique(array_map('intval', session()->get('wishlist', []))));
            $wishlist = array_values(array_diff($wishlist, [$productId]));
            session()->put('wishlist', $wishlist);
        }

        return back()->with('success', 'Item removed from wishlist.');
    }

    /**
     * Move product from wishlist directly to cart (supports B2C or B2B qty)
     */
    public function moveToCart(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        if ($product->price_on_request || !$product->direct_purchase_enabled) {
            return redirect()->route('products.show', $product->slug)
                ->with('info', 'This product requires a custom quote or enquiry.');
        }

        $qty = max(1, (int) $request->input('quantity', 1));
        $unitPrice = $product->getEffectivePriceForQuantity($qty);

        if (Auth::check()) {
            $existing = CartItem::where('user_id', Auth::id())
                ->where('product_id', $product->id)
                ->first();

            if ($existing) {
                $existing->quantity += $qty;
                $existing->unit_price = $product->getEffectivePriceForQuantity($existing->quantity);
                $existing->save();
            } else {
                CartItem::create([
                    'user_id' => Auth::id(),
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                ]);
            }
        } else {
            $cart = session()->get('cart', []);
            if (isset($cart[$product->id])) {
                $cart[$product->id]['quantity'] += $qty;
                $cart[$product->id]['unit_price'] = $product->getEffectivePriceForQuantity($cart[$product->id]['quantity']);
            } else {
                $cart[$product->id] = [
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unitPrice,
                ];
            }
            session()->put('cart', $cart);
        }

        return redirect()->route('cart.index')->with('success', "{$product->name} added to your procurement cart.");
    }
}
