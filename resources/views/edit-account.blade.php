@extends('layout.app')

@section('section')
    <div class="container-fluid top-banner-bg-style">
        <div class="container">
            <div class="row pt-3 pb-4">
                <div class="col-6">
                    <h3 class="h1">Addresses</h3>
                </div>
                <div class="col-6 align-content-center text-end">
                    <a href="{{ url('/') }}"><i class="fa-regular fa-house"></i> Home</a>
                   <a href="{{ url('/my-account/dashboard') }}"><i class="fa-solid fa-angle-right"></i> Dashboard</a>
                    <i class="fa-solid fa-angle-right"></i>
                    Addresses
                </div>
            </div>
        </div>
    </div>
    <div class="container p-5cu my-4">
        <div class="row">
            @include('layout.left-sb')

            <div class="col-md-8 col-12">
                @if (session('success'))
                    <div class="alert alert-success mt-4">{{ session('success') }}</div>
                @endif

                @if (session('error'))
                    <div class="alert alert-success mt-4">{{ session('error') }}</div>
                @endif
                <div class="d-flex justify-space-between">
                    <div class="dash-content-box3">
                        <div id="logo-change-pic-icon">
                            <img src="{{ $user_details->profile_picture ? asset('public/uploads/' . $user_details->profile_picture) : 'https://secure.gravatar.com/avatar/2e9b6479817d08234c375e8e2f45454e6a072b4f0e39988c4c7a44a5418f9422?s=180&d=retro&r=g' }}"
                                alt="user image">
                        </div>
                        <div class="px-3">
                            <form id="profile-form" action="{{ url('/upload-profile') }}" method="post"
                                enctype="multipart/form-data">
                                @csrf
                                <input type="file" name="profile_picture" id="profile-picture" style="display:none;">
                                @error('profile_picture')
                                    <div class="text-danger">{{ $message }}</div>
                                @enderror
                                <button type="button" id="change-profile-picture-btn">Change Profile Picture</button>
                            </form>

                            <p><small>Upload JPG, GIF or PNG image.</small></p>
                        </div>
                    </div>

                </div>
                <div class="container-3">
                    <div class="switch-case">
                        <button id="basic-details" class="active-details"><strong>Basic Details</strong></button>
                        <button id="password-details"><strong>Password Details</strong></button>
                    </div>
                    <div id="basic-acc">
                          <!-- AJAX response message -->
                        <div id="basic-acc-msg" class="mt-2"></div>
                        <form id="basic-acc-form" action="{{ route('user.update.basic', auth()->id()) }}" method="post">
                            @csrf
                            <div class="row">
                                <div class="col-md-12 col-12 mt-3">
                                    <label class="form-label">First name</label>
                                    <input type="text" class="form-control padding-9" name="first_name"
                                        value="{{ $user_details->first_name }}">
                                </div>
                                <div class="col-md-6 col-12 mt-3">
                                    <label class="form-label">Last name</label>
                                    <input type="text" class="form-control padding-9" name="last_name"
                                        value="{{ $user_details->last_name }}">
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label class="form-label">Display name</label>
                                    <input type="text" class="form-control mb-1" name="user_name"
                                        value="{{ $user_details->user_name }}">
                                    <small class="small-light-grey">
                                        This will be how your name will be displayed in the account
                                        section and in reviews
                                    </small>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label class="form-label">Email address*</label>
                                    <input type="email" class="form-control padding-9" name="email"
                                        value="{{ $user_details->email }}" readonly>
                                </div>
                            </div>
                            <div class="mt-3">
                                <button class="btn-custom-red btn pt-1 pb-2 px-3 text-light" type="submit">
                                    Update Basic details
                                </button>
                            </div>
                        </form>

                      
                    </div>

                    <div id="pass-acc">
                        <div id="responseMessage" class="mt-3"></div>
                        <form id="updatePasswordForm">
                            @csrf
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label class="form-label">Current password</label>
                                    <input type="password" class="form-control mb-1" name="current_password"
                                        id="current_password">
                                    <small class="small-light-grey">Leave blank to leave unchanged</small>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label class="form-label">New password</label>
                                    <input type="password" class="form-control padding-9" name="new_password"
                                        id="new_password">
                                    <small class="small-light-grey mb-1">Leave blank to leave unchanged</small>
                                </div>
                            </div>
                            <div class="row mt-3">
                                <div class="col-12">
                                    <label class="form-label">Confirm new password</label>
                                    <input type="password" class="form-control padding-9" name="new_password_confirmation"
                                        id="confirm_password">
                                </div>
                            </div>
                            <div class="mt-3">
                                <button id="updatePasswordBtn" class="btn-custom-red btn pt-1 pb-2 px-3 text-light"
                                    type="submit">
                                    Update Password Details
                                </button>
                            </div>
                        </form>

                        <!-- Message -->



                    </div>
                </div>
            </div>
        </div>
    </div>

    </div>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#updatePasswordForm').on('submit', function(e) {
                e.preventDefault(); // ✅ Prevent page reload

                let form = $(this);
                let submitBtn = $('#updatePasswordBtn');

                $.ajax({
                    url: "{{ route('user.update.pass', auth()->id()) }}",
                    type: "POST",
                    data: form.serialize(),
                    beforeSend: function() {
                        submitBtn.prop('disabled', true).text('Updating...');
                        $('#responseMessage').html('');
                    },
                    success: function(response) {
                        if (response.status === 'success') {
                            $('#responseMessage').html('<p class="text-success">' + response
                                .message + '</p>');
                            form.trigger('reset'); // ✅ Reset form
                        } else {
                            $('#responseMessage').html('<p class="text-danger">' + response
                                .message + '</p>');
                        }
                        submitBtn.prop('disabled', false).text('Update Password Details');
                    },
                    error: function(xhr) {
                        let errors = xhr.responseJSON.errors;
                        let errorMessage = '<ul class="text-danger">';
                        $.each(errors, function(key, value) {
                            errorMessage += '<li>' + value[0] + '</li>';
                        });
                        errorMessage += '</ul>';
                        $('#responseMessage').html(errorMessage);
                        submitBtn.prop('disabled', false).text('Update Password Details');
                    }
                });
            });
        });
    </script>
@endsection
