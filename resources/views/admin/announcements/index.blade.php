@extends('layouts.main')

@section('title', 'Manage Announcements - Redwave Maldives')

@section('content')

<!-- Header -->
<section class="relative pt-28 pb-16 bg-gray-50">
    <div class="container max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-bold text-4xl mb-4" style="color: #333 !important;">Manage Announcements</h1>
                <p class="text-slate-400 text-lg">Create and manage announcements for the homepage.</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('dashboard') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-dashboard mr-2"></i>Dashboard
                </a>
                <a href="{{ route('announcements.create') }}" class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-plus mr-2"></i>New Announcement
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Announcements List -->
<section class="relative py-16 bg-white">
    <div class="container max-w-7xl mx-auto px-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-white rounded-lg shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase">Title</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase">Status</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase">Color</th>
                            <th class="px-6 py-4 text-left text-sm font-medium text-gray-500 uppercase">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @forelse($announcements as $announcement)
                            <tr class="hover:bg-gray-50">
                                <td class="px-6 py-4">
                                    <div class="flex items-center">
                                        <div class="size-10 bg-{{ $announcement->color }}-600/10 rounded-lg flex items-center justify-center mr-3">
                                            <i class="uil {{ $announcement->icon }} text-{{ $announcement->color }}-600"></i>
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $announcement->title }}</div>
                                            <div class="text-sm text-gray-500">{{ Str::limit($announcement->description, 50) }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    {{ $announcement->announcement_date->format('M d, Y') }}
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full {{ $announcement->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $announcement->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td class="px-6 py-4">
                                    <span class="inline-flex px-3 py-1 text-xs font-semibold rounded-full bg-{{ $announcement->color }}-100 text-{{ $announcement->color }}-800">
                                        {{ ucfirst($announcement->color) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm space-x-2">
                                    <a href="{{ route('announcements.edit', $announcement) }}" class="text-blue-600 hover:text-blue-900">
                                        <i class="uil uil-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-600 hover:text-red-900" onclick="return confirm('Are you sure you want to delete this announcement?')">
                                            <i class="uil uil-trash-alt"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center">
                                    <div class="text-gray-500">
                                        <i class="uil uil-megaphone text-4xl mb-4"></i>
                                        <p class="text-lg">No announcements found.</p>
                                        <a href="{{ route('announcements.create') }}" class="text-red-600 hover:text-red-700 font-medium">Create your first announcement</a>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        @if($announcements->hasPages())
            <div class="mt-8">
                {{ $announcements->links() }}
            </div>
        @endif
    </div>
</section>

@endsection