@extends('layouts.no-header')

@section('title', 'Login - Admin Panel')

@section('content')
        
<!-- Hero Start -->
<section class="position-relative bg-center bg-cover" style="background-image: url('{{ asset('assets/images/1.jpeg') }}');">
    <div class="absolute inset-0 bg-slate-900/90"></div>
    <div class="container-fluid relative">
        <div class="grid grid-cols-1">
            <div class="lg:col-span-4">
                <div class="flex flex-col min-h-screen md:px-12 py-12 px-3">
                    <!-- Start Logo -->
                    <div class="text-center mx-auto">
                        <a href="{{ url('/') }}"><img src="{{ asset('assets/images/LogoWhite.png') }}" class="h-12 w-auto" alt="Redwave Logo"></a>
                    </div>
                    <!-- End Logo -->

                    <!-- Start Content -->
                    <div class="text-center my-auto">
                        <div class="w-full max-w-sm m-auto px-6 py-8 bg-white rounded-md shadow-lg shadow-slate-500">
                            <div class="grid grid-cols-1">
                                <h5 class="mb-8 text-xl font-semibold" style="color: #1e293b !important;">Admin Login</h5>
                                
                                <!-- Session Status -->
                                @if (session('status'))
                                    <div class="mb-4 font-medium text-sm text-green-600">
                                        {{ session('status') }}
                                    </div>
                                @endif

                                <form method="POST" action="{{ route('login') }}" class="ltr:text-left rtl:text-right">
                                    @csrf
                                    <div class="grid grid-cols-1">
                                        <div class="mb-4">
                                            <label class="dark:text-white" style="color: #1e293b !important;" for="email">Email Address:</label>
                                            <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-orange-600/50 rounded h-10 outline-none mt-3" style="color: #1e293b !important;" placeholder="name@example.com" required autofocus autocomplete="username">
                                            @error('email')
                                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="mb-4">
                                            <label class="dark:text-white" style="color: #1e293b !important;" for="password">Password:</label>
                                            <input id="password" type="password" name="password" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-orange-600/50 rounded h-10 outline-none mt-3" style="color: #1e293b !important;" placeholder="Password" required autocomplete="current-password">
                                            @error('password')
                                                <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span>
                                            @enderror
                                        </div>

                                        <div class="flex justify-between mb-4">
                                            <div class="flex items-center mb-0">
                                                <input class="form-checkbox size-4 appearance-none rounded border border-gray-200 accent-orange-600 checked:appearance-auto focus:border-orange-300 focus:ring focus:ring-offset-0 focus:ring-orange-200 focus:ring-opacity-50 me-2" type="checkbox" id="remember_me" name="remember">
                                                <label class="form-checkbox-label text-slate-400" for="remember_me">Remember me</label>
                                            </div>
                                            @if (Route::has('password.request'))
                                                <p class="text-slate-400 mb-0"><a href="{{ route('password.request') }}" class="text-slate-400">Forgot password ?</a></p>
                                            @endif
                                        </div>

                                        <div class="mb-4">
                                            <button type="submit" class="btn bg-orange-600 hover:bg-orange-700 border-orange-600 hover:border-orange-700 text-white rounded-md w-full">Login</button>
                                        </div>

                                        <div class="text-center">
                                            <span class="text-slate-400">Admin Access Only</span>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End Content -->

                    <!-- Start Footer -->
                    <div class="text-center">
                        <p class="text-gray-400">© <script>document.write(new Date().getFullYear())</script> Redwave Pvt Ltd. Admin Panel</p>
                    </div>
                    <!-- End Footer -->
                </div>
            </div><!--end col-->
        </div><!--end row-->
    </div><!--end container-->
</section><!--end section-->
<!-- Hero End -->

@endsection
