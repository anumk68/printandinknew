@extends('layout.app')

@section('section')
    {{-- <div class="container-fluid top-banner-bg-style">
        <div class="container">
            <div class="row ">
                <div class="col-6  h1">Shop</div>
                <div class="col-6  align-content-center">
                    <a href="{{ url('/') }}">
                        <i class="fa-regular fa-house"></i> Home </a>
                    <i class="fa-solid fa-angle-right"></i>
                    Shop
                </div>
            </div>
        </div>
    </div> --}}

     <section class="about_us_banner">
        <img src="{{ asset('public/img/shop-page-banner.jpg') }}" alt="shop banner">
        <div class="">
            <h1 class="fw-bold">Shop</h1>
        </div>
    </section>

    <div class="filter-strip justify-content-between align-items-center px-3 py-2">
        <span class="fw-bold">Filter</span>
        <i class="fa-solid fa-filter filterToggle"></i>
    </div>


    <div class="container p-5cu my-3">
        <div class="row">
            <div class="col-md-3 left-side-bar-out ">
                <div class="left-side-bar position_sticky_css">
                    <div class="filter-section">
                        <h5>Categories</h5>
                        {{-- <form action="{{ route('shop.filter') }}" method="get"> --}}
                        <form id="shop-filter-form" action="{{ route('shop.filter') }}" method="get">
                            @foreach ($cat as $category)
                                <div class="filter-item">
                                    <div class="">
                                        <input type="checkbox" name="cat[]" id="cat_{{ $category->id }}"
                                            value="{{ $category->id }}"
                                            {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}>
                                        <label class="label13fs"
                                            for="cat_{{ $category->id }}">{{ $category->category }}</label>
                                    </div>
                                </div>
                            @endforeach

                            <div class="top-border-addit">
                                <div class="price-filter">
                                    <h3>Price</h3>
                                    <div class="">
                                        <label for="" class="form-label label13fs">Min</label>
                                        <div class="mb-2">
                                            <input type="number" name="min_range" class="form-control"
                                                value="{{ request('min_range') }}">

                                        </div>
                                        <label for="" class="form-label label13fs">Max</label>
                                        <div class="">
                                            <input type="number" name="max_range" class="form-control"
                                                value="{{ request('max_range') }}">
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="top-border-addit">
                                <div class="price-filter">
                                    <h3>Make</h3>
                                    @foreach ($allSizes as $size)
                                        <label class="label13fs">
                                            <input type="checkbox" name="size[]" value="{{ $size->size_slug }}"
                                                {{ in_array($size->size_slug, $selectedSizes) ? 'checked' : '' }}>
                                            {{ $size->size }}
                                        </label> <br>
                                    @endforeach
                                </div>
                            </div>

                            <div class="row mt-4 px-3">
                                {{-- <button type="submit" class="btn theme-bc-blue mt-3">Apply Filters</button> --}}
                                <a href="{{ url('/shop') }}" class="w-100 px-3"><button type="button"
                                        class="btn btn-secondary w-100">Reset</button></a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>


            <div class="col-md-9 col-12">
                <div class="row g-3">
                    @if ($products->count() > 0)
                        @foreach ($products as $product)
                            <div class="col-lg-4 col-md-6 col-sm-12">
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
                                                class="btn-cstyle rbtn-style text-light btn-sm-cstyle">
                                                View
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        <div class="col-12 text-center py-5">
                            <i class="fa-solid fa-box-open fa-3x text-secondary mb-3"></i>
                            <h4 class="text-muted">No products found</h4>
                        </div>
                    @endif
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
            <form id="shop-filter-form-mobile" action="{{ route('shop.filter') }}" method="get">
                @foreach ($cat as $category)
                    <div class="filter-item">
                        <div class="">
                            <input type="checkbox" name="cat[]" id="cat_{{ $category->id }}"
                                value="{{ $category->id }}"
                                {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}>
                            <label class="label13fs" for="cat_{{ $category->id }}">{{ $category->category }}</label>
                        </div>
                    </div>
                @endforeach

                <div class="top-border-addit">
                    <div class="price-filter">
                        <h3>Price</h3>
                        <div class="">
                            <label for="" class="form-label label13fs">Min</label>
                            <div class="mb-2">
                                <input type="number" name="min_range" class="form-control"
                                    value="{{ request('min_range') }}">

                            </div>
                            <label for="" class="form-label label13fs">Max</label>
                            <div class="">
                                <input type="number" name="max_range" class="form-control"
                                    value="{{ request('max_range') }}">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="top-border-addit">
                    <div class="price-filter">
                        <h3>Make</h3>
                        @foreach ($allSizes as $size)
                            <label class="label13fs">
                                <input type="checkbox" name="size[]" value="{{ $size->size_slug }}"
                                    {{ in_array($size->size_slug, $selectedSizes) ? 'checked' : '' }}>
                                {{ $size->size }}
                            </label> <br>
                        @endforeach
                    </div>
                </div>

                <div class="row mt-4 px-3">
                    {{-- <button type="submit" class="btn theme-bc-blue mt-3">Apply Filters</button> --}}
                    <a href="{{ url('/shop') }}" class="w-100 px-3"><button type="button"
                            class="btn btn-secondary w-100">Reset</button></a>
                </div>
            </form>
        </div>

    </div>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            let filterForm = document.getElementById("shop-filter-form");
            let filterFormMobile = document.getElementById("shop-filter-form-mobile");

            // 🔹 Checkbox change hote hi form submit
            filterForm.querySelectorAll("input[type=checkbox]").forEach(cb => {
                cb.addEventListener("change", function() {
                    filterForm.submit();
                });
            });
            filterFormMobile.querySelectorAll("input[type=checkbox]").forEach(cb => {
                cb.addEventListener("change", function() {
                    filterFormMobile.submit();
                });
            });
            // 🔹 Price inputs focus out hote hi form submit
            filterForm.querySelectorAll("input[name=min_range], input[name=max_range]").forEach(inp => {
                inp.addEventListener("blur", function() {
                    filterForm.submit();
                });
            });
            filterFormMobile.querySelectorAll("input[name=min_range], input[name=max_range]").forEach(inp => {
                inp.addEventListener("blur", function() {
                    filterFormMobile.submit();
                });
            });
        });
    </script>
@endsection
