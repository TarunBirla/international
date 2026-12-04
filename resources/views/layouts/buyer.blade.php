<!DOCTYPE html>
<html lang="en" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="theme-color" content="#0369a1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="manifest" href="/manifest.json">
    <title>@yield('title', 'Buyer Portal — Mart')</title>

    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                            950: '#172554',
                        }
                    }
                }
            }
        }
    </script>

    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.5/dist/cdn.min.js"></script>

    <style>
        [x-cloak] { display: none !important; }
        ::-webkit-scrollbar { width: 6px; height: 6px; }
        ::-webkit-scrollbar-track { background: #f1f5f9; }
        ::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: #94a3b8; }
    </style>
</head>
<body class="h-full bg-slate-50 text-slate-800 antialiased font-sans flex overflow-hidden" x-data="{ sidebarOpen: false }">

    <!-- Mobile Sidebar Backdrop -->
    <div x-show="sidebarOpen" 
         x-transition:enter="transition-opacity ease-linear duration-200"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition-opacity ease-linear duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         @click="sidebarOpen = false" 
         class="fixed inset-0 bg-slate-900/50 backdrop-blur-sm z-40 lg:hidden" 
         x-cloak></div>

    <!-- BUYER SIDEBAR -->
    <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
           class="fixed inset-y-0 left-0 z-50 w-72 bg-white border-r border-slate-200 flex flex-col transition-transform duration-300 ease-in-out lg:static lg:flex-shrink-0 shadow-lg lg:shadow-none">
        
        <!-- Sidebar Header / Logo -->
        <div class="h-16 flex items-center justify-between px-6 border-b border-slate-200 bg-white">
            <a href="{{ route('buyer.dashboard') }}" class="flex items-center space-x-3">
                <div class="w-10 h-10 rounded-xl bg-gradient-to-tr from-sky-800 to-sky-600 flex items-center justify-center text-white shadow-md shadow-sky-500/20 font-black text-xl tracking-tight">
                    M
                </div>
                <div>
                    <span class="text-base font-black text-slate-900 tracking-tight leading-none block">Mart</span>
                    <span class="text-[10px] font-bold text-sky-700 uppercase tracking-widest block mt-0.5">Buyer Portal</span>
                </div>
            </a>
            <button @click="sidebarOpen = false" class="lg:hidden text-slate-400 hover:text-slate-600 p-1">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <!-- Sidebar Navigation Links -->
        <nav class="flex-1 overflow-y-auto px-4 py-5 space-y-6">
            
            <!-- Core -->
            <div>
                <p class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">General</p>
                <div class="space-y-1">
                    <a href="{{ route('buyer.dashboard') }}" 
                       class="flex items-center space-x-3 px-3 py-2.5 rounded-xl text-xs font-bold transition {{ request()->routeIs('buyer.dashboard') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-chart-pie w-4 text-center {{ request()->routeIs('buyer.dashboard') ? 'text-sky-600' : 'text-slate-400' }}"></i>
                        <span>Dashboard</span>
                    </a>
                    <a href="{{ route('home') }}" target="_blank"
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition">
                        <span class="flex items-center space-x-3">
                            <i class="fa-solid fa-arrow-up-right-from-square w-4 text-center text-slate-400"></i>
                            <span>Live Store</span>
                        </span>
                        <span class="text-[10px] bg-slate-100 text-slate-500 px-1.5 py-0.5 rounded">View</span>
                    </a>
                </div>
            </div>

            <!-- Tenders & Quotations -->
            <div>
                <p class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Quotes</p>
                <div class="space-y-1">
                    <a href="{{ route('buyer.rfqs') }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('buyer.rfqs*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-file-invoice-dollar w-4 text-center {{ request()->routeIs('buyer.rfqs*') ? 'text-sky-600' : 'text-slate-400' }}"></i>
                        <span>Requests</span>
                    </a>
                    <a href="{{ route('rfqs.create') }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition">
                        <i class="fa-solid fa-plus-circle w-4 text-center text-slate-400"></i>
                        <span>Post Requests</span>
                    </a>
                    <a href="{{ route('buyer.quotations') }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('buyer.quotations*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-comments-dollar w-4 text-center {{ request()->routeIs('buyer.quotations*') ? 'text-sky-600' : 'text-slate-400' }}"></i>
                        <span>Quotations</span>
                    </a>
                    <a href="{{ route('buyer.enquiries') }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('buyer.enquiries*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-envelope-open-text w-4 text-center {{ request()->routeIs('buyer.enquiries*') ? 'text-sky-600' : 'text-slate-400' }}"></i>
                        <span>Inquiries</span>
                    </a>
                </div>
            </div>

            <!-- Orders & Logistics -->
            <div>
                <p class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Orders</p>
                <div class="space-y-1">
                    <a href="{{ route('buyer.orders') }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('buyer.orders*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-receipt w-4 text-center {{ request()->routeIs('buyer.orders*') ? 'text-sky-600' : 'text-slate-400' }}"></i>
                        <span>Orders</span>
                    </a>
                    <a href="{{ route('cart.index') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('cart.*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span class="flex items-center space-x-3">
                            <i class="fa-solid fa-cart-shopping w-4 text-center {{ request()->routeIs('cart.*') ? 'text-sky-600' : 'text-slate-400' }}"></i>
                            <span>Cart</span>
                        </span>
                        <span class="js-cart-badge px-1.5 py-0.5 rounded-full bg-sky-100 text-sky-700 text-[10px] font-extrabold {{ ($globalCartCount ?? 0) > 0 ? '' : 'hidden' }}">{{ $globalCartCount ?? 0 }}</span>
                    </a>
                    <a href="{{ route('wishlist.index') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('wishlist.*') ? 'bg-rose-50 text-rose-600 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span class="flex items-center space-x-3">
                            <i class="fa-solid fa-heart w-4 text-center {{ request()->routeIs('wishlist.*') ? 'text-rose-500' : 'text-slate-400' }}"></i>
                            <span>Wishlist</span>
                        </span>
                        @if(($globalWishlistCount ?? 0) > 0)
                            <span class="px-1.5 py-0.5 rounded-full bg-rose-100 text-rose-700 text-[10px] font-extrabold">{{ $globalWishlistCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('calculator.index') }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-semibold text-slate-500 hover:bg-slate-100 hover:text-slate-800 transition">
                        <i class="fa-solid fa-calculator w-4 text-center text-slate-400"></i>
                        <span>Calculator</span>
                    </a>
                </div>
            </div>

            <!-- Profile & Account -->
            <div>
                <p class="px-3 text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Account</p>
                <div class="space-y-1">
                    <a href="{{ route('buyer.profile') }}" 
                       class="flex items-center space-x-3 px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('buyer.profile*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <i class="fa-solid fa-building w-4 text-center {{ request()->routeIs('buyer.profile*') ? 'text-sky-600' : 'text-slate-400' }}"></i>
                        <span>Profile</span>
                    </a>
                    <a href="{{ route('messages.index') }}" 
                       class="flex items-center justify-between px-3 py-2 rounded-xl text-xs font-bold transition {{ request()->routeIs('messages.*') ? 'bg-sky-50 text-sky-700 shadow-sm' : 'text-slate-600 hover:bg-slate-100 hover:text-slate-900' }}">
                        <span class="flex items-center space-x-3">
                            <i class="fa-solid fa-comments w-4 text-center {{ request()->routeIs('messages.*') ? 'text-sky-600' : 'text-slate-400' }}"></i>
                            <span>Messages</span>
                        </span>
                        @if(($globalUnreadMessagesCount ?? 0) > 0)
                            <span class="px-1.5 py-0.5 rounded-full bg-rose-500 text-white text-[10px] font-extrabold">{{ $globalUnreadMessagesCount }}</span>
                        @endif
                    </a>
                </div>
            </div>

        </nav>

        <!-- Sidebar Footer -->
        <div class="p-4 border-t border-slate-200 bg-slate-50/80">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-3 min-w-0">
                    <div class="w-9 h-9 rounded-full bg-sky-700 text-white font-black flex items-center justify-center text-xs shadow-sm flex-shrink-0">
                        {{ strtoupper(substr(auth()->user()->name ?? 'B', 0, 2)) }}
                    </div>
                    <div class="min-w-0">
                        <p class="text-xs font-bold text-slate-900 truncate">{{ auth()->user()->name }}</p>
                        <span class="inline-flex items-center px-1.5 py-0.2 rounded text-[10px] font-extrabold bg-sky-100 text-sky-700 uppercase">
                            Verified Buyer
                        </span>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" title="Logout" class="text-slate-400 hover:text-rose-600 p-2 rounded-lg hover:bg-white transition">
                        <i class="fa-solid fa-power-off text-sm"></i>
                    </button>
                </form>
            </div>
        </div>

    </aside>

    <!-- MAIN CONTENT AREA -->
    <div class="flex-1 flex flex-col min-w-0 overflow-hidden bg-white">
        
        <!-- TOPBAR -->
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 sm:px-6 z-20 flex-shrink-0">
            <div class="flex items-center space-x-3 sm:space-x-4">
                <button @click="sidebarOpen = true" class="lg:hidden text-slate-500 hover:text-slate-700 p-2 rounded-lg hover:bg-slate-100">
                    <i class="fa-solid fa-bars text-lg"></i>
                </button>
                <div>
                    <h1 class="text-base sm:text-lg font-black text-slate-900 tracking-tight leading-none">
                        @yield('header_title', 'Buyer Dashboard')
                    </h1>
                    <p class="text-[11px] text-slate-500 hidden sm:block mt-0.5">
                        @yield('header_subtitle', 'Manage industrial tenders, quotations, and international purchase orders')
                    </p>
                </div>
            </div>

            <!-- Topbar Quick Actions -->
            <div class="flex items-center space-x-2 sm:space-x-3">
                <a href="{{ route('rfqs.create') }}" class="inline-flex items-center space-x-1.5 px-3.5 py-1.5 bg-sky-600 hover:bg-sky-700 text-white rounded-lg text-xs font-bold transition shadow-sm">
                    <i class="fa-solid fa-plus"></i>
                    <span>+ Post Requests</span>
                </a>
                
                <a href="{{ route('wishlist.index') }}" title="My Wishlist" class="p-2 text-slate-500 hover:text-rose-600 rounded-lg hover:bg-slate-100 transition relative">
                    <i class="fa-solid fa-heart text-base {{ ($globalWishlistCount ?? 0) > 0 ? 'text-rose-500' : '' }}"></i>
                    @if(($globalWishlistCount ?? 0) > 0)
                        <span class="absolute top-0.5 right-0.5 w-4 h-4 bg-rose-600 text-white text-[9px] font-bold rounded-full flex items-center justify-center">{{ $globalWishlistCount }}</span>
                    @endif
                </a>

                <a href="{{ route('cart.index') }}" title="Procurement Cart" class="p-2 text-slate-500 hover:text-slate-700 rounded-lg hover:bg-slate-100 transition relative">
                    <i class="fa-solid fa-cart-shopping text-base"></i>
                    <span class="js-cart-badge absolute top-0.5 right-0.5 w-4 h-4 bg-sky-600 text-white text-[9px] font-bold rounded-full flex items-center justify-center {{ ($globalCartCount ?? 0) > 0 ? '' : 'hidden' }}">{{ $globalCartCount ?? 0 }}</span>
                </a>

                <a href="{{ route('home') }}" target="_blank" title="Go to storefront" class="p-2 text-slate-400 hover:text-slate-700 rounded-lg hover:bg-slate-100 transition">
                    <i class="fa-solid fa-globe text-base"></i>
                </a>
            </div>
        </header>

        <!-- Global Floating Toaster (Top Right) -->
        @include('partials.toaster')

        <!-- MAIN SCROLLABLE CONTENT -->
        <main class="flex-1 overflow-y-auto p-3.5 sm:p-6 lg:p-8 pb-24 lg:pb-8">
            @yield('content')
        </main>

    </div>

    <!-- Mobile App Bottom Nav for Buyer Portal (< 1024px) -->
    <nav class="lg:hidden fixed bottom-0 inset-x-0 z-40 bg-white/95 backdrop-blur-md border-t border-slate-200 shadow-[0_-6px_24px_rgba(15,23,42,0.08)]" style="padding-bottom: env(safe-area-inset-bottom, 0px);">
        <div class="grid grid-cols-5 items-center h-16 px-1">
            <a href="{{ route('buyer.dashboard') }}" class="flex flex-col items-center justify-center space-y-0.5 py-1 {{ request()->routeIs('buyer.dashboard') ? 'text-sky-700' : 'text-slate-500' }}">
                <i class="fa-solid fa-chart-pie text-base"></i>
                <span class="text-[10px] font-bold">Home</span>
            </a>
            <a href="{{ route('buyer.rfqs') }}" class="flex flex-col items-center justify-center space-y-0.5 py-1 {{ request()->routeIs('buyer.rfqs*') ? 'text-sky-700' : 'text-slate-500' }}">
                <i class="fa-solid fa-file-invoice-dollar text-base"></i>
                <span class="text-[10px] font-bold">RFQs</span>
            </a>
            <div class="flex flex-col items-center justify-center -mt-4">
                <a href="{{ route('rfqs.create') }}" class="w-12 h-12 rounded-2xl bg-sky-600 text-white shadow-lg shadow-sky-600/30 border-2 border-white flex items-center justify-center active:scale-90 transition">
                    <i class="fa-solid fa-plus text-lg"></i>
                </a>
                <span class="text-[10px] font-extrabold text-sky-700 mt-0.5">Requirement</span>
            </div>
            <a href="{{ route('buyer.orders') }}" class="flex flex-col items-center justify-center space-y-0.5 py-1 {{ request()->routeIs('buyer.orders*') ? 'text-sky-700' : 'text-slate-500' }}">
                <i class="fa-solid fa-receipt text-base"></i>
                <span class="text-[10px] font-bold">Orders</span>
            </a>
            <a href="{{ route('messages.index') }}" class="flex flex-col items-center justify-center space-y-0.5 py-1 {{ request()->routeIs('messages.*') ? 'text-sky-700' : 'text-slate-500' }}">
                <i class="fa-solid fa-comments text-base"></i>
                <span class="text-[10px] font-bold">Messages</span>
            </a>
        </div>
    </nav>

    @include('partials.cart-wishlist-scripts')
    @stack('scripts')
</body>
</html>
