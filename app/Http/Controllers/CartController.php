<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\CartItem;

class CartController extends Controller
{
    public function index(Request $request)
    {
        $cartItems = $this->getCartItems($request);

        $subtotal = 0;
        $totalWeight = 0;
        $deliveryTotal = 0;
        $suppliersCount = [];

        foreach ($cartItems as $item) {
            $unitPrice = $item->product->getEffectivePriceForQuantity($item->quantity);
            $delivery = $item->product->calculateDeliveryCharges((int) $item->quantity);
            $subtotal += $unitPrice * $item->quantity;
            $deliveryTotal += $delivery['buyer_delivery_charge'];
            $totalWeight += ($item->product->weight_kg ?? 1) * $item->quantity;
            $suppliersCount[$item->product->supplier_id] = true;
        }

        // Delivery charges fixed by Super Admin (Free when supplier policy matches)
        $estimatedShipping = round($deliveryTotal, 2);
        $estimatedDuty = 0;
        $estimatedVat = 0;
        $estimatedTotal = round($subtotal + $estimatedShipping, 2);

        return view('cart.index', compact(
            'cartItems',
            'subtotal',
            'deliveryTotal',
            'totalWeight',
            'suppliersCount',
            'estimatedShipping',
            'estimatedDuty',
            'estimatedVat',
            'estimatedTotal'
        ));
    }

    public function add(Request $request)
    {
        $validated = $request->validate([
            'product_id' => 'required|exists:products,id',
            'quantity' => 'required|integer|min:1',
        ]);

        $product = Product::findOrFail($validated['product_id']);

        if ($product->price_on_request || !$product->direct_purchase_enabled) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This product requires a quotation or enquiry and cannot be added directly to cart.',
                ], 422);
            }
            return back()->with('error', 'This product requires a quotation or enquiry and cannot be added directly to cart.');
        }

        $qty = max(1, (int) $validated['quantity']);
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

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $qty = max(1, (int) $validated['quantity']);

        $cartItem = CartItem::where('user_id', Auth::id())->where('id', $id)->with('product')->firstOrFail();
        $cartItem->quantity = $qty;
        $cartItem->unit_price = $cartItem->product->getEffectivePriceForQuantity($cartItem->quantity);
        $cartItem->save();

        return back()->with('success', 'Cart updated successfully.');
    }

    public function remove(Request $request, $id)
    {
        CartItem::where('user_id', Auth::id())->where('id', $id)->delete();

        return back()->with('success', 'Item removed from cart.');
    }

    protected function getCartItems(Request $request)
    {
        return CartItem::where('user_id', Auth::id())
            ->whereHas('product')
            ->with(['product.company', 'product.supplier'])
            ->get();
    }
}
