@extends('layouts.app')

@section('head')
    <title>Li-Mat Soft Solutions | Future-Ready Courses for Students &amp; Professionals</title>
    <meta name="description" content="Upgrade your skills with industry-focused courses. From Cyber Security to Digital Technologies — hands-on training that builds real-world expertise in Bengaluru.">
    <link rel="canonical" href="{{ url('/') }}">
    <link rel="stylesheet" href="{{ asset('css/category-slideshow.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <script src="{{ asset('js/category-slideshow.js') }}" defer></script>
@endsection

@section('content')
<main>

{{-- ============================================================
     HERO SECTION
     ============================================================ --}}
<section class="lm-hero" aria-labelledby="hero-heading">
    <div class="lm-hero__bg" aria-hidden="true"></div>
    <div class="lm-hero__grid-lines" aria-hidden="true"></div>

    <div class="lm-container">
        <div class="lm-hero__inner">

            {{-- Left: copy --}}
            <div class="lm-hero__copy">
                <div class="lm-hero__label lm-reveal">
                    Learn Today. Lead Tomorrow.
                </div>

                <h1 class="lm-hero__h1 lm-reveal lm-reveal--delay-1" id="hero-heading">
                    Future-Ready Courses<br>
                    For <em>Students</em> &amp;<br>
                    <em>Professionals</em>
                </h1>

                <p class="lm-hero__desc lm-reveal lm-reveal--delay-2">
                    Upgrade your skills with industry-focused courses designed for students
                    and working professionals. From Cyber Security to Digital Technologies,
                    our hands-on training programs build real-world expertise and accelerate
                    your career growth.
                </p>

                <div class="lm-hero__actions lm-reveal lm-reveal--delay-3">
                    <a href="#courses" class="lm-btn lm-btn--primary lm-btn--lg">
                        Enroll Now <span class="lm-btn__arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                    <a href="#why-choose" class="lm-btn lm-btn--outline lm-btn--lg" style="color:rgba(255,255,255,.7);border-color:rgba(255,255,255,.2);">
                        Know More <i class="fa-solid fa-play" style="font-size:.75rem;"></i>
                    </a>
                </div>

                <div class="lm-hero__trust lm-reveal lm-reveal--delay-4">
                    <div class="lm-hero__trust-avatars" aria-hidden="true">
                        <span>AK</span><span>PR</span><span>SM</span><span>VR</span>
                    </div>
                    <div class="lm-hero__trust-text">
                        <strong>500+ Students Trained</strong>
                        Trusted by learners across India
                    </div>
                </div>
            </div>

            {{-- Right: visual --}}
            <div class="lm-hero__visual lm-reveal lm-reveal--delay-2">

                {{-- Stat card top-left --}}
                <div class="lm-hero__stat-card lm-hero__stat-card--tl">
                    <div class="stat-icon"><i class="fa-solid fa-star"></i></div>
                    <div class="stat-num lm-counter" data-target="4.9" data-suffix="/5">4.9/5</div>
                    <div class="stat-label">Google Rating</div>
                </div>

                {{-- Main image --}}
                <div class="lm-hero__img-wrap">
                    <div class="lm-hero__img-frame">
                        <img
                            src="{{('images/session3.jpeg') }}"
                            alt="Li-Mat student learning technology skills"
                            loading="eager"
                        >
                    </div>
                </div>

                {{-- Review card bottom-right --}}
                <div class="lm-hero__stat-card lm-hero__stat-card--br">
                    <div class="lm-hero__review-pill">
                        <div>
                            <div class="rev-num lm-counter" data-target="50" data-suffix="+">50+</div>
                            <div class="stat-label">Courses Available</div>
                        </div>
                        <div style="width:1px;height:40px;background:rgba(255,255,255,.15);margin:0 .5rem;"></div>
                        <div>
                            <div class="stars">★★★★★</div>
                            <div class="rev-src">Top Rated Institute</div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     CATEGORY SCROLL BAR
     ============================================================ --}}
