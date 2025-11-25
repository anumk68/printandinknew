<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>{{ $type === 'reset' ? 'Password Reset' : 'Welcome!' }}</title>
    <style>
        body { font-family: Arial, sans-serif; background: #f4f4f4; padding: 20px; }
        .container { background: #fff; padding: 20px; border-radius: 8px; max-width: 500px; margin: auto; }
        h2 { color: #333; }
        .info { margin-top: 15px; font-size: 16px; }
        .password { font-size: 18px; font-weight: bold; color: #2d89ef; }
        .footer { margin-top: 20px; font-size: 14px; color: #666; }
    </style>
</head>
<body>
    <div class="container">
        <h2>Hello, {{ $username }}</h2>
        
        @if($type === 'reset')
            <p>You requested a password reset. Here is your new password:</p>
        @else
            <p>Your account has been created successfully! Here are your credentials:</p>
        @endif

        <div class="info">
            <p><strong>Password:</strong> <span class="password">{{ $password }}</span></p>
        </div>

        <p>Please change your password after logging in for security purposes.</p>

        <div class="footer">
            <p>Thank you for using our service!</p>
        </div>
    </div>
</body>
</html>
