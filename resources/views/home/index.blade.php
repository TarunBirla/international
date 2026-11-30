@extends('layouts.app')

@section('title', 'Mart — B2B Marketplace & Online Sourcing (IndiaMART Style)')

@section('content')

<!-- ==========================================
     SECTION 1: HERO AREA (Left Category Sidebar + Hero Banner)
     IndiaMART Signature Layout
========================================== -->
<section class="bg-slate-50 border-b border-slate-200/80 py-5 sm:py-8">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            
            <!-- Left Category Sidebar (Desktop Only) -->
            <div class="hidden lg:block lg:col-span-3">
                <div class="bg-white rounded-2xl border border-slate-200/90 shadow-xs overflow-hidden">
                    
                    <!-- Sidebar Header -->
                    <div class="px-4 py-3 bg-gradient-to-r from-slate-900 to-brand-900 text-white flex items-center justify-between">
                        <div class="flex items-center space-x-2">
                            <i class="fa-solid fa-bars-staggered text-amber-400 text-sm"></i>
                            <span class="font-extrabold text-xs uppercase tracking-wider">Top Categories</span>
                        </div>
                        <a href="{{ route('categories.index') }}" class="text-[10px] text-slate-300 hover:text-white transition font-medium">
                            All &rarr;
                        </a>
                    </div>

                    <!-- Category Items List with Hover Flyout -->
                    <nav class="divide-y divide-slate-100 text-xs">
                        @php
                            $sidebarCategories = isset($allParentCategories) && $allParentCategories->count() > 0 
                                ? $allParentCategories->take(10) 
                                : $coreCategories->take(10);
                        @endphp

                        @foreach($sidebarCategories as $cat)
                            <div class="relative group/menu">
                                <a href="{{ route('categories.show', $cat->slug) }}" 
                                   class="flex items-center justify-between px-3.5 py-2.5 text-slate-700 hover:text-brand-700 hover:bg-brand-50/60 transition group-hover/menu:text-brand-700">
                                    <div class="flex items-center space-x-2.5 min-w-0 pr-2">
                                        <div class="w-6 h-6 rounded-md bg-slate-100 flex-shrink-0 overflow-hidden border border-slate-200 flex items-center justify-center">
                                            @if($cat->image_url)
                                                <img src="{{ $cat->image_url }}" alt="{{ $cat->name }}" class="w-full h-full object-cover">
                                            @else
                                                <i class="fa-solid fa-cube text-[10px] text-slate-400"></i>
                                            @endif
                                        </div>
                                        <span class="font-bold text-[11px] sm:text-xs truncate text-slate-800 group-hover/menu:text-brand-700">
                                            {{ $cat->name }}
                                        </span>
                                    </div>
                                    <i class="fa-solid fa-chevron-right text-[9px] text-slate-300 group-hover/menu:text-brand-600 transition group-hover/menu:translate-x-0.5"></i>
                                </a>

                                <!-- Flyout Subcategories Popup on Hover -->
                                @if($cat->subcategories && $cat->subcategories->count() > 0)
                                    <div class="absolute left-full top-0 w-64 bg-white rounded-2xl shadow-xl border border-slate-200 p-3 hidden group-hover/menu:block z-50 -ml-1">
                                        <div class="px-2 pb-2 mb-2 border-b border-slate-100 flex items-center justify-between">
                                            <span class="font-bold text-xs text-slate-900">{{ $cat->name }}</span>
                                            <a href="{{ route('categories.show', $cat->slug) }}" class="text-[10px] font-bold text-brand-700 hover:underline">View All</a>
                                        </div>
                                        <div class="space-y-1 max-h-72 overflow-y-auto">
                                            @foreach($cat->subcategories->take(8) as $sub)
                                                <a href="{{ route('products.index', ['category' => $sub->slug]) }}" 
                                                   class="flex items-center space-x-2 p-1.5 rounded-lg hover:bg-slate-50 text-slate-700 hover:text-brand-700 text-xs transition">
                                                    <span class="w-1.5 h-1.5 rounded-full bg-slate-300"></span>
                                                    <span class="truncate">{{ $sub->name }}</span>
                                                </a>
                                            @endforeach
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </nav>

                    <!-- Sidebar Footer -->
                    <div class="p-2.5 bg-slate-50/80 border-t border-slate-100 text-center">
                        <a href="{{ route('categories.index') }}" class="text-[11px] font-extrabold text-brand-700 hover:text-brand-800 transition inline-flex items-center">
                            <span>Browse All 500+ Categories</span>
                            <i class="fa-solid fa-arrow-right text-[10px] ml-1.5"></i>
                        </a>
                    </div>

                </div>
            </div>

            <!-- Right Hero Banner (Desktop: 9 Cols, Mobile: Full Width) -->
            <div class="lg:col-span-9 space-y-4">
                
                <!-- Main Visual Banner -->
                <div class="relative bg-gradient-to-br from-brand-900 via-brand-800 to-slate-900 rounded-2xl sm:rounded-3xl p-5 sm:p-8 md:p-10 text-white shadow-xl overflow-hidden border border-slate-700/50">
                    
                    <!-- Decorative Background Patterns -->
                    <div class="absolute -right-20 -bottom-20 w-80 h-80 rounded-full bg-brand-500/10 blur-3xl pointer-events-none"></div>
                    <div class="absolute -left-20 -top-20 w-80 h-80 rounded-full bg-amber-500/10 blur-3xl pointer-events-none"></div>

                    <div class="relative z-10 max-w-3xl space-y-4 sm:space-y-5">
                        
                        <!-- Top Trust Pill -->
                        <div class="inline-flex items-center space-x-2 px-3 py-1 rounded-full text-[10px] sm:text-xs font-bold bg-white/10 backdrop-blur-md text-amber-300 border border-white/15">
                            <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                            <span>Direct Sourcing from 50,000+ Verified Global Manufacturers</span>
                        </div>

                        <!-- Main Headline -->
                        <h1 class="text-2xl sm:text-4xl md:text-5xl font-black tracking-tight text-white leading-tight">
                            Source Products at <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-400 via-orange-400 to-amber-300">Factory Rates</span> Directly
                        </h1>

                        <!-- Sub-text -->
                        <p class="text-xs sm:text-base text-slate-300 leading-relaxed max-w-2xl font-normal">
                            Post your requirement once. Receive customized price quotations directly from verified factories across India, China, Europe & UK.
                        </p>

                        <!-- IndiaMART-Style Big Search Bar -->
                        <div class="bg-white p-2 rounded-2xl shadow-2xl border border-slate-100">
                            <form action="{{ route('products.index') }}" method="GET" class="flex flex-col sm:flex-row gap-2">
                                
                                <!-- Category Dropdown -->
                                <select name="category" class="bg-slate-50 text-slate-700 text-xs font-bold px-3 py-2.5 rounded-xl border border-slate-200 focus:outline-none cursor-pointer sm:max-w-[170px]">
                                    <option value="">All Categories</option>
                                    @if(isset($coreCategories))
                                        @foreach($coreCategories as $cat)
                                            <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                                        @endforeach
                                    @endif
                                </select>

                                <!-- Country Dropdown -->
                                <select name="country" class="bg-slate-50 text-slate-700 text-xs font-bold px-3 py-2.5 rounded-xl border border-slate-200 focus:outline-none cursor-pointer sm:max-w-[140px]">
                                    <option value="">All Locations</option>
                                    <option value="India">🇮🇳 India</option>
                                    <option value="China">🇨🇳 China</option>
                                    <option value="Germany">🇩🇪 Germany</option>
                                    <option value="United Kingdom">🇬🇧 UK</option>
                                </select>

                                <!-- Query Input -->
                                <div class="flex-1 flex items-center px-3.5 py-2 bg-slate-50 rounded-xl border border-slate-200 focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-100 transition">
                                    <i class="fa-solid fa-magnifying-glass text-slate-400 mr-2 text-xs"></i>
                                    <input type="text" 
                                           name="q" 
                                           placeholder="Enter product, machinery, material or HS code..." 
                                           class="w-full bg-transparent text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none">
                                </div>

                                <!-- Search Submit Button -->
                                <button type="submit" class="px-5 py-2.5 sm:py-3 bg-brand-700 hover:bg-brand-800 text-white font-bold rounded-xl text-xs sm:text-sm transition shadow-md shadow-brand-700/20 flex items-center justify-center space-x-1.5 cursor-pointer">
                                    <span>Search</span>
                                </button>
                            </form>
                        </div>

                        <!-- CTA Row with Prominent "Post Your Requirement" Button -->
                        <div class="pt-2 flex flex-wrap items-center gap-3 sm:gap-4">
                            
                            <!-- THE HERO "POST REQUIREMENT" BUTTON (Opens Modal) -->
                            <button type="button" 
                                    onclick="window.openRfqModal()" 
                                    class="px-5 sm:px-6 py-3 rounded-2xl bg-gradient-to-r from-amber-500 via-orange-500 to-amber-600 hover:from-amber-600 hover:to-orange-600 text-white font-black text-xs sm:text-sm shadow-xl shadow-orange-500/30 hover:shadow-orange-500/50 transition transform hover:scale-[1.02] active:scale-95 flex items-center space-x-2 cursor-pointer">
                                <i class="fa-solid fa-file-pen text-sm"></i>
                                <span>Post Your Requirement</span>
                                <span class="ml-1 px-1.5 py-0.5 rounded text-[10px] bg-white/25 uppercase font-bold tracking-wider">Free</span>
                            </button>

                            <!-- Secondary Suppliers Link -->
                            <a href="{{ route('suppliers.index') }}" 
                               class="px-4 py-3 rounded-2xl bg-white/10 hover:bg-white/20 text-white font-bold text-xs sm:text-sm backdrop-blur-md transition flex items-center space-x-2 border border-white/15">
                                <i class="fa-solid fa-industry text-slate-300"></i>
                                <span>Browse Verified Suppliers</span>
                            </a>
                        </div>

                        <!-- Trending Sourcing Tags -->
                        <div class="pt-1 flex flex-wrap items-center gap-1.5 sm:gap-2 text-[10px] sm:text-[11px] text-slate-300">
                            <span class="font-bold text-slate-400">Popular:</span>
                            <a href="{{ route('products.index', ['q' => 'CNC Lathe']) }}" class="px-2 py-0.5 rounded-md bg-white/10 hover:bg-white/20 transition">CNC Lathe</a>
                            <a href="{{ route('products.index', ['q' => 'Solar Inverter']) }}" class="px-2 py-0.5 rounded-md bg-white/10 hover:bg-white/20 transition">Solar Inverter</a>
                            <a href="{{ route('products.index', ['q' => 'Hydraulic Valve']) }}" class="px-2 py-0.5 rounded-md bg-white/10 hover:bg-white/20 transition">Hydraulic Valves</a>
                            <a href="{{ route('products.index', ['q' => 'Packaging Boxes']) }}" class="px-2 py-0.5 rounded-md bg-white/10 hover:bg-white/20 transition">Packaging Boxes</a>
                            <a href="{{ route('products.index', ['q' => 'Steel Fasteners']) }}" class="px-2 py-0.5 rounded-md bg-white/10 hover:bg-white/20 transition">Steel Fasteners</a>
                        </div>

                        <!-- 3 Trust Points -->
                        <div class="pt-3 border-t border-white/10 grid grid-cols-1 sm:grid-cols-3 gap-2 sm:gap-4 text-xs font-bold text-slate-200">
                            <div class="flex items-center space-x-2">
                                <i class="fa-solid fa-circle-check text-emerald-400 text-sm"></i>
                                <span>Verified Manufacturers</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <i class="fa-solid fa-tags text-amber-400 text-sm"></i>
                                <span>Direct Wholesale Prices</span>
                            </div>
                            <div class="flex items-center space-x-2">
                                <i class="fa-solid fa-shield-halved text-sky-400 text-sm"></i>
                                <span>Secure Trade Protection</span>
                            </div>
                        </div>

                    </div>
                </div>

            </div>

        </div>

    </div>
