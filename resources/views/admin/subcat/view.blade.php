@extends('admin.layouts.app')
@section('title', 'View Sub category')
@section('admin-section')

    <div class="container">
        <div class="header">
            <h1>View Sub Category</h1>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form method="GET" action="{{ route('admin.subcat.view') }}" class="mb-3">
            <div class="row">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Search by Category or Subcategory"
                        value="{{ request('search') }}">
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
                <div class="col-md-2">
                    <a href="{{ route('admin.subcat.view') }}" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
        <table class="product-view-table table table-responsive">
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Sub Category</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($subcat as $sub)
                    <tr>
                        <td>{{ $sub->id }}</td>
                        <td>{{ $sub->category->category }}</td>
                        <td>{{ $sub->sub_category }}</td>
                        <td>
                            <a href="{{ route('admin.subcat.edit', $sub->id) }}">
                                <button class="btn btn-primary">Edit</button>
                            </a>
                        </td>
                        <td>
                            <form action="{{ route('admin.subcat.delete', $sub->id) }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>


@endsection
