{{-- ============================================================
     MOBILE NAVIGATION DRAWER
     ============================================================ --}}
<div class="lm-mobile-nav" id="lm-mobile-nav" role="dialog" aria-modal="true" aria-label="Mobile navigation">
    <div class="lm-mobile-nav__overlay" id="lm-mobile-overlay"></div>
    <div class="lm-mobile-nav__panel">
        <div class="lm-mobile-nav__header">
            <img src="{{ asset('assets/company-logo.png') }}" alt="Li-Mat Soft Solutions">
            <button class="lm-mobile-nav__close" id="lm-mobile-close" aria-label="Close menu">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>
        <div class="lm-mobile-nav__links">
            <a href="{{ url('/') }}" class="lm-mobile-nav__link">Home</a>

            <div class="lm-mobile-nav__group-head">
                Internships <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="lm-mobile-nav__sub">
                <a href="{{ url('/summer-training-in-hyderabad') }}">Training Internship Hyderabad</a>
                <a href="{{ url('/summer-training-in-bangalore') }}">Training Internship Bangalore</a>
                <a href="{{ url('/winter-summer-training-kolkata') }}">Training Internship Kolkata</a>
                <a href="#">Internship For CSE Students</a>
                <a href="#">Internship For ECE Students</a>
            </div>

            <div class="lm-mobile-nav__group-head">
                Online / Offline Courses <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="lm-mobile-nav__sub">
                <a href="{{ url('/digital-marketing') }}">Digital Marketing</a>
                <a href="{{ url('/data-science') }}">Data Science</a>
                <a href="{{ url('/machine-learning') }}">Machine Learning</a>
                <a href="{{ url('/cyber-security') }}">Cyber Security</a>
                <a href="{{ url('/fullstack-java') }}">Full Stack Java</a>
                <a href="{{ url('/mean-fullstack') }}">MEAN Stack</a>
                <a href="{{ url('/mern-fullstack') }}">MERN Stack</a>
                <a href="{{ url('/aws-training') }}">AWS Training</a>
                <a href="{{ url('/gcp-training') }}">GCP Training</a>
                <a href="{{ url('/azure-training') }}">Azure Training</a>
            </div>

            <div class="lm-mobile-nav__group-head">
                Placement &amp; AI Courses <i class="fa-solid fa-chevron-down"></i>
            </div>
            <div class="lm-mobile-nav__sub">
                <a href="{{ url('/agentic-ai') }}">Agentic AI</a>
                <a href="{{ url('/ds-algorithms') }}">DS &amp; Algorithms</a>
                <a href="{{ url('/product-based-companies') }}">Product Based Companies</a>
                <a href="{{ url('/service-based-companies') }}">Service Based Companies</a>
                <a href="{{ url('/data-analytics') }}">Data Analytics</a>
                <a href="{{ url('/core-java') }}">Core Java</a>
            </div>

            <a href="{{ url('/about') }}" class="lm-mobile-nav__link">About</a>
            <a href="{{ url('/blog') }}" class="lm-mobile-nav__link">Blog</a>
            <a href="{{ url('/contact') }}" class="lm-mobile-nav__link">Contact</a>
        </div>
        <div class="lm-mobile-nav__cta-wrap">
            <a href="{{ route('enroll', ['course' => 'all-courses']) }}" class="lm-btn lm-btn--primary" style="width:100%;justify-content:center;">
                Register Now
            </a>
            <a href="tel:+918799488096" class="lm-btn lm-btn--outline" style="width:100%;justify-content:center;">
                <i class="fa-solid fa-phone"></i> +91 8799488096
            </a>
        </div>
    </div>
</div>
