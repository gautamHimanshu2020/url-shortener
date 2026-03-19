@extends('layouts.app')
@section('title', 'Admin Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <h1>Admin Dashboard</h1>
        <span class="sub">{{ auth()->user()->company->name ?? 'Company' }}</span>
    </div>
    <a href="{{ route('invitation.create') }}" class="btn btn-primary">+ Invite Member</a>
</div>

<div class="stats-row">
    <div class="stat-box">
        <div class="stat-value">{{ number_format($totalUrls) }}</div>
        <div class="stat-label">Company URLs</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ number_format($totalHits) }}</div>
        <div class="stat-label">Total Hits</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ $members->total() }}</div>
        <div class="stat-label">Team Members</div>
    </div>
</div>

{{-- Generated Short URLs --}}
<div class="card">
    <div class="card-header">
        <h2>Generated Short URLs</h2>
        <div class="actions">
            <form method="GET" style="display:inline;">
                <select name="filter" class="form-control" onchange="this.form.submit()" style="font-size:12px;">
                    <option value="this_month" {{ ($filter ?? 'this_month') === 'this_month' ? 'selected' : '' }}>This Month</option>
                    <option value="last_month" {{ $filter === 'last_month' ? 'selected' : '' }}>Last Month</option>
                    <option value="last_week"  {{ $filter === 'last_week'  ? 'selected' : '' }}>Last Week</option>
                    <option value="today"      {{ $filter === 'today'      ? 'selected' : '' }}>Today</option>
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
                    <th>Created By</th>
                    <th>Created On</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shortUrls as $url)
                <tr>
                    <td><a href="{{ route('url.redirect', $url->short_code) }}">{{ url('/r/'.$url->short_code) }}</a></td>
                    <td title="{{ $url->long_url }}">{{ Str::limit($url->long_url, 40) }}</td>
                    <td>{{ $url->hits }}</td>
                    <td>{{ $url->user->name }}</td>
                    <td>{{ $url->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="empty-row">No URLs found for this period.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($shortUrls->hasPages())
    <div class="pagination-wrapper">{{ $shortUrls->withQueryString()->links() }}</div>
    @endif
</div>

{{-- Team Members --}}
<div class="card">
    <div class="card-header">
        <h2>Team Members</h2>
        <div class="actions">
            <a href="{{ route('invitation.create') }}" class="btn btn-outline btn-sm">+ Invite</a>
        </div>
    </div>
    <div class="card-body-flush">
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Generated URLs</th>
                    <th>Total Hits</th>
                </tr>
            </thead>
            <tbody>
                @forelse($members as $member)
                <tr>
                    <td><strong>{{ $member->name }}</strong></td>
                    <td>{{ $member->email }}</td>
                    <td><span class="badge badge-{{ $member->role->value }}">{{ $member->role->label() }}</span></td>
                    <td>{{ $member->short_urls_count }}</td>
                    <td>{{ $member->shortUrls->sum('hits') }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="empty-row">No team members yet. Invite someone!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($members->hasPages())
    <div class="pagination-wrapper">{{ $members->withQueryString()->links() }}</div>
    @endif
</div>
@endsection