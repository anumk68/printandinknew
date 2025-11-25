@extends('layout.app')

@section('section')
    <div class="container p-5cu my-4">
        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="row align-items-center">

            <!-- Login form -->
            <div class="col-md-6 col-12">
                <div class="login-form-section">
                    <h4>Login</h4>

                    @if ($errors->any())
                        @foreach ($errors->all() as $error)
                        @endforeach
                    @endif
                    <form action="{{ route('user.signin') }}" method="post">
                        @csrf
                        <label for="" class="form-label mt-2">Username or email address<span
                                class="red-star">*</span></label>
                        <input type="text" class="form-control padding-10" name="user_name_email" id="">
                        @error('user_name_email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <label for="" class="form-label mt-3">Password<span class="red-star">*</span></label>
                        <input type="password" class="form-control padding-10" name="password" id="">
                        @error('password')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <div class="my-4">
                            <input type="checkbox" name="remember" id="">
                            <label for="" class="form-label">Remember me</label>
                            <label for="" class="form-label text-red-custom">
                                <a href="{{ url('/forget-password') }}">Lost your password?</a>
                            </label>
                        </div>
                        <div class="flex_register_login">
                            <div class="submit-btn-div"><button class="btn-custom-red btn py-2 px-3 text-light">
                                    <i class="fa fa-sign-out"></i>Log in</button></div>
                            
                        </div>
                    </form>
                </div>
            </div>




            <div class="col-md-6 col-12">
                <!-- Register form  -->
                <div class="register-form-section mt-5" id="register">
                    <h4>Register</h4>
                    <form action="{{ route('user.register') }}" method="post">
                        @csrf
                        <label for="" class="form-label mt-2">Email address<span class="red-star">*</span></label>
                        <input type="text" class="form-control padding-10" name="email" id="">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <label for="" class="text-secondary-custom"><small>A password will be sent to your email
                                address.</small></label>

                        <div class="submit-btn-div"><button class="btn-custom-red btn py-2 px-3 text-light">
                                <i class="fa-solid fa-user"></i> Register</button></div>
                    </form>
                </div>

             
            </div>
        </div>
    </div>
@endsection



