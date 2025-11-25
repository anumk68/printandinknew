<h5 class="fw-bold mb-4">Order Summary</h5>

@foreach ($carts as $cart)
    @php
        $lineTotal = $cart->product->price * $cart->qty;
    @endphp
    <div class="row">
        <div class="col-9">
            {{ $cart->product->title }} <br>
            Qty: ({{ $cart->qty }})

        </div>
        <div class="col-3"> <strong class="float-end">${{ number_format($lineTotal, 2) }}</strong></div>
    </div>
@endforeach
<hr>
{{-- <div class="d-flex justify-content-between mb-2">
    <span>Subtotal</span>
    <span class="fw-bold order-summary-subtotal">${{ number_format($subtotal, 2) }}</span>
</div> --}}

@if (session('applied_coupon'))
    <div class="d-flex justify-content-between mb-2 text-success">
        <span>Coupon ({{ session('applied_coupon') }})</span>
        <span class="order-summary-discount">- ${{ number_format(session('discount'), 2) }}</span>
    </div>
@endif

{{-- <div class="d-flex justify-content-between fs-5 fw-bold mb-4">
    <span>Total</span>
    <span class="order-summary-total">
        ${{ number_format(session('discounted_total') ?? $subtotal, 2) }}
    </span>
</div> --}}

{{-- <form action="{{ route('checkout.store') }}" method="POST">
                        @csrf
                        <input type="hidden" name="subtotal" value="{{ $subtotal }}">
                        <input type="hidden" name="total" value="{{ session('discounted_total') ?? $subtotal }}">
                        <button type="submit" class=" btn-custom theme-bc-blue w-100 py-2 fw-semibold">Proceed to
                            Payment</button>
                    </form> --}}

{{-- 
                    <form id="stripe-form" class="p-4  rounded-3 bg-white" style="max-width: 500px; margin:auto;">
                        @csrf
                        <!-- First Name -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">First Name</label>
                            <input type="text" class="form-control" name="first_name" required>
                        </div>

                        <!-- Amount Input -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Amount</label>
                            <div class="input-group">
                                <span class="input-group-text bg-light fw-bold">$</span>
                                <input type="number" class="form-control order-summary-total" name="amount" min="1"
                                    value="{{ number_format(session('discounted_total') ?? $subtotal, 2) }}" required>
                            </div>
                        </div>

                        <!-- Hidden Currency (Default USD) -->
                        <input type="hidden" name="currency" value="usd">

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Email</label>
                            <input type="email" class="form-control" name="email" required>
                        </div>

                        <!-- Phone -->
                        <div class="mb-3">
                            <label class="form-label fw-semibold">Phone Number</label>
                            <input type="text" class="form-control" name="phone_number" required>
                        </div>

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
                            <span id="button-text">Proceed to Payment</span>
                            <span id="loading-spinner" class="spinner-border spinner-border-sm ms-2 d-none"></span>
                        </button>

                    </form> --}}