<div class="category-slideshow" role="region" aria-roledescription="carousel" aria-label="Course categories">
    <!-- Skeleton loader shown until JS builds slides -->
    <div class="cs-loading" aria-hidden="false">
        <div class="cs-loading-track">
            @for ($i = 0; $i < 6; $i++)
                <div class="cs-skeleton" aria-hidden="true">
                    <div class="cs-skeleton__icon"></div>
                    <div class="cs-skeleton__text"></div>
                </div>
            @endfor
        </div>
    </div>

    <!-- Source items (kept server-side for SEO). JS will consume and build slides -->
    <div class="lm-cats__source" aria-hidden="true" style="display:none;">
        {{-- Original set --}}
        <a href="{{ url('/aws-training') }}" class="lm-cats__item">
            <i class="fa-brands fa-aws" style="color:#ff9900;"></i> Cloud Computing
        </a>
        <a href="{{ url('/data-science') }}" class="lm-cats__item">
            <i class="fa-solid fa-database" style="color:#22c55e;"></i> Data Science
        </a>
        <a href="{{ url('/cyber-security') }}" class="lm-cats__item">
            <i class="fa-solid fa-shield-halved" style="color:#ef4444;"></i> Cyber Security
        </a>
        <a href="{{ url('/machine-learning') }}" class="lm-cats__item">
            <i class="fa-solid fa-brain" style="color:#a855f7;"></i> Machine Learning
        </a>
        <a href="{{ url('/digital-marketing') }}" class="lm-cats__item">
            <i class="fa-solid fa-bullhorn" style="color:#f97316;"></i> Digital Marketing
        </a>
        <a href="{{ url('/python-fullstack') }}" class="lm-cats__item">
            <i class="fa-solid fa-layer-group" style="color:#14b8a6;"></i> Full Stack Dev
        </a>
        <a href="{{ url('/agentic-ai') }}" class="lm-cats__item">
            <i class="fa-solid fa-robot" style="color:#6366f1;"></i> Agentic AI
        </a>
        <a href="{{ url('/embedded-systems') }}" class="lm-cats__item">
            <i class="fa-solid fa-microchip" style="color:#64748b;"></i> Embedded Systems
        </a>
        <a href="{{ url('/vlsi-internship') }}" class="lm-cats__item">
            <i class="fa-solid fa-sitemap" style="color:#0ea5e9;"></i> VLSI Design
        </a>
    </div>

    <!-- Built carousel (inserted by JS) -->
    <div class="cs-viewport" aria-hidden="true"></div>
</div>

{{-- ============================================================
     POPULAR COURSES
     ============================================================ --}}
