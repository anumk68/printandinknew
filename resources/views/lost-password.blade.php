@extends('layout.app')

@section('section')
<div class="lost-password-container">
    <h2>Lost your password?</h2>
    <p>Change your password following instructions below. This helps to keep your new password secure.</p>

    <ol class="instruction-list">
        <li>Please enter your username or email address.</li>
        <li>You will receive a link to create a new password via email.</li>
    </ol>

    <div class="form-box">
        <form action="#" method="post">
            <div class="mb-3">
                <label for="username" class="form-label">Username or email</label>
                <input type="text" id="username" class="form-control" placeholder="Enter your username or email">
            </div>
            <button type="submit" class="btn-reset">Reset password</button>
        </form>
    </div>
</div>
@endsection