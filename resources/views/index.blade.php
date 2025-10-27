@extends('layouts.main')

@section('title', 'Index Page')

@section('content')

@include('includes.navbar-light')
        
<section class="py-36 lg:py-64 w-full table relative bg-center bg-cover" style="background-image: url('{{ asset('assets/images/3.jpeg') }}');" id="home">
    <div class="absolute inset-0 bg-slate-900/80"></div>
    <div class="container relative">
        <div class="grid grid-cols-1 mt-12">
            <h4 class="text-white lg:text-5xl text-4xl lg:leading-normal leading-normal font-medium mb-7 position-relative">Your One-Stop Shopping Destination <br>For <span class="typewrite relative text-type-element" data-period="1000" data-type='[ "Fresh Groceries", "Quality Products", "Everyday Essentials", "Family Needs"]'></span></h4>
        
            <p class="text-white opacity-50 mb-0 max-w-2xl text-lg">Discover convenience and quality at Redwave Supermarket Chain. From fresh produce to household essentials, we bring you the best shopping experience across the Maldives.</p>
        
            <div class="relative mt-10">
                <a href="https://www.redwave.mv" target="_blank" class="btn bg-orange-600 hover:bg-orange-700 border-orange-600 hover:border-orange-700 text-white rounded-md">Online Store</a>
            </div>
        </div>
    </div>
</section>

<section class="relative md:py-24 py-16 bg-gray-50" id="about">
    <div class="container relative">
        <div class="grid grid-cols-1 lg:grid-cols-12 md:grid-cols-2 gap-10 items-center">
            @include('includes.Index.about')
        </div>
    </div>
</section>

<section class="relative md:py-14 py-12 pb-10" style="background: linear-gradient(135deg, #1f2937 0%, #111827 50%, #0f172a 100%);" id="vision-mission">
    <div class="absolute inset-0 opacity-20 bg-center bg-no-repeat bg-contain" style="background-image: url('{{ asset('assets/images/map.png') }}');"></div>
    
    <div class="container lg mx-auto text-center relative z-10">
        <div class="grid grid-cols-1 lg:grid-cols-1 md:grid-cols-1 pb-8 items-center">
            <div>
                <h6 class="text-orange-600 text-base font-medium uppercase mb-2">Our Commitment</h6>
                <h3 class="mb-4 md:text-2xl text-xl font-semibold md:mb-0 text-white">Vision & Mission</h3>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 md:grid-cols-2 gap-6">
            @include('includes.Index.mission')
        </div>
    </div>
</section>

<section class="relative md:py-24 py-16 bg-white" id="outlets">
    <div class="container">
        <div class="grid grid-cols-1 pb-8 text-center">
            <h6 class="text-red-600 text-base font-medium uppercase mb-2">Our Outlets</h6>
            <h3 class="mb-4 md:text-2xl text-xl font-medium text-slate-500">Conveniently Located Across Maldives</h3>

            <p class="text-slate-400 max-w-xl mx-auto">Visit our modern retail outlets designed to serve you better with quality products and exceptional service.</p>
        </div><!--end grid-->

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6 mt-8">
            
            <!-- includes/Index/outlets.blade.php -->
            @include('includes.Index.outlets')

        </div><!--end grid-->
    </div><!--end container-->
</section><!--end section-->
<!-- End Outlets -->

<!-- Start -->
<section class="relative md:py-24 py-16 bg-gray-50" id="brands">
    <div class="container">
        <div class="grid grid-cols-1 pb-8 text-center">
            <h6 class="text-orange-600 text-base font-medium uppercase mb-2">Our Brands</h6>
            <h3 class="mb-4 md:text-2xl text-xl font-medium text-slate-500">From all over the world</h3>

            <p class="text-slate-400 max-w-xl mx-auto">We source the finest products from renowned brands globally.</p>
        </div><!--end grid-->

        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-6 gap-4 md:gap-6 mt-8">
            
            <!-- includes/Index/brands.blade.php -->
            @include('includes.Index.brands')

        </div><!--end grid-->
    </div><!--end container-->
