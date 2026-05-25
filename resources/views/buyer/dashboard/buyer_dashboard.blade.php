@extends('layouts.buyer_navbar_master')

@section('title', 'MedStore - Your Health Partner')

@section('style')
    <!-- Global theme is loaded in layout, specific tweaks can go here if needed -->
@endsection

@section('content')
    <div class="app-container">
        <!-- Hero/Features Stats -->
        <section class="mb-5" style="margin-bottom: 3rem;">
            <div class="grid-cols-3">
                <div class="stat-card">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                        <span style="background: #eff6ff; padding: 0.5rem; border-radius: 50%; color: var(--accent);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                stroke="currentColor" stroke-width="2">
                                <path d="M12 2L2 7L12 12L22 7L12 2Z" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M2 17L12 22L22 17" stroke-linecap="round" stroke-linejoin="round" />
                                <path d="M2 12L12 17L22 12" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="stat-label">Inventory</span>
                    </div>
                    <div class="stat-value">500+</div>
                    <div class="stat-label">Medicines Available</div>
                </div>

                <div class="stat-card">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                        <span style="background: #f0fdf4; padding: 0.5rem; border-radius: 50%; color: var(--success);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                stroke="currentColor" stroke-width="2">
                                <circle cx="12" cy="12" r="10" />
                                <path d="M12 6v6l4 2" stroke-linecap="round" />
                            </svg>
                        </span>
                        <span class="stat-label">Support</span>
                    </div>
                    <div class="stat-value">24/7</div>
                    <div class="stat-label">Customer Support</div>
                </div>

                <div class="stat-card">
                    <div style="display: flex; align-items: center; gap: 1rem; margin-bottom: 0.5rem;">
                        <span style="background: #fff7ed; padding: 0.5rem; border-radius: 50%; color: var(--warning);">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"
                                stroke="currentColor" stroke-width="2">
                                <path d="M5 12h14M12 5l7 7-7 7" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span class="stat-label">Shipping</span>
                    </div>
                    <div class="stat-value">Fast</div>
                    <div class="stat-label">Delivery Service</div>
                </div>
            </div>
        </section>

        <!-- Categories -->
        <section class="mb-5" style="margin-bottom: 3rem;">
            <h2 class="section-title">Browse by Type</h2>
            <div class="filters-bar">
                <button type="button" class="filter-chip active">All</button>
                <button type="button" class="filter-chip">Tablet</button>
                <button type="button" class="filter-chip">Syrup</button>
                <button type="button" class="filter-chip">Capsule</button>
                <button type="button" class="filter-chip">Drop</button>
                <button type="button" class="filter-chip">Cream</button>
                <button type="button" class="filter-chip">Injection</button>
            </div>
        </section>

        <!-- Products Grid -->
        <section>
            <h2 class="section-title">Available Medicines</h2>
            <div class="grid-cols-4">
                @foreach($products as $product)
                    <article class="card product-card">
                        <div class="product-img-box">
                            <img src="{{ asset('medicine/asset/' . $product->image) }}" alt="{{ $product->name }}">
                        </div>
                        <div class="product-content">
                            <span class="product-badge">{{ $product->formulation }}</span>
                            <h3 class="product-title">{{ $product->name }}</h3>

                            <div class="product-info">
                                <span
                                    class="product-stock {{ $product->stock == 0 ? 'out-of-stock' : ($product->stock < 25 ? 'low-stock' : 'in-stock') }}">Stock:
                                    {{$product->stock}}</span>
                                <span class="product-expiry">Exp: {{$product->expiry}}</span>
                            </div>

                            <div class="product-footer">
                                <span class="product-price">Rs. {{ $product->price }}</span>
                                @if($product->stock > 0)
                                    <form action="{{ route('cart.add', $product->id) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="btn btn-primary btn-sm">
                                            Add
                                        </button>
                                    </form>
                                @else
                                    <button class="btn btn-outline btn-sm" disabled>Out of Stock</button>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        </section>
    </div>
@endsection