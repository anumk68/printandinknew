@extends('layout.app')

@section('section')
    <section class="single_blog_banner">
        <img src="{{ asset('public/img/single-blog-banner.jpg') }}" alt="about us banner">
        <div class="">
            <h1 class="fw-bold">{{ $blog->title }}</h1>
        </div>
    </section>


    <div class="container p-5cu my-4">
        <div class="row">
            <div class="col-md-8 col-12">

                <div class="single-img-div"><img src="{{ asset('public/' . $blog->image) }}" alt=""></div>

                <div id="single-blog-content-ul-li">

                    {!! $blog->content !!}

                </div>

                <p class="text-secondary mb-2">
                    @foreach ((array) json_decode($blog->tags) as $tag)
                        <span class="badge theme-bc-blue me-1">{{ $tag }}</span>
                    @endforeach
                </p>

                <br><br>

                <h4 class="mb-4" id="comment-section">Comments <span
                        class="text-light bg-danger small px-2 rounded">{{ $commentCount }}</span></h4>
                <div class="comment-div-section mt-4">
                    @foreach ($blog->comment as $comnt)
                        <div class="card mb-3 border-0 shadow-sm" style="border-radius: 12px;">
                            <div class="card-body d-flex align-items-start">

                                <!-- Avatar -->
                                <div class="me-3">
                                    <div class="rounded-circle theme-bc-blue text-white d-flex align-items-center justify-content-center fw-bold"
                                        style="width: 50px; height: 50px; font-size: 18px;">
                                        {{ strtoupper(substr($comnt->name, 0, 1)) }}
                                    </div>
                                </div>

                                <!-- Comment Details -->
                                <div class="flex-grow-1">
                                    <div class="d-flex justify-content-between align-items-center mb-1">
                                        <h6 class="mb-0 fw-semibold">{{ $comnt->name }}</h6>
                                        <small class="text-muted">{{ $comnt->created_at->format('d M Y') }}</small>
                                    </div>
                                    <p class="text-muted mb-0" style="line-height: 1.4;">
                                        {{ $comnt->comment }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach



                    <hr>
                    <h5 class="mb-3">Leave a Reply </h5>
                    <div class="leave-a-comment">
                        <div class="row px-4 py-4">
                            <div class="col-md-1 col-2">
                                <img src="https://secure.gravatar.com/avatar/?s=100&d=retro&r=g" alt=""
                                    width="100%" height="">
                            </div>
                            <div class="col-md-11 col-10">
                                @if (session('success'))
                                    <div class="alert alert-success"> {{ session('success') }} </div>
                                @endif
                                @if (session('error'))
                                    <div class="alert alert-danger"> {{ session('error') }} </div>
                                @endif
                                <div class="form-comment-div">

                                    <form id="commentForm" action="{{ route('comment.store') }}" method="post">
                                        @csrf
                                        <input type="hidden" name="blog_id" value="{{ $blog->id }}">

                                        <p>Your email address will not be published. Required fields are marked
                                            <span>*</span>
                                        </p>
                                        <!-- Error container -->
                                        <div id="commentErrors" class="mt-2"></div>
                                        <!-- Success message -->
                                        <div id="commentSuccess" class="mt-2 text-success"></div>

                                        <label class="form-label">Comment</label>
                                        <textarea name="comment" class="form-control" cols="30" rows="4"></textarea>

                                        <label class="form-label">Your name <span>*</span></label>
                                        <input type="text" name="name" class="form-control mb-3">

                                        <label class="form-label">Your email <span>*</span></label>
                                        <input type="email" name="email" class="form-control mb-3">

                                        <button type="submit" class="btn-custom-red text-light btn py-2 px-4 mb-3">Post
                                            Comment</button>


                                    </form>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-4 mobile_view_hide">
                <div class="blog-categories">
                    <h6>Other posts</h6>
                    <hr>

                    @foreach ($blogs as $all_blogs)
                        <div class="horizontal-card-3 row mb-3">
                            <div class="col-3 px-0">
                                <a href="{{ $all_blogs->slug }}">
                                    <img src="{{ asset('public/' . $all_blogs->image) }}" alt="">
                                </a>
                            </div>
                            <div class="col-9">
                                <p class="mb-0">
                                    <a href="{{ $all_blogs->slug }}"> <strong>
                                            {{ $all_blogs->title }}
                                        </strong>
                                    </a>
                                </p>
                                <p class="mb-0">by Admin</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById('commentForm');
        const errorDiv = document.getElementById('commentErrors');
        const successDiv = document.getElementById('commentSuccess');

        form.addEventListener('submit', function(e) {
            e.preventDefault();

            errorDiv.innerHTML = '';
            successDiv.innerHTML = '';

            let formData = new FormData(this);
            let url = this.action;

            fetch(url, {
                    method: "POST",
                    headers: {
                        "X-CSRF-TOKEN": formData.get('_token')
                    },
                    body: formData
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        successDiv.textContent = data.message;
                        form.reset(); // clear form
                    } else if (data.errors) {
                        let errorsHtml = '<ul class="text-danger">';
                        Object.values(data.errors).forEach(arr => {
                            arr.forEach(msg => {
                                errorsHtml += `<li>${msg}</li>`;
                            });
                        });
                        errorsHtml += '</ul>';
                        errorDiv.innerHTML = errorsHtml;
                    }
                })
                .catch(err => {
                    console.error(err);
                    errorDiv.innerHTML =
                        '<p class="text-danger">Something went wrong. Please try again.</p>';
                });
        });
    });
</script>
