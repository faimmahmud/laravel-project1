@extends('layouts.master') <!-- আপনার মেইন লেআউট ফাইলের নাম অনুযায়ী -->

@section('content')
    <!-- Breadcrumb-Wrapper Section Start -->
    <section class="breadcrumb-wrapper fix bg-cover"
        style="background-image: url('{{ asset('assets/img/inner-page/breadcrumb.jpg') }}');">
        <div class="shape">
            <img src="{{ asset('assets/img/inner-page/shape.png') }}" alt="img">
        </div>
        <div class="container">
            <div class="page-heading">
                <h1 class="breadcrumb-title">Contact Us</h1>
                <ul class="breadcrumb-list">
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                    <li>
                        Contact Us
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Contact Info Cards Section Start -->
    <section class="contact-us-section-3 section-padding fix">
        <div class="container">
            <div class="row g-4">

                <!-- Card 1: Location -->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="contact-icon-item">
                        <div class="icon">
                            <i class="fa-solid fa-location-dot"></i>
                        </div>
                        <div class="content">
                            <p>Location</p>
                            <h6>
                                43 Sardinella, 3nd Land Walk, <br> Orchard view, London, UK
                            </h6>
                        </div>
                    </div>
                </div>

                <!-- Card 2: Email -->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="contact-icon-item">
                        <div class="icon">
                            <i class="fa-solid fa-envelope"></i>
                        </div>
                        <div class="content">
                            <p>Email Address</p>
                            <h6>
                                <a href="mailto:supportinfo@gmail.com">supportinfo@gmail.com</a> <br>
                                <a href="mailto:arluxhotelinfo.com">arluxhotelinfo.com</a>
                            </h6>
                        </div>
                    </div>
                </div>

                <!-- Card 3: Phone (টাইটেল ও লিংক সংশোধন করা হয়েছে) -->
                <div class="col-xl-4 col-lg-6 col-md-6">
                    <div class="contact-icon-item">
                        <div class="icon">
                            <i class="fa-solid fa-phone"></i>
                        </div>
                        <div class="content">
                            <p>Phone Number</p>
                            <h6>
                                <a href="tel:+88012342700">Phone +880 123 427 00</a> <br>
                                <a href="tel:+00093880912">+000 938 809 12</a>
                            </h6>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!--Contact Section3 Start -->
    <section class="contact-section-3 section-padding fix pt-0">
        <div class="container">
            <div class="contact-from-wrapper">
                <h5 class="text-center">Send Us Message</h5>
                <p class="text-center mt-3 mb-5">"Have questions about visas or immigration? Send us a message today and our
                    expert team will respond quickly."</p>

                <!-- মেসেজ সফলভাবে সাবমিট হলে নোটিফিকেশন দেখাবে -->
                @if (session('success'))
                    <div class="alert alert-success text-center mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                <div class="row g-4">
                    <div class="col-xl-12">
                        <!-- লারাভেল রাউট এবং মেথড হ্যান্ডলার -->
                        <form action="{{ route('contact.submit') }}" method="POST" class="contact-form-items">
                            @csrf <!-- লারাভেল সিকিউরিটি টোকেন (বাধ্যতামূলক) -->

                            <div class="row g-4">
                                <!-- Name Input -->
                                <div class="col-lg-4">
                                    <div class="form-clt">
                                        <span>Your Name</span>
                                        <input type="text" name="name" id="name331" placeholder="Your name"
                                            value="{{ old('name') }}" required>
                                        @error('name')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Email Input -->
                                <div class="col-lg-4">
                                    <div class="form-clt">
                                        <span>Your Email</span>
                                        <input type="email" name="email" id="email11" placeholder="Your email"
                                            value="{{ old('email') }}" required>
                                        @error('email')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Phone Input -->
                                <div class="col-lg-4">
                                    <div class="form-clt">
                                        <span>Your Phone</span>
                                        <input type="text" name="phone" id="name22" placeholder="Phone Number"
                                            value="{{ old('phone') }}">
                                    </div>
                                </div>

                                <!-- Address Input -->
                                <div class="col-lg-6">
                                    <div class="form-clt">
                                        <span>Your Address</span>
                                        <input type="text" name="address" id="name24" placeholder="Address Now"
                                            value="{{ old('address') }}">
                                    </div>
                                </div>

                                <!-- Date Input -->
                                <div class="col-lg-6">
                                    <div class="form-clt">
                                        <span>Your Date</span>
                                        <input type="date" name="date" id="name25" value="{{ old('date') }}">
                                    </div>
                                </div>

                                <!-- Message Textarea -->
                                <div class="col-lg-12">
                                    <div class="form-clt">
                                        <span>Message</span>
                                        <textarea name="message" id="message1" placeholder="Type your message" required>{{ old('message') }}</textarea>
                                        @error('message')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <div class="col-lg-4">
                                    <button type="submit" class="theme-btn style-2">
                                        SEND MESSAGE
                                        <i class="fa-solid fa-arrow-right"></i>
                                    </button>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
