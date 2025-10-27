<!-- resources/views/signup.blade.php -->
@extends('layouts.no-header')

@section('title', 'Signup Page')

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
                        <a href="{{ url('/') }}"><img src="{{ asset('assets/images/logo-light.png') }}" alt=""></a>
                    </div>
                    <!-- End Logo -->

                    <!-- Start Content -->
                    <div class="text-center my-auto">
                        <div class="w-full max-w-sm m-auto px-6 py-8 bg-white rounded-md shadow-lg shadow-slate-500">
                            <div class="grid grid-cols-1">
                                <h5 class="mb-8 text-xl font-semibold">Signup</h5>
                                <form class="ltr:text-left rtl:text-right">
                                    <div class="grid grid-cols-1">
                                        <div class="mb-4">
                                            <label class="dark:text-white" for="RegisterName">Your Name:</label>
                                            <input id="RegisterName" type="text" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-orange-600/50 rounded h-10 outline-none mt-3" placeholder="Harry">
                                        </div>

                                        <div class="mb-4">
                                            <label class="dark:text-white" for="LoginEmail">Email Address:</label>
                                            <input id="LoginEmail" type="email" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-orange-600/50 rounded h-10 outline-none mt-3" placeholder="name@example.com">
                                        </div>

                                        <div class="mb-4">
                                            <label class="dark:text-white" for="LoginPassword">Password:</label>
                                            <input id="LoginPassword" type="password" class="form-input w-full py-2 px-3 border border-gray-200 focus:ring-0 focus:border-orange-600/50 rounded h-10 outline-none mt-3" placeholder="Password:">
                                        </div>

                                        <div class="mb-4">
                                            <div class="flex items-center mb-0">
                                                <input class="form-checkbox size-4 appearance-none rounded border border-gray-200 accent-orange-600 checked:appearance-auto focus:border-orange-300 focus:ring focus:ring-offset-0 focus:ring-orange-200 focus:ring-opacity-50 me-2" type="checkbox" value="" id="AcceptT&C">
                                                <label class="form-checkbox-label text-slate-400" for="AcceptT&C">I Accept <a href="" class="text-orange-600">Terms And Condition</a></label>
                                            </div>
                                        </div>

                                        <div class="mb-4">
                                            <a href="" class="btn bg-orange-600 hover:bg-orange-700 border-orange-600 hover:border-orange-700 text-white rounded-md w-full">Register</a>
                                        </div>

                                        <div class="text-center">
                                            <span class="text-slate-400 me-2">Already have an account ? </span> <a href="{{ url('/login') }}" class="text-dark fw-bold">Sign in</a>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>
                    <!-- End Content -->

                    <!-- Start Footer -->
                    <div class="text-center">
                        <p class="text-gray-400">© <script>document.write(new Date().getFullYear())</script> Upwind. Design & Develop with <i class="mdi mdi-heart text-orange-700"></i> by <a href="https://shreethemes.in/" target="_blank" class="text-reset">Shreethemes</a>.</p>
                    </div>
                    <!-- End Footer -->
                </div>
            </div><!--end col-->
        </div><!--end row-->
    </div><!--end container-->
</section><!--end section-->
<!-- Hero End -->

@endsection