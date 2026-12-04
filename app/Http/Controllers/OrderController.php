<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\CartItem;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Shipment;
use App\Models\CustomsClearance;
use App\Models\TrackingUpdate;
use App\Models\User;
use Illuminate\Support\Str;

class OrderController extends Controller
{
    /**
     * Show Checkout Form
     */
    public function checkout(Request $request)
    {
        $cartItems = CartItem::where('user_id', Auth::id())
            ->whereHas('product')
            ->with(['product.company', 'product.supplier'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('cart.index')->with('error', 'Your procurement cart is empty.');
        }

        $subtotal = 0;
        $totalWeight = 0;
        $deliveryTotal = 0;
        $suppliers = [];
        $checkoutItemsJson = [];

        foreach ($cartItems as $item) {
            $unitPrice = $item->product->getEffectivePriceForQuantity($item->quantity);
            $lineTotal = $unitPrice * $item->quantity;
            $weight = (float) ($item->product->weight_kg ?? 1) * $item->quantity;
            $delivery = $item->product->calculateDeliveryCharges((int) $item->quantity);
            $subtotal += $lineTotal;
            $deliveryTotal += $delivery['buyer_delivery_charge'];
            $totalWeight += $weight;
            $suppliers[$item->product->supplier_id] = $item->product->supplier;

            $checkoutItemsJson[] = [
                'id' => (int) $item->id,
                'supplier_id' => (int) $item->product->supplier_id,
                'line_total' => round($lineTotal, 2),
                'delivery_charge' => round($delivery['buyer_delivery_charge'], 2),
                'fixed_delivery_charge' => round($delivery['fixed_charge'], 2),
                'is_free_delivery' => (bool) $delivery['is_free_for_buyer'],
                'weight' => round($weight, 2),
            ];
        }

        // Optional pre-selected subset passed from Cart (?selected=1,2,3)
        $preselectedIds = $cartItems->pluck('id')->map(fn ($id) => (int) $id)->values()->toArray();
        if ($request->filled('selected')) {
            $requested = array_filter(array_map('intval', explode(',', (string) $request->query('selected'))));
            $validRequested = array_values(array_intersect($preselectedIds, $requested));
            if (!empty($validRequested)) {
                $preselectedIds = $validRequested;
            }
        }

        $shipping = round($deliveryTotal, 2);
        $duty = 0;
        $vat = 0;
        $total = round($subtotal + $shipping, 2);

        $user = Auth::user();

        return view('orders.checkout', compact(
            'cartItems',
            'subtotal',
            'totalWeight',
            'suppliers',
            'shipping',
            'duty',
            'vat',
            'total',
            'user',
            'checkoutItemsJson',
            'preselectedIds'
        ));
    }

    /**
     * Process Checkout & Multi-Supplier Split Order Generation (Supports Selective Items)
     */
    public function processCheckout(Request $request)
    {
        $validated = $request->validate([
            'recipient_name' => 'required|string|max:255',
            'company_name' => 'required|string|max:255',
            'address_line_1' => 'required|string|max:255',
            'address_line_2' => 'nullable|string|max:255',
            'city' => 'required|string|max:100',
            'postal_code' => 'required|string|max:50',
            'country' => 'required|string|max:100',
            'contact_phone' => 'required|string|max:50',
            'payment_method' => 'required|in:stripe,bank_transfer,letter_of_credit',
            'notes' => 'nullable|string',
            'selected_items' => 'required|array|min:1',
            'selected_items.*' => 'integer',
        ], [
            'selected_items.required' => 'Please select at least 1 product to place your order.',
            'selected_items.min' => 'Please select at least 1 product to place your order.',
        ]);

        $selectedIds = array_map('intval', $validated['selected_items']);

        $cartItems = CartItem::where('user_id', Auth::id())
            ->whereIn('id', $selectedIds)
            ->whereHas('product')
            ->with(['product.company', 'product.supplier'])
            ->get();

        if ($cartItems->isEmpty()) {
            return redirect()->route('checkout')->with('error', 'No valid selected products found in your cart.');
        }

        $subtotal = 0;
        $totalWeight = 0;
        $buyerDeliveryTotal = 0;
        $supplierGroups = [];

        foreach ($cartItems as $item) {
            $unitPrice = $item->product->getEffectivePriceForQuantity($item->quantity);
            $lineSubtotal = round($unitPrice * $item->quantity, 2);
            $delivery = $item->product->calculateDeliveryCharges((int) $item->quantity);

            $subtotal += $lineSubtotal;
            $buyerDeliveryTotal += $delivery['buyer_delivery_charge'];
            $totalWeight += ($item->product->weight_kg ?? 1) * $item->quantity;

            $supplierGroups[$item->product->supplier_id][] = [
                'item' => $item,
                'unit_price' => $unitPrice,
                'subtotal' => $lineSubtotal,
                'delivery' => $delivery,
            ];
        }

        $shipping = round($buyerDeliveryTotal, 2);
        $duty = 0;
        $vat = 0;
        $total = round($subtotal + $shipping, 2);

        $orderNumber = 'ORD-' . date('Y') . '-' . rand(1000, 9999);

        // 1. Create Parent Order
        $order = Order::create([
            'order_number' => $orderNumber,
            'buyer_id' => Auth::id(),
            'subtotal_amount' => round($subtotal, 2),
            'shipping_amount' => $shipping,
            'customs_duty_amount' => $duty,
            'vat_amount' => $vat,
            'discount_amount' => 0.00,
            'total_amount' => $total,
            'currency' => 'GBP',
            'payment_status' => 'paid', // Simulated instant checkout for smooth testing
            'payment_method' => $validated['payment_method'],
            'payment_reference' => 'TXN-' . strtoupper(Str::random(12)),
            'order_status' => 'payment_confirmed',
            'shipping_address' => $validated,
            'destination_country' => $validated['country'],
            'tracking_number' => 'PRL-UK-' . date('Y') . '-' . rand(1000, 9999),
            'notes' => $validated['notes'] ?? null,
        ]);

        // 2. Create Split Purchase Orders for each supplier
        foreach ($supplierGroups as $supplierId => $groupItems) {
            $supplier = User::find($supplierId);
            $countryCode = strtoupper(substr($supplier->country ?? 'GLB', 0, 3));
            $poNumber = 'PO-' . rand(1000, 9999) . '-' . $countryCode;

            foreach ($groupItems as $g) {
                $delivery = $g['delivery'];
                OrderItem::create([
                    'order_id' => $order->id,
                    'purchase_order_number' => $poNumber,
                    'supplier_id' => $supplierId,
                    'product_id' => $g['item']->product_id,
                    'product_name' => $g['item']->product->name,
                    'sku' => $g['item']->product->sku,
                    'hs_code' => $g['item']->product->hs_code,
                    'unit_price' => $g['unit_price'],
                    'quantity' => $g['item']->quantity,
                    'unit' => $g['item']->product->unit,
                    'subtotal' => $g['subtotal'],
                    'supplier_shipping_share' => $delivery['buyer_delivery_charge'],
                    'product_delivery_charge' => $delivery['fixed_charge'],
                    'buyer_delivery_charge' => $delivery['buyer_delivery_charge'],
                    'supplier_delivery_charge' => $delivery['supplier_delivery_charge'],
                    'delivery_payer' => $delivery['delivery_payer'],
                    'supplier_status' => 'accepted',
                ]);
            }
        }

        // 3. Create Shipment Booking with Logistics
        $logisticsUser = User::where('role', 'logistics_partner')->first();
        $shipment = Shipment::create([
            'shipment_number' => 'SHP-' . date('Y') . '-' . rand(1000, 9999),
            'order_id' => $order->id,
            'logistics_partner_id' => $logisticsUser->id ?? null,
            'carrier_name' => $totalWeight > 500 ? 'Consolidated Sea Freight (LCL)' : 'DHL Express / Air Freight',
            'shipment_type' => $totalWeight > 500 ? 'sea_lcl' : 'air_freight',
            'tracking_number' => 'TRK-' . strtoupper(Str::random(10)),
            'origin_country' => 'Multiple Origins (India, China, Europe)',
            'destination_country' => $validated['country'],
            'destination_port_city' => 'Port of Felixstowe / London Gateway',
            'total_weight_kg' => $totalWeight,
            'packages_count' => count($cartItems),
            'estimated_dispatch_date' => now()->addDays(5),
            'estimated_delivery_date' => now()->addDays(20),
            'current_location' => 'Order Confirmed - Production Queue',
            'status' => 'booked',
        ]);

        // 4. Create Customs Clearance Request (Junaid's Company)
        $customsUser = User::where('role', 'customs_partner')->first();
        CustomsClearance::create([
            'clearance_reference' => 'CUS-UK-' . date('Y') . '-' . rand(1000, 9999),
            'order_id' => $order->id,
            'shipment_id' => $shipment->id,
            'customs_partner_id' => $customsUser->id ?? null,
            'port_of_entry' => 'Port of Felixstowe',
            'country_of_origin' => 'Multiple (India / China / EU)',
            'hs_codes' => '8479.89.97, 8501.52.20',
            'declared_cif_value' => $subtotal + $shipping,
            'applicable_duty_rate' => 2.50,
            'duty_payable_amount' => $duty,
            'vat_rate' => 20.00,
            'vat_payable_amount' => $vat,
            'clearance_service_fee' => 120.00,
            'total_customs_charges' => $duty + $vat + 120.00,
            'currency' => 'GBP',
            'status' => 'declaration_filed',
            'partner_notes' => 'Commercial invoices queued for HMRC CDS declaration.',
        ]);

        // 5. Initial Tracking Timeline updates
        TrackingUpdate::create([
            'order_id' => $order->id,
            'shipment_id' => $shipment->id,
            'stage' => 'order_placed',
            'title' => 'Purchase Order Placed',
            'description' => "Order {$orderNumber} successfully received and verified.",
            'location' => 'Perlcon International Portal',
            'updated_by_user_id' => Auth::id(),
            'occurred_at' => now(),
        ]);

        TrackingUpdate::create([
            'order_id' => $order->id,
            'shipment_id' => $shipment->id,
            'stage' => 'payment_confirmed',
            'title' => 'Trade Assurance Escrow Payment Confirmed',
            'description' => 'Payment secured in Perlcon trade assurance escrow account.',
            'location' => 'London, UK Payment Hub',
            'updated_by_user_id' => Auth::id(),
            'occurred_at' => now()->addMinutes(2),
        ]);

        // 6. Remove ONLY the ordered items from user's cart (unselected items remain saved!)
        CartItem::where('user_id', Auth::id())
            ->whereIn('id', $cartItems->pluck('id'))
            ->delete();

        return redirect()->route('orders.show', $order->id)->with('success', "Order {$orderNumber} confirmed! Multi-supplier purchase orders and shipment tracking have been initiated.");
    }

    /**
     * Show Order Details with 14-Stage Tracking Stepper
     */
    public function show($id)
    {
        $order = Order::with([
            'buyer.company',
            'quotation',
            'orderItems.supplier.company',
            'orderItems.product',
            'shipments.logisticsPartner',
            'customsClearances.customsPartner',
            'trackingUpdates'
        ])->findOrFail($id);

        $user = Auth::user();

        // Permission check
        if ($user->isBuyer() && $order->buyer_id !== $user->id) {
            abort(403);
        }

        // 14 stages list
        $allStages = [
            'order_placed' => ['label' => 'Order Placed', 'icon' => 'fa-receipt'],
            'payment_confirmed' => ['label' => 'Payment Confirmed', 'icon' => 'fa-credit-card'],
            'supplier_confirmed' => ['label' => 'Supplier Confirmed', 'icon' => 'fa-building-circle-check'],
            'processing' => ['label' => 'In Production & QC', 'icon' => 'fa-gears'],
            'ready_for_dispatch' => ['label' => 'Ready for Dispatch', 'icon' => 'fa-boxes-packing'],
            'dispatched' => ['label' => 'Dispatched from Factory', 'icon' => 'fa-truck-arrow-right'],
            'in_transit' => ['label' => 'International Transit', 'icon' => 'fa-plane-departure'],
            'customs_pending' => ['label' => 'Customs Pending', 'icon' => 'fa-file-shield'],
            'customs_cleared' => ['label' => 'Customs Cleared', 'icon' => 'fa-shield-halved'],
            'arrived_in_uk' => ['label' => 'Arrived in UK', 'icon' => 'fa-location-dot'],
            'out_for_delivery' => ['label' => 'Out for UK Delivery', 'icon' => 'fa-truck-fast'],
            'delivered' => ['label' => 'Delivered to Buyer', 'icon' => 'fa-box-open'],
        ];

        return view('orders.show', compact('order', 'allStages'));
    }

    /**
     * Advance order status (For Admin, Supplier, Logistics, or Customs)
     */
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);
        $user = Auth::user();

