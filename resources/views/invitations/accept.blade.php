<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'URL Shortener') }} - Accept Invitation</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
            background: #f4f6f9; min-height: 100vh; display: flex;
            align-items: center; justify-content: center;
        }
        .card {
            background: #fff; border: 1px solid #e0e0e0; border-radius: 12px;
            padding: 40px; width: 100%; max-width: 440px; box-shadow: 0 2px 12px rgba(0,0,0,.06);
        }
        .brand {
            display: flex; align-items: center; gap: 10px; margin-bottom: 24px;
            font-weight: 700; font-size: 16px; color: #222;
        }
        .brand .logo {
            background: #ff6b35; color: #fff; padding: 4px 8px; border-radius: 4px;
            font-size: 11px; font-weight: 800; letter-spacing: 1px;
        }
        h2 { font-size: 18px; font-weight: 700; color: #222; margin-bottom: 8px; }
        .invite-info {
            background: #f8f9fa; border: 1px solid #eee; border-radius: 8px;
            padding: 14px 16px; margin-bottom: 20px; font-size: 13px; color: #555;
        }
        .invite-info strong { color: #222; }
        .form-group { margin-bottom: 18px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #444; }
        .form-control {
            width: 100%; padding: 10px 14px; border: 1px solid #d0d0d0;
            border-radius: 6px; font-size: 14px; transition: border-color .15s ease;
        }
        .form-control:focus { outline: none; border-color: #ff6b35; box-shadow: 0 0 0 3px rgba(255,107,53,.12); }
        .form-error { color: #dc3545; font-size: 12px; margin-top: 4px; }
        .btn-submit {
            width: 100%; padding: 11px; background: #ff6b35; color: #fff; border: none;
            border-radius: 6px; font-size: 15px; font-weight: 600; cursor: pointer;
            transition: background .15s ease;
        }
        .btn-submit:hover { background: #e55a28; }
    </style>
</head>
<body>

<div class="card">
    <div class="brand">
        <span class="logo">URL</span>
        Sembark URL Shortener
    </div>

    <h2>Create Your Account</h2>
    <p style="font-size:13px; color:#888; margin-bottom:20px;">
        You've been invited to join <strong style="color:#222;">{{ $invitation->company->name }}</strong>
        as <strong style="color:#222;">{{ \App\Enums\Role::from($invitation->role)->label() }}</strong>.
    </p>

    <div class="invite-info">
        <strong>Name:</strong> {{ $invitation->name }}<br>
        <strong>Email:</strong> {{ $invitation->email }}
    </div>

    <form method="POST" action="{{ route('invitation.register', $invitation->token) }}">
        @csrf
        <div class="form-group">
            <label>Create Password</label>
            <input type="password" name="password" class="form-control" required minlength="8" placeholder="Minimum 8 characters">
            @error('password') <div class="form-error">{{ $message }}</div> @enderror
        </div>
        <div class="form-group">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" class="form-control" required placeholder="Re-enter password">
        </div>
        <button type="submit" class="btn-submit">Activate Account</button>
    </form>
</div>

</body>
</html>