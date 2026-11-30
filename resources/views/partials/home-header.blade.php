<!-- IndiaMART Style Header for Home Page -->
<header class="bg-white border-b border-slate-200 sticky top-0 z-40 shadow-xs" x-data="{ mobileMenuOpen: false }">
    <!-- Top Utility / Brand Navigation -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between h-16 sm:h-20 gap-2 sm:gap-4">
            
            <!-- Logo & Brand Identity (Left) -->
            <div class="flex items-center space-x-2 sm:space-x-3 flex-shrink-0">
                <a href="{{ route('home') }}" class="flex items-center space-x-2 sm:space-x-3 group">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-gradient-to-tr from-blue-700 via-brand-700 to-indigo-700 flex items-center justify-center text-white text-xl font-black shadow-md shadow-blue-700/20 group-hover:scale-105 transition transform">
                        <i class="fa-solid fa-industry"></i>
                    </div>
                    <div>
                        <span class="text-xl sm:text-2xl font-black tracking-tight text-slate-900 flex items-center leading-none">
                            Mart
                        </span>
                        <span class="text-[10px] font-bold text-amber-600 uppercase tracking-widest block mt-0.5">
                            B2B Sourcing Portal
                        </span>
                    </div>
                </a>
            </div>

            <!-- Large Search Bar with Category Dropdown (Center - IndiaMART Style) -->
            <div class="hidden md:flex flex-1 max-w-2xl mx-2 lg:mx-6">
                <form action="{{ route('products.index') }}" method="GET" class="w-full flex rounded-xl border-2 border-slate-200 hover:border-blue-600 focus-within:border-blue-600 focus-within:ring-2 focus-within:ring-blue-100 transition bg-white overflow-hidden shadow-xs">
                    <!-- Category Dropdown -->
                    <select name="category" class="bg-slate-50 text-slate-700 text-xs font-bold px-3 py-2.5 border-r border-slate-200 focus:outline-none cursor-pointer max-w-[160px]">
                        <option value="">All Categories</option>
                        @if(isset($allParentCategories))
                            @foreach($allParentCategories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        @elseif(isset($coreCategories))
                            @foreach($coreCategories as $cat)
                                <option value="{{ $cat->slug }}" {{ request('category') === $cat->slug ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        @endif
                    </select>
                    
                    <!-- Search Input -->
                    <input type="text" 
                           name="q" 
                           value="{{ request('q') }}" 
                           placeholder="Enter product, service, machinery, or supplier name..." 
                           class="flex-1 px-4 py-2.5 text-xs sm:text-sm text-slate-800 placeholder-slate-400 focus:outline-none font-medium">
                    
                    <!-- Search Button -->
                    <button type="submit" class="bg-blue-700 hover:bg-blue-800 text-white px-5 sm:px-6 font-bold text-xs sm:text-sm flex items-center justify-center transition space-x-1.5 flex-shrink-0">
                        <i class="fa-solid fa-magnifying-glass text-xs"></i>
                        <span>Search</span>
                    </button>
                </form>
            </div>

            <!-- Action Buttons: Login / Sign Up + Post Requirement Button (Right) -->
            <div class="flex items-center space-x-2 sm:space-x-3">
                
                <!-- Post Requirement Button (Highlighted CTA) -->
                <button type="button" 
                        onclick="openRequirementModal()" 
                        class="hidden sm:inline-flex items-center px-4 py-2 sm:py-2.5 rounded-xl bg-gradient-to-r from-amber-500 via-amber-600 to-orange-600 hover:from-amber-600 hover:to-orange-700 text-white text-xs sm:text-sm font-black shadow-md shadow-amber-500/25 transition transform hover:scale-[1.02] active:scale-[0.98] cursor-pointer">
                    <i class="fa-solid fa-bolt mr-1.5 text-xs"></i>
                    <span>Post Requirement</span>
                </button>

                <!-- Cart Link -->
                @php
                    $cartCount = Auth::check() ? Auth::user()->cartItems()->count() : count(session('cart', []));
                @endphp
                <a href="{{ route('cart.index') }}" class="relative p-2 text-slate-600 hover:text-blue-700 rounded-xl hover:bg-slate-50 transition" title="Procurement Cart">
                    <i class="fa-solid fa-cart-shopping text-base sm:text-lg"></i>
                    @if($cartCount > 0)
                        <span class="absolute top-0.5 right-0.5 w-4 h-4 sm:w-5 sm:h-5 bg-rose-600 text-white font-bold text-[9px] sm:text-[10px] rounded-full flex items-center justify-center shadow">
                            {{ $cartCount }}
                        </span>
                    @endif
                </a>

                <!-- User Auth: Sign In / Profile -->
                @auth
                    <div class="relative" x-data="{ open: false }">
                        <button @click="open = !open" class="flex items-center space-x-1.5 text-xs sm:text-sm font-bold text-slate-700 p-1.5 rounded-xl hover:bg-slate-100 transition focus:outline-none">
                            <div class="w-8 h-8 rounded-full bg-blue-700 text-white font-bold flex items-center justify-center text-xs">
                                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                            </div>
                            <span class="hidden lg:inline text-xs font-bold text-slate-900 max-w-[100px] truncate">{{ Auth::user()->name }}</span>
                            <i class="fa-solid fa-chevron-down text-[10px] text-slate-400"></i>
                        </button>

                        <!-- Dropdown Menu -->
                        <div x-show="open" @click.away="open = false" x-cloak class="absolute right-0 mt-2 w-60 bg-white rounded-2xl shadow-xl border border-slate-200 py-2 z-50">
                            <div class="px-4 py-2.5 border-b border-slate-100">
                                <p class="text-[11px] text-slate-400 font-medium">Signed in as</p>
                                <p class="text-xs font-bold text-slate-900 truncate">{{ Auth::user()->email }}</p>
                            </div>
                            <a href="
                                @if(Auth::user()->isSuperAdmin() || Auth::user()->isAdmin()) {{ route('admin.dashboard') }}
                                @elseif(Auth::user()->isSupplier()) {{ route('supplier.dashboard') }}
                                @elseif(Auth::user()->isLogistics()) {{ route('logistics.dashboard') }}
                                @elseif(Auth::user()->isCustoms()) {{ route('customs.dashboard') }}
                                @else {{ route('buyer.dashboard') }}
                                @endif
                            " class="flex items-center px-4 py-2 text-xs font-bold text-blue-700 hover:bg-blue-50 transition">
                                <i class="fa-solid fa-gauge-high mr-2 text-blue-600"></i> My Dashboard
                            </a>
                            <a href="{{ route('messages.index') }}" class="flex items-center px-4 py-2 text-xs text-slate-700 hover:bg-slate-50 transition">
                                <i class="fa-solid fa-comments mr-2 text-slate-400"></i> Messages & Enquiries
                            </a>
                            <div class="border-t border-slate-100 my-1"></div>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left px-4 py-2 text-xs text-rose-600 hover:bg-rose-50 transition font-bold flex items-center">
                                    <i class="fa-solid fa-right-from-bracket mr-2"></i> Sign Out
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="flex items-center space-x-1 sm:space-x-2">
                        <a href="{{ route('login') }}" class="text-xs sm:text-sm font-bold text-slate-700 hover:text-blue-700 px-2 sm:px-3 py-1.5 rounded-xl transition">
                            Sign In
                        </a>
                        <a href="{{ route('register') }}" class="text-xs sm:text-sm font-bold bg-blue-700 hover:bg-blue-800 text-white px-2.5 sm:px-3.5 py-1.5 sm:py-2 rounded-xl shadow-xs transition">
                            Join Free
                        </a>
                    </div>
                @endauth

                <!-- Mobile Menu Button -->
                <button @click="mobileMenuOpen = !mobileMenuOpen" class="md:hidden p-2 text-slate-600 hover:text-slate-900 rounded-xl hover:bg-slate-100 transition" aria-label="Toggle Navigation">
                    <i class="fa-solid" :class="mobileMenuOpen ? 'fa-xmark text-xl' : 'fa-bars text-lg'"></i>
                </button>
            </div>
        </div>

        <!-- Horizontal Category Menu Bar (IndiaMART Style) -->
        <nav class="hidden md:flex items-center justify-between py-2 border-t border-slate-100 text-xs font-semibold text-slate-700">
            <div class="flex items-center space-x-6 overflow-x-auto no-scrollbar py-0.5">
                <a href="{{ route('categories.index') }}" class="flex items-center space-x-1.5 font-bold text-blue-700 hover:text-blue-900 transition flex-shrink-0">
                    <i class="fa-solid fa-bars text-xs"></i>
                    <span>All Categories</span>
                </a>

                @if(isset($allParentCategories) && $allParentCategories->count() > 0)
                    @foreach($allParentCategories->take(7) as $cat)
                        <a href="{{ route('categories.show', $cat->slug) }}" class="hover:text-blue-700 transition flex-shrink-0 whitespace-nowrap">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                @elseif(isset($coreCategories))
                    @foreach($coreCategories->take(7) as $cat)
                        <a href="{{ route('categories.show', $cat->slug) }}" class="hover:text-blue-700 transition flex-shrink-0 whitespace-nowrap">
                            {{ $cat->name }}
                        </a>
                    @endforeach
                @endif
            </div>

            <div class="hidden xl:flex items-center space-x-4 text-xs font-bold text-slate-500 pl-4 border-l border-slate-200 flex-shrink-0">
                <a href="{{ route('suppliers.index') }}" class="hover:text-blue-700 transition flex items-center space-x-1">
                    <i class="fa-solid fa-shield-halved text-emerald-600"></i>
                    <span>Verified Suppliers</span>
                </a>
                <a href="{{ route('rfqs.index') }}" class="hover:text-blue-700 transition">
                    Lead Directory
                </a>
            </div>
        </nav>
    </div>

    <!-- Mobile Menu Drawer (Touch-Friendly) -->
    <div x-show="mobileMenuOpen" 
         x-transition:enter="transition ease-out duration-200"
         x-transition:enter-start="opacity-0 -translate-y-2"
         x-transition:enter-end="opacity-100 translate-y-0"
         x-transition:leave="transition ease-in duration-150"
         x-transition:leave-start="opacity-100 translate-y-0"
         x-transition:leave-end="opacity-0 -translate-y-2"
         x-cloak 
         class="md:hidden border-t border-slate-200 bg-white px-4 py-4 space-y-4 max-h-[85vh] overflow-y-auto shadow-xl">
        
        <!-- Mobile Search Bar -->
        <form action="{{ route('products.index') }}" method="GET" class="flex rounded-xl border border-slate-200 overflow-hidden shadow-xs">
            <input type="text" name="q" placeholder="Search products, suppliers, HS code..." class="flex-1 px-3.5 py-2.5 text-xs text-slate-800 placeholder-slate-400 focus:outline-none">
            <button type="submit" class="bg-blue-700 text-white px-4 text-xs font-bold flex items-center justify-center">
                <i class="fa-solid fa-magnifying-glass"></i>
            </button>
        </form>

        <!-- Mobile Post Requirement Button -->
        <button type="button" 
                onclick="mobileMenuOpen = false; openRequirementModal()" 
                class="w-full text-center py-2.5 px-4 bg-gradient-to-r from-amber-500 to-orange-600 text-white font-extrabold rounded-xl text-xs shadow-md transition flex items-center justify-center space-x-2">
            <i class="fa-solid fa-bolt text-xs"></i>
            <span>Post Requirement & Get Free Quotes</span>
        </button>

        <!-- Category Links -->
        <div>
            <h4 class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Browse Categories</h4>
            <div class="grid grid-cols-2 gap-2 text-xs font-semibold text-slate-700">
                <a href="{{ route('categories.index') }}" class="p-2 bg-slate-50 hover:bg-blue-50 hover:text-blue-700 rounded-xl flex items-center space-x-2 transition border border-slate-100">
                    <i class="fa-solid fa-folder-tree text-blue-600 text-xs"></i>
                    <span>All Categories</span>
                </a>
                <a href="{{ route('products.index') }}" class="p-2 bg-slate-50 hover:bg-blue-50 hover:text-blue-700 rounded-xl flex items-center space-x-2 transition border border-slate-100">
                    <i class="fa-solid fa-boxes-stacked text-blue-600 text-xs"></i>
                    <span>Products</span>
                </a>
                <a href="{{ route('suppliers.index') }}" class="p-2 bg-slate-50 hover:bg-blue-50 hover:text-blue-700 rounded-xl flex items-center space-x-2 transition border border-slate-100">
                    <i class="fa-solid fa-industry text-blue-600 text-xs"></i>
                    <span>Suppliers</span>
                </a>
                <a href="{{ route('rfqs.index') }}" class="p-2 bg-slate-50 hover:bg-blue-50 hover:text-blue-700 rounded-xl flex items-center space-x-2 transition border border-slate-100">
                    <i class="fa-solid fa-file-invoice text-blue-600 text-xs"></i>
                    <span>Public RFQs</span>
                </a>
            </div>
        </div>
    </div>
</header>
