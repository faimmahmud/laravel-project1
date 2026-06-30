<!-- Footer Section Start -->
<footer class="footer-section fix bg-cover"
    style="background-image: url('{{ asset('assets/img/home-1/footer-bg.jpg') }}');">

    <div class="container">
        <div class="footer-wrapper">
            <div class="row">
                <div class="col-xl-12">

                    <div class="footer-item">

                        <h2>
                            <a href="tel:+16336547896">+163 3654 7896</a>
                        </h2>

                        <h2 class="text">
                            69 Street, 5th AvenueLA, United States
                        </h2>

                        <div class="footer-list-item">

                            <a href="{{ route('home') }}">
                                <img src="{{ asset('assets/img/logo/white-logo.svg') }}" alt="img">
                            </a>

                            <ul class="footer-list">

                                <li>
                                    <a href="{{ route('home') }}">Home</a>
                                </li>

                                <li>
                                    <a href="{{ url('/about') }}">About Us</a>
                                </li>

                                <li>
                                    <a href="{{ url('/visa') }}">Visa</a>
                                </li>

                                <li>
                                    <a href="{{ url('/pages') }}">Pages</a>
                                </li>

                                <li>
                                    <a href="{{ url('/blog') }}">Article</a>
                                </li>

                                <li>
                                    <a href="{{ url('/contact') }}">Contact Us</a>
                                </li>

                            </ul>

                            <div class="social-icon">
                                <a href="#"><i class="fa-brands fa-twitter"></i></a>
                                <a href="#"><i class="fa-brands fa-instagram"></i></a>
                                <a href="#"><i class="fa-brands fa-linkedin"></i></a>
                                <a href="#"><i class="fa-brands fa-youtube"></i></a>
                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

</footer>

<!-- Footer Bottom Section Start -->
<div class="footer-bottom">

    <div class="container">

        <div class="footer-wrapper">

            <p>
                Copyright © <span>GRAMENTHEME</span> All Rights Reserved.
            </p>

            <ul class="bottom-list">

                <li>
                    <a href="{{ url('/terms') }}">Terms & Conditions</a>
                </li>

                <li>
                    <a href="{{ url('/privacy') }}">Privacy Policy</a>
                </li>

                <li>
                    <a href="{{ url('/contact') }}">Contact Us</a>
                </li>

            </ul>

        </div>

    </div>

</div>
