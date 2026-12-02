@extends(auth()->check() ? auth()->user()->getDashboardLayout() : 'layouts.app')

@section('title', 'My Wishlist — Mart')
@section('header_title', 'My Wishlist')
@section('header_subtitle', 'Saved products ready for B2C retail or B2B bulk procurement')

@section('content')
@if(!auth()->check())
<div class="bg-white border-b border-slate-100 py-4 lg:py-8 mb-3 lg:mb-6">
    <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8">
        <div class="flex items-center space-x-2 text-xs text-slate-500 mb-1.5 lg:mb-2">
            <a href="{{ route('home') }}" class="hover:text-brand-700">Home</a>
            <span>/</span>
            <span class="text-slate-900 font-semibold">Wishlist</span>
        </div>
        <h1 class="text-lg lg:text-3xl font-black text-slate-900 tracking-tight flex items-center space-x-2">
            <i class="fa-solid fa-heart text-rose-500"></i>
            <span>My Saved Wishlist ({{ $products->count() }})</span>
        </h1>
        <p class="text-slate-600 text-xs sm:text-sm mt-0.5 lg:mt-1">Compare B2B bulk (100+ qty) and B2C (&lt;100 qty) prices or move items straight to your cart.</p>
    </div>
</div>
@endif

<div class="{{ auth()->check() ? 'space-y-6' : 'max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-4 lg:py-8' }}">
    @if($products->isEmpty())
        <div class="bg-white rounded-2xl lg:rounded-3xl border border-slate-200 p-8 sm:p-12 text-center max-w-lg mx-auto shadow-sm">
            <div class="w-16 h-16 bg-rose-50 text-rose-500 rounded-2xl flex items-center justify-center text-2xl mx-auto mb-4">
                <i class="fa-regular fa-heart"></i>
            </div>
            <h2 class="text-lg font-bold text-slate-900 mb-2">Your wishlist is empty</h2>
            <p class="text-xs text-slate-500 mb-6">Tap the heart icon on any product to save it here. Your wishlist stays saved even after logout and login!</p>
            <a href="{{ route('products.index') }}" class="inline-block px-6 py-3 bg-brand-700 hover:bg-brand-800 text-white font-bold rounded-xl text-xs transition shadow-md shadow-brand-700/20">
                Browse Products
            </a>
        </div>
    @else
        <div class="grid grid-cols-2 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-2.5 sm:gap-5">
            @foreach($products as $product)
                @php $threshold = $product->getB2bThreshold(); @endphp
                <div class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-lg transition flex flex-col justify-between group">
                    <div>
                        <div class="relative aspect-[4/3] bg-slate-100 overflow-hidden">
                            <a href="{{ route('products.show', $product->slug) }}" class="block w-full h-full">
                                <img src="{{ $product->main_image }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300" loading="lazy">
                            </a>

                            <div class="absolute top-2 left-2 bg-white/95 px-2 py-0.5 rounded-full text-[10px] font-bold text-slate-800 shadow-xs">
                                {{ $product->country_flag }} <span class="hidden sm:inline">{{ $product->origin_country }}</span>
                            </div>

                            <form action="{{ route('wishlist.remove', $product->id) }}" method="POST" class="absolute top-2 right-2">
                                @csrf
                                @method('DELETE')
                                <button type="submit" title="Remove from Wishlist" class="w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/95 text-rose-500 hover:bg-rose-500 hover:text-white flex items-center justify-center shadow-sm transition cursor-pointer">
                                    <i class="fa-solid fa-trash-can text-xs"></i>
                                </button>
                            </form>
                        </div>

                        <div class="p-2.5 sm:p-4">
                            <h3 class="font-bold text-slate-900 text-xs sm:text-sm leading-snug hover:text-brand-700 transition line-clamp-2 mb-1 min-h-[32px] sm:min-h-[38px]">
                                <a href="{{ route('products.show', $product->slug) }}">{{ $product->name }}</a>
                            </h3>
                            <p class="text-[10px] sm:text-xs text-slate-500 truncate mb-2">{{ $product->company->company_name ?? 'Verified Seller' }}</p>

                            @if($product->price_on_request)
                                <div class="bg-amber-50 p-2 rounded-xl border border-amber-100 text-center">
                                    <span class="text-xs font-extrabold text-amber-700">Price on Request</span>
                                </div>
                            @else
                                <div class="grid grid-cols-2 gap-1.5 bg-slate-50 p-1.5 sm:p-2 rounded-xl border border-slate-100">
                                    <div class="bg-white rounded-lg p-1.5 border border-emerald-200/80">
                                        <span class="text-[9px] font-extrabold text-emerald-700 uppercase block leading-none">B2B ({{ $threshold }}+)</span>
                                        <span class="text-xs sm:text-sm font-black text-slate-900 block mt-0.5">£{{ number_format($product->b2b_price, 2) }}</span>
                                    </div>
                                    <div class="bg-white rounded-lg p-1.5 border border-amber-200/80">
                                        <span class="text-[9px] font-extrabold text-amber-700 uppercase block leading-none">B2C (&lt;{{ $threshold }})</span>
                                        <span class="text-xs sm:text-sm font-black text-slate-900 block mt-0.5">£{{ number_format($product->b2c_price, 2) }}</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="p-2.5 sm:p-4 pt-0 space-y-1.5">
                        @if($product->direct_purchase_enabled && !$product->price_on_request)
                            <div class="grid grid-cols-2 gap-1.5">
                                <form action="{{ route('wishlist.move-to-cart', $product->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="1">
                                    <button type="submit" class="w-full py-2 px-1 rounded-xl text-[10px] sm:text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white transition cursor-pointer">
                                        Buy B2C (1)
                                    </button>
                                </form>
                                <form action="{{ route('wishlist.move-to-cart', $product->id) }}" method="POST">
                                    @csrf
                                    <input type="hidden" name="quantity" value="{{ $threshold }}">
                                    <button type="submit" class="w-full py-2 px-1 rounded-xl text-[10px] sm:text-xs font-bold bg-brand-700 hover:bg-brand-800 text-white transition cursor-pointer">
                                        Buy B2B ({{ $threshold }})
                                    </button>
                                </form>
                            </div>
                        @else
                            <button type="button" onclick="window.openRfqModal('{{ addslashes($product->name) }}')" class="w-full py-2 rounded-xl text-xs font-bold bg-amber-500 hover:bg-amber-600 text-white transition cursor-pointer">
                                Get Best Price
                            </button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif
</div>
@endsection
