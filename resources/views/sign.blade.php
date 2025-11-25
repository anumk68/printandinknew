@extends('layout.app')

@section('section')
    <div class="sign-model-div">
        <div class="card-sign-design">
            <div class="sign-switch-btn">
                <button id="sign-form" class="active-switch"><i class="fa-solid fa-unlock"></i> Sign in</button>
                <button id="register-form"><i class="fa-solid fa-user"></i> Sign5 up</button>
            </div>
            <div class="div-login">
                <form action="" method="post">
                    <label for="" class="form-label mt-2">Username or email address<span
                            class="red-star">*</span></label>
                    <input type="text" class="form-control padding-85" name="" id="" required>
                    <label for="" class="form-label mt-2">Password<span class="red-star">*</span></label>
                    <input type="password" class="form-control padding-85" name="" id="" required>

                    <div class="my-3">
                        <input type="checkbox" name="" id="">
                        <label for="" class="form-label">Remember me</label>
                        <label for="" class="form-label text-red-custom">Lost your password?</label>
                    </div>
                    <div class="submit-btn-div bt-1">
                        <button class="btn-custom-red btn py-2 px-3 text-light w-100">
                            Login</button>
                    </div>

                </form>
            </div>

            <div class="div-register">
                <form action="" method="post">
                    <label for="" class="form-label mt-2">Email address<span class="red-star">*</span></label>
                    <input type="text" class="form-control padding-85" name="" id="">

                    <label for="" class="text-secondary-custom mt-2"><small>A password will be sent to your email
                            address.</small></label>

                    <div class="submit-btn-div"><button class="btn-custom-red btn py-2 px-3 text-light">
                            <i class="fa-solid fa-user"></i> Register</button></div>
                </form>
            </div>
        </div>
    </div>
@endsection
