@extends('layouts.main')

@section('title', 'Manage Brands - Redwave Maldives')

@section('content')

<!-- Header -->
<section class="relative pt-28 pb-16 bg-gray-50">
    <div class="container max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-bold text-4xl mb-4" style="color: #333 !important;">Manage Brands</h1>
                <p class="text-slate-400 text-lg">Create and manage partner brands for the homepage.</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('dashboard') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-dashboard mr-2"></i>Dashboard
                </a>
                <a href="{{ route('brands.create') }}" class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-plus mr-2"></i>New Brand
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Brands Grid -->
<section class="relative py-16 bg-white">
    <div class="container max-w-7xl mx-auto px-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid lg:grid-cols-4 md:grid-cols-3 sm:grid-cols-2 grid-cols-1 gap-6">
            @forelse($brands as $brand)
                <div class="bg-white rounded-lg shadow-lg overflow-hidden relative group">
                    <!-- Brand Image -->
                    <div class="aspect-video bg-gray-100 flex items-center justify-center p-4">
                        <img src="{{ $brand->image_url }}" alt="{{ $brand->name }}" 
                             class="max-h-full max-w-full object-contain">
                    </div>
                    
                    <!-- Brand Info -->
                    <div class="p-4">
                        <div class="flex justify-between items-start mb-2">
                            <h3 class="font-semibold text-lg text-gray-900 truncate">{{ $brand->name }}</h3>
                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $brand->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $brand->is_active ? 'Active' : 'Inactive' }}
                            </span>
                        </div>
                        
                        <p class="text-sm text-gray-600 mb-2">{{ $brand->category }}</p>
                        
                        @if($brand->description)
                            <p class="text-sm text-gray-500 mb-3">{{ Str::limit($brand->description, 60) }}</p>
                        @endif
                        
                        <div class="flex items-center justify-between text-xs text-gray-400">
                            <span>Sort: {{ $brand->sort_order }}</span>
                            @if($brand->website_url)
                                <span><i class="uil uil-external-link-alt"></i> Website</span>
                            @endif
                        </div>
                    </div>
                    
                    <!-- Action Buttons Overlay -->
                    <div class="absolute inset-0 bg-black/50 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center space-x-3">
                        <a href="{{ route('brands.edit', $brand) }}" 
                           class="bg-blue-600 hover:bg-blue-700 text-white p-2 rounded-full">
                            <i class="uil uil-edit text-lg"></i>
                        </a>
                        
                        <form method="POST" action="{{ route('brands.destroy', $brand) }}" class="inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" 
                                    class="bg-red-600 hover:bg-red-700 text-white p-2 rounded-full"
                                    onclick="return confirm('Are you sure you want to delete this brand?')">
                                <i class="uil uil-trash-alt text-lg"></i>
                            </button>
                        </form>
                        
                        @if($brand->website_url)
                            <a href="{{ $brand->website_url }}" target="_blank"
                               class="bg-green-600 hover:bg-green-700 text-white p-2 rounded-full">
                                <i class="uil uil-external-link-alt text-lg"></i>
                            </a>
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16">
                    <div class="size-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="uil uil-store text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No brands found.</h3>
                    <p class="text-gray-500 mb-4">Get started by adding your first partner brand.</p>
                    <a href="{{ route('brands.create') }}" class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                        <i class="uil uil-plus mr-2"></i>Add First Brand
                    </a>
                </div>
            @endforelse
        </div>

        @if($brands->hasPages())
            <div class="mt-8">
                {{ $brands->links() }}
            </div>
        @endif
    </div>
</section>

@endsection