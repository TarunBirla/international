<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="theme-color" content="#0358a1">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.json">
    <title>@yield('title', 'Mart — B2B Marketplace & Sourcing')</title>
    <meta name="description" content="@yield('meta_description', 'Mart connects verified manufacturers and suppliers with wholesale buyers. Simple B2B sourcing, instant quotations, and trade assurance.')">

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Tailwind CSS CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#f0f7ff',
                            100: '#e0effe',
                            200: '#bae0fd',
                            300: '#7cc7fb',
                            400: '#38a8f7',
                            500: '#0e8ce9',
                            600: '#026ec7',
                            700: '#0358a1',
                            800: '#074a85',
                            900: '#0c3f6e',
                            950: '#082849',
                        },
                        perlcon: {
                            blue: '#0e3a6a',
                            navy: '#082342',
                            accent: '#f97316',
                            light: '#f8fafc',
                        }
                    },
                    fontFamily: {
                        sans: ['Plus Jakarta Sans', 'Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Alpine.js for lightweight UI interactivity -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js"></script>

    <style>
        body {
            background-color: #ffffff;
            color: #1e293b;
        }
        [x-cloak] { display: none !important; }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }
        .pb-safe { padding-bottom: env(safe-area-inset-bottom, 0px); }
        @media (max-width: 1023px) {
            html, body {
                background-color: #f4f6f9;
                -webkit-tap-highlight-color: transparent;
                overscroll-behavior-y: contain;
            }
            .mobile-scroll-rail {
                -webkit-overflow-scrolling: touch;
                scroll-behavior: smooth;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-white text-slate-800 antialiased flex flex-col min-h-screen">

    @php
        $cartCount = $globalCartCount ?? (Auth::check() ? Auth::user()->cartItems()->count() : count(session('cart', [])));
        $wishlistCount = $globalWishlistCount ?? 0;
        $dashboardUrl = route('login');
        if (Auth::check()) {
            if (Auth::user()->isSuperAdmin() || Auth::user()->isAdmin()) {
                $dashboardUrl = route('admin.dashboard');
            } elseif (Auth::user()->isSupplier()) {
                $dashboardUrl = route('supplier.dashboard');
            } elseif (Auth::user()->isLogistics()) {
                $dashboardUrl = route('logistics.dashboard');
            } elseif (Auth::user()->isCustoms()) {
                $dashboardUrl = route('customs.dashboard');
            } else {
                $dashboardUrl = route('buyer.dashboard');
            }
        }
    @endphp

    <!-- Main Navigation Header -->
    <header class="bg-white border-b border-slate-200/90 sticky top-0 z-40 shadow-xs lg:shadow-sm" x-data="{ mobileMenuOpen: false }">
        
        <!-- ==========================================
             MOBILE APP TOP BAR + STICKY SEARCH (< 1024px)
             ========================================== -->
        <div class="lg:hidden bg-white">
            <!-- Top Row: Drawer Toggle, Brand, Quick Actions -->
            <div class="px-3.5 pt-2.5 pb-2 flex items-center justify-between gap-2">
                <div class="flex items-center space-x-2.5 min-w-0">
                    <button @click="mobileMenuOpen = true"
                            type="button"
                            class="w-9 h-9 rounded-xl bg-slate-100 hover:bg-slate-200 active:scale-95 text-slate-700 flex items-center justify-center transition flex-shrink-0"
                            aria-label="Open App Menu">
                        <i class="fa-solid fa-bars text-base"></i>
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center space-x-2 min-w-0">
                        <div class="w-8 h-8 rounded-xl bg-gradient-to-tr from-brand-700 to-blue-500 flex items-center justify-center text-white text-sm font-black shadow-sm shadow-brand-700/20 flex-shrink-0">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </div>
                        <div class="leading-none">
                            <span class="text-lg font-black tracking-tight text-slate-900 block">Mart</span>
                            <span class="text-[9px] font-bold text-brand-700 uppercase tracking-wider block">B2B Sourcing</span>
                        </div>
                    </a>
                </div>

                <div class="flex items-center space-x-1.5 flex-shrink-0">
                    <a href="{{ route('wishlist.index') }}"
                       class="relative w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center active:scale-95 transition"
                       aria-label="Wishlist">
                        <i class="fa-solid fa-heart text-sm {{ $wishlistCount > 0 ? 'text-rose-500' : 'text-slate-600' }}"></i>
                        <span class="js-wishlist-badge absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-rose-600 text-white font-bold text-[10px] rounded-full flex items-center justify-center shadow {{ $wishlistCount > 0 ? '' : 'hidden' }}">
                            {{ $wishlistCount }}
                        </span>
                    </a>

                    <a href="{{ route('cart.index') }}"
                       class="relative w-9 h-9 rounded-xl bg-slate-100 text-slate-700 flex items-center justify-center active:scale-95 transition"
                       aria-label="Procurement Cart">
                        <i class="fa-solid fa-cart-shopping text-sm"></i>
                        @if($cartCount > 0)
                            <span class="absolute -top-1 -right-1 min-w-[18px] h-[18px] px-1 bg-rose-600 text-white font-bold text-[10px] rounded-full flex items-center justify-center shadow">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    @auth
                        <a href="{{ $dashboardUrl }}"
                           class="w-9 h-9 rounded-full bg-brand-700 text-white font-black text-xs flex items-center justify-center shadow-sm active:scale-95 transition"
                           title="My Dashboard">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="px-2.5 py-1.5 rounded-xl bg-brand-700 text-white text-[11px] font-bold shadow-xs active:scale-95 transition">
                            Sign In
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Second Row: Always-Visible App Search Pill -->
            <div class="px-3.5 pb-2.5">
                <form action="{{ route('products.index') }}" method="GET"
                      class="flex items-center bg-slate-100/90 border border-slate-200/80 rounded-2xl px-3 py-1.5 focus-within:bg-white focus-within:border-brand-500 focus-within:ring-2 focus-within:ring-brand-100 transition">
                    <i class="fa-solid fa-magnifying-glass text-slate-400 text-xs mr-2.5 flex-shrink-0"></i>
                    <input type="text"
                           name="q"
                           value="{{ request('q') }}"
                           placeholder="Search machinery, products, suppliers..."
                           class="flex-1 bg-transparent text-sm text-slate-800 placeholder-slate-400 focus:outline-none py-1 min-w-0">
                    @if(request()->filled('q'))
                        <a href="{{ route('products.index') }}" class="text-slate-400 hover:text-slate-600 px-1.5" aria-label="Clear search">
                            <i class="fa-solid fa-circle-xmark text-xs"></i>
                        </a>
                    @endif
                    <a href="{{ route('categories.index') }}"
                       class="ml-1.5 pl-2 border-l border-slate-200 text-brand-700 text-xs font-bold flex items-center flex-shrink-0 py-1"
                       title="Browse Categories">
                        <i class="fa-solid fa-sliders"></i>
                    </a>
                </form>
            </div>
        </div>

        <!-- ==========================================
             DESKTOP HEADER (1024px+ UNCHANGED)
             ========================================== -->
        <div class="hidden lg:block max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16 sm:h-20 gap-2 sm:gap-4">
                
                <!-- Logo & Brand -->
                <div class="flex items-center space-x-2 sm:space-x-3 flex-shrink-0">
                    <a href="{{ route('home') }}" class="flex items-center space-x-2 sm:space-x-2.5 group">
                        <div class="w-9 h-9 sm:w-10 sm:h-10 rounded-xl bg-gradient-to-tr from-brand-700 to-blue-500 flex items-center justify-center text-white text-lg sm:text-xl font-black shadow-md shadow-brand-700/20 group-hover:scale-105 transition transform">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </div>
                        <div>
                            <span class="text-xl sm:text-2xl font-black tracking-tight text-slate-900 flex items-center">
                                Mart
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Global Search Bar with Category Dropdown -->
                <div class="hidden lg:flex flex-1 max-w-2xl mx-4">
                    <form action="{{ route('products.index') }}" method="GET" class="w-full flex rounded-xl border-2 border-slate-200 hover:border-brand-500 focus-within:border-brand-600 focus-within:ring-2 focus-within:ring-brand-100 transition bg-white overflow-hidden shadow-sm">
                        <select name="category" class="bg-slate-50 text-slate-700 text-xs font-semibold px-3 py-2.5 border-r border-slate-200 focus:outline-none cursor-pointer max-w-[170px]">
                            <option value="">All Categories</option>
                            @if(isset($globalCategories))
                                @foreach($globalCategories as $cat)
                                    <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                        {{ $cat->name }}
                                    </option>
                                    @if($cat->subcategories && $cat->subcategories->count() > 0)
                                        @foreach($cat->subcategories as $sub)
                                            <option value="{{ $sub->slug }}" {{ request('category') === $sub->slug ? 'selected' : '' }}>
                                                &nbsp;&nbsp;↳ {{ $sub->name }}
                                            </option>
                                        @endforeach
                                    @endif
                                @endforeach
                            @endif
                        </select>
                        <input type="text" name="q" value="{{ request('q') }}" placeholder="Search products, machinery, suppliers, materials..." class="flex-1 px-4 py-2.5 text-sm text-slate-800 placeholder-slate-400 focus:outline-none">
                        <button type="submit" class="bg-brand-700 hover:bg-brand-800 text-white px-6 font-bold text-sm flex items-center justify-center transition">
                            <i class="fa-solid fa-magnifying-glass mr-2"></i> Search
                        </button>
                    </form>
                </div>

                <!-- Right Action Buttons -->
                <div class="flex items-center space-x-2 sm:space-x-3">
                    
                    <!-- Wishlist Link -->
                    <a href="{{ route('wishlist.index') }}" class="relative p-2.5 text-slate-600 hover:text-rose-600 rounded-xl hover:bg-slate-50 transition" title="Saved Wishlist">
                        <i class="fa-solid fa-heart text-lg {{ $wishlistCount > 0 ? 'text-rose-500' : '' }}"></i>
                        <span class="js-wishlist-badge absolute top-1 right-1 w-5 h-5 bg-rose-600 text-white font-bold text-[10px] rounded-full flex items-center justify-center shadow {{ $wishlistCount > 0 ? '' : 'hidden' }}">
                            {{ $wishlistCount }}
                        </span>
                    </a>

                    <!-- Cart Link -->
                    <a href="{{ route('cart.index') }}" class="relative p-2.5 text-slate-600 hover:text-brand-700 rounded-xl hover:bg-slate-50 transition" title="Procurement Cart">
                        <i class="fa-solid fa-cart-shopping text-lg"></i>
                        @if($cartCount > 0)
                            <span class="absolute top-1 right-1 w-5 h-5 bg-rose-600 text-white font-bold text-[10px] rounded-full flex items-center justify-center shadow">
                                {{ $cartCount }}
                            </span>
                        @endif
                    </a>

                    <!-- Auth Dropdown / Buttons -->
                    @auth
                        <div class="relative" x-data="{ open: false }">
                            <button @click="open = !open" class="flex items-center space-x-2 text-sm font-semibold text-slate-700 p-2 rounded-xl hover:bg-slate-100 transition focus:outline-none">
                                <div class="w-8 h-8 rounded-full bg-brand-700 text-white font-bold flex items-center justify-center text-xs">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span class="hidden md:inline font-bold text-slate-900 max-w-[120px] truncate">{{ Auth::user()->name }}</span>
                                <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                            </button>

                            <!-- Dropdown Menu -->
                            <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-64 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 z-50">
                                <div class="px-4 py-3 border-b border-slate-100">
                                    <p class="text-xs text-slate-500 font-medium">Signed in as</p>
                                    <p class="text-sm font-bold text-slate-900 truncate">{{ Auth::user()->email }}</p>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded text-[10px] font-bold uppercase bg-brand-50 text-brand-700 border border-brand-200">
                                        Role: {{ str_replace('_', ' ', Auth::user()->role) }}
                                    </span>
                                </div>

                                <!-- Role Dashboard Link -->
                                <a href="{{ $dashboardUrl }}" class="flex items-center px-4 py-2.5 text-sm font-semibold text-brand-700 hover:bg-brand-50 transition">
                                    <i class="fa-solid fa-gauge-high mr-2.5 text-brand-600"></i> My Dashboard
                                </a>

                                <a href="{{ route('messages.index') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition">
                                    <i class="fa-solid fa-comments mr-2.5 text-slate-400"></i> Messages & Enquiries
                                </a>

                                @if(Auth::user()->isBuyer())
                                    <a href="{{ route('buyer.orders') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition">
                                        <i class="fa-solid fa-box mr-2.5 text-slate-400"></i> My Purchase Orders
                                    </a>
                                @endif

                                @if(Auth::user()->isSupplier())
                                    <a href="{{ route('supplier.products') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition">
                                        <i class="fa-solid fa-boxes-stacked mr-2.5 text-slate-400"></i> Manage Products
                                    </a>
                                    <a href="{{ route('supplier.orders') }}" class="flex items-center px-4 py-2 text-sm text-slate-700 hover:bg-slate-50 transition">
                                        <i class="fa-solid fa-truck-ramp-box mr-2.5 text-slate-400"></i> Production Orders
                                    </a>
                                @endif

                                <div class="border-t border-slate-100 my-1"></div>
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full text-left px-4 py-2 text-sm text-rose-600 hover:bg-rose-50 transition font-semibold flex items-center">
                                        <i class="fa-solid fa-right-from-bracket mr-2.5"></i> Sign Out
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <div class="flex items-center space-x-1 sm:space-x-2">
                            <a href="{{ route('login') }}" class="text-xs sm:text-sm font-bold text-slate-700 hover:text-brand-700 px-2.5 py-1.5 sm:px-3 sm:py-2 rounded-xl transition">
                                Sign In
                            </a>
                            <a href="{{ route('register') }}" class="text-xs sm:text-sm font-bold bg-brand-700 hover:bg-brand-800 text-white px-3 py-1.5 sm:px-4 sm:py-2.5 rounded-xl shadow-sm transition">
                                Register
                            </a>
                        </div>
                    @endauth
                </div>
            </div>

            <!-- Secondary Subnav -->
            <nav class="hidden lg:flex items-center space-x-6 py-2.5 border-t border-slate-100 text-xs font-semibold text-slate-600">
                <a href="{{ route('categories.index') }}" class="hover:text-brand-700 transition">
                    All Categories
                </a>
                <a href="{{ route('products.index') }}" class="hover:text-brand-700 transition">
                    Products
                </a>
                <a href="{{ route('suppliers.index') }}" class="hover:text-brand-700 transition">
                    Suppliers
                </a>
                <a href="{{ route('about') }}" class="hover:text-brand-700 transition">
                    About Us
                </a>
                <a href="{{ route('shipping') }}" class="hover:text-brand-700 transition">
                    Shipping
                </a>
                <a href="{{ route('customs') }}" class="hover:text-brand-700 transition">
                    Customs
                </a>
                <a href="{{ route('calculator.index') }}" class="hover:text-brand-700 transition">
                    Calculator
                </a>
            </nav>
        </div>

        <!-- ==========================================
             MOBILE APP SLIDE-OVER DRAWER (< 1024px)
             ========================================== -->
        <div x-show="mobileMenuOpen"
             x-transition:enter="transition-opacity ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false"
             x-cloak
             class="lg:hidden fixed inset-0 bg-slate-950/60 backdrop-blur-xs z-50"></div>

        <aside x-show="mobileMenuOpen"
               x-transition:enter="transition transform ease-out duration-250"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transition transform ease-in duration-200"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full"
               x-cloak
               class="lg:hidden fixed inset-y-0 left-0 z-50 w-[84vw] max-w-xs bg-white shadow-2xl flex flex-col">

            <!-- Drawer Header Card -->
            <div class="bg-gradient-to-br from-[#172574] via-brand-800 to-brand-700 text-white p-4 pt-5">
                <div class="flex items-start justify-between mb-3">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-10 h-10 rounded-xl bg-white/15 backdrop-blur-xs border border-white/20 flex items-center justify-center text-white text-lg font-black">
                            @auth
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            @else
                                <i class="fa-solid fa-bag-shopping"></i>
                            @endauth
                        </div>
                        <div class="min-w-0">
                            @auth
                                <p class="text-sm font-black truncate max-w-[160px]">{{ Auth::user()->name }}</p>
                                <span class="inline-block text-[10px] font-bold uppercase tracking-wider px-2 py-0.5 rounded-full bg-white/20 text-blue-100">
                                    {{ str_replace('_', ' ', Auth::user()->role) }}
                                </span>
                            @else
                                <p class="text-sm font-black">Welcome to Mart</p>
                                <p class="text-[11px] text-blue-200">UK's Online B2B Marketplace</p>
                            @endauth
                        </div>
                    </div>
                    <button @click="mobileMenuOpen = false" type="button" class="w-8 h-8 rounded-xl bg-white/15 hover:bg-white/25 flex items-center justify-center text-white" aria-label="Close Menu">
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>

                @guest
                    <div class="grid grid-cols-2 gap-2 pt-1">
                        <a href="{{ route('login') }}" class="py-2 rounded-xl bg-white text-brand-900 font-extrabold text-xs text-center shadow-sm">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="py-2 rounded-xl bg-amber-500 text-white font-extrabold text-xs text-center shadow-sm">
                            Join Free
                        </a>
                    </div>
                @else
                    <a href="{{ $dashboardUrl }}" class="mt-1 flex items-center justify-between px-3 py-2 rounded-xl bg-white/15 hover:bg-white/20 text-xs font-bold transition">
                        <span><i class="fa-solid fa-gauge-high mr-2"></i> Open My Dashboard</span>
                        <i class="fa-solid fa-chevron-right text-[10px]"></i>
                    </a>
                @endguest
            </div>

            <!-- Drawer Body Links -->
            <div class="flex-1 overflow-y-auto px-3 py-4 space-y-5">
                <div>
                    <p class="px-2.5 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">Marketplace</p>
                    <div class="space-y-1">
                        <a href="{{ route('home') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('home') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-house w-4 text-center text-brand-600"></i>
                            <span>Home Feed</span>
                        </a>
                        <a href="{{ route('categories.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('categories.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-border-all w-4 text-center text-brand-600"></i>
                            <span>All Categories</span>
                        </a>
                        <a href="{{ route('products.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('products.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-boxes-stacked w-4 text-center text-brand-600"></i>
                            <span>Wholesale Products</span>
                        </a>
                        <a href="{{ route('suppliers.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('suppliers.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-industry w-4 text-center text-brand-600"></i>
                            <span>Verified Suppliers</span>
                        </a>
                        <a href="{{ route('wishlist.index') }}" class="flex items-center justify-between px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('wishlist.*') ? 'bg-rose-50 text-rose-600' : 'text-slate-700 hover:bg-slate-50' }}">
                            <span class="flex items-center space-x-3">
                                <i class="fa-solid fa-heart w-4 text-center text-rose-500"></i>
                                <span>My Wishlist</span>
                            </span>
                            <span class="js-wishlist-badge px-2 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-extrabold {{ $wishlistCount > 0 ? '' : 'hidden' }}">{{ $wishlistCount }}</span>
                        </a>
                        <button type="button" @click="mobileMenuOpen = false; window.openRfqModal()" class="w-full text-left flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-extrabold text-amber-700 bg-amber-50/70 border border-amber-200/70">
                            <i class="fa-solid fa-bolt w-4 text-center text-amber-500"></i>
                            <span>Post Requirement (Free RFQ)</span>
                        </button>
                    </div>
                </div>

                <div>
                    <p class="px-2.5 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">Trade & Logistics Tools</p>
                    <div class="space-y-1">
                        <a href="{{ route('calculator.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('calculator.*') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-calculator w-4 text-center text-slate-500"></i>
                            <span>UK Landed Cost Calculator</span>
                        </a>
                        <a href="{{ route('shipping') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('shipping') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-ship w-4 text-center text-slate-500"></i>
                            <span>Shipping & Freight</span>
                        </a>
                        <a href="{{ route('customs') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('customs') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-stamp w-4 text-center text-slate-500"></i>
                            <span>Customs Clearance</span>
                        </a>
                        <a href="{{ route('about') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('about') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-circle-info w-4 text-center text-slate-500"></i>
                            <span>About Mart</span>
                        </a>
                        <a href="{{ route('contact') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold {{ request()->routeIs('contact') ? 'bg-brand-50 text-brand-700' : 'text-slate-700 hover:bg-slate-50' }}">
                            <i class="fa-solid fa-headset w-4 text-center text-slate-500"></i>
                            <span>Support & Contact</span>
                        </a>
                    </div>
                </div>

                @auth
                    <div>
                        <p class="px-2.5 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider mb-1.5">My Account</p>
                        <div class="space-y-1">
                            <a href="{{ route('messages.index') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50">
                                <i class="fa-solid fa-comments w-4 text-center text-slate-500"></i>
                                <span>Messages & Enquiries</span>
                            </a>
                            @if(Auth::user()->isBuyer())
                                <a href="{{ route('buyer.orders') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    <i class="fa-solid fa-box w-4 text-center text-slate-500"></i>
                                    <span>My Purchase Orders</span>
                                </a>
                            @endif
                            @if(Auth::user()->isSupplier())
                                <a href="{{ route('supplier.products') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    <i class="fa-solid fa-boxes-stacked w-4 text-center text-slate-500"></i>
                                    <span>Manage Products</span>
                                </a>
                                <a href="{{ route('supplier.orders') }}" class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold text-slate-700 hover:bg-slate-50">
                                    <i class="fa-solid fa-truck-ramp-box w-4 text-center text-slate-500"></i>
                                    <span>Production Orders</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endauth
            </div>

            @auth
                <div class="p-3 border-t border-slate-100 bg-slate-50">
                    <form action="{{ route('logout') }}" method="POST">
                        @csrf
                        <button type="submit" class="w-full py-2.5 px-3 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-xs flex items-center justify-center space-x-2 transition">
                            <i class="fa-solid fa-right-from-bracket"></i>
                            <span>Sign Out</span>
                        </button>
                    </form>
                </div>
            @endauth
        </aside>
    </header>

    <!-- Global Floating Toaster -->
    @include('partials.toaster')

    <!-- Main Page Content -->
    <main class="flex-grow pb-20 lg:pb-0">
        @yield('content')
    </main>

    <!-- Mobile Compact App Footer (< 1024px) -->
    <footer class="lg:hidden bg-slate-900 text-slate-300 border-t border-slate-800 mt-6 pt-6 pb-24 px-4 text-xs" x-data="{ openTab: null }">
        <div class="flex items-center justify-between pb-4 border-b border-slate-800">
            <div class="flex items-center space-x-2.5">
                <div class="w-9 h-9 rounded-xl bg-brand-600 flex items-center justify-center text-white font-black text-base shadow">
                    <i class="fa-solid fa-bag-shopping"></i>
                </div>
                <div>
                    <span class="text-lg font-black text-white tracking-tight block leading-none">Mart</span>
                    <span class="text-[10px] font-semibold text-emerald-400 uppercase">B2B Marketplace</span>
                </div>
            </div>
            <button type="button" onclick="window.openRfqModal()" class="px-3 py-1.5 rounded-full bg-amber-500 text-white font-extrabold text-[11px]">
                
 Requirement
            </button>
        </div>

        <div class="divide-y divide-slate-800">
            <div>
                <button type="button" @click="openTab = openTab === 'sourcing' ? null : 'sourcing'" class="w-full py-3 flex items-center justify-between font-bold text-white text-xs">
                    <span>International Sourcing</span>
                    <i class="fa-solid text-[10px] text-slate-400 transition-transform" :class="openTab === 'sourcing' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                </button>
                <ul x-show="openTab === 'sourcing'" x-cloak class="pb-3 space-y-2 text-slate-400">
                    <li><a href="{{ route('products.index', ['country' => 'India']) }}">🇮🇳 India Heavy Forgings & Castings</a></li>
                    <li><a href="{{ route('products.index', ['country' => 'China']) }}">🇨🇳 China CNC & Robotics</a></li>
                    <li><a href="{{ route('products.index', ['country' => 'Germany']) }}">🇩🇪 German High-Precision Hydraulics</a></li>
                    <li><a href="{{ route('suppliers.index') }}">Verified Supplier Directory</a></li>
                </ul>
            </div>
            <div>
                <button type="button" @click="openTab = openTab === 'logistics' ? null : 'logistics'" class="w-full py-3 flex items-center justify-between font-bold text-white text-xs">
                    <span>Logistics & Customs</span>
                    <i class="fa-solid text-[10px] text-slate-400 transition-transform" :class="openTab === 'logistics' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                </button>
                <ul x-show="openTab === 'logistics'" x-cloak class="pb-3 space-y-2 text-slate-400">
                    <li><a href="{{ route('calculator.index') }}">UK Landed Cost Calculator</a></li>
                    <li><a href="{{ route('shipping') }}">LCL & FCL Ocean Freight</a></li>
                    <li><a href="{{ route('customs') }}">Customs Clearance & HMRC CDS</a></li>
                </ul>
            </div>
            <div>
                <button type="button" @click="openTab = openTab === 'hubs' ? null : 'hubs'" class="w-full py-3 flex items-center justify-between font-bold text-white text-xs">
                    <span>Global Hubs & Support</span>
                    <i class="fa-solid text-[10px] text-slate-400 transition-transform" :class="openTab === 'hubs' ? 'fa-chevron-up' : 'fa-chevron-down'"></i>
                </button>
                <ul x-show="openTab === 'hubs'" x-cloak class="pb-3 space-y-1.5 text-slate-400">
                    <li>London, UK — 25 Bank St, Canary Wharf E14 5JP</li>
                    <li>Pune, India — MIDC Industrial Complex, Bhosari</li>
                    <li>support@international.nexteck.uk</li>
                </ul>
            </div>
        </div>

        <div class="pt-4 border-t border-slate-800 text-center text-[11px] text-slate-500">
            &copy; {{ date('Y') }} Mart. All rights reserved. • Trade Assurance
        </div>
    </footer>

    <!-- Desktop Footer (1024px+ UNCHANGED) -->
    <footer class="hidden lg:block bg-slate-900 text-slate-300 border-t border-slate-800 mt-16 pt-14 pb-8 text-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-8 mb-12">
                
                <!-- Col 1: About Mart -->
                <div class="lg:col-span-2 space-y-4">
                    <div class="flex items-center space-x-2.5">
                        <div class="w-10 h-10 rounded-xl bg-brand-600 flex items-center justify-center text-white font-black text-xl shadow">
                            <i class="fa-solid fa-bag-shopping"></i>
                        </div>
                        <div>
                            <span class="text-2xl font-black text-white tracking-tight">Mart</span>
                            <span class="text-[11px] font-semibold text-emerald-400 block uppercase -mt-1">B2B Marketplace</span>
                        </div>
                    </div>
                    <p class="text-slate-400 text-xs leading-relaxed max-w-sm">
                        Mart is a simple, modern B2B marketplace connecting verified manufacturers and wholesale suppliers directly with buyers. Get quotations, compare prices, and order with confidence.
                    </p>
                    <div class="pt-2 flex items-center space-x-3 text-sm">
                        <span class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-blue-600 transition"><i class="fa-brands fa-linkedin-in"></i></span>
                        <span class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-blue-600 transition"><i class="fa-brands fa-twitter"></i></span>
                        <span class="w-8 h-8 rounded-lg bg-slate-800 flex items-center justify-center text-slate-400 hover:text-white hover:bg-blue-600 transition"><i class="fa-brands fa-youtube"></i></span>
                    </div>
                </div>

                <!-- Col 2: Sourcing by Country -->
                <div>
                    <h4 class="text-white font-bold text-sm mb-4 uppercase tracking-wider">International Sourcing</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ route('products.index', ['country' => 'India']) }}" class="hover:text-white transition">🇮🇳 India Heavy Forgings & Castings</a></li>
                        <li><a href="{{ route('products.index', ['country' => 'China']) }}" class="hover:text-white transition">🇨🇳 China CNC & Robotics</a></li>
                        <li><a href="{{ route('products.index', ['country' => 'Germany']) }}" class="hover:text-white transition">🇩🇪 German High-Precision Hydraulics</a></li>
                        <li><a href="{{ route('products.index', ['country' => 'United Kingdom']) }}" class="hover:text-white transition">🇬🇧 UK Domestic Supplies</a></li>
                        <li><a href="{{ route('suppliers.index') }}" class="hover:text-white transition">Verified Supplier Directory</a></li>
                    </ul>
                </div>

                <!-- Col 3: Logistics & Customs -->
                <div>
                    <h4 class="text-white font-bold text-sm mb-4 uppercase tracking-wider">Logistics & Customs</h4>
                    <ul class="space-y-2 text-xs text-slate-400">
                        <li><a href="{{ route('calculator.index') }}" class="hover:text-white transition">UK Landed Cost Calculator</a></li>
                        <li><a href="{{ route('shipping') }}" class="hover:text-white transition">LCL & FCL Ocean Freight</a></li>
                        <li><a href="{{ route('shipping') }}" class="hover:text-white transition">Air Cargo Express (DHL/FedEx)</a></li>
                        <li><a href="{{ route('customs') }}" class="hover:text-white transition">Junaid & Co. Customs Clearance</a></li>
                        <li><a href="{{ route('customs') }}" class="hover:text-white transition">HMRC CDS & C88 Processing</a></li>
                    </ul>
                </div>

                <!-- Col 4: International Offices -->
                <div>
                    <h4 class="text-white font-bold text-sm mb-4 uppercase tracking-wider">Global Hubs</h4>
                    <ul class="space-y-2.5 text-xs text-slate-400">
                        <li class="flex items-start space-x-2">
                            <i class="fa-solid fa-location-dot mt-0.5 text-blue-500"></i>
                            <span><strong>London, UK:</strong> 25 Bank St, Canary Wharf, London E14 5JP</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <i class="fa-solid fa-location-dot mt-0.5 text-blue-500"></i>
                            <span><strong>Felixstowe Port:</strong> Dock Head House, IP11 3SY</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <i class="fa-solid fa-location-dot mt-0.5 text-blue-500"></i>
                            <span><strong>Pune, India:</strong> MIDC Industrial Complex, Bhosari</span>
                        </li>
                        <li class="flex items-start space-x-2">
                            <i class="fa-solid fa-envelope mt-0.5 text-blue-500"></i>
                            <span>support@international.nexteck.uk</span>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Bottom Copyright & Compliance Bar -->
            <div class="border-t border-slate-800 pt-6 flex flex-col sm:flex-row justify-between items-center text-xs text-slate-500 gap-3">
                <p>&copy; {{ date('Y') }} Mart. All rights reserved.</p>
                <div class="flex items-center space-x-4">
                    <span>Privacy Policy</span>
                    <span>Terms of Trade</span>
                    <span>Trade Assurance Rules</span>
                    <span>ISO 9001 Certified Quality</span>
                </div>
            </div>
        </div>
    </footer>

    <!-- ==========================================
         MOBILE APP BOTTOM NAVIGATION BAR (< 1024px)
         ========================================== -->
    @hasSection('mobile_bottom_bar')
        @yield('mobile_bottom_bar')
    @else
        <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200/90 shadow-[0_-6px_24px_rgba(15,23,42,0.08)] pb-safe" aria-label="Mobile Bottom Navigation">
            <div class="grid grid-cols-5 items-center h-16 px-1">
                <!-- 1. Home -->
                <a href="{{ route('home') }}"
                   class="flex flex-col items-center justify-center space-y-0.5 py-1 active:scale-95 transition {{ request()->routeIs('home') ? 'text-brand-700' : 'text-slate-500 hover:text-slate-800' }}">
                    <i class="fa-solid fa-house text-base"></i>
                    <span class="text-[10px] font-bold tracking-tight">Home</span>
                    @if(request()->routeIs('home'))
                        <span class="w-4 h-0.5 rounded-full bg-brand-700"></span>
                    @endif
                </a>

                <!-- 2. Categories -->
                <a href="{{ route('categories.index') }}"
                   class="flex flex-col items-center justify-center space-y-0.5 py-1 active:scale-95 transition {{ request()->routeIs('categories.*') ? 'text-brand-700' : 'text-slate-500 hover:text-slate-800' }}">
                    <i class="fa-solid fa-border-all text-base"></i>
                    <span class="text-[10px] font-bold tracking-tight">Categories</span>
                    @if(request()->routeIs('categories.*'))
                        <span class="w-4 h-0.5 rounded-full bg-brand-700"></span>
                    @endif
                </a>

                <!-- 3. Post RFQ (Center Action Button) -->
                <div class="flex flex-col items-center justify-center -mt-4">
                    <button type="button"
                            onclick="window.openRfqModal()"
                            class="w-12 h-12 rounded-2xl bg-gradient-to-tr from-amber-500 to-orange-500 text-white shadow-lg shadow-amber-500/35 border-2 border-white flex items-center justify-center active:scale-90 transition cursor-pointer"
                            aria-label="Post Requirement">
                        <i class="fa-solid fa-plus text-lg"></i>
                    </button>
                    <span class="text-[10px] font-extrabold text-amber-700 mt-0.5 tracking-tight">Requirement</span>
                </div>

                <!-- 4. Products / Explore -->
                <a href="{{ route('products.index') }}"
                   class="flex flex-col items-center justify-center space-y-0.5 py-1 active:scale-95 transition {{ request()->routeIs('products.*') ? 'text-brand-700' : 'text-slate-500 hover:text-slate-800' }}">
                    <i class="fa-solid fa-boxes-stacked text-base"></i>
                    <span class="text-[10px] font-bold tracking-tight">Products</span>
                    @if(request()->routeIs('products.*'))
                        <span class="w-4 h-0.5 rounded-full bg-brand-700"></span>
                    @endif
                </a>

                <!-- 5. Account / Dashboard -->
                <a href="{{ $dashboardUrl }}"
                   class="flex flex-col items-center justify-center space-y-0.5 py-1 active:scale-95 transition {{ request()->routeIs('login', 'register', 'buyer.*', 'supplier.*', 'admin.*') ? 'text-brand-700' : 'text-slate-500 hover:text-slate-800' }}">
                    <i class="fa-solid {{ Auth::check() ? 'fa-user-check' : 'fa-circle-user' }} text-base"></i>
                    <span class="text-[10px] font-bold tracking-tight">{{ Auth::check() ? 'Account' : 'Sign In' }}</span>
                </a>
            </div>
        </nav>
    @endif

    <!-- Global RFQ (Post Requirement) Modal Component -->
    <x-rfq-modal />

    <script>
        window.toggleWishlist = async function (productId, btn) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            try {
                const res = await fetch("{{ route('wishlist.toggle') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({ product_id: productId })
                });

                if (res.status === 401) {
                    window.location.href = "{{ route('login') }}";
                    return;
                }

                const data = await res.json();
                if (!res.ok || !data.success) {
                    throw new Error(data.message || 'Unable to update wishlist.');
                }

                // Update clicked button icon state
                if (btn) {
                    btn.dataset.wishlisted = data.added ? '1' : '0';
                    const icon = btn.querySelector('i');
                    if (icon) {
                        icon.classList.toggle('fa-solid', data.added);
                        icon.classList.toggle('fa-regular', !data.added);
                        icon.classList.toggle('text-rose-500', data.added);
                        icon.classList.toggle('text-slate-500', !data.added);
                    }
                }

                // Update all wishlist count badges across header & drawer
                document.querySelectorAll('.js-wishlist-badge').forEach(el => {
                    el.textContent = data.count;
                    el.classList.toggle('hidden', data.count <= 0);
                });

                window.dispatchEvent(new CustomEvent('notify', {
                    detail: {
                        message: data.message,
                        type: data.added ? 'success' : 'info',
                        title: data.added ? 'Saved to Wishlist' : 'Removed'
                    }
                }));
            } catch (err) {
                window.dispatchEvent(new CustomEvent('notify', {
                    detail: { message: err.message || 'Wishlist error.', type: 'error', title: 'Error' }
                }));
            }
        };
    </script>

    @stack('scripts')
</body>
</html>
