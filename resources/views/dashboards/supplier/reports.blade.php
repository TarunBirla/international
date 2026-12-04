@extends('layouts.supplier')

@section('title', 'Buyer Purchase & Delivery Report — Supplier Portal')
@section('header_title', 'Buyer Purchase & Delivery Reports')
@section('header_subtitle', 'Complete breakdown of buyers who purchased your products, quantities, delivery charges, and total payments')

@section('content')
<div class="space-y-6">

    <!-- KPI Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4">
        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Total Buyers</span>
            <span class="text-xl font-black text-slate-900 mt-1 block">{{ $summary['buyers_count'] }}</span>
            <span class="text-[11px] text-slate-500">{{ $summary['orders_count'] }} Orders • {{ number_format($summary['total_qty']) }} Units</span>
        </div>

        <div class="bg-white rounded-2xl border border-emerald-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-emerald-700 block">Products Sales Value</span>
            <span class="text-xl font-black text-emerald-700 mt-1 block">£{{ number_format($summary['products_revenue'], 2) }}</span>
            <span class="text-[11px] text-slate-500">Your net product total</span>
        </div>

        <div class="bg-white rounded-2xl border border-blue-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-brand-700 block">Delivery Paid by Buyers</span>
            <span class="text-xl font-black text-brand-700 mt-1 block">£{{ number_format($summary['buyer_delivery_charge'], 2) }}</span>
            <span class="text-[11px] text-slate-500">Charged at checkout</span>
        </div>

        <div class="bg-white rounded-2xl border border-rose-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-rose-700 block">Your Covered Delivery</span>
            <span class="text-xl font-black text-rose-700 mt-1 block">£{{ number_format($summary['supplier_delivery_charge'], 2) }}</span>
            <span class="text-[11px] text-slate-500">Free-delivery offers owed to Admin</span>
        </div>

        <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm">
            <span class="text-[10px] font-bold uppercase tracking-wider text-slate-400 block">Total Paid by Buyers</span>
            <span class="text-xl font-black text-slate-900 mt-1 block">£{{ number_format($summary['total_buyer_paid'], 2) }}</span>
            <span class="text-[11px] text-slate-500">Products + Buyer Delivery</span>
        </div>
    </div>

    <!-- Filters & CSV Export -->
    <div class="bg-white rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm">
        <form action="{{ route('supplier.reports') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-3 items-end">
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
                <button type="submit" class="flex-1 px-4 py-2 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl text-xs transition cursor-pointer">
                    Apply Filters
                </button>
                <a href="{{ route('supplier.reports') }}" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold rounded-xl text-xs transition">
                    Reset
                </a>
            </div>

            <div>
                <a href="{{ route('supplier.reports.export-csv', request()->query()) }}" class="w-full px-4 py-2 bg-slate-900 hover:bg-slate-800 text-white font-bold rounded-xl text-xs transition flex items-center justify-center space-x-1.5">
                    <i class="fa-solid fa-file-csv"></i>
                    <span>Export Buyer CSV</span>
                </a>
            </div>
        </form>
    </div>

    <!-- Buyer-Wise Summary Table -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100">
            <h2 class="text-sm font-black text-slate-900">Buyer-Wise Purchase &amp; Payment Summary</h2>
            <p class="text-xs text-slate-500">Every buyer who purchased your products with total qty, delivery fee split, and payments</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="p-4">Buyer &amp; Company</th>
                        <th class="p-4">Orders &amp; Qty</th>
                        <th class="p-4">Products Purchased</th>
                        <th class="p-4">Product Total (£)</th>
                        <th class="p-4">Buyer Paid Delivery (£)</th>
                        <th class="p-4">You Covered Delivery (£)</th>
                        <th class="p-4">Total Buyer Paid (£)</th>
                        <th class="p-4 text-right">Chat</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 text-slate-700">
                    @forelse($buyerReports as $buy)
                        <tr class="hover:bg-slate-50/70 transition align-top">
                            <td class="p-4">
                                <strong class="text-slate-900 font-extrabold block">{{ $buy['company_name'] }}</strong>
                                <span class="text-[11px] text-slate-500 block">{{ $buy['buyer_name'] }} ({{ $buy['country'] }})</span>
                                <span class="text-[10px] text-slate-400 block">{{ $buy['email'] }}</span>
                            </td>
                            <td class="p-4">
                                <strong class="text-slate-900 block">{{ $buy['orders_count'] }} Order(s)</strong>
                                <span class="text-[11px] text-slate-500">{{ number_format($buy['total_qty']) }} Units • {{ $buy['items_count'] }} Item(s)</span>
                            </td>
                            <td class="p-4 max-w-xs">
                                <div class="space-y-0.5 text-[11px]">
                                    @foreach($buy['product_names'] as $pName => $pQty)
                                        <span class="block truncate text-slate-700">• {{ $pName }} <strong class="text-slate-900">({{ number_format($pQty) }})</strong></span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="p-4 font-bold text-slate-900">£{{ number_format($buy['products_revenue'], 2) }}</td>
                            <td class="p-4 font-bold text-brand-700">£{{ number_format($buy['buyer_delivery_charge'], 2) }}</td>
                            <td class="p-4 font-bold {{ $buy['supplier_delivery_charge'] > 0 ? 'text-rose-700' : 'text-slate-400' }}">
                                £{{ number_format($buy['supplier_delivery_charge'], 2) }}
                            </td>
                            <td class="p-4 font-black text-slate-900 text-sm">£{{ number_format($buy['total_paid'], 2) }}</td>
                            <td class="p-4 text-right">
                                @if($buy['buyer_id'] > 0)
                                    <a href="{{ route('messages.index', ['user_id' => $buy['buyer_id']]) }}"
                                       class="inline-flex items-center space-x-1 px-3 py-1.5 rounded-xl bg-emerald-50 hover:bg-emerald-100 text-emerald-700 border border-emerald-200 font-bold text-[11px] transition">
                                        <i class="fa-solid fa-comments"></i>
                                        <span>Chat</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="p-10 text-center text-slate-400 text-xs">No buyer purchases recorded for your products yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Detailed Item-by-Item Buyer Order Ledger -->
    <div class="bg-white rounded-3xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="p-5 sm:p-6 border-b border-slate-100">
            <h2 class="text-sm font-black text-slate-900">Detailed Buyer Order &amp; Delivery Ledger</h2>
            <p class="text-xs text-slate-500">Order-by-order record of each buyer transaction, product price, delivery payer, and fulfilment status</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-xs text-left">
                <thead class="bg-slate-50 border-b border-slate-200 text-slate-500 uppercase text-[10px] tracking-wider">
                    <tr>
                        <th class="p-3.5">Order / PO #</th>
                        <th class="p-3.5">Buyer</th>
                        <th class="p-3.5">Product &amp; Qty</th>
                        <th class="p-3.5">Product Value</th>
                        <th class="p-3.5">Delivery Allocation</th>
                        <th class="p-3.5">Total Buyer Paid</th>
                        <th class="p-3.5">Payment &amp; Stage</th>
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
                                <span class="block text-[10px] text-emerald-700">{{ $item->purchase_order_number }}</span>
                                <span class="block text-[10px] text-slate-400 font-sans">{{ optional($item->order->created_at)->format('d M Y, H:i') }}</span>
                            </td>
                            <td class="p-3.5">
                                <strong class="text-slate-900 block">{{ $item->order->buyer->company->company_name ?? ($item->order->buyer->name ?? 'Buyer') }}</strong>
                                <span class="text-[11px] text-slate-500">{{ $item->order->buyer->name ?? '' }} • {{ $item->order->destination_country ?? 'UK' }}</span>
                            </td>
                            <td class="p-3.5">
                                <strong class="text-slate-900 block">{{ $item->product_name }}</strong>
                                <span class="text-[11px] text-slate-500">{{ number_format($item->quantity) }} {{ $item->unit }} &times; £{{ number_format($item->unit_price, 2) }}</span>
                            </td>
                            <td class="p-3.5 font-bold text-slate-900">£{{ number_format($item->subtotal, 2) }}</td>
                            <td class="p-3.5">
                                @if(($item->delivery_payer ?? 'none') === 'supplier')
                                    <span class="px-2 py-0.5 rounded bg-rose-50 text-rose-700 font-bold text-[10px] border border-rose-200">You Covered £{{ number_format($item->supplier_delivery_charge, 2) }} (Free to Buyer)</span>
                                @elseif(($item->delivery_payer ?? 'none') === 'buyer')
                                    <span class="px-2 py-0.5 rounded bg-emerald-50 text-emerald-700 font-bold text-[10px] border border-emerald-200">Buyer Paid £{{ number_format($item->buyer_delivery_charge, 2) }}</span>
                                @else
                                    <span class="px-2 py-0.5 rounded bg-slate-100 text-slate-500 font-bold text-[10px]">No Delivery Fee (£0.00)</span>
                                @endif
                            </td>
                            <td class="p-3.5 font-black text-slate-900">£{{ number_format($lineBuyerTotal, 2) }}</td>
                            <td class="p-3.5">
                                <span class="px-2 py-0.5 rounded-full text-[10px] font-bold uppercase {{ ($item->order->payment_status ?? '') === 'paid' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                    {{ ucfirst($item->order->payment_status ?? 'pending') }}
                                </span>
                                <span class="block text-[10px] text-slate-500 font-bold mt-1 uppercase">{{ ucwords(str_replace('_', ' ', $item->supplier_status ?? 'pending')) }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="p-8 text-center text-slate-400 text-xs">No buyer order line items yet.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
