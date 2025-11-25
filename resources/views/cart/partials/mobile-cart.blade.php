<div class="position-relative">
    <span class="cart-icon-bg">
        <i class="fa-solid fa-cart-shopping"></i>
    </span>
    @if ($cartCount > 0)
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-theme-red text-light">
            {{ $cartCount }}
        </span>
    @endif
</div>
