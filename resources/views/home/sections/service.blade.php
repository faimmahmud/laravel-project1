<!--Service Section Start -->
<div class="service-section section-padding fix">
    <div class="container">
        <div class="section-title text-center">
            <span class="sub-title wow fadeInUp">Our Expert Services</span>
            <h2 class="split-text-right split-text-in-right">
                Comprehensive Visa Solutions
            </h2>
        </div>
    </div>

    <!-- Service Item 01 -->
    <div class="service-wrapper">
        <div class="container">
            <div class="service-item">
                <div class="image-hover d-none d-md-block bg-cover"
                    style="background-image: url('{{ asset('assets/img/home-1/hover-bg.jpg') }}');"></div>
                <div class="left-item">
                    <h5 class="number">01</h5>
                    <h3>
                        <a href="{{ route('services.show', ['slug' => 'student-visa-guidance']) }}">Student Visa
                            Guidance</a>
                    </h3>
                </div>
                <div class="right-item">
                    <p>
                        Complete assistance with university admission, financial documentation, and visa application
                        processing.
                    </p>
                    <a href="{{ route('services.show', ['slug' => 'student-visa-guidance']) }}"
                        class="service-btn">Service Details <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Item 02 (Active By Default) -->
    <div class="service-wrapper active">
        <div class="container">
            <div class="service-item">
                <div class="image-hover d-none d-md-block bg-cover"
                    style="background-image: url('{{ asset('assets/img/home-1/hover-bg.jpg') }}');"></div>
                <div class="left-item">
                    <h5 class="number">02</h5>
                    <h3>
                        <a href="{{ route('services.show', ['slug' => 'pte-exam-preparation']) }}">PTE Exam
                            Preparation</a>
                    </h3>
                </div>
                <div class="right-item">
                    <p>
                        Get top scores with our expert PTE training, mock tests, and personalized feedback strategies.
                    </p>
                    <a href="{{ route('services.show', ['slug' => 'pte-exam-preparation']) }}"
                        class="service-btn">Service Details <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Item 03 -->
    <div class="service-wrapper">
        <div class="container">
            <div class="service-item">
                <div class="image-hover d-none d-md-block bg-cover"
                    style="background-image: url('{{ asset('assets/img/home-1/hover-bg.jpg') }}');"></div>
                <div class="left-item">
                    <h5 class="number">03</h5>
                    <h3>
                        <a href="{{ route('services.show', ['slug' => 'university-selection-assistance']) }}">University
                            Selection Assistance</a>
                    </h3>
                </div>
                <div class="right-item">
                    <p>
                        Expert guidance to help you choose the right university and course based on your profile and
                        career goals.
                    </p>
                    <a href="{{ route('services.show', ['slug' => 'university-selection-assistance']) }}"
                        class="service-btn">Service Details <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>

    <!-- Service Item 04 -->
    <div class="service-wrapper">
        <div class="container">
            <div class="service-item">
                <div class="image-hover d-none d-md-block bg-cover"
                    style="background-image: url('{{ asset('assets/img/home-1/hover-bg.jpg') }}');"></div>
                <div class="left-item">
                    <h5 class="number">04</h5>
                    <h3>
                        <a href="{{ route('services.show', ['slug' => 'ielts-exam-preparation']) }}">IELTS Exam
                            Preparation</a>
                    </h3>
                </div>
                <div class="right-item">
                    <p>
                        Master all four modules of IELTS with our certified trainers, intensive practice, and
                        interactive study materials.
                    </p>
                    <a href="{{ route('services.show', ['slug' => 'ielts-exam-preparation']) }}"
                        class="service-btn">Service Details <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
