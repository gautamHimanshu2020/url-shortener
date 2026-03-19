<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'URL Shortener') }} - @yield('title', 'Dashboard')</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f4f6f9; color: #333; font-size: 14px; }

        /* ── Navbar ── */
        .navbar {
            background: #fff; border-bottom: 1px solid #e0e0e0; padding: 0 32px;
            display: flex; justify-content: space-between; align-items: center; height: 56px;
        }
        .navbar-brand {
            display: flex; align-items: center; gap: 10px;
            font-weight: 700; font-size: 16px; color: #222; text-decoration: none;
        }
        .navbar-brand .logo {
            background: #ff6b35; color: #fff; padding: 4px 8px; border-radius: 4px;
            font-size: 11px; font-weight: 800; letter-spacing: 1px;
        }
        .navbar-right { display: flex; align-items: center; gap: 20px; }
        .navbar-right .user-info { font-size: 13px; color: #555; }
        .navbar-right .user-info strong { color: #222; }

        /* ── Buttons ── */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 8px 18px; border-radius: 6px; font-size: 13px; font-weight: 600;
            cursor: pointer; text-decoration: none; border: 1px solid transparent;
            transition: all .15s ease;
        }
        .btn-primary { background: #ff6b35; color: #fff; border-color: #ff6b35; }
        .btn-primary:hover { background: #e55a28; border-color: #e55a28; }
        .btn-outline { background: #fff; color: #333; border-color: #d0d0d0; }
        .btn-outline:hover { background: #f5f5f5; border-color: #bbb; }
        .btn-danger { background: #dc3545; color: #fff; }
        .btn-sm { padding: 5px 12px; font-size: 12px; }
        .btn-logout {
            background: none; border: 1px solid #d0d0d0; color: #555; padding: 6px 14px;
            border-radius: 6px; font-size: 13px; cursor: pointer; font-weight: 500;
        }
        .btn-logout:hover { background: #f5f5f5; color: #333; }

        /* ── Badge ── */
        .badge {
            display: inline-block; padding: 3px 10px; border-radius: 20px;
            font-size: 11px; font-weight: 600; text-transform: capitalize;
        }
        .badge-superadmin { background: #fce4ec; color: #c62828; }
        .badge-admin      { background: #e3f2fd; color: #1565c0; }
        .badge-member     { background: #e8f5e9; color: #2e7d32; }
        .badge-sales      { background: #f3e5f5; color: #7b1fa2; }
        .badge-manager    { background: #fff3e0; color: #e65100; }

        /* ── Container ── */
        .container { max-width: 1140px; margin: 28px auto; padding: 0 28px; }

        /* ── Cards ── */
        .card {
            background: #fff; border: 1px solid #e0e0e0; border-radius: 10px;
            padding: 0; margin-bottom: 24px; overflow: hidden;
        }
        .card-header {
            display: flex; justify-content: space-between; align-items: center;
            padding: 18px 24px; border-bottom: 1px solid #eee;
        }
        .card-header h2 { font-size: 16px; font-weight: 700; color: #222; margin: 0; }
        .card-header .actions { display: flex; align-items: center; gap: 10px; }
        .card-body { padding: 20px 24px; }
        .card-body-flush { padding: 0; }

        /* ── Tables ── */
        table { width: 100%; border-collapse: collapse; }
        thead th {
            background: #f8f9fa; padding: 12px 16px; text-align: left;
            font-size: 12px; font-weight: 600; color: #666; text-transform: uppercase;
            letter-spacing: .5px; border-bottom: 1px solid #eee;
        }
        tbody td {
            padding: 12px 16px; border-bottom: 1px solid #f0f0f0; font-size: 13px; color: #444;
        }
        tbody tr:last-child td { border-bottom: none; }
        tbody tr:hover td { background: #fafbfc; }
        td a { color: #ff6b35; text-decoration: none; font-weight: 500; }
        td a:hover { text-decoration: underline; }
        .empty-row { text-align: center; color: #999; padding: 32px 16px !important; }

        /* ── Alerts ── */
        .alert { padding: 14px 20px; border-radius: 8px; margin-bottom: 20px; font-size: 13px; }
        .alert-success { background: #d4edda; border: 1px solid #c3e6cb; color: #155724; }
        .alert-error   { background: #f8d7da; border: 1px solid #f5c6cb; color: #721c24; }

        /* ── Forms ── */
        .form-group { margin-bottom: 16px; }
        .form-group label { display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #444; }
        .form-control {
            width: 100%; padding: 9px 14px; border: 1px solid #d0d0d0;
            border-radius: 6px; font-size: 13px; transition: border-color .15s ease;
        }
        .form-control:focus { outline: none; border-color: #ff6b35; box-shadow: 0 0 0 3px rgba(255,107,53,.12); }
        .form-error { color: #dc3545; font-size: 12px; margin-top: 4px; }
        select.form-control { width: auto; display: inline-block; min-width: 140px; background: #fff; }

        /* ── Pagination (Bootstrap 5 compatible) ── */
        .pagination-wrapper { padding: 12px 24px; border-top: 1px solid #eee; font-size: 13px; }
        .pagination-wrapper nav { display: flex; justify-content: space-between; align-items: center; }
        .pagination { display: flex; padding-left: 0; list-style: none; gap: 4px; margin: 0; flex-wrap: wrap; }
        .page-item .page-link {
            display: block; padding: 6px 12px; color: #ff6b35; text-decoration: none;
            border: 1px solid #dee2e6; border-radius: 4px; font-size: 13px; line-height: 1.5;
            transition: all .15s ease;
        }
        .page-item .page-link:hover { background: #fff3ed; border-color: #ff6b35; }
        .page-item.active .page-link { background: #ff6b35; border-color: #ff6b35; color: #fff; font-weight: 600; }
        .page-item.disabled .page-link { color: #ccc; pointer-events: none; background: #f8f9fa; }

        /* ── Stat boxes ── */
        .stats-row { display: flex; gap: 16px; margin-bottom: 24px; }
        .stat-box {
            flex: 1; background: #fff; border: 1px solid #e0e0e0; border-radius: 10px;
            padding: 18px 22px;
        }
        .stat-box .stat-value { font-size: 28px; font-weight: 800; color: #ff6b35; }
        .stat-box .stat-label { font-size: 12px; color: #888; margin-top: 2px; text-transform: uppercase; letter-spacing: .5px; }

        /* ── URL form inline ── */
        .url-form-inline {
            display: flex; gap: 12px; align-items: flex-end;
        }
        .url-form-inline .form-group { flex: 1; margin: 0; }
        .url-form-inline .btn { height: 38px; white-space: nowrap; }

        /* ── Page heading ── */
        .page-heading {
            display: flex; justify-content: space-between; align-items: center; margin-bottom: 24px;
        }
        .page-heading h1 { font-size: 22px; font-weight: 700; color: #222; }
        .page-heading .sub { font-size: 13px; color: #888; }
    </style>
</head>
<body>

<nav class="navbar">
    <a href="{{ route('dashboard') }}" class="navbar-brand">
        <span class="logo">URL</span>
        Sembark URL Shortener
    </a>
    <div class="navbar-right">
        <span class="user-info">
            <strong>{{ auth()->user()->name }}</strong>
            <span class="badge badge-{{ auth()->user()->role->value }}">{{ auth()->user()->role->label() }}</span>
        </span>
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit" class="btn-logout">Logout</button>
        </form>
    </div>
</nav>

<div class="container">
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-error">{{ session('error') }}</div>
    @endif

    @yield('content')
</div>

</body>
</html>