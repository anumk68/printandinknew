<!DOCTYPE html>
<html>
<head>
    <title>Welcome!</title>
</head>
<body>
    <h2>Hello {{ $user->first_name ?? 'User' }},</h2>
    <p>Thank you for checking out with us.</p>
    <p>Your account has been created. Here is your temporary password:</p>
    <p><strong>{{ $password }}</strong></p>
    <p>Please login and update your password.</p>
</body>
</html>
