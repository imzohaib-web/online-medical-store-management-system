@extends('layouts.admin_dashboard_aside_master')
@section('title', 'Add Product - MedStore')
@section('style')
    @vite(['resources/css/app_theme.css'])
@endsection

@section('content')
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700;">Add New Product</h2>
                <p style="color: var(--text-muted); font-size: 0.875rem;">Fill in the details to add a new medicine.</p>
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.addProductsDB') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Product Name <span style="color: var(--danger)">*</span></label>
                    <input type="text" id="name" name="name" class="form-input" placeholder="e.g., Paracetamol 500mg"
                        required>
                </div>

                <div class="grid-cols-2">
                    <div class="form-group">
                        <label class="form-label" for="price">Price (Rs.) <span
                                style="color: var(--danger)">*</span></label>
                        <input type="number" id="price" name="price" class="form-input" placeholder="e.g., 5.99" step="0.01"
                            required>
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="stock">Stock Quantity <span
                                style="color: var(--danger)">*</span></label>
                        <input type="number" id="stock" name="stock" class="form-input" placeholder="e.g., 150" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="expiry">Expiry Date <span style="color: var(--danger)">*</span></label>
                    <input type="date" id="expiry" name="expiry" class="form-input" required>
                </div>

                <div class="form-group">
                    <label class="form-label">Formulation <span style="color: var(--danger)">*</span></label>
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                        @foreach(['Tablet', 'Capsule', 'Syrup', 'Cream', 'Injection', 'Drops'] as $type)
                            <label
                                style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; background: var(--bg-body); padding: 0.5rem 1rem; border-radius: var(--radius-sm); border: 1px solid var(--border);">
                                <input type="radio" name="formulation" value="{{ $type }}" required>
                                <span style="font-size: 0.875rem; font-weight: 500;">{{ $type }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="image">Product Image <span style="color: var(--danger)">*</span></label>
                    <input type="file" id="image" name="image" class="form-input" required style="padding: 0.5rem;">
                </div>

                <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                    <a href="{{ route('admin.products') }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">✅ Add Product</button>
                </div>
            </form>
        </div>
    </div>
@endsection