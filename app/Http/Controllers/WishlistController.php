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
     * Display logged-in user's wishlist from database
     */
    public function index()
    {
        $wishlistProductIds = [];
        $products = collect();

        if (Schema::hasTable('wishlists')) {
            $wishlistProductIds = Wishlist::where('user_id', Auth::id())
                ->latest()
                ->pluck('product_id')
                ->toArray();

            if (!empty($wishlistProductIds)) {
                $products = Product::whereIn('id', $wishlistProductIds)
                    ->with(['company', 'category', 'supplier'])
                    ->get()
                    ->sortBy(function ($product) use ($wishlistProductIds) {
                        return array_search($product->id, $wishlistProductIds);
                    })
                    ->values();
            }
        }

        return view('wishlist.index', compact('products', 'wishlistProductIds'));
    }

    /**
     * Toggle product in wishlist (authenticated users only)
     */
    public function toggle(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $productId = (int) $validated['product_id'];
        $product = Product::findOrFail($productId);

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
        Wishlist::where('user_id', Auth::id())
            ->where('product_id', (int) $productId)
            ->delete();

        return back()->with('success', 'Item removed from wishlist.');
    }

    /**
     * Move product from wishlist directly to cart (authenticated users only)
     */
    public function moveToCart(Request $request, $productId)
    {
        $product = Product::findOrFail($productId);

        if ($product->price_on_request || !$product->direct_purchase_enabled) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This product requires a custom quote or enquiry.',
                ], 422);
            }
            return redirect()->route('products.show', $product->slug)
                ->with('info', 'This product requires a custom quote or enquiry.');
        }

        $qty = max(1, (int) $request->input('quantity', 1));
        $unitPrice = $product->getEffectivePriceForQuantity($qty);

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

        $cartCount = CartItem::where('user_id', Auth::id())->whereHas('product')->count();
        $message = "{$product->name} added to your procurement cart.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'product_id' => (int) $product->id,
                'count' => $cartCount,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