</section>

<!-- ==========================================
     SECTION 2: STATS STRIP (IndiaMART Style Metric Counters)
========================================== -->
<section class="py-6 sm:py-8 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 sm:gap-6">
            
            <!-- Stat 1: Verified Suppliers -->
            <div class="flex items-center space-x-3 sm:space-x-4 p-3 sm:p-4 rounded-2xl bg-slate-50/80 border border-slate-100">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-brand-50 text-brand-700 flex items-center justify-center text-lg sm:text-xl flex-shrink-0">
                    <i class="fa-solid fa-industry"></i>
                </div>
                <div>
                    <span class="text-lg sm:text-2xl font-black text-slate-900 block leading-tight">
                        {{ isset($stats['suppliers_count']) && $stats['suppliers_count'] > 0 ? number_format($stats['suppliers_count']) . '+' : '150,000+' }}
                    </span>
                    <span class="text-[11px] sm:text-xs text-slate-500 font-semibold">Verified Suppliers</span>
                </div>
            </div>

            <!-- Stat 2: Active Buyers -->
            <div class="flex items-center space-x-3 sm:space-x-4 p-3 sm:p-4 rounded-2xl bg-slate-50/80 border border-slate-100">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg sm:text-xl flex-shrink-0">
                    <i class="fa-solid fa-users"></i>
                </div>
                <div>
                    <span class="text-lg sm:text-2xl font-black text-slate-900 block leading-tight">
                        {{ isset($stats['buyers_count']) && $stats['buyers_count'] > 0 ? number_format($stats['buyers_count']) . '+' : '2.4M+' }}
                    </span>
                    <span class="text-[11px] sm:text-xs text-slate-500 font-semibold">Active Global Buyers</span>
                </div>
            </div>

            <!-- Stat 3: Listed Products -->
            <div class="flex items-center space-x-3 sm:space-x-4 p-3 sm:p-4 rounded-2xl bg-slate-50/80 border border-slate-100">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-lg sm:text-xl flex-shrink-0">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <div>
                    <span class="text-lg sm:text-2xl font-black text-slate-900 block leading-tight">
                        {{ isset($stats['products_count']) && $stats['products_count'] > 0 ? number_format($stats['products_count']) . '+' : '12M+' }}
                    </span>
                    <span class="text-[11px] sm:text-xs text-slate-500 font-semibold">Wholesale Products</span>
                </div>
            </div>

            <!-- Stat 4: Sourcing Hubs -->
            <div class="flex items-center space-x-3 sm:space-x-4 p-3 sm:p-4 rounded-2xl bg-slate-50/80 border border-slate-100">
                <div class="w-10 h-10 sm:w-12 sm:h-12 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-lg sm:text-xl flex-shrink-0">
                    <i class="fa-solid fa-earth-americas"></i>
                </div>
                <div>
                    <span class="text-lg sm:text-2xl font-black text-slate-900 block leading-tight">
                        {{ isset($stats['countries_count']) ? $stats['countries_count'] . '+ Countries' : '80+ Hubs' }}
                    </span>
                    <span class="text-[11px] sm:text-xs text-slate-500 font-semibold">Global Trade Corridors</span>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ==========================================
     SECTION 3: RECENT BUYER REQUIREMENTS (RFQs)
     Signature IndiaMART "Recent Buy Leads" Section
