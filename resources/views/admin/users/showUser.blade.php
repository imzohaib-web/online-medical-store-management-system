@extends('layouts.admin_dashboard_aside_master')
@section('title', 'User List - MedStore')
@section('style')
    @vite(['resources/css/app_theme.css'])
@endsection

@section('content')
    <div class="card">
        <div class="card-header">
            <h3 style="font-size: 1.125rem; font-weight: 600;">All Users</h3>
            <form method="get" action="{{ route('admin.showUser') }}" class="search-bar"
                style="max-width: 300px; margin: 0;">
                @csrf
                <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                    stroke-width="2">
                    <circle cx="11" cy="11" r="8"></circle>
                    <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                </svg>
                <input type="text" class="search-input" placeholder="Search users..." name="search_name"
                    value="{{ request('search_name') }}">
            </form>
        </div>

        <div class="card-body p-0" style="padding: 0;">
            <div class="table-container" style="border: none; border-radius: 0;">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>User ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Registered At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td style="font-family: monospace; color: var(--text-muted);">
                                    #U{{str_pad($user->id, 3, 0, STR_PAD_LEFT)}}</td>
                                <td style="font-weight: 500;">
                                    {{ $user->name }}
                                </td>
                                <td>{{ $user->email }}</td>
                                <td>{{ $user->created_at->format('M d, Y')}}</td>
                                <td>
                                    <a href="{{ route('admin.deleteUser', $user->id) }}" class="btn btn-outline btn-sm"
                                        style="color: var(--danger); border-color: var(--danger);">Delete</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div style="padding: 1rem; border-top: 1px solid var(--border);">
            {{ $users->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    </div>

    
@endsection