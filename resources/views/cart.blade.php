@extends('layout.app')

@section('section')

    @if (count($carts) == 0)
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-6 text-center">
                    <!-- Empty Cart Icon -->
                    <i class="fa-solid fa-cart-shopping fa-5x text-muted mb-3"></i>

                    <!-- Message -->
                    <h3 class="mb-3">No items in your cart</h3>
                    <p class="text-muted">Looks like you haven’t added anything yet.</p>

                    <!-- Return to Shop Button -->
                    <a href="{{ url('/shop') }}" class="btn text-light btn-style mt-3">
                        <i class="fa-solid fa-arrow-left me-2"></i> Return to Shop
                    </a>
                </div>
            </div>
        </div>
    @else
        <div class="container-fluid top-banner-bg-style">
            <div class="container">
                <div class="row reverseMobile">
                    <div class="col-md-6 col-12">
                        <h4 class="h1">Cart</h4>
                    </div>
                    <div class="col-md-6 col-12 align-content-center pb-2">
                        <i class="fa-regular fa-house"></i> Home <i class="fa-solid fa-angle-right"></i> Cart
                    </div>
                </div>
            </div>
        </div>
        <div class="container my-5">
            <div class="row g-4">
                <!-- Left: Cart Items -->
                <div class="col-lg-7">
                    <div class="bg-white rounded-3 shadow-sm p-3 mb-4">
                        <h5 class="fw-bold mb-3">
                            Cart Items (<span id="cart-count">{{ count($carts) }}</span>)
                        </h5>


                        @php
                            $subtotal = 0;
                        @endphp

                        @foreach ($carts as $cart)
                            @php
                                $lineTotal = $cart->product->price * $cart->qty;
                                $subtotal += $lineTotal;
                            @endphp
                            <div class="row mb-4 cart-row-{{ $cart->id }}">
                                <div class="col-2">
                                    <img src="{{ $cart->product_image && $cart->product_image->file_path
                                        ? asset('public/' . $cart->product_image->file_path)
                                        : asset('public/images/no-image.png') }}"
                                        alt="Product" class="img-fluid rounded">

                                </div>
                                <div class="col-8">
                                    <h6 class="fw-semibold mb-1">
                                        {{ \Illuminate\Support\Str::limit($cart->product->title, 50) }}
                                    </h6>
                                    <p class="text-muted small mb-2">
                                        {{ \Illuminate\Support\Str::limit($cart->product->desc, 200) }}
                                    </p>
                                    <div class="row cart-item-{{ $cart->id }}">
                                        <div class="col-4">
                                            <input type="number" class="form-control qty-input"
                                                data-id="{{ $cart->id }}" min="1" value="{{ $cart->qty }}">
                                        </div>
                                        <div class="col-4">
                                            <span class="text-danger fw-bold fs-6 item-total-{{ $cart->id }}">
                                                ${{ number_format($lineTotal, 2) }}
                                            </span>
                                        </div>
                                        <div class="col-4">
                                            <form class="remove-cart-form" data-id="{{ $cart->id }}"
                                                action="{{ route('cart.remove', $cart->id) }}" method="get">
                                                @csrf
                                                <input type="hidden" name="count" id="countCart" value="{{ count($carts) }}">
                                                <button type="submit" class="btn btn-danger btn-sm">Remove</button>
                                            </form>
                                        </div>
                                    </div>

                                </div>
                            </div>
                        @endforeach

                    </div>
                    <!-- Coupon -->
                    {{-- <div class="bg-white shadow-sm rounded-3 p-3">
                        <h6 class="fw-bold mb-2">Have a Coupon?</h6>
                        <form action="{{ route('cart.apply.coupon') }}" method="POST" class="d-flex flex-wrap gap-2">
                            @csrf
                            <input type="text" name="coupon_code" class="form-control w-auto flex-grow-1"
                                placeholder="Enter coupon code">
                            <button class="btn btn-outline-dark" type="submit">Apply</button>
                        </form>

                        @if (session('coupon_error'))
                            <p class="text-danger mt-2">{{ session('coupon_error') }}</p>
                        @endif

                        @if (session('coupon_success'))
                            <p class="text-success mt-2">{{ session('coupon_success') }}</p>
                        @endif
                    </div> --}}
                </div>

                <!-- Right: Checkout Summary & Form -->
                <div class="col-lg-5">
                    <div class="bg-white rounded-3 shadow-sm p-4">
                        <div class="order-summary-wrapper">
                            @include('cart.partials.order-summary')
                        </div>


                        <form id="stripe-form" class="p-4  rounded-3 bg-white" style="max-width: 500px; margin:auto;">
                            @csrf
                            @guest
                                <!-- First Name -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">First Name</label>
                                    <input type="text" class="form-control" name="first_name">
                                </div>
                            @endguest

                            <!-- Amount Input -->
                            {{-- <div class="mb-3"> --}}
                            {{-- <label class="form-label fw-semibold">Amount</label> --}}
                            {{-- <div class="input-group"> --}}
                            {{-- <span class="input-group-text bg-light fw-bold">$</span> --}}
                            {{-- <input type="hidden" class="form-control order-summary-total" name="amount" min="1"
                                value="{{ number_format(session('discounted_total') ?? $subtotal, 2) }}"> --}}
                            {{-- </div> --}}
                            {{-- </div> --}}
                            @guest
                                <!-- Hidden Currency (Default USD) -->
                                <input type="hidden" name="currency" value="usd">
                                <!-- Email -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control" name="email">

                                </div>
                                <!-- Phone -->
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Phone Number</label>
                                    <input type="text" class="form-control" name="phone_number">

                                </div>
                            @endguest

                            <!-- Stripe Card Element -->
                            <div class="mb-3">
                                <label class="form-label fw-semibold">Card Details</label>
                                <div id="card-element" class="stripe-card-element"></div>
                                <div id="card-errors" role="alert" class="text-danger mt-2"></div>
                            </div>

                            <!-- Success Message -->
                            <div id="payment-success" class="alert alert-success d-none"></div>

                            <!-- Submit Button with Spinner -->
                            <button type="submit" id="submit" class="btn-custom theme-bc-blue w-100 py-2 fw-semibold">
                                <span id="button-text">Pay Now</span>
                                <span id="loading-spinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
                            </button>

                        </form>


                    </div>

                </div>


            </div>
        </div>
        <script src="https://js.stripe.com/v3/"></script>

        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

        <script>
            $(document).ready(function() {
                var stripe = Stripe("{{ config('services.stripe.key') }}");
                var elements = stripe.elements();
                var card = elements.create("card", {
                    style: {
                        base: {
                            fontSize: "16px",
                            color: "#32325d"
                        }
                    }
                });
                card.mount("#card-element");

                // Handle Card Errors
                card.on("change", function(event) {
                    $("#card-errors").text(event.error ? event.error.message : "");
                });

                // Handle form submission
                $("#stripe-form").on("submit", function(e) {
                    e.preventDefault();

                    // Button Loading State
                    toggleButton(true);

                    let formData = $(this).serialize();

                    $.ajax({
                        url: "{{ route('stripe.paymentIntent') }}",
                        method: "POST",
                        data: formData,
                        headers: {
                            "X-CSRF-TOKEN": "{{ csrf_token() }}"
                        },
                        success: function(response) {
                            if (response.success) {
                                stripe.confirmCardPayment(response.clientSecret, {
                                    payment_method: {
                                        card: card,
                                        billing_details: {
                                            name: $("input[name=first_name]").val(),
                                            email: $("input[name=email]").val(),
                                            phone: $("input[name=phone_number]").val(),
                                        }
                                    }
                                }).then(function(result) {
                                    if (result.error) {
                                        $("#card-errors").text(result.error.message);
                                        toggleButton(false);
                                    } else if (result.paymentIntent.status ===
                                        "succeeded") {
                                        $.ajax({
                                            url: "{{ route('checkout.store') }}",
                                            method: "POST",
                                            data: {
                                                _token: "{{ csrf_token() }}",
                                                payment_intent_id: result
                                                    .paymentIntent.id
                                            },
                                            dataType: "json",
                                            success: function(res) {
                                                if (res.success) {
                                                    $("#payment-success")
                                                        .removeClass("d-none")
                                                        .text(res.message);

                                                    card.clear();
                                                    toggleButton(false);

                                                    setTimeout(() => {
                                                        window.location
                                                            .href =
                                                            "{{ route('index') }}";
                                                    }, 3000);
                                                } else {
                                                    alert(res.message);
                                                }
                                            }
                                        });
                                    }
                                });

                            } else {
                                alert("⚠️ Backend error: " + response.message);
                                toggleButton(false);
                            }
                        },
                        error: function(xhr) {
                            toggleButton(false);

                            if (xhr.status === 422) {
                                // Laravel validation error
                                let errors = xhr.responseJSON.errors;

                                // sabhi purane error hata do
                                $(".text-danger.validation-error").remove();

                                // har field ke niche error dikhado
                                $.each(errors, function(key, value) {
                                    let input = $("[name=" + key + "]");
                                    if (input.length) {
                                        input.after(
                                            '<div class="text-danger validation-error small mt-1">' +
                                            value[0] + "</div>"
                                        );
                                    }
                                });
                            } else {
                                alert("❌ Something went wrong!");
                            }
                        }
                    });
                });

                function toggleButton(isLoading) {
                    if (isLoading) {
                        $("#submit").attr("disabled", true);
                        $("#button-text").text("Processing...");
                        $("#loading-spinner").removeClass("d-none");
                    } else {
                        $("#submit").attr("disabled", false);
                        $("#button-text").text("Pay Now");
                        $("#loading-spinner").addClass("d-none");
                    }
                }
            });
        </script>
        <script>
            $(document).on("change", ".qty-input", function() {
                let cartId = $(this).data("id");
                let qty = $(this).val();

                $.ajax({
                    url: "{{ route('cart.updateQty') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        cart_id: cartId,
                        qty: qty
                    },
                    success: function(response) {
                        if (response.success) {
                            // Update line total
                            $(".item-total-" + cartId).text("$" + response.lineTotal);

                            // Update subtotal in order summary
                            $(".order-summary-wrapper").load(location.href + " .order-summary-wrapper > *");

                            // Update cart count
                            $("#cart-count").text($(".qty-input").length);
                        }
                    },
                    error: function() {
                        alert("❌ Failed to update quantity");
                    }
                });
            });
        </script>
    @endif


@endsection