========================================== -->
@if(isset($recentRfqs) && $recentRfqs->count() > 0)
<section class="py-10 sm:py-12 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <!-- Section Header -->
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-6 sm:mb-8 gap-3">
            <div>
                <div class="inline-flex items-center space-x-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-amber-50 text-amber-700 border border-amber-200 mb-1">
                    <span class="w-2 h-2 rounded-full bg-amber-500 animate-pulse"></span>
                    <span>Live Procurement Marketplace</span>
                </div>
                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">
                    Recent Buyer Requirements
                </h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">
                    Live RFQs posted by verified wholesale buyers worldwide. Verified suppliers send quotations directly.
                </p>
            </div>
            
            <div class="flex items-center space-x-2 sm:space-x-3 flex-shrink-0">
                <button type="button" 
                        onclick="window.openRfqModal()" 
                        class="px-3.5 py-2 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-bold text-xs shadow-sm transition flex items-center space-x-1.5 cursor-pointer">
                    <i class="fa-solid fa-file-pen text-xs"></i>
                    <span>Post Requirement</span>
                </button>
                <a href="{{ route('rfqs.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center">
                    <span>View All RFQs</span>
                    <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                </a>
            </div>
        </div>

        <!-- RFQs Cards Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            @foreach($recentRfqs as $rfq)
                <div class="bg-white rounded-2xl border border-slate-200 hover:border-brand-500 hover:shadow-lg transition p-4 sm:p-5 flex flex-col justify-between group relative overflow-hidden">
                    
                    <!-- Top Status Strip -->
                    <div class="flex items-center justify-between mb-3 text-[10px] font-semibold">
                        <span class="px-2 py-0.5 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 flex items-center space-x-1">
                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-ping"></span>
                            <span>Open for Quotes</span>
                        </span>
                        <span class="text-slate-400">
                            {{ $rfq->created_at ? $rfq->created_at->diffForHumans() : 'Recently' }}
                        </span>
                    </div>

                    <!-- Content -->
                    <div class="space-y-2 mb-4">
                        <h3 class="font-extrabold text-slate-900 text-sm sm:text-base leading-snug group-hover:text-brand-700 transition line-clamp-1">
                            {{ $rfq->product_name }}
                        </h3>

                        <!-- Quantity Badge -->
                        <div class="inline-flex items-center space-x-1.5 bg-slate-50 px-2.5 py-1 rounded-lg border border-slate-100 text-xs text-slate-800 font-bold">
                            <i class="fa-solid fa-box text-slate-400 text-[10px]"></i>
                            <span>Qty: {{ number_format($rfq->quantity) }} {{ $rfq->unit }}</span>
                        </div>

                        <!-- Destination -->
                        <p class="text-[11px] text-slate-500 flex items-center truncate">
                            <i class="fa-solid fa-location-dot text-rose-500 mr-1.5 text-xs"></i>
                            <span>Destination: <strong class="text-slate-700">{{ $rfq->destination_country ?? 'United Kingdom' }}</strong></span>
                        </p>

                        <!-- Excerpt -->
                        @if($rfq->technical_specifications)
                            <p class="text-[11px] text-slate-500 line-clamp-2 leading-relaxed">
                                {{ Str::limit($rfq->technical_specifications, 90) }}
                            </p>
                        @endif
                    </div>

                    <!-- Action: "Post Similar Requirement" (pre-fills modal) -->
                    <div class="pt-3 border-t border-slate-100 flex items-center justify-between gap-2">
                        <a href="{{ route('rfqs.show', $rfq->id) }}" class="text-[11px] font-bold text-slate-600 hover:text-brand-700 transition">
                            View Lead &rarr;
                        </a>
                        <button type="button" 
                                onclick="window.openRfqModal('{{ addslashes($rfq->product_name) }}')" 
                                class="px-3 py-1.5 rounded-xl bg-brand-50 hover:bg-brand-100 text-brand-700 font-extrabold text-[11px] transition flex items-center space-x-1 cursor-pointer">
                            <i class="fa-solid fa-copy text-[10px]"></i>
                            <span>Post Similar</span>
                        </button>
                    </div>

                </div>
            @endforeach
        </div>

    </div>
