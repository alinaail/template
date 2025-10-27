@extends('layouts.main')

@section('title', 'Manage Outlets - Redwave Maldives')

@section('content')

<!-- Header -->
<section class="relative pt-28 pb-16 bg-gray-50">
    <div class="container max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center">
            <div>
                <h1 class="font-bold text-4xl mb-4" style="color: #333 !important;">Manage Outlets</h1>
                <p class="text-slate-400 text-lg">Manage all Redwave outlet locations and details.</p>
            </div>
            <div class="flex space-x-4">
                <a href="{{ route('dashboard') }}" class="btn bg-gray-600 hover:bg-gray-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-dashboard mr-2"></i>Dashboard
                </a>
                <a href="{{ route('outlets.create') }}" class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                    <i class="uil uil-plus mr-2"></i>New Outlet
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Content -->
<section class="relative py-16 bg-white">
    <div class="container max-w-7xl mx-auto px-6">
        <div class="bg-white rounded-lg shadow-sm border">
            <div class="p-6">
                @if (session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                        {{ session('success') }}
                    </div>
                @endif

                @if($outlets->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Image</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Name</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Address</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Phone</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Opening Hours</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Sort Order</th>
                                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="bg-white divide-y divide-gray-200">
                                @foreach($outlets as $outlet)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($outlet->image)
                                                <img src="{{ asset('storage/' . $outlet->image) }}" 
                                                     alt="{{ $outlet->name }}" 
                                                     class="w-12 h-12 rounded-lg object-cover">
                                            @else
                                                <div class="w-12 h-12 bg-gray-100 rounded-lg flex items-center justify-center">
                                                    <i class="uil uil-store text-gray-400"></i>
                                                </div>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            <div class="text-sm font-medium text-gray-900">{{ $outlet->name }}</div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <div class="text-sm text-gray-500 max-w-xs">{{ Str::limit($outlet->address, 50) }}</div>
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $outlet->phone ?? '-' }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $outlet->opening_hours }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap">
                                            @if($outlet->is_active)
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                                    Active
                                                </span>
                                            @else
                                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                                    Inactive
                                                </span>
                                            @endif
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                            {{ $outlet->sort_order }}
                                        </td>
                                        <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                            <div class="flex space-x-2">
                                                <a href="{{ route('outlets.edit', $outlet) }}" 
                                                   class="text-blue-600 hover:text-blue-900">
                                                    <i class="uil uil-edit text-lg"></i>
                                                </a>
                                                <form action="{{ route('outlets.destroy', $outlet) }}" 
                                                      method="POST" 
                                                      class="inline"
                                                      onsubmit="return confirm('Are you sure you want to delete this outlet?');">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="text-red-600 hover:text-red-900">
                                                        <i class="uil uil-trash text-lg"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            </table>
                        </table>
                    </div>
                @else
                    <div class="text-center py-12">
                        <div class="size-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                            <i class="uil uil-store text-gray-400 text-3xl"></i>
                        </div>
                        <h3 class="text-xl font-semibold text-gray-600 mb-2">No Outlets Found</h3>
                        <p class="text-gray-500 mb-6">Start by adding your first outlet location.</p>
                        <a href="{{ route('outlets.create') }}" class="btn bg-red-600 hover:bg-red-700 text-white rounded-md px-6 py-3">
                            <i class="uil uil-plus mr-2"></i>Add First Outlet
                        </a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@endsection