        if ($user->isBuyer()) {
            abort(403, 'Buyers cannot update internal tracking status.');
        }

        $allStages = [
            'order_placed' => 'Order Placed',
            'payment_confirmed' => 'Payment Confirmed',
            'supplier_confirmed' => 'Supplier Confirmed',
            'processing' => 'In Production & QC',
            'ready_for_dispatch' => 'Ready for Dispatch',
            'dispatched' => 'Dispatched from Factory',
            'in_transit' => 'International Transit',
            'customs_pending' => 'Customs Pending',
            'customs_cleared' => 'Customs Cleared',
            'arrived_in_uk' => 'Arrived in UK',
            'out_for_delivery' => 'Out for UK Delivery',
            'delivered' => 'Delivered to Buyer',
        ];

        $validated = $request->validate([
            'stage' => 'required|string',
            'title' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'location' => 'nullable|string|max:255',
        ]);

        $stageLabel = $allStages[$validated['stage']] ?? ucwords(str_replace('_', ' ', $validated['stage']));
        $title = !empty($validated['title']) ? $validated['title'] : $stageLabel;

        $order->update(['order_status' => $validated['stage']]);

        TrackingUpdate::create([
            'order_id' => $order->id,
            'shipment_id' => $order->shipments->first()->id ?? null,
            'stage' => $validated['stage'],
            'title' => $title,
            'description' => $validated['description'] ?? "Milestone reached: {$stageLabel}",
            'location' => $validated['location'] ?? 'International Transit Hub',
            'updated_by_user_id' => $user->id,
            'occurred_at' => now(),
        ]);

        return back()->with('success', "Order tracking milestone updated to \"{$stageLabel}\".");
    }
}
