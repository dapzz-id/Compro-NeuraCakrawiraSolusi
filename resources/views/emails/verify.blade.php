<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
    <title>{{ __('Verify Email Address') }}</title>
    <style type="text/css">
        body {
            width: 100% !important;
            height: 100%;
            margin: 0;
            line-height: 1.6;
            background-color: #f8fafc;
            color: #334155;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
            -webkit-text-size-adjust: none;
        }
        .wrapper {
            width: 100%;
            margin: 0;
            padding: 0;
            background-color: #f8fafc;
        }
        .content {
            max-width: 600px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        .header {
            text-align: center;
            margin-bottom: 30px;
        }
        .logo {
            height: 50px;
            width: auto;
        }
        .logo-text-title {
            font-size: 22px;
            font-weight: 900;
            color: #0f172a;
            text-transform: uppercase;
            letter-spacing: -0.05em;
            margin: 10px 0 2px 0;
        }
        .logo-text-sub {
            font-size: 10px;
            font-weight: 800;
            color: #2563eb;
            text-transform: uppercase;
            letter-spacing: 0.2em;
            margin: 0;
        }
        .card {
            background-color: #ffffff;
            border-radius: 16px;
            border: 1px solid #e2e8f0;
            padding: 40px;
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -1px rgba(0, 0, 0, 0.03);
        }
        h1 {
            font-size: 24px;
            font-weight: 800;
            color: #0f172a;
            margin-top: 0;
            margin-bottom: 20px;
            letter-spacing: -0.03em;
        }
        p {
            font-size: 16px;
            color: #475569;
            margin-top: 0;
            margin-bottom: 24px;
            line-height: 1.6;
        }
        .btn-container {
            text-align: center;
            margin-top: 32px;
            margin-bottom: 32px;
        }
        .btn {
            display: inline-block;
            background-color: #2563eb;
            color: #ffffff !important;
            text-decoration: none;
            font-size: 14px;
            font-weight: 700;
            padding: 16px 36px;
            border-radius: 12px;
            text-transform: uppercase;
            letter-spacing: 0.05em;
            box-shadow: 0 10px 15px -3px rgba(37, 99, 235, 0.3);
            transition: background-color 0.2s;
        }
        .btn:hover {
            background-color: #1d4ed8;
        }
        .divider {
            border-top: 1px solid #e2e8f0;
            margin: 32px 0;
        }
        .footer {
            text-align: center;
            font-size: 12px;
            color: #94a3b8;
        }
        .footer p {
            font-size: 12px;
            color: #94a3b8;
            margin-bottom: 8px;
        }
        .link-text {
            font-size: 12px;
            color: #64748b;
            word-break: break-all;
        }
        .link-text a {
            color: #2563eb;
            text-decoration: none;
        }
    </style>
</head>
<body>
    <table class="wrapper" width="100%" cellpadding="0" cellspacing="0" role="presentation">
        <tr>
            <td align="center">
                <div class="content">
                    <!-- Brand Header -->
                    <div class="header">
                        <img src="{{ $message->embed(public_path('src/ncs_logo.webp')) }}" alt="Neura Cakrawira Solusi Logo" style="height: 60px; width: auto; margin-bottom: 10px;" />
                        <div class="logo-text-title">Neura</div>
                        <div class="logo-text-sub">Cakrawira Solusi</div>
                    </div>

                    <!-- Email Body Card -->
                    <div class="card">
                        <h1>{{ __('Verify Your Email Address') }}</h1>
                        
                        <p>{{ __('Hello, :name!', ['name' => $user->name]) }}</p>
                        
                        <p>{{ __('Thank you for registering at Neura Cakrawira Solusi. Please verify your email address to complete your account setup and activate your access.') }}</p>
                        
                        <div class="btn-container">
                            <a href="{{ $url }}" class="btn" target="_blank">{{ __('Verify Email Address') }}</a>
                        </div>
                        
                        <p>{{ __('If you did not create an account, no further action is required.') }}</p>
                        
                        <p>{{ __('Warm regards,') }}<br /><strong>{{ __('The Neura Cakrawira Solusi Team') }}</strong></p>
                        
                        <div class="divider"></div>
                        
                        <p class="link-text">
                            {{ __('If you are having trouble clicking the button, copy and paste the URL below into your web browser:') }}
                            <br /><br />
                            <a href="{{ $url }}">{{ $url }}</a>
                        </p>
                    </div>

                    <!-- Footer -->
                    <div class="footer" style="margin-top: 30px;">
                        <p>&copy; {{ date('Y') }} Neura Cakrawira Solusi. {{ __('All rights reserved.') }}</p>
                        <p>Bekasi, Indonesia</p>
                    </div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>
