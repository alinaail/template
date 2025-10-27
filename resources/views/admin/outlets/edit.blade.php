@extends('layouts.main')

@section('title', 'Edit Outlet - Redwave Maldives')

@section('content')

<!-- Header -->
<section class="relative pt-28 pb-16 bg-gray-50">
    <div class="container max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-bold text-4xl mb-4" style="color: #333 !important;">Edit Outlet: {{ $outlet->name }}</h1>
                <p class="text-slate-400 text-lg">Update outlet information and settings.</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('outlets.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-arrow-left mr-2"></i>Back to Outlets
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="relative py-16 bg-white">
    <div class="container max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-lg shadow-sm border">
            <div class="p-8">
                    <form method="POST" action="{{ route('outlets.update', $outlet) }}" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="name" class="form-label">Outlet Name <span class="text-danger">*</span></label>
                                    <input id="name" 
                                           type="text" 
                                           class="form-control @error('name') is-invalid @enderror" 
                                           name="name" 
                                           value="{{ old('name', $outlet->name) }}" 
                                           required 
                                           autocomplete="name" 
                                           autofocus
                                           placeholder="Enter outlet name">
                                    @error('name')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="phone" class="form-label">Phone Number</label>
                                    <input id="phone" 
                                           type="text" 
                                           class="form-control @error('phone') is-invalid @enderror" 
                                           name="phone" 
                                           value="{{ old('phone', $outlet->phone) }}" 
                                           placeholder="Enter phone number">
                                    @error('phone')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="address" class="form-label">Address <span class="text-danger">*</span></label>
                            <textarea id="address" 
                                      class="form-control @error('address') is-invalid @enderror" 
                                      name="address" 
                                      rows="3" 
                                      required 
                                      placeholder="Enter complete address">{{ old('address', $outlet->address) }}</textarea>
                            @error('address')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="opening_hours" class="form-label">Opening Hours <span class="text-danger">*</span></label>
                                    <input id="opening_hours" 
                                           type="text" 
                                           class="form-control @error('opening_hours') is-invalid @enderror" 
                                           name="opening_hours" 
                                           value="{{ old('opening_hours', $outlet->opening_hours) }}" 
                                           required 
                                           placeholder="e.g., Mon-Sun 8:00 AM - 10:00 PM">
                                    @error('opening_hours')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="form-group mb-3">
                                    <label for="sort_order" class="form-label">Sort Order</label>
                                    <input id="sort_order" 
                                           type="number" 
                                           class="form-control @error('sort_order') is-invalid @enderror" 
                                           name="sort_order" 
                                           value="{{ old('sort_order', $outlet->sort_order) }}" 
                                           min="0"
                                           placeholder="0">
                                    @error('sort_order')
                                        <span class="invalid-feedback" role="alert">
                                            <strong>{{ $message }}</strong>
                                        </span>
                                    @enderror
                                    <small class="form-text text-muted">Lower numbers appear first</small>
                                </div>
                            </div>
                        </div>

                        <div class="form-group mb-3">
                            <label for="image" class="form-label">Outlet Image</label>
                            @if($outlet->image)
                                <div class="mb-2">
                                    <img src="{{ Storage::url($outlet->image) }}" 
                                         alt="{{ $outlet->name }}" 
                                         class="img-thumbnail" 
                                         style="max-width: 200px; max-height: 150px; object-fit: cover;">
                                    <p class="small text-muted mt-1">Current image</p>
                                </div>
                            @endif
                            <input id="image" 
                                   type="file" 
                                   class="form-control @error('image') is-invalid @enderror" 
                                   name="image"
                                   accept="image/*">
                            @error('image')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                            <small class="form-text text-muted">
                                @if($outlet->image)
                                    Upload a new image to replace the current one.
                                @endif
                                Recommended size: 400x300px. Max size: 2MB
                            </small>
                        </div>

                        <div class="form-group mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea id="description" 
                                      class="form-control @error('description') is-invalid @enderror" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="Brief description about this outlet (optional)">{{ old('description', $outlet->description) }}</textarea>
                            @error('description')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-check mb-4">
                            <input class="form-check-input" 
                                   type="checkbox" 
                                   name="is_active" 
                                   id="is_active" 
                                   value="1" 
                                   {{ old('is_active', $outlet->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active (Show on website)
                            </label>
                        </div>

                    <div class="flex justify-end space-x-4 pt-6">
                        <a href="{{ route('outlets.index') }}" 
                           class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                            <i class="uil uil-check mr-2"></i>Update Outlet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection