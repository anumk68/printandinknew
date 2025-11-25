@extends('layout.app')

@section('section')
    <section class="all_blogs_banner">
        <img src="{{ asset('public/img/all_blogs_banner.jpg') }}" alt="about us banner">
        <div class="">
            <h1 class="fw-bold">BLOGS</h1>
        </div>
    </section>

    <div class="container p-5cu mt-4">
        <h2 class="text-center mb-5">
            Explore Printing Essentials – Printers, Ink, and Paper
        </h2>
        <div class="row">
            @foreach ($blogs as $blog)
                <div class="col-lg-4 col-md-6 col-12 mb-4">

                    <div class="card blog-card shadow-sm h-100">
                        <!-- Blog Image -->
                        <a href="{{ url('blog/' . $blog->slug) }}">
                            <img src="{{ asset('public/' . $blog->image) }}" class="card-img-top" alt="{{ $blog->title }}">
                        </a>

                        <div class="card-body">
                            <!-- Meta Info -->
                            <div class="d-flex justify-content-between mb-2 text-muted small">
                                <span><i class="fa-solid fa-user"></i> Admin</span>
                                <span>
                                    <i class="fa-regular fa-comment-dots"></i> <span>{{ $blog->comment_count }}</span>
                                </span>
                                <span><i class="fa-regular fa-calendar"></i> {{ $blog->created_at->format('d-m-y') }}</span>
                            </div>

                            <!-- Title -->
                            <h5 class="card-title">
                                <a href="{{ url('blog/' . $blog->slug) }}" class="text-dark text-decoration-none">
                                    {{ $blog->title }}
                                </a>
                            </h5>

                            <!-- Categories -->
                            <p class="text-secondary mb-2">
                                @php
                                    $allTags = (array) json_decode($blog->tags);
                                    $tags = array_slice($allTags, 0, 2);
                                @endphp

                                @foreach ($tags as $tag)
                                    <span class="badge theme-bc-blue me-1">{{ $tag }}</span>
                                @endforeach

                                @if (count($allTags) > 2)
                                    <span class="badge bg-secondary">+{{ count($allTags) - 2 }} more</span>
                                @endif
                            </p>


                            <!-- Comments -->

                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        <div class="mt-4">
            {{ $blogs->links('pagination::bootstrap-5') }}
        </div>

    </div>
@endsection
