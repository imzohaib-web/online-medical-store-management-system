@extends('layouts.buyer_navbar_master')

@section('title', 'Shopping Cart - MedStore')

@section('style')
    <!-- Global theme loaded in layout -->
@endsection

@section('content')
    <div class="app-container">
        <h1 class="section-title">Shopping Cart</h1>

        <div class="cart-layout" style="display: grid; grid-template-columns: 1fr 350px; gap: 2rem;">
            <!-- Cart Items -->
            <div class="cart-main">
                @if($cartDetails->isNotEmpty())
                    <div class="table-container">
                        <table class="data-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Price</th>
                                    <th>Quantity</th>
                                    <th>Total</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($cartDetails as $cd)
                                    <tr>
                                        <td>
                                            <div class="item-meta">
                                                <img src="{{ asset('medicine/asset/' . $cd->product->image) }}" alt="" class="item-thumb">
                                                <div>
                                                    <div style="font-weight: 600;">{{$cd->product->name}}</div>
                                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{$cd->product->formulation}}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>Rs. {{$cd->product->price}}</td>
                                        <td>
                                            <div class="qty-control">
                                                <form action="{{ route('cart.manageQuantity', $cd->product->id) }}" method="post" style="display:flex;">
                                                    @csrf
                                                    <button type="submit" name="quantity" value="subtract" class="qty-btn">−</button>
                                                    <div class="qty-val">{{$cd->quantity}}</div>
                                                    <button type="submit" name="quantity" value="add" class="qty-btn">+</button>
                                                </form>
                                            </div>
                                        </td>
                                        <td style="font-weight: 700;">Rs. {{$cd->quantity * $cd->product->price}}</td>
                                        <td>
                                            <form action="{{ route('cart.remove', $cd->product->id) }}" method="post">
                                                @csrf
                                                <button type="submit" class="btn btn-outline btn-sm" style="color: var(--danger); border-color: var(--danger);">
                                                    &times;
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="empty-state">
                        <svg class="empty-icon" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <circle cx="9" cy="21" r="1"></circle>
                            <circle cx="20" cy="21" r="1"></circle>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"></path>
                        </svg>
                        <h3>Your cart is empty</h3>
                        <p>Looks like you haven't added anything yet.</p>
                        <a href="{{ route('buyer.dashboard') }}" class="btn btn-primary" style="margin-top: 1rem;">
                            Start Shopping
                        </a>
                    </div>
                @endif
            </div>

            <!-- Summary Sidebar -->
            <div class="cart-sidebar">
                @php
                    // Recalculate generic totals for view stability if variables aren't passed (safety fallback, though controller should pass them)
                    // Assuming controller passes $subtotal, $delivery, $totalAmount as per original view
                    $safeSubtotal = $subtotal ?? 0; // Use coalescing if variables missing
                    $safeDelivery = isset($delivery) ? $delivery : 100;
                    $safeTotal = isset($totalAmount) ? $totalAmount : ($safeSubtotal + $safeDelivery);
                @endphp
                <div class="card cart-summary">
                    <div class="card-header">
                        <h3 style="font-size: 1.125rem; font-weight: 700;">Order Summary</h3>
                    </div>
                    <div class="card-body">
                        <div class="summary-row">
                            <span>Subtotal</span>
                            <span>Rs. {{ $safeSubtotal }}</span>
                        </div>
                        <div class="summary-row">
                            <span>Delivery</span>
                            <span>Rs. {{ $safeDelivery }}</span>
                        </div>
                        <div class="summary-row total-row">
                            <span>Total</span>
                            <span>Rs. {{ $safeTotal }}</span>
                        </div>

                        <button type="button" class="btn btn-primary" style="width: 100%; margin-top: 1.5rem;" id="proceedBtn" {{ $cartDetails->isEmpty() ? 'disabled' : '' }}>
                            Proceed to Checkout
                        </button>
                        
                        <div id="addressForm" style="display: none; margin-top: 1.5rem; padding-top: 1.5rem; border-top: 1px solid var(--border);">
                             <form action="{{ route('buyer.orderConfirm') }}" method="post">
                                @csrf
                                <div style="margin-bottom: 1rem;">
                                    <label style="display:block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem">Full Name</label>
                                    <input type="text" name="full_name" class="search-input" required>
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <label style="display:block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem">Phone</label>
                                    <input type="tel" name="phone" class="search-input" required>
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <label style="display:block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem">Address</label>
                                    <textarea name="address" class="search-input" rows="3" required></textarea>
                                </div>
                                <div style="margin-bottom: 1rem;">
                                    <label style="display:block; font-size: 0.875rem; font-weight: 500; margin-bottom: 0.5rem">City</label>
                                    <input type="text" name="city" class="search-input" required>
                                </div>

                                <input type="hidden" name="subtotal" value="{{ $safeSubtotal }}">
                                <input type="hidden" name="delivery_charges" value="{{ $safeDelivery }}">
                                <input type="hidden" name="total_amount" value="{{ $safeTotal }}">

                                <div style="display: flex; gap: 0.5rem;">
                                    <button type="button" id="cancelButton" class="btn btn-outline" style="flex:1;">Cancel</button>
                                    <button type="submit" class="btn btn-primary" style="flex:1;">Confirm</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const proceedBtn = document.getElementById('proceedBtn');
        const addressForm = document.getElementById('addressForm');
        const cancelBtn = document.getElementById('cancelButton');
        
        if(proceedBtn) {
            proceedBtn.addEventListener('click', () => {
                proceedBtn.style.display = 'none';
                addressForm.style.display = 'block';
            });
        }
        
        if(cancelBtn) {
            cancelBtn.addEventListener('click', () => {
                addressForm.style.display = 'none';
                proceedBtn.style.display = 'block';
            });
        }
    </script>
@endsection