<section class="lm-section lm-section--white" id="courses" aria-labelledby="courses-heading">
    <div class="lm-container">
        <div class="lm-flex-between lm-reveal">
            <div>
                <div class="lm-section-label">Top Programs</div>
                <h2 class="lm-section-h2" id="courses-heading">Explore Our Top Programs</h2>
                <p class="lm-section-sub">Industry-aligned courses built with real-world outcomes in mind.</p>
            </div>
            <a href="{{ route('enroll', ['course' => 'all-courses']) }}" class="lm-btn lm-btn--outline" style="flex-shrink:0;">
                View All <i class="fa-solid fa-arrow-right"></i>
            </a>
        </div>

        <div class="lm-courses__layout">

            {{-- Sidebar --}}
            <aside class="lm-sidebar lm-reveal" aria-label="Course categories">
                <div class="lm-sidebar__group">
                    <div class="lm-sidebar__head" tabindex="0" role="button" aria-expanded="true">
                        Offline / Online Courses <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="lm-sidebar__items">
                        <a href="{{ url('/digital-marketing') }}" class="lm-sidebar__link">Digital Marketing</a>
                        <a href="{{ url('/data-science') }}" class="lm-sidebar__link">Data Science</a>
                        <a href="{{ url('/machine-learning') }}" class="lm-sidebar__link">Machine Learning</a>
                        <a href="{{ url('/cyber-security') }}" class="lm-sidebar__link">Cyber Security</a>
                        <a href="{{ url('/fullstack-java') }}" class="lm-sidebar__link">Full Stack JAVA</a>
                        <a href="{{ url('/mean-fullstack') }}" class="lm-sidebar__link">MEAN Stack</a>
                        <a href="{{ url('/mern-fullstack') }}" class="lm-sidebar__link">MERN Stack</a>
                        <a href="{{ url('/aws-training') }}" class="lm-sidebar__link">Cloud Computing</a>
                    </div>
                </div>
                <div class="lm-sidebar__group">
                    <div class="lm-sidebar__head" tabindex="0" role="button" aria-expanded="false">
                        Placement Oriented <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="lm-sidebar__items">
                        <a href="{{ url('/ds-algorithms') }}" class="lm-sidebar__link">DS &amp; Algorithms</a>
                        <a href="{{ url('/product-based-companies') }}" class="lm-sidebar__link">Product Based Companies</a>
                        <a href="{{ url('/service-based-companies') }}" class="lm-sidebar__link">Service Based Companies</a>
                    </div>
                </div>
                <div class="lm-sidebar__group">
                    <div class="lm-sidebar__head" tabindex="0" role="button" aria-expanded="false">
                        Global Certification <i class="fa-solid fa-chevron-down"></i>
                    </div>
                    <div class="lm-sidebar__items">
                        <a href="{{ url('/ceh-cyber-security') }}" class="lm-sidebar__link">CEH Certification</a>
                        <a href="{{ url('/cissp-cyber-security') }}" class="lm-sidebar__link">CISSP Certification</a>
                        <a href="#" class="lm-sidebar__link">Syllabus &amp; Certifications</a>
                    </div>
                </div>
            </aside>

            {{-- Course cards grid --}}
            <div class="lm-courses__grid">

                {{-- Card 1 --}}
                <article class="lm-card lm-reveal">
                    <div class="lm-card__img">
                        <img src="{{('images/Bannerimage.avif') }}" alt="Generative AI and Machine Learning course" loading="lazy">
                        <div class="lm-card__badge">
                            <img src="{{('images/spj.png') }}" alt="IIT Delhi" style="width:100px">
                            {{-- <span style="font-size:.62rem;font-weight:700;line-height:1.2;color:#1a1a1a;">IIT Delhi<br>Innovation Hub</span> --}}
                        </div>
                    </div>
                    <div class="lm-card__body">
                        <h3 class="lm-card__title">Professional Certificate in Generative AI and Machine Learning</h3>
                        <div class="lm-card__meta">
                            <div class="lm-card__meta-row">
                                <i class="fa-regular fa-clock"></i>
                                <span>Duration: <strong>11 Months</strong></span>
                            </div>
                            <div class="lm-card__meta-row">
                                <i class="fa-regular fa-calendar"></i>
                                <span>Starts: <strong>4th Mar '26</strong></span>
                            </div>
                        </div>
                        <a href="{{ url('/agentic-ai') }}" class="lm-card__cta">
                            View Program <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                {{-- Card 2 --}}
                <article class="lm-card lm-reveal lm-reveal--delay-1">
                    <div class="lm-card__img">
                        <img src="{{('images/AI.avif') }}" alt="Generative AI course IIT Kanpur" loading="lazy">
                        <div class="lm-card__badge">
                            <img src="{{('images/Michigan.png') }}" alt="IIT Kanpur">
                            {{-- <span style="font-size:.62rem;font-weight:700;line-height:1.2;color:#1a1a1a;">E&amp;ICT<br>IIT Kanpur</span> --}}
                        </div>
                    </div>
                    <div class="lm-card__body">
                        <h3 class="lm-card__title">Professional Certificate Course in Generative AI and Machine Learning</h3>
                        <div class="lm-card__meta">
                            <div class="lm-card__meta-row">
                                <i class="fa-regular fa-clock"></i>
                                <span>Duration: <strong>11 Months</strong></span>
                            </div>
                            <div class="lm-card__meta-row">
                                <i class="fa-regular fa-calendar"></i>
                                <span>Starts: <strong>12th Mar '26</strong></span>
                            </div>
                        </div>
                        <a href="{{ url('/agentic-ai') }}" class="lm-card__cta">
                            View Program <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

                {{-- Card 3 --}}
                <article class="lm-card lm-reveal lm-reveal--delay-2">
                    <div class="lm-card__img">
                        <img src="{{('images/MAI.avif') }}" alt="Microsoft AI Engineer Program" loading="lazy">
                        <div class="lm-card__badge">
                            <img src="{{('images/microsoft.jpeg') }}" alt="Microsoft" style="width: 100px";>
                            {{-- <span style="font-size:.78rem;font-weight:700;color:#1a1a1a;">Microsoft</span> --}}
                        </div>
                    </div>
                    <div class="lm-card__body">
                        <h3 class="lm-card__title">Microsoft AI Engineer Program</h3>
                        <div class="lm-card__meta">
                            <div class="lm-card__meta-row">
                                <i class="fa-regular fa-clock"></i>
                                <span>Duration: <strong>6 Months</strong></span>
                            </div>
                            <div class="lm-card__meta-row">
                                <i class="fa-regular fa-calendar"></i>
                                <span>Starts: <strong>3rd Mar '26</strong></span>
                            </div>
                        </div>
                        <a href="{{ url('/agentic-ai') }}" class="lm-card__cta">
                            View Program <i class="fa-solid fa-arrow-right"></i>
                        </a>
                    </div>
                </article>

            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     CTA STRIP
     ============================================================ --}}
