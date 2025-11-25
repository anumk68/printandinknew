<h2>Hello {{ $name }},</h2>

<p>We’ve created an account for you after your order.</p>

<p>
    <b>Email:</b> {{ $email }} <br>
    <b>Temporary Password:</b> {{ $password }}
</p>

<p>
    You can login here: <a href="{{ $loginUrl }}">{{ $loginUrl }}</a> <br>
    We recommend you reset your password after login.
</p>

<p>Thanks,<br>Team</p>
