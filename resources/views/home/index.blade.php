@extends('layouts.app')

@section('title', 'Mart — B2B Marketplace & Online Industrial Sourcing')
@section('meta_description', 'Connect with 150,000+ verified B2B manufacturers and wholesale suppliers. Post requirements, get instant quotations, and trade with confidence.')

@section('content')

<!-- ========================================================================= -->
<!-- 1. HERO SECTION: 3-Column IndiaMART Layout (Sidebar + Slider + Quick RFQ) -->
<!-- ========================================================================= -->
<section class="bg-slate-50 border-b border-slate-200 py-4 sm:py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-5 items-stretch">
            
            <!-- LEFT COLUMN (Col 3): Vertical Category Sidebar -->
            <div class="hidden lg:block lg:col-span-3">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-xs h-full flex flex-col justify-between overflow-hidden">
                    <div class="p-3.5 bg-gradient-to-r from-slate-900 to-blue-950 text-white flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-layer-group text-amber-400 text-sm"></i>
                            <h2 class="text-xs font-black uppercase tracking-wider">Top Industries</h2>
                        </div>
                        <span class="text-[10px] bg-white/20 px-2 py-0.5 rounded-full font-bold">B2B Sourcing</span>
                    </div>

                    <!-- Category Vertical List -->
                    <ul class="divide-y divide-slate-100 flex-1 text-xs">
                        @php
                            $sidebarCats = isset($allParentCategories) && $allParentCategories->count() > 0 
                                ? $allParentCategories->take(9) 
                                : (isset($coreCategories) ? $coreCategories->take(9) : []);
                            
                            $catIcons = [
                                'fa-solid fa-gears',
                                'fa-solid fa-bolt',
                                'fa-solid fa-box-open',
                                'fa-solid fa-flask',
                                'fa-solid fa-trowel-bricks',
                                'fa-solid fa-microchip',
                                'fa-solid fa-shirt',
                                'fa-solid fa-truck-ramp-box',
                                'fa-solid fa-wrench'
                            ];
                        @endphp

                        @forelse($sidebarCats as $index => $cat)
                            <li>
                                <a href="{{ route('categories.show', $cat->slug) }}" 
                                   class="group flex items-center justify-between px-3.5 py-2.5 hover:bg-blue-50 transition text-slate-700 hover:text-blue-700">
                                    <div class="flex items-center space-x-2.5 truncate">
                                        <span class="w-6 h-6 rounded-lg bg-slate-100 text-slate-500 group-hover:bg-blue-100 group-hover:text-blue-700 flex items-center justify-center flex-shrink-0 transition">
                                            <i class="{{ $catIcons[$index % count($catIcons)] }} text-[11px]"></i>
                                        </span>
                                        <span class="font-semibold truncate">{{ $cat->name }}</span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-[10px] text-slate-300 group-hover:text-blue-600 group-hover:translate-x-0.5 transition flex-shrink-0 ml-1"></i>
                                </a>
                            </li>
                        @empty
                            <li class="p-3 text-slate-400 text-xs italic">Explore online catalog &rarr;</li>
                        @endforelse
                    </ul>

                    <!-- All Categories Bottom Link -->
                    <div class="p-2.5 bg-slate-50 border-t border-slate-100 text-center">
                        <a href="{{ route('categories.index') }}" class="text-xs font-bold text-blue-700 hover:text-blue-800 transition inline-flex items-center space-x-1">
                            <span>View All Categories</span>
                            <i class="fa-solid fa-arrow-right text-[10px]"></i>
                        </a>
                    </div>
                </div>
            </div>

            <!-- CENTER COLUMN (Col 6): Interactive Banner Slider -->
            <div class="lg:col-span-6 relative flex flex-col">
                <div id="heroSlider" class="relative rounded-2xl overflow-hidden shadow-sm flex-1 min-h-[340px] sm:min-h-[380px] bg-slate-900 text-white">
                    
                    <!-- Slide 1 -->
                    <div class="hero-slide active absolute inset-0 transition-opacity duration-700 ease-in-out opacity-100 flex items-center p-6 sm:p-10 bg-gradient-to-tr from-slate-950 via-blue-950 to-blue-900">
                        <div class="relative z-10 max-w-lg space-y-3 sm:space-y-4">
                            <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-amber-500/20 text-amber-300 border border-amber-400/30">
                                <span class="w-2 h-2 rounded-full bg-amber-400 animate-pulse"></span>
                                <span>Global Wholesale Marketplace</span>
                            </span>
                            <h1 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-tight">
                                Find & Buy Products from <span class="text-amber-400">Verified Manufacturers</span>
                            </h1>
                            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed max-w-md">
                                Connect directly with 150,000+ verified factories. Direct factory prices, ISO standard quality & secure trade.
                            </p>
                            <div class="pt-2 flex flex-wrap items-center gap-2.5">
                                <button type="button" 
                                        onclick="openRequirementModal()" 
                                        class="px-5 py-2.5 bg-amber-500 hover:bg-amber-600 text-slate-950 font-black text-xs sm:text-sm rounded-xl shadow-md transition transform active:scale-95 flex items-center space-x-2">
                                    <i class="fa-solid fa-bolt"></i>
                                    <span>Post Requirement</span>
                                </button>
                                <a href="{{ route('products.index') }}" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm rounded-xl transition border border-white/20">
                                    Explore Catalog
                                </a>
                            </div>
                        </div>
                        <!-- Background Pattern / Accent -->
                        <div class="absolute right-0 bottom-0 opacity-15 pointer-events-none text-[180px] -mr-8 -mb-12">
                            <i class="fa-solid fa-industry"></i>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="hero-slide absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none flex items-center p-6 sm:p-10 bg-gradient-to-tr from-slate-950 via-indigo-950 to-brand-800">
                        <div class="relative z-10 max-w-lg space-y-3 sm:space-y-4">
                            <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-emerald-500/20 text-emerald-300 border border-emerald-400/30">
                                <i class="fa-solid fa-shield-check"></i>
                                <span>Verified Exporters & Suppliers</span>
                            </span>
                            <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-tight">
                                Source Directly from <span class="text-emerald-400">Factory Production Lines</span>
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed max-w-md">
                                Industrial machinery, electrical switchgear, steel billets, building materials & chemical solvents at wholesale rates.
                            </p>
                            <div class="pt-2 flex flex-wrap items-center gap-2.5">
                                <button type="button" 
                                        onclick="openRequirementModal()" 
                                        class="px-5 py-2.5 bg-emerald-500 hover:bg-emerald-600 text-slate-950 font-black text-xs sm:text-sm rounded-xl shadow-md transition transform active:scale-95 flex items-center space-x-2">
                                    <i class="fa-solid fa-paper-plane"></i>
                                    <span>Get Free Quotes</span>
                                </button>
                                <a href="{{ route('suppliers.index') }}" class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm rounded-xl transition border border-white/20">
                                    Browse Suppliers
                                </a>
                            </div>
                        </div>
                        <div class="absolute right-0 bottom-0 opacity-15 pointer-events-none text-[180px] -mr-8 -mb-12">
                            <i class="fa-solid fa-gears"></i>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="hero-slide absolute inset-0 transition-opacity duration-700 ease-in-out opacity-0 pointer-events-none flex items-center p-6 sm:p-10 bg-gradient-to-tr from-slate-950 via-slate-900 to-blue-900">
                        <div class="relative z-10 max-w-lg space-y-3 sm:space-y-4">
                            <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-blue-500/20 text-blue-300 border border-blue-400/30">
                                <i class="fa-solid fa-clock"></i>
                                <span>Quotes within 24 Hours</span>
                            </span>
                            <h2 class="text-2xl sm:text-4xl font-black text-white tracking-tight leading-tight">
                                Compare Quotes & <span class="text-blue-300">Save up to 30%</span> on Bulk Orders
                            </h2>
                            <p class="text-xs sm:text-sm text-slate-200 leading-relaxed max-w-md">
                                Tell us your product specifications. Multiple verified sellers compete to give you the most aggressive price.
                            </p>
                            <div class="pt-2 flex flex-wrap items-center gap-2.5">
                                <button type="button" 
                                        onclick="openRequirementModal()" 
                                        class="px-5 py-2.5 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-slate-950 font-black text-xs sm:text-sm rounded-xl shadow-md transition transform active:scale-95 flex items-center space-x-2">
                                    <i class="fa-solid fa-bolt"></i>
                                    <span>Request Instant RFQ</span>
                                </button>
                            </div>
                        </div>
                        <div class="absolute right-0 bottom-0 opacity-15 pointer-events-none text-[180px] -mr-8 -mb-12">
                            <i class="fa-solid fa-handshake"></i>
                        </div>
                    </div>

                    <!-- Slider Arrow Controls -->
                    <button type="button" 
                            onclick="prevSlide()" 
                            class="absolute left-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center transition focus:outline-none z-20" 
                            aria-label="Previous Slide">
                        <i class="fa-solid fa-chevron-left text-xs"></i>
                    </button>
                    <button type="button" 
                            onclick="nextSlide()" 
                            class="absolute right-2.5 top-1/2 -translate-y-1/2 w-8 h-8 rounded-full bg-black/40 hover:bg-black/70 text-white flex items-center justify-center transition focus:outline-none z-20" 
                            aria-label="Next Slide">
                        <i class="fa-solid fa-chevron-right text-xs"></i>
                    </button>

                    <!-- Slider Dot Indicators -->
                    <div class="absolute bottom-3 left-1/2 -translate-x-1/2 flex space-x-1.5 z-20">
                        <button type="button" onclick="goToSlide(0)" class="slide-dot w-2 h-2 rounded-full bg-amber-400 transition" aria-label="Slide 1"></button>
                        <button type="button" onclick="goToSlide(1)" class="slide-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/80 transition" aria-label="Slide 2"></button>
                        <button type="button" onclick="goToSlide(2)" class="slide-dot w-2 h-2 rounded-full bg-white/40 hover:bg-white/80 transition" aria-label="Slide 3"></button>
                    </div>
                </div>
            </div>

            <!-- RIGHT COLUMN (Col 3): "Post Your Requirement" Card (IndiaMART Style) -->
            <div class="lg:col-span-3">
                <div class="bg-white rounded-2xl border-2 border-amber-400/40 shadow-sm p-4 sm:p-5 h-full flex flex-col justify-between relative overflow-hidden">
                    <!-- Accent top badge -->
                    <div class="flex items-center justify-between mb-2">
                        <div class="flex items-center space-x-1.5">
                            <span class="w-2 h-2 rounded-full bg-emerald-500 animate-ping"></span>
                            <span class="text-[10px] font-black uppercase text-amber-600 tracking-wider">Fast Sourcing</span>
                        </div>
                        <span class="text-[10px] font-bold bg-slate-100 text-slate-600 px-2 py-0.5 rounded-full">100% Free</span>
                    </div>

                    <div>
                        <h2 class="text-base sm:text-lg font-black text-slate-900 leading-snug">
                            Post Your Requirement
                        </h2>
                        <p class="text-[11px] text-slate-500 mt-0.5 mb-3">
                            Tell us what you need. Receive customized quotes from verified suppliers.
                        </p>

                        <!-- Quick Form -->
                        <form id="heroQuickForm" onsubmit="handleHeroQuickSubmit(event)" class="space-y-2.5">
                            <!-- Product Name -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                    Product Name <span class="text-rose-500">*</span>
                                </label>
                                <input type="text" 
                                       id="hero_product_name" 
                                       required 
                                       placeholder="e.g. Hydraulic Press, TMT Steel..." 
                                       class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-1 focus:ring-blue-100 focus:outline-none transition font-medium">
                            </div>

                            <!-- Quantity & Unit -->
                            <div class="grid grid-cols-2 gap-2">
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                        Quantity <span class="text-rose-500">*</span>
                                    </label>
                                    <input type="number" 
                                           id="hero_quantity" 
                                           required 
                                           min="1" 
                                           placeholder="10" 
                                           class="w-full px-3 py-2 text-xs rounded-xl border border-slate-300 focus:border-blue-600 focus:ring-1 focus:ring-blue-100 focus:outline-none transition font-medium">
                                </div>
                                <div>
                                    <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                        Unit
                                    </label>
                                    <select id="hero_unit" 
                                            class="w-full px-2 py-2 text-xs rounded-xl border border-slate-300 focus:border-blue-600 focus:outline-none transition bg-white font-medium cursor-pointer">
                                        <option value="Pieces">Pieces</option>
                                        <option value="Units">Units</option>
                                        <option value="Kg">Kg</option>
                                        <option value="Tons">Tons</option>
                                        <option value="Meters">Meters</option>
                                        <option value="Sets">Sets</option>
                                    </select>
                                </div>
                            </div>

                            <!-- Mobile Number -->
                            <div>
                                <label class="block text-[11px] font-bold text-slate-700 mb-1">
                                    Mobile Number <span class="text-rose-500">*</span>
                                </label>
                                <div class="flex rounded-xl border border-slate-300 overflow-hidden focus-within:border-blue-600 transition">
                                    <span class="bg-slate-100 text-slate-600 text-[11px] font-bold px-2 py-2 border-r border-slate-300 flex items-center">
                                        +91
                                    </span>
                                    <input type="tel" 
                                           id="hero_mobile" 
                                           required 
                                           maxlength="10" 
                                           placeholder="10-digit mobile" 
                                           class="w-full px-2.5 py-2 text-xs focus:outline-none font-medium">
                                </div>
                            </div>

                            <!-- Submit Button -->
                            <button type="submit" 
                                    class="w-full py-2.5 px-4 bg-gradient-to-r from-amber-500 via-amber-600 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-black rounded-xl text-xs sm:text-sm shadow-md transition transform active:scale-95 flex items-center justify-center space-x-1.5 mt-2 cursor-pointer">
                                <i class="fa-solid fa-bolt text-xs"></i>
                                <span>Get Instant Quotes</span>
                            </button>
                        </form>
                    </div>

                    <!-- Micro Trust Points -->
                    <div class="pt-3 border-t border-slate-100 grid grid-cols-2 gap-1 text-[10px] text-slate-500 font-semibold mt-3">
                        <div class="flex items-center space-x-1 truncate">
                            <i class="fa-solid fa-check text-emerald-600"></i>
                            <span>Verified Sellers</span>
                        </div>
                        <div class="flex items-center space-x-1 truncate">
                            <i class="fa-solid fa-shield text-blue-600"></i>
                            <span>Safe Trade</span>
                        </div>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 2. POPULAR CATEGORIES (Icon Grid - IndiaMART Style)                       -->
