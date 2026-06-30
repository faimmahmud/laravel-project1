<!--Hero Section Start -->
<section class="hero-section hero-1 fix bg-cover"
    style="background-image: url('{{ asset('assets/img/home-1/hero/bg.jpg') }}');">

    <!-- Dynamic Shape Assets Converter -->
    <div class="left-shape">
        <img src="{{ asset('assets/img/home-1/hero/sape-2.png') }}" alt="img">
    </div>
    <div class="hero-shape">
        <img src="{{ asset('assets/img/home-1/hero/shape.png') }}" alt="img">
    </div>
    <div class="top-shape">
        <img src="{{ asset('assets/img/home-1/hero/shape-3.png') }}" alt="img">
    </div>
    <div class="right-shape">
        <img src="{{ asset('assets/img/home-1/hero/shape-4.png') }}" alt="img">
    </div>

    <div class="pagi-item">
        <div class="dot-number">
            <span class="dot-num">
                <span>03</span>
            </span>
            <span class="dot-num">
                <span>05</span>
            </span>
        </div>
    </div>

    <div class="container-fluid">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <div class="swiper hero-slider">
                    <div class="swiper-wrapper">

                        <!-- Slide 1 -->
                        <div class="swiper-slide">
                            <div class="hero-content">
                                <h6>Global Education Simplified</h6>
                                <h1>
                                    From Application to Visa – We’ve Got You Covered
                                    <a href="https://www.youtube.com/watch?v=Cn4G2lZ_g2I" class="video-btn video-popup">
                                        <i class="fa-solid fa-play"></i>
                                    </a>
                                </h1>
                                <p>
                                    We guide you through every step of the education visa process, from initial
                                    application to final approval, ensuring a smooth, hassle-free journey.
                                </p>
                                <div class="hero-button">
                                    <a href="{{ route('contact') }}" class="theme-btn">
                                        Apply now
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                    <a href="{{ route('contact') }}" class="theme-btn style-2">
                                        Book Free Consultation
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Slide 2 (কন্টেন্ট আলাদা করার জন্য টেক্সট কিছুটা পরিবর্তন করা হয়েছে) -->
                        <div class="swiper-slide">
                            <div class="hero-content">
                                <h6>Your Trusted Overseas Partner</h6>
                                <h1>
                                    Shape Your Future with World-Class Education
                                    <a href="https://www.youtube.com/watch?v=Cn4G2lZ_g2I" class="video-btn video-popup">
                                        <i class="fa-solid fa-play"></i>
                                    </a>
                                </h1>
                                <p>
                                    Explore top universities worldwide and get complete guidance on admission
                                    requirements, funding options, and career pathways.
                                </p>
                                <div class="hero-button">
                                    <a href="{{ route('contact') }}" class="theme-btn">
                                        Apply now
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                    <a href="{{ route('contact') }}" class="theme-btn style-2">
                                        Book Free Consultation
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                    </div>
                </div>
            </div>

            <div class="col-lg-6">
                <div class="swiper image-slider">
                    <div class="swiper-wrapper">
                        <!-- Slide 1 Image -->
                        <div class="swiper-slide">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/home-1/hero/man.png') }}" alt="img">
                            </div>
                        </div>
                        <!-- Slide 2 Image (যদি অন্য কোনো ছবি থাকে তবে নাম পরিবর্তন করে নিতে পারেন) -->
                        <div class="swiper-slide">
                            <div class="hero-image">
                                <img src="{{ asset('assets/img/home-1/hero/man.png') }}" alt="img">
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
