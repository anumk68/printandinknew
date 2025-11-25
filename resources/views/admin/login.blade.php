<!doctype html>
<html lang="en">

<head>
    <title>@yield('title', 'admin login')</title>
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
        <h2>Login</h2>
         <form action="{{route('login.admin')}}" method="post" class="">
                        @csrf
        <div class="input">
            <div class="inputBox">
                <label>Username</label>
                <input type="text" name="username" placeholder="example@xyz.com">
            </div>
            <div class="inputBox">
                <label>Password</label>
                <input type="password" name="password" placeholder="······">
            </div>
            <div class="inputBox">
                <input type="submit"  value="Signin">
            </div>
        </div>
         </form>
        <p class="forget">Forgot Password? <a href="{{ route('admin.forgot.form') }}">Click Here</a></p>
    </div>

</body>

</html>
</header>
