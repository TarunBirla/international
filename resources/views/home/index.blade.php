@extends('layouts.app')

@section('title', 'Mart — UK\'s Largest Online B2B Marketplace & Online Sourcing')

@section('content')

<!-- ==========================================
     MOBILE APP HERO CARD + QUICK SHORTCUTS (< 1024px)
     ========================================== -->
<section class="lg:hidden pt-3 pb-4 bg-white border-b border-slate-200/70">
    <!-- App Promo Banner Card -->
    <div class="mx-3 rounded-2xl bg-gradient-to-br from-[#172574] via-[#1f3299] to-[#0e8ce9] text-white p-4 shadow-md relative overflow-hidden">
        <div class="absolute -top-12 -right-10 w-36 h-36 rounded-full bg-white/10 pointer-events-none"></div>
        <div class="absolute -bottom-14 -left-10 w-32 h-32 rounded-full bg-white/5 pointer-events-none"></div>

        <div class="relative z-10 space-y-3">
            <div class="flex items-center justify-between">
                <span class="inline-flex items-center space-x-1 px-2 py-0.5 rounded-full bg-white/15 border border-white/20 text-[10px] font-bold tracking-wide text-blue-100">
                    <i class="fa-solid fa-shield-halved text-emerald-300 text-[9px]"></i>
                    <span>UK's Top Online B2B Marketplace</span>
                </span>
                <span class="text-[10px] font-bold text-blue-200"> Buyers</span>
            </div>

            <div>
                <h1 class="text-lg font-black leading-snug tracking-tight">
                    Source Direct from Verified Factories
                </h1>
                <p class="text-[11px] text-blue-100/90 mt-0.5">
                    Get instant wholesale quotes & doorstep UK landed delivery.
                </p>
            </div>

            <div class="grid grid-cols-2 gap-2 pt-0.5">
                <button type="button"
                        onclick="window.openRfqModal()"
                        class="py-2.5 px-3 rounded-xl bg-white text-slate-900 font-extrabold text-xs shadow-sm flex items-center justify-center space-x-1.5 active:scale-95 transition">
                    <i class="fa-regular fa-file-lines text-brand-700"></i>
                    <span>Requirement</span>
                </button>
                <a href="{{ route('products.index') }}"
                   class="py-2.5 px-3 rounded-xl bg-amber-500 text-white font-extrabold text-xs shadow-sm flex items-center justify-center space-x-1.5 active:scale-95 transition">
                    <i class="fa-solid fa-boxes-stacked"></i>
                    <span>Browse Products</span>
                </a>
            </div>

            <!--<div class="pt-2.5 border-t border-white/15 grid grid-cols-3 text-center">-->
            <!--    <div>-->
            <!--        <span class="text-xs font-black block">150K+</span>-->
            <!--        <span class="text-[9px] text-blue-200 uppercase font-bold">Sellers</span>-->
            <!--    </div>-->
            <!--    <div class="border-x border-white/15">-->
            <!--        <span class="text-xs font-black block">12M+</span>-->
            <!--        <span class="text-[9px] text-blue-200 uppercase font-bold">Products</span>-->
            <!--    </div>-->
            <!--    <div>-->
            <!--        <span class="text-xs font-black block">25+ Yrs</span>-->
            <!--        <span class="text-[9px] text-blue-200 uppercase font-bold">Trust</span>-->
            <!--    </div>-->
            <!--</div>-->
        </div>
    </div>

    <!-- App Launcher Quick Shortcuts -->
    <div class="px-3 pt-4">
        <div class="grid grid-cols-5 gap-2 text-center">
            <a href="{{ route('categories.index') }}" class="flex flex-col items-center space-y-1.5 active:scale-95 transition">
                <div class="w-11 h-11 rounded-2xl bg-blue-50 text-brand-700 border border-blue-100 flex items-center justify-center text-base shadow-xs">
                    <i class="fa-solid fa-border-all"></i>
                </div>
                <span class="text-[10px] font-bold text-slate-700 leading-tight">Categories</span>
            </a>
            <a href="{{ route('products.index') }}" class="flex flex-col items-center space-y-1.5 active:scale-95 transition">
                <div class="w-11 h-11 rounded-2xl bg-indigo-50 text-indigo-600 border border-indigo-100 flex items-center justify-center text-base shadow-xs">
                    <i class="fa-solid fa-boxes-stacked"></i>
                </div>
                <span class="text-[10px] font-bold text-slate-700 leading-tight">Products</span>
            </a>
            <a href="{{ route('suppliers.index') }}" class="flex flex-col items-center space-y-1.5 active:scale-95 transition">
                <div class="w-11 h-11 rounded-2xl bg-emerald-50 text-emerald-600 border border-emerald-100 flex items-center justify-center text-base shadow-xs">
                    <i class="fa-solid fa-industry"></i>
                </div>
                <span class="text-[10px] font-bold text-slate-700 leading-tight">Suppliers</span>
            </a>
            <a href="{{ route('calculator.index') }}" class="flex flex-col items-center space-y-1.5 active:scale-95 transition">
                <div class="w-11 h-11 rounded-2xl bg-amber-50 text-amber-600 border border-amber-100 flex items-center justify-center text-base shadow-xs">
                    <i class="fa-solid fa-calculator"></i>
                </div>
                <span class="text-[10px] font-bold text-slate-700 leading-tight">Duty Calc</span>
            </a>
            <a href="{{ route('shipping') }}" class="flex flex-col items-center space-y-1.5 active:scale-95 transition">
                <div class="w-11 h-11 rounded-2xl bg-sky-50 text-sky-600 border border-sky-100 flex items-center justify-center text-base shadow-xs">
                    <i class="fa-solid fa-ship"></i>
                </div>
                <span class="text-[10px] font-bold text-slate-700 leading-tight">Shipping</span>
            </a>
        </div>
    </div>
