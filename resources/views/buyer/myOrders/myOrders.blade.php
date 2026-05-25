@extends('layouts.buyer_navbar_master')

@section('title', 'My Orders - MedStore')

@section('style')
    <!-- Global theme loaded in layout -->
@endsection

@section('content')
    <div class="app-container">
        <h1 class="section-title">Order History</h1>

        <div class="orders-list">
            @foreach ($orders as $order)
                <div class="card mb-4" style="margin-bottom: 1.5rem;">
                    <div class="card-header">
                        <div style="display:flex; justify-content:space-between; align-items:center; width:100%;">
                            <div>
                                <h3 style="font-size:1.1rem; font-weight:700; margin-bottom:0.25rem;">Order
                                    #{{ $order->order_number }}</h3>
                                <div style="font-size:0.875rem; color:var(--text-muted);">
                                    Placed on {{ $order->created_at->format('d M Y, h:i A') }}
                                </div>
                            </div>
                            <div style="text-align:right;">
                                <div class="status-pill status-{{ strtolower($order->status) }}">{{ $order->status }}</div>
                                <div style="font-weight:700; font-size:1.1rem; margin-top:0.5rem;">Rs.
                                    {{ $order->total_amount }}
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card-body">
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
                                    @foreach ($order->orderItems as $item)
                                        <tr>
                                            <td>
                                                <div style="font-weight:600;">{{$item->product_name}}</div>
                                                <div style="font-size:0.75rem; color:var(--text-muted);">{{$item->formulation}}
                                                </div>
                                            </td>
                                            <td>Rs. {{$item->price}}</td>
                                            <td>{{$item->quantity}}</td>
                                            <td>Rs. {{$item->subtotal}}</td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <div class="delivery-info"
                            style="margin-top: 1.5rem; background: var(--bg-body); padding: 1rem; border-radius: var(--radius-sm);">
                            <h4
                                style="font-size: 0.875rem; font-weight: 700; text-transform: uppercase; color: var(--text-muted); margin-bottom: 0.5rem;">
                                Delivery Address</h4>
                            <p style="font-weight: 600;">{{$order->full_name}}</p>
                            <p>{{$order->address}}, {{$order->city}}</p>
                            <p>{{$order->phone}}</p>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Pagination -->
            <div class="pagination-wrapper" style="margin-top: 2rem; display: flex; justify-content: center;">
                {{ $orders->appends(request()->query())->links('vendor.pagination.custom') }}
            </div>
        </div>
    </div>
@endsection