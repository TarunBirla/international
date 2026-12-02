@props(['productId', 'size' => 'sm'])

@auth
    @php
        $isWishlisted = in_array((int) $productId, $globalWishlistIds ?? [], true);
    @endphp

    <button type="button"
            onclick="event.preventDefault(); event.stopPropagation(); window.toggleWishlist({{ (int) $productId }}, this);"
            data-wishlisted="{{ $isWishlisted ? '1' : '0' }}"
            class="{{ $size === 'lg' ? 'w-11 h-11 rounded-xl border border-slate-200 bg-white hover:bg-rose-50' : 'w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/95 backdrop-blur-sm shadow-sm hover:bg-rose-50' }} flex items-center justify-center transition active:scale-90 cursor-pointer"
            title="{{ $isWishlisted ? 'Remove from Wishlist' : 'Add to Wishlist' }}"
            aria-label="Toggle Wishlist">
        <i class="{{ $isWishlisted ? 'fa-solid fa-heart text-rose-500' : 'fa-regular fa-heart text-slate-500 hover:text-rose-500' }} {{ $size === 'lg' ? 'text-base' : 'text-xs sm:text-sm' }}"></i>
    </button>
@else
    <a href="{{ route('login') }}"
       onclick="event.stopPropagation();"
       class="{{ $size === 'lg' ? 'w-11 h-11 rounded-xl border border-slate-200 bg-white hover:bg-rose-50' : 'w-7 h-7 sm:w-8 sm:h-8 rounded-full bg-white/95 backdrop-blur-sm shadow-sm hover:bg-rose-50' }} flex items-center justify-center transition active:scale-90"
       title="Sign in to add to Wishlist"
       aria-label="Sign in to add to Wishlist">
        <i class="fa-regular fa-heart text-slate-500 hover:text-rose-500 {{ $size === 'lg' ? 'text-base' : 'text-xs sm:text-sm' }}"></i>
    </a>
@endauth
