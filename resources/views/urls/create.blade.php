@extends('layouts.app')

@section('title', 'Create Short URL')

@section('content')
<div class="page-heading">
    <div>
        <h1>Create Short URL</h1>
        <span class="sub">Generate a new shortened link</span>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline">← Back to Dashboard</a>
</div>

<div class="card" style="max-width: 600px;">
    <div class="card-header">
        <h2>Enter URL</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('urls.store') }}">
            @csrf
            <div class="form-group">
                <label for="long_url">Long URL</label>
                <input type="url" name="long_url" id="long_url" class="form-control"
                       value="{{ old('long_url') }}" placeholder="https://example.com/very/long/url"
                       required autofocus>
                @error('long_url')
                    <div class="form-error">{{ $message }}</div>
                @enderror
            </div>
            <div style="display:flex; gap:12px;">
                <button type="submit" class="btn btn-primary">Generate Short URL</button>
                <a href="{{ route('dashboard') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>
@endsection
