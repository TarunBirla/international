@extends(auth()->check() ? auth()->user()->getDashboardLayout() : 'layouts.app')

@section('title', 'Secure Checkout & PO Generation — Mart')
@section('header_title', 'Procurement Checkout')
@section('header_subtitle', 'Multi-supplier order routing, international freight booking and HMRC customs pre-lodgement')

@section('content')
@if(!auth()->check())
<div class="bg-slate-50 border-b border-slate-200 py-8 mb-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center space-x-2 text-xs text-slate-500 mb-2">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <span>/</span>
            <a href="{{ route('cart.index') }}" class="hover:text-brand-700">Cart</a>
            <span>/</span>
            <span class="text-slate-900 font-semibold">Checkout</span>
        </div>
        <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Industrial Procurement Checkout</h1>
        <p class="text-slate-600 text-xs sm:text-sm mt-1">Multi-supplier order routing, international freight booking and HMRC customs pre-lodgement.</p>
    </div>
</div>
@endif

<div class="{{ auth()->check() ? 'space-y-6' : 'max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-6 lg:py-10' }}"
     x-data="{
        items: @js($checkoutItemsJson),
        selected: @js($preselectedIds),
        toggleAll() {
            if (this.selected.length === this.items.length) {
                this.selected = [];
            } else {
                this.selected = this.items.map(i => i.id);
            }
        },
        get selectedItems() {
            return this.items.filter(i => this.selected.includes(i.id));
        },
        get selectedSubtotal() {
            return this.selectedItems.reduce((sum, i) => sum + Number(i.line_total), 0);
        },
        get selectedWeight() {
            return this.selectedItems.reduce((sum, i) => sum + Number(i.weight), 0);
        },
        get selectedSuppliersCount() {
            return new Set(this.selectedItems.map(i => i.supplier_id)).size;
        },
        get selectedShipping() {
            if (this.selectedItems.length === 0) return 0;
            return (this.selectedSuppliersCount * 150) + (this.selectedWeight * 2.5);
        },
        get selectedDuty() {
            return this.selectedSubtotal * 0.025;
        },
        get selectedVat() {
            return (this.selectedSubtotal + this.selectedShipping + this.selectedDuty) * 0.20;
        },
        get selectedTotal() {
            return this.selectedSubtotal + this.selectedShipping + this.selectedDuty + this.selectedVat;
        },
        fmt(val) {
            return Number(val || 0).toLocaleString('en-GB', { minimumFractionDigits: 2, maximumFractionDigits: 2 });
        }
     }">
    <form action="{{ route('checkout.process') }}" method="POST">
        @csrf
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-10">
            
            <!-- Left 7 Cols: Select Products, Address & Payment Info -->
            <div class="lg:col-span-7 space-y-5 lg:space-y-6">

                <!-- SELECT ITEMS TO ORDER (Buy All or Choose Specific Items e.g. 5 of 10) -->
                <div class="bg-white rounded-2xl lg:rounded-3xl border border-slate-200 p-4 sm:p-7 shadow-sm space-y-4">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-slate-100">
                        <div>
                            <h2 class="text-base font-black text-slate-900 flex items-center">
                                <i class="fa-solid fa-list-check text-brand-700 mr-2.5"></i>
                                Select Products to Order (<span x-text="selected.length"></span>/<span x-text="items.length"></span>)
                            </h2>
                            <p class="text-[11px] text-slate-500 mt-0.5">Unchecked items will remain safely in your procurement cart for later.</p>
                        </div>
                        <button type="button" @click="toggleAll()"
                                class="self-start sm:self-auto px-3 py-1.5 rounded-xl bg-brand-50 hover:bg-brand-100 text-brand-700 text-xs font-extrabold border border-brand-200 transition cursor-pointer">
                            <span x-text="selected.length === items.length ? 'Deselect All' : 'Select All (' + items.length + ')'"></span>
                        </button>
                    </div>

                    @error('selected_items')
                        <div class="p-3 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-bold">
                            {{ $message }}
                        </div>
                    @enderror

                    <div class="divide-y divide-slate-100 max-h-96 overflow-y-auto pr-1">
                        @foreach($cartItems as $item)
                            @php
                                $unitPrice = $item->product->getEffectivePriceForQuantity($item->quantity);
                                $tier = $item->product->getPricingTierForQuantity($item->quantity);
                                $lineTotal = $unitPrice * $item->quantity;
                            @endphp
                            <label class="py-3 flex items-start sm:items-center justify-between gap-3 cursor-pointer hover:bg-slate-50/70 px-2 rounded-xl transition">
                                <div class="flex items-start sm:items-center space-x-3 min-w-0">
                                    <input type="checkbox"
                                           name="selected_items[]"
                                           value="{{ $item->id }}"
                                           x-model.number="selected"
                                           class="mt-1 sm:mt-0 w-4 h-4 text-brand-700 rounded border-slate-300 focus:ring-brand-500 flex-shrink-0 cursor-pointer">
                                    <img src="{{ $item->product->main_image }}" alt="{{ $item->product->name }}" class="w-12 h-12 rounded-xl object-cover bg-slate-100 border border-slate-200 flex-shrink-0">
                                    <div class="min-w-0">
                                        <p class="text-xs sm:text-sm font-bold text-slate-900 truncate">{{ $item->product->name }}</p>
                                        <div class="flex flex-wrap items-center gap-1.5 mt-0.5 text-[11px] text-slate-500">
                                            <span>Qty: <strong class="text-slate-800">{{ $item->quantity }} {{ $item->product->unit }}</strong></span>
                                            <span>•</span>
                                            <span>£{{ number_format($unitPrice, 2) }}/unit</span>
                                            <span class="px-1.5 py-0.2 rounded text-[9px] font-black uppercase {{ $tier === 'B2B' ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                                                {{ $tier }} Rate
                                            </span>
                                        </div>
                                    </div>
                                </div>
                                <span class="text-xs sm:text-sm font-black text-slate-900 flex-shrink-0">£{{ number_format($lineTotal, 2) }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
                
                <!-- Multi-Supplier Split Order Alert -->
                <div class="bg-blue-50 border border-blue-200 rounded-2xl p-4 sm:p-5 text-xs text-blue-900 flex items-start space-x-3">
                    <i class="fa-solid fa-code-fork text-blue-600 text-lg mt-0.5"></i>
                    <div>
                        <strong class="text-sm font-bold block mb-1">Automated Multi-Supplier Order Splitting</strong>
                        <span>Your selected items span <strong x-text="selectedSuppliersCount"></strong> supplier(s). Mart will issue 1 unified invoice while automatically creating separate Purchase Orders (POs) for each factory.</span>
                    </div>
                </div>

                <!-- UK Delivery & Receiving Address -->
                <div class="bg-white rounded-3xl border border-slate-200 p-7 shadow-sm space-y-4">
                    <h2 class="text-base font-black text-slate-900 flex items-center">
                        <i class="fa-solid fa-truck-ramp-box text-brand-700 mr-2.5"></i> UK Delivery & Consignee Address
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Recipient Name *</label>
                            <input type="text" name="recipient_name" value="{{ old('recipient_name', $user->name) }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Company Name *</label>
                            <input type="text" name="company_name" value="{{ old('company_name', $user->company->company_name ?? 'UK Engineering Ltd') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Address Line 1 (Street / Industrial Estate) *</label>
                        <input type="text" name="address_line_1" value="{{ old('address_line_1', $user->company->address ?? 'Unit 14, West Midlands Industrial Park') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">City *</label>
                            <input type="text" name="city" value="{{ old('city', $user->city ?? 'Birmingham') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Postal Code *</label>
                            <input type="text" name="postal_code" value="{{ old('postal_code', 'B7 4TR') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">Country *</label>
                            <input type="text" name="country" value="United Kingdom" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                        </div>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Site Contact Phone *</label>
                        <input type="text" name="contact_phone" value="{{ old('contact_phone', $user->phone ?? '+44 121 496 0884') }}" required class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>
                </div>

                <!-- Payment Methods -->
                <div class="bg-white rounded-3xl border border-slate-200 p-7 shadow-sm space-y-4">
                    <h2 class="text-base font-black text-slate-900 flex items-center">
                        <i class="fa-solid fa-credit-card text-brand-700 mr-2.5"></i> Trade Assurance Payment
                    </h2>

                    <div class="space-y-3 text-xs font-semibold">
                        <label class="flex items-center space-x-3 p-4 rounded-2xl border-2 border-brand-500 bg-brand-50/40 cursor-pointer">
                            <input type="radio" name="payment_method" value="stripe" checked class="w-4 h-4 text-brand-700">
                            <div>
                                <strong class="text-slate-900 text-sm block">Online Corporate Card / Stripe Escrow</strong>
                                <span class="text-slate-500 text-[11px]">Instant authorization. Held securely in escrow until Bill of Lading is uploaded.</span>
                            </div>
                        </label>

                        <label class="flex items-center space-x-3 p-4 rounded-2xl border border-slate-200 hover:border-slate-300 cursor-pointer">
                            <input type="radio" name="payment_method" value="bank_transfer" class="w-4 h-4 text-brand-700">
                            <div>
                                <strong class="text-slate-900 text-sm block">BACS / CHAPS UK Bank Wire Transfer</strong>
                                <span class="text-slate-500 text-[11px]">Pro-forma invoice generated for bank transfer directly to Mart UK client account.</span>
                            </div>
                        </label>

                        <label class="flex items-center space-x-3 p-4 rounded-2xl border border-slate-200 hover:border-slate-300 cursor-pointer">
                            <input type="radio" name="payment_method" value="letter_of_credit" class="w-4 h-4 text-brand-700">
                            <div>
                                <strong class="text-slate-900 text-sm block">Irrevocable Letter of Credit (L/C) at Sight</strong>
                                <span class="text-slate-500 text-[11px]">Recommended for orders exceeding £50,000. Confirmed by Tier-1 British Bank.</span>
                            </div>
                        </label>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Special Delivery / Unloading Instructions</label>
                        <textarea name="notes" rows="2" placeholder="e.g. Forklift on site for offloading, deliver strictly between 8 AM - 4 PM..." class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 text-xs"></textarea>
                    </div>
                </div>

            </div>

            <!-- Right 5 Cols: Items & Live Dynamic Landed Cost -->
            <div class="lg:col-span-5 space-y-6">
                <div class="bg-white rounded-2xl lg:rounded-3xl border border-slate-200 p-5 sm:p-6 shadow-sm space-y-4 lg:sticky lg:top-24">
                    <h2 class="text-base font-black text-slate-900 pb-3 border-b border-slate-100 flex items-center justify-between">
                        <span>Selected Order Summary</span>
                        <span class="text-xs font-bold text-brand-700"><span x-text="selected.length"></span> Selected</span>
                    </h2>

                    <!-- Selected Items summary list -->
                    <div class="max-h-60 overflow-y-auto divide-y divide-slate-100 text-xs">
                        @foreach($cartItems as $item)
                            @php
                                $price = $item->product->getEffectivePriceForQuantity($item->quantity);
                                $tier = $item->product->getPricingTierForQuantity($item->quantity);
                            @endphp
                            <div x-show="selected.includes({{ $item->id }})" class="py-2.5 flex justify-between items-center gap-2">
                                <div class="min-w-0">
                                    <strong class="text-slate-900 block truncate">{{ $item->product->name }}</strong>
                                    <span class="text-slate-400 text-[11px]">Qty: {{ $item->quantity }} {{ $item->product->unit }} • {{ $tier }}</span>
                                </div>
                                <span class="font-black text-slate-900 flex-shrink-0">£{{ number_format($price * $item->quantity, 2) }}</span>
                            </div>
                        @endforeach
                        <div x-show="selected.length === 0" class="py-6 text-center text-rose-600 font-bold">
                            Please select at least 1 product to continue.
                        </div>
                    </div>

                    <div class="space-y-2 pt-3 border-t border-slate-100 text-xs">
                        <div class="flex justify-between text-slate-600">
                            <span>Subtotal (FOB Goods)</span>
                            <span class="font-bold text-slate-900">£<span x-text="fmt(selectedSubtotal)"></span></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Consolidated Freight</span>
                            <span class="font-bold text-slate-900">£<span x-text="fmt(selectedShipping)"></span></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>Estimated Customs Duty</span>
                            <span class="font-bold text-slate-900">£<span x-text="fmt(selectedDuty)"></span></span>
                        </div>
                        <div class="flex justify-between text-slate-600">
                            <span>UK Import VAT (20%)</span>
                            <span class="font-bold text-slate-900">£<span x-text="fmt(selectedVat)"></span></span>
                        </div>
                    </div>

                    <div class="pt-3 border-t border-slate-200 flex justify-between items-baseline">
                        <span class="text-sm font-extrabold text-slate-900">Final Landed Total</span>
                        <span class="text-2xl font-black text-brand-700">£<span x-text="fmt(selectedTotal)"></span></span>
                    </div>

                    <button type="submit"
                            :disabled="selected.length === 0"
                            :class="selected.length === 0 ? 'opacity-50 cursor-not-allowed' : 'hover:bg-brand-800'"
                            class="w-full py-3.5 sm:py-4 bg-brand-700 text-white font-black rounded-xl text-sm sm:text-base transition shadow-lg shadow-brand-700/25 flex items-center justify-center space-x-2 cursor-pointer">
                        <i class="fa-solid fa-lock"></i>
                        <span>Order Selected (<span x-text="selected.length"></span>) &amp; Pay Escrow</span>
                    </button>
                </div>
            </div>

        </div>
    </form>
</div>
@endsection