<!-- ========================================================================= -->
<section class="py-10 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-6 gap-2">
            <div>
                <span class="text-xs font-bold text-amber-600 uppercase tracking-wider block">Explore Industries</span>
                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Popular Categories</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">Explore key product categories for direct factory procurement.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="text-xs sm:text-sm font-bold text-blue-700 hover:text-blue-800 transition flex items-center space-x-1">
                <span>View All Categories</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <!-- 8 to 12 Category Cards Grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">
            @php
                $displayCategories = isset($coreCategories) && $coreCategories->count() > 0 
                    ? $coreCategories->take(10) 
                    : (isset($allParentCategories) ? $allParentCategories->take(10) : []);
            @endphp

            @foreach($displayCategories as $cat)
                <div class="bg-white rounded-2xl border border-slate-200 hover:border-blue-600 hover:shadow-md transition duration-200 flex flex-col justify-between overflow-hidden group">
                    <div>
                        <!-- Category Image / Thumbnail -->
                        <a href="{{ route('categories.show', $cat->slug) }}" class="block relative aspect-[4/3] bg-slate-100 overflow-hidden">
                            <img src="{{ $cat->image_url }}" 
                                 alt="{{ $cat->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300" 
                                 loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                        </a>

                        <div class="p-3">
                            <!-- Category Name -->
                            <h3 class="font-bold text-slate-900 text-xs sm:text-sm hover:text-blue-700 transition leading-snug line-clamp-1 mb-2">
                                <a href="{{ route('categories.show', $cat->slug) }}">{{ $cat->name }}</a>
                            </h3>

                            <!-- Subcategory Quick Links -->
                            <div class="space-y-1 pt-1.5 border-t border-slate-100">
                                @if($cat->subcategories && $cat->subcategories->count() > 0)
                                    @foreach($cat->subcategories->take(3) as $sub)
                                        <a href="{{ route('products.index', ['category' => $sub->slug]) }}" 
                                           class="flex items-center justify-between text-[11px] text-slate-600 hover:text-blue-700 transition py-0.5 group/sub">
                                            <span class="truncate">{{ $sub->name }}</span>
                                            <i class="fa-solid fa-angle-right text-[9px] text-slate-300 group-hover/sub:text-blue-600"></i>
                                        </a>
                                    @endforeach
                                @else
                                    <span class="text-[10px] text-slate-400 italic">Explore subcategories &rarr;</span>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="p-3 pt-0">
                        <a href="{{ route('categories.show', $cat->slug) }}" class="text-[11px] font-bold text-blue-700 hover:text-blue-900 inline-flex items-center space-x-1">
                            <span>Explore all</span>
                            <i class="fa-solid fa-arrow-right text-[9px]"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 3. TRENDING / TOP PRODUCTS CARDS (with "Get Best Price" button)           -->
