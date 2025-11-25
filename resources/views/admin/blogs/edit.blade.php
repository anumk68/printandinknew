@extends('admin.layouts.app')
@section('title', 'Edit Blog')
@section('admin-section')

<main>
    <div class="head-title">
        <div class="left">
            <h1>Edit Blog</h1>
            <ul class="breadcrumb">
                <li><a href="#">Blogs</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">Edit</a></li>
            </ul>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="form-container">
        <form action="{{ route('admin.blog.update', $blog->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
          

            <!-- Title -->
            <div class="form-group">
                <label class="form-label">Title:</label>
                <input type="text" name="title" class="form-input2" value="{{ old('title', $blog->title) }}" required>
                @error('title') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="form-row">
                <!-- Categories -->
                {{-- <div class="form-group">
                    <label class="form-label">Categories:</label>
                    <select name="categories[]" class="form-input2 select-multiple" multiple required>
                        @php
                            $selectedCategories = json_decode($blog->categories, true) ?? [];
                        @endphp
                        @foreach ([
                            'Computer','Computers','Connectivity','Lifestyle','Fashion','Technology',
                            'News','Nutrition','Travel & Vacation','Uncategorized'
                        ] as $category)
                            <option value="{{ $category }}" {{ in_array($category, $selectedCategories) ? 'selected' : '' }}>
                                {{ $category }}
                            </option>
                        @endforeach
                    </select>
                    @error('categories') <p class="text-danger">{{ $message }}</p> @enderror
                </div> --}}

                <!-- Tags -->
                <div class="form-group">
                    <label class="form-label">Tags:</label>
                    <div id="tag-container" class="mb-2">
                        @php
                            $tags = json_decode($blog->tags, true) ?? [];
                        @endphp
                        @forelse ($tags as $tag)
                            <input type="text" name="tags[]" class="form-input2 mt-2" value="{{ $tag }}">
                        @empty
                            <input type="text" name="tags[]" class="form-input2" placeholder="Enter tag">
                        @endforelse
                    </div>
                    <small class="text-warning">Click + to add more tags</small>
                    <button type="button" class="edit-btn my-2c" onclick="addTag()">+ Add Tag</button>
                    @error('tags') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Image -->
            <div class="form-group">
                <label class="form-label">Image:</label><br>
                @if ($blog->image)
                    <img src="{{ asset('public/' . $blog->image) }}" alt="Blog Image" width="120" class="mb-2" style="border-radius:6px;">
                @endif
                <input type="file" name="image" class="form-input2">
                <small class="text-muted">Leave empty to keep existing image</small>
                @error('image') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <!-- Content -->
            <div class="form-group">
                <label class="form-label">Content:</label>
                <textarea name="content" id="content-editor" class="form-input2" rows="8">{{ old('content', $blog->content) }}</textarea>
                @error('content') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-primary">Update Blog</button>
        </form>
    </div>
</main>

{{-- CKEditor --}}
<script src="https://cdn.ckeditor.com/4.21.0/standard/ckeditor.js"></script>
<script>
    CKEDITOR.replace('content-editor');

    function addTag() {
        const container = document.getElementById('tag-container');
        const input = document.createElement('input');
        input.type = 'text';
        input.className = 'form-input2 mt-2';
        input.name = 'tags[]';
        input.placeholder = 'Enter tag';
        container.appendChild(input);
    }
</script>

@endsection
