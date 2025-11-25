@extends('admin.layouts.app')
@section('title', 'View Products')
@section('admin-section')
    <main>
        <div class="head-title">
            <div class="left w-100c">
                <div class="display-flex-c">
                    <h1>Products </h1>
                    <h2><a href="{{ url('/admin/products/create') }}"><button class="btn-primary">Add Product</button></a></h2>
                </div>
                <ul class="breadcrumb">
                    <li> <a href="#">Products</a> </li>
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
                    <h3>Products</h3>
                    {{-- <i class='bx bx-search'></i> <i class='bx bx-filter'></i> --}}
                </div>
                <table id="productsTable">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Images</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td>{{ $product->id }}</td>
                                <td>{{ $product->title }}</td>
                                <td>
                                    @foreach ($product->categories as $cat)
                                        {{ $cat->category }} - {{ $cat->sub_cat }}<br>
                                    @endforeach
                                </td>
                                <td>
                                    {{-- @foreach ($product->images as $image)
                                <img src="{{ asset('public/' . $image->file_path) }}" width="50" height="50"
                                    loading="lazy" />
                            @endforeach --}}
                                </td>
                                <td class="d-flex gap-2">
                                    <a href="{{ url('admin/products/edit/' . $product->id) }}?page={{ request()->get('page', 1) }}"
                                        class="edit-btn">Edit</a>
                                    <form action="{{ route('admin.products.delete', $product->id) }}" method="post"
                                        onsubmit="return confirm('Are you sure?')">
                                        @csrf
                                        <button class="delete-btn" type="submit">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center">No products found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
@endsection
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
    $(document).ready(function() {
        $('#productsTable').DataTable({
            pageLength: 10,
            lengthMenu: [5, 10, 25, 50, 100],
            ordering: true,
            searching: true,
            columnDefs: [{
                orderable: false,
                targets: [3, 4]
            }]
        });
    });
</script>