<!-- ========================================================================= -->
<section class="py-10 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-6 gap-2">
            <div>
                <span class="text-xs font-bold text-amber-600 uppercase tracking-wider block">Wholesale Catalog</span>
                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Trending & Top Products</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">Verified listings from certified manufacturers ready for wholesale dispatch.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs sm:text-sm font-bold text-blue-700 hover:text-blue-800 transition flex items-center space-x-1">
                <span>View All Products</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <!-- Product Cards Grid: 2 cols mobile, 4-5 cols desktop -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">
            @if(isset($featuredProducts) && $featuredProducts->count() > 0)
                @foreach($featuredProducts as $product)
                    <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition duration-200 flex flex-col justify-between group">
                        <div>
                            <!-- Image Container -->
                            <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                                <img src="{{ $product->main_image }}" 
                                     alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                     loading="lazy">
                                
                                <!-- Origin Flag Badge -->
                                <div class="absolute top-1.5 left-1.5 bg-white/95 backdrop-blur-sm px-1.5 py-0.5 rounded text-[10px] font-bold text-slate-800 shadow-xs flex items-center space-x-1">
                                    <span>{{ $product->country_flag }}</span>
                                    <span class="hidden sm:inline">{{ $product->origin_country }}</span>
                                </div>

                                @if($product->company && $product->company->is_verified)
                                    <div class="absolute top-1.5 right-1.5 bg-emerald-600 text-white px-1.5 py-0.5 rounded text-[9px] font-bold uppercase shadow-xs flex items-center space-x-0.5">
                                        <i class="fa-solid fa-circle-check text-[9px]"></i>
                                        <span class="hidden sm:inline">Verified</span>
                                    </div>
                                @endif
                            </div>

                            <!-- Content -->
                            <div class="p-3">
                                <h3 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug hover:text-blue-700 transition line-clamp-2 mb-1 min-h-[32px] sm:min-h-[36px]">
                                    <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                                </h3>

                                <div class="text-[11px] text-slate-500 mb-2 truncate">
                                    <span class="hidden sm:inline">Seller: </span>
                                    <strong class="text-slate-700">{{ $product->company->company_name ?? 'Verified Manufacturer' }}</strong>
                                </div>

                                <!-- Price Box -->
                                <div class="bg-slate-50 p-2 rounded-xl border border-slate-100 mb-2.5">
                                    <div class="flex items-baseline justify-between">
                                        <div>
                                            <span class="text-xs sm:text-sm font-black text-slate-900">
                                                £{{ number_format($product->base_price, 2) }}
                                            </span>
                                            <span class="text-[10px] text-slate-500">/ {{ $product->unit }}</span>
                                        </div>
                                        <span class="text-[10px] font-semibold text-slate-500">
                                            MOQ: <strong class="text-slate-800">{{ $product->moq }}</strong>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Card Action: "Get Best Price" button (Opens modal with pre-filled product name!) -->
                        <div class="p-3 pt-0 space-y-1.5">
                            <button type="button" 
                                    onclick="openRequirementModal('{{ addslashes($product->name) }}')" 
                                    class="w-full py-2 px-2 bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white text-xs font-bold rounded-xl shadow-xs transition flex items-center justify-center space-x-1 cursor-pointer">
                                <i class="fa-solid fa-tag text-[10px]"></i>
                                <span>Get Best Price</span>
                            </button>
                            <a href="{{ route('products.show', $product->slug) }}" class="block text-center py-1 text-[11px] font-semibold text-slate-500 hover:text-blue-700 transition">
                                View Specifications &rarr;
                            </a>
                        </div>
                    </div>
                @endforeach
            @else
                <div class="col-span-full text-center py-8 text-slate-400 text-xs">
                    No featured products available at this moment.
                </div>
            @endif
        </div>

    </div>
