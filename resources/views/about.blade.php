@extends('layout.app')
@section('title', 'About Us | Print & Ink Online Printing Solutions')
@section('meta_description',
    ' Discover Print & Ink Online—your trusted partner for printers, ink, toner, and supplies.
    We make printing simple with quality products and fast delivery.')

@section('section')
    <section class="about_us_banner">
        <img src="{{ asset('public/img/aboutusbanner.webp') }}" alt="about us banner">
        <div class="">
            <h1 class="fw-bold">ABOUT US</h1>
        </div>
    </section>
    <div class="container px-5about mt-5about">
        <div class="sec-section-about row mb-about pb-2 mobile-rd">
            <div class="content-para1 col-md-6 col-12 ">
                <p> At Print & Ink Online, we go beyond just selling products—we make printing simple, reliable, and
                    affordable. From the latest printers to everyday ink, toner, and office supplies, our store brings
                    everything you need right to your doorstep. Whether it's for your home setup, your growing business, or
                    creative projects, we've got solutions that fit every requirement.
                </p>
                <p>Our mission is to combine top-quality products with exceptional customer service, ensuring a seamless and
                    hassle-free shopping experience. With Print & Ink Online, you can count on trusted brands, fast
                    delivery, and expert support—making us your go-to partner for all your printing needs.
                </p>
            </div>
            <div class="image-para1 col-md-6 col-12">
                <img src="{{ asset('public/img/about-img-1.webp') }}" alt="">
            </div>
        </div>
        <div class="third-section-about mb-about row">
            <div class="image-para1 col-md-6 col-12">
                <div class="exception-divimg">
                    <img src="{{ asset('public/img/about-img-2.webp') }}" alt="">
                </div>
            </div>
            <div class="content-para1 pb-5about px-md-5about col-md-6 col-12">
                <h3 class="">Search, Choose & Order Online</h3>
                <p> Discover how easy printing can be with Print & Ink Online. From premium printers and cartridges to
                    hard-to-find accessories, our platform is designed to help you find exactly what you need in just a few
                    clicks.
                </p>
                <p>Explore our wide catalog, compare options, and select products that fit your needs—all while enjoying
                    secure checkout and real-time inventory updates. With competitive pricing and a smooth shopping
                    experience, your ideal printing solution is always just a click away.
                </p>
            </div>

        </div>
        <div class="fourth-section-about row mb-about mobile-rd">
            <div class="content-para1 col-md-6 col-12 px-md-5about">
                <h3 class="mb-4">Fast & Reliable Worldwide Delivery</h3>
                <p>No matter where you're located, Print & Ink Online makes sure your printing essentials reach you quickly
                    and securely. From bustling cities to remote destinations, we collaborate with trusted global carriers
                    to ensure your orders are delivered on time.
                </p>
                <p>Flexible shipping options, real-time tracking, and carefully packed products ensure a worry-free
                    experience. Whether you need urgent office supplies or specialty printing accessories, your order is
                    always just a doorstep away with Print & Ink Online.
                </p>
            </div>
            <div class="image-para1 col-md-6 col-12">
                <img src="{{ asset('public/img/about-img-3.webp') }}" alt="">
            </div>
        </div>
        <div class="fifth-section-about mb-about row">
            <div class="image-para1 col-md-6 col-12 ">
                <img src="{{ asset('public/img/about-img-4.webp') }}" alt="">
            </div>
            <div class="content-para1 col-md-6 col-12 px-md-5about">
                <h3 class="">Our Mission</h3>
                <p> Print & Ink Online is driven by a simple vision—making printing smarter, easier, and more affordable for
                    everyone. We aim to bridge the gap between everyday users and advanced printing solutions by delivering
                    products that combine quality, innovation, and value.
                </p>
                <p>Our mission goes beyond selling supplies; we're here to empower businesses, students, and creators with
                    reliable tools that simplify their work. By continually expanding our range, upgrading our services, and
                    listening to our customers, we ensure that every purchase adds real value to their printing journey.
                </p>
            </div>
        </div>
        <div class="sixth-section-about row mb-4 mb-about mobile-rd">
            <div class="content-para1 col-md-6 col-12 px-md-5about">
                <h3 class="">Why Choose Us?</h3>
                <ul>
                    <li class="mb-3"><b>Global Delivery You Can Trust:
                        </b> No matter where you are, Print & Ink Online ensures your printing essentials reach you quickly
                        and securely. From urgent business needs to personal projects, our shipping partners deliver on
                        time, every time.
                    </li>
                    <li class="mb-3"><b>Customer Support That Cares: </b> Do you have questions, concerns, or need product
                        guidance? Our friendly support team is always ready to provide clear answers, expert
                        recommendations, and hassle-free solutions.</li>
                    <li class="mb-3"><b>Seamless Mobile Shopping: </b>Enjoy the convenience of shopping anytime, anywhere.
                        With our user-friendly mobile platform, browsing, comparing, and ordering your printing supplies is
                        just a tap away.</li>
                    <li class="mb-3"><b>Flexible Shopping Options</b> Whether you prefer shopping online or experiencing
                        products in person, Print & Ink Online offers the best of both worlds—digital convenience and
                        hands-on assistance.
                    </li>
                </ul>

            </div>
            <div class="image-para1 col-md-6 col-12">
                <div class="exception-divimg">
                    <img src="{{ asset('public/img/about-img-5.webp') }}" alt="">
                </div>
            </div>
        </div>


    </div>
@endsection
