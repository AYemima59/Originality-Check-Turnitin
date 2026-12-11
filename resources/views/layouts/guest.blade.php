<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Originality Check') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *, *::before, *::after { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background: #f4f7fa;
            color: #142944;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 24px 16px;
        }
        .auth-brand {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            font-size: 20px;
            font-weight: 800;
            color: #102b4e;
            margin-bottom: 24px;
            letter-spacing: -0.02em;
        }
        .auth-brand-mark {
            width: 34px;
            height: 34px;
            border-radius: 9px;
            background: #087fbd;
            color: #fff;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 800;
            font-size: 16px;
        }
        .auth-brand-light { font-weight: 500; color: #087fbd; }
        .auth-card {
            width: 100%;
            max-width: 420px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 32px 28px;
            box-shadow: 0 10px 25px -5px rgba(16, 43, 78, 0.06);
        }
        .auth-header { margin-bottom: 22px; }
        .auth-header h1 { margin: 0 0 6px; font-size: 20px; font-weight: 700; color: #102b4e; }
        .auth-header p { margin: 0; font-size: 13.5px; color: #64748b; }
        .form-group { margin-bottom: 16px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: #334155; margin-bottom: 6px; }
        .form-control {
            width: 100%;
            padding: 10px 13px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 14px;
            font-family: inherit;
            color: #0f172a;
            background: #fff;
            transition: border-color .15s, box-shadow .15s;
        }
        .form-control:focus {
            outline: none;
            border-color: #087fbd;
            box-shadow: 0 0 0 3px rgba(8, 127, 189, 0.14);
        }
        .error-text { color: #dc2626; font-size: 12px; margin-top: 5px; }
        .status-box { background: #f0fdf4; border: 1px solid #bbf7d0; color: #166534; padding: 10px 12px; border-radius: 8px; font-size: 13px; margin-bottom: 16px; }
        .row-between { display: flex; align-items: center; justify-content: space-between; margin: 16px 0 20px; font-size: 13px; }
        .checkbox-label { display: inline-flex; align-items: center; gap: 7px; color: #475569; cursor: pointer; }
        .auth-link { color: #087fbd; text-decoration: none; font-weight: 500; }
        .auth-link:hover { text-decoration: underline; }
        .btn-submit {
            width: 100%;
            padding: 11px 16px;
            background: #087fbd;
            color: #fff;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            font-family: inherit;
            cursor: pointer;
            transition: background .15s;
        }
        .btn-submit:hover { background: #06699e; }
        .auth-footer { margin-top: 20px; text-align: center; font-size: 13px; color: #64748b; }
    </style>
</head>
<body>
    <a href="{{ route('dashboard') }}" class="auth-brand">
        <span class="auth-brand-mark">O</span>
        <span>originality<span class="auth-brand-light">check</span></span>
    </a>

    <div class="auth-card">
        {{ $slot }}
    </div>
</body>
</html>