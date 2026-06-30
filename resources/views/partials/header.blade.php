<!-- Preloader Start -->
<div id="preloader" class="preloader">
    <div class="animation-preloader">
        <div class="spinner"></div>

        <div class="txt-loading">
            <span data-text-preloader="V" class="letters-loading">V</span>
            <span data-text-preloader="I" class="letters-loading">I</span>
            <span data-text-preloader="S" class="letters-loading">S</span>
            <span data-text-preloader="A" class="letters-loading">A</span>
            <span data-text-preloader="W" class="letters-loading">W</span>
            <span data-text-preloader="A" class="letters-loading">A</span>
            <span data-text-preloader="Y" class="letters-loading">Y</span>
        </div>

        <p class="text-center">Loading</p>
    </div>

    <div class="loader">
        <div class="row">
            <div class="col-3 loader-section section-left">
                <div class="bg"></div>
            </div>

            <div class="col-3 loader-section section-left">
                <div class="bg"></div>
            </div>

            <div class="col-3 loader-section section-right">
                <div class="bg"></div>
            </div>

            <div class="col-3 loader-section section-right">
                <div class="bg"></div>
            </div>
        </div>
    </div>
</div>

<!-- Back To Top -->
<button id="back-top" class="back-to-top show">
    <i class="fa-regular fa-arrow-up"></i>
</button>

<!-- Mouse Cursor -->
<div class="mouseCursor cursor-outer"></div>
<div class="mouseCursor cursor-inner"></div>

<!-- Header Top -->
<div class="header-top-section">
    <div class="container-fluid">
        <div class="header-top-wrapper">

            <div class="header-left">
                <ul class="list">

                    <li class="style-2">
                        <span>Help Line</span>
                        <i class="fa-solid fa-phone"></i>
                        <a href="tel:+093783575222">+09 378 357 5222</a>
                    </li>

                    <li>
                        <i class="fa-solid fa-location-dot"></i>
                        69 Street, 5th AvenueLA, United States
                    </li>

                    <li>
                        <i class="fa-solid fa-envelope"></i>
                        <a href="mailto:info@example.com">info@example.com</a>
                    </li>

                </ul>
            </div>

            <div class="header-right">

                <div class="flag-wrap">
                    <div class="flag">
                        <i class="fa-solid fa-globe"></i>
                    </div>

                    <div class="nice-select" tabindex="0">
                        <span class="current">English</span>

                        <ul class="list">
                            <li data-value="1" class="option selected focus">
                                English
                            </li>

                            <li data-value="1" class="option">
                                Bangla
                            </li>

                            <li data-value="1" class="option">
                                Hindi
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="social-item">
                    <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                    <a href="#"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#"><i class="fa-brands fa-instagram"></i></a>
                    <a href="#"><i class="fa-brands fa-youtube"></i></a>
                </div>

            </div>

        </div>
    </div>
</div>

<!-- Offcanvas Area Start -->
<div class="fix-area">
    <div class="offcanvas__info">
        <div class="offcanvas__wrapper">
            <div class="offcanvas__content">

                <div class="offcanvas__top mb-5 d-flex justify-content-between align-items-center">

                    <div class="offcanvas__logo">
                        <a href="{{ route('home') }}">
                            <img src="{{ asset('assets/img/logo/black-logo.svg') }}" alt="logo-img">
                        </a>
                    </div>

                    <div class="offcanvas__close">
                        <button>
                            <i class="fas fa-times"></i>
                        </button>
                    </div>

                </div>
                <p class="text d-none d-xl-block">
                    Nullam dignissim, ante scelerisque the is euismod fermentum odio sem semper
                    the is erat, a feugiat leo urna eget eros. Duis Aenean a imperdiet risus.
                </p>

                <div class="mobile-menu fix mb-3"></div>

                <div class="offcanvas__contact d-xl-block">

                    <h4 class="d-xl-block">Contact Info</h4>

                    <ul class="d-xl-block">

                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon">
                                <i class="fal fa-map-marker-alt"></i>
                            </div>

                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="#">
                                    Main Street, Melbourne, Australia
                                </a>
                            </div>
                        </li>

                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-envelope"></i>
                            </div>

                            <div class="offcanvas__contact-text">
                                <a href="mailto:info@example.com">
                                    info@example.com
                                </a>
                            </div>
                        </li>

                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="fal fa-clock"></i>
                            </div>

                            <div class="offcanvas__contact-text">
                                <a target="_blank" href="#">
                                    Mon-Friday, 09:00 AM - 05:00 PM
                                </a>
                            </div>
                        </li>

                        <li class="d-flex align-items-center">
                            <div class="offcanvas__contact-icon mr-15">
                                <i class="far fa-phone"></i>
                            </div>

                            <div class="offcanvas__contact-text">
                                <a href="tel:+11002345909">
                                    +11002345909
                                </a>
                            </div>
                        </li>

                    </ul>

                    <div class="social-icon d-flex align-items-center">
                        <a href="#"><i class="fab fa-facebook-f"></i></a>
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-youtube"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>

                </div>

            </div>
        </div>
    </div>
</div>

<div class="offcanvas__overlay"></div>

<!-- Header Section Start -->
<header id="header-sticky" class="header-1">

    <div class="container-fluid">

        <div class="mega-menu-wrapper">

            <div class="header-main">

                <div class="header-left">

                    <div class="logo">
                        <a href="{{ route('home') }}" class="header-logo-2">
                            <img src="{{ asset('assets/img/logo/black-logo.svg') }}" alt="logo-img">
                        </a>
                    </div>

                    <div class="mean__menu-wrapper">

                        <div class="main-menu">

                            <nav id="mobile-menu">

                                <ul>

                                    <li class="has-dropdown active menu-thumb">
                                        <a href="{{ route('home') }}">
                                            Home
                                        </a>

                                        <ul class="submenu has-homemenu">
                                            <li>
                                                <div class="homemenu-items">
                                                    <div class="homemenu">
                                                        <div class="homemenu-thumb">
                                                            <img src="{{ asset('assets/img/header/home-1.jpg') }}"
                                                                alt="img">
                                                            <div class="demo-button">
                                                                <a href="{{ route('home') }}" class="theme-btn">
                                                                    Multi Page
                                                                    <i class="fa-solid fa-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="homemenu-content text-center">
                                                            <h4 class="homemenu-title">
                                                                Home 01
                                                            </h4>
                                                        </div>
                                                    </div>

                                                    <div class="homemenu">
                                                        <div class="homemenu-thumb mb-15">
                                                            <img src="{{ asset('assets/img/header/home-2.jpg') }}"
                                                                alt="img">
                                                            <div class="demo-button">
                                                                <a href="#" class="theme-btn">
                                                                    Multi Page
                                                                    <i class="fa-solid fa-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="homemenu-content text-center">
                                                            <h4 class="homemenu-title">
                                                                Home 02
                                                            </h4>
                                                        </div>
                                                    </div>

                                                    <div class="homemenu">
                                                        <div class="homemenu-thumb mb-15">
                                                            <img src="{{ asset('assets/img/header/home-3.jpg') }}"
                                                                alt="img">
                                                            <div class="demo-button">
                                                                <a href="#" class="theme-btn">
                                                                    Multi Page
                                                                    <i class="fa-solid fa-arrow-right"></i>
                                                                </a>
                                                            </div>
                                                        </div>
                                                        <div class="homemenu-content text-center">
                                                            <h4 class="homemenu-title">
                                                                Home 03
                                                            </h4>
                                                        </div>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>

                                    <li class="has-dropdown active d-xl-none">
                                        <a href="{{ route('home') }}" class="border-none">
                                            Home
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="{{ route('home') }}">Home 01</a></li>
                                            <li><a href="#">Home 02</a></li>
                                            <li><a href="#">Home 03</a></li>
                                        </ul>
                                    </li>

                                    <li>
                                        <a href="{{ url('/about') }}">About Us</a>
                                    </li>

                                    <li class="has-dropdown">
                                        <a href="#">
                                            Pages
                                        </a>

                                        <ul class="submenu">
                                            <!-- Service Dropdown -->
                                            <li class="has-dropdown">
                                                <a href="#">
                                                    Service
                                                    <i class="fas fa-angle-right"></i>
                                                </a>
                                                <ul class="submenu">
                                                    <li><a href="{{ route('services.index') }}">Service</a></li>
                                                    <li><a
                                                            href="{{ route('services.show', ['slug' => 'immigration-appeal-legal-support']) }}">Service
                                                            Details</a></li>
                                                </ul>
                                            </li>

                                            <!-- Country List Dropdown -->
                                            <li class="has-dropdown">
                                                <a href="#">
                                                    Country List
                                                    <i class="fas fa-angle-right"></i>
                                                </a>
                                                <ul class="submenu">
                                                    <li><a href="{{ url('/country-list') }}">Country List</a></li>
                                                    <li><a href="{{ url('/country-details') }}">Country Details</a>
                                                    </li>
                                                </ul>
                                            </li>

                                            <!-- Other Static Links -->
                                            <li><a href="{{ url('/pricing') }}">Our Pricing</a></li>
                                            <li><a href="{{ url('/appointment') }}">Appointment</a></li>
                                            <li><a href="{{ url('/404') }}">404 Page</a></li>
                                            <li><a href="{{ url('/coming-soon') }}">Coming Soon</a></li>
                                        </ul>
                                    </li>

                                    <li class="has-dropdown">
                                        <a href="{{ url('/visa') }}">
                                            VISA
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('/country-list') }}">Visa List</a></li>
                                            <li><a href="{{ url('/country-details') }}">Visa Details</a></li>
                                        </ul>
                                    </li>

                                    <li class="has-dropdown">
                                        <a href="{{ url('/blog') }}">
                                            Blog
                                        </a>
                                        <ul class="submenu">
                                            <li><a href="{{ url('/news-grid') }}">Blog Grid</a></li>
                                            <li><a href="{{ url('/news') }}">Blog Standard</a></li>
                                            <li><a href="{{ url('/news-details') }}">Blog Details</a></li>
                                        </ul>
                                    </li>

                                    <!-- dynamic login / dashboard button start -->
                                    @if (Route::has('login'))
                                        @auth
                                            @if (auth()->user()->role === 'admin')
                                                <li>
                                                    <a href="{{ route('admin.dashboard') }}">Login</a>
                                                </li>
                                            @elseif(auth()->user()->role === 'manager')
                                                <li>
                                                    <a href="{{ route('manager.dashboard') }}">Login</a>
                                                </li>
                                            @else
                                                <li>
                                                    <a href="{{ route('user.dashboard') }}">Login</a>
                                                </li>
                                            @endif
                                        @else
                                            <li>
                                                <a href="{{ route('login') }}">Login</a>
                                            </li>
                                        @endauth
                                    @endif
                                    <!-- dynamic login / dashboard button end -->

                                    <li>
                                        <a href="{{ url('/contact') }}">Contact Us</a>
                                    </li>



                                </ul>
                            </nav>

                        </div>
                    </div>
                </div>

                <div class="header-right d-flex align-items-center mt-0">

                    <div class="header-call-item">

                        <a href="#" class="main-header__search search-toggler">
                            <i class="fa-regular fa-magnifying-glass"></i>
                        </a>

                        <a href="{{ url('/contact') }}" class="theme-btn">
                            Apply now
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>

                        <div class="header__hamburger my-auto">
                            <div class="sidebar__toggle">
                                <i class="fa-solid fa-bars-staggered"></i>
                            </div>
                        </div>

                    </div>

                </div>

            </div>
        </div>
    </div>
</header>

<!-- Search Area Start -->
<div class="search-popup">

    <div class="search-popup__overlay search-toggler"></div>

    <div class="search-popup__content">

        <form role="search" method="get" class="search-popup__form" action="#">

            <input type="text" id="search" name="search" placeholder="Search Here...">

            <button type="submit" class="search-btn" aria-label="Search">

                <span>
                    <i class="fa-regular fa-magnifying-glass"></i>
                </span>

            </button>

        </form>

    </div>

</div>
