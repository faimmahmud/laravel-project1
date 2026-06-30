<!--News Section Start -->
<section class="news-section section-padding fix">
    <div class="container">
        <div class="section-title-area">
            <div class="section-title">
                <span class="sub-title wow fadeInUp">Visa Tips & Guides</span>
                <h2 class="split-text-right split-text-in-right">
                    Latest Insights & Updates
                </h2>
            </div>
            <!-- All News পেইজের লারাভেল রাউট -->
            <a href="{{ route('news.index') }}" class="theme-btn wow fadeInUp" data-wow-delay=".3s">
                view all articles
                <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>
        <div class="row">

            <!-- Card 1 -->
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".3s">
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
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".5s">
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
            <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".7s">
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
