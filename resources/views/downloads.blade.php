@extends('layout.app')

@section('section')
    <div class="container-fluid top-banner-bg-style">
        <div class="container">
            <div class="row reverseMobile">
            <div class="col-md-6 col-12"><h3 class="h1">Downloads</h3></div>
            <div class="col-md-6 col-12 align-content-center pb-2"><a href="{{ url('/') }}"><i class="fa-regular fa-house"></i> Home</a>
              <a href="{{ url('/my-account/dashboard') }}"><i class="fa-solid fa-angle-right"></i> Dashboard</a>
                <i class="fa-solid fa-angle-right"></i>
                Downloads
            </div>
        </div>
        </div>
       
    </div>
    <div class="container p-5cu my-4">
        <div class="row">
                  @include('layout.left-sb')

            <div class="col-md-8 col-12">
                <div class="dash-content-box">
                    <i class="fa-solid fa-cloud-arrow-down fs-size-35 theme-color-blue"></i>
                    <p class="my-3">No downloads available yet.</p>
                    <div class="container-btn-style">
                      <a href="{{ url('/shop') }}">  <button class="btn-custom-red btn py-1 px-3 text-light">
                            Browse products</button> </a>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection
