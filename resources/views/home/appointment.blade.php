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
                <h1 class="breadcrumb-title">Make Appointment</h1>
                <ul class="breadcrumb-list">
                    <li>
                        <!-- হোমপেজের লারাভেল রাউট লিংক -->
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                    <li>
                        Make Appointment
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!--Appointment Section Start -->
    <section class="appointment-section section-padding fix">
        <div class="container">
            <div class="appointment-wrapper">
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="appointment-content">
                            <div class="section-title mb-0">
                                <span class="sub-title-2">About Our Consultancy</span>
                                <h2 class="split-text-right split-text-in-right">
                                    Want to meet us for your need?
                                </h2>
                            </div>
                            <h5>
                                Have any questions?
                            </h5>
                            <p>
                                24/7 customer support is always ready to answer all your questions
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="calendar">
                            <div class="calendar-header">
                                <!-- কারেন্ট ইয়ার অনুযায়ী ডাইনামিক মাস ও বছর দেখাবে -->
                                <h2 id="month-year">August {{ date('Y') }}</h2>
                                <div>
                                    <button id="prev">&lt;</button>
                                    <button id="next">&gt;</button>
                                </div>
                            </div>
                            <div class="days">
                                <div>Mon</div>
                                <div>Tue</div>
                                <div>Wed</div>
                                <div>Thu</div>
                                <div>Fri</div>
                                <div>Sat</div>
                                <div>Sun</div>
                            </div>
                            <div class="dates" id="dates"></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <!--Contact Section Start -->
    <div class="contact-section section-padding fix pt-0">
        <div class="container">
            <div class="contact-from-wrapper">
                <div class="row g-4">
                    <div class="col-xl-12">

                        <!-- মেসেজ সফলভাবে সাবমিট হলে নোটিফিকেশন দেখাবে -->
                        @if (session('success'))
                            <div class="alert alert-success text-center mb-4">
                                {{ session('success') }}
                            </div>
                        @endif

                        <!-- লারাভেল রাউট, মেথড এবং আইডি ঠিক করা হয়েছে -->
                        <form action="{{ route('contact.submit') }}" id="contact-form1" method="POST"
                            class="contact-form-items">
                            @csrf <!-- লারাভেল সিকিউরিটি টোকেন -->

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
                                        <span>Your Message</span>
                                        <textarea name="message" id="message1" placeholder="Type your message" required>{{ old('message') }}</textarea>
                                        @error('message')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- চেক-লিস্ট আইটেমগুলোকে ফর্মের ভেতরে নিয়ে আসা হয়েছে -->
                            <div class="cheak-list-item mt-4">
                                <div class="cheak-list">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]"
                                            value="Canada Immigration" id="flexCheckDefault1">
                                        <label class="form-check-label" for="flexCheckDefault1">
                                            Canada Immigration
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]"
                                            value="Tourist Visa" id="flexCheckDefault2">
                                        <label class="form-check-label" for="flexCheckDefault2">
                                            Tourist Visa
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]"
                                            value="Medical Visa" id="flexCheckDefault3">
                                        <label class="form-check-label" for="flexCheckDefault3">
                                            Medical Visa
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]"
                                            value="Coaching" id="flexCheckDefault4">
                                        <label class="form-check-label" for="flexCheckDefault4">
                                            Coaching
                                        </label>
                                    </div>
                                </div>
                                <div class="cheak-list mb-0">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]"
                                            value="Student Visa" id="flexCheckDefault5">
                                        <label class="form-check-label" for="flexCheckDefault5">
                                            Student Visa
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]"
                                            value="Spouse Visa" id="flexCheckDefault6">
                                        <label class="form-check-label" for="flexCheckDefault6">
                                            Spouse Visa
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]"
                                            value="Job Opportunity" id="flexCheckDefault7">
                                        <label class="form-check-label" for="flexCheckDefault7">
                                            Job Opportunity
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="services[]" value="Exam"
                                            id="flexCheckDefault8">
                                        <label class="form-check-label" for="flexCheckDefault8">
                                            Exam
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- সাবমিট বাটনটি ফর্ম ট্যাগের ভেতরে রাখা হয়েছে যেন সঠিকভাবে কাজ করে -->
                            <button type="submit" class="theme-btn mt-4">
                                Request Appointment
                                <i class="fa-solid fa-arrow-right"></i>
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
