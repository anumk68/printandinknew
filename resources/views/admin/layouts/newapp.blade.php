<!doctype html>
<html lang="en">

<head>
    <title>@yield('title', 'admin panel')</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="{{ asset('public/css/admin/login.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/admin/dashboard.css') }}">
    <link rel="stylesheet" href="{{asset('public/css/dataTables.bootstrap5.min.css')}}">

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
</head>

<body>
    {{-- <div class="row">

    </div> --}}
    <div class="sidebar">
        <h2>Admin Panel</h2>
        <a href="{{ url('/admin/dashboard') }}" class="menu-item">Dashboard</a>
        <a href="{{ url('/admin/password') }}" class="menu-item">Admin Password</a>

        <!-- Users -->
        <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Users ▾</a>
            <ul class="submenu">
                <li><a href="{{ route('admin.users.view') }}">View Users</a></li>
            </ul>
        </div>

        <!-- Orders -->
        <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Orders ▾</a>
            <ul class="submenu">
                <li><a href="{{ route('admin.orders.view') }}">All Orders</a></li>
                {{-- <li><a href="{{url('/admin/orders/pending')}}">Pending Orders</a></li> --}}
            </ul>
        </div>

        <!-- Products -->
        <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Products ▾</a>
            <ul class="submenu">
                <li><a href="{{url('/admin/products/view')}}">View Products</a></li>
                <li><a href="{{url('/admin/products/create')}}">Add Product</a></li>
            </ul>
        </div>
         <!-- coupons -->
        <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Coupons ▾</a>
            <ul class="submenu">
                <li><a href="{{url('/admin/coupon/create')}}">Create Coupon</a></li>
                <li><a href="{{url('/admin/coupon/view')}}">View Coupons</a></li>
            </ul>
        </div>
        <!-- category -->
        <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Categories ▾</a>
            <ul class="submenu">
                <li><a href="{{ url('/admin/category/view') }}">View Categories</a></li>
                <li><a href="{{ url('/admin/category/create') }}">Add category</a></li>
            </ul>
        </div>

        {{-- sub cateory --}}
         {{-- <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Sub Categories ▾</a>
            <ul class="submenu">
                <li><a href="{{ route('admin.subcat.view') }}">View Sub Categories</a></li>
                <li><a href="{{ url('/admin/subcat/create') }}">Add Sub category</a></li>
            </ul>
        </div> --}}

        <!-- Reports -->
        {{-- <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Reports ▾</a>
            <ul class="submenu">
                <li><a href="/admin/reports/sales">Sales Report</a></li>
                <li><a href="/admin/reports/users">User Report</a></li>
            </ul>
        </div> --}}
        {{-- reviews --}}
        <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Products Reviews ▾</a>
            <ul class="submenu">
                <li><a href="{{ route('admin.review.index') }}">Pending review</a></li>
                <li><a href="{{ route('admin.review.approved') }}">Approved review</a></li>
                <li><a href="{{ route('admin.review.rejected') }}">Rejected review</a></li>
            </ul>
        </div>
         <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Blogs ▾</a>
            <ul class="submenu">
                <li><a href="{{ route('admin.blog.create') }}">Create</a></li>
                <li><a href="{{ route('admin.blog.view') }}">View</a></li>
                {{-- <li><a href="{{ route('admin.blogs.rejected') }}">Rejected</a></li> --}}
            </ul>
        </div>
          <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Blogs Comments ▾</a>
            <ul class="submenu">
                <li><a href="{{ route('admin.comment.index') }}">Index</a></li>
                <li><a href="{{ route('admin.comment.approved') }}">Approved</a></li>
                <li><a href="{{ route('admin.comment.rejected') }}">Rejected</a></li>
            </ul>
        </div>

        {{-- Contact us query --}}
        <div class="menu-item">
            <a href="javascript:void(0)" class="toggle-submenu">Contact Us Query ▾</a>
            <ul class="submenu">
                <li><a href="{{ route('admin.contact.index') }}">Pending Query</a></li>
                <li><a href="{{ route('admin.contact.approved') }}">Approved Query</a></li>
                <li><a href="{{ route('admin.contact.rejected') }}">Rejected Query</a></li>
            </ul>
        </div>

        {{-- <a href="#">Settings</a> --}}

        <form action="{{ route('logout.admin') }}" method="post">
            @csrf
            <button class="logout-btn-style">Logout</button>
        </form>
    </div>


    <div class="main">
        @yield('admin-section')
    </div>
    <!-- Bootstrap JavaScript Libraries -->
    @include('admin.layouts.footer')
    @include('admin.layouts.script')
</body>

</html>
