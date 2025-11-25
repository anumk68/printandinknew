@extends('layout.app')
@section('title', 'Buy Printers & Inks Online | Print & Ink Online')
@section('meta_description',
    'Shop premium printers, genuine inks, and office essentials at Print & Ink Online. Enjoy
    fast & free delivery, secure payments, and reliable customer support always.')


@section('section')
    <!-- ✅ Banner Section -->

    <section class="banner-section d-flex align-items-center justify-content-center">
        <img src="{{ asset('public/img/Banner.jpg') }}" alt="Banner" class="banner-img">
        <div class="banner-content text-center text-white p-3">
            <h1 class="fw-bold">Your Gateway to Printing Solutions</h1>
            <p class="mt-3">From the latest printers to original inks and must-have supplies, find everything you need in
                one store.</p>
            <a href="{{ url('/shop') }}" class="btn btn-style text-light mt-3 px-4 py-2">Shop Now</a>
        </div>
    </section>

    <div class="container">
        <!-- ✅ Trending Products -->
        <div class=" my-5">
            <div class="trending-product-section">
                <h3 class="fw-bold">Trending Products</h3>
                <a href="{{ url('/shop') }}" class="btn btn-style text-light">More Products <i
                        class="fa-solid fa-angle-right"></i></a>
            </div>
            <div class="products-card dis-play-flex">
                @if ($products->bestSellingProducts->isNotEmpty())
                    <div class="row g-3">
                        @foreach ($products->bestSellingProducts as $product)
                            <div class="col-lg-3 col-md-6 col-sm-12">
                                <div class="card h-100 text-start shadow-sm-custom">

                                    <!-- Product Image -->
                                    @if ($product->images->isNotEmpty())
                                        <a href="{{ url('product/' . $product->slug) }}" class="img-outer-sell">
                                            <img class="card-img-top img-fluid"
                                                src="{{ asset('public/' . $product->images->first()->file_path) }}"
                                                alt="{{ $product->title }}" />
                                        </a>
                                    @endif

                                    <div class="card-body p-3">
                                        @php
                                            $allCategories = $product->categories
                                                ->map(
                                                    fn($category) => ucwords($category->category) .
                                                        ', ' .
                                                        ucwords($category->sub_cat),
                                                )
                                                ->implode(', ');
                                        @endphp

                                        <small class="text-muted d-block mb-1">
                                            {{ \Illuminate\Support\Str::limit($allCategories, 30) }}
                                        </small>

                                        <p class="card-title fw-bold">
                                            <a href="{{ url('product/' . $product->slug) }}"
                                                class="text-dark text-decoration-none">
                                                {{ \Illuminate\Support\Str::limit($product->title, 50) }}
                                            </a>
                                        </p>

                                        <p class="card-text text-success fw-semibold">
                                            ${{ $product->price }}
                                            <br>
                                            <small class="text-muted">Sold: {{ $product->total_sold }}</small>
                                        </p>

                                        <!-- Wishlist + Cart + View -->
                                        <div class="mb-2">
                                            @if (Auth::check() && $product->isWishlistedByUser(Auth::id()))
                                                <form action="{{ route('wishlist.remove', $product->id) }}" method="post"
                                                    class="d-inline ajax-wishlist-form" data-id="{{ $product->id }}"
                                                    data-type="remove">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-outline-danger btn-sm wishlist-btn-{{ $product->id }}">
                                                        <i class="fa fa-heart text-danger"></i>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('wishlist.add', $product->id) }}" method="post"
                                                    class="d-inline ajax-wishlist-form" data-id="{{ $product->id }}"
                                                    data-type="add">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-outline-secondary btn-sm wishlist-btn-{{ $product->id }}">
                                                        <i class="fa fa-heart"></i>
                                                    </button>
                                                </form>
                                            @endif

                                            <form action="{{ route('add.cart', $product->id) }}" method="post"
                                                class="d-inline add-to-cart-form" data-id="{{ $product->id }}">
                                                @csrf
                                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                                                <input type="hidden" name="qty" value="{{ $product->qty }}">

                                                @if ($product->cart)
                                                    <button disabled
                                                        class="btn-success-cstyle cart-btn-{{ $product->id }}">
                                                        Carted
                                                    </button>
                                                @else
                                                    <button type="submit"
                                                        class="btn-cstyle btn-style text-light btn-sm-cstyle cart-btn-{{ $product->id }}">
                                                        + Cart
                                                    </button>
                                                @endif
                                            </form>

                                            <a href="{{ url('product/' . $product->slug) }}"
                                                class="btn rbtn-style text-light btn-sm">
                                                View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- ✅ Limited Offer Banner -->
        <div class=" my-5">
            <div class="row align-items-center bg-light p-4 rounded">
                <div class="col-lg-6">
                    <span class="badge bg-danger mb-2">Exclusive Deal</span>
                    <h2 class="fw-bold">Smart Printers <br><span class="theme-color-blue">
                            for Modern Workspaces</span></h2>
                    <p class="text-muted">Upgrade your printing experience today. Limited stock available — grab yours now!
                    </p>
                    {{-- <a href="#" class="btn btn-style text-light">View Offer <i
                            class="fa-solid fa-angle-right"></i></a> --}}
                </div>
                <div class="col-lg-6 text-center">
                    <img src="{{ asset('public/img/5118090-removebg-preview.png') }}" class="img-fluid" alt="">
                </div>
            </div>
        </div>

        <!-- ✅ Bestsellers / New Arrivals / Top Rated -->
        <div class="">
            <h2 class="fw-bold text-center mb-5">Customer Favorites & Latest Products</h2>
            <div class="row g-4">
                <!-- Bestsellers -->
                <div class="col-md-4">
                    <div class="card shadow-sm-custom border-0 rounded-3 h-100">
                        @if ($products->topSellingProduct)
                            <div class="card-body">
                                <h5 class="fw-bold mb-4 text-center theme-color-blue">🔥 Bestsellers</h5>
                                <ul class="list-unstyled mb-0">
                                    <li class="d-flex align-items-center mb-3 p-2 rounded bg-light hover-shadow">
                                        <!-- Product Image -->
                                        @if ($products->topSellingProduct->images->isNotEmpty())
                                            <img src="{{ asset('public/' . $products->topSellingProduct->images->first()->file_path) }}"
                                                class="me-3 rounded border" width="60"
                                                alt="{{ $products->topSellingProduct->title }}">
                                        @endif

                                        <div>
                                            <!-- Product Title -->
                                            <p class="mb-1 small text-dark fw-semibold">
                                                <a href="{{ url('product/' . $products->topSellingProduct->slug) }}"
                                                    class="text-dark text-decoration-none">
                                                    {{ \Illuminate\Support\Str::limit($products->topSellingProduct->title, 50) }}
                                                </a>
                                            </p>

                                            <!-- Product Price -->
                                            <p class="fw-bold text-success mb-0">
                                                ${{ $products->topSellingProduct->price }}
                                            </p>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        @endif

                    </div>
                </div>

                <!-- New Arrivals -->
                <div class="col-md-4">
                    <div
                        class="card shadow-sm-custom border-0 rounded-3 h-100 text-center d-flex flex-column justify-content-center">
                        <div class="card-body">
                            <h5 class="fw-bold mb-4 theme-color-blue">🌟 Our Newest Collection</h5>

                            @if ($products->latestProduct)
                                <div class="d-flex align-items-center p-2 rounded bg-light hover-shadow">
                                    <!-- Product Image -->
                                    @if ($products->latestProduct->images->isNotEmpty())
                                        <img src="{{ asset('public/' . $products->latestProduct->images->first()->file_path) }}"
                                            class="me-3 rounded border" width="60"
                                            alt="{{ $products->latestProduct->title }}">
                                    @endif

                                    <div>
                                        <!-- Product Title -->
                                        <p class="mb-1 small text-start text-dark fw-semibold">
                                            <a href="{{ url('product/' . $products->latestProduct->slug) }}"
                                                class="text-dark text-decoration-none">
                                                {{ \Illuminate\Support\Str::limit($products->latestProduct->title, 50) }}
                                            </a>
                                        </p>

                                        <!-- Product Price -->
                                        <p class="fw-bold text-start text-success mb-0">
                                            ${{ $products->latestProduct->price }}
                                        </p>
                                    </div>
                                </div>
                            @else
                                <p class="text-muted mb-0">Coming soon... Stay tuned for the latest products!</p>
                            @endif
                        </div>

                    </div>
                </div>

                <!-- Top Rated -->
                <div class="col-md-4">
    <div class="card shadow-sm-custom border-0 rounded-3 h-100">
        <div class="card-body">
            <h5 class="fw-bold mb-4 text-center theme-color-blue">⭐ Top Rated</h5>

            <ul class="list-unstyled mb-0">
                <li class="d-flex align-items-center mb-3 p-2 rounded bg-light hover-shadow">

                    @if ($products->topRatedProduct)
                        @php
                            $imgPath = $products->topRatedProduct->images->isNotEmpty()
                                ? 'public/' . $products->topRatedProduct->images->first()->file_path
                                : 'public/1757424135_68c02a07e173b.jpg';
                        @endphp

                        <img src="{{ asset($imgPath) }}" class="me-3 rounded border" width="60"
                            alt="{{ $products->topRatedProduct->title }}">

                        <div>
                            <p class="mb-1 small text-dark fw-semibold">
                                <a href="{{ url('product/' . $products->topRatedProduct->slug) }}"
                                   class="text-dark text-decoration-none">
                                   {{ Str::limit($products->topRatedProduct->title, 50) }}
                                </a>
                            </p>

                            <p class="fw-bold text-success mb-0">
                                ${{ $products->topRatedProduct->price }}
                            </p>

                            <small class="text-muted">
                                ⭐ {{ number_format($products->topRatedProduct->avg_rating, 1) }}/5
                            </small>
                        </div>

                    @else
                        {{-- Dummy Fallback --}}
                        <img src="{{ asset('public/img/1756818085_68b6eaa52a661.jpg') }}" class="me-3 rounded border"
                             width="60" alt="Dummy">

                        <div>
                            <p class="mb-1 small text-dark fw-semibold">
                                No top-rated product available
                            </p>

                            <p class="fw-bold text-success mb-0">
                                $0.00
                            </p>

                            <small class="text-muted">
                                ⭐ 0/5
                            </small>
                        </div>
                    @endif

                </li>
            </ul>

        </div>
    </div>