</section>

<!-- ========================================================================= -->
<!-- 4. FEATURED SUPPLIERS / VERIFIED SELLERS                                 -->
<!-- ========================================================================= -->
@if(isset($verifiedSuppliers) && $verifiedSuppliers->count() > 0)
<section class="py-10 bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-6 gap-2">
            <div>
                <span class="text-xs font-bold text-amber-600 uppercase tracking-wider block">Audited Exporters</span>
                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Featured Verified Suppliers</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">Trust-audited manufacturers and trade partners with verified production capacity.</p>
            </div>
            <a href="{{ route('suppliers.index') }}" class="text-xs sm:text-sm font-bold text-blue-700 hover:text-blue-800 transition flex items-center space-x-1">
                <span>View All Suppliers</span>
                <i class="fa-solid fa-arrow-right text-xs"></i>
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            @foreach($verifiedSuppliers as $supplier)
                <div class="bg-white rounded-2xl border border-slate-200 p-4 hover:shadow-md hover:border-blue-500 transition duration-200 flex flex-col justify-between">
                    <div>
                        <!-- Header / Company info -->
                        <div class="flex items-start justify-between mb-3">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-xl bg-blue-50 border border-blue-200 text-blue-700 font-black text-sm flex items-center justify-center flex-shrink-0">
                                    {{ strtoupper(substr($supplier->company_name, 0, 2)) }}
                                </div>
                                <div>
                                    <h3 class="font-bold text-slate-900 text-sm hover:text-blue-700 transition line-clamp-1">
                                        <a href="{{ route('suppliers.show', $supplier->slug ?? $supplier->id) }}">{{ $supplier->company_name }}</a>
                                    </h3>
                                    <p class="text-[11px] text-slate-500 flex items-center space-x-1">
                                        <i class="fa-solid fa-location-dot text-slate-400"></i>
                                        <span>{{ $supplier->city ?? 'Industrial Hub' }}, {{ $supplier->country ?? 'Global' }}</span>
                                    </p>
                                </div>
                            </div>
                            <span class="px-2 py-0.5 bg-emerald-50 text-emerald-700 border border-emerald-200 rounded-full text-[10px] font-bold flex items-center space-x-1">
                                <i class="fa-solid fa-certificate"></i>
                                <span>Verified</span>
                            </span>
                        </div>

                        <p class="text-xs text-slate-600 line-clamp-2 mb-3">
                            {{ $supplier->description ?? 'Manufacturer of specialized industrial tools, machinery, and wholesale components.' }}
                        </p>

                        <!-- Highlights -->
                        <div class="grid grid-cols-2 gap-2 text-[11px] bg-slate-50 p-2.5 rounded-xl border border-slate-100 mb-3">
                            <div>
                                <span class="text-slate-400 block text-[10px]">Business Type</span>
                                <strong class="text-slate-700">{{ $supplier->business_type ?? 'OEM Factory' }}</strong>
                            </div>
                            <div>
                                <span class="text-slate-400 block text-[10px]">Active Products</span>
                                <strong class="text-slate-700">{{ $supplier->products ? $supplier->products->count() : 12 }}+ Items</strong>
                            </div>
                        </div>
                    </div>

                    <!-- Contact Supplier Button -->
                    <div>
                        <button type="button" 
                                onclick="openRequirementModal('Products from {{ addslashes($supplier->company_name) }}')" 
                                class="w-full py-2 px-3 bg-blue-50 hover:bg-blue-100 text-blue-800 font-bold text-xs rounded-xl transition flex items-center justify-center space-x-1.5 cursor-pointer">
                            <i class="fa-solid fa-paper-plane text-xs"></i>
                            <span>Contact Supplier & Get Quote</span>
                        </button>
                    </div>
                </div>
            @endforeach
        </div>

    </div>