<section class="lm-cta-strip" aria-labelledby="cta-heading">
    <div class="lm-container">
        <div class="lm-cta-strip__inner">
            <div class="lm-reveal">
                <div class="lm-cta-strip__eyebrow">We Carry More Than Just Good Coding Skills</div>
                <h2 class="lm-cta-strip__h2" id="cta-heading">
                    Let's build your career together — Learn, Implement and Achieve
                </h2>
            </div>
            <div class="lm-reveal lm-reveal--delay-1">
                <a href="{{ route('enroll', ['course' => 'all-courses']) }}" class="lm-btn lm-btn--gold lm-btn--lg lm-btn--pill">
                    Register Now <span class="lm-btn__arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     CERTIFICATION EXAM PREP
     ============================================================ --}}
<section class="lm-section lm-section--white" aria-labelledby="cert-heading">
    <div class="lm-container">
        <div class="lm-cert-wrap lm-reveal">
            <div class="lm-cert__head">
                <h2 id="cert-heading">
                    <i class="fa-solid fa-trophy" style="color:var(--gold);"></i>
                    Prepare for an industry certification exam
                    <i class="fa-solid fa-arrow-right" style="font-size:1rem;"></i>
                </h2>
                <a href="{{ route('enroll', ['course' => 'certifications']) }}" class="lm-btn lm-btn--sm" style="background:rgba(255,255,255,.15);color:#fff;border:1px solid rgba(255,255,255,.3);">
                    View All
                </a>
            </div>
            <div class="lm-cert__grid">

                {{-- PMP --}}
                <a href="#" class="lm-cert-card">
                    <div class="lm-cert-card__img"><div class="cert-mock-1"></div></div>
                    <div class="lm-cert-card__body">
                        <div class="lm-cert-card__provider">
                            <i class="fa-solid fa-circle" style="font-size:.4rem;color:#8b5cf6;"></i> Pearson
                        </div>
                        <div class="lm-cert-card__title">PMP Certification Preparation</div>
                        <div class="lm-cert-card__rating">
                            <i class="fa-solid fa-star"></i> 4.6 · Specialization
                        </div>
                    </div>
                </a>

                {{-- CompTIA --}}
                <a href="{{ url('/ceh-cyber-security') }}" class="lm-cert-card">
                    <div class="lm-cert-card__img"><div class="cert-mock-2"><i class="fa-solid fa-lock"></i></div></div>
                    <div class="lm-cert-card__body">
                        <div class="lm-cert-card__provider">
                            <i class="fa-solid fa-circle" style="font-size:.4rem;color:#0ea5e9;"></i> Li-Mat
                        </div>
                        <div class="lm-cert-card__title">CompTIA Security+ Certification Preparation</div>
                        <div class="lm-cert-card__rating">
                            <i class="fa-solid fa-star"></i> 4.6 · Specialization
                        </div>
                    </div>
                </a>

                {{-- CISSP --}}
                <a href="{{ url('/cissp-cyber-security') }}" class="lm-cert-card">
                    <div class="lm-cert-card__img"><div class="cert-mock-3"></div></div>
                    <div class="lm-cert-card__body">
                        <div class="lm-cert-card__provider">
                            <i class="fa-solid fa-circle" style="font-size:.4rem;color:#ef4444;"></i> Packt
                        </div>
                        <div class="lm-cert-card__title">CISSP Certified Information Systems Security Professional</div>
                        <div class="lm-cert-card__rating">
                            <i class="fa-solid fa-star"></i> 4.8 · Specialization
                        </div>
                    </div>
                </a>

                {{-- AWS --}}
                <a href="{{ url('/aws-training') }}" class="lm-cert-card">
                    <div class="lm-cert-card__img" style="position:relative;">
                        <div class="cert-mock-4"><i class="fa-brands fa-aws"></i></div>
                        <div class="cert-popular"><i class="fa-solid fa-arrow-trend-up"></i> POPULAR</div>
                    </div>
                    <div class="lm-cert-card__body">
                        <div class="lm-cert-card__provider">
                            <i class="fa-brands fa-aws" style="color:#ff9900;"></i> Amazon Web Services
                        </div>
                        <div class="lm-cert-card__title">AWS Cloud Solutions Architect</div>
                        <div class="lm-cert-card__rating">
                            <i class="fa-solid fa-star"></i> 4.8 · Professional Certificate
                        </div>
                    </div>
                </a>

            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     WHY CHOOSE US
     ============================================================ --}}