</section>

<!-- ==========================================
     TOP UK B2B MARKETPLACE HERO STRIP (Desktop 1024px+ UNCHANGED)
========================================== -->
<section class="hidden lg:block relative bg-gradient-to-r from-[#172574] via-[#1f3299] to-[#182676] text-white overflow-hidden border-b border-blue-900/60 shadow-md">
    
    <!-- Background Subtle Curved Arcs / Geometric Rings (Like IndiaMART Signature Banner) -->
    <div class="absolute inset-0 pointer-events-none opacity-20">
        <div class="absolute -top-40 -left-20 w-96 h-96 rounded-full border border-white/20"></div>
        <div class="absolute -top-24 left-1/4 w-[520px] h-[520px] rounded-full border border-white/15"></div>
        <div class="absolute -top-10 right-10 w-[640px] h-[640px] rounded-full border border-white/10"></div>
        <div class="absolute top-1/2 -right-40 w-96 h-96 rounded-full border border-white/20"></div>
    </div>

    <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-7">
        
        <!-- Top Row: Headline + 3 Action Pill Buttons -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5 mb-5 sm:mb-6">
            
            <!-- Left Headline & Subtext -->
            <div class="space-y-1">
                <h1 class="text-xl sm:text-2xl md:text-3xl font-black text-white tracking-tight leading-snug">
                    UK's Top Online  <span class="font-extrabold text-white">B2B Marketplace</span>
                </h1>
                <p class="text-xs sm:text-sm text-blue-200/90 font-medium">
                   Connecting Buyers with Trusted Sellers from China, India, Europe and other countries
                </p>
            </div>

            <!-- Right: 3 White Pill Action Buttons (Image Replica) -->
            <div class="flex flex-wrap items-center gap-2 sm:gap-3">
                
                <!-- 1. Post Requirement (THE ONLY "POST REQUIREMENT" BUTTON ON THE ENTIRE HOMEPAGE) -->
                <button type="button" 
                        onclick="window.openRfqModal()" 
                        class="inline-flex items-center space-x-2 px-4 sm:px-5 py-2.5 bg-white text-slate-900 hover:bg-slate-100 rounded-full font-extrabold text-xs sm:text-sm shadow-md transition transform hover:scale-[1.02] active:scale-95 cursor-pointer flex-shrink-0">
                    <i class="fa-regular fa-file-lines text-slate-700 text-xs sm:text-sm"></i>
                    <span>Post Requirement</span>
                    <i class="fa-solid fa-arrow-right text-[10px] text-slate-500"></i>
                </button>

                <!-- 2. Start Selling -->
                <!-- <a href="{{ route('register', ['role' => 'supplier']) }}" 
                   class="inline-flex items-center space-x-2 px-4 sm:px-5 py-2.5 bg-white text-emerald-700 hover:bg-slate-100 rounded-full font-extrabold text-xs sm:text-sm shadow-md transition transform hover:scale-[1.02] active:scale-95 flex-shrink-0">
                    <i class="fa-solid fa-chart-simple text-emerald-600 text-xs sm:text-sm"></i>
                    <span>Start Selling</span>
                    <i class="fa-solid fa-arrow-right text-[10px] text-emerald-600"></i>
                </a> -->

                <!-- 3. Sign In / My Account -->
                @guest
                    <a href="{{ route('login') }}" 
                       class="inline-flex items-center space-x-2 px-4 sm:px-5 py-2.5 bg-white text-amber-700 hover:bg-slate-100 rounded-full font-extrabold text-xs sm:text-sm shadow-md transition transform hover:scale-[1.02] active:scale-95 flex-shrink-0">
                        <i class="fa-regular fa-user text-amber-600 text-xs sm:text-sm"></i>
                        <span>Sign In</span>
                        <i class="fa-solid fa-arrow-right text-[10px] text-amber-600"></i>
                    </a>
                @else
                    <a href="
                        @if(Auth::user()->isSuperAdmin() || Auth::user()->isAdmin()) {{ route('admin.dashboard') }}
                        @elseif(Auth::user()->isSupplier()) {{ route('supplier.dashboard') }}
                        @else {{ route('buyer.dashboard') }}
                        @endif
                    " class="inline-flex items-center space-x-2 px-4 sm:px-5 py-2.5 bg-white text-brand-700 hover:bg-slate-100 rounded-full font-extrabold text-xs sm:text-sm shadow-md transition transform hover:scale-[1.02] active:scale-95 flex-shrink-0">
                        <i class="fa-regular fa-user text-brand-600 text-xs sm:text-sm"></i>
                        <span>Dashboard</span>
                        <i class="fa-solid fa-arrow-right text-[10px] text-brand-600"></i>
                    </a>
                @endguest

            </div>

        </div>

        <!-- Bottom Stats Strip (Exactly as shown in image) -->
        <!--<div class="pt-3.5 sm:pt-4 border-t border-white/15 grid grid-cols-2 md:grid-cols-4 gap-3 sm:gap-4 text-white">-->
            
        <!--    <div class="flex items-baseline space-x-1.5 sm:space-x-2">-->
        <!--        <span class="text-lg sm:text-xl md:text-2xl font-black text-white">2.5M+</span>-->
        <!--        <span class="text-[10px] sm:text-xs text-blue-200 uppercase font-bold tracking-wider">Buyers</span>-->
        <!--    </div>-->

        <!--    <div class="flex items-baseline space-x-1.5 sm:space-x-2">-->
        <!--        <span class="text-lg sm:text-xl md:text-2xl font-black text-white">150K+</span>-->
        <!--        <span class="text-[10px] sm:text-xs text-blue-200 uppercase font-bold tracking-wider">Sellers</span>-->
        <!--    </div>-->

        <!--    <div class="flex items-baseline space-x-1.5 sm:space-x-2">-->
        <!--        <span class="text-lg sm:text-xl md:text-2xl font-black text-white">12M+</span>-->
        <!--        <span class="text-[10px] sm:text-xs text-blue-200 uppercase font-bold tracking-wider">Products & Services</span>-->
        <!--    </div>-->

        <!--    <div class="flex items-baseline space-x-1.5 sm:space-x-2">-->
        <!--        <span class="text-lg sm:text-xl md:text-2xl font-black text-white">25+ Years</span>-->
        <!--        <span class="text-[10px] sm:text-xs text-blue-200 uppercase font-bold tracking-wider">Empowering Businesses</span>-->
        <!--    </div>-->

        <!--</div>-->

    </div>
