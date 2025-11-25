<!doctype html>
<html lang="en">

<head>
    <title>@yield('title', 'admin forget password')</title>
    <!-- Required meta tags -->
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="stylesheet" href="{{ asset('public/css/admin/login.css') }}">

    <!-- Bootstrap CSS v5.2.1 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-T3c6CoIi6uLrA9TneNEoa7RxnatzjcDSCmG1MXxSR1GAsXEV/Dwwykc2MPK8M2HN" crossorigin="anonymous" />
</head>

<body>

  
    <div class="form">
        <h2>Forget Password</h2>
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

         <form action="{{ route('admin.forgot.send') }}" method="post" class="">
                        @csrf
        <div class="input">
            <div class="inputBox">
                <label>Valid Email</label>
                <input type="email" name="email" placeholder="example@xyz.com">
            </div>           
            <div class="inputBox">
                <input type="submit"  value="Send New Password">
            </div>
        </div>
         </form>
        <p class="forget"> <a href="{{ url('admin/login') }}">Back to Login</a></p>
    </div>

</body>

</html>
</header>