</section>
@endif

<!-- ==========================================
     SECTION 4: CORE PRODUCT CATEGORIES GRID (IndiaMART 5-Column Grid)
========================================== -->
<section class="py-12 bg-slate-50/60 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-8 gap-3">
            <div>
                <span class="text-xs font-bold text-brand-700 uppercase tracking-wider block">Browse by Industry Sectors</span>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Core Product Categories</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-1">Explore verified industry sectors for all your wholesale requirements.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center">
                <span>View All Categories</span>
                <i class="fa-solid fa-arrow-right ml-1.5"></i>
            </a>
        </div>

        <!-- 5-column desktop, 2-column mobile grid -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">
            @foreach($coreCategories as $category)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-brand-500 hover:shadow-md transition flex flex-col justify-between group">
                    <div>
                        <!-- Category Image (Aspect Ratio 4:3) -->
                        <a href="{{ route('categories.show', $category->slug) }}" class="block relative aspect-[4/3] bg-slate-100 overflow-hidden">
                            <img src="{{ $category->image_url }}" alt="{{ $category->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                 loading="lazy">
                            <div class="absolute inset-0 bg-gradient-to-t from-black/40 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition"></div>
                        </a>

                        <div class="p-2.5 sm:p-3.5">
                            <!-- Category Name -->
                            <h3 class="font-bold text-slate-900 text-xs sm:text-sm hover:text-brand-700 transition leading-snug mb-2">
                                <a href="{{ route('categories.show', $category->slug) }}" class="line-clamp-1">{{ $category->name }}</a>
                            </h3>

                            <!-- 4 Subcategories with Image and Name -->
                            <div class="space-y-1.5 pt-2 border-t border-slate-100">
                                @forelse($category->subcategories->take(4) as $sub)
                                    <a href="{{ route('products.index', ['category' => $sub->slug]) }}" 
                                       class="flex items-center space-x-2 p-1 rounded-lg hover:bg-slate-50 transition group/sub">
                                        <img src="{{ $sub->image_url }}" alt="{{ $sub->name }}" 
                                             class="w-6 h-6 rounded-md object-cover flex-shrink-0 border border-slate-200 shadow-xs" 
                                             loading="lazy">
                                        <span class="text-[10px] sm:text-[11px] font-medium text-slate-700 group-hover/sub:text-brand-700 transition line-clamp-1">
                                            {{ $sub->name }}
                                        </span>
                                    </a>
                                @empty
                                    <span class="text-[10px] text-slate-400 italic">Explore catalog &rarr;</span>
                                @endforelse
                            </div>
                        </div>
                    </div>

                    <div class="p-2.5 sm:p-3.5 pt-0">
                        <a href="{{ route('categories.show', $category->slug) }}" class="inline-flex items-center text-[10px] sm:text-[11px] font-bold text-brand-700 hover:text-brand-800 transition">
                            <span>View All</span>
                            <i class="fa-solid fa-arrow-right text-[9px] sm:text-[10px] ml-1"></i>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================
     SECTION 4.1: POPULAR SUBCATEGORIES CARDS
