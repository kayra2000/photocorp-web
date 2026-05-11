<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Password Reset</title>
    <style>
        body {
            font-family: 'Arial', sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .email-container {
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 8px;
            overflow: hidden;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        .email-header {
            background-color: #002c85;
            color: #ffffff;
            padding: 30px;
            text-align: center;
        }
        .email-header h1 {
            margin: 0;
            font-size: 24px;
        }
        .email-body {
            padding: 40px 30px;
            color: #333333;
            line-height: 1.6;
        }
        .email-body h2 {
            color: #002c85;
            margin-top: 0;
        }
        .password-box {
            background-color: #f8f9fa;
            border-left: 4px solid #002c85;
            padding: 20px;
            margin: 25px 0;
            border-radius: 4px;
        }
        .password-box .label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin-bottom: 8px;
        }
        .password-box .password {
            font-size: 24px;
            font-weight: bold;
            color: #002c85;
            letter-spacing: 2px;
            font-family: 'Courier New', monospace;
        }
        .info-box {
            background-color: #fff3cd;
            border: 1px solid #ffc107;
            padding: 15px;
            margin: 20px 0;
            border-radius: 4px;
        }
        .info-box p {
            margin: 0;
            color: #856404;
        }
        .role-badge {
            display: inline-block;
            background-color: #002c85;
            color: #ffffff;
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: bold;
            margin: 10px 0;
        }
        .btn-login {
            display: inline-block;
            background-color: #002c85;
            color: #ffffff;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 25px;
            font-weight: bold;
            margin: 20px 0;
            transition: background-color 0.3s;
        }
        .btn-login:hover {
            background-color: #001f5c;
        }
        .email-footer {
            background-color: #f8f9fa;
            padding: 30px;
            text-align: center;
            color: #666666;
            font-size: 14px;
        }
        .email-footer p {
            margin: 5px 0;
        }
        .divider {
            height: 1px;
            background-color: #e0e0e0;
            margin: 30px 0;
        }
    </style>
</head>
<body>
    <div class="email-container">
        <div class="email-header">
            <h1>🔐 Password Reset</h1>
        </div>
        
        <div class="email-body">
            <h2>Hi {{ $userName }},</h2>
            
            <p>We received a request to reset your password. Your new temporary password has been generated successfully.</p>
            
            <div class="password-box">
                <div class="label">Your New Password</div>
                <div class="password">{{ $newPassword }}</div>
            </div>
            
            <p><strong>Account Type:</strong> <span class="role-badge">{{ ucfirst($roleType) }}</span></p>
            
            <div class="info-box">
                <p><strong>⚠️ Important Security Notice:</strong> Please login and change this password immediately. Do not share this password with anyone.</p>
            </div>
            
            <div style="text-align: center; margin: 30px 0;">
                <a href="{{ $loginUrl }}" class="btn-login">Login to Your Account</a>
            </div>
            
            <p>If the button doesn't work, copy and paste this link into your browser:</p>
            <p style="color: #002c85; word-break: break-all;">{{ $loginUrl }}</p>
            
            <div class="divider"></div>
            
            <p style="font-size: 13px; color: #666;">
                <strong>Did not request a password reset?</strong><br>
                If you didn't request this password change, please contact our support team immediately at support@photocorp.in
            </p>
        </div>
        
        <div class="email-footer">
            <p><strong>Thanks,</strong></p>
            <p><strong>Team PhotoCorp</strong></p>
            <p style="margin-top: 20px; font-size: 12px;">
                This is an automated email. Please do not reply to this message.
            </p>
            <p style="font-size: 12px; color: #999;">
                © {{ date('Y') }} PhotoCorp. All rights reserved.
            </p>
        </div>
    </div>
</body>
</html>