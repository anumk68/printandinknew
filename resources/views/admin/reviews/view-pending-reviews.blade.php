@extends('admin.layouts.app')
@section('title', 'Admin Dashboard')
@section('admin-section')


    <div class="header">
        <h1>Reviews</h1>
    </div>
    <table class="table table-stripped">
        <thead>
            <tr>
                <th>Sr</th>
                <th>Product Title</th>
                <th>Rating</th>
                <th>Review</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @php
                $id = 1;
            @endphp
            @foreach ($reviews as $review)
                @if ($review->status == 'Pending')
                    <tr>
                        <td>{{ $id++ }}</td>
                        <td>{{ $review->product->title }}</td>
                        <td>{{ $review->rating }}</td>
                        <td>{{ $review->review }}</td>
                        <td>{{ $review->user->user_name }}</td>
                        <td>
                            <form action="{{ route('admin.review.approve', $review->id) }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-success">Approve</button>
                            </form>
                            <form action="{{ route('admin.review.reject', $review->id) }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-danger">Reject</button>
                            </form>
                        </td>
                    </tr>
                @endif
            @endforeach

        </tbody>
    </table>



@endsection
