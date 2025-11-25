@extends('layout.app')

@section('section')


    <div class="container-fluid top-banner-bg-style">
        <div class="container">
            <div class="row reverseMobile">
                <div class="col-md-6 col-12">
                    <h3 class="h1">My Wishlist</h3>
                </div>
                <div class="col-md-6 col-12 align-content-center pb-2"><a href="{{ url('/') }}"><i
                            class="fa-regular fa-house"></i> Home</a>
                    <i class="fa-solid fa-angle-right"></i> My Wishlist

                </div>
            </div>
        </div>
    </div>

    @if (count($wishlists) !== 0)
        <div class="container p-5cu">

            <div class="wishlist-wrapper">
                <!-- DESKTOP TABLE VIEW -->
                <div class="table-responsive d-none d-md-block">
                    <table class="table table-bordered align-middle text-center shadow-sm wishlist-table">
                        <thead class="table-light">
                            <tr>
                                <th style="width: 100px;">Image</th>
                                <th>Product Name</th>
                                <th>Unit Price</th>
                                {{-- <th>Stock Status</th> --}}
                                <th style="width: 120px;">Add to Cart</th>
                                <th style="width: 60px;">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($wishlists as $wishlist)
                                <tr>
                                    <td>
                                        @if (isset($wishlist->product->images[0]))
                                            <img src="{{ asset('public/' . $wishlist->product->images[0]->file_path) }}"
                                                alt="{{ $wishlist->product->title }}" class="img-fluid rounded"
                                                style="max-width: 80px;">
                                        @else
                                            <img src="{{ asset('images/no-image.png') }}" alt="No Image"
                                                class="img-fluid rounded" style="max-width: 80px;">
                                        @endif
                                    </td>
                                    <td class="text-start">
                                        {{ $wishlist->product->title }}
                                    </td>
                                    <td class="fw-semibold">
                                        ${{ number_format($wishlist->product->price, 2) }}
                                    </td>
                                    {{-- <td>
                                    @if ($wishlist->product->qty > 0)
                                        <span class="badge bg-success">In Stock</span>
                                    @else
                                        <span class="badge bg-danger">Out of Stock</span>
                                    @endif
                                </td> --}}
                                    <td>
                                        <form action="{{ route('add.cart', $wishlist->product->id) }}" method="post"
                                            class="d-inline add-to-cart-form" data-id="{{ $wishlist->product->id }}">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $wishlist->product->id }}">
                                            <input type="hidden" name="qty" value="{{ $wishlist->product->qty }}">

                                            @if ($wishlist->product->cart)
                                                <button disabled
                                                    class="btn btn-success btn-sm cart-btn-{{ $wishlist->product->id }}">
                                                    Carted
                                                </button>
                                            @else
                                                <button type="submit"
                                                    class="btn btn-style text-light btn-sm cart-btn-{{ $wishlist->product->id }}">
                                                    + Cart
                                                </button>
                                            @endif
                                        </form>
                                    </td>
                                    <td>
                                        <form action="{{ route('wishlist.delete', $wishlist->id) }}" method="post">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-outline-danger remove-wishlist">
                                                <i class="fa-solid fa-trash"></i>
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- MOBILE CARD VIEW -->
                <div class="d-block d-md-none">

                    @forelse ($wishlists as $wishlist)
                        <div class="card mb-3 shadow-sm">
                            <div class="card-body d-flex">
                                @if (isset($wishlist->product->images[0]))
                                    <img src="{{ asset('storage/' . $wishlist->product->images[0]->file_path) }}"
                                        alt="{{ $wishlist->product->title }}" class="rounded me-3"
                                        style="width: 80px; height: auto;">
                                @else
                                    <img src="{{ asset('images/no-image.png') }}" alt="No Image" class="rounded me-3"
                                        style="width: 80px; height: auto;">
                                @endif

                                <div>
                                    <h6 class="mb-2 fw-semibold">{{ $wishlist->product->title }}</h6>
                                    <p class="text-primary fw-bold mb-1">${{ number_format($wishlist->product->price, 2) }}
                                    </p>
                                    <p>
                                        @if ($wishlist->product->qty > 0)
                                            <span class="badge bg-success">In Stock</span>
                                        @else
                                            <span class="badge bg-danger">Out of Stock</span>
                                        @endif
                                    </p>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-danger remove-wishlist"
                                            data-id="{{ $wishlist->id }}">
                                            <i class="fa-solid fa-trash"></i>
                                        </button>
                                        <form action="{{ route('add.cart', $wishlist->product->id) }}" method="post">
                                            @csrf
                                            <input type="hidden" name="product_id" value="{{ $wishlist->product->id }}">
                                            <input type="number" name="qty" id="add_to_cart_input" min="1"
                                                value="1">
                                            <button class="btn btn-sm btn-primary" type="submit">
                                                <i class="fa-solid fa-cart-plus me-1"></i>Add to Cart
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <p>No Product Added</p>
                    @endforelse

                </div>
            </div>
        </div>
    @else
        <div class="container my-5">
            <div class="row justify-content-center">
                <div class="col-md-8 text-center">
                    <!-- Empty Wishlist Icon -->
                    <div class="empty-icon mb-4">
                        <i class="fa-solid fa-heart-circle-xmark fa-6x text-danger"></i>
                    </div>

                    <!-- Message -->
                    <h2 class="fw-bold mb-3">Your Wishlist is Empty</h2>
                    <p class="text-muted mb-4">
                        Looks like you haven’t added anything yet.<br>
                        Start exploring our products and save your favorites here.
                    </p>

                    <!-- Return to Shop Button -->
                    <a href="{{ url('/shop') }}" class="btn btn-style px-4 py-2 text-light">
                        <i class="fa-solid fa-arrow-left me-2"></i> Browse Shop
                    </a>
                </div>
            </div>
        </div>
    @endif

@endsection