========================================== -->
@if(isset($popularSubcategories) && $popularSubcategories->count() > 0)
<section class="py-10 sm:py-12 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-6 sm:mb-8 gap-2 sm:gap-3">
            <div>
                <span class="text-[10px] sm:text-xs font-bold text-brand-700 uppercase tracking-wider block">Trending Segments</span>
                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Popular Subcategories</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5 sm:mt-1">Source directly from specialized production lines and certified factories.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center">
                <span>All Subcategories</span>
                <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        <!-- 8-12 Cards Grid: 2 cols mobile, 5 cols desktop -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5 sm:gap-4">
            @foreach($popularSubcategories as $sub)
                <a href="{{ route('products.index', ['category' => $sub->slug]) }}" 
                   class="group bg-white rounded-2xl p-2.5 sm:p-3 border border-slate-200 hover:border-brand-500 hover:shadow-md transition flex flex-col items-center text-center">
                    <div class="w-full aspect-square rounded-xl bg-slate-100 overflow-hidden mb-2 relative">
                        <img src="{{ $sub->image_url }}" alt="{{ $sub->name }}" 
                             class="w-full h-full object-cover group-hover:scale-110 transition duration-300"
                             loading="lazy">
                    </div>
                    <span class="font-bold text-slate-900 text-[11px] sm:text-xs group-hover:text-brand-700 transition line-clamp-2 leading-tight">
                        {{ $sub->name }}
                    </span>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ==========================================
     SECTION 5: FEATURED PRODUCTS (With "Get Latest Price" Modal Trigger)