</div>

            </div>
        </div>


        <!-- ✅ Testimonials Section -->
        <div class="my-5 text-center">
            <h2 class="fw-bold text-center mb-5">What Our Happy Customers Say</h2>

            <div class="overflow-hidden position-relative">
                <div class="d-flex testimonial-track">
                    <!-- Slide 1 -->
                    <div class="col-12 col-md-6 col-lg-4 px-2">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <div class="mb-3 text-warning">★ ★ ★ ★ ★</div>
                            <p class="fst-italic">"The printer I ordered works flawlessly. Setup was super easy, and the
                                print
                                quality is exactly what I was looking for. Delivery arrived earlier than promised. I'll
                                definitely be back!"</p>
                            <h6 class="fw-bold mt-3">Michael T.</h6>
                        </div>
                    </div>

                    <!-- Slide 2 -->
                    <div class="col-12 col-md-6 col-lg-4 px-2">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <div class="mb-3 text-warning">★ ★ ★ ★ ☆</div>
                            <p class="fst-italic">"I was searching everywhere for genuine inks at reasonable prices, and I
                                finally found them here. Ordering was smooth and the inks arrived securely packed."</p>
                            <h6 class="fw-bold mt-3">Priya S.</h6>
                        </div>
                    </div>

                    <!-- Slide 3 -->
                    <div class="col-12 col-md-6 col-lg-4 px-2">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <div class="mb-3 text-warning">★ ★ ★ ★ ★</div>
                            <p class="fst-italic">"I bought a multifunction printer and the experience was great overall.
                                The staff helped guide me to the right model."</p>
                            <h6 class="fw-bold mt-3">David L.</h6>
                        </div>
                    </div>

                    <!-- Slide 4 -->
                    <div class="col-12 col-md-6 col-lg-4 px-2">
                        <div class="p-4 bg-white rounded shadow-sm h-100">
                            <div class="mb-3 text-warning">★ ★ ★ ★ ★</div>
                            <p class="fst-italic">"This has become my go-to store for all printing essentials. Customer
                                support is quick, reliable, and affordable."</p>
                            <h6 class="fw-bold mt-3">Sophia M.</h6>
                        </div>
                    </div>
                </div>
            </div>
            <div class="mt-4">
                <button class="prev-btn btn btn-outline-primary me-2">&larr;</button>
                <button class="next-btn btn btn-outline-primary">&rarr;</button>
            </div>
        </div>


        <!-- ✅ Blogs Section -->
        <div class="my-5">
            <h2 class="fw-bold text-center mb-5">Latest Blogs</h2>
            <div class="blog-slider-wrapper position-relative">
                <!-- Slider Container -->
                <div class="blog-slider d-flex">
                    @foreach ($blogs as $blog)
                        <div class="blog-slide">
                            <div class="card h-100 shadow-sm">
                                <a href="{{ url('/blog', $blog->slug) }}">
                                    <img src="{{ asset('public/' . $blog->image) }}" class="card-img-top"
                                        alt="{{ $blog->title }}">
                                </a>
                                <div class="card-body">
                                    <h6 class="card-title fw-semibold">
                                        <a href="{{ url('/blog', $blog->slug) }}" class="text-decoration-none text-dark">
                                            {{ \Illuminate\Support\Str::limit($blog->title, 50) }}
                                        </a>
                                    </h6>
                                    <p class="text-muted small mb-0">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($blog->content), 80) }}
                                    </p>
                                </div>
                                <div class="card-footer bg-white border-0 mb-2">
                                    <a href="{{ url('/blog', $blog->slug) }}" class="btn btn-sm btn-style text-light">
                                        Read More
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
            <div class="p-4 text-center">
                <!-- Prev Button -->
                <button class="blog-prev btn btn-outline-primary">&larr;</button>
                <!-- Next Button -->
                <button class="blog-next btn btn-outline-primary">&rarr;</button>
            </div>
        </div>


    </div>

    <!-- ✅ Features Section -->
    <div class=" bc-light-blue pt-4 pb-5">
        <div class="container text-center py-4 ">
            <h2 class="fw-bold mb-4">Why Shop With Us?</h2>
            <p class="text-muted mb-5">Your trusted partner for printers, inks, and accessories.</p>

            <div class="row g-4">
                <!-- Feature 1 -->
                <div class="col-md-4">
                    <div class="p-4 border rounded shadow-sm-custom bg-white h-100">
                        <div class="mb-3 theme-color-blue ">
                            <i class="fa-solid fa-truck fa-3x"></i>
                        </div>
                        <h5 class="fw-bold">Fast & Free Delivery</h5>
                        <p class="text-muted">Get your orders delivered quickly, with free shipping on qualifying
                            purchases.
                        </p>
                    </div>
                </div>

                <!-- Feature 2 -->
                <div class="col-md-4">
                    <div class="p-4 border rounded shadow-sm-custom bg-white h-100">
                        <div class="mb-3 theme-color-blue ">
                            <i class="fa-solid fa-lock fa-3x"></i>
                        </div>
                        <h5 class="fw-bold">Hassle-Free Payments
                        </h5>
                        <p class="text-muted">Pay securely with multiple trusted options designed for convenience.</p>
                    </div>
                </div>

                <!-- Feature 3 -->
                <div class="col-md-4">
                    <div class="p-4 border rounded shadow-sm-custom bg-white h-100">
                        <div class="mb-3 theme-color-blue ">
                            <i class="fa-solid fa-headset fa-3x"></i>
                        </div>
                        <h5 class="fw-bold">Always Here to Help</h5>
                        <p class="text-muted">Our dedicated team ensures a smooth shopping experience and provides support
                            whenever you need it.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
