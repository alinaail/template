@extends('layouts.main')

@section('title', 'Edit Announcement - Redwave Maldives')

@section('content')

<!-- Header -->
<section class="relative pt-28 pb-16 bg-gray-50">
    <div class="container max-w-4xl mx-auto px-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-bold text-4xl mb-4" style="color: #333 !important;">Edit Announcement</h1>
                <p class="text-slate-400 text-lg">Update announcement details.</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('dashboard') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-4 py-3">
                    <i class="uil uil-dashboard mr-2"></i>Dashboard
                </a>
                <a href="{{ route('announcements.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-arrow-left mr-2"></i>Back to List
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Form -->
<section class="relative py-16 bg-white">
    <div class="container max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form method="POST" action="{{ route('announcements.update', $announcement) }}">
                @csrf
                @method('PATCH')

                <div class="grid grid-cols-1 gap-6">
                    <!-- Title -->
                    <div>
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title</label>
                        <input type="text" name="title" id="title" value="{{ old('title', $announcement->title) }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               style="color: #333 !important;" placeholder="Enter announcement title">
                        @error('title')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Description -->
                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                        <textarea name="description" id="description" rows="4" required 
                                  class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                  style="color: #333 !important;" placeholder="Enter announcement description">{{ old('description', $announcement->description) }}</textarea>
                        @error('description')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Icon -->
                        <div>
                            <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">Icon (Unicons class)</label>
                            <select name="icon" id="icon" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                    style="color: #333 !important;">
                                <option value="uil-megaphone" {{ old('icon', $announcement->icon) == 'uil-megaphone' ? 'selected' : '' }}>📢 Megaphone</option>
                                <option value="uil-shopping-cart" {{ old('icon', $announcement->icon) == 'uil-shopping-cart' ? 'selected' : '' }}>🛒 Shopping Cart</option>
                                <option value="uil-clock" {{ old('icon', $announcement->icon) == 'uil-clock' ? 'selected' : '' }}>🕐 Clock</option>
                                <option value="uil-gift" {{ old('icon', $announcement->icon) == 'uil-gift' ? 'selected' : '' }}>🎁 Gift</option>
                                <option value="uil-tag-alt" {{ old('icon', $announcement->icon) == 'uil-tag-alt' ? 'selected' : '' }}>🏷️ Tag</option>
                                <option value="uil-store" {{ old('icon', $announcement->icon) == 'uil-store' ? 'selected' : '' }}>🏪 Store</option>
                                <option value="uil-star" {{ old('icon', $announcement->icon) == 'uil-star' ? 'selected' : '' }}>⭐ Star</option>
                                <option value="uil-bell" {{ old('icon', $announcement->icon) == 'uil-bell' ? 'selected' : '' }}>🔔 Bell</option>
                            </select>
                            @error('icon')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Color -->
                        <div>
                            <label for="color" class="block text-sm font-medium text-gray-700 mb-2">Color Theme</label>
                            <select name="color" id="color" required 
                                    class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                    style="color: #333 !important;">
                                <option value="orange" {{ old('color', $announcement->color) == 'orange' ? 'selected' : '' }}>🧡 Orange</option>
                                <option value="red" {{ old('color', $announcement->color) == 'red' ? 'selected' : '' }}>❤️ Red</option>
                                <option value="green" {{ old('color', $announcement->color) == 'green' ? 'selected' : '' }}>💚 Green</option>
                                <option value="blue" {{ old('color', $announcement->color) == 'blue' ? 'selected' : '' }}>💙 Blue</option>
                                <option value="purple" {{ old('color', $announcement->color) == 'purple' ? 'selected' : '' }}>💜 Purple</option>
                                <option value="yellow" {{ old('color', $announcement->color) == 'yellow' ? 'selected' : '' }}>💛 Yellow</option>
                                <option value="indigo" {{ old('color', $announcement->color) == 'indigo' ? 'selected' : '' }}>💙 Indigo</option>
                            </select>
                            @error('color')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Link Text -->
                        <div>
                            <label for="link_text" class="block text-sm font-medium text-gray-700 mb-2">Link Text (Optional)</label>
                            <input type="text" name="link_text" id="link_text" value="{{ old('link_text', $announcement->link_text) }}" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                   style="color: #333 !important;" placeholder="e.g., Read More, Visit Store">
                            @error('link_text')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Link URL -->
                        <div>
                            <label for="link_url" class="block text-sm font-medium text-gray-700 mb-2">Link URL (Optional)</label>
                            <input type="url" name="link_url" id="link_url" value="{{ old('link_url', $announcement->link_url) }}" 
                                   class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                                   style="color: #333 !important;" placeholder="https://example.com">
                            @error('link_url')
                                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Announcement Date -->
                    <div>
                        <label for="announcement_date" class="block text-sm font-medium text-gray-700 mb-2">Announcement Date</label>
                        <input type="date" name="announcement_date" id="announcement_date" value="{{ old('announcement_date', $announcement->announcement_date->format('Y-m-d')) }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               style="color: #333 !important;">
                        @error('announcement_date')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Active Status -->
                    <div>
                        <label class="flex items-center">
                            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $announcement->is_active) ? 'checked' : '' }} 
                                   class="w-5 h-5 text-red-600 border-gray-300 rounded focus:ring-red-500">
                            <span class="ml-2 text-sm font-medium text-gray-700">Active (display on homepage)</span>
                        </label>
                    </div>
                </div>

                <div class="flex justify-end space-x-4 mt-8">
                    <a href="{{ route('announcements.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                        Cancel
                    </a>
                    <button type="submit" class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                        Update Announcement
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection