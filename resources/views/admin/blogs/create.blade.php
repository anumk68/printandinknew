@extends('admin.layouts.app')
@section('title', 'Add Blog')
@section('admin-section')

<main>
    <div class="head-title">
        <div class="left">
            <h1>Add Blog</h1>
            <ul class="breadcrumb">
                <li><a href="#">Blogs</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">Add</a></li>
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
        <form action="{{ route('admin.blog.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <!-- Title -->
            <div class="form-group">
                <label class="form-label">Title:</label>
                <input type="text" name="title" class="form-input2" required>
                @error('title') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="form-row">
                <!-- Categories -->
                {{-- <div class="form-group">
                    <label class="form-label">Categories:</label>
                    <select name="categories[]" class="form-input2 select-multiple" multiple required>
                        <option value="Computer">Computer</option>
                        <option value="Computers">Computers</option>
                        <option value="Connectivity">Connectivity</option>
                        <option value="Lifestyle">Lifestyle</option>
                        <option value="Fashion">Fashion</option>
                        <option value="Technology">Technology</option>
                        <option value="News">News</option>
                        <option value="Nutrition">Nutrition</option>
                        <option value="Travel & Vacation">Travel & Vacation</option>
                        <option value="Uncategorized">Uncategorized</option>
                    </select>
                    @error('categories') <p class="text-danger">{{ $message }}</p> @enderror
                </div> --}}

                <!-- Tags -->
                <div class="form-group">
                    <label class="form-label">Tags:</label>
                    <div id="tag-container" class="mb-2c">
                        <input type="text" name="tags[]" class="form-input2" placeholder="Enter tag" />
                    </div>
                    <small class="text-warning">Type a tag and press Enter to add multiple tags</small>
                    <button type="button" class="edit-btn my-2" onclick="addTag()">+ Add Tag</button>
                    @error('tags') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
            </div>

            <!-- Image -->
            <div class="form-group">
                <label class="form-label">Image:</label>
                <input type="file" name="image" class="form-input2" required>
                @error('image') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <!-- Content -->
            <div class="form-group">
                <label class="form-label">Content:</label>
                <textarea name="content" id="content-editor" class="form-input2" rows="8"></textarea>
                @error('content') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-primary">Add Blog</button>
        </form>
    </div>
</main>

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
