@extends('admin.layouts.app')
@section('title', 'Admin | Blogs Comment')
@section('admin-section')


    <div class="header">
        <h1>Blogs Comment</h1>
    </div>
       @if (session('success'))
            <div class="alert alert-success mb-2">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger mb-2">{{ session('error') }}</div>
        @endif
    <table class="table table-stripped">
        <thead>
            <tr>
                <th>Sr</th>
                <th>Blog</th>
                <th>Name</th>
                <th>Email</th>
                <th>Comment</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
            @php
                $id = 1;
            @endphp
            @foreach ($comments as $comment)
                <tr>
                    <td>{{ $id++ }}</td>
                    <td>{{ $comment->blog_id }}</td>
                    <td>{{ $comment->name }}</td>
                    <td>{{ $comment->email }}</td>
                    <td>{{ $comment->comment }}</td>
                    <td>
                        <form action="{{ route('admin.comment.approve', $comment->id) }}" method="post">
                            @csrf
                            <button type="submit" class="btn btn-success">Approved</button>
                        </form>
                        <form action="{{ route('admin.comment.reject', $comment->id) }}" method="post">
                            @csrf
                            <button type="submit" class="btn btn-danger">Rejected</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
