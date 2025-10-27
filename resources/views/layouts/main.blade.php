<!-- resources/views/layouts/main.blade.php -->

<!DOCTYPE html>
<html lang="en" class="light scroll-smooth" dir="ltr">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Redwave Maldives - Leading Supermarket Chain</title>
        <meta name="description" content="Redwave Maldives - Your trusted supermarket chain delivering quality products and exceptional service across the Maldives.">
        <meta name="keywords" content="supermarket, grocery, Maldives, retail, shopping, food, quality products, Redwave">
        <meta name="author" content="Redwave Maldives">
        <meta name="website" content="https://redwavemaldives.com">
        <meta name="email" content="info@redwavemaldives.com">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="version" content="2.1.0">
        <!-- favicon -->
        <link href="{{ asset('assets/images/favicon.ico') }}" rel="shortcut icon">

        <!-- Css -->
        <link href="{{ asset('assets/libs/tobii/css/tobii.min.css') }}" rel="stylesheet">
        <link href="{{ asset('assets/libs/tiny-slider/tiny-slider.css') }}" rel="stylesheet">
        <!-- Main Css -->
        <link href="{{ asset('assets/libs/@iconscout/unicons/css/line.css') }}" type="text/css" rel="stylesheet">
        <link href="{{ asset('assets/libs/@mdi/font/css/materialdesignicons.min.css') }}" rel="stylesheet" type="text/css">
        @vite('resources/css/app.css')
        <link rel="stylesheet" href="{{ asset('assets/css/tailwind.css') }}">

    </head>
    
    <body class="font-rubik text-base">

        <!-- Main Content -->
        <div class="content">
            @yield('content')
        </div>

        <!-- includes/footer.blade.php -->
        @include('includes.footer')

        <!-- Back to top -->
        <a href="#" onclick="topFunction()" id="back-to-top" class="back-to-top fixed hidden text-lg rounded-full z-10 bottom-5 right-5 size-8 text-center bg-orange-600 text-white leading-8"><i class="mdi mdi-arrow-up"></i></a>
        <!-- Back to top -->

        {{-- <!-- Switcher -->
        <div class="fixed top-1/4 -right-2 z-3">
            <span class="relative inline-block rotate-90">
                <input type="checkbox" class="checkbox opacity-0 absolute" id="chk" />
                <label class="label bg-slate-900 shadow-sm cursor-pointer rounded-full flex justify-between items-center p-1 w-14 h-8" for="chk">
                    <i class="uil uil-moon text-[20px] text-yellow-500"></i>
                    <i class="uil uil-sun text-[20px] text-yellow-500"></i>
                    <span class="ball bg-white rounded-full absolute top-[2px] left-[2px] size-7"></span>
                </label>
            </span>
        </div> --}}
        <!-- Switcher -->

        {{-- <!-- LTR & RTL Mode Code -->
        <div class="fixed top-1/3 -right-3 z-50">
            <a href="" id="switchRtl">
                <span class="py-1 px-3 relative inline-block rounded-t-md -rotate-90 bg-white text-slate-900 shadow-md font-semibold rtl:block ltr:hidden">LTR</span>
                <span class="py-1 px-3 relative inline-block rounded-t-md -rotate-90 bg-white text-slate-900 shadow-md font-semibold ltr:block rtl:hidden">RTL</span>
            </a>
        </div>
        <!-- LTR & RTL Mode Code --> --}}

        <!-- JAVASCRIPTS -->
        <script src="{{ asset('assets/libs/gumshoejs/gumshoe.polyfills.min.js') }}"></script>
        <script src="{{ asset('assets/js/easy_background.js') }}"></script>
        <script src="{{ asset('assets/libs/tobii/js/tobii.min.js') }}"></script>
        <script src="{{ asset('assets/libs/tiny-slider/min/tiny-slider.js') }}"></script>
        <script src="{{ asset('assets/libs/jarallax/jarallax.min.js') }}"></script>
        <script src="{{ asset('assets/js/plugins.init.js') }}"></script>
        <script src="{{ asset('assets/js/app.js') }}"></script>
        <!-- JAVASCRIPTS -->

        <script>
            easy_background("#home2",
                {
                    slide: ["{{ asset('assets/images/bg/01.png') }}", "{{ asset('assets/images/bg/02.png') }}", "{{ asset('assets/images/bg/03.png') }}"],
                    delay: [4000, 4000, 4000]
                }
            );
        </script>

        <script>
            easy_background("#home3",
                {
                    slide: ["{{ asset('assets/images/bg/1.jpg') }}", "{{ asset('assets/images/bg/2.jpg') }}", "{{ asset('assets/images/bg/3.jpg') }}"],
                    delay: [4000, 4000, 4000]
                }
            );
        </script>

        <script>
            // Logo and social links scroll transition
            window.addEventListener('scroll', function() {
                const navbar = document.getElementById('navbar');
                const logoWhite = document.querySelector('.logo-white');
                const logoBlack = document.querySelector('.logo-black');
                const socialLinks = document.querySelectorAll('.nav-social-link');
                const scrollY = window.scrollY;
                const isMobile = window.innerWidth < 768; // md breakpoint

                if (scrollY > 50) {
                    // Scrolled down - show black logo, hide white logo
                    logoWhite.style.opacity = '0';
                    logoBlack.style.opacity = '1';
                    navbar.classList.add('bg-white', 'shadow-lg', 'dark:bg-slate-900');
                    navbar.classList.remove('bg-transparent');
                    
                    // Change social links color based on screen size
                    socialLinks.forEach(link => {
                        if (isMobile) {
                            // Mobile: change to orange when scrolled
                            link.classList.remove('text-gray-600', 'text-white');
                            link.classList.add('text-orange-600');
                        } else {
                            // Desktop: change to orange when scrolled
                            link.classList.remove('text-white', 'text-gray-600');
                            link.classList.add('text-orange-600');
                        }
                    });
                } else {
                    // At top - show white logo, hide black logo
                    logoWhite.style.opacity = '1';
                    logoBlack.style.opacity = '0';
                    navbar.classList.remove('bg-white', 'shadow-lg', 'dark:bg-slate-900');
                    navbar.classList.add('bg-transparent');
                    
                    // Change social links to initial color based on screen size
                    socialLinks.forEach(link => {
                        if (isMobile) {
                            // Mobile: gray at top
                            link.classList.remove('text-white', 'text-orange-600');
                            link.classList.add('text-gray-600');
                        } else {
                            // Desktop: white at top
                            link.classList.remove('text-gray-600', 'text-orange-600');
                            link.classList.add('text-white');
                        }
                    });
                }
            });

            // Handle resize events to update colors when switching between mobile/desktop
            window.addEventListener('resize', function() {
                const socialLinks = document.querySelectorAll('.nav-social-link');
                const isMobile = window.innerWidth < 768;
                const scrollY = window.scrollY;
                
                socialLinks.forEach(link => {
                    // Reset classes
                    link.classList.remove('text-white', 'text-gray-600', 'text-orange-600');
                    
                    if (scrollY > 50) {
                        // Scrolled state - both mobile and desktop use orange
                        link.classList.add('text-orange-600');
                    } else {
                        // Top state
                        link.classList.add(isMobile ? 'text-gray-600' : 'text-white');
                    }
                });
            });
        </script>

    </body>
</html>