<!doctype html>
<html lang="en">

<head>
    <title>@yield('title', 'Print & Ink Online Printing Solutions')</title>

    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />

    <meta name="description" content="@yield('meta_description', 'Default description for your website')" />
    <meta name="robots" content="index, follow" />
    <link rel="icon" type="image/png" href="{{ asset('public/logo/Febicon.png') }}">

    <meta name="google-site-verification" content="kwcI4hlOI09FyBkRbiM4UOcmv-OFsj9TWrgItuqkUI8" />

    <meta name="msvalidate.01" content="AEF52FAEBDCCED7AD2EA7B607FE7F359" />

    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-5WXSV92N5L"></script>
    <script>
        window.dataLayer = window.dataLayer || [];

        function gtag() {
            dataLayer.push(arguments);
        }
        gtag('js', new Date());

        gtag('config', 'G-5WXSV92N5L');
    </script>


    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
    <link rel="stylesheet" href="{{ asset('public/css/header.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/index.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/contact.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/single-blog.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/sign.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/user_account.css') }}">
    <link rel="stylesheet" href="{{ asset('public/css/new-css.css') }}">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.9.0/css/all.min.css">
    </link>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css"
        integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
    {{-- desktop view only --}}
    <header class="desktop_view_only">
        {{-- Top Bar --}}
        <div class="top-nav-strip">
            <div class="display-flex container py-2">
                <div class="d-flex align-item-center">
                    {{-- <div class="dropdown right-border-1">
                        <button type="button" class="custom-btn-ui dropdown-toggle color-light-white"
                            data-bs-toggle="dropdown">
                            EN-CA / $
                        </button>

                        <ul class="dropdown-menu">
                            <li>
                                <form action method="post">
                                    <select name id>
                                        <option value>$ GBP</option>
                                    </select>
                                </form>
                            </li>
                            <li><a class="dropdown-item" href="#">EN-CA</a></li>

                        </ul>

                    </div> --}}

                    <div class="text-light">
                        Available 24/7 at
                        <span class="text-light">contact@printandink.online</span>
                    </div>
                </div>
                <div class="d-flex">
                    <div class="">
                        <a href="{{ url('wishlist') }}">
                            <i class="fa-regular fa-heart text-danger"></i>
                            Wishlist</a>
                    </div>
                    {{-- <div><i class="fa-solid fa-arrows-rotate text-danger"></i>
                        Compare</div> --}}
                </div>
            </div>
        </div>

        {{-- Main Header --}}
        <div class="box-shadow-add box-shadow-add-inner">
            <nav class="navbar navbar-expand-lg sticky-top">
                <div class="container">
                    <!-- Logo -->
                    <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center">
                        <div class="bg-white p-0 rounded me-2 web-icon-logo">
                            <img src="{{ asset('public/logo/inkshop-logo.png') }}" alt="">
                        </div>
                    </a>

                    <!-- Mobile Toggle -->
                    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                        <span class="navbar-toggler-icon"></span>
                    </button>

                    <!-- Menu -->
                    <div class="collapse navbar-collapse" id="navbarNav">
                        <ul class="navbar-nav mx-auto mb-2 mb-lg-0">
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('index') ? 'active-menu' : '' }}"
                                    href="{{ route('index') }}">
                                    <i class="bi bi-house-door"></i> Home
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('about.us') ? 'active-menu' : '' }}"
                                    href="{{ route('about.us') }}">
                                    <i class="bi bi-box"></i> About Us
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('shop.filter') ? 'active-menu' : '' }}"
                                    href="{{ route('shop.filter') }}">
                                    <i class="bi bi-printer"></i> Shop
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2 {{ request()->get('search') === 'printers' ? 'active-menu' : '' }}"
                                    href="{{ route('wifi.filter', ['search' => 'printers']) }}">
                                    <i class="bi bi-printer"></i>
                                    <span>Printers</span>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a class="nav-link d-flex align-items-center gap-2 {{ request()->get('search') === 'laser-printers' ? 'active-menu' : '' }}"
                                    href="{{ route('wifi.filter', ['search' => 'laser-printers']) }}">
                                    <i class="bi bi-printer"></i>
                                    <span>Laser Printers</span>
                                </a>
                            </li>


                            <li class="nav-item dropdown-custom">
                                <a class="nav-link d-flex align-items-center gap-2 
                                     {{ request()->get('search') === 'wifi-printers' ? 'active-menu' : '' }}"
                                    href="{{ route('wifi.filter', ['search' => 'wifi-printers']) }}">
                                    <i class="bi bi-printer"></i>
                                    <span>Wireless Printers</span> <i class="fa-solid fa-angle-down"></i>
                                </a>

                                <!-- Dropdown Menu -->
                                <ul class="dropdown-menu-custom">
                                    <li><a class="{{ request()->get('search') === 'hp-printers' ? 'active-menu' : '' }}"
                                            href="{{ route('wifi.filter', ['search' => 'hp-printers']) }}">HP
                                            Printers</a></li>
                                    <li><a class="{{ request()->get('search') === 'epson-printers' ? 'active-menu' : '' }}"
                                            href="{{ route('wifi.filter', ['search' => 'epson-printers']) }}">Epson
                                            Printers</a></li>
                                    <li><a class="{{ request()->get('search') === 'canon-printers' ? 'active-menu' : '' }}"
                                            href="{{ route('wifi.filter', ['search' => 'canon-printers']) }}">Canon
                                            Printers</a></li>
                                    <li><a class="{{ request()->get('search') === 'brother-printers' ? 'active-menu' : '' }}"
                                            href="{{ route('wifi.filter', ['search' => 'brother-printers']) }}">Brother
                                            Printers</a></li>
                                </ul>
                            </li>


                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('contact') ? 'active-menu' : '' }}"
                                    href="{{ route('contact') }}">
                                    <i class="bi bi-lightning"></i> Contact
                                </a>
                            </li>
                        </ul>

                        {{-- <div class="main_search_bar">
                            <form action="{{ route('shop.filter') }}" method="GET" class="mb-0">
                                <div class="input-group">
                                    <input type="search" name="search" placeholder="Search for products"
                                        value="{{ request('query') }}"
                                        class="form-control padding-custom border-cust">

                                    <button type="submit" class="search-btn-style btn-style"><i
                                            class="fa fa-search"></i></button>
                                </div>
                            </form>
                        </div> --}}
                        <!-- Right side buttons -->
                        <div class="d-flex align-items-center justify-space-between">
                            {{-- User Account --}}
                            <div class="d-flex align-items-center user-acc py-3 position-relative-cu0">
                                @auth
                                    <span class="user-icon-bg me-2">
                                        <i class="fa-solid fa-user"></i>
                                    </span>
                                @else
                                    {{-- <span class="user-icon-bg signModel me-2"> --}}
                                    <a href="{{ url('/login') }}">
                                        <span class="user-icon-bg me-2">
                                            <i class="fa-solid fa-user"></i>
                                        </span>
                                    </a>
                                @endauth

                                @auth
                                    <div class="cart-menu-cust0">
                                        <ul class="">
                                            <li><a class="dropdown-item" href="{{ url('/my-account/dashboard') }}"><i
                                                        class="fa-solid fa-house"></i> Dashboard</a></li>
                                            <li><a class="dropdown-item" href="{{ url('/my-account/wishlist') }}">
                                                    <i class="fa-solid fa-heart"></i>
                                                    Wishlist </a></li>
                                            <li><a class="dropdown-item" href="{{ url('/my-account/orders') }}"><i
                                                        class="fa-solid fa-bag-shopping"></i> Orders</a></li>
                                            <li><a class="dropdown-item" href="{{ url('/my-account/downloads') }}">
                                                    <i class="fa-solid fa-cloud-arrow-down"></i> Downloads</a></li>
                                            <li><a class="dropdown-item" href="{{ url('/my-account/edit-address') }}">
                                                    <i class="fa-solid fa-location-dot"></i> Addresses</a></li>
                                            <li><a class="dropdown-item" href="{{ url('/my-account/edit-account') }}"><i
                                                        class="fa-solid fa-user"></i> Account details</a></li>
                                            <hr class="m-2">
                                            <li class="px-3">
                                                <form action="{{ route('user.signout') }}" method="post">
                                                    @csrf
                                                    <button type="submit" class="btn btn-danger"><i
                                                            class="fa fa-sign-out rotate-180deg"></i>
                                                        Logout</button>
                                                </form>
                                            </li>
                                        </ul>

                                    </div>
                                @else
                                    <div class="sign-model-div">
                                        <div class="card-sign-design">
                                            <div class="sign-switch-btn">
                                                <button id="sign-form" class="active-switch"><i
                                                        class="fa-solid fa-unlock"></i> Sign in</button>
                                                <button id="register-form"><i class="fa-solid fa-user"></i> Sign
                                                    up</button>
                                                <button class="text-end float-end" id="closeModel"><i
                                                        class="fa-solid fa-xmark"></i></button>

                                            </div>
                                            <div class="div-login">
                                                <form action="{{ route('user.signin') }}" method="post">
                                                    @csrf
                                                    <label for="" class="form-label mt-2">Username or
                                                        email address<span class="red-star">*</span></label>
                                                    <input type="text"
                                                        class="form-control padding-85 @error('user_name_email') is-invalid @enderror"
                                                        name="user_name_email" value="{{ old('user_name_email') }}"
                                                        required>
                                                    @error('user_name_email')
                                                        <p class="text-danger small">{{ $message }}</p>
                                                    @enderror
                                                    <label for="" class="form-label mt-2">Password<span
                                                            class="red-star">*</span></label>
                                                    <div class="input-group">
                                                        <input type="password"
                                                            class="form-control padding-85 @error('password') is-invalid @enderror"
                                                            name="password" id="password" required>
                                                        <button type="button" class="btn btn-outline-secondary"
                                                            id="togglePassword">
                                                            <i class="fa fa-eye-slash" id="togglePasswordIcon"></i>
                                                        </button>
                                                    </div>
                                                    @error('password')
                                                        <p class="text-danger small">{{ $message }}</p>
                                                    @enderror

                                                    <div class="my-3">
                                                        <input type="checkbox" name="remember" id=""
                                                            {{ old('remember') ? 'checked' : '' }}>
                                                        <label for="" class="form-label">Remember me</label>
                                                        <label for="" class="form-label text-red-custom">
                                                            <a href="{{ url('/forget-password') }}"> Lost your password?
                                                            </a>
                                                        </label>
                                                    </div>

                                                    <div class="submit-btn-div bt-1">
                                                        <button type="submit"
                                                            class="btn-custom-red btn py-2 px-3 text-light w-100">
                                                            Login</button>
                                                    </div>

                                                </form>
                                            </div>

                                            <div class="div-register">
                                                <form action="{{ route('user.register') }}" method="post">
                                                    @csrf
                                                    <label for="" class="form-label mt-2">Email
                                                        address<span class="red-star">*</span></label>
                                                    <input type="text"
                                                        class="form-control padding-85 @error('email') is-invalid @enderror"
                                                        name="email" id="">
                                                    @error('email')
                                                        <p class="text-danger small">{{ $message }}</p>
                                                    @enderror

                                                    <label for="" class="text-secondary-custom mt-2"><small>A
                                                            password will
                                                            be sent to your email
                                                            address.</small></label>

                                                    <div class="submit-btn-div"><button
                                                            class="btn-custom-red btn py-2 px-3 text-light">
                                                            <i class="fa-solid fa-user"></i> Register</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                @endauth

                            </div>




                            {{-- Shopping Cart --}}
                            <a href="{{ url('/cart') }}"
                                class="text-decoration-none text-white d-flex align-items-center shopping-cart-d py-3">
                                <div id="header-cart-wrapper">
                                    @include('cart.partials.header-cart')
                                </div>
                            </a>


                        </div>
                    </div>
                </div>
            </nav>
        </div>
    </header>

    {{-- mobile view --}}
    <header class="main-header mobile_view_only">

        <div class="header-main d-flex justify-content-between align-items-center py-3 px-4 shadow-sm">

            <div class="">
                <a href="{{ url('/') }}" class="text-decoration-none d-flex align-items-center">
                    <div class="bg-white p-0 rounded me-2 web-icon-logo">
                        <img src="{{ asset('public/logo/inkshop-logo.png') }}" alt="" width="75%">
                    </div>
                </a>
            </div>




            <nav class="nav d-1 d-lg-flex">
                <ul class="nav-list d-flex gap-4 mb-0">
                    <li><a class="nav-link" href="{{ route('index') }}">Home</a></li>
                    <li><a class="nav-link" href="{{ route('about.us') }}">About Us</a></li>
                    <li><a class="nav-link" href="{{ route('shop.filter') }}">Shop</a></li>
                    <li><a class="nav-link" href="{{ route('wifi.filter', ['search' => 'wifi-printers']) }}">Wireless
                            Printers</a></li>
                    <li><a class="nav-link" href="{{ route('contact') }}">Contact</a></li>
                </ul>
            </nav>
            {{-- <button class="btn btn-light d-lg-none">
                <a href="#" class="nav-link padd" id="searchToggle"><i class="fa fa-search"></i></a>
            </button> --}}


            <div class="d-flex align-items-center gap-1">

                <button class="btn btn-light d-lg-none menuToggle padd">
                    <i class="fa fa-bars"></i>
                </button>

                <div class="dropdown">
                    @auth
                        <button class="btn " data-bs-toggle="dropdown">
                            <i class="fa-regular fa-user"></i>
                        </button>
                    @else
                        <button class="btn ">
                            <a href="{{ url('login') }}">
                                <i class="fa-regular fa-user"></i>
                            </a>
                        </button>
                    @endauth
                    <ul class="dropdown-menu dropdown-menu-end min-w-300">
                        <li><a class="dropdown-item" href="{{ url('/my-account/dashboard') }}"><i
                                    class="fa-solid fa-house"></i> Dashboard</a></li>
                        <li><a class="dropdown-item" href="{{ url('/my-account/wishlist') }}">
                                <i class="fa-solid fa-heart"></i>
                                Wishlist </a></li>
                        {{-- <li><a class="dropdown-item" href="{{ url('/my-account/compare') }}">
                                <i class="fa-solid fa-code-compare"></i>
                                Compare</a></li> --}}
                        <li><a class="dropdown-item" href="{{ url('/my-account/orders') }}"><i
                                    class="fa-solid fa-bag-shopping"></i> Orders</a></li>
                        <li><a class="dropdown-item" href="{{ url('/my-account/downloads') }}">
                                <i class="fa-solid fa-cloud-arrow-down"></i> Downloads</a></li>
                        <li><a class="dropdown-item" href="{{ url('/my-account/edit-address') }}">
                                <i class="fa-solid fa-location-dot"></i> Addresses</a></li>
                        <li><a class="dropdown-item" href="{{ url('/my-account/edit-account') }}"><i
                                    class="fa-solid fa-user"></i> Account details</a></li>


                        <li>
                            <hr class="dropdown-divider">
                        </li>
                        <li class="px-3">
                            <form action="{{ route('user.signout') }}" method="post">
                                @csrf
                                <button type="submit" class="btn btn-danger"><i
                                        class="fa fa-sign-out rotate-180deg"></i>
                                    Logout</button>
                            </form>
                        </li>
                    </ul>
                </div>


                {{-- <div class="dropdown">
                   <a href="{{ url('/cart') }}">
                     <button class="btn position-relative" data-bs-toggle="dropdown">
                        <i class="fa fa-shopping-cart"></i>                       
                    </button>
                   </a> --}}
                {{-- <div class="dropdown-menu dropdown-menu-end min-w-300 p-3 text-center" style="width: 250px;">
                        <div class="row">
                            <div class="col-3">
                                <img src="https://m.media-amazon.com/images/I/41+SFgkegbL._SS768_.jpg" alt=""
                                    class="w-100">
                            </div>
                            <div class="col-9">
                                <p>Canon ink cartridges PG-545+ CLI-546 BK/C/M/Y (2 ink cartridges)
                                    multipack black +
                                    color 8ml + 9ml ORIGINAL for PIXMA…
                                    $33.67 × 1</p>
                            </div>
                        </div>

                        <div class="d-flex justify-space-between text-secondary bt-1 pt-3">

                            <span>Subtotal: <span class="text-primary">
                                    $33.67
                                </span></span>

                        </div>
                        <button class="btn-custom theme-bc-blue mt-3 w-100">Checkout</button>
                    </div> --}}
                {{-- </div> --}}
                <a href="{{ url('/cart') }}" class="text-decoration-none text-dark d-md-none d-block">
                    <div id="mobile-cart-wrapper">
                        @include('cart.partials.mobile-cart')
                    </div>
                </a>
            </div>
        </div>


        {{-- <div class="search-bar-container bg-light p-3 " id="searchBar">
            <form action="{{ route('shop.filter') }}" method="GET">
                <div class="input-group">

                    <input type="search" name="search" placeholder="Search for products"
                        value="{{ request('search') }}" class="form-control padding-custom border-cust">

                    <button type="submit" class="search-btn-style btn-style"><i class="fa fa-search"></i></button>
                </div>
            </form>
        </div> --}}


        <div class="mobile-menu bg-light p-3 d-lg-none" id="mobileMenu">
            <div class="menu-header d-flex justify-content-between align-items-center mb-3">
                <h5 class="mb-0">Menu</h5>
                <button class="btn btn-link text-dark p-0" id="closeToggle">Close ✕</button>
            </div>

            <div class="search-box mb-3">
                <form action="{{ route('shop.filter') }}" method="GET">
                    <div class="input-group">

                        <input type="search" name="search" placeholder="Search for products"
                            value="{{ request('search') }}" class="form-control padding-custom border-cust">

                        <button type="submit" class="search-btn-style btn-style"><i
                                class="fa fa-search"></i></button>
                    </div>
                </form>
            </div>

            <ul class="nav1 nav-tabs mb-3 d-flex">
                <li class="nav-item">
                    <a class="nav-link active" href="#" id="menu-tab">Menu</a>
                </li>
                {{-- <li class="nav-item">
                    <a class="nav-link" href="#" id="best-tab">Best Products</a>
                </li> --}}
            </ul>


            <ul class="list-unstyled mb-3" id="menu-products">
                <li class="py-2 border-bottom">
                    <a class="text-dark text-decoration-none {{ request()->routeIs('index') ? 'active-menu' : '' }}"
                        href="{{ route('index') }}">Home</a>
                </li>

                <li class="py-2 border-bottom">
                    <a class="text-dark text-decoration-none {{ request()->routeIs('about.us') ? 'active-menu' : '' }}"
                        href="{{ route('about.us') }}">About Us</a>
                </li>

                <li class="py-2 border-bottom">
                    <a class="text-dark text-decoration-none {{ request()->routeIs('shop.filter') ? 'active-menu' : '' }}"
                        href="{{ route('shop.filter') }}">Shop</a>
                </li>

                <li class="py-2 border-bottom">
                    <a class="text-dark text-decoration-none {{ request()->get('search') == 'printers' ? 'active-menu' : '' }}"
                        href="{{ route('wifi.filter', ['search' => 'printers']) }}">Printers</a>
                </li>

                <li class="py-2 border-bottom">
                    <a class="text-dark text-decoration-none {{ request()->get('search') == 'laser-printers' ? 'active-menu' : '' }}"
                        href="{{ route('wifi.filter', ['search' => 'laser-printers']) }}">Laser Printers</a>
                </li>

                <li class="py-2 border-bottom">
                    <div class="d-flex justify-space-between">
                        <a class="text-dark text-decoration-none {{ request()->get('search') == 'wifi-printers' ? 'active-menu' : '' }}"
                            href="{{ route('wifi.filter', ['search' => 'wifi-printers']) }}">Wireless Printers</a>

                        <span class="hp-printer-menu">
                            <i class="fa-solid fa-angle-down arrow-icon"></i>
                        </span>
                    </div>

                    <!-- Dropdown Menu -->
                    <ul class="dropdown-menu-custom dropdown-menu-custom-div">
                        <li><a class="{{ request()->get('search') === 'hp-printers' ? 'active-menu' : '' }}"
                                href="{{ route('wifi.filter', ['search' => 'hp-printers']) }}">HP
                                Printers</a></li>
                        <li><a class="{{ request()->get('search') === 'epson-printers' ? 'active-menu' : '' }}"
                                href="{{ route('wifi.filter', ['search' => 'epson-printers']) }}">Epson
                                Printers</a></li>
                        <li><a class="{{ request()->get('search') === 'canon-printers' ? 'active-menu' : '' }}"
                                href="{{ route('wifi.filter', ['search' => 'canon-printers']) }}">Canon
                                Printers</a></li>
                        <li><a class="{{ request()->get('search') === 'brother-printers' ? 'active-menu' : '' }}"
                                href="{{ route('wifi.filter', ['search' => 'brother-printers']) }}">Brother
                                Printers</a></li>
                    </ul>

                </li>




                <li class="py-2 border-bottom">
                    <a class="text-dark text-decoration-none {{ request()->is('contact') ? 'active-menu' : '' }}"
                        href="{{ url('/contact') }}">Contact</a>
                </li>
            </ul>



            {{-- <ul class="list-unstyled mb-3 d-none" id="best-products">
                <li class="py-2 border-bottom">
                    <a href="#" class="text-dark text-decoration-none toggle-submenu">Printer Inks <span
                            class="float-end"><i class="fa-solid fa-angle-down"></i></span></a>
                    <ul class="submenu list-unstyled ps-3 d-none">
                        <li>Canon Printer Ink</li>
                        <li>Epson Original Ink</li>
                        <li>Hp Original Ink</li>
                    </ul>
                </li>
                <li class="py-2 border-bottom">
                    <a href="#" class="text-dark text-decoration-none toggle-submenu">Printer Papers <span
                            class="float-end"><i class="fa-solid fa-angle-down"></i></span></a>
                    <ul class="submenu list-unstyled ps-3 d-none">
                        <li>Amazon Basics</li>
                        <li>Hp Printer Papers</li>
                        <li>Xerox Basics</li>
                        <li>Prestige</li>
                        <li>NU Printing Papers</li>
                        <li>Nuco Printing Papers</li>
                    </ul>
                </li>
                <li class="py-2 border-bottom">
                    <a href="#" class="text-dark text-decoration-none toggle-submenu">Printers <span
                            class="float-end"><i class="fa-solid fa-angle-down"></i></span></a>
                    <ul class="submenu list-unstyled ps-3 d-none">
                        <li>Brother Printers</li>
                        <li>HP Printers</li>
                        <li>Epson Printers</li>
                        <li>Canon Printers</li>
                    </ul>
                </li>
            </ul> --}}

        </div>

    </header>
