@extends('layout.app')
@section('section')
    <section class="about_us_banner">
        <img src="{{ asset('public/img/contact-banner.webp') }}" alt="contact banner">
        <div class="">
            <h1 class="fw-bold">CONTACT US</h1>
        </div>
    </section>



    <div class="container mt-5cu padd-4">
        <div class="row">
            <div class="col-md-6 col-12 py-3 contact-us-form-img">
                <img src="{{ asset('public/img/customer-care-webpage.webp') }}" alt="contact us">
                <h4 class="mt-4">Contact Email : <a href="mailto:contact@printandink.online"
                        class="theme-color-blue">contact@printandink.online</a></h2>
            </div>
            <div class="col-md-6 col-12"> 
                <div class="send-message-form">
                    @if (session('success'))
                        <div class="alert alert-success mb-2">{{ session('success') }}</div>
                    @endif

                    @if (session('error'))
                        <div class="alert alert-danger mb-2">{{ session('error') }}</div>
                    @endif

                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                        @endforeach
                    @endif

                    <form action="{{ route('request.query') }}" method="post">
                        @csrf
                        <h2>Contact Form</h2>
                        <input type="text" name="name" class="form-control" placeholder="Your name" id="">
                        @error('name')
                            <div class="text-danger mb-2">{{ $message }}</div>
                        @enderror
                        <input type="email" name="email" class="form-control" placeholder="Your e-mail" id="">
                        @error('email')
                            <div class="text-danger mb-2">{{ $message }}</div>
                        @enderror
                        <input type="text" name="subject" class="form-control" placeholder="Subject" id="">
                        @error('subject')
                            <div class="text-danger mb-2">{{ $message }}</div>
                        @enderror
                        <textarea name="message" id="" cols="30" class="form-control" rows="10" placeholder="Message"></textarea>
                        @error('message')
                            <div class="text-danger mb-2">{{ $message }}</div>
                        @enderror
                        <button type="submit" class="send-a-message-btn mt-3">Send a message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
    <div class="container mt-5cu pb-5 padd-4">
        <div class="row">
            <div class="col-md-6 col-12">
                <div class="our-location-img"> <img
                        src="https://inkshop.online/wp-content/uploads/2020/09/computershop-contact-pic1.jpg"
                        alt=""></div>
            </div>
            <div class="col-md-6 col-12 align-center-d">
                <div class="">
                    <h3>Our location</h3>
                    <p>Have a question or need assistance? Reach out to us anytime—we’re happy to help and ensure you find
                        exactly what you’re looking for.
                    </p>
                </div>
            </div>
        </div>
    </div>
@endsection
