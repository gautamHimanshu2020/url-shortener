<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'URL Shortener') }} - Login</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f4f6f9; min-height: 100vh; display: flex;
            align-items: center; justify-content: center;
        }
        .login-card {
            background: #fff; border: 1px solid #e0e0e0; border-radius: 12px;
            padding: 40px; width: 100%; max-width: 420px; box-shadow: 0 2px 12px rgba(0,0,0,.06);
        }
        .login-brand {
            display: flex; align-items: center; gap: 10px; margin-bottom: 8px;
            font-weight: 700; font-size: 18px; color: #222;
        }
        .login-brand .logo {
            background: #ff6b35; color: #fff; padding: 5px 10px; border-radius: 5px;
            font-size: 12px; font-weight: 800; letter-spacing: 1px;
        }
        .login-subtitle { font-size: 13px; color: #888; margin-bottom: 28px; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #444; }
        .form-control {
            width: 100%; padding: 10px 14px; border: 1px solid #d0d0d0;
            border-radius: 6px; font-size: 14px; transition: border-color .15s ease;
        }
        .form-control:focus { outline: none; border-color: #ff6b35; box-shadow: 0 0 0 3px rgba(255,107,53,.12); }
        .form-error { color: #dc3545; font-size: 12px; margin-top: 4px; }
        .btn-login {
            width: 100%; padding: 11px; background: #ff6b35; color: #fff; border: none;
            border-radius: 6px; font-size: 15px; font-weight: 600; cursor: pointer;
            transition: background .15s ease;
        }
        .btn-login:hover { background: #e55a28; }
        .remember-row {
            display: flex; align-items: center; justify-content: space-between; margin-bottom: 22px;
        }
        .remember-row label { font-size: 13px; color: #555; display: flex; align-items: center; gap: 6px; cursor: pointer; }
        .remember-row a { font-size: 13px; color: #ff6b35; text-decoration: none; }
        .remember-row a:hover { text-decoration: underline; }
        .alert-status { padding: 12px 16px; background: #d4edda; border: 1px solid #c3e6cb; border-radius: 6px; color: #155724; font-size: 13px; margin-bottom: 18px; }
    </style>
</head>
<body>

<div class="login-card">
    <div class="login-brand">
        <span class="logo">URL</span>
        Sembark URL Shortener
    </div>
    <p class="login-subtitle">Sign in to your account</p>

    @if (session('status'))
        <div class="alert-status">{{ session('status') }}</div>
    @endif

    <form method="POST" action="{{ route('login') }}">
        @csrf

        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" type="email" name="email" class="form-control"
                   value="{{ old('email') }}" required autofocus autocomplete="username"
                   placeholder="you@example.com">
            @error('email') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" type="password" name="password" class="form-control"
                   required autocomplete="current-password" placeholder="••••••••">
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
        </div>

        <div class="remember-row">
            <label>
                <input type="checkbox" name="remember"> Remember me
            </label>
            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}">Forgot password?</a>
            @endif
        </div>

        <button type="submit" class="btn-login">Login</button>
    </form>
</div>

</body>
</html>