</section>





<!-- ==========================================
     SECTION 4: CORE PRODUCT CATEGORIES GRID (IndiaMART 5-Column Grid)
========================================== -->
<section class="py-5 lg:py-12 bg-white lg:bg-slate-50/60 border-b border-slate-200/80 mt-2 lg:mt-0">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
        
        <div class="flex flex-row justify-between items-center lg:items-end mb-4 lg:mb-8 gap-3">
            <div>
                <span class="text-[10px] lg:text-xs font-bold text-brand-700 uppercase tracking-wider block">Browse by Industry Sectors</span>
                <h2 class="text-base lg:text-3xl font-extrabold text-slate-900 tracking-tight">Core Product Categories</h2>
                <p class="hidden lg:block text-slate-500 text-xs sm:text-sm mt-1">Explore verified industry sectors for all your wholesale requirements.</p>
            </div>
            <a href="{{ route('categories.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center whitespace-nowrap">
                <span>View All</span>
                <i class="fa-solid fa-arrow-right ml-1.5"></i>
            </a>
        </div>

        <!-- Mobile App 4-Column Squircle Category Grid (< 1024px) -->
        <div class="grid grid-cols-4 gap-2.5 lg:hidden">
            @foreach($coreCategories as $category)
                <a href="{{ route('categories.show', $category->slug) }}" class="flex flex-col items-center text-center group active:scale-95 transition">
                    <div class="w-full aspect-square rounded-2xl bg-slate-100 border border-slate-200/80 overflow-hidden mb-1.5 shadow-xs">
                        <img src="{{ $category->image_url }}" alt="{{ $category->name }}" class="w-full h-full object-cover" loading="lazy">
                    </div>
                    <span class="text-[10px] font-bold text-slate-800 leading-tight line-clamp-2">{{ $category->name }}</span>
                </a>
            @endforeach
        </div>

        <!-- Desktop 5-column grid (1024px+ UNCHANGED) -->
        <div class="hidden lg:grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-3 sm:gap-4">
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
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================
     SECTION 5: POPULAR SUBCATEGORIES CARDS
