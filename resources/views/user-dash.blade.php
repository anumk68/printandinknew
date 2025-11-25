@extends('layout.app')

@section('section')
    <div class="container-fluid top-banner-bg-style">
        <div class="container">
            <div class="row  reverseMobile">
                <div class="col-md-6 col-12">
                    <h4 class="h1">Dashboard</h4>
                </div>
                <div class="col-md-6 col-12 align-content-center pb-2">
                    <a href="{{ url('/') }}">
                        <i class="fa-regular fa-house"></i> Home
                    </a>
                    <a href="{{ url('/my-account/dashboard') }}">
                        <i class="fa-solid fa-angle-right"></i> Dashboard
                    </a>
                </div>
            </div>
        </div>

    </div>
    </div>
    <div class="container p-5cu mt-4">
        <div class="row">
            @include('layout.left-sb')
            <div class="col-md-8 col-12">
                <div class="dash-content-box">
                    <i class="fa-solid fa-house fs-size-35 mb-3 theme-color-blue"></i>
                    <h5 class="my-3">From your account dashboard you can:</h5>
                    <div class="container-btn-style">
                        <a href="{{ url('/my-account/orders') }}">
                            <button class="btn btn-style text-light m-2">View orders</button>
                        </a>
                        <span class="vertical-red-border"></span>
                        @if ($user_billing->billing || $user_shipping->shipping)
                            <a href="{{ url('/my-account/edit-address') }}">
                                <button class="btn btn-style text-light m-2">Manage addresses</button>
                            </a>
                        @else
                            <a href="{{ url('/my-account/edit-address') }}">
                                <button class="btn btn-style text-light m-2">Add address</button>
                            </a>
                        @endif

                        <span class="vertical-red-border "></span>
                        <a href="{{ url('/my-account/edit-account') }}">
                            <button class="btn btn-style text-light m-2">Edit account details</button>
                        </a>
                    </div>
                    @if ($user_details->first_name != '')
                        <div class="div-address-sec" style="text-align-last: start;">
                            <h4 class="mb-3 text-left">Account Info</h4>
                            <hr>
                            <p><strong>First Name:</strong> {{ $user_details->first_name }} {{ $user_details->last_name }}
                            </p>
                            <p><strong>User Name:</strong> {{ $user_details->user_name }}</p>
                        </div>
                    @endif
                    @if ($user_details->shipping)
                        <div class="div-address-sec" style="text-align-last: start;">
                            <h4 class="mb-3 text-left">Shipping Address</h4>
                            <hr>
                            <p class="mb-1 text-left"><strong> Name: </strong>{{ $user_details->shipping->first_name }}
                                {{ $user_details->shipping->last_name }}</p>
                            <p class="mb-1 text-left"><strong> Country: </strong>{{ $user_details->shipping->country }}</p>
                            <p class="mb-1 text-left"><strong> Company Name:
                                </strong>{{ $user_details->shipping->company_name }}
                            </p>
                            <p class="mb-1 text-left"><strong> Country: </strong>{{ $user_details->shipping->country }}</p>
                            <p class="mb-1 text-left"><strong> Address Main:
                                </strong>{{ $user_details->shipping->address_main }}
                            </p>
                            <p class="mb-1 text-left"><strong> Address Opt:
                                </strong>{{ $user_details->shipping->address_opt }}</p>
                            <p class="mb-1 text-left"><strong> Town: </strong>{{ $user_details->shipping->town }}</p>
                            <p class="mb-1 text-left"><strong> County: </strong>{{ $user_details->shipping->county }}</p>
                            <p class="mb-1 text-left"><strong> Post Code: </strong>{{ $user_details->shipping->postcode }}
                            </p>
                        </div>
                    @endif
                    @if ($user_details->billing)
                        <div class="div-address-sec" style="text-align-last: start;">
                            <h4 class="mb-3 text-left">Billing Address</h4>
                            <hr>
                            <p class="mb-1 text-left"><strong> Name: </strong>{{ $user_details->billing->first_name }}
                                {{ $user_details->billing->last_name }}</p>
                            <p class="mb-1 text-left"><strong> Country: </strong>{{ $user_details->billing->country }}</p>
                            <p class="mb-1 text-left"><strong> Company Name:
                                </strong>{{ $user_details->billing->company_name }}
                            </p>
                            <p class="mb-1 text-left"><strong> Country: </strong>{{ $user_details->billing->country }}</p>
                            <p class="mb-1 text-left"><strong> Address Main:
                                </strong>{{ $user_details->billing->address_main }}
                            </p>
                            <p class="mb-1 text-left"><strong> Address Opt:
                                </strong>{{ $user_details->billing->address_opt }}</p>
                            <p class="mb-1 text-left"><strong> Town: </strong>{{ $user_details->billing->town }}</p>
                            <p class="mb-1 text-left"><strong> County: </strong>{{ $user_details->billing->county }}</p>
                            <p class="mb-1 text-left"><strong> Post Code: </strong>{{ $user_details->billing->postcode }}
                            </p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection
