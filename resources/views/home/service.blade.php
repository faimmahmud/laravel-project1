@extends('layouts.master') <!-- আপনার মেইন লেআউট ফাইলের নাম অনুযায়ী -->

@section('content')
    <!-- Breadcrumb Section Start -->
    <section class="breadcrumb-wrapper fix bg-cover"
        style="background-image: url('{{ asset('assets/img/inner-page/breadcrumb.jpg') }}');">
        <div class="shape">
            <img src="{{ asset('assets/img/inner-page/shape.png') }}" alt="img">
        </div>
        <div class="container">
            <div class="page-heading">
                <h1 class="breadcrumb-title">Services</h1>
                <ul class="breadcrumb-list">
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                    <li>
                        Services
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!--Service Section Start -->
    <section class="service-section section-padding fix section-bg-1">
        <div class="container">
            <div class="section-title text-center">
                <span class="sub-title-2 wow fadeInUp">What We Offer</span>
                <h2 class="split-text-right split-text-in-right">
                    Our Immigration Services
                </h2>
            </div>
            <div class="row">
                <div class="col-xl-12">

                    <!-- Service Item 1 -->
                    <div class="service-main-item-3 fade-up-anim">
                        <div class="service-left">
                            <div class="service-image">
                                <img src="{{ asset('assets/img/home-3/service/01.jpg') }}" alt="img">
                            </div>
                            <div class="content">
                                <h3>
                                    <a href="{{ route('services.show', ['slug' => 'immigration-appeal-legal-support']) }}">Immigration
                                        Appeal & Legal Support</a>
                                </h3>
                                <p>
                                    Our experts provide professional guidance for immigration appeals and legal matters,
                                    helping clients overcome visa rejections with personalized strategies and strong case
                                    representation.
                                </p>
                            </div>
                        </div>
                        <div class="service-button">
                            <a href="{{ route('services.show', ['slug' => 'immigration-appeal-legal-support']) }}"
                                class="theme-btn">
                                read more
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Service Item 2 (Style 2 - Alternate layout) -->
                    <div class="service-main-item-3 style-2 fade-up-anim">
                        <div class="service-button">
                            <a href="{{ route('services.show', ['slug' => 'scholarship-study-grant-guidance']) }}"
                                class="theme-btn">
                                read more
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="service-left">
                            <div class="content">
                                <h3>
                                    <a href="{{ route('services.show', ['slug' => 'scholarship-study-grant-guidance']) }}">Scholarship
                                        & Study Grant Guidance</a>
                                </h3>
                                <p>
                                    We help students identify suitable scholarships and study grants, assist with
                                    applications, and provide expert guidance to maximize chances of securing financial
                                    support abroad.
                                </p>
                            </div>
                            <div class="service-image">
                                <img src="{{ asset('assets/img/home-3/service/02.jpg') }}" alt="img">
                            </div>
                        </div>
                    </div>

                    <!-- Service Item 3 -->
                    <div class="service-main-item-3 fade-up-anim">
                        <div class="service-left">
                            <div class="service-image">
                                <img src="{{ asset('assets/img/home-3/service/03.jpg') }}" alt="img">
                            </div>
                            <div class="content">
                                <h3>
                                    <a href="{{ route('services.show', ['slug' => 'permanent-residency-services']) }}">Permanent
                                        Residency (PR) Services</a>
                                </h3>
                                <p>
                                    Our PR services guide clients through every step of the residency process, including
                                    documentation, eligibility assessment, and application support, ensuring a smooth and
                                    successful approval.
                                </p>
                            </div>
                        </div>
                        <div class="service-button">
                            <a href="{{ route('services.show', ['slug' => 'permanent-residency-services']) }}"
                                class="theme-btn">
                                read more
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Service Item 4 (Style 2 - Alternate layout) -->
                    <div class="service-main-item-3 style-2 fade-up-anim">
                        <div class="service-button">
                            <a href="{{ route('services.show', ['slug' => 'citizenship-naturalization-guidance']) }}"
                                class="theme-btn">
                                read more
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                        <div class="service-left">
                            <div class="content">
                                <h3>
                                    <a
                                        href="{{ route('services.show', ['slug' => 'citizenship-naturalization-guidance']) }}">Citizenship
                                        & Naturalization Guidance</a>
                                </h3>
                                <p>
                                    We provide expert guidance for citizenship and naturalization processes, assisting
                                    clients with documentation, eligibility, and legal procedures to achieve a smooth and
                                    successful application.
                                </p>
                            </div>
                            <div class="service-image">
                                <img src="{{ asset('assets/img/home-3/service/04.jpg') }}" alt="img">
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </section>
    <!--Destination-Offer Section Start -->
    <section class="destination-offer-section section-padding fix">
        <div class="bg-image">
            <img src="{{ asset('assets/img/home-3/choose-us/bg.png') }}" alt="img">
        </div>
        <div class="container">
            <div class="section-title">
                <span class="sub-title-2 theme wow fadeInUp">Countries we offer</span>
                <h2 class="split-text-right split-text-in-right text-white">
                    Choose Your Immigration Destination
                </h2>
            </div>
            <div
                class="destination-offer-wrapper-3 fade-up-anim row g-4 g-xl-4 row-cols-xl-5 row-cols-lg-4 row-cols-md-2 row-cols-1">

                <!-- Canada -->
                <div class="col destination-offer-item">
                    <div class="choose-us-image">
                        <img src="{{ asset('assets/img/home-3/choose-us/01.jpg') }}" alt="img">
                    </div>
                    <div class="choose-us-content">
                        <div class="icon-item">
                            <div class="icon">
                                <img src="{{ asset('assets/img/home-3/choose-us/icon-1.png') }}" alt="img">
                            </div>
                            <h5>
                                <a href="{{ route('home') }}">Canada</a>
                            </h5>
                        </div>
                        <p>
                            Canada offers world-class education, diverse work paths, and permanent residency.
                        </p>
                    </div>
                </div>

                <!-- South Korea -->
                <div class="col destination-offer-item">
                    <div class="choose-us-image">
                        <img src="{{ asset('assets/img/home-3/choose-us/02.jpg') }}" alt="img">
                    </div>
                    <div class="choose-us-content">
                        <div class="icon-item">
                            <div class="icon">
                                <img src="{{ asset('assets/img/home-3/choose-us/icon-2.png') }}" alt="img">
                            </div>
                            <h5>
                                <a href="{{ route('home') }}">South Korea</a>
                            </h5>
                        </div>
                        <p>
                            Experience innovative technology, modern education networks, and rich corporate exposure.
                        </p>
                    </div>
                </div>

                <!-- France -->
                <div class="col destination-offer-item">
                    <div class="choose-us-image">
                        <img src="{{ asset('assets/img/home-3/choose-us/03.jpg') }}" alt="img">
                    </div>
                    <div class="choose-us-content">
                        <div class="icon-item">
                            <div class="icon">
                                <img src="{{ asset('assets/img/home-3/choose-us/icon-3.png') }}" alt="img">
                            </div>
                            <h5>
                                <a href="{{ route('home') }}">France</a>
                            </h5>
                        </div>
                        <p>
                            France provides premium lifestyle standards, low tuition structures, and historic culture.
                        </p>
                    </div>
                </div>

                <!-- UK -->
                <div class="col destination-offer-item">
                    <div class="choose-us-image">
                        <img src="{{ asset('assets/img/home-3/choose-us/04.jpg') }}" alt="img">
                    </div>
                    <div class="choose-us-content">
                        <div class="icon-item">
                            <div class="icon">
                                <img src="{{ asset('assets/img/home-3/choose-us/icon-2.png') }}" alt="img">
                            </div>
                            <h5>
                                <a href="{{ route('home') }}">UK</a>
                            </h5>
                        </div>
                        <p>
                            The United Kingdom opens doors to elite universities and powerful graduate career streams.
                        </p>
                    </div>
                </div>

                <!-- Germany -->
                <div class="col destination-offer-item">
                    <div class="choose-us-image">
                        <img src="{{ asset('assets/img/home-3/choose-us/05.jpg') }}" alt="img">
                    </div>
                    <div class="choose-us-content">
                        <div class="icon-item">
                            <div class="icon">
                                <img src="{{ asset('assets/img/home-3/choose-us/icon-3.png') }}" alt="img">
                            </div>
                            <h5>
                                <a href="{{ route('home') }}">Germany</a>
                            </h5>
                        </div>
                        <p>
                            Benefit from free public university tuition models and vast engineering market opportunities.
                        </p>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--Service-Visa Section Start -->
    <section class="service-visa-section fix">
        <div class="container">
            <div class="service-visa-wrapper">

                <!-- Item 1 -->
                <div class="service-visa-items">
                    <div class="top-item">
                        <h4 class="number">01</h4>
                        <h3>
                            <a href="{{ route('services.show', ['slug' => 'family-visa']) }}">Family Visa</a>
                        </h3>
                    </div>
                    <p>
                        Our Family Visa services help reunite loved ones by providing professional legal steps and fast
                        sponsorship processing.
                    </p>
                    <a href="{{ route('services.show', ['slug' => 'family-visa']) }}" class="service-button">Read
                        More</a>
                </div>

                <!-- Item 2 -->
                <div class="service-visa-items style-2">
                    <div class="top-item">
                        <h4 class="number">02</h4>
                        <h3>
                            <a href="{{ route('services.show', ['slug' => 'student-visa-guidance']) }}">Student Visa</a>
                        </h3>
                    </div>
                    <p>
                        We provide expert guidance for student visa applications, helping you clear university criteria and
                        background checks.
                    </p>
                    <a href="{{ route('services.show', ['slug' => 'student-visa-guidance']) }}"
                        class="service-button">Read More</a>
                </div>

                <!-- Item 3 -->
                <div class="service-visa-items style-2">
                    <div class="top-item">
                        <h4 class="number">03</h4>
                        <h3>
                            <a href="{{ route('services.show', ['slug' => 'business-visa']) }}">Business Visa</a>
                        </h3>
                    </div>
                    <p>
                        Expand your investment footprints abroad with our streamlined corporate and entrepreneurial visa
                        solutions.
                    </p>
                    <a href="{{ route('services.show', ['slug' => 'business-visa']) }}" class="service-button">Read
                        More</a>
                </div>

            </div>
        </div>
    </section>
    <!--Testimonial Section3 Start -->
    <section class="testimonial-section section-padding fix">
        <div class="container">
            <div class="section-title-area">
                <div class="section-title mb-0">
                    <span class="sub-title-2 wow fadeInUp">What Our Clients Say</span>
                    <h2 class="split-text-right split-text-in-right">
                        Immigration Success Stories
                    </h2>
                </div>
                <!-- কন্টাক্ট পেজের জন্য লারাভেল রাউট লিংক -->
                <a href="{{ route('contact') }}" class="theme-btn">
                    View All Reviews
                    <i class="fa-solid fa-arrow-right"></i>
                </a>
            </div>
            <div class="testimonial-wrapper-3">
                <div class="row g-4 align-items-center">
                    <div class="col-lg-4">
                        <div class="testimonial-thumb">
                            <!-- থাম্বনেইল ইমেজে লারাভেল এসেট ব্যবহার করা হয়েছে -->
                            <img src="{{ asset('assets/img/home-3/test-thumb.jpg') }}" alt="img">
                        </div>
                    </div>
                    <div class="col-lg-8">
                        <div class="testimonial-content">
                            <div class="swiper testimonial-slider-3">
                                <div class="swiper-wrapper">

                                    <!-- Slide 1 -->
                                    <div class="swiper-slide">
                                        <div class="content">
                                            <div class="star">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </div>
                                            <h3>
                                                “The team provided exceptional guidance throughout my immigration process.
                                                Their expertise, personalized support, and attention to detail ensured a
                                                smooth, stress-free experience and successful visa approval.”
                                            </h3>
                                            <div class="info-item">
                                                <div class="icon">
                                                    <i class="fa-solid fa-quote-right"></i>
                                                </div>
                                                <div class="content">
                                                    <h5>Mohammed Ali</h5>
                                                    <span>Family Visa</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                    <!-- Slide 2 (ডুপ্লিকেট টেক্সট পরিবর্তন করে নতুন রিভিউ যুক্ত করা হয়েছে) -->
                                    <div class="swiper-slide">
                                        <div class="content">
                                            <div class="star">
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                                <i class="fa-solid fa-star"></i>
                                            </div>
                                            <h3>
                                                “Securing my student visa was so simple thanks to their incredible service.
                                                They helped me with everything from university shortlisting to mock visa
                                                interviews. Highly recommended for study abroad seekers!”
                                            </h3>
                                            <div class="info-item">
                                                <div class="icon">
                                                    <i class="fa-solid fa-quote-right"></i>
                                                </div>
                                                <div class="content">
                                                    <h5>Fatima Rahman</h5>
                                                    <span>Student Visa</span>
                                                </div>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>
                            <!-- Navigation Buttons -->
                            <div class="array-buttons-3">
                                <button class="array-prev"><i class="fa-solid fa-arrow-left"></i></button>
                                <button class="array-next"><i class="fa-solid fa-arrow-right"></i></button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
