@extends('layouts.admin_dashboard_aside_master')
@section('title', 'Product Management - MedStore')
@section('style')
    @vite(['resources/css/app_theme.css'])


@section('content')
    <div class="card">
        <div class="card-header">
            <h3 style="font-size: 1.125rem; font-weight: 600;">All Products</h3>
            <div style="display: flex; gap: 1rem; align-items: center;">
                <form method="get" action="{{ route('admin.products') }}" class="search-bar"
                    style="max-width: 300px; margin: 0;">
                    @csrf
                    <svg class="search-icon" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                        stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" class="search-input" placeholder="Search products..." name="search_name"
                        value="{{ request('search_name') }}">
                </form>
                <a href="{{ route('admin.addProductsForm') }}" class="btn btn-primary btn-sm">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round">
                        <line x1="12" y1="5" x2="12" y2="19"></line>
                        <line x1="5" y1="12" x2="19" y2="12"></line>
                    </svg>
                    Add Product
                </a>
            </div>
        </div>

        <div class="card-body p-0" style="padding: 0;">
            <div class="table-container" style="border: none; border-radius: 0;">
                <table id="myTable" class="data-table">
                    <thead>
                        <tr>
                            <th>Product ID</th>
                            <th>Product Name</th>
                            <th>Formulation</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Expiry</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($products as $product)
                            <tr>
                                <td style="font-family: monospace; color: var(--text-muted);">
                                    #P{{str_pad($product->id, 3, 0, STR_PAD_LEFT)}}</td>
                                <td style="font-weight: 500;">{{ $product->name }}</td>
                                <td><span class="status-pill status-processing"
                                        style="background: rgba(37,99,235,0.1); color: var(--accent);">{{ $product->formulation }}</span>
                                </td>
                                <td style="font-weight: 600;">Rs. {{ $product->price }}</td>
                                <td>
                                    <span
                                        class="status-pill {{ $product->stock < 25 ? 'status-cancelled' : ($product->stock < 50 ? 'status-pending' : 'status-delivered') }}">
                                        {{ $product->stock }}
                                    </span>
                                </td>
                                <td>{{ $product->expiry }}</td>
                                <td>
                                    <div style="display: flex; gap: 0.5rem;">
                                        <a href="{{ route('admin.editProducts', $product->id) }}" class="btn btn-outline btn-sm"
                                            style="padding: 0.25rem 0.5rem;">Edit</a>
                                        <a href="{{ route('admin.deleteProducts', $product->id) }}"
                                            class="btn btn-outline btn-sm delete" style="padding: 0.25rem 0.5rem;">Delete</a>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="card-footer" style="padding: 1rem; border-top: 1px solid var(--border);">
            {{ $products->appends(request()->query())->links('vendor.pagination.custom') }}
        </div>
    </div>

@endsection


@section('data-table') 
    
    <script>
        let table = new DataTable('#myTaable');
    </script>
@endsection