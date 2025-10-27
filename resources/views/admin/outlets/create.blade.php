@extends('layouts.main')

@section('title', 'Add New Outlet - Redwave Maldives')

@section('content')

<!-- Header -->
<section class="relative pt-28 pb-16 bg-gray-50">
    <div class="container max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-bold text-4xl mb-4" style="color: #333 !important;">Add New Outlet</h1>
                <p class="text-slate-400 text-lg">Create a new outlet location for Redwave.</p>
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
                <form method="POST" action="{{ route('outlets.store') }}" enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                Outlet Name <span class="text-red-500">*</span>
                            </label>
                            <input id="name" 
                                   type="text" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('name') border-red-500 @enderror" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required 
                                   autocomplete="name" 
                                   autofocus
                                   placeholder="Enter outlet name">
                            @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-gray-700 mb-2">
                                Phone Number
                            </label>
                            <input id="phone" 
                                   type="text" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('phone') border-red-500 @enderror" 
                                   name="phone" 
                                   value="{{ old('phone') }}" 
                                   placeholder="Enter phone number">
                            @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-6">
                        <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                            Address <span class="text-red-500">*</span>
                        </label>
                        <textarea id="address" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('address') border-red-500 @enderror" 
                                  name="address" 
                                  rows="3" 
                                  required 
                                  placeholder="Enter complete address">{{ old('address') }}</textarea>
                        @error('address')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-6">
                        <div>
                            <label for="opening_hours" class="block text-sm font-medium text-gray-700 mb-2">
                                Opening Hours <span class="text-red-500">*</span>
                            </label>
                            <input id="opening_hours" 
                                   type="text" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('opening_hours') border-red-500 @enderror" 
                                   name="opening_hours" 
                                   value="{{ old('opening_hours', '24/7') }}" 
                                   required 
                                   placeholder="e.g., Mon-Sun 8:00 AM - 10:00 PM">
                            @error('opening_hours')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                                Sort Order
                            </label>
                            <input id="sort_order" 
                                   type="number" 
                                   class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('sort_order') border-red-500 @enderror" 
                                   name="sort_order" 
                                   value="{{ old('sort_order', 0) }}" 
                                   min="0"
                                   placeholder="0">
                            @error('sort_order')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                            <p class="mt-1 text-sm text-gray-500">Lower numbers appear first</p>
                        </div>
                    </div>

                    <div class="mt-6">
                        <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                            Outlet Image
                        </label>
                        <input id="image" 
                               type="file" 
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('image') border-red-500 @enderror" 
                               name="image"
                               accept="image/*">
                        @error('image')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                        <p class="mt-1 text-sm text-gray-500">Recommended size: 400x300px. Max size: 2MB</p>
                    </div>

                    <div class="mt-6">
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Description
                        </label>
                        <textarea id="description" 
                                  class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500 @error('description') border-red-500 @enderror" 
                                  name="description" 
                                  rows="3" 
                                  placeholder="Brief description about this outlet (optional)">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-6">
                        <div class="flex items-center">
                            <input type="checkbox" 
                                   name="is_active" 
                                   id="is_active" 
                                   value="1" 
                                   {{ old('is_active', true) ? 'checked' : '' }}
                                   class="h-4 w-4 text-red-600 focus:ring-red-500 border-gray-300 rounded">
                            <label for="is_active" class="ml-2 block text-sm text-gray-900">
                                Active (Show on website)
                            </label>
                        </div>
                    </div>

                    <div class="flex justify-end space-x-4 pt-6">
                        <a href="{{ route('outlets.index') }}" 
                           class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                            Cancel
                        </a>
                        <button type="submit" 
                                class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                            <i class="uil uil-check mr-2"></i>Create Outlet
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

@endsection