<section class="lm-section lm-section--cream" id="why-choose" aria-labelledby="why-heading">
    <div class="lm-container">
        <div class="lm-text-center lm-reveal">
            <div class="lm-section-label" style="justify-content:center;">Why Us</div>
            <h2 class="lm-section-h2" id="why-heading">Why Students Choose Us</h2>
            <p class="lm-section-sub">
                We go beyond traditional learning to offer a truly transformative experience.
            </p>
        </div>

        <div class="lm-why__grid lm-mt-3">

            <div class="lm-why-card lm-reveal">
                <div class="lm-why-card__icon" style="background:linear-gradient(135deg,#dbeafe,#bfdbfe);color:#1d4ed8;">
                    <i class="fa-solid fa-chalkboard-user"></i>
                </div>
                <h3>Expert Instructors</h3>
                <p>Learn from industry professionals with years of real-world experience in their domains.</p>
            </div>

            <div class="lm-why-card lm-reveal lm-reveal--delay-1">
                <div class="lm-why-card__icon" style="background:linear-gradient(135deg,#ffedd5,#fed7aa);color:#c2410c;">
                    <i class="fa-solid fa-laptop-code"></i>
                </div>
                <h3>Hands-On Projects</h3>
                <p>Work on real-world projects to build a portfolio that showcases your practical skills.</p>
            </div>

            <div class="lm-why-card lm-reveal lm-reveal--delay-2">
                <div class="lm-why-card__icon" style="background:linear-gradient(135deg,#dcfce7,#bbf7d0);color:#15803d;">
                    <i class="fa-solid fa-certificate"></i>
                </div>
                <h3>Industry Certification</h3>
                <p>Earn globally recognized certifications that validate your expertise and boost your resume.</p>
            </div>

            <div class="lm-why-card lm-reveal lm-reveal--delay-3">
                <div class="lm-why-card__icon" style="background:linear-gradient(135deg,#f3e8ff,#e9d5ff);color:#7e22ce;">
                    <i class="fa-solid fa-briefcase"></i>
                </div>
                <h3>Placement Support</h3>
                <p>Dedicated career guidance, resume building, and interview preparation sessions.</p>
            </div>

        </div>
    </div>
</section>

{{-- ============================================================
     STATS SECTION
     ============================================================ --}}
