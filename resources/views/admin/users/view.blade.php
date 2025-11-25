@extends('admin.layouts.app')
@section('title', 'View All Users')
@section('admin-section')
    <main>
        <div class="head-title">
            <div class="left">
                <h1>Users</h1>
                <ul class="breadcrumb">
                    <li> <a href="#">Users</a> </li>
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
                    <h3>Recent Orders</h3> <i class='bx bx-search'></i> <i class='bx bx-filter'></i>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Name</th>
                            <th>User Name</th>
                            <th>Email</th>
                            <th>Profile Picture</th>
                        </tr>
                    </thead>
                    <tbody>
                        @php
                            $index = 1;

                        @endphp
                        @foreach ($allusers as $users)
                            <tr>
                                <td>{{ $index++ }}</td>
                                <td>{{ $users->first_name }} {{ $users->last_name }}</td>
                                <td>{{ $users->user_name }}</td>
                                <td>
                                    {{ $users->email }}
                                </td>
                                <td>
                                    <div class="user-img-div">
                                        <img src="{{ asset('public/uploads/' . $users->profile_picture) }}" alt="">
                                    </div>
                                </td>
                            </tr>
                        @endforeach

                    </tbody>
                </table>
                <div class="mt-4 pagination-bootstrap-five">
                    {{ $allusers->links('pagination::bootstrap-5') }}
                </div>
            </div>
        </div>

    </main>


@endsection
