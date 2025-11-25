<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0"> <!-- Boxicons -->
    <link href='https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css' rel='stylesheet'>
    <link href='https://unpkg.com/boxicons@2.1.4/dist/boxicons.js' rel='stylesheet'> <!-- My CSS -->
    <link rel="stylesheet" href="{{ asset('public/css/admin/style.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/admin/a.css') }}">

    <title>@yield('title', 'Admin Panel | Dashboard')</title>
</head>

<body> <!-- SIDEBAR -->
    <section id="sidebar"> <a href="#" class="brand"> <i class='bx bxs-smile bx-lg'></i> <span
                class="text">AdminHub</span> </a>
        <ul class="side-menu top">

            <li class="{{ request()->is('admin/dashboard') ? 'active' : '' }}">
                <a href="{{ url('/admin/dashboard') }}">
                    <i class='bx bxs-dashboard bx-sm'></i> <span class="text">Dashboard</span>
                </a>
            </li>

            <li class="{{ request()->is('admin/allusers/view') ? 'active' : '' }}">
                <a href="{{ url('admin/allusers/view') }}">
                    <i class='bx bxs-user bx-sm'></i> <span class="text">Users</span>
                </a>
            </li>

            <li class="{{ request()->is('admin/order/view') ? 'active' : '' }}">
                <a href="{{ url('admin/order/view') }}">
                    <i class='bx bxs-cart bx-sm'></i> <span class="text">Orders</span>
                </a>
            </li>

            <li class="{{ request()->is('admin/products*') ? 'active' : '' }}">
                <a href="{{ url('/admin/products/view') }}">
                    <i class='bx bxs-package bx-sm'></i> <span class="text">Products</span>
                </a>
            </li>

            <li class="{{ request()->is('admin/coupon/view') ? 'active' : '' }}">
                <a href="{{ url('/admin/coupon/view') }}">
                    <i class='bx bxs-discount bx-sm'></i> <span class="text">Coupons</span>
                </a>
            </li>

            <li class="{{ request()->is('admin/category/view') ? 'active' : '' }}">
                <a href="{{ url('/admin/category/view') }}">
                    <i class='bx bxs-category bx-sm'></i> <span class="text">Category</span>
                </a>
            </li>

            <li class="{{ request()->is('admin/blog/view') ? 'active' : '' }}">
                <a href="{{ url('admin/blog/view') }}">
                    <i class='bx bxs-news bx-sm'></i> <span class="text">Blogs</span>
                </a>
            </li>

            <li class="{{ request()->is('admin/contact/index') ? 'active' : '' }}">
                <a href="{{ url('admin/contact/index') }}">
                    <i class='bx bxs-message-dots bx-sm'></i> <span class="text">Contact Us Query</span>
                </a>
            </li>


        </ul>
        <ul class="side-menu bottom">

            <li>
                <a href="#" class="logout"
                    onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                    <i class='bx bx-power-off bx-sm bx-burst-hover'></i>
                    <span class="text">Logout</span>
                </a>

                <form id="logout-form" action="{{ route('logout.admin') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </li>

        </ul>
    </section> <!-- SIDEBAR --> <!-- CONTENT -->
    <section id="content"> <!-- NAVBAR -->
        <nav> <i class='bx bx-menu bx-sm'></i> <a href="#" class="nav-link">Categories</a>
            {{-- <form action="#">
                <div class="form-input"> <input type="search" placeholder="Search..."> <button type="submit"
                        class="search-btn"><i class='bx bx-search'></i></button> </div> --}}
            {{-- </form> <input type="checkbox" class="checkbox" id="switch-mode" hidden /> <label class="swith-lm"
                for="switch-mode"> <i class="bx bxs-moon"></i> <i class="bx bx-sun"></i>
                <div class="ball"></div>
            </label>  --}}
            <!-- Notification Bell --> 
            {{-- <a href="#" class="notification" id="notificationIcon"> <i
                    class='bx bxs-bell bx-tada-hover'></i> <span class="num">8</span> </a> --}}
            {{-- <div class="notification-menu" id="notificationMenu">
                <ul>
                    <li>New message from John</li>
                    <li>Your order has been shipped</li>
                    <li>New comment on your post</li>
                    <li>Update available for your app</li>
                    <li>Reminder: Meeting at 3PM</li>
                </ul>
            </div>  --}}
            <!-- Profile Menu --> 
            {{-- <a href="#" class="profile" id="profileIcon"> <img
                    src="https://placehold.co/600x400/png" alt="Profile"> </a> --}}
            {{-- <div class="profile-menu" id="profileMenu">
                <ul>
                    <li><a href="#">My Profile</a></li>
                    <li><a href="#">Settings</a></li>
                    <li><a href="#">Log Out</a></li>
                </ul>
            </div> --}}
        </nav> <!-- NAVBAR --> <!-- MAIN -->


        <div class="main">
            @yield('admin-section')
        </div>
        <!-- Bootstrap JavaScript Libraries -->
        @include('admin.layouts.footer')
        @include('admin.layouts.script')



    </section> <!-- CONTENT --> {{-- <script src="script.js"></script> --}}
    <script src="{{ asset('public/js/admin-dash.js') }}"></script>
</body>

</html>
