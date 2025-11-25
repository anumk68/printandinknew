@extends('layout.app')

@section('section')
    <div class="container-fluid top-banner-bg-style">
       <div class="container">
         <div class="row reverseMobile">
            <div class="col-md-6 col-12"><h3 class="h1">Addresses</h3></div>
            <div class="col-md-6 col-12 align-content-center pb-2">
                <a href="{{ url('/') }}"><i class="fa-regular fa-house"></i> Home</a>
                 <a href="{{ url('/my-account/dashboard') }}"><i class="fa-solid fa-angle-right"></i> Dashboard</a>
                <i class="fa-solid fa-angle-right"></i>
                Addresses
            </div>
        </div>
       </div>
       
    </div>
    <div class="container p-5cu my-y">
        <div class="row">
               @include('layout.left-sb')

            <div class="col-md-8 col-12">
                <div class="row">
                    <div class="dash-content-box2 col-md-6 col-12">
                        <h5>Billing address</h5>
                        <p class="mb-2">You have not set up this type of address yet.</p>
                        <a href="{{ url('/my-account/edit-address/billing') }}"> <button
                                class="btn-red-border small mx-0"><i class="fa-solid fa-plus"></i> Add</button></a>
                    </div>
                    <div class="dash-content-box2 col-md-6 col-12">
                        <h5>Shipping address</h5>
                        <p>You have not set up this type of address yet.</p>
                        <a href="{{ url('/my-account/edit-address/shipping') }}"><button class="btn-red-border small mx-0"><i
                                    class="fa-solid fa-plus"></i> Add</button></a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
@endsection
