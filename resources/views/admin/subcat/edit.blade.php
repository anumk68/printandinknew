@extends('admin.layouts.app')
@section('title', 'Add Sub Category')
@section('admin-section')


    <div class="container">
        <div class="header">
            <h1>Add Sub Category</h1>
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

        <form action="{{ route('admin.subcat.update', $subcat->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3">
                <label class="form-label">Category</label>
                <select name="cat_id" id="" class="form-control">
                    <option value="" disabled selected>Select category</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" {{ $subcat->cat_id == $category->id ? 'selected' : '' }}>{{ $category->category }}</option>
                        @endforeach
                </select>
                @error('category')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>
             <div class="mb-3">
                <label class="form-label">Sub Category</label>
                <input type="text" name="sub_category" class="form-control" id="" value="{{ old('sub_category', $subcat->sub_category) }}">
             </div>

            <button type="submit" class="btn btn-primary">Add Sub Category</button>
        </form>
    </div>

@endsection