========================================== -->
<section class="py-10 sm:py-12 bg-slate-50/70 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-6 sm:mb-8 gap-2 sm:gap-3">
            <div>
                <span class="text-[10px] sm:text-xs font-bold text-brand-700 uppercase tracking-wider block">Verified Listings</span>
                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Featured Products</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5">Click "Get Latest Price" to receive direct quotes from manufacturers.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center">
                <span>View All Products</span>
                <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        <!-- 5 Product Cards Grid: 2 cols mobile, 5 cols desktop -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5 sm:gap-4">
            @foreach($featuredProducts as $product)
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition duration-200 flex flex-col justify-between group">
                    <div>
                        <!-- Product Image (Aspect Ratio 4:3) -->
                        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                            <img src="{{ $product->main_image }}" alt="{{ $product->name }}" 
                                 class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                 loading="lazy">
                            
                            <!-- Origin Country Badge -->
                            <div class="absolute top-1.5 left-1.5 bg-white/95 backdrop-blur-sm px-1.5 py-0.5 rounded text-[9px] sm:text-[10px] font-bold text-slate-800 shadow-xs flex items-center space-x-1">
                                <span>{{ $product->country_flag }}</span>
                                <span class="hidden sm:inline">{{ $product->origin_country }}</span>
                            </div>

                            @if($product->company && $product->company->is_verified)
                                <div class="absolute top-1.5 right-1.5 bg-emerald-600 text-white px-1.5 py-0.5 rounded text-[8px] sm:text-[9px] font-bold uppercase shadow-xs flex items-center space-x-0.5">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span class="hidden sm:inline">Verified</span>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-2.5 sm:p-3.5">
                            <h3 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug hover:text-brand-700 transition line-clamp-2 mb-1 min-h-[32px] sm:min-h-[38px]">
                                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>

                            <div class="text-[10px] sm:text-[11px] text-slate-500 mb-2 truncate">
                                <span class="hidden sm:inline">Seller: </span><strong class="text-slate-700">{{ $product->company->company_name ?? 'Verified Seller' }}</strong>
                            </div>

                            <!-- Price / MOQ -->
                            <div class="bg-slate-50 p-2 rounded-xl border border-slate-100 mb-2">
                                <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-0.5 sm:gap-1">
                                    <div>
                                        <span class="text-xs sm:text-base font-black text-slate-900">£{{ number_format($product->base_price, 2) }}</span>
                                        <span class="text-[9px] sm:text-[10px] text-slate-500">/ {{ $product->unit }}</span>
                                    </div>
                                    <div class="text-[9px] sm:text-[10px] font-semibold text-slate-500">
                                        MOQ: <strong class="text-slate-800">{{ $product->moq }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions: IndiaMART Style "Get Latest Price" + Details -->
                    <div class="p-2.5 sm:p-3.5 pt-0 grid grid-cols-2 gap-1.5 sm:gap-2">
                        <a href="{{ route('products.show', $product->slug) }}" class="text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-50 transition">
                            Details
                        </a>

                         @if($product->direct_purchase_enabled && !$product->price_on_request)
                                    <form action="{{ route('cart.add') }}" method="POST">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $product->id }}">
                                        <input type="hidden" name="quantity" value="{{ $product->moq }}">
                                        <button type="submit" class="w-full text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold bg-brand-700 hover:bg-brand-800 text-white transition flex items-center justify-center space-x-1">
                                            <i class="fa-solid fa-cart-plus text-[9px] sm:text-[10px]"></i>
                                            <span>Buy</span>
                                        </button>
                                    </form>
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
    </div>
