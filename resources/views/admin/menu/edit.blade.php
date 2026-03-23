@extends('admin.layout')

@section('title', isset($menu) ? 'Update Menu Item' : 'Create Menu Item')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-9">
            
            {{-- Header & Back Button --}}
            <div class="d-flex justify-content-between align-items-end mb-4">
                <div>
                    <h6 class="text-uppercase text-muted fw-bold mb-1" style="letter-spacing: 1px; font-size: 0.75rem;">
                        Menu Management
                    </h6>
                    <h2 class="fw-bold m-0">{{ isset($menu) ? 'Edit Menu Item' : 'Create New Item' }}</h2>
                </div>
                <a href="{{ route('menu.index') }}" class="inline-flex items-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 hover:text-gray-900 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 shadow-sm transition-colors whitespace-nowrap">
                    <i class="bi bi-arrow-left"></i> Back to Menu
                </a>
            </div>

            <div class="card border-0 shadow-sm mt-3">
                <div class="card-body p-4 p-md-5">
                    
                    <form action="{{ isset($menu) ? route('menu.update', $menu->id) : route('menu.store') }}" 
                          method="POST" 
                          enctype="multipart/form-data">
                        @csrf
                        @if(isset($menu)) @method('PUT') @endif

                        {{-- ── Section 1: Basic Information ── --}}
                        <h5 class="fw-bold mb-4 text-dark border-bottom pb-2">Basic Information</h5>
                        
                        <div class="row g-3 mb-4">
                            <div class="col-md-6">
                                <label for="name" class="form-label fw-semibold text-secondary small text-uppercase">Menu Name</label>
                                <input type="text" class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                       id="name" name="name" value="{{ old('name', $menu->name ?? '') }}" 
                                       placeholder="e.g. Grilled Salmon" required>
                                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            <div class="col-md-6">
                                <label for="category" class="form-label fw-semibold text-secondary small text-uppercase">Category</label>
                                <select class="form-select form-select-lg" id="category" name="category" required>
                                    <option value="">Select a category</option>
                                    @foreach($categories as $cat)
                                        <option value="{{ $cat }}" {{ old('category', $menu->category ?? '') == $cat ? 'selected' : '' }}>{{ ucfirst($cat) }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="price" class="form-label fw-semibold text-secondary small text-uppercase">Price ($)</label>
                                <div class="input-group">
                                    <span class="input-group-text bg-light text-muted">$</span>
                                    <input type="number" step="0.01" class="form-control form-control-lg" 
                                           id="price" name="price" value="{{ old('price', $menu->price ?? '') }}" 
                                       placeholder="0.00" required>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <label for="status" class="form-label fw-semibold text-secondary small text-uppercase">Availability Status</label>
                                <select class="form-select form-select-lg" id="status" name="status">
                                    <option value="available" {{ (isset($menu) && $menu->status == 'available') ? 'selected' : '' }}>Available</option>
                                    <option value="unavailable" {{ (isset($menu) && $menu->status == 'unavailable') ? 'selected' : '' }}>Unavailable</option>
                                </select>
                            </div>
                        </div>

                        {{-- ── Section 2: Description ── --}}
                        <h5 class="fw-bold mb-3 text-dark border-bottom pb-2 mt-5">Description</h5>
                        <div class="mb-4">
                            <label for="description" class="form-label fw-semibold text-secondary small text-uppercase">Item Details</label>
                            <textarea class="form-control" id="description" name="description" rows="5" 
                                      placeholder="List ingredients or details about the dish..." 
                                      style="border-radius: 10px;">{{ old('description', $menu->description ?? '') }}</textarea>
                        </div>

                        {{-- ── Section 3: Visuals ── --}}
                        <h5 class="fw-bold mb-3 text-dark border-bottom pb-2 mt-5">Item Image</h5>
                        <div class="row align-items-center bg-light p-3 rounded-3 g-3">
                            @if(isset($menu) && $menu->image)
                                <div class="col-auto">
                                    <div class="text-center">
                                        <small class="d-block text-muted mb-1 uppercase">Current</small>
                                        <img src="{{ asset('storage/menu/' . $menu->image) }}" 
                                             alt="preview" class="rounded border shadow-sm" 
                                             style="width: 80px; height: 80px; object-fit: cover;">
                                    </div>
                                </div>
                            @endif
                            <div class="col">
                                <label for="image" class="form-label fw-semibold text-secondary small text-uppercase">
                                    {{ isset($menu) ? 'Replace Image' : 'Upload Image' }}
                                </label>
                                <input type="file" class="form-control" id="image" name="image" accept="image/*">
                                <div class="form-text">Recommended: 800x600px (Max 2MB)</div>
                            </div>
                        </div>

                        {{-- Form Actions --}}
                        <div class="d-flex justify-content-end gap-2 mt-5 pt-4 border-top">
                            <button type="submit" class="px-6 py-3 text-base font-bold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 shadow-lg rounded-xl transition-all duration-200 hover:shadow-xl">
                                {{ isset($menu) ? 'Update Item' : 'Create Item' }}
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    /* Professional Admin Look */
    body { background-color: #f4f7f6; }
    .card { border-radius: 15px; }
    .form-control, .form-select, .input-group-text {
        border: 1px solid #e0e0e0;
        border-radius: 8px;
    }
    .form-control:focus, .form-select:focus {
        border-color: #000;
        box-shadow: none;
        background-color: #fff;
    }
    .form-label { margin-bottom: 0.4rem; }
    .btn-dark { background-color: #1a1a1a; border: none; }
    .btn-dark:hover { background-color: #333; }
</style>
@endsection

