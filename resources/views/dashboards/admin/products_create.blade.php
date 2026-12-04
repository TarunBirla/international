@extends('layouts.admin')

@section('title', 'Add New Product — Mart Admin')
@section('header_title', 'Create Catalog Product')
@section('header_subtitle', 'List a new machinery or industrial component with tariff HS code, volume tiers, and origin')

@section('content')
<div class="max-w-5xl mx-auto space-y-6">

    <div class="flex items-center justify-between">
        <a href="{{ route('admin.products') }}" class="text-xs font-bold text-slate-500 hover:text-slate-800 flex items-center space-x-1.5">
            <i class="fa-solid fa-arrow-left"></i>
            <span>Back to Products List</span>
        </a>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6 sm:p-8 shadow-sm">
        <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <!-- Section 1: Manufacturer & Classification -->
            <div>
                <h3 class="text-sm font-black text-slate-900 mb-1">Manufacturer & Category Placement</h3>
                <p class="text-xs text-slate-500 mb-4">Assign which supplier manufactures this product</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Supplier / Factory <span class="text-rose-500">*</span></label>
                        <select name="supplier_id" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                            <option value="">Select Supplier</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->company->company_name ?? $supplier->name }} ({{ $supplier->country }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Product Category <span class="text-rose-500">*</span></label>
                        <select name="category_id" required class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                            <option value="">Select Category</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }} class="font-bold text-slate-900">
                                    📁 {{ $category->name }}
                                </option>
                                @if($category->subcategories && $category->subcategories->count() > 0)
                                    @foreach($category->subcategories as $sub)
                                        <option value="{{ $sub->id }}" {{ old('category_id') == $sub->id ? 'selected' : '' }} class="text-slate-600">
                                            &nbsp;&nbsp;&nbsp;&nbsp;↳ {{ $sub->name }}
                                        </option>
                                    @endforeach
                                @endif
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Product Title / Model Name <span class="text-rose-500">*</span></label>
                        <input type="text" name="name" value="{{ old('name') }}" required 
                               placeholder="e.g. Heavy-Duty 5-Axis CNC Milling Center"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">SKU / Catalog Part Number</label>
                        <input type="text" name="sku" value="{{ old('sku') }}" 
                               placeholder="e.g. CNC-VMC-850"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- Section 2: Pricing, Tariff & Shipping -->
            <div x-data="{ minQty: @js(old('b2b_min_qty', '')), deliveryMode: @js(old('delivery_charge_mode', 'standard')) }">
                <h3 class="text-sm font-black text-slate-900 mb-1">Commercial Terms, Delivery Charge &amp; Tariffs</h3>
                <p class="text-xs text-slate-500 mb-4">Pricing in GBP/USD/EUR, Super Admin fixed delivery charge, and UK customs classification</p>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">HS Code (Customs Tariff) <span class="text-rose-500">*</span></label>
                        <input type="text" name="hs_code" value="{{ old('hs_code', '845710') }}" required 
                               placeholder="e.g. 845710, 850152, 848180"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-mono font-bold focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">B2B Min Qty Threshold <span class="text-rose-500">*</span></label>
                        <input type="number" name="b2b_min_qty" x-model="minQty" value="{{ old('b2b_min_qty') }}" required min="1" placeholder="e.g. 50 or 100"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                        <span class="text-[10px] text-slate-500 mt-0.5 block">Qty &ge; <span x-text="minQty || 'threshold'"></span> uses B2B price</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            B2B Bulk Price (<span x-text="minQty ? minQty + '+ Qty' : 'Bulk Qty'"></span>) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" step="0.01" name="b2b_price" value="{{ old('b2b_price', '400.00') }}" required 
                               class="w-full px-4 py-2.5 bg-emerald-50/50 border border-emerald-200 rounded-xl text-xs font-bold focus:ring-2 focus:ring-emerald-500 focus:bg-white focus:outline-none">
                        <span class="text-[10px] text-emerald-700 font-semibold mt-0.5 block">Lower rate for <span x-text="minQty ? minQty + '+ units' : 'bulk units'"></span></span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            B2C Retail Price (&lt; <span x-text="minQty ? minQty + ' Qty' : 'Min Qty'"></span>) <span class="text-rose-500">*</span>
                        </label>
                        <input type="number" step="0.01" name="b2c_price" value="{{ old('b2c_price', '500.00') }}" required 
                               class="w-full px-4 py-2.5 bg-amber-50/50 border border-amber-200 rounded-xl text-xs font-bold focus:ring-2 focus:ring-amber-500 focus:bg-white focus:outline-none">
                        <span class="text-[10px] text-amber-700 font-semibold mt-0.5 block">Higher rate for &lt; <span x-text="minQty || 'Min Qty'"></span> units</span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Currency <span class="text-rose-500">*</span></label>
                        <select name="currency" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                            <option value="GBP" {{ old('currency') === 'GBP' ? 'selected' : '' }}>GBP (£)</option>
                            <option value="USD" {{ old('currency') === 'USD' ? 'selected' : '' }}>USD ($)</option>
                            <option value="EUR" {{ old('currency') === 'EUR' ? 'selected' : '' }}>EUR (€)</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Minimum Order Qty (MOQ) <span class="text-rose-500">*</span></label>
                        <input type="number" name="moq" value="{{ old('moq', 1) }}" required min="1" 
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Unit of Measurement <span class="text-rose-500">*</span></label>
                        <input type="text" name="unit" value="{{ old('unit', 'Units') }}" required 
                               placeholder="Units, Pieces, Sets, Metric Ton"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Country of Origin <span class="text-rose-500">*</span></label>
                        <input type="text" name="origin_country" value="{{ old('origin_country', 'India') }}" required 
                               placeholder="India, China, Germany"
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Approx Weight (KG)</label>
                        <input type="number" step="0.1" name="weight_kg" value="{{ old('weight_kg', 50) }}" 
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Production Lead Time (Days)</label>
                        <input type="number" name="lead_time_days" value="{{ old('lead_time_days', 14) }}" 
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    </div>

                    <div class="sm:col-span-3 p-4 rounded-2xl bg-blue-50/60 border border-blue-200 space-y-3">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-1">
                            <h4 class="text-xs font-black text-slate-900 flex items-center">
                                <i class="fa-solid fa-truck text-brand-700 mr-2"></i> Super Admin Fixed Delivery Charge &amp; Supplier Rule
                            </h4>
                            <span class="text-[10px] font-bold text-brand-700">Paid by Buyer unless Supplier offers Free Delivery</span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Fixed Delivery Charge (£) <span class="text-rose-500">*</span></label>
                                <input type="number" step="0.01" min="0" name="delivery_charge" value="{{ old('delivery_charge', '0.00') }}" required
                                       class="w-full px-4 py-2.5 bg-white border border-blue-200 rounded-xl text-xs font-bold text-slate-900 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                                <span class="text-[10px] text-slate-500 mt-0.5 block">Fixed by Super Admin for this product</span>
                            </div>

                            <div>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Supplier Free-Delivery Offer</label>
                                <select name="delivery_charge_mode" x-model="deliveryMode" class="w-full px-4 py-2.5 bg-white border border-blue-200 rounded-xl text-xs font-bold text-slate-800 focus:ring-2 focus:ring-brand-500 focus:outline-none">
                                    <option value="standard">Standard (Buyer Pays Delivery)</option>
                                    <option value="free_above_qty">Free Delivery Above X+ Qty (Supplier Covers)</option>
                                    <option value="always_free">Always Free for All Buyers (Supplier Covers)</option>
                                </select>
                            </div>

                            <div x-show="deliveryMode === 'free_above_qty'" x-cloak>
                                <label class="block text-xs font-bold text-slate-700 mb-1">Free Delivery Min Qty <span class="text-rose-500">*</span></label>
                                <input type="number" min="1" name="free_delivery_min_qty" value="{{ old('free_delivery_min_qty', 100) }}" :required="deliveryMode === 'free_above_qty'"
                                       placeholder="e.g. 100"
                                       class="w-full px-4 py-2.5 bg-white border border-emerald-300 rounded-xl text-xs font-bold text-emerald-900 focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                                <span class="text-[10px] text-emerald-700 font-semibold mt-0.5 block">Buyer pays £0 delivery at this qty+</span>
                            </div>
                        </div>
                    </div>

                    <div class="sm:col-span-3">
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Product Image (Choose File)</label>
                        <div class="flex flex-col sm:flex-row items-center gap-4 p-4 border-2 border-dashed border-slate-300 hover:border-brand-500 rounded-2xl bg-slate-50 transition">
                            <div class="relative w-28 h-28 rounded-xl bg-white border border-slate-200 overflow-hidden flex-shrink-0 flex items-center justify-center shadow-sm">
                                <img id="imagePreview" src="https://images.unsplash.com/photo-1581092160607-ee22621dd758?w=800&q=80" alt="Preview" class="w-full h-full object-cover">
                            </div>

                            <div class="flex-1 text-center sm:text-left space-y-2">
                                <div>
                                    <label for="imageUpload" class="inline-flex items-center space-x-2 px-4 py-2.5 bg-brand-700 hover:bg-brand-800 text-white text-xs font-bold rounded-xl cursor-pointer shadow-sm transition">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                        <span>Choose Image</span>
                                    </label>
                                    <input type="file" id="imageUpload" name="image" accept="image/*" class="hidden" onchange="previewProductImage(this)">
                                    <span id="fileNameDisplay" class="block sm:inline sm:ml-3 text-xs text-slate-500 mt-2 sm:mt-0 font-medium">No file chosen (JPG, PNG, WEBP, GIF up to 10MB)</span>
                                </div>
                                <p class="text-[11px] text-slate-400">Select an image file from your device. Image will be uploaded directly to the server.</p>
                            </div>
                        </div>
                        @error('image')
                            <p class="text-xs text-rose-600 mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <hr class="border-slate-100">

            <!-- Section 3: Descriptions & Options -->
            <div>
                <h3 class="text-sm font-black text-slate-900 mb-1">Specifications & Scope</h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Short Description <span class="text-rose-500">*</span></label>
                        <input type="text" name="short_description" value="{{ old('short_description') }}" required 
                               placeholder="Brief one-line summary for product card..."
                               class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Full Technical Description</label>
                        <textarea name="full_description" rows="4" 
                                  placeholder="Detailed technical parameters, industrial standards (ISO, CE), motor power, tolerance, etc."
                                  class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-medium focus:ring-2 focus:ring-brand-500 focus:bg-white focus:outline-none">{{ old('full_description') }}</textarea>
                    </div>

                    <div class="flex flex-wrap gap-6 pt-2">
                        <label class="flex items-center space-x-2.5 cursor-pointer">
                            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured') ? 'checked' : '' }}
                                   class="w-4 h-4 text-brand-600 rounded border-slate-300 focus:ring-brand-500">
                            <span class="text-xs font-bold text-slate-700">Feature on Homepage Showcase</span>
                        </label>

                        <label class="flex items-center space-x-2.5 cursor-pointer">
                            <input type="checkbox" name="direct_purchase_enabled" value="1" {{ old('direct_purchase_enabled', true) ? 'checked' : '' }}
                                   class="w-4 h-4 text-emerald-600 rounded border-slate-300 focus:ring-emerald-500">
                            <span class="text-xs font-bold text-slate-700">Enable Direct "Add to Cart" Purchase</span>
                        </label>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('admin.products') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-600 hover:bg-slate-50 transition">
                    Cancel
                </a>
                <button type="submit" class="px-6 py-2.5 bg-brand-700 hover:bg-brand-800 text-white font-bold rounded-xl text-xs transition shadow-md flex items-center space-x-2">
                    <i class="fa-solid fa-check"></i>
                    <span>Publish Product</span>
                </button>
            </div>

        </form>
    </div>

</div>
@endsection

@push('scripts')
<script>
function previewProductImage(input) {
    if (input.files && input.files[0]) {
        const file = input.files[0];
        const fileNameDisplay = document.getElementById('fileNameDisplay');
        const imagePreview = document.getElementById('imagePreview');
        if (fileNameDisplay) {
            fileNameDisplay.textContent = file.name + ' (' + (file.size / 1024).toFixed(1) + ' KB)';
            fileNameDisplay.classList.remove('text-slate-500');
            fileNameDisplay.classList.add('text-brand-600', 'font-bold');
        }
        const reader = new FileReader();
        reader.onload = function(e) {
            if (imagePreview) {
                imagePreview.src = e.target.result;
            }
        };
        reader.readAsDataURL(file);
    }
}
</script>
@endpush
