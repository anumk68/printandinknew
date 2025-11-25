@extends('admin.layouts.app')
@section('title', 'Edit product')
@section('admin-section')

<main>
    <div class="head-title">
        <div class="left">
            <h1>Edit Product</h1>
            <ul class="breadcrumb">
                <li><a href="#">Products</a></li>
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
        <form action="{{ route('admin.products.update', $products->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <input type="hidden" name="page" value="{{ request()->get('page', 1) }}">

            <div class="form-group">
                <label class="form-label">Title:</label>
                <input type="text" name="title" class="form-input2" value="{{ $products->title }}" required>
                @error('title') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Description:</label>
                <textarea name="desc" class="form-input2" required>{{ $products->desc }}</textarea>
                @error('desc') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Image:</label>
                <input type="file" name="images[]" class="form-input2" multiple>
                @error('image') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Existing Images:</label>
                <div class="image-preview">
                    @foreach ($products->images as $image)
                        <div class="img-box">
                            <img src="{{ asset('public/' . $image->file_path) }}" alt="Image">
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Quantity:</label>
                    <input type="number" name="qty" class="form-input2" value="{{ $products->qty }}" required>
                    @error('qty') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Price:</label>
                    <input type="number" step="0.01" name="price" class="form-input2" value="{{ $products->price }}" required>
                    @error('price') <p class="text-danger">{{ $message }}</p> @enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Make:</label>
                    <input type="text" name="size" class="form-input2" value="{{ $products->size }}" required>
                    @error('size') <p class="text-danger">{{ $message }}</p> @enderror
                </div>
            </div>

            <div class="form-group">
                <label class="form-label">Category:</label>
                <select name="category[]" class="form-input2 select-multiple" multiple required>
                    @php
                        $productCategoryIds = $products->categories->pluck('id')->toArray();
                    @endphp
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ in_array($cat->id, $productCategoryIds) ? 'selected' : '' }}>
                            {{ $cat->category }}
                        </option>
                    @endforeach
                </select>
                @error('category') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <div class="form-group">
                <label class="form-label">Additional Info:</label>
                <textarea name="additional_info" class="form-input2">{{ $products->additional_info }}</textarea>
                @error('additional_info') <p class="text-danger">{{ $message }}</p> @enderror
            </div>

            <button type="submit" class="btn-primary">Update Product</button>
        </form>
    </div>
</main>

@endsection
