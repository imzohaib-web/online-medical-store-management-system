@extends('layouts.admin_dashboard_aside_master')
@section('title', 'Manage Orders - MedStore')
@section('style')
    @vite(['resources/css/app_theme.css'])
@endsection

@section('content')
    <div class="card" style="background: transparent; box-shadow: none; border: none;">
        <div class="card-header"
            style="background: var(--bg-surface); border: 1px solid var(--border); border-radius: var(--radius-md); margin-bottom: 2rem;">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700;">Order Management</h2>
                <p style="color: var(--text-muted); font-size: 0.875rem;">Track and manage customer orders.</p>
            </div>
            <!-- Future: Add Filters here -->
            <div class="filters-bar" style="margin: 0; padding: 0;">
                <button class="filter-chip active">All</button>
                <button class="filter-chip">Pending</button>
                <button class="filter-chip">Completed</button>
            </div>
        </div>

        <div class="orders-grid">
            @foreach($orderDetails as $orderDetail)
                <div class="card mb-4" style="margin-bottom: 1.5rem;">
                    <div class="card-header">
                        <div style="display:flex; justify-content:space-between; align-items:center; width:100%;">
                            <div>
                                <span style="font-size: 0.875rem; font-weight: 600; color: var(--text-muted);">ORDER
                                    #{{$orderDetail->order_number}}</span>
                                <div style="font-weight: 700; font-size: 1.125rem; margin-top: 0.25rem;">
                                    {{ $orderDetail->full_name }}</div>
                            </div>
                            <div style="text-align: right;">
                                <span
                                    class="status-pill {{ $orderDetail->status == 'pending' ? 'status-pending' : ($orderDetail->status == 'confirmed' ? 'status-processing' : 'status-cancelled') }}">
                                    {{ $orderDetail->status }}
                                </span>
                                <div style="font-size: 0.75rem; color: var(--text-muted); margin-top: 0.5rem;">
                                    {{ $orderDetail->created_at->format('M d, Y • h:i A') }}
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-body">
                        <div class="grid-cols-2"
                            style="margin-bottom: 1.5rem; border-bottom: 1px solid var(--border); padding-bottom: 1.5rem;">
                            <div>
                                <h4
                                    style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 0.5rem;">
                                    Contact Info</h4>
                                <div style="font-size: 0.9rem;">
                                    <p>{{ $orderDetail->phone }}</p>
                                    <p>{{ $orderDetail->email ?? 'No email provided' }}</p>
                                </div>
                            </div>
                            <div>
                                <h4
                                    style="font-size: 0.75rem; text-transform: uppercase; color: var(--text-muted); font-weight: 700; margin-bottom: 0.5rem;">
                                    Shipping Address</h4>
                                <div style="font-size: 0.9rem;">
                                    <p>{{ $orderDetail->address }}</p>
                                    <p>{{ $orderDetail->city }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="table-container">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Item</th>
                                        <th>Price</th>
                                        <th>Qty</th>
                                        <th>Total</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($orderDetail->orderItems as $item)
                                        <tr>
                                            <td style="font-weight: 500;">
                                                {{$item->product_name}} <span
                                                    style="color: var(--text-muted); font-size: 0.8em;">({{$item->formulation}})</span>
                                            </td>
                                            <td>Rs. {{$item->price}}</td>
                                            <td>{{$item->quantity}}</td>
                                            <td style="font-weight: 600;">Rs. {{$item->subtotal}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot>
                                    <tr style="background: var(--bg-body);">
                                        <td colspan="3" style="text-align: right; font-weight: 600;">Total Amount</td>
                                        <td style="font-weight: 700; font-size: 1.1rem; color: var(--primary);">Rs.
                                            {{$orderDetail->total_amount}}</td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="card-footer"
                        style="padding: 1rem 1.5rem; background: var(--bg-body); border-top: 1px solid var(--border); display: flex; justify-content: flex-end; gap: 1rem;">
                        @if($orderDetail->status == 'pending')
                            <a href="{{ route('admin.orderPlace', $orderDetail->id) }}" class="btn btn-primary btn-sm">
                                Confirm Order
                            </a>
                            <!-- Placeholder for Cancel -->
                            <button class="btn btn-outline btn-sm" disabled style="opacity: 0.5;">Cancel</button>
                        @elseif($orderDetail->status == 'confirmed')
                            <button class="btn btn-primary btn-sm" disabled style="background: var(--success); opacity: 1;">Order
                                Placed</button>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <div class="pagination-wrapper" style="margin-top: 2rem;">
            {{ $orderDetails->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    </div>
@endsection