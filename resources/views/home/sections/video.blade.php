<!--Video Section Start -->
<section class="video-section bg-cover">
    <video autoplay loop muted playsinline class="video-bg">
        <!-- যদি ভিডিওটি আপনার লোকাল পাবলিক ফোল্ডারে থাকে তবে asset ব্যবহার করবেন, অথবা ডাইরেক্ট ইউআরএলও রাখতে পারেন -->
        <source src="https://ex-coders.com/vdo/visa.mp4" type="video/mp4">
    </video>

    <!-- টেক্সট ইমেজ ১ এ লারাভেল এসেট ব্যবহার করা হয়েছে -->
    <div class="text-image">
        <img src="{{ asset('assets/img/home-1/feature/text.png') }}" alt="img">
    </div>

    <!-- টেক্সট ইমেজ ২ এ লারাভেল এসেট ব্যবহার করা হয়েছে -->
    <div class="text-image-2">
        <img src="{{ asset('assets/img/home-1/feature/text-2.png') }}" alt="img">
    </div>

    <div class="container">
        <div class="video-content">
            <!-- ভেক্টর শেপ ইমেজে লারাভেল এসেট ব্যবহার করা হয়েছে -->
            <div class="shape">
                <img src="{{ asset('assets/img/home-1/feature/Vector.png') }}" alt="img">
            </div>
            <h2 class="split-text-right split-text-in-right">VIDEO <br> PLAY GALLERY</h2>
        </div>
    </div>
</section>
