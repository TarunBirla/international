<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Models\Category;
use App\Models\Enquiry;
use App\Models\Quotation;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Company;
use App\Models\SubscriptionPlan;
use App\Models\SupplierSubscription;
use App\Models\Rfq;
use App\Models\User;
use Illuminate\Support\Str;

class SupplierDashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $stats = [
            'products_count' => Product::where('supplier_id', $user->id)->count(),
            'enquiries_count' => Enquiry::where('supplier_id', $user->id)->count(),
            'quotations_count' => Quotation::where('supplier_id', $user->id)->count(),
            'accepted_quotations' => Quotation::where('supplier_id', $user->id)->where('status', 'accepted')->count(),
            'order_items_count' => OrderItem::where('supplier_id', $user->id)->count(),
            'total_sales' => OrderItem::where('supplier_id', $user->id)->sum('subtotal'),
        ];

        $recentEnquiries = Enquiry::where('supplier_id', $user->id)->with('product')->latest()->take(5)->get();
        $recentQuotations = Quotation::where('supplier_id', $user->id)->with(['rfq', 'buyer'])->latest()->take(5)->get();
        $recentOrders = OrderItem::where('supplier_id', $user->id)->with(['order.buyer', 'product'])->latest()->take(5)->get();

        return view('dashboards.supplier.index', compact('user', 'stats', 'recentEnquiries', 'recentQuotations', 'recentOrders'));
    }

    // --- Product Management ---
    public function products()
    {
        $products = Product::where('supplier_id', Auth::id())->with('category')->latest()->paginate(10);
        return view('dashboards.supplier.products.index', compact('products'));
    }

    public function createProduct()
    {
        $categories = Category::whereNull('parent_id')->with('subcategories')->get();
        return view('dashboards.supplier.products.create', compact('categories'));
    }

    public function storeProduct(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'nullable|string|max:100',
            'hs_code' => 'required|string|max:50',
            'b2b_price' => 'required|numeric|min:0',
            'b2c_price' => 'required|numeric|min:0',
            'b2b_min_qty' => 'required|integer|min:1',
            'delivery_charge_mode' => 'nullable|in:standard,free_above_qty,always_free',
            'free_delivery_min_qty' => 'nullable|integer|min:1|required_if:delivery_charge_mode,free_above_qty',
            'currency' => 'required|string|max:10',
            'price_on_request' => 'nullable|boolean',
            'moq' => 'required|integer|min:1',
            'unit' => 'required|string|max:50',
            'weight_kg' => 'required|numeric|min:0.1',
            'dimensions' => 'nullable|string|max:100',
            'lead_time_days' => 'required|integer|min:1',
            'manufacturing_capacity' => 'nullable|string|max:100',
            'origin_country' => 'required|string|max:100',
            'short_description' => 'required|string',
            'full_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'main_image' => 'nullable',
            'direct_purchase_enabled' => 'nullable|boolean',
            'status' => 'required|in:active,draft,out_of_stock',
        ]);

        $catObj = Category::find($validated['category_id']);
        $mainImagePath = Product::resolveImagePathByName($validated['name'], $catObj->slug ?? null);
        $uploadedFile = $request->file('image') ?? $request->file('main_image');
        if ($uploadedFile && $uploadedFile->isValid()) {
            $uploadDir = public_path('uploads/products');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = time() . '_' . uniqid() . '.' . $uploadedFile->getClientOriginalExtension();
            $uploadedFile->move($uploadDir, $filename);
            $mainImagePath = 'uploads/products/' . $filename;
        } elseif ($request->filled('main_image') && is_string($request->input('main_image'))) {
            $mainImagePath = $request->input('main_image');
        }

        $company = Auth::user()->company;

        $product = Product::create([
            'supplier_id' => Auth::id(),
            'company_id' => $company->id ?? null,
            'category_id' => $validated['category_id'],
            'name' => $validated['name'],
            'slug' => Str::slug($validated['name']) . '-' . rand(100, 999),
            'sku' => $validated['sku'] ?? 'PRD-' . rand(1000, 9999),
            'hs_code' => $validated['hs_code'],
            'base_price' => $validated['b2b_price'],
            'b2b_price' => $validated['b2b_price'],
            'b2c_price' => $validated['b2c_price'],
            'b2b_min_qty' => (int) $validated['b2b_min_qty'],
            'delivery_charge' => 0.00,
            'delivery_charge_mode' => $validated['delivery_charge_mode'] ?? 'standard',
            'free_delivery_min_qty' => ($validated['delivery_charge_mode'] ?? 'standard') === 'free_above_qty'
                ? (int) ($validated['free_delivery_min_qty'] ?? 100)
                : null,
            'currency' => $validated['currency'],
            'price_on_request' => $request->boolean('price_on_request'),
            'moq' => $validated['moq'],
            'unit' => $validated['unit'],
            'weight_kg' => $validated['weight_kg'],
            'dimensions' => $validated['dimensions'] ?? null,
            'lead_time_days' => $validated['lead_time_days'],
            'manufacturing_capacity' => $validated['manufacturing_capacity'] ?? null,
            'origin_country' => $validated['origin_country'],
            'short_description' => $validated['short_description'],
            'full_description' => $validated['full_description'] ?? null,
            'main_image' => $mainImagePath,
            'direct_purchase_enabled' => $request->boolean('direct_purchase_enabled', true),
            'status' => $validated['status'],
        ]);

        return redirect()->route('supplier.products')->with('success', 'Product listed successfully on Perlcon marketplace!');
    }

    public function editProduct($id)
    {
        $product = Product::where('supplier_id', Auth::id())->findOrFail($id);
        $categories = Category::whereNull('parent_id')->with('subcategories')->get();
        return view('dashboards.supplier.products.edit', compact('product', 'categories'));
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::where('supplier_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'sku' => 'nullable|string|max:100',
            'hs_code' => 'required|string|max:50',
            'b2b_price' => 'required|numeric|min:0',
            'b2c_price' => 'required|numeric|min:0',
            'b2b_min_qty' => 'required|integer|min:1',
            'delivery_charge_mode' => 'nullable|in:standard,free_above_qty,always_free',
            'free_delivery_min_qty' => 'nullable|integer|min:1|required_if:delivery_charge_mode,free_above_qty',
            'currency' => 'required|string|max:10',
            'moq' => 'required|integer|min:1',
            'unit' => 'required|string|max:50',
            'weight_kg' => 'required|numeric|min:0.1',
            'dimensions' => 'nullable|string|max:100',
            'lead_time_days' => 'required|integer|min:1',
            'manufacturing_capacity' => 'nullable|string|max:100',
            'origin_country' => 'required|string|max:100',
            'short_description' => 'required|string',
            'full_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,gif,svg|max:10240',
            'main_image' => 'nullable',
            'status' => 'required|in:active,draft,out_of_stock',
        ]);

        $mainImagePath = $product->getRawOriginal('main_image') ?? $product->main_image;
        $uploadedFile = $request->file('image') ?? $request->file('main_image');
        if ($uploadedFile && $uploadedFile->isValid()) {
            $uploadDir = public_path('uploads/products');
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = time() . '_' . uniqid() . '.' . $uploadedFile->getClientOriginalExtension();
            $uploadedFile->move($uploadDir, $filename);
            $mainImagePath = 'uploads/products/' . $filename;
        } elseif ($request->filled('main_image') && is_string($request->input('main_image'))) {
            $mainImagePath = $request->input('main_image');
        }

        $product->update([
            'name' => $validated['name'],
            'category_id' => $validated['category_id'],
            'sku' => $validated['sku'] ?? $product->sku,
            'hs_code' => $validated['hs_code'],
            'base_price' => $validated['b2b_price'],
            'b2b_price' => $validated['b2b_price'],
            'b2c_price' => $validated['b2c_price'],
            'b2b_min_qty' => (int) $validated['b2b_min_qty'],
            'delivery_charge_mode' => $validated['delivery_charge_mode'] ?? ($product->delivery_charge_mode ?? 'standard'),
            'free_delivery_min_qty' => ($validated['delivery_charge_mode'] ?? 'standard') === 'free_above_qty'
                ? (int) ($validated['free_delivery_min_qty'] ?? 100)
                : null,
            'currency' => $validated['currency'],
            'moq' => $validated['moq'],
            'unit' => $validated['unit'],
            'weight_kg' => $validated['weight_kg'],
            'dimensions' => $validated['dimensions'] ?? $product->dimensions,
            'lead_time_days' => $validated['lead_time_days'],
            'manufacturing_capacity' => $validated['manufacturing_capacity'] ?? $product->manufacturing_capacity,
            'origin_country' => $validated['origin_country'],
            'short_description' => $validated['short_description'],
            'full_description' => $validated['full_description'] ?? $product->full_description,
            'status' => $validated['status'],
            'main_image' => $mainImagePath,
            'price_on_request' => $request->boolean('price_on_request'),
            'direct_purchase_enabled' => $request->boolean('direct_purchase_enabled'),
        ]);

        return redirect()->route('supplier.products')->with('success', 'Product updated successfully.');
    }

    public function deleteProduct($id)
    {
        $product = Product::where('supplier_id', Auth::id())->findOrFail($id);
        $product->delete();
        return back()->with('success', 'Product removed from catalogue.');
    }

    // --- Enquiry Management ---
    public function enquiries()
    {
        $enquiries = Enquiry::where('supplier_id', Auth::id())->with(['product', 'buyer'])->latest()->paginate(10);
        return view('dashboards.supplier.enquiries', compact('enquiries'));
    }

    // --- Quotations Management ---
    public function quotations()
    {
        $quotations = Quotation::where('supplier_id', Auth::id())->with(['rfq', 'buyer.company', 'product'])->latest()->paginate(10);
        return view('dashboards.supplier.quotations', compact('quotations'));
    }

    // --- Orders Management ---
    public function orders()
    {
        $orderItems = OrderItem::where('supplier_id', Auth::id())->with(['order.buyer.company', 'product'])->latest()->paginate(10);
        return view('dashboards.supplier.orders', compact('orderItems'));
    }

    public function updateOrderStatus(Request $request, $id)
    {
        $orderItem = OrderItem::where('supplier_id', Auth::id())->findOrFail($id);

        $validated = $request->validate([
            'supplier_status' => 'required|in:pending,accepted,in_production,quality_inspection,ready_for_dispatch,dispatched,delivered',
            'supplier_tracking_number' => 'nullable|string|max:100',
            'supplier_notes' => 'nullable|string|max:1000',
        ]);

        $orderItem->update($validated);

        // Sync parent order tracking stage & record checkpoint for buyer visibility
        $order = Order::with(['orderItems', 'shipments'])->find($orderItem->order_id);
        if ($order) {
            $statusRank = [
                'pending' => 1,
                'accepted' => 2,
                'in_production' => 3,
                'quality_inspection' => 4,
                'ready_for_dispatch' => 5,
                'dispatched' => 6,
                'delivered' => 7,
            ];
            $toOrderStatus = [
                'pending' => 'payment_confirmed',
                'accepted' => 'supplier_confirmed',
                'in_production' => 'processing',
                'quality_inspection' => 'processing',
                'ready_for_dispatch' => 'ready_for_dispatch',
                'dispatched' => 'dispatched',
                'delivered' => 'delivered',
            ];
            $stageLabels = [
                'pending' => 'Pending Production',
                'accepted' => 'Accepted / Scheduled by Supplier',
                'in_production' => 'In Factory Production',
                'quality_inspection' => 'Pre-Shipment Quality Inspection',
                'ready_for_dispatch' => 'Ready for Dispatch',
                'dispatched' => 'Dispatched to Port',
                'delivered' => 'Delivered to Buyer',
            ];

            $lowestRank = $order->orderItems
                ->map(fn ($item) => $statusRank[$item->supplier_status] ?? 1)
                ->min() ?? 1;

            $rankToKey = array_flip($statusRank);
            $lowestKey = $rankToKey[$lowestRank] ?? $validated['supplier_status'];
            $mappedOrderStatus = $toOrderStatus[$lowestKey] ?? 'processing';

            // Avoid regressing downstream UK logistics stages unless all items are marked delivered
            $downstreamLogisticsStages = ['in_transit', 'customs_pending', 'customs_clearance', 'customs_cleared', 'arrived_in_uk', 'out_for_delivery'];
            if ($lowestKey === 'delivered' || !in_array($order->order_status, $downstreamLogisticsStages, true)) {
                if ($order->order_status !== 'cancelled') {
                    $order->update(['order_status' => $mappedOrderStatus]);
                }
            }

            $label = $stageLabels[$validated['supplier_status']] ?? ucwords(str_replace('_', ' ', $validated['supplier_status']));
            TrackingUpdate::create([
                'order_id' => $order->id,
                'shipment_id' => $order->shipments->first()->id ?? null,
                'stage' => $toOrderStatus[$validated['supplier_status']] ?? 'processing',
                'title' => "PO {$orderItem->purchase_order_number}: {$label}",
                'description' => $validated['supplier_notes'] ?: "Supplier updated {$orderItem->product_name} status to {$label}." . (!empty($validated['supplier_tracking_number']) ? " Tracking: {$validated['supplier_tracking_number']}" : ''),
                'location' => Auth::user()->city ?? Auth::user()->country ?? 'Supplier Facility',
                'updated_by_user_id' => Auth::id(),
                'occurred_at' => now(),
            ]);
        }

        return back()->with('success', 'Order status updated and synced with buyer & admin tracking.');
    }

    // --- Supplier's Buyer Report ---
    protected function buildBuyerReportData(Request $request): array
    {
        $supplierId = Auth::id();

        $query = OrderItem::where('supplier_id', $supplierId)
            ->with(['order.buyer.company', 'product'])
            ->whereHas('order', function ($q) use ($request) {
                $q->where('order_status', '!=', 'cancelled');
                if ($request->filled('date_from')) {
                    $q->whereDate('created_at', '>=', $request->date_from);
                }
                if ($request->filled('date_to')) {
                    $q->whereDate('created_at', '<=', $request->date_to);
                }
                if ($request->filled('buyer_id')) {
                    $q->where('buyer_id', $request->buyer_id);
                }
            });

        $items = $query->latest()->get();

        $allSupplierBuyerIds = OrderItem::where('supplier_id', $supplierId)
            ->with('order:id,buyer_id')
            ->get()
            ->pluck('order.buyer_id')
            ->filter()
            ->unique()
            ->values();

        $buyersList = User::whereIn('id', $allSupplierBuyerIds)
            ->with('company')
            ->orderBy('name')
            ->get();

        $summary = [
            'buyers_count' => 0,
            'orders_count' => $items->pluck('order_id')->unique()->count(),
            'total_qty' => $items->sum('quantity'),
            'products_revenue' => 0.0,
            'buyer_delivery_charge' => 0.0,
            'supplier_delivery_charge' => 0.0,
            'total_buyer_paid' => 0.0,
        ];

        $buyerStats = [];

        foreach ($items as $item) {
            $subtotal = (float) ($item->subtotal ?? 0);
            $buyerDelivery = (float) ($item->buyer_delivery_charge ?? 0);
            $supplierDelivery = (float) ($item->supplier_delivery_charge ?? 0);
            $lineTotal = $subtotal + $buyerDelivery;

            $summary['products_revenue'] += $subtotal;
            $summary['buyer_delivery_charge'] += $buyerDelivery;
            $summary['supplier_delivery_charge'] += $supplierDelivery;
            $summary['total_buyer_paid'] += $lineTotal;

            $buyer = $item->order->buyer ?? null;
            $bid = (int) ($buyer->id ?? 0);

            if (!isset($buyerStats[$bid])) {
                $buyerStats[$bid] = [
                    'buyer_id' => $bid,
                    'buyer_name' => $buyer->name ?? 'Unknown Buyer',
                    'company_name' => $buyer->company->company_name ?? ($buyer->name ?? 'Individual Buyer'),
                    'email' => $buyer->email ?? 'N/A',
                    'phone' => $buyer->phone ?? null,
                    'country' => $item->order->destination_country ?? ($buyer->country ?? 'UK'),
                    'order_ids' => [],
                    'product_names' => [],
                    'items_count' => 0,
                    'total_qty' => 0,
                    'products_revenue' => 0.0,
                    'buyer_delivery_charge' => 0.0,
                    'supplier_delivery_charge' => 0.0,
                    'total_paid' => 0.0,
                    'last_order_at' => $item->order->created_at ?? $item->created_at,
                ];
            }

            $buyerStats[$bid]['order_ids'][$item->order_id] = true;
            $buyerStats[$bid]['product_names'][$item->product_name] = ($buyerStats[$bid]['product_names'][$item->product_name] ?? 0) + (int) $item->quantity;
            $buyerStats[$bid]['items_count']++;
            $buyerStats[$bid]['total_qty'] += (int) $item->quantity;
            $buyerStats[$bid]['products_revenue'] += $subtotal;
            $buyerStats[$bid]['buyer_delivery_charge'] += $buyerDelivery;
            $buyerStats[$bid]['supplier_delivery_charge'] += $supplierDelivery;
            $buyerStats[$bid]['total_paid'] += $lineTotal;
        }

        $buyerReports = collect($buyerStats)->map(function ($row) {
            $row['orders_count'] = count($row['order_ids']);
            return $row;
        })->sortByDesc('total_paid')->values();

        $summary['buyers_count'] = $buyerReports->count();

        return compact('items', 'summary', 'buyerReports', 'buyersList');
    }

    public function buyerReports(Request $request)
    {
        $data = $this->buildBuyerReportData($request);
        return view('dashboards.supplier.reports', $data);
    }

    public function exportBuyerReportsCsv(Request $request)
    {
        $data = $this->buildBuyerReportData($request);
        $filename = 'supplier_buyer_report_' . date('Y-m-d') . '.csv';
        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0',
        ];

        $columns = [
            'Order #', 'PO #', 'Date', 'Buyer Name', 'Buyer Company', 'Country', 'Product Name',
            'Quantity', 'Unit Price (GBP)', 'Product Subtotal (GBP)', 'Buyer Paid Delivery (GBP)',
            'Supplier Covered Delivery (GBP)', 'Total Buyer Paid (GBP)', 'Payment Status', 'Order Status',
        ];

        $callback = function () use ($data, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);
            foreach ($data['items'] as $item) {
                $buyerPaid = (float) $item->subtotal + (float) ($item->buyer_delivery_charge ?? 0);
                fputcsv($file, [
                    $item->order->order_number ?? '',
                    $item->purchase_order_number ?? '',
                    optional($item->order->created_at)->format('Y-m-d H:i'),
                    $item->order->buyer->name ?? 'N/A',
                    $item->order->buyer->company->company_name ?? 'N/A',
                    $item->order->destination_country ?? 'UK',
                    $item->product_name,
                    $item->quantity . ' ' . $item->unit,
                    number_format((float) $item->unit_price, 2, '.', ''),
                    number_format((float) $item->subtotal, 2, '.', ''),
                    number_format((float) ($item->buyer_delivery_charge ?? 0), 2, '.', ''),
                    number_format((float) ($item->supplier_delivery_charge ?? 0), 2, '.', ''),
                    number_format($buyerPaid, 2, '.', ''),
                    $item->order->payment_status ?? 'N/A',
                    $item->supplier_status ?? 'pending',
                ]);
            }
            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    // --- Company Profile ---
    public function profile()
    {
        $user = Auth::user()->load('company');
        return view('dashboards.supplier.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        $user = Auth::user();
        $company = $user->company;

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'business_type' => 'required|string',
            'country' => 'required|string',
            'city' => 'nullable|string',
            'address' => 'nullable|string',
            'postal_code' => 'nullable|string',
            'tax_id' => 'nullable|string',
            'year_established' => 'nullable|string',
            'employees_count' => 'nullable|string',
            'annual_turnover' => 'nullable|string',
            'export_markets' => 'nullable|string',
            'description' => 'nullable|string',
            'manufacturing_capabilities' => 'nullable|string',
            'website' => 'nullable|url',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:4096',
            'contact_name' => 'nullable|string|max:255',
            'contact_phone' => 'nullable|string|max:50',
            'password' => 'nullable|string|min:6',
        ]);

        $userData = [];
        if ($request->filled('contact_name')) {
            $userData['name'] = $request->contact_name;
        }
        if ($request->filled('contact_phone')) {
            $userData['phone'] = $request->contact_phone;
        }
        if ($request->filled('password')) {
            $userData['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        if ($request->hasFile('logo')) {
            $file = $request->file('logo');
            $filename = 'company_' . time() . '_' . \Illuminate\Support\Str::random(8) . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('uploads/companies'), $filename);
            $logoPath = 'uploads/companies/' . $filename;
            $validated['logo'] = $logoPath;
            $userData['avatar'] = $logoPath;
        }

        if (!empty($userData)) {
            $user->update($userData);
        }

        if ($company) {
            $company->update($validated);
        }

        return back()->with('success', 'Company profile and factory capabilities updated.');
    }

    // --- Subscriptions ---
    public function subscriptions()
    {
        $plans = SubscriptionPlan::where('is_active', true)->get();
        $currentSub = Auth::user()->activeSubscription;
        return view('dashboards.supplier.subscriptions', compact('plans', 'currentSub'));
    }

    public function subscribe(Request $request, $planId)
    {
        $plan = SubscriptionPlan::findOrFail($planId);
        $supplier = Auth::user();

        // Expire any existing active subscription
        SupplierSubscription::where('supplier_id', $supplier->id)->update(['status' => 'expired']);

        // Create new active subscription
        SupplierSubscription::create([
            'supplier_id' => $supplier->id,
            'plan_id' => $plan->id,
            'starts_at' => now(),
            'expires_at' => now()->addMonth(),
            'status' => 'active',
            'payment_reference' => 'SUB-DEMO-' . rand(1000, 9999),
        ]);

        return back()->with('success', "Subscribed to {$plan->name} successfully!");
    }
}
