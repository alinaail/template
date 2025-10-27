<nav class="navbar" id="navbar">
    <div class="container flex flex-wrap items-center justify-end">
        <a class="navbar-brand relative inline-block" href="{{ url('/') }}">
            <img src="{{ asset('assets/images/LogoWhite.png') }}" class="logo-white transition-opacity duration-300 h-8 w-auto" alt="Redwave Logo">
            <img src="{{ asset('assets/images/LogoBlack.png') }}" class="logo-black transition-opacity duration-300 opacity-0 absolute top-0 left-0 h-8 w-auto" alt="Redwave Logo">
        </a>

        <div class="nav-icons flex items-center lg_992:order-2 ms-auto">
            <ul class="list-none menu-social mb-0">
                @auth
                    <li class="inline mr-3">
                        <a href="{{ route('dashboard') }}" class="nav-social-link text-white md:text-white text-gray-600 transition-colors duration-300" title="Admin Dashboard">
                            <i class="uil uil-dashboard text-xl"></i>
                        </a>
                    </li>
                    <li class="inline">
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="nav-social-link text-white md:text-white text-gray-600 transition-colors duration-300" title="Logout">
                                <i class="uil uil-sign-out-alt text-xl"></i>
                            </button>
                        </form>
                    </li>
                @endauth
                
                <li class="inline ml-3">
                    <a href="https://www.facebook.com/redwavemaldives" target="_blank" class="nav-social-link text-gray-600 md:text-white hover:text-blue-400 transition-colors duration-300" title="Follow us on Facebook">
                        <i class="uil uil-facebook-f text-xl"></i>
                    </a>
                </li>
                <li class="inline ml-3">
                    <a href="https://x.com/redwavemaldives" target="_blank" class="nav-social-link text-gray-600 md:text-white hover:text-blue-300 transition-colors duration-300" title="Follow us on X (Twitter)">
                        <i class="uil uil-twitter text-xl"></i>
                    </a>
                </li>
                <li class="inline ml-3">
                    <a href="https://www.instagram.com/redwave.mv/?hl=en" target="_blank" class="nav-social-link text-gray-600 md:text-white hover:text-pink-400 transition-colors duration-300" title="Follow us on Instagram">
                        <i class="uil uil-instagram text-xl"></i>
                    </a>
                </li>
            </ul>
            <button data-collapse="menu-collapse" type="button" class="collapse-btn inline-flex items-center ms-3 text-dark lg_992:hidden" aria-controls="menu-collapse" aria-expanded="false">
                <span class="sr-only">Navigation Menu</span>
                <i class="mdi mdi-menu mdi-24px"></i>
            </button>
        </div>

        <div class="navigation lg_992:order-1 lg_992:flex hidden" id="menu-collapse">
            <ul class="navbar-nav nav-light" id="navbar-navlist">
                <li class="nav-item">
                    <a class="nav-link active" href="#home">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#about">About us</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#vision-mission">Vision & Mission</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#outlets">Our Outlets</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#brands">Our Brands</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#announcements">News</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#contact">Contact us</a>
                </li>                       
            </ul>
        </div>
    </div>
</nav>