========================================== -->
@if(isset($categoriesWithSubs) && $categoriesWithSubs->count() > 0)
<section class="py-5 lg:py-12 bg-white border-b border-slate-200/80 mt-2 lg:mt-0">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 space-y-6 lg:space-y-12">

        @foreach($categoriesWithSubs as $category)
            @if($category->subcategories->count() > 0)
            <div>
                <!-- Heading: Category Name -->
                <div class="flex justify-between items-center lg:items-end mb-3 lg:mb-6 gap-3">
                    <div>
                        <span class="text-[10px] lg:text-xs font-bold text-brand-700 uppercase tracking-wider block">Trending Segments</span>
                        <h2 class="text-base lg:text-2xl font-extrabold text-slate-900 tracking-tight">
                            <a href="{{ route('categories.show', $category->slug) }}" class="hover:text-brand-700 transition">
                                {{ $category->name }}
                            </a>
                        </h2>
                    </div>
                    <a href="{{ route('categories.show', $category->slug) }}"
                       class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center whitespace-nowrap">
                        <span>View All</span>
                        <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
                    </a>
                </div>

                <!-- Subcategory Cards: Horizontal App Swipe Rail on Mobile, 5-col Grid on Desktop -->
                <div class="flex lg:grid lg:grid-cols-5 overflow-x-auto lg:overflow-visible snap-x snap-mandatory no-scrollbar mobile-scroll-rail -mx-3.5 px-3.5 lg:mx-0 lg:px-0 gap-2.5 lg:gap-4">
                    @foreach($category->subcategories as $sub)
                        <a href="{{ route('products.index', ['category' => $sub->slug]) }}"
                           class="w-[120px] sm:w-[140px] lg:w-auto flex-shrink-0 snap-start group bg-white rounded-2xl p-2 lg:p-3 border border-slate-200 hover:border-brand-500 hover:shadow-md active:scale-95 transition flex flex-col items-center text-center">
                            <div class="w-full aspect-square rounded-xl bg-slate-100 overflow-hidden mb-2 relative">
                                <img src="{{ $sub->image_url }}" alt="{{ $sub->name }}"
                                     class="w-full h-full object-cover group-hover:scale-110 transition duration-300"
                                     loading="lazy">
                            </div>
                            <span class="font-bold text-slate-900 text-[11px] lg:text-xs group-hover:text-brand-700 transition line-clamp-2 leading-tight">
                                {{ $sub->name }}
                            </span>
                        </a>
                    @endforeach
                </div>
            </div>
            @endif
        @endforeach

    </div>
</section>
@endif

<!-- ==========================================
     SECTION 6: FEATURED PRODUCTS (With "Get Best Price" Quote Trigger)
