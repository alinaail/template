@extends('layouts.main')

@section('title', 'Welcome - Redwave Supermarket')

@section('content')
    <div class="min-h-screen flex items-center justify-center bg-gray-50 dark:bg-slate-800">
        <div class="text-center">
            <h1 class="text-4xl font-bold text-slate-800 dark:text-white mb-4">Welcome to Redwave</h1>
            <p class="text-slate-600 dark:text-slate-300 mb-8">Your One-Stop Shopping Destination</p>
            <a href="{{ url('/') }}" class="btn bg-orange-600 hover:bg-orange-700 border-orange-600 hover:border-orange-700 text-white rounded-md">Visit Store</a>
        </div>
    </div>
@endsection