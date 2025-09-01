<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Password Reset Request</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #f8f9fa; padding: 20px;">
    <table width="100%" cellpadding="0" cellspacing="0">
        <tr>
            <td align="center">
                <table width="600" cellpadding="0" cellspacing="0" style="background-color: #ffffff; border-radius: 8px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.1);">
                    <tr>
                        <td style="background-color: #4f46e5; padding: 20px; text-align: center; color: #ffffff; font-size: 20px; font-weight: bold;">
                            🔒 Password Reset
                        </td>
                    </tr>
                    <tr>
                        <td style="padding: 30px; color: #333333; font-size: 16px;">
                            <p>Hello {{ $name }},</p>
                            <p>You are receiving this email because we received a password reset request for your account.</p>
                            <p style="text-align: center; margin: 30px 0;">
                                <a href="{{ $url }}" 
                                   style="background-color: #4f46e5; color: #ffffff; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-size: 16px;">
                                    Reset Password
                                </a>
                            </p>
                            <p>If you did not request a password reset, no further action is required.</p>
                            <p style="margin-top: 30px;">Regards,<br>{{ config('app.name') }}</p>
                        </td>
                    </tr>
                    <tr>
                        <td style="background-color: #f1f1f1; padding: 15px; text-align: center; font-size: 12px; color: #666666;">
                            &copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.
                        </td>
                    </tr>
                </table>
            </td>
        </tr>
    </table>
</body>
</html>
