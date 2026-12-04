@extends('layouts.admin')

@section('title', 'Reports & Financial Analytics — Mart Admin')
@section('header_title', 'Super Admin Reports: Suppliers, Buyers & Delivery Charges')
@section('header_subtitle', 'Track supplier sales, fixed delivery dues (Buyer vs Supplier), and complete buyer purchase history')

@section('content')
<div class="space-y-6" x-data="{ activeTab: @js($activeTab ?? 'suppliers') }">

    <!-- Global Financial & Delivery Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Products Revenue</span>
            <span class="text-xl font-black text-slate-900 mt-1 block">£{{ number_format($summary['products_revenue'], 2) }}</span>
            <span class="text-[11px] text-slate-500">{{ $summary['orders_count'] }} Orders • {{ number_format($summary['total_qty']) }} Units</span>
        </div>

        <div class="bg-white rounded-2xl border border-blue-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-brand-700 block">Total Super Admin Delivery</span>
            <span class="text-xl font-black text-brand-700 mt-1 block">£{{ number_format($summary['total_delivery_charge'], 2) }}</span>
            <span class="text-[11px] text-slate-500">Buyer Paid + Supplier Owed</span>
        </div>

        <div class="bg-white rounded-2xl border border-emerald-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Delivery Paid by Buyers</span>
            <span class="text-xl font-black text-emerald-700 mt-1 block">£{{ number_format($summary['buyer_delivery_charge'], 2) }}</span>
            <span class="text-[11px] text-slate-500">Collected at Buyer Checkout</span>
        </div>

        <div class="bg-white rounded-2xl border border-rose-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-rose-700 block">Delivery Owed by Suppliers</span>
            <span class="text-xl font-black text-rose-700 mt-1 block">£{{ number_format($summary['supplier_delivery_charge'], 2) }}</span>
            <span class="text-[11px] text-slate-500">Free-Delivery Offers Covered</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Total Buyer Payments</span>
            <span class="text-xl font-black text-slate-900 mt-1 block">£{{ number_format($summary['grand_buyer_paid'], 2) }}</span>
            <span class="text-[11px] text-slate-500">Products + Buyer Delivery</span>
        </div>
    </div>

    <!-- Filters & CSV Exports -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4">
        <form action="{{ route('admin.reports') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
            <input type="hidden" name="tab" x-model="activeTab">

            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Filter Supplier</label>
                <select name="supplier_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                    <option value="">All Suppliers</option>
                    @foreach($suppliersList as $sup)
                        <option value="{{ $sup->id }}" {{ request('supplier_id') == $sup->id ? 'selected' : '' }}>
                            {{ $sup->company->company_name ?? $sup->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">Filter Buyer</label>
                <select name="buyer_id" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800">
                    <option value="">All Buyers</option>
                    @foreach($buyersList as $buy)
                        <option value="{{ $buy->id }}" {{ request('buyer_id') == $buy->id ? 'selected' : '' }}>
                            {{ $buy->company->company_name ?? $buy->name }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">From Date</label>
                <input type="date" name="date_from" value="{{ request('date_from') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium">
            </div>

            <div>
                <label class="block text-[11px] font-bold text-slate-600 mb-1">To Date</label>
                <input type="date" name="date_to" value="{{ request('date_to') }}" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="flex-1 px-4 py-2 bg-brand-700 hover:bg-brand-800 text-white font-bold rounded-xl text-xs transition cursor-pointer">
                    Apply Filters
                </button>
                <a href="{{ route('admin.reports') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                    Reset
                </a>
            </div>
        </form>

        <!-- Report Tabs + Export Buttons -->
        <div class="pt-3 border-t border-slate-100 flex flex-col md:flex-row justify-between items-start md:items-center gap-3">
            <div class="flex flex-wrap gap-2 text-xs font-bold">
                <button type="button" @click="activeTab = 'suppliers'"
                        :class="activeTab === 'suppliers' ? 'bg-brand-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition cursor-pointer">
                    <i class="fa-solid fa-industry mr-1.5"></i> Supplier Report ({{ $supplierReports->count() }})
                </button>
                <button type="button" @click="activeTab = 'buyers'"
                        :class="activeTab === 'buyers' ? 'bg-brand-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition cursor-pointer">
                    <i class="fa-solid fa-briefcase mr-1.5"></i> Buyer Report ({{ $buyerReports->count() }})
                </button>
                <button type="button" @click="activeTab = 'overview'"
                        :class="activeTab === 'overview' ? 'bg-brand-700 text-white shadow-sm' : 'bg-slate-100 text-slate-600 hover:bg-slate-200'"
                        class="px-4 py-2 rounded-xl transition cursor-pointer">
                    <i class="fa-solid fa-chart-line mr-1.5"></i> Country &amp; Monthly Analytics
                </button>
            </div>

            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('admin.reports.export-suppliers-csv', request()->query()) }}" class="px-3.5 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition flex items-center space-x-1.5">
                    <i class="fa-solid fa-file-csv"></i>
                    <span>Supplier CSV</span>
                </a>
                <a href="{{ route('admin.reports.export-buyers-csv', request()->query()) }}" class="px-3.5 py-2 bg-sky-600 hover:bg-sky-700 text-white font-bold rounded-xl text-xs transition flex items-center space-x-1.5">
                    <i class="fa-solid fa-file-csv"></i>
                    <span>Buyer CSV</span>
                </a>
                <a href="{{ route('admin.reports.export-csv') }}" class="px-3.5 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs transition flex items-center space-x-1.5">
                    <i class="fa-solid fa-file-csv"></i>
                    <span>All Orders CSV</span>
                </a>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 1: SUPPLIER FINANCIAL & DELIVERY SETTLEMENT REPORT -->
    <!-- ========================================================= -->
    <div x-show="activeTab === 'suppliers'" class="space-y-6">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-sm font-black text-slate-900">Supplier-Wise Sales &amp; Delivery Settlement Summary</h2>
                    <p class="text-xs text-slate-500">Shows how many products each supplier sold, total Super Admin delivery charge, who paid, and what the supplier owes Super Admin.</p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="p-4">Supplier / Factory</th>
                            <th class="p-4">Orders &amp; Qty</th>
                            <th class="p-4">Products Sold</th>
                            <th class="p-4">Product Value (£)</th>
                            <th class="p-4">Total Delivery Charge (£)</th>
                            <th class="p-4">Paid by Buyers (£)</th>
                            <th class="p-4">Supplier Pays Admin (£)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($supplierReports as $sup)
                            <tr class="hover:bg-slate-50/70 transition align-top">
                                <td class="p-4">
                                    <strong class="text-slate-900 font-extrabold block">{{ $sup['company_name'] }}</strong>
                                    <span class="text-[11px] text-slate-500 block">{{ $sup['supplier_name'] }} ({{ $sup['country'] }})</span>
                                    <span class="text-[10px] text-slate-400">{{ $sup['email'] }}</span>
                                </td>
                                <td class="p-4">
                                    <strong class="text-slate-900 block">{{ $sup['orders_count'] }} Order(s)</strong>
                                    <span class="text-[11px] text-slate-500">{{ number_format($sup['total_qty']) }} Units • {{ $sup['items_count'] }} Line(s)</span>
                                </td>
                                <td class="p-4 max-w-xs">
                                    <div class="space-y-0.5 text-[11px]">
                                        @foreach($sup['product_names'] as $pName => $pQty)
                                            <span class="block truncate text-slate-700">• {{ $pName }} <strong class="text-slate-900">({{ number_format($pQty) }})</strong></span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="p-4 font-black text-slate-900">£{{ number_format($sup['products_revenue'], 2) }}</td>
                                <td class="p-4 font-black text-brand-700">£{{ number_format($sup['total_delivery_charge'], 2) }}</td>
                                <td class="p-4 font-bold text-emerald-700">£{{ number_format($sup['buyer_delivery_charge'], 2) }}</td>
                                <td class="p-4">
                                    <span class="px-2.5 py-1 rounded-lg font-black {{ $sup['supplier_delivery_charge'] > 0 ? 'bg-rose-50 text-rose-700 border border-rose-200' : 'bg-slate-100 text-slate-600' }}">
                                        £{{ number_format($sup['supplier_delivery_charge'], 2) }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-10 text-center text-slate-400 text-xs">No supplier sales found for selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Supplier Item-by-Item Detailed Ledger -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100">
                <h2 class="text-sm font-black text-slate-900">Supplier Order-Item Breakdown Ledger</h2>
                <p class="text-xs text-slate-500">Exact product-by-product delivery charge allocation per purchase order line</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="p-3.5">Order #</th>
                            <th class="p-3.5">Supplier</th>
                            <th class="p-3.5">Buyer</th>
                            <th class="p-3.5">Product &amp; Qty</th>
                            <th class="p-3.5">Product Value</th>
                            <th class="p-3.5">Admin Fixed Delivery</th>
                            <th class="p-3.5">Who Pays Delivery?</th>
                            <th class="p-3.5">Supplier Owes Admin</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($items as $item)
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="p-3.5 font-mono font-bold">
                                    <a href="{{ route('orders.show', $item->order_id) }}" class="text-brand-700 hover:underline">#{{ $item->order->order_number ?? 'ORD' }}</a>
                                    <span class="block text-[10px] text-slate-400 font-sans">{{ optional($item->order->created_at)->format('d M Y') }}</span>
                                </td>
                                <td class="p-3.5">
                                    <strong class="text-slate-900 block">{{ $item->supplier->company->company_name ?? ($item->supplier->name ?? 'Supplier') }}</strong>
                                </td>
                                <td class="p-3.5">
                                    <span class="font-semibold text-slate-800">{{ $item->order->buyer->company->company_name ?? ($item->order->buyer->name ?? 'Buyer') }}</span>
                                </td>
                                <td class="p-3.5">
                                    <strong class="text-slate-900 block">{{ $item->product_name }}</strong>
                                    <span class="text-[11px] text-slate-500">{{ number_format($item->quantity) }} {{ $item->unit }}</span>
                                </td>
                                <td class="p-3.5 font-bold text-slate-900">£{{ number_format($item->subtotal, 2) }}</td>
                                <td class="p-3.5 font-bold text-brand-700">£{{ number_format($item->product_delivery_charge ?? 0, 2) }}</td>
                                <td class="p-3.5">
                                    @if(($item->delivery_payer ?? 'none') === 'supplier')
                                        <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-bold text-[10px] border border-rose-200">Supplier Covers (£{{ number_format($item->supplier_delivery_charge, 2) }})</span>
                                    @elseif(($item->delivery_payer ?? 'none') === 'buyer')
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px] border border-emerald-200">Buyer Paid (£{{ number_format($item->buyer_delivery_charge, 2) }})</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-500 font-bold text-[10px]">No Delivery Fee (£0.00)</span>
                                    @endif
                                </td>
                                <td class="p-3.5 font-black {{ ($item->supplier_delivery_charge ?? 0) > 0 ? 'text-rose-700' : 'text-slate-400' }}">
                                    £{{ number_format($item->supplier_delivery_charge ?? 0, 2) }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-slate-400 text-xs">No order line items recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 2: BUYER PURCHASE & PAYMENT REPORT -->
    <!-- ========================================================= -->
    <div x-show="activeTab === 'buyers'" x-cloak class="space-y-6">
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100">
                <h2 class="text-sm font-black text-slate-900">Buyer-Wise Procurement, Supplier &amp; Delivery Summary</h2>
                <p class="text-xs text-slate-500">Shows each buyer's purchased products, which suppliers they bought from, delivery charge paid, and total payments.</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="p-4">Buyer / Company</th>
                            <th class="p-4">Orders &amp; Qty</th>
                            <th class="p-4">Suppliers Purchased From</th>
                            <th class="p-4">Products Bought</th>
                            <th class="p-4">Product Subtotal (£)</th>
                            <th class="p-4">Delivery Paid (£)</th>
                            <th class="p-4">Total Payment Paid (£)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($buyerReports as $buy)
                            <tr class="hover:bg-slate-50/70 transition align-top">
                                <td class="p-4">
                                    <strong class="text-slate-900 font-extrabold block">{{ $buy['company_name'] }}</strong>
                                    <span class="text-[11px] text-slate-500 block">{{ $buy['buyer_name'] }} ({{ $buy['country'] }})</span>
                                    <span class="text-[10px] text-slate-400">{{ $buy['email'] }}</span>
                                </td>
                                <td class="p-4">
                                    <strong class="text-slate-900 block">{{ $buy['orders_count'] }} Order(s)</strong>
                                    <span class="text-[11px] text-slate-500">{{ number_format($buy['total_qty']) }} Units • {{ $buy['items_count'] }} Item(s)</span>
                                </td>
                                <td class="p-4">
                                    <div class="flex flex-wrap gap-1">
                                        @foreach($buy['suppliers_list'] as $sName)
                                            <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-800 border border-emerald-200 text-[10px] font-bold">{{ $sName }}</span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="p-4 max-w-xs">
                                    <div class="space-y-0.5 text-[11px]">
                                        @foreach($buy['product_names'] as $pName => $pQty)
                                            <span class="block truncate text-slate-700">• {{ $pName }} <strong class="text-slate-900">({{ number_format($pQty) }})</strong></span>
                                        @endforeach
                                    </div>
                                </td>
                                <td class="p-4 font-bold text-slate-900">£{{ number_format($buy['products_revenue'], 2) }}</td>
                                <td class="p-4">
                                    <strong class="{{ $buy['buyer_delivery_charge'] > 0 ? 'text-brand-700' : 'text-emerald-700' }} block">
                                        £{{ number_format($buy['buyer_delivery_charge'], 2) }}
                                    </strong>
                                    @if($buy['supplier_delivery_charge'] > 0)
                                        <span class="text-[10px] text-emerald-700 font-semibold">Saved £{{ number_format($buy['supplier_delivery_charge'], 2) }} (Free)</span>
                                    @endif
                                </td>
                                <td class="p-4 font-black text-slate-900 text-sm">£{{ number_format($buy['total_paid'], 2) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="p-10 text-center text-slate-400 text-xs">No buyer transactions found for selected filters.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Buyer Detailed Transaction Ledger -->
        <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="p-5 sm:p-6 border-b border-slate-100">
                <h2 class="text-sm font-black text-slate-900">Buyer Detailed Order &amp; Payment Ledger</h2>
                <p class="text-xs text-slate-500">Line-by-line record of which buyer purchased which supplier's product, delivery charge, and total payment</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left">
                    <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider">
                        <tr>
                            <th class="p-3.5">Order #</th>
                            <th class="p-3.5">Buyer</th>
                            <th class="p-3.5">Supplier Purchased From</th>
                            <th class="p-3.5">Product &amp; Qty</th>
                            <th class="p-3.5">Products Price</th>
                            <th class="p-3.5">Delivery Paid by Buyer</th>
                            <th class="p-3.5">Total Buyer Paid</th>
                            <th class="p-3.5">Payment Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse($items as $item)
                            @php
                                $lineBuyerTotal = (float) $item->subtotal + (float) ($item->buyer_delivery_charge ?? 0);
                            @endphp
                            <tr class="hover:bg-slate-50/70 transition">
                                <td class="p-3.5 font-mono font-bold">
                                    <a href="{{ route('orders.show', $item->order_id) }}" class="text-brand-700 hover:underline">#{{ $item->order->order_number ?? 'ORD' }}</a>
                                    <span class="block text-[10px] text-slate-400 font-sans">{{ optional($item->order->created_at)->format('d M Y') }}</span>
                                </td>
                                <td class="p-3.5">
                                    <strong class="text-slate-900 block">{{ $item->order->buyer->company->company_name ?? ($item->order->buyer->name ?? 'Buyer') }}</strong>
                                </td>
                                <td class="p-3.5">
                                    <span class="font-semibold text-emerald-800">{{ $item->supplier->company->company_name ?? ($item->supplier->name ?? 'Supplier') }}</span>
                                </td>
                                <td class="p-3.5">
                                    <strong class="text-slate-900 block">{{ $item->product_name }}</strong>
                                    <span class="text-[11px] text-slate-500">{{ number_format($item->quantity) }} {{ $item->unit }} &times; £{{ number_format($item->unit_price, 2) }}</span>
                                </td>
                                <td class="p-3.5 font-bold text-slate-900">£{{ number_format($item->subtotal, 2) }}</td>
                                <td class="p-3.5">
                                    @if(($item->buyer_delivery_charge ?? 0) > 0)
                                        <span class="font-bold text-brand-700">£{{ number_format($item->buyer_delivery_charge, 2) }}</span>
                                    @else
                                        <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px]">FREE (£0.00)</span>
                                    @endif
                                </td>
                                <td class="p-3.5 font-black text-slate-900">£{{ number_format($lineBuyerTotal, 2) }}</td>
                                <td class="p-3.5">
                                    <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ ($item->order->payment_status ?? '') === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                        {{ ucfirst($item->order->payment_status ?? 'pending') }}
                                    </span>
                                    <span class="block text-[10px] text-slate-400 mt-0.5">{{ ucwords(str_replace('_', ' ', $item->order->payment_method ?? '')) }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="p-8 text-center text-slate-400 text-xs">No buyer purchases recorded yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- ========================================================= -->
    <!-- TAB 3: COUNTRY & MONTHLY OVERVIEW -->
    <!-- ========================================================= -->
    <div x-show="activeTab === 'overview'" x-cloak class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <!-- Country Trade Distribution -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-sm font-black text-slate-900">Destination Country Trade Distribution</h2>
                <span class="text-xs text-slate-400 font-semibold">Total Consignments</span>
            </div>

            <div class="space-y-3">
                @forelse($countryWiseOrders as $item)
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex justify-between items-center text-xs hover:border-slate-200 transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-600 font-bold">
                                <i class="fa-solid fa-earth-americas text-brand-600"></i>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm block">{{ $item->destination_country ?? 'United Kingdom' }}</strong>
                                <span class="text-slate-500 text-[11px]">{{ $item->count }} Consignment(s)</span>
                            </div>
                        </div>
                        <span class="font-black text-slate-900 text-sm">£{{ number_format($item->total, 2) }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">No order volume data available yet.</p>
                @endforelse
            </div>
        </div>

        <!-- Monthly Sales Volume -->
        <div class="bg-white rounded-3xl border border-slate-200 p-6 shadow-sm space-y-4">
            <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                <h2 class="text-sm font-black text-slate-900">Monthly Procurement Volume</h2>
                <span class="text-xs text-slate-400 font-semibold">Gross Merchandise Value</span>
            </div>

            <div class="space-y-3">
                @forelse($salesByMonth as $item)
                    <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100 flex justify-between items-center text-xs hover:border-slate-200 transition">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 rounded-lg bg-white border border-slate-200 flex items-center justify-center text-slate-600 font-bold">
                                <i class="fa-solid fa-calendar text-brand-600"></i>
                            </div>
                            <div>
                                <strong class="text-slate-900 text-sm block">{{ date('F Y', strtotime($item->month . '-01')) }}</strong>
                                <span class="text-slate-500 text-[11px]">Monthly settlement</span>
                            </div>
                        </div>
                        <span class="font-black text-slate-900 text-sm">£{{ number_format($item->total, 2) }}</span>
                    </div>
                @empty
                    <p class="text-xs text-slate-400 text-center py-6">No monthly transactions recorded yet.</p>
                @endforelse
            </div>
        </div>
    </div>

</div>
@endsection