</section>
@endif

<!-- ========================================================================= -->
<!-- 5. HOW IT WORKS (3 Simple Steps)                                         -->
<!-- ========================================================================= -->
<section class="py-12 bg-slate-50 border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="text-center max-w-xl mx-auto mb-10">
            <span class="text-xs font-bold text-amber-600 uppercase tracking-wider block">Simple 3-Step Process</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">How Mart Works</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1">Direct B2B sourcing made fast, simple, and transparent.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 relative">
            
            <!-- Step 1 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs text-center space-y-3 relative group hover:border-blue-500 transition">
                <div class="w-12 h-12 rounded-2xl bg-blue-100 text-blue-700 text-xl font-black flex items-center justify-center mx-auto shadow-xs">
                    1
                </div>
                <h3 class="font-bold text-slate-900 text-base">Post Your Requirement</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Tell us what product, machinery, or material you want to purchase, including required quantity and city.
                </p>
                <div class="pt-2">
                    <button type="button" 
                            onclick="openRequirementModal()" 
                            class="text-xs font-bold text-blue-700 hover:text-blue-900 transition inline-flex items-center space-x-1">
                        <span>Post Requirement Now</span>
                        <i class="fa-solid fa-arrow-right text-[10px]"></i>
                    </button>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs text-center space-y-3 relative group hover:border-amber-500 transition">
                <div class="w-12 h-12 rounded-2xl bg-amber-100 text-amber-700 text-xl font-black flex items-center justify-center mx-auto shadow-xs">
                    2
                </div>
                <h3 class="font-bold text-slate-900 text-base">Receive Verified Quotes</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Verified manufacturers and certified suppliers contact you directly with customized price quotations and delivery dates.
                </p>
                <div class="pt-2">
                    <span class="text-xs font-bold text-amber-600 inline-flex items-center space-x-1">
                        <i class="fa-solid fa-clock text-[10px]"></i>
                        <span>Within 24 Hours</span>
                    </span>
                </div>
            </div>

            <!-- Step 3 -->
            <div class="bg-white p-6 rounded-2xl border border-slate-200 shadow-xs text-center space-y-3 relative group hover:border-emerald-500 transition">
                <div class="w-12 h-12 rounded-2xl bg-emerald-100 text-emerald-700 text-xl font-black flex items-center justify-center mx-auto shadow-xs">
                    3
                </div>
                <h3 class="font-bold text-slate-900 text-base">Choose Supplier & Deal Directly</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Compare technical specifications, negotiate wholesale rates, inspect samples, and close the deal securely.
                </p>
                <div class="pt-2">
                    <span class="text-xs font-bold text-emerald-600 inline-flex items-center space-x-1">
                        <i class="fa-solid fa-handshake text-[10px]"></i>
                        <span>Direct Factory Rates</span>
                    </span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 6. TRUST STATS STRIP (Animated Counters)                                 -->
