@extends('layouts.app')
@section('title', 'Super Admin Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <h1>Super Admin Dashboard</h1>
        <span class="sub">Manage all companies and URLs</span>
    </div>
</div>

<div class="stats-row">
    <div class="stat-box">
        <div class="stat-value">{{ $companies->total() }}</div>
        <div class="stat-label">Companies</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ number_format($totalUrls) }}</div>
        <div class="stat-label">Total URLs</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ number_format($totalHits) }}</div>
        <div class="stat-label">Total Hits</div>
    </div>
</div>

{{-- Clients --}}
<div class="card">
    <div class="card-header">
        <h2>Clients</h2>
        <div class="actions">
            <a href="{{ route('invitation.create') }}" class="btn btn-primary btn-sm">+ Invite Admin</a>
            <button onclick="document.getElementById('new-company-form').style.display = document.getElementById('new-company-form').style.display === 'none' ? 'block' : 'none'"
                    class="btn btn-outline btn-sm">+ New Company</button>
        </div>
    </div>

    <div id="new-company-form" style="display:none; padding:20px 24px; border-bottom:1px solid #eee; background:#fafbfc;">
        <form method="POST" action="{{ route('companies.store') }}">
            @csrf
            <div style="display:flex; gap:12px; align-items:flex-end;">
                <div class="form-group" style="flex:1; margin:0;">
                    <label>Company Name</label>
                    <input type="text" name="name" class="form-control" placeholder="Company Name..." required>
                </div>
                <div class="form-group" style="flex:1; margin:0;">
                    <label>Company Email</label>
                    <input type="email" name="email" class="form-control" placeholder="company@example.com" required>
                </div>
                <button type="submit" class="btn btn-primary">Create</button>
            </div>
        </form>
    </div>

    <div class="card-body-flush">
        <table>
            <thead>
                <tr>
                    <th>Client Name</th>
                    <th>Users</th>
                    <th>Generated URLs</th>
                    <th>Total Hits</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @forelse($companies as $company)
                <tr>
                    <td>
                        <strong>{{ $company->name }}</strong><br>
                        <span style="font-size:12px; color:#888;">{{ $company->email }}</span>
                    </td>
                    <td>{{ $company->users_count }}</td>
                    <td>{{ $company->short_urls_count }}</td>
                    <td>{{ $company->shortUrls->sum('hits') }}</td>
                    <td>
                        <a href="{{ route('invitation.create') }}?company_id={{ $company->id }}" class="btn btn-outline btn-sm">Invite Admin</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="empty-row">No companies yet. Create one above.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($companies->hasPages())
    <div class="pagination-wrapper">{{ $companies->withQueryString()->links() }}</div>
    @endif
</div>

{{-- All Short URLs --}}
<div class="card">
    <div class="card-header">
        <h2>All Generated Short URLs</h2>
        <div class="actions">
            <form method="GET" style="display:inline;">
                <select name="filter" class="form-control" onchange="this.form.submit()" style="font-size:12px;">
                    <option value="this_month" {{ ($filter ?? 'this_month') === 'this_month' ? 'selected' : '' }}>This Month</option>
                    <option value="last_month" {{ ($filter ?? '') === 'last_month' ? 'selected' : '' }}>Last Month</option>
                    <option value="last_week"  {{ ($filter ?? '') === 'last_week'  ? 'selected' : '' }}>Last Week</option>
                    <option value="today"      {{ ($filter ?? '') === 'today'      ? 'selected' : '' }}>Today</option>
                </select>
            </form>
            <a href="{{ route('urls.download', ['filter' => $filter ?? 'this_month']) }}" class="btn btn-outline btn-sm">Download</a>
        </div>
    </div>
    <div class="card-body-flush">
        <table>
            <thead>
                <tr>
                    <th>Short URL</th>
                    <th>Long URL</th>
                    <th>Hits</th>
                    <th>Company</th>
                    <th>Created By</th>
                    <th>Created On</th>
                </tr>
            </thead>
            <tbody>
                @forelse($allUrls as $url)
                <tr>
                    <td><a href="{{ route('url.redirect', $url->short_code) }}">{{ url('/r/'.$url->short_code) }}</a></td>
                    <td title="{{ $url->long_url }}">{{ Str::limit($url->long_url, 35) }}</td>
                    <td>{{ $url->hits }}</td>
                    <td>{{ $url->company->name }}</td>
                    <td>{{ $url->user->name }}</td>
                    <td>{{ $url->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="empty-row">No URLs generated yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($allUrls->hasPages())
    <div class="pagination-wrapper">{{ $allUrls->withQueryString()->links() }}</div>
    @endif
</div>
@endsection