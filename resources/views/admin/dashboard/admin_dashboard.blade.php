@extends('layouts.admin_dashboard_aside_master')

@section('title', 'Admin Dashboard - MedStore')

@section('style')
    @vite(['resources/css/app_theme.css'])
@endsection

@section('content')
    <div class="grid-cols-4">
        <!-- Total Products -->
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <span class="stat-label">Total Products</span>
                    <div class="stat-value" style="margin-top: 0.5rem;">{{$totalProducts}}</div>
                </div>
                <div style="font-size: 1.5rem; background: #eff6ff; padding: 0.75rem; border-radius: 50%;">📦</div>
            </div>
        </div>

        <!-- Revenue -->
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <span class="stat-label">Total Revenue</span>
                    <div class="stat-value" style="margin-top: 0.5rem;">RS. {{$revenue}}</div>
                </div>
                <div style="font-size: 1.5rem; background: #f0fdf4; padding: 0.75rem; border-radius: 50%;">💰</div>
            </div>
        </div>

        <!-- Pending Orders -->
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <span class="stat-label">Pending Orders</span>
                    <div class="stat-value" style="margin-top: 0.5rem;">{{$pendingOrder}}</div>
                </div>
                <div style="font-size: 1.5rem; background: #fff7ed; padding: 0.75rem; border-radius: 50%;">⏳</div>
            </div>
            <div style="margin-top: 1rem; font-size: 0.875rem; color: var(--warning); font-weight: 600;">
                ⚠️ Needs attention
            </div>
        </div>

        <!-- Low Stock -->
        <div class="stat-card">
            <div style="display: flex; justify-content: space-between; align-items: start;">
                <div>
                    <span class="stat-label">Low Stock</span>
                    <div class="stat-value" style="margin-top: 0.5rem;">{{$lowStock}}</div>
                </div>
                <div style="font-size: 1.5rem; background: #fef2f2; padding: 0.75rem; border-radius: 50%;">📉</div>
            </div>
        </div>
    </div>

    <!-- Recent Activity Section (Optional Addition for "Full" feel) -->


@endsection