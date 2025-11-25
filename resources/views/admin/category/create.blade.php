@extends('admin.layouts.app')
@section('title', 'Create New Coupon')
@section('admin-section')

<main>
    <div class="head-title">
        <div class="left">
            <h1>Category</h1>
            <ul class="breadcrumb">
                <li><a href="#">Category</a></li>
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
        <form action="{{ route('admin.category.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label">Category</label>
                <input type="text" name="category" class="form-input2" required>
                 @error('category')
                    <p class="text-danger">{{ $message }}</p>
                @enderror
            </div>

           <button type="submit" class="btn btn-primary">Add Category</button>
        </form>
    </div>
</main>

@endsection