</section>

<!-- ==========================================
     SECTION 6: TOP SOURCING CITIES & HUBS
========================================== -->
@if(isset($topCities) && $topCities->count() > 0)
<section class="py-10 sm:py-12 bg-white border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-end mb-6 sm:mb-8 gap-2 sm:gap-3">
            <div>
                <span class="text-[10px] sm:text-xs font-bold text-brand-700 uppercase tracking-wider block">Global Manufacturing Hubs</span>
                <h2 class="text-xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">Top Sourcing Cities</h2>
                <p class="text-slate-500 text-xs sm:text-sm mt-0.5 sm:mt-1">Connect with industrial clusters and manufacturers in prime trade centers.</p>
            </div>
            <a href="{{ route('suppliers.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center">
                <span>View All Hubs</span>
                <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        <!-- 8-10 Cards Grid: 2 cols mobile, 5 cols desktop -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5 sm:gap-4">
            @foreach($topCities as $city)
                <a href="{{ route('products.index', ['city' => $city->slug]) }}" 
                   class="group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-brand-500 hover:shadow-md transition">
                    <div class="aspect-[4/3] bg-slate-100 overflow-hidden relative">
                        <img src="{{ $city->image_url }}" alt="{{ $city->name }}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                             loading="lazy">
                        <div class="absolute inset-0 bg-gradient-to-t from-slate-950/75 via-black/20 to-transparent"></div>
                        <div class="absolute bottom-2 left-2.5 right-2.5 text-white">
                            <h3 class="font-extrabold text-xs sm:text-sm text-white drop-shadow-sm group-hover:text-blue-200 transition truncate">{{ $city->name }}</h3>
                            <p class="text-[10px] sm:text-[11px] text-slate-200 font-medium drop-shadow-xs truncate">{{ $city->country }}</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<!-- ==========================================
     SECTION 7: HOW IT WORKS (3 Simple Steps)
