@extends('layout.app')

@section('section')
    <div class="container p-5cu mt-4">
        <div class="row">
           
            <div class="col-md-6 col-12">
                <div class="register-form-section">
                    <h4>Forget Password</h4>
                    <form action="{{ route('user.forget') }}" method="post">
                        @csrf
                        <label for="" class="form-label mt-2">Email address<span class="red-star">*</span></label>
                        <input type="text" class="form-control padding-10" name="email" id="">
                        @error('email')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                        <label for="" class="text-secondary-custom"><small>A password will be sent to your email
                                address.</small></label>

                        <div class="submit-btn-div"><button class="btn-custom-red btn py-2 px-3 text-light">
                                <i class="fa-solid fa-user"></i> Forget</button></div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