</section><!--end section-->
<!-- End -->

{{-- <!-- Start -->
<section class="py-24 w-full table relative bg-center bg-cover" style="background-image: url('{{ asset('assets/images/bg/cta.png') }}');">
    <div class="absolute inset-0 bg-slate-900/80"></div>
    <div class="container relative">
        
        <!-- includes/Index/cta.blade.php -->
        @include('includes.Index.cta')

    </div><!--end container-->
</section><!--end section-->
<!-- End --> --}}

{{-- <!-- start -->
<section class="relative md:py-24 py-16 bg-gray-50" id="testi">
    <div class="container">
        <div class="grid grid-cols-1 pb-8 text-center">
            <h6 class="text-orange-600 text-base font-medium uppercase mb-2">Testimonial</h6>
            <h3 class="mb-4 md:text-2xl text-xl font-medium text-slate-500">Client's Review</h3>

            <p class="text-slate-400 max-w-xl mx-auto">Launch your campaign and benefit from our expertise on designing and managing conversion centered Tailwind CSS html page.</p>
        </div><!--end grid-->
        
        <div class="grid grid-cols-1 mt-8 relative">
            <div class="tiny-two-item">
                
                <!-- includes/Index/review.blade.php -->
                @include('includes.Index.review')

            </div>
        </div><!--end grid-->
    </div><!--end container-->
</section><!--end section-->
<!-- End --> --}}

{{-- <!-- start -->
<section class="relative md:py-24 py-16" id="pricing">
    <div class="container">
        <div class="grid grid-cols-1 pb-8 text-center">
            <h6 class="text-orange-600 text-base font-medium uppercase mb-2">Pricing</h6>
            <h3 class="mb-4 md:text-2xl text-xl font-medium text-slate-500">Comfortable Rates</h3>

            <p class="text-slate-400 max-w-xl mx-auto">Launch your campaign and benefit from our expertise on designing and managing conversion centered Tailwind CSS html page.</p>
        </div><!--end grid-->
        
        <div class="flex flex-wrap">
            
            <!-- includes/Index/pricing.blade.php -->
            @include('includes.Index.pricing')

        </div>
        <div class="flex justify-center text-slate-400 mt-2"><span class="text-orange-600">*</span>No credit card required</div>
    </div><!--end container-->
</section><!--end section-->
<!-- End --> --}}

{{-- <!-- Start -->
<section class="relative md:py-24 py-16 bg-gray-50" id="team">
    <div class="container">
        <div class="grid grid-cols-1 pb-8 text-center">
            <h6 class="text-orange-600 text-base font-medium uppercase mb-2">Our Team</h6>
            <h3 class="mb-4 md:text-2xl text-xl font-medium text-slate-500">Creative Minds</h3>

            <p class="text-slate-400 max-w-xl mx-auto">Launch your campaign and benefit from our expertise on designing and managing conversion centered Tailwind CSS html page.</p>
        </div><!--end grid-->

        <div class="grid grid-cols-1 lg:grid-cols-4 md:grid-cols-2 gap-6 mt-8">
            
            <!-- includes/Index/team.blade.php -->
            @include('includes.Index.team')

        </div><!--end grid-->
    </div><!--end container-->

    <div class="container mt-12">
        <div class="grid grid-cols-2 md:grid-cols-4">
            
            <!-- includes/Index/counter-box.blade.php -->
            @include('includes.Index.counter-box')

        </div><!--end grid-->
    </div><!--end container-->

    <div class="container mt-12">
        <div class="grid md:grid-cols-6 grid-cols-2 justify-center gap-8">
            
            <!-- includes/Index/business-partner.blade.php -->
            @include('includes.Index.business-partner')

        </div><!--end grids-->
    </div><!--end container-->
</section><!--end section-->
<!-- End --> --}}

