@extends('layouts.admin_dashboard_aside_master')
@section('title', 'My Profile - MedStore')

@section('content')
    <div style="max-width: 800px; margin: 0 auto;">

        <header style="margin-bottom: 2rem;">
            <h1 style="font-size: 1.75rem; font-weight: 800; color: var(--text-dark); margin-bottom: 0.5rem;">My Profile
            </h1>
            <p style="color: var(--text-muted);">Manage your account details and password.</p>
        </header>

        @if(session('success'))
            <div
                style="background: #dcfce7; color: #166534; padding: 1rem; border-radius: var(--radius-sm); margin-bottom: 1.5rem; border: 1px solid #bbf7d0;">
                {{ session('success') }}
            </div>
        @endif

        <div class="card">
            <div class="card-header" style="border-bottom: 1px solid var(--border);">
                <div style="display: flex; gap: 1rem; align-items: center;">
                    <div
                        style="width: 64px; height: 64px; background: linear-gradient(135deg, var(--primary) 0%, var(--accent) 100%); color: white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 1.5rem; box-shadow: 0 4px 12px rgba(37,99,235,0.2);">
                        {{ substr(Auth::user()->name, 0, 1) }}
                    </div>
                    <div>
                        <h2 style="font-size: 1.25rem; font-weight: 700; margin-bottom: 0.25rem;">{{ Auth::user()->name }}
                        </h2>
                        <p style="font-size: 0.875rem; color: var(--text-muted);">{{ ucfirst(Auth::user()->role) }}</p>
                    </div>
                </div>
            </div>

            <div class="card-body">
                <form action="{{ route('admin.updateProfile') }}" method="POST">
                    @csrf
                    <div class="grid-cols-2">
                        <div class="form-group">
                            <label class="form-label">Full Name</label>
                            <input type="text" name="name" class="form-input" value="{{ old('name', Auth::user()->name) }}"
                                required>
                            @error('name')
                                <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label class="form-label">Email Address</label>
                            <input type="email" name="email" class="form-input"
                                value="{{ old('email', Auth::user()->email) }}" required>
                            @error('email')
                                <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>

                    <div style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                        <h3
                            style="font-size: 0.875rem; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 1rem;">
                            Security</h3>

                        <div class="form-group">
                            <label class="form-label">Current Password</label>
                            <input type="password" name="current_password" class="form-input"
                                placeholder="Enter strictly if changing password">
                            @error('current_password')
                                <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="grid-cols-2">
                            <div class="form-group">
                                <label class="form-label">New Password</label>
                                <input type="password" name="new_password" class="form-input"
                                    placeholder="Min. 8 characters">
                                @error('new_password')
                                    <span style="color: var(--danger); font-size: 0.8rem;">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="form-group">
                                <label class="form-label">Confirm New Password</label>
                                <input type="password" name="new_password_confirmation" class="form-input"
                                    placeholder="Re-enter new password">
                            </div>
                        </div>
                    </div>

                    <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline">Cancel</a>
                        <button class="btn btn-primary" type="submit">Update Profile</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection