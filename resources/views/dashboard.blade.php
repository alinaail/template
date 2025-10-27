@extends('layouts.main')

@section('title', 'Admin Dashboard - Redwave Maldives')

@section('content')

<!-- Admin Dashboard Start -->
<section class="relative pt-14 pb-10 bg-gray-50">
    <div class="container max-w-6xl mx-auto px-6">
        <div class="grid grid-cols-1">
            <div class="text-center mb-8">
                <h1 class="font-bold lg:leading-normal leading-normal text-4xl lg:text-5xl mb-6" style="color: #333 !important;">
                    Admin Dashboard
                </h1>
                <p class="text-slate-400 text-lg max-w-xl mx-auto">
                    Welcome back! Manage your Redwave Maldives website from here.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Cards -->
<section class="relative py-8 bg-white">
    <div class="container max-w-6xl mx-auto px-6">
        <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-8 justify-center">
            <!-- Total Stores -->
            <div class="p-6 bg-white rounded-md shadow hover:shadow-lg transition-shadow duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="size-12 bg-red-600/10 rounded-lg flex items-center justify-center">
                            <i class="uil uil-store text-red-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-900">12</h3>
                        <p class="text-gray-600">Total Stores</p>
                    </div>
                </div>
            </div>

            <!-- Total Brands -->
            <div class="p-6 bg-white rounded-md shadow hover:shadow-lg transition-shadow duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="size-12 bg-blue-600/10 rounded-lg flex items-center justify-center">
                            <i class="uil uil-award text-blue-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-900">8</h3>
                        <p class="text-gray-600">Partner Brands</p>
                    </div>
                </div>
            </div>

            <!-- Announcements -->
            <div class="p-6 bg-white rounded-md shadow hover:shadow-lg transition-shadow duration-300">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="size-12 bg-orange-600/10 rounded-lg flex items-center justify-center">
                            <i class="uil uil-megaphone text-orange-600 text-2xl"></i>
                        </div>
                    </div>
                    <div class="ml-4">
                        <h3 class="text-2xl font-bold text-gray-900">3</h3>
                        <p class="text-gray-600">Active Announcements</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Management Sections -->
<section class="relative py-10 bg-gray-50">
    <div class="container max-w-7xl mx-auto px-6">
        <div class="text-center mb-8">
            <h2 class="text-3xl font-bold mb-4" style="color: #333 !important;">Management Center</h2>
            <p class="text-slate-400 text-lg max-w-2xl mx-auto">
                Access all administrative functions and manage your retail operations efficiently.
            </p>
        </div>
        <div class="grid lg:grid-cols-3 md:grid-cols-2 grid-cols-1 gap-8 justify-center">
            <!-- Outlet Management -->
            <div class="group bg-white p-8 rounded-lg shadow hover:shadow-lg transition-all duration-300">
                <div class="size-16 bg-red-600/10 rounded-lg flex items-center justify-center mx-auto mb-6">
                    <i class="uil uil-store text-red-600 text-3xl"></i>
                </div>
                <div class="text-center">
                    <h4 class="text-xl font-semibold mb-4" style="color: #333 !important;">Outlet Management</h4>
                    <p class="text-slate-400 mb-6">Manage all Redwave outlet locations, contact details, and operating hours.</p>
                    <a href="{{ route('outlets.index') }}" class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-2">Manage Outlets</a>
                </div>
            </div>

            <!-- Announcements Management -->
            <div class="group bg-white p-8 rounded-lg shadow hover:shadow-lg transition-all duration-300">
                <div class="size-16 bg-blue-600/10 rounded-lg flex items-center justify-center mx-auto mb-6">
                    <i class="uil uil-megaphone text-blue-600 text-3xl"></i>
                </div>
                <div class="text-center">
                    <h4 class="text-xl font-semibold mb-4" style="color: #333 !important;">Announcements</h4>
                    <p class="text-slate-400 mb-6">Create and manage store announcements, offers, and important updates.</p>
                    <a href="{{ route('announcements.index') }}" class="btn bg-blue-600 hover:bg-blue-700 text-white rounded-md px-6 py-2">Manage Announcements</a>
                </div>
            </div>

            <!-- User Management -->
            <div class="group bg-white p-8 rounded-lg shadow hover:shadow-lg transition-all duration-300">
                <div class="size-16 bg-purple-600/10 rounded-lg flex items-center justify-center mx-auto mb-6">
                    <i class="uil uil-users-alt text-purple-600 text-3xl"></i>
                </div>
                <div class="text-center">
                    <h4 class="text-xl font-semibold mb-4" style="color: #333 !important;">User Management</h4>
                    <p class="text-slate-400 mb-6">Create and manage admin user accounts and permissions.</p>
                    <a href="{{ route('users.index') }}" class="btn bg-purple-600 hover:bg-purple-700 text-white rounded-md px-6 py-2">Manage Users</a>
                </div>
            </div>

            <!-- Brand Partners -->
            <div class="group bg-white p-8 rounded-lg shadow hover:shadow-lg transition-all duration-300">
                <div class="size-16 bg-orange-600/10 rounded-lg flex items-center justify-center mx-auto mb-6">
                    <i class="uil uil-award text-orange-600 text-3xl"></i>
                </div>
                <div class="text-center">
                    <h4 class="text-xl font-semibold mb-4" style="color: #333 !important;">Brand Partners</h4>
                    <p class="text-slate-400 mb-6">Manage partnerships with leading brands and suppliers.</p>
                    <a href="{{ route('brands.index') }}" class="btn bg-orange-600 hover:bg-orange-700 text-white rounded-md px-6 py-2">Manage Brands</a>
                </div>
            </div>

            <!-- System Settings -->
            <div class="group bg-white p-8 rounded-lg shadow hover:shadow-lg transition-all duration-300">
                <div class="size-16 bg-gray-600/10 rounded-lg flex items-center justify-center mx-auto mb-6">
                    <i class="uil uil-setting text-gray-600 text-3xl"></i>
                </div>
                <div class="text-center">
                    <h4 class="text-xl font-semibold mb-4" style="color: #333 !important;">System Settings</h4>
                    <p class="text-slate-400 mb-6">Configure system preferences, notifications, and security settings.</p>
                    <a href="#" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-2">Settings</a>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Quick Actions -->