<section class="lm-section lm-section--dark" aria-label="Our achievements">
    <div class="lm-container">
        <div class="lm-text-center lm-reveal">
            <div class="lm-section-label" style="color:rgba(255,255,255,.4);justify-content:center;">Our Numbers</div>
            <h2 class="lm-section-h2" style="color:#fff;">Trusted by Learners Across India</h2>
            <p class="lm-section-sub lm-section-sub--light" style="margin-inline:auto;">Real results, real students, real careers.</p>
        </div>
        <div class="lm-stats__grid lm-reveal lm-reveal--delay-1">
            <div class="lm-stat">
                <div class="lm-stat__num">
                    <span class="lm-counter" data-target="50" data-suffix="+">50+</span>
                </div>
                <div class="lm-stat__label">Courses Offered</div>
            </div>
            <div class="lm-stat">
                <div class="lm-stat__num">
                    <span class="lm-counter" data-target="500" data-suffix="+">500+</span>
                </div>
                <div class="lm-stat__label">Students Trained</div>
            </div>
            <div class="lm-stat">
                <div class="lm-stat__num">
                    <span class="lm-counter" data-target="4.9" data-suffix="/5">4.9/5</span>
                </div>
                <div class="lm-stat__label">Google Rating</div>
            </div>
            <div class="lm-stat">
                <div class="lm-stat__num">
                    <span class="lm-counter" data-target="100" data-suffix="+">100+</span>
                </div>
                <div class="lm-stat__label">Projects Completed</div>
            </div>
        </div>
    </div>
    {{-- Compliance certs + callback bar --}}
    <div class="lm-compliances">
        <div class="lm-container">
            <div class="lm-text-center lm-reveal">
                <div class="lm-section-label" style="justify-content:center;color:rgba(255,255,255,.4);font-size:2rem;font-weight:700;letter-spacing:.08em;">
                    Certified & Compliant
                </div>
            </div>
            <div class="lm-compliances__certs lm-reveal lm-reveal--delay-1">
                <img src="{{ ('images/cmm1.png') }}" alt="CMMI Level 3 Compliance">
                <img src="{{('images/iso.png') }}" alt="ISO/IEC 20000 Compliance">
                <img src="{{('images/iso1.png') }}" alt="ISO/IEC 27001 Compliance">
                <img src="{{('images/qm.png') }}" alt="ISO 9001 Compliance">
            </div>
        </div>
</section>

<!-- {{-- ============================================================
     ADVERTISEMENT BANNERS
     ============================================================ --}}
<section class="lm-section lm-section--white" aria-label="Featured programs">
    <div class="lm-container">
        <div class="lm-banners__grid">

            <div class="lm-banner lm-banner--dark lm-reveal">
                <div class="lm-banner__content">
                    <div class="lm-banner__brand">coursera</div>
                    <h3 class="lm-banner__h3">Design and scale sales processes using AI-powered insights.</h3>
                    <a href="#" class="lm-btn lm-btn--sm" style="background:#fff;color:#02204c;border-color:#fff;">
                        Included with Coursera Plus <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="lm-banner__graphic lm-banner__graphic-1" aria-hidden="true"></div>
            </div>

            <div class="lm-banner lm-banner--blue lm-reveal lm-reveal--delay-1">
                <div class="lm-banner__content">
                    <div class="lm-banner__brand">coursera <sup>PLUS</sup></div>
                    <h3 class="lm-banner__h3">Gain a splash of new skills with Coursera Plus for ₹7,499/year</h3>
                    <a href="#" class="lm-btn lm-btn--sm" style="background:#fff;color:#0056d2;border-color:#fff;">
                        Save now <i class="fa-solid fa-arrow-right"></i>
                    </a>
                </div>
                <div class="lm-banner__graphic lm-banner__graphic-2" aria-hidden="true">
                    <div class="lm-banner__price">
                        <span class="p-old">₹13,999</span>
                        <span class="p-new">₹7,499</span>
                        <span class="p-yr">/year</span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section> -->

{{-- ============================================================
     FINAL CTA
     ============================================================ --}}
<section class="lm-section lm-section--cream lm-text-center" aria-labelledby="final-cta-heading">
    <div class="lm-container lm-reveal">
        <div class="lm-section-label" style="justify-content:center;">Start Your Journey Today</div>
        <h2 class="lm-section-h2" id="final-cta-heading">Be future ready, start learning</h2>
        <p class="lm-section-sub" style="margin-inline:auto;margin-bottom:2rem;">
            Join 500+ students who transformed their careers with Li-Mat Soft Solutions.
        </p>
        <a href="#courses" class="lm-btn lm-btn--primary lm-btn--lg lm-btn--pill">
            Explore Courses <span class="lm-btn__arrow"><i class="fa-solid fa-arrow-right"></i></span>
        </a>
    </div>
</section>

