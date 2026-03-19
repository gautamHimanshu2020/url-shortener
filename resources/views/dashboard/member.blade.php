@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="page-heading">
    <div>
        <h1>Dashboard</h1>
        <span class="sub">Welcome back, {{ auth()->user()->name }}</span>
    </div>
</div>

<div class="stats-row">
    <div class="stat-box">
        <div class="stat-value">{{ number_format($totalUrls) }}</div>
        <div class="stat-label">My URLs</div>
    </div>
    <div class="stat-box">
        <div class="stat-value">{{ number_format($totalHits) }}</div>
        <div class="stat-label">Total Hits</div>
    </div>
</div>

{{-- Generate Short URL --}}
<div class="card">
    <div class="card-header">
        <h2>Generate Short URL</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('urls.store') }}">
            @csrf
            <div class="url-form-inline">
                <div class="form-group">
                    <input type="url" name="long_url" class="form-control"
                           placeholder="e.g. https://sembark.com/travel-software/features/best-itinerary-builder"
                           value="{{ old('long_url') }}" required>
                    @error('long_url') <div class="form-error">{{ $message }}</div> @enderror
                </div>
                <button type="submit" class="btn btn-primary">Generate</button>
            </div>
        </form>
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
                    <th>Created On</th>
                </tr>
            </thead>
            <tbody>
                @forelse($shortUrls as $url)
                <tr>
                    <td><a href="{{ route('url.redirect', $url->short_code) }}">{{ url('/r/'.$url->short_code) }}</a></td>
                    <td title="{{ $url->long_url }}">{{ Str::limit($url->long_url, 50) }}</td>
                    <td>{{ $url->hits }}</td>
                    <td>{{ $url->created_at->format('d M Y') }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="empty-row">No URLs generated yet. Create your first one above!</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($shortUrls->hasPages())
    <div class="pagination-wrapper">{{ $shortUrls->withQueryString()->links() }}</div>
    @endif
</div>
@endsection