========================================== -->
<section class="py-12 sm:py-16 bg-slate-50/70 border-b border-slate-200/80">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center max-w-xl mx-auto mb-10">
            <span class="text-xs font-bold text-brand-700 uppercase tracking-wider block">Simple Process</span>
            <h2 class="text-2xl sm:text-3xl font-extrabold text-slate-900 tracking-tight">How Mart Works</h2>
            <p class="text-slate-500 text-xs sm:text-sm mt-1.5">Buy directly from wholesale manufacturers in 3 easy steps.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            
            <!-- Step 1 -->
            <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200 shadow-sm text-center space-y-3 relative">
                <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 text-xl font-black flex items-center justify-center mx-auto shadow-xs">
                    1
                </div>
                <h3 class="font-bold text-slate-900 text-base">Post Your Requirement</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Click "Post Requirement" and enter your product name, estimated quantity, and delivery destination.
                </p>
                <div class="pt-2">
                    <button type="button" 
                            onclick="window.openRfqModal()" 
                            class="text-xs font-extrabold text-amber-600 hover:text-amber-700 transition cursor-pointer">
                        Post Requirement Now &rarr;
                    </button>
                </div>
            </div>

            <!-- Step 2 -->
            <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200 shadow-sm text-center space-y-3 relative">
                <div class="w-12 h-12 rounded-2xl bg-brand-50 text-brand-700 text-xl font-black flex items-center justify-center mx-auto shadow-xs">
                    2
                </div>
                <h3 class="font-bold text-slate-900 text-base">Receive Verified Quotes</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Verified manufacturers & suppliers review your lead and send direct competitive price quotations.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="bg-white p-6 sm:p-7 rounded-3xl border border-slate-200 shadow-sm text-center space-y-3 relative">
                <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 text-xl font-black flex items-center justify-center mx-auto shadow-xs">
                    3
                </div>
                <h3 class="font-bold text-slate-900 text-base">Compare & Deal Directly</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Compare supplier rates, verify credentials, discuss specifications, and close deals securely.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- ==========================================
     SECTION 8: CTA BANNER (IndiaMART Style Action Bar)
========================================== -->
<section class="py-12 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            
            <!-- Buyer CTA -->
            <div class="bg-gradient-to-r from-brand-900 via-blue-900 to-brand-800 rounded-3xl p-7 text-white flex flex-col justify-between shadow-lg">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-amber-300">For Buyers</span>
                    <h3 class="text-xl sm:text-2xl font-black text-white mt-1 mb-2">Looking for a Wholesale Supplier?</h3>
                    <p class="text-xs text-blue-100 mb-6 leading-relaxed">
                        Submit your requirement and let top verified manufacturers send you their best price quotes.
                    </p>
                </div>
                <div>
                    <button type="button" 
                            onclick="window.openRfqModal()" 
                            class="inline-flex items-center px-5 py-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-black text-xs shadow-md transition transform hover:scale-105 cursor-pointer">
                        <i class="fa-solid fa-file-pen mr-2"></i> Post Your Requirement
                    </button>
                </div>
            </div>

            <!-- Supplier CTA -->
            <div class="bg-gradient-to-r from-slate-900 to-slate-800 rounded-3xl p-7 text-white flex flex-col justify-between shadow-lg">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-emerald-400">For Manufacturers & Suppliers</span>
                    <h3 class="text-xl sm:text-2xl font-black text-white mt-1 mb-2">Grow Your Business with Mart</h3>
                    <p class="text-xs text-slate-300 mb-6 leading-relaxed">
                        Register your business, list wholesale products, and connect with thousands of active procurement buyers.
                    </p>
                </div>
                <div>
                    <a href="{{ route('register', ['role' => 'supplier']) }}" class="inline-flex items-center px-5 py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow transition transform hover:scale-105">
                        <i class="fa-solid fa-store mr-2"></i> Register as Supplier
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
