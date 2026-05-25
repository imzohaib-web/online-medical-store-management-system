@extends('layouts.admin_dashboard_aside_master')
@section('title', 'Edit Product - MedStore')
@section('style')
    @vite(['resources/css/app_theme.css'])
@endsection

@section('content')
    <div class="card" style="max-width: 800px; margin: 0 auto;">
        <div class="card-header">
            <div>
                <h2 style="font-size: 1.25rem; font-weight: 700;">Edit Product</h2>
                <p style="color: var(--text-muted); font-size: 0.875rem;">Update details for {{ $product->name }}</p>
            </div>
        </div>

        <div class="card-body">
            <form action="{{ route('admin.updateProducts', $product->id) }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="form-group">
                    <label class="form-label" for="name">Product Name <span style="color: var(--danger)">*</span></label>
                    <input type="text" id="name" name="name" class="form-input" value="{{ $product->name }}" required>
                    @if($errors->has('name'))
                        <span style="color: var(--danger); font-size: 0.75rem;">{{ $errors->first('name') }}</span>
                    @endif
                </div>

                <div class="grid-cols-2">
                    <div class="form-group">
                        <label class="form-label" for="price">Price (Rs.) <span
                                style="color: var(--danger)">*</span></label>
                        <input type="number" id="price" name="price" class="form-input" step="0.01"
                            value="{{ $product->price }}" required>
                        @if($errors->has('price'))
                            <span style="color: var(--danger); font-size: 0.75rem;">{{ $errors->first('price') }}</span>
                        @endif
                    </div>

                    <div class="form-group">
                        <label class="form-label" for="stock">Stock Quantity <span
                                style="color: var(--danger)">*</span></label>
                        <input type="number" id="stock" name="stock" class="form-input" value="{{ $product->stock }}"
                            required>
                        @if($errors->has('stock'))
                            <span style="color: var(--danger); font-size: 0.75rem;">{{ $errors->first('stock') }}</span>
                        @endif
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label" for="expiry">Expiry Date <span style="color: var(--danger)">*</span></label>
                    <input type="date" id="expiry" name="expiry" class="form-input" value="{{ $product->expiry }}" required>
                    @if($errors->has('expiry'))
                        <span style="color: var(--danger); font-size: 0.75rem;">{{ $errors->first('expiry') }}</span>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label">Formulation <span style="color: var(--danger)">*</span></label>
                    <div style="display: flex; flex-wrap: wrap; gap: 1rem;">
                        @foreach(['Tablet', 'Capsule', 'Syrup', 'Cream', 'Injection', 'Drops'] as $type)
                            <label
                                style="display: flex; align-items: center; gap: 0.5rem; cursor: pointer; background: var(--bg-body); padding: 0.5rem 1rem; border-radius: var(--radius-sm); border: 1px solid {{ $product->formulation == $type ? 'var(--accent)' : 'var(--border)' }}; color: {{ $product->formulation == $type ? 'var(--accent)' : 'inherit' }};">
                                <input type="radio" name="formulation" value="{{ $type }}" {{ $product->formulation == $type ? 'checked' : '' }} required>
                                <span style="font-size: 0.875rem; font-weight: 500;">{{ $type }}</span>
                            </label>
                        @endforeach
                    </div>
                    @if($errors->has('formulation'))
                        <span style="color: var(--danger); font-size: 0.75rem;">{{ $errors->first('formulation') }}</span>
                    @endif
                </div>

                <div class="form-group">
                    <label class="form-label" for="image">Product Image <span style="color: var(--danger)">*</span></label>
                    <div style="display: flex; gap: 1rem; align-items: center;">
                        @if($product->image)
                            <img src="{{ asset('medicine/asset/' . $product->image) }}" alt="Current Image"
                                style="width: 60px; height: 60px; object-fit: cover; border-radius: var(--radius-sm); border: 1px solid var(--border);">
                        @endif
                        <input type="file" id="image" name="image" class="form-input" style="padding: 0.5rem; flex: 1;">
                    </div>
                    @if($errors->has('image'))
                        <span style="color: var(--danger); font-size: 0.75rem;">{{ $errors->first('image') }}</span>
                    @endif
                </div>

                <div style="margin-top: 2rem; display: flex; justify-content: flex-end; gap: 1rem;">
                    <a href="{{ route('admin.products') }}" class="btn btn-outline">Cancel</a>
                    <button type="submit" class="btn btn-primary">Update Product</button>
                </div>
            </form>
        </div>
    </div>
@endsection