@extends('layouts.master') <!-- আপনার লেআউট ফাইলের নাম যদি app.blade.php হয়, তবে এখানে 'layouts.app' লিখবেন -->

@section('content')
    <section class="breadcrumb-wrapper fix bg-cover"
        style="background-image: url('{{ asset('assets/img/inner-page/breadcrumb.jpg') }}');">
        <!-- Dynamic Shape Asset -->
        <div class="shape">
            <img src="{{ asset('assets/img/inner-page/shape.png') }}" alt="img">
        </div>
        <div class="container">
            <div class="page-heading">
                <h1 class="breadcrumb-title">About Us</h1>
                <ul class="breadcrumb-list">
                    <li>
                        <!-- হোমপেজের লারাভেল রাউট লিংক -->
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                    <li>
                        About Us
                    </li>
                </ul>
            </div>
        </div>
    </section>
    <!--Choose-us Section3 Start -->
    <section class="intro-section section-padding fix pb-0">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <span class="sub-title-2 wow fadeInUp">Company Intro</span>
                    <h2 class="split-text-right split-text-in-right">
                        Building Pathways to Your Immigration Success
                    </h2>
                </div>
                <p>
                    We provide expert guidance, personalized solutions, and transparent processes to help you achieve your
                    immigration goals. Our dedicated team ensures a smooth journey, building pathways to your international
                    success.
                </p>
            </div>
            <div class="row">
                <div class="intro-image tp-clip-anim p-relative">
                    <!-- ইন্ট্রো ইমেজে লারাভেল এসেট ব্যবহার করা হয়েছে -->
                    <img src="{{ asset('assets/img/inner-page/intro.jpg') }}" alt="img" class="tp-anim-img"
                        data-animate="true">
                </div>
            </div>
        </div>
    </section>

    <!--About Section Start -->
    <section class="about-section section-padding fix pb-0">
        <div class="top-shape">
            <img src="{{ asset('assets/img/home-1/about/globe.png') }}" alt="img">
        </div>
        <div class="container">
            <div class="about-wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="about-image">
                            <img src="{{ asset('assets/img/home-1/about/about-1.jpg') }}" alt="img"
                                class="wow img-custom-anim-left">
                            <div class="about-image-2">
                                <img src="{{ asset('assets/img/home-1/about/about-02.jpg') }}" alt="img"
                                    class="wow img-custom-anim-right">
                            </div>
                            <div class="bg-shape">
                                <img src="{{ asset('assets/img/home-1/about/Vector.png') }}" alt="img">
                            </div>
                            <div class="plane-shape float-bob-y">
                                <img src="{{ asset('assets/img/home-1/about/plane.png') }}" alt="img">
                            </div>
                            <div class="top-shape float-bob-y">
                                <img src="{{ asset('assets/img/home-1/about/shape.png') }}" alt="img">
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="about-content">
                            <div class="section-title mb-0">
                                <span class="sub-title wow fadeInUp">About Our Consultancy</span>
                                <h2 class="split-text-right split-text-in-right">
                                    Turning Study Abroad <span>Dreams</span> Into Reality
                                </h2>
                            </div>
                            <p class="text wow fadeInUp" data-wow-delay=".3s">
                                We guide students with expert visa consulting, ensuring a smooth process from application to
                                approval, turning study abroad aspirations into life-changing opportunities for a brighter
                                future.
                            </p>
                            <div class="about-item wow fadeInUp" data-wow-delay=".5s">
                                <!-- প্রথম আইটেম -->
                                <div class="content">
                                    <span><img src="{{ asset('assets/img/home-1/icon/01.svg') }}" alt="icon"> Global
                                        Reach -</span>
                                    <p>Expanding Opportunities Worldwide</p>
                                </div>
                                <!-- দ্বিতীয় আইটেমটি প্রফেশনাল করার জন্য টেক্সট পরিবর্তন করা হয়েছে -->
                                <div class="content">
                                    <span><img src="{{ asset('assets/img/home-1/icon/01.svg') }}" alt="icon"> Expert
                                        Advice -</span>
                                    <p>Navigating Complex Visa Processes</p>
                                </div>
                            </div>
                            <ul class="list wow fadeInUp" data-wow-delay=".3s">
                                <li>
                                    <i class="fa-solid fa-chevrons-right"></i>
                                    Fastest Visa form processing with skilled immigration agents
                                </li>
                                <li>
                                    <i class="fa-solid fa-chevrons-right"></i>
                                    Partnership with International Educational Institutions
                                </li>
                            </ul>
                            <!-- স্ট্যাটিক লিংকের বদলে লারাভেল রাউট ব্যবহার করা হয়েছে -->
                            <a href="{{ route('about') }}" class="theme-btn wow fadeInUp" data-wow-delay=".5s">
                                Get Started
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!-- Choose-us-section-2 Start -->
    <section class="choose-us-section-2 section-padding fix bg-cover"
        style="background-image: url('{{ asset('assets/img/home-2/feature/bg-shape.png') }}');">
        <div class="container">
            <div class="choose-us-wrapper-2">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="choose-us-image">
                            <img src="{{ asset('assets/img/home-2/feature/02.png') }}" alt="img">
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="feature-content">
                            <div class="section-title mb-0">
                                <span class="sub-title-2 wow fadeInUp">Your Travel Made Easy</span>
                                <h2 class="split-text-right split-text-in-right">
                                    Smooth Visa Journey Guaranteed
                                </h2>
                            </div>
                            <p class="text">
                                We provide expert guidance for every visa application, ensuring smooth processing,
                                personalized support, and reliable assistance.
                            </p>

                            <!-- Box 1 -->
                            <div class="choose-us-box">
                                <div class="icon">
                                    <img src="{{ asset('assets/img/home-2/icon/01.png') }}" alt="img">
                                </div>
                                <div class="content">
                                    <h5>Expert Consultants</h5>
                                    <p>
                                        Skilled and knowledgeable visa advisors to guide you through every complex step.
                                    </p>
                                </div>
                            </div>

                            <!-- Box 2 -->
                            <div class="choose-us-box">
                                <div class="icon">
                                    <img src="{{ asset('assets/img/home-2/icon/01.png') }}" alt="img">
                                    <!-- আপনার থিমে আলাদা আইকন থাকলে যেমন icon/02.png তা পরিবর্তন করে নিতে পারেন -->
                                </div>
                                <div class="content">
                                    <h5>Personalized Support</h5>
                                    <p>
                                        Tailored legal and structural advice that matches your profile and goals perfectly.
                                    </p>
                                </div>
                            </div>

                            <!-- Box 3 -->
                            <div class="choose-us-box">
                                <div class="icon">
                                    <img src="{{ asset('assets/img/home-2/icon/01.png') }}" alt="img">
                                </div>
                                <div class="content">
                                    <h5>Transparent Process</h5>
                                    <p>
                                        Clear communication and total clarity regarding file updates, paperwork, and legal
                                        fees.
                                    </p>
                                </div>
                            </div>

                            <a href="{{ route('contact') }}" class="theme-btn">
                                Get Started Today
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!--News Section Start -->
    <section class="news-section section-padding fix pt-0">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title">
                    <span class="sub-title">Visa Tips & Guides</span>
                    <h2 class="split-text-right split-text-in-right">
                        Latest Insights & Updates
                    </h2>
                </div>
                <!-- অল নিউজ পেজের লারাভেল রাউট লিংক -->
                <a href="{{ route('news.index') }}" class="theme-btn">
                    view all articles
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="row">

                <!-- Card 1 -->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="news-card-item">
                        <div class="news-image">
                            <img src="{{ asset('assets/img/home-1/news/news-1.jpg') }}" alt="img">
                            <span>Student Visa</span>
                            <div class="news-layer-wrapper">
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-1.jpg') }}');">
                                </div>
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-1.jpg') }}');">
                                </div>
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-1.jpg') }}');">
                                </div>
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-1.jpg') }}');">
                                </div>
                            </div>
                        </div>
                        <div class="news-content">
                            <div class="list">
                                <span>Comment (08)</span>
                                <span>_ 20 August, 2026</span>
                            </div>
                            <h3>
                                <a href="{{ route('news.show', ['slug' => 'student-visa-guide']) }}">
                                    Step-by-Step Guide to Applying for a Student Visa
                                </a>
                            </h3>
                            <div class="news-bottom">
                                <div class="info-item">
                                    <img src="{{ asset('assets/img/home-1/news/client.png') }}" alt="img">
                                    <span>By Sohel</span>
                                </div>
                                <a href="{{ route('news.show', ['slug' => 'student-visa-guide']) }}" class="link-btn">
                                    View Articles <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 2 -->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="news-card-item">
                        <div class="news-image">
                            <img src="{{ asset('assets/img/home-1/news/news-2.jpg') }}" alt="img">
                            <span>Visa Finance</span>
                            <div class="news-layer-wrapper">
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-2.jpg') }}');">
                                </div>
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-2.jpg') }}');">
                                </div>
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-2.jpg') }}');">
                                </div>
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-2.jpg') }}');">
                                </div>
                            </div>
                        </div>
                        <div class="news-content">
                            <div class="list">
                                <span>Comment (05)</span>
                                <span>_ 22 August, 2026</span>
                            </div>
                            <h3>
                                <a href="{{ route('news.show', ['slug' => 'financial-documents-guide']) }}">
                                    Tips to Prepare Financial Documents for Visa Approval
                                </a>
                            </h3>
                            <div class="news-bottom">
                                <div class="info-item">
                                    <img src="{{ asset('assets/img/home-1/news/client.png') }}" alt="img">
                                    <span>By Sohel</span>
                                </div>
                                <a href="{{ route('news.show', ['slug' => 'financial-documents-guide']) }}"
                                    class="link-btn">
                                    View Articles <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Card 3 -->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="news-card-item">
                        <div class="news-image">
                            <img src="{{ asset('assets/img/home-1/news/news-3.jpg') }}" alt="img">
                            <span>Study Abroad</span>
                            <div class="news-layer-wrapper">
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-3.jpg') }}');">
                                </div>
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-3.jpg') }}');">
                                </div>
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-3.jpg') }}');">
                                </div>
                                <div class="news-layer-image"
                                    style="background-image: url('{{ asset('assets/img/home-1/news/news-3.jpg') }}');">
                                </div>
                            </div>
                        </div>
                        <div class="news-content">
                            <div class="list">
                                <span>Comment (12)</span>
                                <span>_ 25 August, 2026</span>
                            </div>
                            <h3>
                                <a href="{{ route('news.show', ['slug' => 'post-arrival-student-guide']) }}">
                                    Post-Arrival Guide: What Every Student Should Know
                                </a>
                            </h3>
                            <div class="news-bottom">
                                <div class="info-item">
                                    <img src="{{ asset('assets/img/home-1/news/client.png') }}" alt="img">
                                    <span>By Sohel</span>
                                </div>
                                <a href="{{ route('news.show', ['slug' => 'post-arrival-student-guide']) }}"
                                    class="link-btn">
                                    View Articles <i class="fa-solid fa-arrow-right"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>



    <!-- ৩. হোমপেজের তৈরি করা কমন সেকশন ইনক্লুড (ঐচ্ছিক) -->
    <!-- আপনার থিমে যদি অ্যাবাউট পেজের নিচেও ফিচার বা টেস্টীমোনিয়াল থাকে, তবে এভাবে ইনক্লুড করতে পারেন -->
    @include('home.sections.feature')
    @include('home.sections.visa-consultancy')
@endsection