<section class="trending-courses" id="trending-courses">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <span class="trending-label"><i class="fa-solid fa-fire"></i> Trending Now</span>
                    <h2>Trending Courses</h2>
                    <p>Explore the most popular courses handpicked by thousands of learners worldwide.</p>
                </div>

                <div class="trending-grid fade-in-up">
                    <!-- Course Card 1 -->
                    <div class="trending-card" id="trending-card-1">
                        <div class="trending-card-img">
                            <img src="{{('images/python2.webp') }}" alt="Python for Data Science Course">
                            <span class="popular-badge"><i class="fa-solid fa-bolt"></i> Popular</span>
                        </div>
                        <div class="trending-card-body">
                            <h3 class="trending-card-title">Python for Data Science & ML Bootcamp</h3>
                            <p class="trending-card-desc">Master Python, NumPy, Pandas, Matplotlib, Seaborn, and
                                Scikit-Learn for real-world data analysis.</p>
                            <div class="trending-card-rating">
                                <div class="stars">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                </div>
                                <span class="rating-value">4.7</span>
                                <span class="rating-count">(32,813 ratings)</span>
                            </div>
                            <div class="trending-card-footer">
                                <a href="{{ url('/data-science') }}" class="btn-know-more" id="know-more-python-ds">Know
                                    more <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Course Card 2 -->
                    <div class="trending-card" id="trending-card-2">
                        <div class="trending-card-img">
                            <img src="{{('images/machinelearning.jpg') }}" alt="Machine Learning A-Z Course">
                            <span class="popular-badge"><i class="fa-solid fa-bolt"></i> Popular</span>
                        </div>
                        <div class="trending-card-body">
                            <h3 class="trending-card-title">Machine Learning A-Z: AI, Python & R</h3>
                            <p class="trending-card-desc">Learn to create Machine Learning algorithms in Python & R from
                                industry experts with hands-on projects.</p>
                            <div class="trending-card-rating">
                                <div class="stars">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                </div>
                                <span class="rating-value">4.8</span>
                                <span class="rating-count">(415,156 ratings)</span>
                            </div>
                            <div class="trending-card-footer">
                                <a href="{{ url('/machine-learning') }}" class="btn-know-more" id="know-more-ml-az">Know
                                    more <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Course Card 3 -->
                    <div class="trending-card" id="trending-card-3">
                        <div class="trending-card-img">
                            <img src="{{('images/digitalm.png') }}" alt="Digital Marketing Specialization Course">
                            <span class="popular-badge"><i class="fa-solid fa-bolt"></i> Popular</span>
                        </div>
                        <div class="trending-card-body">
                            <h3 class="trending-card-title">Digital Marketing Specialization</h3>
                            <p class="trending-card-desc">Learn SEO, social media, and online advertising to grow brands
                                digitally.</p>
                            <div class="trending-card-rating">
                                <div class="stars">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-regular fa-star"></i>
                                </div>
                                <span class="rating-value">4.6</span>
                                <span class="rating-count">(29,605 ratings)</span>
                            </div>
                            <div class="trending-card-footer">
                                <a href="{{ url('/digital-marketing') }}" class="btn-know-more"
                                    id="know-more-digital-marketing">Know more <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>

                    <!-- Course Card 4 -->
                    <div class="trending-card" id="trending-card-4">
                        <div class="trending-card-img">
                            <img src="{{('images/digitalana.png') }}" alt="Data Analytics with Power BI Course">
                            <span class="popular-badge bestseller-badge"><i class="fa-solid fa-bolt"></i>
                                Bestseller</span>
                        </div>
                        <div class="trending-card-body">
                            <h3 class="trending-card-title">Data Analytics with Power BI</h3>
                            <p class="trending-card-desc">Transform raw data into interactive dashboards. Master Power
                                BI, DAX, and advanced analytics.</p>
                            <div class="trending-card-rating">
                                <div class="stars">
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star"></i>
                                    <i class="fa-solid fa-star-half-stroke"></i>
                                </div>
                                <span class="rating-value">4.7</span>
                                <span class="rating-count">(283,539 ratings)</span>
                            </div>
                            <div class="trending-card-footer">
                                <a href="{{ url('/data-analytics') }}" class="btn-know-more"
                                    id="know-more-data-analytics">Know
                                    more <i class="fa-solid fa-arrow-right"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

</main>
@endsection
