@extends('layouts.app')
@section('title', 'Invite New Member')

@section('content')
<div class="page-heading">
    <div>
        <h1>{{ auth()->user()->isSuperAdmin() ? 'Invite New Client Admin' : 'Invite New Team Member' }}</h1>
        <span class="sub">Send an invitation to join {{ auth()->user()->isSuperAdmin() ? 'a company' : auth()->user()->company->name }}</span>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-outline">← Back to Dashboard</a>
</div>

<div class="card" style="max-width: 540px;">
    <div class="card-header">
        <h2>Invitation Details</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('invitation.store') }}">
            @csrf

            <div class="form-group">
                <label>Name</label>
                <input type="text" name="name" class="form-control"
                       placeholder="Full Name" value="{{ old('name') }}" required>
                @error('name') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Email</label>
                <input type="email" name="email" class="form-control"
                       placeholder="email@example.com" value="{{ old('email') }}" required>
                @error('email') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            <div class="form-group">
                <label>Role</label>
                <select name="role" class="form-control" style="width:100%;" required>
                    <option value="">Select Role...</option>
                    @foreach($roles as $role)
                        <option value="{{ $role->value }}" {{ old('role') === $role->value ? 'selected' : '' }}>
                            {{ $role->label() }}
                        </option>
                    @endforeach
                </select>
                @error('role') <div class="form-error">{{ $message }}</div> @enderror
            </div>

            @if(auth()->user()->isSuperAdmin())
            <div class="form-group">
                <label>Company</label>
                <select name="company_id" class="form-control" style="width:100%;" required>
                    <option value="">Select Company...</option>
                    @foreach($companies as $company)
                        <option value="{{ $company->id }}"
                            {{ (old('company_id') == $company->id || request('company_id') == $company->id) ? 'selected' : '' }}>
                            {{ $company->name }}
                        </option>
                    @endforeach
                </select>
                @error('company_id') <div class="form-error">{{ $message }}</div> @enderror
            </div>
            @endif

            <div style="display:flex; gap:12px; margin-top:24px;">
                <button type="submit" class="btn btn-primary">Send Invitation</button>
                <a href="{{ route('dashboard') }}" class="btn btn-outline">Cancel</a>
            </div>
        </form>
    </div>
</div>

@if(auth()->user()->isSuperAdmin())
<div class="card" style="max-width: 540px;">
    <div class="card-header">
        <h2>Create New Company</h2>
    </div>
    <div class="card-body">
        <form method="POST" action="{{ route('companies.store') }}">
            @csrf
            <div class="form-group">
                <label>Company Name</label>
                <input type="text" name="name" class="form-control" placeholder="Company Name..." required>
            </div>
            <div class="form-group">
                <label>Company Email</label>
                <input type="email" name="email" class="form-control" placeholder="company@example.com" required>
            </div>
            <button type="submit" class="btn btn-primary">Create Company</button>
        </form>
    </div>
</div>
@endif
@endsection