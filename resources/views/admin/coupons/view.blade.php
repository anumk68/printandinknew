@extends('admin.layouts.app')
@section('title', 'Admin View Coupons')
@section('admin-section')


    <main>
        <div class="head-title">
            <div class="left w-100c">
                  <div class="display-flex-c">
                    <h1>Coupons </h1>
                    <h2><a href="{{ url('/admin/coupon/create') }}"><button class="btn-primary">Add Coupon</button></a></h2>
                </div>
                <ul class="breadcrumb">
                    <li> <a href="#">Coupons</a> </li>
                    <li><i class='bx bx-chevron-right'></i></li>
                    <li> <a class="active" href="#">View</a> </li>
                </ul>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-data">
            <div class="order">
                <div class="head">
                    <h3>Coupons</h3> 
                </div>
                <table id="ordersTable">
                    <thead>
                        <tr>
                            <th>Sr</th>
                            <th>Coupon Code</th>
                            <th>Coupon Value</th>
                            <th>Coupon Limit</th>
                            <th>Coupon Valid</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $id = 1;
                        @endphp
                        @foreach ($coupons as $coupon)
                            <tr>
                                <td>{{ $id++ }}</td>
                                <td>{{ $coupon->coupon_code }}</td>
                                <td>{{ $coupon->coupon_value }}</td>
                                <td>{{ $coupon->coupon_limit }}</td>
                                <td>{{ $coupon->coupon_valid }}</td>
                                <td>
                                    <a href="{{ route('admin.coupon.edit', $coupon->id) }}"><button
                                            class="edit-btn">Edit</button></a>
                                    <form action="{{ route('admin.coupon.delete', $coupon->id) }}" method="post">
                                        @csrf
                                        <button type="submit" class="delete-btn">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>

            </div>
        </div>

    </main>

@endsection
