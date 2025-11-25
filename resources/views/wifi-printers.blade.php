@extends('layout.app')

@section('section')
    <style>
        .hpbtn {
            border: none;
            font-size: 16px;
            font-weight: 500;
            background-color: #df3446;
            padding: 12px;
            color: #fff;
            margin-bottom: 7px;
        }
    </style>
    <div class="container-fluid top-banner-bg-style">
        <div class="container">
            <div class="row ">
                <div class="col-12 h1">
                    @php
                        $search = request()->query('search');
                    @endphp

                    @if ($search)
                        @if ($search == 'laser-printers')
                            {{-- Laser Printers
                            <span>
                                <h5>High-speed professional laser printers for your office</h5>
                            </span> --}}

                            <section class="about_us_banner">
                                <img src="{{ asset('public/img/laser-printer-banner.jpg') }}" alt="laser printer banner">
                                <div class="">
                                    <h1 class="fw-bold">Laser Printers</h1>
                                </div>
                            </section>
                        @elseif($search == 'printers')
                            {{-- All Printers
                        <span><h5>Browse our complete collection of printers</h5></span> --}}

                            <section class="about_us_banner">
                                <img src="{{ asset('public/img/all-printers.jpg') }}" alt="all printer banner">
                                <div class="">
                                    <h1 class="fw-bold">All Printers</h1>
                                </div>
                            </section>
                        @elseif($search == 'wifi-printers')
                            {{-- WiFi Printers
                            <span>
                                <h5>Wireless printers for modern connectivity</h5>
                            </span> --}}

                            <section class="about_us_banner">
                                <img src="{{ asset('public/img/wifi-printer-banner.jpg') }}" alt="wifi printer banner">
                                <div class="">
                                    <h1 class="fw-bold"> WiFi Printers</h1>
                                </div>
                            </section>
                        @elseif($search == 'brother-printers')
                            <section class="about_us_banner">
                                <img src="{{ asset('public/img/brothers-printer-banner.jpg') }}"
                                    alt="brothers printer banner">
                                <div class="">
                                    <h1 class="fw-bold"> Brother Printers</h1>
                                </div>
                            </section>
                        @elseif($search == 'epson-printers')
                            <section class="about_us_banner">
                                <img src="{{ asset('public/img/epson-printer-banner.jpg') }}" alt="epson printer banner">
                                <div class="">
                                    <h1 class="fw-bold"> Epson Printers</h1>
                                </div>
                            </section>
                        @elseif($search == 'canon-printers')
                            <section class="about_us_banner">
                                <img src="{{ asset('public/img/canon-printer-banner-2.jpg') }}" alt="canon printer banner">
                                <div class="">
                                    <h1 class="fw-bold"> Canon printers</h1>
                                </div>
                            </section>
                        @elseif($search == 'hp-printers')
                            <section class="about_us_banner hp-printer-banner">
                                <img src="{{ asset('public/img/hp-printer-banner.jpg') }}" alt="hp printer banner">
                                <div class="">
                                    <h1 class="fw-bold"> HP Printers</h1>
                                    <button class="hpbtn">Printer Offline Help</button>
                                    <button class="hpbtn">Printer Setup</button>
                                    <button class="hpbtn">Download Your Printer</button>
                                </div>

                            </section>
                        @endif
                    @endif

                </div>
                {{-- <div class="col-6  align-content-center">
                    <a href="{{ url('/') }}">
                        <i class="fa-regular fa-house"></i> Home </a>
                    <i class="fa-solid fa-angle-right"></i>
                    @if ($search)
                        @if ($search == 'laser-printers')
                            Laser Printers
                        @elseif($search == 'printers')
                            All Printers
                        @elseif($search == 'wifi-printers')
                            WiFi Printers
                        @endif
                    @endif
                </div> --}}
            </div>
            {{-- <div class="row pt-2">
                <div class="col-md-4 col-12 ">
                    <form action="" method="post">
                        <label> Sort by:</label>
                        <select name="" id="" class="form-control-custom">
                            <option value="">Popularity</option>
                            <option value="">Low - High Price</option>
                            <option value="">High - Low Price</option>
                            <option value="">Average Rating</option>
                            <option value="">A - Z Order</option>
                            <option value="">Z - A Order</option>
                        </select>
                        <label for=""> of 12 products</label>
                    </form>
                </div>
                <div class="col-md-4  text-center desktop_view_only">
                    1/1
                </div>

                <div class="col-md-4 text-end desktop_view_only">
                    <span class="switch-btn-span2">
                        <i style="font-size:24px" class="fa">&#xf009;</i>
                    </span>
                    <span class="switch-btn-span1">
                        <i style="font-size:24px" class="fa">&#xf00b;</i>
                    </span>
                </div>
            </div> --}}
        </div>
    </div>
    <div class="container p-5cu my-3">
        <div class="row">

            <!--  <div class="col-md-3 left-side-bar-out ">
                            <div class="left-side-bar">
                                <div class="filter-section">
                                    <h5>Categories</h5>
                                    <form action="{{ route('shop.filter') }}" method="get">
                                        @foreach ($cat as $category)
    <div class="filter-item">
                                                <div class="">
                                                    <input type="checkbox" name="cat[]" id="cat_{{ $category->id }}"
                                                        value="{{ $category->id }}"
                                                        {{ is_array(request('cat')) && in_array($category->id, request('cat')) ? 'checked' : '' }}>
                                                    <label for="cat_{{ $category->id }}">{{ $category->category }}</label>
                                                </div>
                                            </div>
    @endforeach

                                        <div class="top-border-addit">
                                            <div class="price-filter">
                                                <h3>Price</h3>
                                                <div class="">
                                                    <label for="" class="form-label">Min</label>
                                                    <div class="mb-2">
                                                        <input type="number" name="min_range" class="form-control"
                                                            min="{{ $minPrice }}" max="{{ $maxPrice }}"
                                                            value="{{ request('min_range', $minPrice) }}">

                                                    </div>
                                                    <label for="" class="form-label">Max</label>
                                                    <div class="">
                                                        <input type="number" name="max_range" class="form-control"
                                                            min="{{ $minPrice }}" max="{{ $maxPrice }}"
                                                            value="{{ request('max_range', $maxPrice) }}">
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                        <div class="top-border-addit">
                                            <h5>Size</h5>

                                            @foreach ($allSizes as $size)
    <label>
                                                    <input type="checkbox" name="sizes[]" value="{{ $size->size_slug }}"
                                                        {{ in_array($size->size_slug, request()->sizes ?? []) ? 'checked' : '' }}>
                                                    {{ $size->size }}
                                                </label>
    @endforeach

                                        </div>
                                        <div class="row">
                                            <button type="submit" class="btn theme-bc-blue mt-3">Apply Filters</button>
                                            <a href="{{ url('/shop') }}" class="w-100 p-0"><button type="button"
                                                    class="btn btn-secondary w-100">Reset</button></a>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
             -->

            <div class="col-md-12 col-12">
                <div class="row g-3">
                    @foreach ($products as $product)
                        <div class="col-lg-3 col-md-6 col-sm-12">
                            <div class="card h-100 d-flex flex-column shadow-sm-custom">

                                <!-- Product Image -->
                                @if ($product->images->isNotEmpty())
                                    <a href="{{ url('product/' . $product->slug) }}" class="img-outer-sell">
                                        <img class="card-img-top img-fluid"
                                            src="{{ asset('public/' . $product->images->first()->file_path) }}"
                                            alt="{{ $product->title }}" />
                                    </a>
                                @endif

                                <!-- Card Body -->
                                <div class="card-body p-3 d-flex flex-column">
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

                                    <p class="card-text text-success fw-semibold">${{ $product->price }}</p>

                                    <!-- Buttons Section (sticks to bottom) -->
                                    <div class="mt-auto">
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
                                                <button disabled class="btn-success-cstyle cart-btn-{{ $product->id }}">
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


                <!-- Pagination -->
                <div class="mt-4">
                    {{ $products->links('pagination::bootstrap-5') }}
                </div>
            </div>

        </div>
    </div>




    <div class="overlay"></div>
    <div class="filter-sidebar">
        <div class="filter-header-bar">
            <h4>Filters</h4>
            <span class="close-filter">&times;</span>
        </div>
        <div class="filter-section">
            <h5>Categories</h5>
            <form action="{{ route('shop.filter') }}" method="get">
                @foreach ($cat as $category)
                    <div class="filter-item">
                        <div class="">
                            <input type="checkbox" name="cat[]" id="cat_{{ $category->id }}"
                                value="{{ $category->id }}"
                                {{ is_array(request('cat')) && in_array($category->id, request('cat')) ? 'checked' : '' }}>
                            <label for="cat_{{ $category->id }}">{{ $category->category }}</label>
                        </div>
                    </div>
                @endforeach
                <div class="top-border-addit">
                    <div class="price-filter">
                        <h3>Price</h3>
                        <div class="">
                            <label for="" class="form-label">Min</label>
                            <div class="mb-2">
                                <input type="number" name="min_range" class="form-control" min="{{ $minPrice }}"
                                    max="{{ $maxPrice }}" value="{{ request('min_range', $minPrice) }}">

                            </div>
                            <label for="" class="form-label">Max</label>
                            <div class="">
                                <input type="number" name="max_range" class="form-control" min="{{ $minPrice }}"
                                    max="{{ $maxPrice }}" value="{{ request('max_range', $maxPrice) }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="top-border-addit">
                    <h5>Size</h5>

                    @foreach ($allSizes as $size)
                        <label>
                            <input type="checkbox" name="sizes[]" value="{{ $size->size_slug }}"
                                {{ in_array($size->size_slug, request()->sizes ?? []) ? 'checked' : '' }}>
                            {{ $size->size }}
                        </label>
                    @endforeach

                </div>
                <div class="row">
                    <button type="submit" class="btn theme-bc-blue mt-3">Apply Filters</button>
                    <a href="{{ url('/shop') }}" class="w-100 p-0"><button type="button"
                            class="btn btn-secondary w-100">Reset</button></a>
                </div>
            </form>
        </div>

    </div>
@endsection
