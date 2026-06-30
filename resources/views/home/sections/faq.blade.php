<!-- Faq Section Start -->
<section class="faq-section section-padding fix bg-cover"
    style="background-image: url('{{ asset('assets/img/home-1/feature/bg-2.jpg') }}');">

    <!-- Background Shape Asset -->
    <div class="shape">
        <img src="{{ asset('assets/img/home-1/feature/shape-2.png') }}" alt="img">
    </div>

    <div class="container">
        <div class="faq-wrapper">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="faq-content">
                        <div class="section-title mb-0">
                            <span class="sub-title wow fadeInUp">Visa FAQs</span>
                            <h2 class="split-text-right split-text-in-right">
                                Got Questions? We’ve Got Answers
                            </h2>
                        </div>
                        <p class="text">
                            We understand students often have many questions about studying abroad. Our experts provide
                            clear answers to guide you through the process.
                        </p>
                        <!-- কন্টাক্ট পেজের জন্য লারাভেল রাউট ব্যবহার করা হয়েছে -->
                        <a href="{{ route('contact') }}" class="theme-btn">
                            contact us
                            <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="faq-items">
                        <div class="accordion" id="accordionExample">

                            <!-- Item 1 (ডিফল্টভাবে খোলা থাকবে - collapse show) -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay=".2s">
                                <h5 class="accordion-header" id="headingOne">
                                    <button class="accordion-button" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
                                        How long does the student visa process usually take?
                                    </button>
                                </h5>
                                <div id="collapseOne" class="accordion-collapse collapse show"
                                    aria-labelledby="headingOne" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                            The processing time varies by country, usually taking anywhere from 3 to 8
                                            weeks. We recommend starting your application at least three months before
                                            your course begins.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 2 -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay=".4s">
                                <h5 class="accordion-header" id="headingTwo">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
                                        Do you assist with scholarship applications as well?
                                    </button>
                                </h5>
                                <div id="collapseTwo" class="accordion-collapse collapse" aria-labelledby="headingTwo"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                            Yes, we guide students in identifying suitable scholarships, preparing
                                            strong applications, and increasing their chances of securing financial aid.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 3 -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay=".6s">
                                <h5 class="accordion-header" id="headingThree">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseThree" aria-expanded="false"
                                        aria-controls="collapseThree">
                                        Will you guide me in preparing for the visa interview?
                                    </button>
                                </h5>
                                <div id="collapseThree" class="accordion-collapse collapse"
                                    aria-labelledby="headingThree" data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                            Absolutely. We conduct mock interview sessions, provide a list of frequently
                                            asked questions, and share tips to help you answer confidently.
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- Item 4 -->
                            <div class="accordion-item wow fadeInUp" data-wow-delay=".8s">
                                <h5 class="accordion-header" id="headingFour">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#collapseFour" aria-expanded="false"
                                        aria-controls="collapseFour">
                                        Do you offer post-arrival support for students?
                                    </button>
                                </h5>
                                <div id="collapseFour" class="accordion-collapse collapse" aria-labelledby="headingFour"
                                    data-bs-parent="#accordionExample">
                                    <div class="accordion-body">
                                        <p>
                                            Yes, our support continues even after you land. We assist with airport
                                            pickups, finding accommodation, and help you adapt to the new cultural
                                            environment.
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
</section>