{{-- <!-- Start -->
<section class="relative md:py-24 py-16" id="blog">
    <div class="container">
        <div class="grid grid-cols-1 pb-8 text-center">
            <h6 class="text-orange-600 text-base font-medium uppercase mb-2">Blogs</h6>
            <h3 class="mb-4 md:text-2xl text-xl font-medium text-slate-500">Latest News</h3>

            <p class="text-slate-400 max-w-xl mx-auto">Launch your campaign and benefit from our expertise on designing and managing conversion centered Tailwind CSS html page.</p>
        </div><!--end grid-->

        <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 gap-6 mt-8">
            
            <!-- includes/Index/blog.blade.php -->
            @include('includes.Index.blog')

        </div><!--end grid-->
    </div><!--end container-->
</section><!--end section-->
<!-- End --> --}}

<!-- Start Announcements -->
<section class="relative md:py-24 py-16 bg-gray-50" id="announcements">
    <div class="container">
        <div class="grid grid-cols-1 pb-8 text-center">
            <h6 class="text-orange-600 text-base font-medium uppercase mb-2">Stay Updated</h6>
            <h3 class="mb-4 md:text-2xl text-xl font-semibold text-slate-500">Latest Announcements</h3>
            <p class="text-slate-400 max-w-xl mx-auto">Stay informed about our latest offers, new product arrivals, and important updates from Redwave Supermarket.</p>
        </div><!--end grid-->

        <div class="grid grid-cols-1 lg:grid-cols-3 md:grid-cols-2 gap-6 mt-8">
            @forelse($announcements as $announcement)
                <div class="bg-white rounded-lg shadow-sm hover:shadow-xl transition duration-500 overflow-hidden group p-6">
                    <div class="flex items-center mb-4">
                        <div class="size-12 bg-{{ $announcement->color }}-600/10 rounded-lg flex items-center justify-center mr-4">
                            <i class="uil {{ $announcement->icon }} text-{{ $announcement->color }}-600 text-xl"></i>
                        </div>
                        <div>
                            <h5 class="text-lg font-semibold" style="color: #1e293b !important;">{{ $announcement->title }}</h5>
                            <span class="text-sm text-{{ $announcement->color }}-600 font-medium">{{ $announcement->announcement_date->format('M d, Y') }}</span>
                        </div>
                    </div>
                    <p class="text-slate-400 mb-4">{{ $announcement->description }}</p>
                    @if($announcement->link_url && $announcement->link_text)
                        <a href="{{ $announcement->link_url }}" 
                           @if(str_contains($announcement->link_url, 'http')) target="_blank" @endif 
                           class="text-{{ $announcement->color }}-600 hover:text-{{ $announcement->color }}-700 font-medium text-sm">
                            {{ $announcement->link_text }} 
                            <i class="uil {{ str_contains($announcement->link_url, 'http') ? 'uil-external-link-alt' : 'uil-arrow-right' }}"></i>
                        </a>
                    @endif
                </div>
            @empty
                <div class="col-span-full text-center py-12">
                    <div class="size-20 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <i class="uil uil-megaphone text-gray-400 text-3xl"></i>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-600 mb-2">No Announcements Yet</h3>
                    <p class="text-gray-500">Check back soon for the latest updates and offers!</p>
                </div>
            @endforelse
        </div><!--end grid-->
    </div><!--end container-->
</section><!--end section-->
<!-- End Announcements -->

<!-- Start -->
<section class="relative md:py-24 py-16 bg-gray-50" id="contact">
    <div class="container">
        <div class="grid grid-cols-1 pb-8 text-center">
            <h6 class="text-orange-600 text-base font-medium uppercase mb-2">Contact us</h6>
            <h3 class="mb-4 md:text-2xl text-xl font-medium text-slate-500">Get In Touch !</h3>

            <p class="text-slate-400 max-w-xl mx-auto">Have questions about our products, services, or store locations? We're here to help you with all your shopping needs across the Maldives.</p>
        </div><!--end grid-->

        <div class="grid grid-cols-1 lg:grid-cols-12 md:grid-cols-2 mt-8 items-center gap-6">
            
            <!-- includes/Index/contact.blade.php -->
            @include('includes.Index.contact')

        </div><!--end grid-->
    </div><!--end container-->
</section><!--end section-->
<!-- End -->

@endsection