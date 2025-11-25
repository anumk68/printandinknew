@extends('admin.layouts.app')
@section('title', 'View Blogs')
@section('admin-section')

<main>
    <div class="head-title">
        <div class="left w-100c">
            <div class="display-flex-c">
                <h1>Blogs</h1>
                <h2>
                    <a href="{{ route('admin.blog.create') }}">
                        <button class="btn-primary">Add Blog</button>
                    </a>
                </h2>
            </div>
            <ul class="breadcrumb">
                <li><a href="#">Blogs</a></li>
                <li><i class='bx bx-chevron-right'></i></li>
                <li><a class="active" href="#">View</a></li>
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
                <h3>All Blogs</h3>
            </div>

            <table id="blogsTable w-100c">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Image</th>
                        <th>Title</th>
                        <th>Categories</th>
                        <th>Tags</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($blogs as $blog)
                        <tr>
                            <td>{{ $blog->id }}</td>
                            <td>
                                <img src="{{ asset('public/' . $blog->image) }}" alt="Blog Image" class="width9090">
                            </td>
                            <td>{{ $blog->title }}</td>
                            <td>{{ implode(', ', (array) json_decode($blog->categories)) }}</td>
                            <td>{{ implode(', ', (array) json_decode($blog->tags)) }}</td>
                            <td>
                                <a href="{{ route('admin.blog.edit', $blog->id) }}">
                                    <button class="edit-btn">Edit</button>
                                </a>
                                <form action="{{ route('admin.blog.delete', $blog->id) }}" method="post" style="display:inline-block;"
                                      onsubmit="return confirm('Are you sure you want to delete this blog?')">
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

{{-- jQuery + DataTables --}}
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="{{ asset('public/js/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('public/js/dataTables.bootstrap5.min.js') }}"></script>

<script>
    $(document).ready(function() {
        $('#blogsTable').DataTable({
            responsive: true,
            pageLength: 10,
            ordering: true,
            searching: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Search blogs..."
            }
        });
    });
</script>