<!-- ========================================================================= -->
<section class="py-10 bg-gradient-to-r from-slate-900 via-blue-950 to-slate-900 text-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-6 text-center">
            
            <!-- Stat 1 -->
            <div class="space-y-1">
                <div class="text-2xl sm:text-4xl font-black text-amber-400 tracking-tight">
                    <span class="stat-counter" data-target="150000">150,000</span>+
                </div>
                <p class="text-xs sm:text-sm font-semibold text-slate-300">Verified Suppliers</p>
                <p class="text-[10px] text-slate-400">Audited production units</p>
            </div>

            <!-- Stat 2 -->
            <div class="space-y-1">
                <div class="text-2xl sm:text-4xl font-black text-white tracking-tight">
                    <span class="stat-counter" data-target="2400000">2,400,000</span>+
                </div>
                <p class="text-xs sm:text-sm font-semibold text-slate-300">Active Buyers</p>
                <p class="text-[10px] text-slate-400">Procuring wholesale goods</p>
            </div>

            <!-- Stat 3 -->
            <div class="space-y-1">
                <div class="text-2xl sm:text-4xl font-black text-emerald-400 tracking-tight">
                    <span class="stat-counter" data-target="12000000">12,000,000</span>+
                </div>
                <p class="text-xs sm:text-sm font-semibold text-slate-300">Products Listed</p>
                <p class="text-[10px] text-slate-400">Across 500+ categories</p>
            </div>

            <!-- Stat 4 -->
            <div class="space-y-1">
                <div class="text-2xl sm:text-4xl font-black text-blue-300 tracking-tight">
                    <span class="stat-counter" data-target="500">500</span>+
                </div>
                <p class="text-xs sm:text-sm font-semibold text-slate-300">Cities & 80+ Countries</p>
                <p class="text-[10px] text-slate-400">Global sourcing network</p>
            </div>

        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- 7. CTA BANNER (Post Your Requirement)                                    -->
