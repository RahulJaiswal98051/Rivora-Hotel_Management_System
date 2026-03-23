<!DOCTYPE html>
<html>
<head>
    <title>Reset Password Notification</title>
</head>
<body>
    <h2>Reset Your Password</h2>
    <p>Hello,</p>
    
    <p>You are receiving this email because we received a password reset request for your account.</p>
    
    <p><strong>Reset Password URL:</strong></p>
    <a href="{{ route('reset-password', ['token' => $token, 'email' => $email]) }}" 
           style="display:inline-block;padding:10px 20px;background:#3490dc;color:#fff;text-decoration:none;border-radius:5px;">
            Reset Password
        </a>
    
    <p>This password reset link will expire in 10 minutes.</p>
    
    <p>If you did not request a password reset, no further action is required.</p>
    
    <p>Thanks,<br>{{ config('app.name') }}</p>
</body>
</html>