<section class="relative py-10 bg-white">
    <div class="container max-w-6xl mx-auto px-6">
        <div class="bg-gradient-to-r from-gray-50 to-white rounded-2xl shadow-xl p-6">
            <div class="text-center mb-6">
                <h3 class="text-3xl font-bold mb-4" style="color: #333 !important;">Quick Actions</h3>
                <p class="text-slate-400 text-lg">Frequently used admin functions for efficient management.</p>
            </div>
            
            <div class="grid lg:grid-cols-4 md:grid-cols-2 grid-cols-1 gap-6 justify-center">
                <a href="{{ route('outlets.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-red-600 hover:bg-red-50 transition-colors duration-300">
                    <i class="uil uil-store-alt text-red-600 text-2xl mr-3"></i>
                    <span class="font-medium" style="color: #333 !important;">Add New Outlet</span>
                </a>
                
                <a href="{{ route('brands.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-green-600 hover:bg-green-50 transition-colors duration-300">
                    <i class="uil uil-plus text-green-600 text-2xl mr-3"></i>
                    <span class="font-medium" style="color: #333 !important;">Add New Brand</span>
                </a>
                
                <a href="{{ route('users.create') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-blue-600 hover:bg-blue-50 transition-colors duration-300">
                    <i class="uil uil-user-plus text-blue-600 text-2xl mr-3"></i>
                    <span class="font-medium" style="color: #333 !important;">Create New User</span>
                </a>
                
                <a href="{{ route('profile.edit') }}" class="flex items-center p-4 border border-gray-200 rounded-lg hover:border-purple-600 hover:bg-purple-50 transition-colors duration-300">
                    <i class="uil uil-user text-purple-600 text-2xl mr-3"></i>
                    <span class="font-medium" style="color: #333 !important;">Profile Settings</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- User Info & Logout -->
<section class="relative py-10 bg-gray-50">
    <div class="container max-w-4xl mx-auto px-6">
        <div class="bg-gradient-to-r from-red-600 to-red-700 rounded-2xl p-6 text-center shadow-2xl">
            <div class="text-white">
                <h4 class="text-2xl font-bold mb-4">Welcome, {{ Auth::user()->name }}!</h4>
                <p class="text-red-100 text-lg mb-8 max-w-2xl mx-auto">You're logged in as an administrator. Current session started at {{ Auth::user()->created_at->format('M d, Y H:i') }}.</p>
                
                <div class="flex justify-center space-x-6">
                    <a href="{{ route('profile.edit') }}" class="btn bg-white text-red-600 hover:bg-gray-100 rounded-md px-6 py-2 font-medium">
                        Edit Profile
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="btn bg-red-800 hover:bg-red-900 text-white border-red-800 rounded-md px-6 py-2 font-medium">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>

@endsection