========================================== -->
<section class="py-5 lg:py-12 bg-slate-50/70 border-b border-slate-200/80 mt-2 lg:mt-0">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <div class="flex flex-row justify-between items-center lg:items-end mb-4 lg:mb-8 gap-2 sm:gap-3">
            <div>
                <span class="text-[10px] lg:text-xs font-bold text-brand-700 uppercase tracking-wider block">Verified Listings</span>
                <h2 class="text-base lg:text-3xl font-extrabold text-slate-900 tracking-tight">Featured Products</h2>
                <p class="hidden lg:block text-slate-500 text-xs sm:text-sm mt-0.5">Click "Get Best Price" to receive direct quotes from manufacturers.</p>
            </div>
            <a href="{{ route('products.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center whitespace-nowrap">
                <span>View All</span>
                <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        <!-- 5 Product Cards Grid: 2 cols mobile, 5 cols desktop -->
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5 sm:gap-4">
            @foreach($featuredProducts as $product)
                <div class="bg-white rounded-2xl border border-slate-200/90 overflow-hidden hover:shadow-lg active:scale-[0.99] transition duration-200 flex flex-col justify-between group shadow-xs lg:shadow-none">
                    <div>
                        <!-- Product Image (Aspect Ratio 4:3) -->
                        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                            <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
                                <img src="{{ $product->main_image }}" alt="{{ $product->name }}" 
                                     class="w-full h-full object-cover group-hover:scale-105 transition duration-300"
                                     loading="lazy">
                            </a>
                            
                            <!-- Origin Country Badge -->
                            <div class="absolute top-1.5 left-1.5 bg-white/95 backdrop-blur-sm px-1.5 py-0.5 rounded-md text-[9px] sm:text-[10px] font-bold text-slate-800 shadow-xs flex items-center space-x-1">
                                <span>{{ $product->country_flag }}</span>
                                <span class="hidden sm:inline">{{ $product->origin_country }}</span>
                            </div>

                            <!-- Wishlist Heart Button -->
                            <div class="absolute top-1.5 right-1.5 z-10">
                                <x-wishlist-button :product-id="$product->id" />
                            </div>

                            @if($product->company && $product->company->is_verified)
                                <div class="absolute bottom-1.5 left-1.5 bg-emerald-600/95 text-white px-1.5 py-0.5 rounded-md text-[8px] sm:text-[9px] font-bold uppercase shadow-xs flex items-center space-x-0.5">
                                    <i class="fa-solid fa-circle-check"></i>
                                    <span class="hidden sm:inline">Verified</span>
                                </div>
                            @endif
                        </div>

                        <!-- Content -->
                        <div class="p-2 lg:p-3.5">
                            <h3 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug hover:text-brand-700 transition line-clamp-2 mb-1 min-h-[32px] sm:min-h-[38px]">
                                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>

                            <div class="text-[10px] sm:text-[11px] text-slate-500 mb-1.5 lg:mb-2 truncate">
                                <span class="hidden sm:inline">Seller: </span><strong class="text-slate-700">{{ $product->company->company_name ?? 'Verified Seller' }}</strong>
                            </div>

                            <!-- Price / MOQ (B2B Price Only) -->
                            <div class="bg-slate-50 p-1.5 lg:p-2 rounded-xl border border-slate-100 mb-1.5 lg:mb-2">
                                <div class="flex flex-col sm:flex-row sm:items-baseline sm:justify-between gap-0.5 sm:gap-1">
                                    <div>
                                        <span class="text-xs sm:text-base font-black text-slate-900">£{{ number_format($product->b2b_price, 2) }}</span>
                                        <span class="text-[9px] sm:text-[10px] text-slate-500">/ {{ $product->unit }}</span>
                                    </div>
                                    <div class="text-[9px] sm:text-[10px] font-semibold text-slate-500">
                                        MOQ: <strong class="text-slate-800">{{ $product->moq }}</strong>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Card Actions -->
                    <div class="p-2 lg:p-3.5 pt-0 grid grid-cols-2 gap-1.5 sm:gap-2">
                        <a href="{{ route('products.show', $product->slug) }}" class="text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold border border-slate-200 text-slate-700 hover:bg-slate-50 active:scale-95 transition">
                            Details
                        </a>

                        <!-- GET BEST PRICE / BUY BUTTON -->
                        @if($product->direct_purchase_enabled && !$product->price_on_request)
                            @auth
                                <form action="{{ route('cart.add') }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $product->id }}">
                                    <input type="hidden" name="quantity" value="{{ $product->moq }}">
                                    <button type="submit" class="w-full text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold bg-brand-700 hover:bg-brand-800 text-white active:scale-95 transition flex items-center justify-center space-x-1 cursor-pointer">
                                        <i class="fa-solid fa-cart-plus text-[9px] sm:text-[10px]"></i>
                                        <span>Buy</span>
                                    </button>
                                </form>
                            @else
                                <a href="{{ route('login') }}" class="w-full text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold bg-brand-700 hover:bg-brand-800 text-white active:scale-95 transition flex items-center justify-center space-x-1">
                                    <i class="fa-solid fa-cart-plus text-[9px] sm:text-[10px]"></i>
                                    <span>Buy</span>
                                </a>
                            @endauth
                        @else
                                    <button type="button" 
                                            onclick="window.openRfqModal('{{ addslashes($product->name) }}')" 
                                            class="text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white active:scale-95 transition cursor-pointer">
                                        Get Price
                                    </button>
                                @endif
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

