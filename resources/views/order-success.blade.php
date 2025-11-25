@extends('layout.app')

@section('section')
<div class="container my-5 text-center">
    <h2 class="mb-4">Thank you! Your order #{{ $orderId }} has been placed successfully.</h2>
    <a href="{{ url('/shop') }}" class="btn-custom theme-bc-blue py-2">Continue Shopping</a>
</div>
@endsection
