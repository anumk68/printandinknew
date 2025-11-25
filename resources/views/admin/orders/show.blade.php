@extends('admin.layouts.app')
@section('title', 'Order Details')
@section('admin-section')

    {{-- <div class="container mt-4">
        <h2>Order Details (ID: {{ $order->id }})</h2>
        <hr>


        <h4>Order Info</h4>
        <table class="table table-bordered">
            <tr>
                <th>User</th>
                <td>{{ $order->user->name ?? 'Guest' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $order->status }}</td>
            </tr>
            <tr>
                <th>Subtotal</th>
                <td>₹{{ number_format($order->subtotal, 2) }}</td>
            </tr>
            <tr>
                <th>Discount</th>
                <td>₹{{ number_format($order->discount, 2) }}</td>
            </tr>
            <tr>
                <th>Total</th>
                <td><strong>₹{{ number_format($order->total, 2) }}</strong></td>
            </tr>
            <tr>
                <th>Coupon</th>
                <td>{{ $order->coupon_code ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Date</th>
                <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
            </tr>
        </table>

    </div> --}}


    <main>
        <div class="head-title">
            <div class="left">
                <h1>Order Info</h1>
                <ul class="breadcrumb">
                    <li> <a href="#">Orders</a> </li>
                    <li><i class='bx bx-chevron-right'></i></li>
                    <li> <a class="active" href="#">Show</a> </li>
                </ul>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <h2>Order Details (ID: {{ $order->id }})</h2>
        <hr>

       
       
        <table class="table table-bordered">
            <tr>
                <th>User</th>
                <td>{{ $order->user->name ?? 'Guest' }}</td>
            </tr>
            <tr>
                <th>Status</th>
                <td>{{ $order->status }}</td>
            </tr>
            <tr>
                <th>Subtotal</th>
                <td>₹{{ number_format($order->subtotal, 2) }}</td>
            </tr>
            <tr>
                <th>Discount</th>
                <td>₹{{ number_format($order->discount, 2) }}</td>
            </tr>
            <tr>
                <th>Total</th>
                <td><strong>₹{{ number_format($order->total, 2) }}</strong></td>
            </tr>
            <tr>
                <th>Coupon</th>
                <td>{{ $order->coupon_code ?? 'N/A' }}</td>
            </tr>
            <tr>
                <th>Date</th>
                <td>{{ $order->created_at->format('d M Y, h:i A') }}</td>
            </tr>
        </table>

        <div class="table-data">
            <div class="order">
                <div class="head">
                    <h3>Product</h3> 
                    {{-- <i class='bx bx-search'></i> <i class='bx bx-filter'></i> --}}
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Product</th>
                            <th>Qty</th>
                            <th>Price</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($order->items as $item)
                            <tr>
                                <td>{{ $item->product->title }}</td>
                                <td>{{ $item->qty }}</td>
                                <td>₹{{ number_format($item->price, 2) }}</td>
                                <td>₹{{ number_format($item->price * $item->qty, 2) }}</td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>

            </div>
        </div>
       
    </main>
     <hr>
        <a href="{{ route('admin.orders.view') }}" style="margin-top: 1rem">Back to Orders</a>

@endsection
