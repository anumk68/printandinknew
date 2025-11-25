@extends('admin.layouts.app')
@section('title', 'View Products')
@section('admin-section')
    <main>
        <div class="head-title">
            <div class="left w-100c">
                <div class="display-flex-c">
                    <h1>Category </h1>
                    <h2><a href="{{ url('/admin/category/create') }}"><button class="btn-primary">Add Category</button></a></h2>
                </div>
                <ul class="breadcrumb">
                    <li> <a href="#">Category</a> </li>
                    <li><i class='bx bx-chevron-right'></i></li>
                    <li> <a class="active" href="#">View</a> </li>
                </ul>
            </div>
        </div>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-data">
            <div class="order">
                <div class="head">
                    <h3>Category</h3>
                   
                </div>
                <table id="productsTable">
                    <thead>
                       <tr>
                    <th>ID</th>
                    <th>Category</th>
                    <th>Edit</th>
                    <th>Delete</th>
                </tr>
                    </thead>
                    <tbody>
                         @foreach ($category as $cat)
                    <tr>
                        <td>{{ $cat->id }}</td>
                        <td>{{ $cat->category }}</td>
                        <td>
                            <a href="{{ route('admin.category.edit', $cat->id) }}">
                                <button class="edit-btn">Edit</button>
                            </a>
                        </td>
                        <td>
                            <form action="{{ route('admin.category.delete', $cat->id) }}" method="post">
                                @csrf
                                <button type="submit" class="delete-btn">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
