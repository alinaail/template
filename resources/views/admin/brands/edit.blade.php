@extends('layouts.main')

@section('title', 'Edit Brand - Redwave Maldives')

@section('content')

<!-- Header -->
<section class="relative pt-28 pb-16 bg-gray-50">
    <div class="container max-w-4xl mx-auto px-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-bold text-4xl mb-4" style="color: #333 !important;">Edit Brand</h1>
                <p class="text-slate-400 text-lg">Update partner brand information.</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('dashboard') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-4 py-3">
                    <i class="uil uil-dashboard mr-2"></i>Dashboard
                </a>
                <a href="{{ route('brands.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-arrow-left mr-2"></i>Back to Brands
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Form -->
<section class="relative py-16 bg-white">
    <div class="container max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form method="POST" action="{{ route('brands.update', $brand) }}">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-6">
                    <!-- Brand Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Brand Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $brand->name) }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               style="color: #333 !important;" placeholder="Enter brand name">
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Category -->
                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                            <select name="category" id="category" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                    style="color: #333 !important;">
                                <option value="">Select category</option>
                                <option value="Food & Beverages" {{ old('category', $brand->category) == 'Food & Beverages' ? 'selected' : '' }}>Food & Beverages</option>
                                <option value="Personal Care" {{ old('category', $brand->category) == 'Personal Care' ? 'selected' : '' }}>Personal Care</option>
                                <option value="Household" {{ old('category', $brand->category) == 'Household' ? 'selected' : '' }}>Household</option>
                                <option value="Health & Beauty" {{ old('category', $brand->category) == 'Health & Beauty' ? 'selected' : '' }}>Health & Beauty</option>
                                <option value="Electronics" {{ old('category', $brand->category) == 'Electronics' ? 'selected' : '' }}>Electronics</option>
                                <option value="Appliances" {{ old('category', $brand->category) == 'Appliances' ? 'selected' : '' }}>Appliances</option>
                                <option value="Baby & Kids" {{ old('category', $brand->category) == 'Baby & Kids' ? 'selected' : '' }}>Baby & Kids</option>
                                <option value="Other" {{ old('category', $brand->category) == 'Other' ? 'selected' : '' }}>Other</option>
                            </select>
                            @error('category')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Sort Order -->
                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">Sort Order</label>
                            <input type="number" name="sort_order" id="sort_order" value="{{ old('sort_order', $brand->sort_order) }}" required min="0" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                   style="color: #333 !important;" placeholder="0">
                            <p class="text-sm text-gray-500 mt-1">Lower numbers appear first</p>
                            @error('sort_order')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Image URL -->
                    <div>
                        <label for="image_url" class="block text-sm font-medium text-gray-700 mb-2">Image URL</label>
                        <input type="url" name="image_url" id="image_url" value="{{ old('image_url', $brand->image_url) }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               style="color: #333 !important;" placeholder="https://example.com/brand-logo.png">
                        <p class="text-sm text-gray-500 mt-1">
                            <strong>Recommended:</strong> 400-600px width × 200-300px height, PNG/JPG format, max 500KB<br>
                            Best results with clean logo-style images on transparent/white background
                        </p>
                        @error('image_url')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Website URL -->
                    <div>
                        <label for="website_url" class="block text-sm font-medium text-gray-700 mb-2">Website URL (Optional)</label>
                        <input type="url" name="website_url" id="website_url" value="{{ old('website_url', $brand->website_url) }}" 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               style="color: #333 !important;" placeholder="https://brand-website.com">
                        @error('website_url')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description (Optional)</label>
                        <textarea name="description" id="description" rows="3" 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                  style="color: #333 !important;" placeholder="Brief description of the brand">{{ old('description', $brand->description) }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Active Status -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $brand->is_active) ? 'checked' : '' }} 
                                   class="w-5 h-5 text-red-600 border-gray-300 rounded focus:ring-red-500">
                            <span class="ml-2 text-sm font-medium text-gray-700">Active (display on homepage)</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 mt-8">
                    <a href="{{ route('brands.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                        Cancel
                    </a>
                    <button type="submit" class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                        Update Brand
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection