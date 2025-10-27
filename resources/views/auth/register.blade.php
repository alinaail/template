@extends('layouts.no-header')

@section('title', 'Register - Redwave Maldives')

@section('content')
        
<!-- Hero Start -->
<section class="position-relative bg-center bg-cover" style="background-image: url('{{ asset('assets/images/bg/auth.jpg') }}');">
    <div class="absolute inset-0 bg-slate-900/90"></div>
    <div class="container-fluid relative">
        <div class="grid grid-cols-1">
            <div class="lg:col-span-4">
                <div class="flex flex-col min-h-screen md:px-12 py-12 px-3">
                    <!-- Start Logo -->
                    <div class="text-center mx-auto">
                        <a href="{{ url('/') }}"><img src="{{ asset('assets/images/logo-light.png') }}" alt="Redwave Maldives"></a>
                    </div>
                    <!-- End Logo -->

                    <!-- Start Content -->
                    <div class="text-center my-auto">
                        <div class="w-full max-w-sm m-auto px-6 py-8 bg-white rounded-md shadow-lg shadow-slate-500">
                            <div class="grid grid-cols-1">
                                <h5 class="mb-8 text-xl font-semibold" style="color: #333 !important;">Create Account</h5>
                                
                                <!-- Display Session Status -->
                                @if (session('status'))
                                    <div class="mb-4 font-medium text-sm text-green-600">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('register') }}" class="ltr:text-left rtl:text-right">
                                    @csrf
                                    <div class="grid grid-cols-1">
                                        <div class="mb-4">
                                            <label class="dark:text-white" for="name" style="color: #333 !important;">Your Name:</label>
                                            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus autocomplete="name" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-red-600/50 rounded h-10 outline-none mt-3" style="color: #333 !important;" placeholder="Enter your full name">
                                            @error('name')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-4">
                                            <label class="dark:text-white" for="email" style="color: #333 !important;">Email Address:</label>
                                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="username" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-red-600/50 rounded h-10 outline-none mt-3" style="color: #333 !important;" placeholder="name@example.com">
                                            @error('email')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-4">
                                            <label class="dark:text-white" for="password" style="color: #333 !important;">Password:</label>
                                            <input id="password" name="password" type="password" required autocomplete="new-password" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-red-600/50 rounded h-10 outline-none mt-3" style="color: #333 !important;" placeholder="Enter password">
                                            @error('password')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-4">
                                            <label class="dark:text-white" for="password_confirmation" style="color: #333 !important;">Confirm Password:</label>
                                            <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-red-600/50 rounded h-10 outline-none mt-3" style="color: #333 !important;" placeholder="Confirm password">
                                            @error('password_confirmation')
                                                <div class="text-red-600 text-sm mt-1">{{ $message }}</div>
                                            @enderror
                                        </div>

                                        <div class="mb-4">
                                            <button type="submit" class="btn bg-red-600 hover:bg-red-700 border-red-600 hover:border-red-700 text-white rounded-md w-full">Create Account</button>
                                        </div>

                                        <div class="text-center">
                                            <span class="text-slate-400 me-2">Already have an account?</span> 
                                            <a href="{{ route('login') }}" class="text-red-600 font-semibold hover:text-red-700">Sign In</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End Content -->

                    <!-- Start Footer -->
                    <div class="text-center">
                        <p class="text-gray-400">© <script>document.write(new Date().getFullYear())</script> Redwave Maldives. Powering retail excellence across the Maldives.</p>
                    </div>
                    <!-- End Footer -->
                </div>
            </div><!--end col-->
        </div><!--end row-->
    </div><!--end container-->
</section><!--end section-->
<!-- Hero End -->

@endsection