<!-- ==========================================
     SECTION 7: TOP SOURCING CITIES & HUBS
========================================== -->
@if(isset($topCities) && $topCities->count() > 0)
<section class="py-5 lg:py-12 bg-white border-b border-slate-200/80 mt-2 lg:mt-0">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <div class="flex flex-row justify-between items-center lg:items-end mb-4 lg:mb-8 gap-2 sm:gap-3">
            <div>
                <span class="text-[10px] lg:text-xs font-bold text-brand-700 uppercase tracking-wider block">Global Manufacturing Hubs</span>
                <h2 class="text-base lg:text-3xl font-extrabold text-slate-900 tracking-tight">Top Sourcing Cities</h2>
                <p class="hidden lg:block text-slate-500 text-xs sm:text-sm mt-0.5 sm:mt-1">Connect with industrial clusters and manufacturers in prime trade centers.</p>
            </div>
            <a href="{{ route('suppliers.index') }}" class="text-xs sm:text-sm font-bold text-brand-700 hover:text-brand-800 transition flex items-center whitespace-nowrap">
                <span>View All</span>
                <i class="fa-solid fa-arrow-right ml-1 text-xs"></i>
            </a>
        </div>

        <!-- Horizontal Swipe Rail on Mobile, 5-col Grid on Desktop -->
        <div class="flex lg:grid lg:grid-cols-5 overflow-x-auto lg:overflow-visible snap-x snap-mandatory no-scrollbar mobile-scroll-rail -mx-3.5 px-3.5 lg:mx-0 lg:px-0 gap-2.5 lg:gap-4">
            @foreach($topCities as $city)
                <a href="{{ route('products.index', ['city' => $city->slug]) }}" 
                   class="w-[148px] sm:w-[170px] lg:w-auto flex-shrink-0 snap-start group bg-white rounded-2xl border border-slate-200 overflow-hidden hover:border-brand-500 hover:shadow-md active:scale-95 transition">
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
     SECTION 8: HOW IT WORKS (3 Simple Steps)
========================================== -->
<section class="py-6 lg:py-16 bg-slate-50/70 border-b border-slate-200/80 mt-2 lg:mt-0">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <div class="text-left lg:text-center max-w-xl lg:mx-auto mb-4 lg:mb-10">
            <span class="text-[10px] lg:text-xs font-bold text-brand-700 uppercase tracking-wider block">Simple Process</span>
            <h2 class="text-base lg:text-3xl font-extrabold text-slate-900 tracking-tight">How Mart Works</h2>
            <p class="hidden lg:block text-slate-500 text-xs sm:text-sm mt-1.5">Buy directly from wholesale manufacturers in 3 easy steps.</p>
        </div>

        <div class="flex md:grid md:grid-cols-3 overflow-x-auto md:overflow-visible snap-x snap-mandatory no-scrollbar mobile-scroll-rail -mx-3.5 px-3.5 md:mx-0 md:px-0 gap-3 md:gap-6">
            
            <!-- Step 1 -->
            <div class="w-[74vw] sm:w-[280px] md:w-auto flex-shrink-0 snap-start bg-white p-5 sm:p-7 rounded-2xl md:rounded-3xl border border-slate-200 shadow-xs md:shadow-sm text-left md:text-center space-y-2.5 md:space-y-3 relative">
                <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl bg-amber-50 text-amber-600 text-lg md:text-xl font-black flex items-center justify-center md:mx-auto shadow-xs">
                    1
                </div>
                <h3 class="font-bold text-slate-900 text-sm md:text-base">Post Your Requirement</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Click "Post Requirement" and enter your product name, estimated quantity, and delivery destination.
                </p>
            </div>

            <!-- Step 2 -->
            <div class="w-[74vw] sm:w-[280px] md:w-auto flex-shrink-0 snap-start bg-white p-5 sm:p-7 rounded-2xl md:rounded-3xl border border-slate-200 shadow-xs md:shadow-sm text-left md:text-center space-y-2.5 md:space-y-3 relative">
                <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl bg-brand-50 text-brand-700 text-lg md:text-xl font-black flex items-center justify-center md:mx-auto shadow-xs">
                    2
                </div>
                <h3 class="font-bold text-slate-900 text-sm md:text-base">Receive Verified Quotes</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Verified manufacturers & suppliers review your lead and send direct competitive price quotations.
                </p>
            </div>

            <!-- Step 3 -->
            <div class="w-[74vw] sm:w-[280px] md:w-auto flex-shrink-0 snap-start bg-white p-5 sm:p-7 rounded-2xl md:rounded-3xl border border-slate-200 shadow-xs md:shadow-sm text-left md:text-center space-y-2.5 md:space-y-3 relative">
                <div class="w-10 h-10 md:w-12 md:h-12 rounded-xl md:rounded-2xl bg-emerald-50 text-emerald-600 text-lg md:text-xl font-black flex items-center justify-center md:mx-auto shadow-xs">
                    3
                </div>
                <h3 class="font-bold text-slate-900 text-sm md:text-base">Compare & Deal Directly</h3>
                <p class="text-xs text-slate-500 leading-relaxed">
                    Compare supplier rates, verify credentials, discuss specifications, and close deals securely.
                </p>
            </div>

        </div>
    </div>
