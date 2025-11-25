@extends('admin.layouts.app')
@section('title', 'Create New Coupon')
@section('admin-section')

<main>
    <div class="head-title">
        <div class="left">
            <h1>Create New Coupon</h1>
            <ul class="breadcrumb">
                <li><a href="#">Coupons</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">Add</a></li>
            </ul>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="form-container">
        <form action="{{ route('admin.coupon.store') }}" method="POST">
            @csrf

            <div class="form-group">
                <label class="form-label">Coupon Code</label>
                <input type="text" name="coupon_code" class="form-input2" required>
                @error('coupon_code')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Coupon Value</label>
                <input type="number" name="coupon_value" class="form-input2" required>
                @error('coupon_value')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Coupon Limit</label>
                <input type="number" name="coupon_limit" class="form-input2" required>
                @error('coupon_limit')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Coupon Valid</label>
                <input type="date" name="coupon_valid" class="form-input2" required>
                @error('coupon_valid')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

            <button type="submit" class="btn-primary">Add Coupon</button>
        </form>
    </div>
</main>

@endsection
