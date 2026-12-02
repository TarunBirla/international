@extends('layouts.app')

@section('title', 'Products Catalogue — Mart')

@section('content')
<div class="bg-white border-b border-slate-100 py-4 lg:py-6">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <div class="flex items-center space-x-2 text-xs text-slate-500 mb-1.5 lg:mb-2">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <span>/</span>
            <span class="text-slate-900 font-semibold">Products Catalogue</span>
        </div>
        <h1 class="text-lg lg:text-3xl font-black text-slate-900 tracking-tight">Industrial Products & Machinery</h1>
        <p class="text-slate-600 text-xs sm:text-sm mt-0.5 lg:mt-1">Browse {{ $products->total() }} verified products from certified manufacturers in India, China and Europe.</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-4 lg:py-8" x-data="{ filtersOpen: false }">

    <!-- Mobile App Quick Filter Chips & Sort Bar (< 1024px) -->
    <div class="lg:hidden flex items-center gap-2 overflow-x-auto no-scrollbar mobile-scroll-rail pb-3 mb-2">
        <button @click="filtersOpen = true"
                type="button"
                class="flex-shrink-0 inline-flex items-center space-x-1.5 px-3.5 py-2 rounded-full bg-brand-700 text-white text-xs font-bold shadow-xs active:scale-95 transition">
            <i class="fa-solid fa-sliders text-[11px]"></i>
            <span>Filters</span>
            @if(request()->anyFilled(['q', 'category', 'country', 'min_price', 'max_price', 'max_moq', 'verified', 'direct_purchase', 'city']))
                <span class="w-2 h-2 rounded-full bg-amber-300"></span>
            @endif
        </button>

        <a href="{{ request()->fullUrlWithQuery(['verified' => request('verified') ? null : 1]) }}"
           class="flex-shrink-0 inline-flex items-center space-x-1 px-3 py-2 rounded-full text-xs font-bold border transition active:scale-95 {{ request('verified') ? 'bg-emerald-50 border-emerald-500 text-emerald-700' : 'bg-white border-slate-200 text-slate-700' }}">
            <i class="fa-solid fa-circle-check text-[11px] {{ request('verified') ? 'text-emerald-600' : 'text-slate-400' }}"></i>
            <span>Verified</span>
        </a>

        <a href="{{ request()->fullUrlWithQuery(['direct_purchase' => request('direct_purchase') ? null : 1]) }}"
           class="flex-shrink-0 inline-flex items-center space-x-1 px-3 py-2 rounded-full text-xs font-bold border transition active:scale-95 {{ request('direct_purchase') ? 'bg-brand-50 border-brand-500 text-brand-700' : 'bg-white border-slate-200 text-slate-700' }}">
            <i class="fa-solid fa-bolt text-[11px] {{ request('direct_purchase') ? 'text-brand-600' : 'text-slate-400' }}"></i>
            <span>Direct Buy</span>
        </a>

        <a href="{{ request()->fullUrlWithQuery(['sort' => 'price_asc']) }}"
           class="flex-shrink-0 px-3 py-2 rounded-full text-xs font-bold border transition active:scale-95 {{ request('sort') == 'price_asc' ? 'bg-brand-50 border-brand-500 text-brand-700' : 'bg-white border-slate-200 text-slate-700' }}">
            Price: Low-High
        </a>

        @if(request()->anyFilled(['q', 'category', 'country', 'min_price', 'max_price', 'max_moq', 'verified', 'direct_purchase', 'city', 'sort']))
            <a href="{{ route('products.index') }}"
               class="flex-shrink-0 px-3 py-2 rounded-full text-xs font-bold bg-rose-50 border border-rose-200 text-rose-600 active:scale-95 transition">
                Reset
            </a>
        @endif
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6 lg:gap-8">
        
        <!-- Left Column: Filters Sidebar (Bottom Sheet on Mobile, Sticky Sidebar on Desktop) -->
        <div class="lg:col-span-1">
            <!-- Mobile Bottom-Sheet Backdrop -->
            <div x-show="filtersOpen"
                 x-transition:enter="transition-opacity ease-out duration-200"
                 x-transition:enter-start="opacity-0"
                 x-transition:enter-end="opacity-100"
                 x-transition:leave="transition-opacity ease-in duration-150"
                 x-transition:leave-start="opacity-100"
                 x-transition:leave-end="opacity-0"
                 @click="filtersOpen = false"
                 x-cloak
                 class="lg:hidden fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50"></div>

            <div class="bg-white border border-slate-200 p-5 shadow-2xl lg:shadow-sm lg:sticky lg:top-24 space-y-5 lg:space-y-6 fixed inset-x-0 bottom-0 z-50 rounded-t-3xl max-h-[85vh] overflow-y-auto lg:static lg:rounded-2xl lg:max-h-none lg:overflow-visible"
                 :class="filtersOpen ? 'block' : 'hidden lg:block'">
                <div class="lg:hidden flex justify-center -mt-2 mb-1">
                    <span class="w-10 h-1 rounded-full bg-slate-300"></span>
                </div>
                <div class="flex items-center justify-between pb-3 border-b border-slate-100">
                    <h2 class="text-sm font-extrabold text-slate-900 flex items-center">
                        <i class="fa-solid fa-filter text-brand-700 mr-2"></i> Filters
                    </h2>
                    <div class="flex items-center space-x-3">
                        <a href="{{ route('products.index') }}" class="text-xs text-brand-700 hover:underline font-semibold">Reset</a>
                        <button type="button" @click="filtersOpen = false" class="lg:hidden w-7 h-7 rounded-lg bg-slate-100 text-slate-500 flex items-center justify-center">
                            <i class="fa-solid fa-xmark text-xs"></i>
                        </button>
                    </div>
                </div>

                <form action="{{ route('products.index') }}" method="GET" class="space-y-5">
                    <!-- Search input -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Keyword</label>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Part name, HS code..." class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                    </div>

                    <!-- Category Filter -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Category</label>
                        <select name="category" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') == $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Origin Country Filter -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Manufacturing Country</label>
                        <select name="country" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs focus:ring-2 focus:ring-brand-500 focus:outline-none">
                            <option value="">All Countries</option>
                            @foreach($countries as $country)
                                <option value="{{ $country }}" {{ request('country') == $country ? 'selected' : '' }}>
                                    {{ $country }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Price Range -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Price Range (£)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" name="min_price" value="{{ request('min_price') }}" placeholder="Min £" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                            <input type="number" name="max_price" value="{{ request('max_price') }}" placeholder="Max £" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                        </div>
                    </div>

                    <!-- Max MOQ -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1.5">Max Minimum Order (MOQ)</label>
                        <input type="number" name="max_moq" value="{{ request('max_moq') }}" placeholder="e.g. 50" class="w-full px-3 py-2 rounded-xl border border-slate-200 text-xs">
                    </div>

                    <!-- Checkboxes -->
                    <div class="space-y-2 pt-2 border-t border-slate-100">
                        <label class="flex items-center space-x-2 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="verified" value="1" {{ request('verified') ? 'checked' : '' }} class="w-4 h-4 text-brand-700 rounded border-slate-300">
                            <span>Verified Manufacturers Only</span>
                        </label>
                        <label class="flex items-center space-x-2 text-xs font-semibold text-slate-700 cursor-pointer">
                            <input type="checkbox" name="direct_purchase" value="1" {{ request('direct_purchase') ? 'checked' : '' }} class="w-4 h-4 text-brand-700 rounded border-slate-300">
                            <span>Direct Buy (Cart Enabled)</span>
                        </label>
                    </div>

                    <button type="submit" class="w-full py-2.5 bg-brand-700 hover:bg-brand-800 text-white font-bold rounded-xl text-xs transition shadow-sm">
                        Apply Filters
                    </button>
                </form>
            </div>
        </div>

        <!-- Right Column: Products List & Sorting -->
        <div class="lg:col-span-3 space-y-6">
            <!-- Top Bar: Results Count & Sort -->
            <div class="bg-white rounded-2xl border border-slate-200 p-4 shadow-sm flex flex-col sm:flex-row justify-between items-center gap-3">
                <span class="text-xs font-bold text-slate-700">
                    Showing <span class="text-brand-700">{{ $products->firstItem() ?? 0 }} - {{ $products->lastItem() ?? 0 }}</span> of {{ $products->total() }} Products
                </span>

                <div class="flex items-center space-x-2 text-xs font-semibold text-slate-600">
                    <span>Sort by:</span>
                    <form action="{{ route('products.index') }}" method="GET" id="sortForm">
                        @foreach(request()->except('sort') as $key => $val)
                            @if(is_array($val))
                                @foreach($val as $subVal)
                                    <input type="hidden" name="{{ $key }}[]" value="{{ $subVal }}">
                                @endforeach
                            @else
                                <input type="hidden" name="{{ $key }}" value="{{ $val }}">
                            @endif
                        @endforeach
                        <select name="sort" onchange="document.getElementById('sortForm').submit()" class="bg-slate-50 px-3 py-1.5 rounded-lg border border-slate-200 text-xs font-bold text-slate-800 focus:outline-none cursor-pointer">
                            <option value="latest" {{ request('sort') == 'latest' ? 'selected' : '' }}>Latest Listings</option>
                            <option value="price_asc" {{ request('sort') == 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                            <option value="price_desc" {{ request('sort') == 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
                            <option value="views" {{ request('sort') == 'views' ? 'selected' : '' }}>Most Viewed</option>
                        </select>
                    </form>
                </div>
            </div>

            <!-- Products Grid -->
            @if($products->isEmpty())
                <div class="bg-white rounded-3xl p-12 text-center border border-slate-200">
                    <i class="fa-solid fa-box-open text-4xl text-slate-300 mb-3 block"></i>
                    <h3 class="text-lg font-bold text-slate-800">No products match your filters</h3>
                    <p class="text-slate-500 text-xs mt-1">Try resetting or broadening your filter criteria.</p>
                    <a href="{{ route('products.index') }}" class="inline-block mt-4 px-4 py-2 bg-brand-700 text-white font-bold rounded-xl text-xs">Reset All Filters</a>
                </div>
            @else
                <div class="grid grid-cols-2 sm:grid-cols-2 xl:grid-cols-3 gap-3 sm:gap-6">
                    @foreach($products as $product)
                        <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition duration-200 flex flex-col justify-between group">
                            <div>
                                <!-- Image & Tags -->
                                <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                                    <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
                                        <img src="{{ $product->main_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                                    </a>
                                    
                                    <div class="absolute top-1.5 left-1.5 sm:top-2.5 sm:left-2.5 bg-white/95 backdrop-blur-sm px-2 py-0.5 sm:px-2.5 sm:py-1 rounded-full text-[10px] sm:text-[11px] font-bold text-slate-800 shadow-sm flex items-center space-x-1">
                                        <span>{{ $product->country_flag }}</span>
                                        <span class="hidden sm:inline">{{ $product->origin_country }}</span>
                                    </div>

                                    <div class="absolute top-1.5 right-1.5 sm:top-2.5 sm:right-2.5 z-10">
                                        <x-wishlist-button :product-id="$product->id" />
                                    </div>

                                    @if($product->company && $product->company->is_verified)
                                        <div class="absolute bottom-1.5 left-1.5 sm:bottom-2 sm:left-2.5 bg-emerald-600/95 text-white px-1.5 py-0.5 rounded text-[8px] sm:text-[10px] font-bold uppercase shadow">
                                            Verified
                                        </div>
                                    @endif
                                </div>

                                <div class="p-2.5 sm:p-4">
                                    <span class="text-[9px] sm:text-[10px] font-mono font-bold text-slate-400 block mb-0.5 sm:mb-1">HS: {{ $product->hs_code }}</span>
                                    <h3 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug hover:text-brand-700 transition line-clamp-2 mb-1 min-h-[32px] sm:min-h-[38px]">
                                        <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                                    </h3>
                                    
                                    <div class="text-[10px] sm:text-xs text-slate-500 mb-2 sm:mb-3 truncate">
                                        <span class="hidden sm:inline">By </span><strong class="text-slate-700">{{ $product->company->company_name ?? 'Industrial Supplier' }}</strong>
                                    </div>

                                    <div class="bg-slate-50 p-2 sm:p-2.5 rounded-xl border border-slate-100 mb-2 sm:mb-3">
                                        <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-0.5 sm:gap-1">
                                            <div>
                                                @if($product->price_on_request)
                                                    <span class="text-[11px] sm:text-xs font-extrabold text-amber-600">Price on Request</span>
                                                @else
                                                    <span class="text-xs sm:text-base font-black text-slate-900">£{{ number_format($product->b2b_price, 2) }}</span>
                                                    <span class="text-[9px] sm:text-[10px] text-slate-500">/ {{ $product->unit }}</span>
                                                @endif
                                            </div>
                                            <div class="text-[9px] sm:text-[11px] font-semibold text-slate-500">
                                                MOQ: <span class="text-slate-900 font-bold">{{ $product->moq }}</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="p-2.5 sm:p-4 pt-0 grid grid-cols-2 gap-1.5 sm:gap-2">
                                <a href="{{ route('products.show', $product->slug) }}" class="text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                                    Details
                                </a>

                                @if($product->direct_purchase_enabled && !$product->price_on_request)
                                    @auth
                                        <form action="{{ route('cart.add') }}" method="POST">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $product->id }}">
                                            <input type="hidden" name="quantity" value="{{ $product->moq }}">
                                            <button type="submit" class="w-full text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold bg-brand-700 hover:bg-brand-800 text-white transition flex items-center justify-center space-x-1 cursor-pointer">
                                                <i class="fa-solid fa-cart-plus text-[9px] sm:text-[10px]"></i>
                                                <span>Buy</span>
                                            </button>
                                        </form>
                                    @else
                                        <a href="{{ route('login') }}" class="w-full text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold bg-brand-700 hover:bg-brand-800 text-white transition flex items-center justify-center space-x-1">
                                            <i class="fa-solid fa-cart-plus text-[9px] sm:text-[10px]"></i>
                                            <span>Buy</span>
                                        </a>
                                    @endauth
                                @else
                                    <button type="button" 
                                            onclick="window.openRfqModal('{{ addslashes($product->name) }}')" 
                                            class="text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white transition cursor-pointer">
                                        Get Latest Price
                                    </button>
                                @endif
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Pagination -->
                <div class="mt-8">
                    {{ $products->links() }}
                </div>
            @endif

        </div>

    </div>
</div>
@endsection
