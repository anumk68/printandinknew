@extends('layout.app')
<style>
    /* Main Image Fixed */
    .main-img {
        height: 400px;
        /* fix height */
        width: 100%;
        /* full width */
        object-fit: contain;
        /* no shrink/stretch */
        background: #f8f9fa;
        /* light bg for empty space */
    }

    /* Thumbnails Fixed */
    .thumbnail-img {
        height: 80px;
        /* fix height */
        width: 100%;
        /* make it responsive */
        object-fit: contain;
        /* keep ratio */
        cursor: pointer;
        border: 2px solid transparent;
        padding: 2px;
        background: #fff;
    }

    /* Active Thumbnail */
    .thumbnail-img.active-thumb {
        border: 2px solid #007bff;
    }
</style>


@section('section')
    <div class="container-fluid top-lr-bg-style">
        <div class="container">
            <div class="row pt-3 pb-4">
                <div class="col-md-7 ">
                    <h3>
                        {{ $inProduct->title }}
                    </h3>
                </div>
                <div class="col-md-5">
                    <small>

                        <a href="{{ url('/') }}"><i class="fa-regular fa-house"></i> Home</a>
                        <i class="fa-solid fa-angle-right"></i>

                        <a href="{{ url()->previous() }}">Previous</a>

                        <span class="text-secondary">
                            <i class="fa-solid fa-angle-right"></i>
                            {{ $inProduct->title }}
                        </span>
                    </small>
                </div>
            </div>
        </div>
    </div>
    <div class="container p-5cu">
        <div class="row left-side-bar-out2">
            <div class="col-md-12 left-right-bar">
                <div class="col-md-12">
                    <div class="container_for_switch_btn bb">
                        <button id="generalInfo" class="active-switch">General Info</button>
                        <button id="additionInfo"> Additional information </button>
                        <button id="reviewInfo">Reviews ({{ $inProduct->reviews->count() }})</button>

                    </div>
                </div>
                <div id="div_genaral_info" class="row col-md-12 py-4">
                    <div class="col-md-7">
                        <!-- Main Image -->
                        <div class="viewImageFull mb-3 text-center">
                            <img id="mainProductImage" src="{{ asset('public/' . $inProduct->images[0]->file_path) }}"
                                alt="{{ $inProduct->title }}" class="main-img border rounded" />
                        </div>

                        <!-- Thumbnails -->
                        <div class="row g-2">
                            @foreach ($inProduct->images as $key => $image)
                                <div class="col-md-2 col-2">
                                    <img src="{{ asset('public/' . $image->file_path) }}" alt="thumbnail"
                                        class="thumbnail-img border rounded {{ $key === 0 ? 'active-thumb' : '' }}"
                                        onclick="changeMainImage(this)" />
                                </div>
                            @endforeach
                        </div>

                        <!-- Product Description -->
                        <div class="mt-4">
                            <p>{{ $inProduct->desc }}</p>
                        </div>
                    </div>

                    <div class="col-md-5">
                        <div class="py-3">
                            <h3>${{ $inProduct->price }}</h3>
                        </div>
                        <div class="row">
                            <div class="col-12">
                                <form action="{{ route('add.cart', $inProduct->id) }}" method="post"
                                    class="d-inline add-to-cart-form" data-id="{{ $inProduct->id }}">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                    <input type="hidden" name="qty" value="{{ $inProduct->qty }}">

                                    @if ($inProduct->cart)
                                        <button disabled class="btn-success-cstyle cart-btn-{{ $inProduct->id }}">
                                            Carted
                                        </button>
                                    @else
                                        <button type="submit"
                                            class="btn-cstyle btn-style text-light btn-sm-cstyle cart-btn-{{ $inProduct->id }}">
                                            + Cart
                                        </button>
                                    @endif
                                </form>

                                @if (Auth::check() && $inProduct->isWishlistedByUser(Auth::id()))
                                    <form action="{{ route('wishlist.remove', $inProduct->id) }}" method="post"
                                        class="d-inline ajax-wishlist-form" data-id="{{ $inProduct->id }}"
                                        data-type="remove">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-outline-danger p-2 btn-sm wishlist-btn-{{ $inProduct->id }}">
                                            <i class="fa fa-heart text-danger"></i>
                                        </button>
                                    </form>
                                @else
                                    <form action="{{ route('wishlist.add', $inProduct->id) }}" method="post"
                                        class="d-inline ajax-wishlist-form" data-id="{{ $inProduct->id }}" data-type="add">
                                        @csrf
                                        <button type="submit"
                                            class="btn btn-outline-secondary btn-sm p-2 wishlist-btn-{{ $inProduct->id }}">
                                            <i class="fa fa-heart"></i>
                                        </button>
                                    </form>
                                @endif


                            </div>
                        </div>
                        <p>
                            {{ \Illuminate\Support\Str::limit($inProduct->desc, 200) }}
                        </p>
                        <p class="bt-1 my-4"></p>
                        <p>
                            <strong>Categories: </strong>
                            @foreach ($inProduct->categories as $category)
                                {{ $category->category }}, {{ $category->sub_cat }}
                            @endforeach
                        </p>
                    </div>
                </div>
                <div class="col-md-12 py-4" id="div_additional_info">
                    <div class="row">
                        <div class="col-md-8 row">
                            <div class="col-md-2">
                                <img src="{{ asset('public/' . $inProduct->images[0]->file_path) }}" alt=""
                                    width="100%">
                            </div>
                            <div class="col-md-10">
                                <h5>
                                    {{ $inProduct->title }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-12">
                                    <form action="{{ route('add.cart', $inProduct->id) }}" method="post"
                                        class="d-inline add-to-cart-form" data-id="{{ $inProduct->id }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                        <input type="hidden" name="qty" value="{{ $inProduct->qty }}">

                                        @if ($inProduct->cart)
                                            <button disabled class="btn-success-cstyle cart-btn-{{ $inProduct->id }}">
                                                Carted
                                            </button>
                                        @else
                                            <button type="submit"
                                                class="btn-cstyle btn-style text-light btn-sm-cstyle cart-btn-{{ $inProduct->id }}">
                                                + Cart
                                            </button>
                                        @endif
                                    </form>
                                    @if (Auth::check() && $inProduct->isWishlistedByUser(Auth::id()))
                                        <form action="{{ route('wishlist.remove', $inProduct->id) }}" method="post"
                                            class="d-inline ajax-wishlist-form" data-id="{{ $inProduct->id }}"
                                            data-type="remove">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-outline-danger btn-sm p-2 wishlist-btn-{{ $inProduct->id }}">
                                                <i class="fa fa-heart text-danger"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('wishlist.add', $inProduct->id) }}" method="post"
                                            class="d-inline ajax-wishlist-form" data-id="{{ $inProduct->id }}"
                                            data-type="add">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-outline-secondary btn-sm p-2 wishlist-btn-{{ $inProduct->id }}">
                                                <i class="fa fa-heart"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bt-1 mb-4"></div>
                    <div class="display-grid">
                        {!! $inProduct->additional_info !!}
                    </div>
                </div>
                <div id="div_reviews_info" class="col-md-12 py-4">
                    <div class="row">
                        <div class="col-md-8 row">
                            <div class="col-md-2">
                                <img src="{{ asset('public/' . $inProduct->images[0]->file_path) }}" alt=""
                                    width="100%">
                            </div>
                            <div class="col-md-10">
                                <h5>
                                    {{ $inProduct->title }}
                                </h5>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="row">
                                <div class="col-12">
                                    <form action="{{ route('add.cart', $inProduct->id) }}" method="post"
                                        class="d-inline add-to-cart-form" data-id="{{ $inProduct->id }}">
                                        @csrf
                                        <input type="hidden" name="product_id" value="{{ $inProduct->id }}">
                                        <input type="hidden" name="qty" value="{{ $inProduct->qty }}">

                                        @if ($inProduct->cart)
                                            <button disabled class="btn-success-cstyle cart-btn-{{ $inProduct->id }}">
                                                Carted
                                            </button>
                                        @else
                                            <button type="submit"
                                                class="btn-cstyle btn-style text-light btn-sm-cstyle cart-btn-{{ $inProduct->id }}">
                                                + Cart
                                            </button>
                                        @endif
                                    </form>

                                    @if (Auth::check() && $inProduct->isWishlistedByUser(Auth::id()))
                                        <form action="{{ route('wishlist.remove', $inProduct->id) }}" method="post"
                                            class="d-inline ajax-wishlist-form" data-id="{{ $inProduct->id }}"
                                            data-type="remove">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-outline-danger p-2 btn-sm wishlist-btn-{{ $inProduct->id }}">
                                                <i class="fa fa-heart text-danger"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('wishlist.add', $inProduct->id) }}" method="post"
                                            class="d-inline ajax-wishlist-form" data-id="{{ $inProduct->id }}"
                                            data-type="add">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-outline-secondary btn-sm p-2 wishlist-btn-{{ $inProduct->id }}">
                                                <i class="fa fa-heart"></i>
                                            </button>
                                        </form>
                                    @endif

                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="bt-1 mb-4"></div>

                    <div class="row">
                        <div class="col-md-7" id="reviewsList">
                            @if ($inProduct->reviews && count($inProduct->reviews) > 0)
                                @foreach ($inProduct->reviews as $review)
                                    @include('partials.review', ['review' => $review])
                                @endforeach
                            @else
                                <p id="noReviewsMsg">There are no reviews yet.</p>
                            @endif
                        </div>

                        <div class="col-md-5">
                            <div class="review_form">
                                <form id="reviewForm" action="{{ route('product.review') }}" method="post">
                                    @csrf
                                    <input type="hidden" name="product_id" value="{{ $inProduct->id }}">

                                    <label class="form-label">Your rating</label>
                                    <select name="rating" class="form-control">
                                        <option value="" selected disabled>Select any one</option>
                                        <option value="5">Perfect</option>
                                        <option value="4">Good</option>
                                        <option value="3">Average</option>
                                        <option value="2">Not That Bad</option>
                                        <option value="1">Very Poor</option>
                                    </select>

                                    <label class="form-label mt-3">Your Review</label>
                                    <textarea name="review" class="form-control" cols="30" rows="5"></textarea>

                                    <button type="submit" class="btn-custom theme-bc-blue mt-3 w-100 p-2">
                                        Submit a Review
                                    </button>
                                </form>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    <div class="bt-1"></div>

    <div class="container p-5cu mb-5">

        <!-- Related Products Section -->
        <div class="related-products mt-5">
            <h3 class="mb-4">Related Products</h3>
            <div class="row">
                @foreach ($relatedProducts as $product)
                    <div class="col-lg-3 col-md-6 col-sm-12 mb-4">
                        <div class="card h-100 text-start shadow-sm">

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

                                <p class="card-text text-success fw-semibold">${{ $product->price }}</p>

                                <!-- Wishlist + Cart +  View -->
                                <div class="mt-auto">
                                    @if (Auth::check() && $product->isWishlistedByUser(Auth::id()))
                                        <form action="{{ route('wishlist.remove', $product->id) }}" method="post"
                                            class="d-inline ajax-wishlist-form" data-id="{{ $product->id }}"
                                            data-type="remove">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-outline-danger p-2 btn-sm wishlist-btn-{{ $product->id }}">
                                                <i class="fa fa-heart text-danger"></i>
                                            </button>
                                        </form>
                                    @else
                                        <form action="{{ route('wishlist.add', $product->id) }}" method="post"
                                            class="d-inline ajax-wishlist-form" data-id="{{ $product->id }}"
                                            data-type="add">
                                            @csrf
                                            <button type="submit"
                                                class="btn btn-outline-secondary p-2 btn-sm wishlist-btn-{{ $product->id }}">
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
        </div>
    </div>


@endsection
<script>
    function changeMainImage(element) {
        document.getElementById('mainProductImage').src = element.src;

        document.querySelectorAll('.thumbnail-img').forEach(img => {
            img.classList.remove('active-thumb');
        });

        element.classList.add('active-thumb');
    }
</script>