<!-- ========================================================================= -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-gradient-to-r from-blue-700 via-brand-700 to-indigo-800 rounded-3xl p-6 sm:p-10 text-white shadow-xl relative overflow-hidden flex flex-col md:flex-row items-center justify-between gap-6">
            
            <div class="max-w-xl space-y-2 text-center md:text-left z-10">
                <span class="inline-flex items-center space-x-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-white/20 text-white backdrop-blur-sm">
                    <i class="fa-solid fa-bolt text-amber-300"></i>
                    <span>Sourcing Assistant</span>
                </span>
                <h2 class="text-2xl sm:text-3xl font-black text-white tracking-tight leading-tight">
                    Looking for a Supplier or Bulk Manufacturer?
                </h2>
                <p class="text-xs sm:text-sm text-blue-100 leading-relaxed">
                    Submit your requirement once and let top manufacturers send you their best price quotes directly.
                </p>
            </div>

            <div class="z-10 flex-shrink-0">
                <button type="button" 
                        onclick="openRequirementModal()" 
                        class="px-6 py-3.5 bg-gradient-to-r from-amber-500 via-amber-600 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white font-extrabold text-sm sm:text-base rounded-2xl shadow-xl shadow-black/20 transition transform hover:scale-105 active:scale-95 flex items-center space-x-2 cursor-pointer">
                    <i class="fa-solid fa-file-pen text-base"></i>
                    <span>Post Your Requirement Free</span>
                </button>
            </div>

            <!-- Background decorative shape -->
            <div class="absolute -right-12 -bottom-12 text-white/5 text-[220px] pointer-events-none">
                <i class="fa-solid fa-handshake"></i>
            </div>
        </div>
    </div>
