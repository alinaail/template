@extends('layouts.main')

@section('title', 'Create User - Redwave Maldives')

@section('content')

<!-- Header -->
<section class="relative pt-14 pb-10 bg-gray-50">
    <div class="container max-w-4xl mx-auto px-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-bold text-4xl mb-4" style="color: #333 !important;">Create New User</h1>
                <p class="text-slate-400 text-lg">Add a new admin user to the system.</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('dashboard') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-4 py-3">
                    <i class="uil uil-dashboard mr-2"></i>Dashboard
                </a>
                <a href="{{ route('users.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-arrow-left mr-2"></i>Back to Users
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Form -->
<section class="relative py-8 bg-white">
    <div class="container max-w-4xl mx-auto px-6">
        <div class="bg-white rounded-lg shadow-lg p-8">
            <form method="POST" action="{{ route('users.store') }}">
                @csrf

                <div class="grid grid-cols-1 gap-6">
                    <!-- Name -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Full Name</label>
                        <input type="text" name="name" id="name" value="{{ old('name') }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               style="color: #333 !important;" placeholder="Enter full name">
                        @error('name')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="email" class="block text-sm font-medium text-gray-700 mb-2">Email Address</label>
                        <input type="email" name="email" id="email" value="{{ old('email') }}" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               style="color: #333 !important;" placeholder="Enter email address">
                        @error('email')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Password -->
                    <div>
                        <label for="password" class="block text-sm font-medium text-gray-700 mb-2">Password</label>
                        <input type="password" name="password" id="password" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               style="color: #333 !important;" placeholder="Enter password">
                        @error('password')
                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Confirm Password -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-gray-700 mb-2">Confirm Password</label>
                        <input type="password" name="password_confirmation" id="password_confirmation" required 
                               class="w-full px-4 py-3 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-red-500 focus:border-red-500" 
                               style="color: #333 !important;" placeholder="Confirm password">
                    </div>
                </div>

                <div class="flex justify-end space-x-4 mt-8">
                    <a href="{{ route('users.index') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                        Cancel
                    </a>
                    <button type="submit" class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                        Create User
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>

@endsection