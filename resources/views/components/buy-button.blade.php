@props([
    'product',
    'label' => 'Buy',
    'addedLabel' => 'Added',
    'classes' => 'w-full text-center py-1.5 sm:py-2 px-1 rounded-xl text-[11px] sm:text-xs font-bold flex items-center justify-center space-x-1 transition active:scale-95 cursor-pointer text-white',
    'iconClass' => 'text-[9px] sm:text-[10px]',
    'qty' => null,
])

@php
    $inCart = Auth::check() && in_array((int) $product->id, $globalCartProductIds ?? [], true);
    $defaultQty = $qty ?? ($product->moq ?? 1);
@endphp

@auth
    <button type="button"
            onclick="window.addToCart({{ (int) $product->id }}, {{ (int) $defaultQty }}, this)"
            data-cart-product-btn="{{ (int) $product->id }}"
            data-in-cart="{{ $inCart ? '1' : '0' }}"
            data-added-label="{{ $addedLabel }}"
            data-icon-class="{{ $iconClass }}"
            class="{{ $classes }} {{ $inCart ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-brand-700 hover:bg-brand-800' }}">
        <i class="fa-solid {{ $inCart ? 'fa-check' : 'fa-cart-plus' }} {{ $iconClass }}"></i>
        <span>{{ $inCart ? $addedLabel : $label }}</span>
    </button>
@else
    <a href="{{ route('login') }}"
       class="{{ $classes }} bg-brand-700 hover:bg-brand-800">
        <i class="fa-solid fa-cart-plus {{ $iconClass }}"></i>
        <span>{{ $label }}</span>
    </a>
@endauth