</section>

<!-- ========================================================================= -->
<!-- SCRIPTS: Slider & Counters                                                -->
<!-- ========================================================================= -->
@push('scripts')
<script>
    // 1. Hero Banner Slider Logic
    let currentSlide = 0;
    const slides = document.querySelectorAll('.hero-slide');
    const dots = document.querySelectorAll('.slide-dot');
    let sliderInterval;

    function showSlide(index) {
        if (!slides.length) return;
        if (index >= slides.length) currentSlide = 0;
        else if (index < 0) currentSlide = slides.length - 1;
        else currentSlide = index;

        slides.forEach((slide, i) => {
            if (i === currentSlide) {
                slide.classList.remove('opacity-0', 'pointer-events-none');
                slide.classList.add('opacity-100');
            } else {
                slide.classList.remove('opacity-100');
                slide.classList.add('opacity-0', 'pointer-events-none');
            }
        });

        dots.forEach((dot, i) => {
            if (i === currentSlide) {
                dot.classList.remove('bg-white/40');
                dot.classList.add('bg-amber-400');
            } else {
                dot.classList.remove('bg-amber-400');
                dot.classList.add('bg-white/40');
            }
        });
    }

    function nextSlide() {
        showSlide(currentSlide + 1);
    }

    function prevSlide() {
        showSlide(currentSlide - 1);
    }

    function goToSlide(index) {
        showSlide(index);
        restartSlider();
    }

    function startSlider() {
        sliderInterval = setInterval(nextSlide, 5000);
    }

    function restartSlider() {
        clearInterval(sliderInterval);
        startSlider();
    }

    const sliderContainer = document.getElementById('heroSlider');
    if (sliderContainer) {
        sliderContainer.addEventListener('mouseenter', () => clearInterval(sliderInterval));
        sliderContainer.addEventListener('mouseleave', () => startSlider());
        startSlider();
    }

    // 2. Hero Quick Form submission (Redirects to Modal with Pre-filled fields)
    function handleHeroQuickSubmit(e) {
        e.preventDefault();
        const pName = document.getElementById('hero_product_name').value.trim();
        const qty = document.getElementById('hero_quantity').value.trim();
        const unit = document.getElementById('hero_unit').value;
        const mobile = document.getElementById('hero_mobile').value.trim();

        // Open modal and prefill
        openRequirementModal(pName);
        if (qty) document.getElementById('req_quantity').value = qty;
        if (unit) document.getElementById('req_unit').value = unit;
        if (mobile) document.getElementById('req_mobile').value = mobile;
    }

    // 3. Animated Stats Counters
    function animateCounters() {
        const counters = document.querySelectorAll('.stat-counter');
        const speed = 200;

        counters.forEach(counter => {
            const updateCount = () => {
                const target = +counter.getAttribute('data-target');
                const count = +counter.innerText.replace(/,/g, '');
                const inc = target / speed;

                if (count < target) {
                    const nextVal = Math.ceil(count + inc);
                    counter.innerText = (nextVal > target ? target : nextVal).toLocaleString();
                    setTimeout(updateCount, 15);
                } else {
                    counter.innerText = target.toLocaleString();
                }
            };
            updateCount();
        });
    }

    // Trigger counter animation when section is in viewport
    const statsObserver = new IntersectionObserver((entries, observer) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                animateCounters();
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.3 });

    const statsElem = document.querySelector('.stat-counter');
    if (statsElem && statsElem.closest('section')) {
        statsObserver.observe(statsElem.closest('section'));
    }
</script>
@endpush

@endsection
