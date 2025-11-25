@extends('admin.layouts.app')
@section('title', 'Admin Dashboard')
@section('admin-section')

    <main>
        <div class="head-title">
            <div class="left">
                <h1>Dashboard</h1>
                <ul class="breadcrumb">
                    <li> <a href="#">Dashboard</a> </li>
                    <li><i class='bx bx-chevron-right'></i></li>
                    <li> <a class="active" href="#">Home</a> </li>
                </ul>
            </div>
        </div>
        <ul class="box-info">
            <li> <i class='bx bxs-calendar-check'></i> <span class="text">
                    <h3>{{ $orders }}</h3>
                    <p>Total Orders</p>
                </span> </li>
            <li> <i class='bx bxs-group'></i> <span class="text">
                    <h3>{{ $allusers }}</h3>
                    <p>Total Users</p>
                </span> </li>
            <li> <i class='bx bx-support'></i> <span class="text">
                    <h3>{{ $contacts }}</h3>
                    <p>Contact Queries</p>
                </span> </li>
        </ul>
        <div class="table-data">
            <div class="order">
                <div class="head">
                    <h3>Recent Blogs</h3>
                    {{-- <i class='bx bx-search'></i> <i class='bx bx-filter'></i> --}}
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>Id</th>
                            <th>Image</th>
                            <th>Title</th>
                            <th>Categories</th>
                            <th>Tags</th>                            
                        </tr>
                    </thead>
                    <tbody>

                        @foreach ($recentBlogs as $recentBlog)                           
                        <tr>
                            <td>{{ $recentBlog->id }}</td>
                            <td>
                                <img src="{{ asset('public/' . $recentBlog->image) }}" alt="Blog Image" class="width9090">
                            </td>
                            <td>{{ $recentBlog->title }}</td>
                            <td>{{ implode(', ', (array) json_decode($recentBlog->categories)) }}</td>
                            <td>{{ implode(', ', (array) json_decode($recentBlog->tags)) }}</td>                            
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            {{-- <div class="todo">
                <div class="head">
                    <h3>Todos</h3> <i class='bx bx-plus icon'></i> <i class='bx bx-filter'></i>
                </div>
                <ul class="todo-list">
                    <li class="completed">
                        <p>Check Inventory</p> <i class='bx bx-dots-vertical-rounded'></i>
                    </li>
                    <li class="completed">
                        <p>Manage Delivery Team</p> <i class='bx bx-dots-vertical-rounded'></i>
                    </li>
                    <li class="not-completed">
                        <p>Contact Selma: Confirm Delivery</p> <i class='bx bx-dots-vertical-rounded'></i>
                    </li>
                    <li class="completed">
                        <p>Update Shop Catalogue</p> <i class='bx bx-dots-vertical-rounded'></i>
                    </li>
                    <li class="not-completed">
                        <p>Count Profit Analytics</p> <i class='bx bx-dots-vertical-rounded'></i>
                    </li>
                </ul>
            </div> --}}
        </div>
    </main> <!-- MAIN -->



@endsection
