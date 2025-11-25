@extends('layout.app')

@section('section')
    <div class="container-fluid top-banner-bg-style">
        <div class="container">
            <div class="row reverseMobile">
                <div class="col-md-6 col-12">
                    <h3 class="h1">Orders</h3>
                </div>
                <div class="col-md-6 col-12 align-content-center pb-2"><a href="{{ url('/') }}"><i
                            class="fa-regular fa-house"></i> Home</a>
                      <a href="{{ url('/my-account/dashboard') }}">
                     <i class="fa-solid fa-angle-right"></i> Dashboard
                    </a>
                    <i class="fa-solid fa-angle-right"></i>
                    Orders
                </div>
            </div>
        </div>
    </div>
    <div class="container p-5cu">
        <div class="row">
            @include('layout.left-sb')

            <div class="col-md-8 col-12">


                @if ($orders->isEmpty())
                    <div class="dash-content-box mt-4">
                        <i class="fa-solid fa-cart-plus fs-size-35 theme-color-blue"></i>
                        <p class="my-3">No order has been made yet.</p>
                        <div class="container-btn-style">
                            <a href="{{ url('/shop') }}"> <button class="btn-custom theme-bc-blue py-1 px-3 text-light">
                                    Browse products</button> </a>
                        </div>
                    </div>
                @else
                    @foreach ($orders as $order)
                        <div class="order-card mb-4 mt-4 p-3 border rounded">
                            <h4>
                                Order #{{ $order->id }} |
                                Status:
                                <span
                                    class="
            badge-custom 
            @if ($order->status == 'Pending') bg-warning text-dark
            @elseif($order->status == 'Processing') bg-primary
            @elseif($order->status == 'Paid') bg-info text-dark
            @elseif($order->status == 'Shipped') bg-secondary
            @elseif($order->status == 'Completed') bg-success
            @elseif($order->status == 'Cancelled') bg-danger @endif
        ">
                                    {{ $order->status }}
                                </span>
                            </h4>

                            <p class="mb-2"><strong>Subtotal:</strong> ₹{{ number_format($order->subtotal, 2) }}</p>
                            <p class="mb-2"><strong>Coupon Code (Price):</strong> {{ $order->coupon_code }} (
                                ₹{{ $order->discount }} )</p>
                            <p class="mb-2"><strong>Total:</strong> ₹{{ number_format($order->total, 2) }}</p>
                            <p class="mb-2"><strong>Ordered on:</strong> {{ $order->created_at->format('d M Y') }}</p>

                            <table class="table my-0">
                                <thead>
                                    <tr>
                                        <th>Product</th>
                                        <th>Qty</th>
                                        <th>Price</th>
                                        <th>Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach ($order->items as $item)
                                        <tr>
                                            <td>{{ $item->product->name ?? 'Product Deleted' }}</td>
                                            <td>{{ $item->qty }}</td>
                                            <td>₹{{ number_format($item->price, 2) }}</td>
                                            <td>₹{{ number_format($item->qty * $item->price, 2) }}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endforeach
                @endif

            </div>
        </div>

    </div>
@endsection
