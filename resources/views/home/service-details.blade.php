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
                <h1 class="breadcrumb-title">Service Details</h1>
                <ul class="breadcrumb-list">
                    <li>
                        <a href="{{ route('home') }}">Home</a>
                    </li>
                    <li>
                        <i class="fa-solid fa-chevron-right"></i>
                    </li>
                    <li>
                        Service Details
                    </li>
                </ul>
            </div>
        </div>
    </section>

    <!--Service-details Section Start -->
    <section class="service-details-section section-padding fix">
        <div class="container">
            <div class="service-details-wrapper">
                <div class="row">
                    <div class="col-xl-12">
                        <div class="service-details-post">
                            <h2>Scholarship & Study Grant Guidance</h2>
                            <p class="mt-2">
                                We help students unlock opportunities to study abroad with the right financial support. Our
                                expert advisors guide you in finding scholarships, grants, and funding options that match
                                your academic background, chosen destination, and career goals. From preparing strong
                                applications to meeting eligibility criteria, we ensure you maximize your chances of
                                securing financial aid.
                            </p>
                            <div class="details-image">
                                <img src="{{ asset('assets/img/inner-page/service-details/details-1.jpg') }}"
                                    alt="img">
                            </div>

                            <h3 class="text">Service Overview</h3>
                            <p class="mt-3 mb-3">
                                Our Education Visa Consultancy is dedicated to guiding students in achieving their study
                                abroad dreams. We provide complete support including university selection, application
                                assistance, scholarship guidance, visa documentation, and interview preparation. With our
                                expert consultants, personalized approach, and global network, we ensure a smooth transition
                                for every student.
                            </p>
                            <p class="mb-4">
                                From start to finish, we are committed to turning your education journey into a successful
                                international experience.
                            </p>

                            <div class="row g-4">
                                <div class="col-lg-6">
                                    <div class="service-left-content">
                                        <h3>Key Features</h3>
                                        <ul class="list-item">
                                            <li>
                                                <i class="fa-solid fa-chevrons-right"></i>
                                                <span>Personalized Guidance -</span> Tailored support for each student’s
                                                goals and requirements.
                                            </li>
                                            <li>
                                                <i class="fa-solid fa-chevrons-right"></i>
                                                <span>Target Audience & Persona Development -</span> Experienced team with
                                                global education and visa knowledge.
                                            </li>
                                            <li>
                                                <i class="fa-solid fa-chevrons-right"></i>
                                                <span>Scholarship & Grant Assistance - </span> Helping students secure
                                                financial aid opportunities.
                                            </li>
                                            <li>
                                                <i class="fa-solid fa-chevrons-right"></i>
                                                <span>Visa Application Support - </span> Step-by-step guidance for smooth
                                                visa processing.
                                            </li>
                                            <li>
                                                <i class="fa-solid fa-chevrons-right"></i>
                                                <span>Interview Preparation – </span> Coaching for successful student visa
                                                interviews.
                                            </li>
                                            <li>
                                                <i class="fa-solid fa-chevrons-right"></i>
                                                <span>Documentation Assistance – </span> Accurate and complete paperwork for
                                                faster approvals.
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="thumb">
                                        <img src="{{ asset('assets/img/inner-page/service-details/details-2.jpg') }}"
                                            alt="img">
                                    </div>
                                </div>
                            </div>

                            <div class="row mt-4 mt-xl-0 g-4">
                                <div class="col-lg-6">
                                    <div class="thumb">
                                        <img src="{{ asset('assets/img/inner-page/service-details/details-3.jpg') }}"
                                            alt="img">
                                    </div>
                                </div>
                                <div class="col-lg-6">
                                    <div class="faq-items">
                                        <h3 class="mb-3">Frequently Asked Question</h3>
                                        <div class="accordion" id="accordionExample">

                                            <!-- Accordion Item 1 (উত্তর সংশোধন করা হয়েছে) -->
                                            <div class="accordion-item wow fadeInUp" data-wow-delay=".2s">
                                                <h5 class="accordion-header" id="headingTwo">
                                                    <button class="accordion-button collapsed" type="button"
                                                        data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                                        aria-expanded="false" aria-controls="collapseTwo">
                                                        01. Do you assist with university selection?
                                                    </button>
                                                </h5>
                                                <div id="collapseTwo" class="accordion-collapse collapse"
                                                    aria-labelledby="headingTwo" data-bs-parent="#accordionExample">
                                                    <div class="accordion-body">
                                                        <p>
                                                            Yes, we analyze your academic profile, budget, and career goals
                                                            to help you choose the best universities and matching courses
                                                            worldwide.
                                                        </p>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
