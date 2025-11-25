    <div class="position-relative me-2">
        <span class="cart-icon-bg">
            <i class="fa-solid fa-cart-plus"></i>
        </span>
        @if ($cartCount > 0)
            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-theme-red text-light">
                {{ $cartCount }}
            </span>
        @endif
    </div>
    <div class="small position-relative-cu0">
        </div>
        @if ($cartCount > 0)
            <div class="cart-menu-cust">
                @php $subtotal = 0; @endphp
                @foreach ($cartItems as $item)
                    @php
                        $lineTotal = $item->product->price * $item->qty;
                        $subtotal += $lineTotal;
                    @endphp
                    <div class="row mb-2">
                        <div class="col-3">
                            <img src="{{ asset('public/' . $item->product_image->file_path) }}"
                                alt="{{ $item->product->title }}" class="w-100">
                        </div>
                        <div class="col-9">
                            <p class="mb-0 small">
                                {{ \Illuminate\Support\Str::limit($item->product->title, 40) }}
                                <br>
                                ${{ number_format($item->product->price, 2) }} ×
                                {{ $item->qty }}
                            </p>
                        </div>
                    </div>
                @endforeach
                <div class="d-flex justify-space-between text-secondary bt-1 pt-3">

                    <span>Subtotal: <span class="text-primary">
                            ${{ $subtotal }}
                        </span></span>

                </div>
                <button class="btn-custom theme-bc-blue mt-3 w-100">Checkout</button>
            </div>
        @else
            <div class="cart-menu-cust text-center text-muted py-3">
                <span>
                    <i class="fa-solid fa-cart-plus"></i>
                </span>
                <small>No items in cart</small>
            </div>
        @endif
    </div>