</section>

<!-- ==========================================
     SECTION 9: CTA BANNER
========================================== -->
<section class="py-6 lg:py-12 bg-white mt-2 lg:mt-0">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <div class="flex md:grid md:grid-cols-2 overflow-x-auto md:overflow-visible snap-x snap-mandatory no-scrollbar mobile-scroll-rail -mx-3.5 px-3.5 md:mx-0 md:px-0 gap-3 md:gap-6">
            
            <!-- Buyer CTA -->
            <div class="w-[82vw] sm:w-[340px] md:w-auto flex-shrink-0 snap-start bg-gradient-to-r from-brand-900 via-blue-900 to-brand-800 rounded-2xl md:rounded-3xl p-5 md:p-7 text-white flex flex-col justify-between shadow-lg">
                <div>
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-wider text-amber-300">For Buyers</span>
                    <h3 class="text-base md:text-2xl font-black text-white mt-1 mb-1.5 md:mb-2">Looking for a Wholesale Supplier?</h3>
                    <p class="text-xs text-blue-100 mb-4 md:mb-6 leading-relaxed">
                        Explore thousands of verified manufacturers, calculate landed duty, and buy with full confidence.
                    </p>
                </div>
                <div>
                    <a href="{{ route('products.index') }}" 
                       class="inline-flex items-center px-4 md:px-5 py-2.5 md:py-3 rounded-xl bg-gradient-to-r from-amber-500 to-orange-500 hover:from-amber-600 hover:to-orange-600 text-white font-black text-xs shadow-md transition transform hover:scale-105 active:scale-95">
                        <i class="fa-solid fa-boxes-stacked mr-2"></i> Browse Wholesale Products
                    </a>
                </div>
            </div>

            <!-- Supplier CTA -->
            <div class="w-[82vw] sm:w-[340px] md:w-auto flex-shrink-0 snap-start bg-gradient-to-r from-slate-900 to-slate-800 rounded-2xl md:rounded-3xl p-5 md:p-7 text-white flex flex-col justify-between shadow-lg">
                <div>
                    <span class="text-[10px] md:text-xs font-bold uppercase tracking-wider text-emerald-400">For Manufacturers & Suppliers</span>
                    <h3 class="text-base md:text-2xl font-black text-white mt-1 mb-1.5 md:mb-2">Grow Your Business with Mart</h3>
                    <p class="text-xs text-slate-300 mb-4 md:mb-6 leading-relaxed">
                        Register your business, list wholesale products, and connect with thousands of active procurement buyers.
                    </p>
                </div>
                <div>
                    <a href="{{ route('register', ['role' => 'supplier']) }}" 
                       class="inline-flex items-center px-4 md:px-5 py-2.5 md:py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow transition transform hover:scale-105 active:scale-95">
                        <i class="fa-solid fa-store mr-2"></i> Register as Supplier
                    </a>
                </div>
            </div>

        </div>
    </div>
</section>

@endsection
