@extends('layout.app')

@section('section')
    <div class="container-fluid top-banner-bg-style">
        <div class="container">
            <div class="row  reverseMobile">
                <div class="col-md-6 col-12">
                    <h4 class="h1">Wishlist</h4>
                </div>
                <div class="col-md-6 col-12 align-content-center pb-2">
                    <a href="{{ url('/') }}">
                        <i class="fa-regular fa-house"></i> Home
                    </a>
                    <a href="{{ url('/my-account/dashboard') }}"><i class="fa-solid fa-angle-right"></i> Dashboard</a>
                    <i class="fa-solid fa-angle-right"></i> Wishlist
                </div>
            </div>
        </div>

    </div>
    </div>
    <div class="container p-5cu ">
        <div class="row">
            @include('layout.left-sb')
            <div class="col-md-8 col-12">
                <div class="dash-content-box0 mt-4">
                    <div class="wishlist-wrapper">
                        <!-- DESKTOP TABLE VIEW -->
                        <div class="table-responsive d-none d-md-block">
                            <table class="table table-bordered align-middle text-center shadow-sm wishlist-table">
                                <thead class="table-light">
                                    <tr>
                                        <th style="width: 100px;">Image</th>
                                        <th>Product Name</th>
                                        <th>Price</th>
                                        {{-- <th>Stock</th> --}}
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

                                                <form action="{{ route('add.cart', $wishlist->product->id) }}"
                                                    method="post" class="d-inline add-to-cart-form"
                                                    data-id="{{ $wishlist->product->id }}">
                                                    @csrf
                                                    <input type="hidden" name="product_id"
                                                        value="{{ $wishlist->product->id }}">
                                                    <input type="hidden" name="qty"
                                                        value="{{ $wishlist->product->qty }}">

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
                                                <form action="{{ route('wishlist.delete', $wishlist->id) }}"
                                                    method="post">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger remove-wishlist">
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
                                            <img src="{{ asset('public/' . $wishlist->product->images[0]->file_path) }}"
                                                alt="{{ $wishlist->product->title }}" class="rounded me-3"
                                                style="width: 80px; height: fit-content;">
                                        @else
                                            <img src="{{ asset('images/no-image.png') }}" alt="No Image"
                                                class="rounded me-3" style="width: 80px; height: auto;">
                                        @endif

                                        <div>
                                            <h6 class="mb-2 fw-semibold">{{ $wishlist->product->title }}</h6>
                                          

                                            <div class="d-flex justify-content-between mt-3">
                                                  <p class="text-primary fw-bold mb-1">
                                                ${{ number_format($wishlist->product->price, 2) }}</p>
                                                <form action="{{ route('wishlist.delete', $wishlist->id) }}"
                                                    method="post">
                                                    @csrf
                                                    <button type="submit"
                                                        class="btn btn-sm btn-outline-danger remove-wishlist">
                                                        <i class="fa-solid fa-trash"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('add.cart', $wishlist->product->id) }}"
                                                    method="post" class="d-inline add-to-cart-form"
                                                    data-id="{{ $wishlist->product->id }}">
                                                    @csrf
                                                    <input type="hidden" name="product_id"
                                                        value="{{ $wishlist->product->id }}">
                                                    <input type="hidden" name="qty"
                                                        value="{{ $wishlist->product->qty }}">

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
            </div>
        </div>
    </div>
@endsection
