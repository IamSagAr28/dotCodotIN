@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Digital Marketing Training in Bangalore | Advanced Certification</title>
    <meta name="description"
        content="Master SEO, SEM, SMM and Content Strategy. Advanced Certification in Digital Marketing with 100% placement assistance in Bangalore.">
    <link rel="stylesheet" href="{{('css/style.css') }}">
    <link rel="stylesheet" href="{{('css/dm-modern.css') }}">
    <!-- Google Fonts: Roboto -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700;900&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection

@section('content')


    <main>
        <main>
            <section class="dm-modern-hero">
                <!-- Background Elements -->
                <div class="dm-dynamic-bg"></div>
                <div class="dm-gradient-overlay"></div>
                <div class="circuit-pattern" style="opacity: 0.2"></div>

                <div class="container dm-hero-container">
                    <!-- Content Left Side -->
                    <div class="dm-hero-content">
                        <div class="dm-tagline">New 2026 Batch Enrollment Open</div>

                        <h1 class="dm-hero-title" style="font-size: 40px;margin-left:-100px">
                            Digital Marketing Course<br>
                            <span style="margin-left:-230px">in Bangalore</span>
                        </h1>

                        <p class="dm-description">
                            Build your career with Li-Mat, offers AI-Powered Digital Marketing Course in Bangalore with
                            placement at best affordable Fees.
                        </p>

                        <div class="dm-hero-ctas">
                            <a href="{{ route('enroll', ['course' => 'digital-marketing']) }}" class="btn-dm-main">
                                Enroll Now <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            <a href="https://wa.me/918799488096" class="btn-dm-sec">
                                Free Demo Class
                            </a>
                        </div>
                    </div>

                    <!-- Visual Right Side -->
                    <div class="dm-hero-visuals">
                        <div class="dm-visual-wrapper">
                            <!-- Main Image Element -->
                            <div class="dm-main-img-container">
                                <div class="dm-main-img-inner">
                                    <img src="{{ ('images/placement.png') }}" alt="Digital Marketing Expert"
                                        onerror="this.src='https://images.unsplash.com/photo-1432888622747-4eb9a8f2c293?q=80&w=1500&auto=format&fit=crop'">
                                </div>
                            </div>

                            <!-- Floating KPI Cards -->
                            {{-- <div class="dm-floating-card dm-card-1">
                                <div class="icon-box-float"><i class="fa-solid fa-bullseye"></i></div>
                                <div class="text-float">
                                    <h5>3 Month</h5>
                                    <p>Traning</p>
                                </div>
                            </div> --}}

                            {{-- <div class="dm-floating-card dm-card-2">
                                <div class="icon-box-float"><i class="fa-solid fa-chart-line"></i></div>
                                <div class="text-float">
                                    <h5>1 Month</h5>
                                    <p>Tranning</p>
                                </div>
                            </div> --}}
                        </div>
                    </div>
                </div>
            </section>

            <section class="unique-features">
                <div class="container">
                    <!-- Stats Bar -->
                    <div class="stats-bar fade-in-up">
                        <div class="stat-item">
                            <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
                            <div class="stat-text">
                                <p class="stat-label">Learning Format</p>
                                <h4 class="stat-value">100% Practical Sessions</h4>
                            </div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-icon"><i class="fa-regular fa-clock"></i></div>
                            <div class="stat-text">
                                <p class="stat-label">Cohort Starts On</p>
                                <h4 class="stat-value">March 2026</h4>
                            </div>
                        </div>
                        <div class="stat-item">
                            <div class="stat-icon"><i class="fa-solid fa-briefcase"></i></div>
                            <div class="stat-text">
                                <p class="stat-label">Course Duration</p>
                                <h4 class="stat-value">3 Months</h4>
                            </div>
                        </div>
                    </div>

                    <!-- Section Heading -->
                    <div class="section-header text-center fade-in-up">
                        <h2>What Makes This Course Unique</h2>
                        <p>Go beyond theory. Work on live client projects using professional agency workflows and master
                            the
                            entire digital marketing ecosystem from SEO to Performance Marketing.</p>
                    </div>

                    <!-- Features Grid -->
                    <div class="features-grid">
                        <div class="feature-card fade-in-up">
                            <div class="feature-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                            <h3>SEO & SEM Mastery</h3>
                            <p>Dominant search results with advanced SEO techniques and high-converting Google Ads
                                campaigns.</p>
                        </div>
                        <div class="feature-card fade-in-up">
                            <div class="feature-icon"><i class="fa-solid fa-screwdriver-wrench"></i></div>
                            <h3>50+ Standard Tools</h3>
                            <p>Gain hands-on experience with Ahrefs, SEMrush, Meta Ads Manager, and Google Search
                                Console.
                            </p>
                        </div>
                        <div class="feature-card fade-in-up">
                            <div class="feature-icon"><i class="fa-solid fa-building-user"></i></div>
                            <h3>Agency-Style Learning</h3>
                            <p>Learn in a simulated agency environment, managing actual marketing budgets and client
                                expectations.</p>
                        </div>
                        <div class="feature-card fade-in-up">
                            <div class="feature-icon"><i class="fa-solid fa-laptop-code"></i></div>
                            <h3>Paid Internships</h3>
                            <p>Secure a 30-day paid internship upon completion to practice your skills on real business
                                cases.</p>
                        </div>
                        <div class="feature-card fade-in-up">
                            <div class="feature-icon"><i class="fa-solid fa-bullseye"></i></div>
                            <h3>Strategic Planning</h3>
                            <p>Master the art of creating multi-channel marketing strategies that drive measurable ROI.
                            </p>
                        </div>
                        <div class="feature-card fade-in-up">
                            <div class="feature-icon"><i class="fa-solid fa-handshake"></i></div>
                            <h3>300+ Placement Partners</h3>
                            <p>Get exclusive access to our network of 300+ hiring companies across Bangalore and India.
                            </p>
                        </div>
                    </div>
                </div>
            </section>

            <section class="course-overview">
                <div class="container">
                    <h2 class="text-center section-main-title">Digital Marketing Training Overview</h2>
                    <div class="course-overview-layout">
                        <div class="course-overview-image fade-in-up">
                            <img src="{{ ('images/digital.png') }}" alt="Digital Marketing Training in Bangalore">
                        </div>
                        <div class="course-overview-content fade-in-up delay-1">
                            <h3>Master the Art of Digital Growth</h3>
                            <p>Transform your digital presence into a growth engine. Our comprehensive Digital Marketing
                                program
                                covers everything from SEO and SEM to Social Media and Content Strategy.</p>
                            <ul class="course-features">
                                <li><i class="fa-solid fa-check-circle"></i> Master 50+ Industry Tools</li>
                                <li><i class="fa-solid fa-check-circle"></i> Hands-on with Live Client Projects</li>
                                <li><i class="fa-solid fa-check-circle"></i> 100% Job Guaranteed</li>
                                <li><i class="fa-solid fa-check-circle"></i> Google & Meta Certification Prep</li>
                            </ul>
                            {{-- <a href="#curriculum-roadmap" class="btn btn-primary">Explore Full Curriculum</a> --}}
                        </div>
                    </div>
                </div>
            </section>

     

               {{-- Hiring Process Section --}}
<section class="hiring-process-section">
    <div class="container">
        <h2 class="fade-in-up">Get Hired For A Digital Marketing Job With 5 Easy Steps</h2>

        <div class="steps-container">
            <!-- Step 1 -->
            <div class="step-item fade-in-up">
                <div class="step-number">1</div>
                <div class="step-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                <div class="step-label">Enroll In Our<br>Course</div>
            </div>

            <!-- Step 2 -->
            <div class="step-item fade-in-up delay-1">
                <div class="step-number">2</div>
                <div class="step-icon"><i class="fa-solid fa-file-signature"></i></div>
                <div class="step-label">Secure An Offer<br>Letter</div>
            </div>

            <!-- Step 3 -->
            <div class="step-item fade-in-up delay-2">
                <div class="step-number">3</div>
                <div class="step-icon"><i class="fa-solid fa-award"></i></div>
                <div class="step-label">Complete Your<br>Training</div>
            </div>

            <!-- Step 4 -->
            <div class="step-item fade-in-up delay-3">
                <div class="step-number">4</div>
                <div class="step-icon"><i class="fa-solid fa-laptop-code"></i></div>
                <div class="step-label">Practice with Paid<br>Internship</div>
            </div>

            <!-- Step 5 -->
            <div class="step-item fade-in-up delay-4">
                <div class="step-number">5</div>
                <div class="step-icon"><i class="fa-solid fa-trophy"></i></div>
                <div class="step-label">Start Your<br>Job</div>
            </div>
        </div>

        <form class="hiring-form-container fade-in-up delay-5">
            @csrf
            <a href="https://wa.me/918799488096" class="btn-speak" target="_blank" rel="noopener noreferrer">
                Speak With Expert
            </a>
        </form>
    </div>
</section>
               

            <section class="curriculum-roadmap">
                <div class="container">
                    <div class="section-header text-center fade-in-up">
                        <h2>Complete Curriculum Roadmap</h2>
                        <p>A structured journey from digital foundations to advanced performance marketing and strategy.
                        </p>
                    </div>


                    {{-- make a div here --}}
                    <div class="main-container">

                        <!-- Left Side -->
                        <div class="left-section">

                            {{-- module first --}}

                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-solid fa-lightbulb"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3>Introduction to Digital Marketing</h3>
                                    </div>

                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                </div>
                                <div class="dropdown-content">
                                    <ul class="roadmapp-list">
                                        <li><i class="fa-regular fa-circle-check"></i> What is Digital Marketing</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Evolution of Digital Marketing</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Core concepts of Digital Marketing
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Scope of Digital Marketing</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Traditional Marketing Vs. Digital
                                            Marketing</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Benefits of Digital Marketing</li>
                                    </ul>
                                </div>
                            </div>

                            {{-- second module --}}
                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-solid fa-globe"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3> Website Development</h3>
                                    </div>
                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>
                                </div>
                                <div class="dropdown-content">
                                <ul class="roadmap-list">

                                    <li><i class="fa-regular fa-circle-check"></i>Basics of website development</li>
                                    <li><i class="fa-regular fa-circle-check"></i>WordPress Website</li>
                                    <li><i class="fa-regular fa-circle-check"></i>WordPress Website Creation (Domain
                                        and
                                        Hosting)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> WordPress Website Creation (Pages &
                                        Plugins)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Landing pages</li>
                                </ul>
                                </div>
                            </div>

                            {{-- third module --}}


                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-solid fa-palette"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3> Graphic Designing</h3>
                                    </div>
                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>
                                </div>
                                <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Graphic Designing (Canva,
                                        PosterMyWall)
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Creating logos</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Posters and Banners</li>
                                </ul>
                                </div>
                            </div>

                            {{--fourth module --}}

                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-solid fa-chart-pie"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3>Google Analytics</h3>
                                    </div>

                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                </div>
                                <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> What is Digital Marketing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Evolution of Digital Marketing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Core concepts of Digital Marketing
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Scope of Digital Marketing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Traditional Marketing Vs. Digital
                                        Marketing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Benefits of Digital Marketing</li>
                                </ul>
                                </div>
                            </div>

                            {{-- fifth module --}}
                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3>On-page SEO</h3>
                                    </div>
                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                </div>
                                <div class="dropdown-content">
                                <ul class="roadmap-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Importance of Digital Marketing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Sources of traffic to your site</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Product discovery and how search
                                        engines
                                        work</li>
                                    <li><i class="fa-regular fa-circle-check"></i> What is SEO?</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Keywords planning and best practices
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Keyword research tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> On-page optimization</li>
                                </ul>
                                </div>
                            </div>

                            {{-- sixth module --}}

                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-solid fa-link"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3>Off-page Optimization</h3>
                                    </div>

                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                </div>

                                <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> What is off-page SEO?</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Off-page link-building techniques
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Google Search Console & Bing
                                        Webmaster
                                        tool</li>
                                    <li><i class="fa-regular fa-circle-check"></i> SEOptimer tool for tracking</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Website design best practices for SEO
                                    </li>
                                </ul>
                                </div>
                            </div>

                            {{-- seventh module --}}

                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-brands fa-facebook"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3>SMM - Facebook & Instagram</h3>
                                    </div>
                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                </div>
                                <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Understanding of Social Media
                                        Marketing
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Marketing with Facebook</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Setting up FB Business Manager</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Setting up Facebook Paid Ads</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Marketing with Instagram</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Creating Instagram Business Account
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Organic Marketing on Instagram</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Instagram Ads & Strategy</li>
                                </ul>
                                </div>
                            </div>
                            {{-- eight module --}}

                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-brands fa-youtube"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3> SMM - YouTube</h3>
                                    </div>

                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>
                                </div>

                                <div class="dropdown-content">
                                    <ul class="roadmapp-list">
                                        <li><i class="fa-regular fa-circle-check"></i> Introduction To YouTube</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Creating a Channel On YouTube</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Best Practices for YouTube Channels
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Different Types of videos</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Creating Paid ad Campaigns</li>
                                        <li><i class="fa-regular fa-circle-check"></i> YouTube ad Formats & Analytics</li>
                                    </ul>
                                </div>
                            </div>

                            {{-- nine module --}}
                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmap-header">
                                    <div class="roadmapp-icon"><i class="fa-brands fa-twitter"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3>SMM - Twitter & LinkedIn</h3>
                                    </div>
                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>


                                </div>
                                <div class="dropdown-content">
                                    <ul class="roadmapp-list">
                                        <li><i class="fa-regular fa-circle-check"></i> Introduction to marketing with
                                            Twitter
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Creating a brand profile on Twitter
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Best practices & Campaigns on Twitter
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Twitter Analytics</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Marketing With LinkedIn</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Business profile on LinkedIn</li>
                                        <li><i class="fa-regular fa-circle-check"></i> LinkedIn Ads & Best Practices</li>
                                    </ul>
                                </div>
                            </div>

                            {{-- tenth module --}}
                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-solid fa-handshake"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3>Affiliate Marketing</h3>
                                    </div>

                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                </div>
                                <div class="dropdown-content">
                                    <ul class="roadmapp-list">
                                        <li><i class="fa-regular fa-circle-check"></i> Understanding Affiliate Marketing
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Key Terminology</li>
                                        <li><i class="fa-regular fa-circle-check"></i> How Affiliate Marketing Works</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Setting Up as a Merchant</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Setting Up as an Affiliate</li>
                                    </ul>
                                </div>
                            </div>

                            {{-- eleven module --}}
                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-solid fa-bullhorn"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3>SEM - Google Ads</h3>
                                    </div>

                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                </div>
                                <div class="dropdown-content">
                                    <ul class="roadmapp-list">
                                        <li><i class="fa-regular fa-circle-check"></i> Overview of Search Engine Marketing
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Search and Display Marketing</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Setting up a paid search campaign
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Search & Display using Google Ads
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Improve conversions using Google Ads
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> SEM best practices</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Google AdSense & display ads</li>
                                    </ul>
                                </div>
                            </div>

                            {{-- twelth module --}}


                            <div class="roadmapp-card fade-in-up">
                                <div class="roadmapp-header">
                                    <div class="roadmapp-icon"><i class="fa-solid fa-envelope"></i></div>
                                    <div class="roadmapp-title-area">
                                        <h3>Email Marketing</h3>
                                    </div>

                                    <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                        <i class="fa-solid fa-chevron-down"></i>
                                    </button>

                                </div>
                                <div class="dropdown-content">
                                    <ul class="roadmap-list">
                                        <li><i class="fa-regular fa-circle-check"></i> Basics of Email Marketing</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Email Marketing Cycle</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Subscriber management</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Best Practices for Email Marketing
                                        </li>
                                        <li><i class="fa-regular fa-circle-check"></i> Spam Management</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Key metrics and KPIs</li>
                                        <li><i class="fa-regular fa-circle-check"></i> Tools of Email Marketing</li>
                                    </ul>
                                </div>
                            </div>
                        </div>


                        <script>
                            function toggleDropdown(button) {

                                let content = button.closest(".roadmapp-card")
                                    .querySelector(".dropdown-content");


                                content.classList.toggle("show");

                                button.classList.toggle("active");

                            }
                        </script>
                        <!-- Right Side -->
                        <div class="roadmap-container">

                            <!-- Left Side -->
                            <div class="roadmap-grid">

                                <!-- Yahan tumhare 12 roadmap-card rahenge -->
                                <!-- Module 1 -->
                                <!-- Module 2 -->
                                <!-- Module 3 -->
                                <!-- ... -->
                                <!-- Module 12 -->

                            </div>

                            <!-- Right Side -->
                            <div class="roadmapp-cta">

                                <div class="ctaa-card">

                                    {{-- Tumhara pura form yahin paste kar do --}}
                                    <h2>Admissions Close On 26<sup>th</sup> Feb</h2>
                                    <br>

                                    <div class="countdownn-container" id="countdown">
                                        <div class="timer-item">
                                            <span class="timer-label">Days</span>
                                            <div class="timer-box" id="days">03</div>
                                        </div>
                                        <div class="timer-item">
                                            <span class="timer-label">Hours</span>
                                            <div class="timer-box" id="hours">06</div>
                                        </div>
                                        <div class="timer-item">
                                            <span class="timer-label">Minutes</span>
                                            <div class="timer-box" id="minutes">54</div>
                                        </div>
                                        <div class="timer-item">
                                            <span class="timer-label">Seconds</span>
                                            <div class="timer-box" id="seconds">35</div>
                                        </div>
                                    </div>

                                    <form class="inquiry-formm">
                                        @csrf

                                        <div class="formm-group">
                                            <input type="text" placeholder="Name*" required>
                                        </div>

                                        <div class="formm-group">
                                            <input type="email" placeholder="Email*" required>
                                        </div>

                                        <div class="formm-group phone-input-group">
                                            <select class="country-code">
                                                <option value="IN">IN</option>
                                                <option value="US">US</option>
                                                <option value="UK">UK</option>
                                            </select>

                                            <span>+91</span>

                                            <input type="tel" placeholder="Phone Number*" required>
                                        </div>

                                        <div class="radio-group">
                                            <span>Inquiry for :</span>

                                            <div class="radio-items">
                                                <label class="radio-item">
                                                    <input type="radio" name="inquiry_type" value="student" checked>
                                                    Student
                                                </label>

                                                <label class="radio-item">
                                                    <input type="radio" name="inquiry_type" value="professional">
                                                    Professional
                                                </label>
                                            </div>
                                        </div>

                                        <div class="checkbox-group">
                                            <input type="checkbox" id="privacy-rm-ml" required>

                                            <label for="privacy-rm-ml">
                                                By providing your contact details, you agree to our
                                                <a href="#">Privacy Policy</a>
                                            </label>
                                        </div>

                                        <button type="submit" class="btn-advisor">
                                            Talk to Our Advisor
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>
                    </div>

                    <!-- Tech Stack Section -->
                    <div class="tech-stack-container fade-in-up">
                        <h3>Tools You'll Master</h3>
                        <div class="tech-grid">
                            <span class="tech-pill">Google Analytics 4</span>
                            <span class="tech-pill">Google Search Console</span>
                            <span class="tech-pill">Meta Ads Manager</span>
                            <span class="tech-pill">Google Ads</span>
                            <span class="tech-pill">SEMrush</span>
                            <span class="tech-pill">Ahrefs</span>
                            <span class="tech-pill">Canva Pro</span>
                            <span class="tech-pill">WordPress</span>
                            <span class="tech-pill">Mailchimp</span>
                            <span class="tech-pill">HubSpot</span>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Glimpses Section -->
            <section class="glimpses-section">
                <div class="container text-center">
                    <h2 class="fade-in-up">Glimpses From Our Digital Marketing <br>Classes In Bangalore</h2>
                    <p class="fade-in-up glimpses-desc">Our training programs across various locations are designed to
                        provide practical knowledge and skills ensuring every participant is well-equipped to excel in
                        the
                        digital marketing industry. In particular, our digital marketing classes in Bangalore are
                        meticulously designed to impart practical knowledge and hands-on skills, ensuring every
                        participant
                        is thoroughly equipped to excel in the dynamic field of digital marketing.</p>

                    <div class="glimpses-grid">
                        <div class="glimpse-card fade-in-up">
                            <img src="{{ ('images/session1.jpeg') }}"
                                alt="Digital Marketing Class Session 1">
                        </div>
                        <div class="glimpse-card fade-in-up delay-1">
                            <img src="{{ ('images/session2.jpeg') }}"
                                alt="Digital Marketing Class Session 2">
                        </div>
                        <div class="glimpse-card fade-in-up delay-2">
                            <img src="{{ ('images/limat 2.jpeg') }}" alt="Digital Marketing Class Session 3">
                        </div>
                        <div class="glimpse-card fade-in-up delay-3">
                            <img src="{{ ('images/session3.jpeg') }}"
                                alt="Digital Marketing Class Session 4">
                        </div>
                    </div>
                </div>
            </section>

            <section class="why-choose">
                <div class="container">
                    <div class="section-header text-center fade-in-up">
                        <h2 class="text-dark">Why Choose This Program</h2>
                        <p class="text-muted">Learn in the heart of Bangalore's tech ecosystem with direct exposure
                            to
                            industry trends and hiring partners.</p>
                    </div>

                    <div class="choose-grid">
                        <div class="choose-card fade-in-up">
                            <div class="choose-icon"><i class="fa-solid fa-city"></i></div>
                            <h3>Tech Hub Edge</h3>
                            <p style="color:rgb(57, 55, 55);">Learn in Bangalore, the Silicon Valley of India, with proximity to 1000s of startups and
                                agencies.</p>
                        </div>
                        <div class="choose-card fade-in-up">
                            <div class="choose-icon"><i class="fa-solid fa-rocket"></i></div>
                            <h3>Hands-On Learning</h3>
                            <p style="color:rgb(57, 55, 55);">Manage real marketing budgets on live client projects to build a performance-driven
                                portfolio.</p>
                        </div>
                        <div class="choose-card fade-in-up">
                            <div class="choose-icon"><i class="fa-solid fa-users-gear"></i></div>
                            <h3>Expert Mentorship</h3>
                            <p style="color:rgb(57, 55, 55);">Learn from active digital marketers who have spent 10+ years scaling brands globally.</p>
                        </div>
                        <div class="choose-card fade-in-up">
                            <div class="choose-icon"><i class="fa-solid fa-chart-line"></i></div>
                            <h3>Result Oriented</h3>
                            <p style="color:rgb(57, 55, 55);">Focus on measurable outcomes - learn to track conversions and optimize for high ROI.</p>
                        </div>
                        <div class="choose-card fade-in-up">
                            <div class="choose-icon"><i class="fa-solid fa-award"></i></div>
                            <h3>Global Certification</h3>
                            <p style="color:rgb(57, 55, 55);">Earn industry-recognized certificates that validate your skills across SEO, SEM, and SMM.
                            </p>
                        </div>
                        <div class="choose-card fade-in-up">
                            <div class="choose-icon"><i class="fa-solid fa-briefcase"></i></div>
                            <h3>Startup Culture</h3>
                            <p style="color:rgb(57, 55, 55);">Perfect for those looking to launch their own business or join high-growth early-stage
                                startups.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- DM Tools Section -->
            <section class="dm-tools-section">
                <div class="container text-center">
                    <div class="section-header fade-in-up">
                        <h2 class="tools-title">Tools Covered In Our Course Curriculum</h2>
                        <p class="tools-desc">Make complex things easier and gain a competitive edge by mastering 50+
                            digital marketing tools (both free and paid).</p>
                    </div>

                    <div class="dm-tools-grid fade-in-up">
                        <div class="dm-tool-item">
                            <img src="{{('images/SEOptimer.png') }}" alt="SEO ptimer">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{ ('images/ahrefs.png') }}" alt="Ahrefs">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/similarweb.png') }}" alt="SimilarWeb">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/pingdom.png') }}" alt="Pingdom">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/Buffer.png') }}" alt="Buffer">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{ ('images/mailchump.png') }}" alt="Mailchimp">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/googlebussiness.jpg') }}" alt="Google Business Profile">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/elementor.webp') }}" alt="Elementor">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/woorank.png') }}" alt="Woorank">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/YouStudio.png') }}" alt="YouTube Studio">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/whatsapp business.png') }}" alt="WhatsApp Business">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{ ('images/LinkedIn ads.png') }}" alt="LinkedIn Ads">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/MOZ.jpg') }}" alt="MOZ">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/Small SEO.jpg') }}" alt="Small SEO Tools">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/googleads.png') }}" alt="Google Keyword Planner">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{ ('images/googleana.png') }}" alt="Google Analytics">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{('images/semrush.png') }}" alt="SEMRush">
                        </div>
                        <div class="dm-tool-item">
                            <img src="{{ ('images/console.jpg') }}" alt="Google Search Console">
                        </div>
                    </div>
                </div>
            </section>

            <!-- Opportunities and Eligibility Section -->
            <section class="opportunities-section">
                <div class="container">
                    <div class="section-header text-center fade-in-up">
                        <h2>Career Opportunities & Eligibility</h2>
                        <p>Unlock your potential in digital marketing with comprehensive training and placement support</p>
                    </div>

                    <div class="opportunities-grid fade-in-up">
                        <!-- Career Opportunities Card -->
                        <div class="opportunity-card">
                            <div class="card-header">
                                <div class="header-icon">
                                    <i class="fa-solid fa-briefcase"></i>
                                </div>
                                <div class="header-content">
                                    <h3>Job Opportunities</h3>
                                    <p>Top roles after course completion</p>
                                </div>
                            </div>
                            <div class="career-grid">
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-chart-line"></i>
                                    </div>
                                    <div class="career-info">
                                        <h4>Digital Marketing Director</h4>
                                        <span>Strategic Leadership</span>
                                    </div>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-bullhorn"></i>
                                    </div>
                                    <div class="career-info">
                                        <h4>Digital Content Manager</h4>
                                        <span>Content Strategy</span>
                                    </div>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-users"></i>
                                    </div>
                                    <div class="career-info">
                                        <h4>Digital Marketing Manager</h4>
                                        <span>Team Management</span>
                                    </div>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-bullseye"></i>
                                    </div>
                                    <div class="career-info">
                                        <h4>PPC Specialist</h4>
                                        <span>Paid Advertising</span>
                                    </div>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-laptop"></i>
                                    </div>
                                    <div class="career-info">
                                        <h4>Digital Marketing Associate</h4>
                                        <span>Entry Level</span>
                                    </div>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-share-nodes"></i>
                                    </div>
                                    <div class="career-info">
                                        <h4>Social Media Manager</h4>
                                        <span>Social Strategy</span>
                                    </div>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-search"></i>
                                    </div>
                                    <div class="career-info">
                                        <h4>SEO Specialist</h4>
                                        <span>Search Optimization</span>
                                    </div>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-pen-nib"></i>
                                    </div>
                                    <div class="career-info">
                                        <h4>Content Marketing Manager</h4>
                                        <span>Content Creation</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Eligibility Card -->
                        <div class="opportunity-card">
                            <div class="card-header">
                                <div class="header-icon">
                                    <i class="fa-solid fa-user-check"></i>
                                </div>
                                <div class="header-content">
                                    <h3>Who Can Join?</h3>
                                    <p>Perfect for diverse backgrounds</p>
                                </div>
                            </div>
                            <div class="eligibility-grid">
                                <div class="eligibility-item">
                                    <div class="eligibility-icon">
                                        <i class="fa-solid fa-user-tie"></i>
                                    </div>
                                    <div class="eligibility-content">
                                        <h4>Professionals</h4>
                                        <p>Looking to upskill or switch careers</p>
                                    </div>
                                </div>
                                <div class="eligibility-item">
                                    <div class="eligibility-icon">
                                        <i class="fa-solid fa-search-location"></i>
                                    </div>
                                    <div class="eligibility-content">
                                        <h4>Job Seekers</h4>
                                        <p>Wanting to enhance employability</p>
                                    </div>
                                </div>
                                <div class="eligibility-item">
                                    <div class="eligibility-icon">
                                        <i class="fa-solid fa-lightbulb"></i>
                                    </div>
                                    <div class="eligibility-content">
                                        <h4>Entrepreneurs</h4>
                                        <p>Business owners wanting digital skills</p>
                                    </div>
                                </div>
                                <div class="eligibility-item">
                                    <div class="eligibility-icon">
                                        <i class="fa-solid fa-store"></i>
                                    </div>
                                    <div class="eligibility-content">
                                        <h4>Small Business Owners</h4>
                                        <p>Looking to grow their business online</p>
                                    </div>
                                </div>
                                <div class="eligibility-item">
                                    <div class="eligibility-icon">
                                        <i class="fa-solid fa-graduation-cap"></i>
                                    </div>
                                    <div class="eligibility-content">
                                        <h4>Students</h4>
                                        <p>Building practical digital skills</p>
                                    </div>
                                </div>
                                <div class="eligibility-item">
                                    <div class="eligibility-icon">
                                        <i class="fa-solid fa-heart"></i>
                                    </div>
                                    <div class="eligibility-content">
                                        <h4>Marketing Enthusiasts</h4>
                                        <p>Passionate about digital marketing</p>
                                    </div>
                                </div>
                                <div class="eligibility-item">
                                    <div class="eligibility-icon">
                                        <i class="fa-solid fa-award"></i>
                                    </div>
                                    <div class="eligibility-content">
                                        <h4>Graduates</h4>
                                        <p>Fresh graduates starting their career</p>
                                    </div>
                                </div>
                                <div class="eligibility-item">
                                    <div class="eligibility-icon">
                                        <i class="fa-solid fa-laptop-code"></i>
                                    </div>
                                    <div class="eligibility-content">
                                        <h4>Freelancers</h4>
                                        <p>Looking to expand service offerings</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


          {{-- student review --}}



<div class="student-review-container">
    <h2>Student Review</h2>

    <div class="student-review">
      
      <!-- Card 1 -->
      <div class="card">
        <div class="card-inner">
          <div class="card-header">
            <div class="profile-ring">
              <img src="{{ ('images/up.jpeg') }}" alt="Urvashi Dewani" style="height: 85px; width:100px">
            </div>
            <div class="user-info">
              <h4 class="user-name">Urvashi Dewani</h4>
              <p class="user-role">Digital Marketing Executive</p>
              <div class="star-rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
            </div>
          </div>
          <div class="gold-divider"><span class="logo-badge">Li-Mat</span></div>
          <div class="card-body">
            Thanks to the training I recived at Li-Mat Soft Solution,I was able to secure a position as a Digital
            Marketing Executive at Milltex Sportswere Corp. This training covered everything from SEO and SEM to social media and analytic.
          </div>
        </div>
      </div>

      <!-- Card 2 -->
      <div class="card">
        <div class="card-inner">
          <div class="card-header">
            <div class="profile-ring">
              <img src="{{ ('images/priya.jpg') }}" alt="Priya Nayak" style="height: 85px; width:100px">
            </div>
            <div class="user-info">
              <h4 class="user-name">Priya Nayak</h4>
              <p class="user-role">SEO Executive</p>
              <div class="star-rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
            </div>
          </div>
          <div class="gold-divider"><span class="logo-badge">Li-Mat</span></div>
          <div class="card-body">
             At Li-Mat Soft Solution, I learned essential digital marketing skill like SEO ,SMO,SMM,SEM,
            Google Analytics ,Console ,Web Audit ,AI Tools,and many more. The best part was the working on client's project as they promised.          </div>
        </div>
      </div>

      <!-- Card 3 -->
      <div class="card">
        <div class="card-inner">
          <div class="card-header">
            <div class="profile-ring">
              <img src="{{ ('images/rohit.jpeg') }}" alt="Rohit Singh" style="height: 85px; width:100px">
            </div>
            <div class="user-info">
              <h4 class="user-name">Rohit Singh</h4>
              <p class="user-role">Digital Marketing TL</p>
              <div class="star-rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
            </div>
          </div>
          <div class="gold-divider"><span class="logo-badge">Li-Mat</span></div>
          <div class="card-body">
            As a digital marketing professional, my experience at Li-Mat Soft Solution was outstanding.
            I deepened my knowledge in SEO, SEM ,content strategy and advanve analytics.
          </div>
        </div>
      </div>

      <!-- Card 4 -->
      <div class="card">
        <div class="card-inner">
          <div class="card-header">
            <div class="profile-ring">
              <img src="{{ ('images/sneha.jpeg') }}" alt="Sneh Priya" style="height: 85px; width:100px">
            </div>
            <div class="user-info">
              <h4 class="user-name">Sneh Priya</h4>
              <p class="user-role">SMM Executive</p>
              <div class="star-rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
            </div>
          </div>
          <div class="gold-divider"><span class="logo-badge">Li-Mat</span></div>
          <div class="card-body">
            I Gained expertise in Google Analytics, Console, Web Audit, and AI Tools. Working on real client projects prepared me well for industry challenges.
          </div>
        </div>
      </div>

      <!-- Card 5 -->
      <div class="card">
        <div class="card-inner">
          <div class="card-header">
            <div class="profile-ring">
              <img src="https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&q=80&w=200" alt="Aman Kumar">
            </div>
            <div class="user-info">
              <h4 class="user-name">Aman Kumar</h4>
              <p class="user-role">PPC Specialist</p>
              <div class="star-rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
            </div>
          </div>
          <div class="gold-divider"><span class="logo-badge">Li-Mat</span></div>
          <div class="card-body">
            The Google Ads and PPC campaign training was top notch. The practical exposure to budget optimization helped me crack my dream job.
          </div>
        </div>
      </div>

      <!-- Card 6 -->
      <div class="card">
        <div class="card-inner">
          <div class="card-header">
            <div class="profile-ring">
              <img src="https://images.unsplash.com/photo-1524504388940-b1c1722653e1?auto=format&fit=crop&q=80&w=200" alt="Ananya Roy">
            </div>
            <div class="user-info">
              <h4 class="user-name">Ananya Roy</h4>
              <p class="user-role">Content Strategist</p>
              <div class="star-rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
            </div>
          </div>
          <div class="gold-divider"><span class="logo-badge">Li-Mat</span></div>
          <div class="card-body">
            Great learning environment and supportive trainers! I learned how to create end-to-end content marketing strategies for real clients.
          </div>
        </div>
      </div>

      <!-- Card 7 -->
      <div class="card">
        <div class="card-inner">
          <div class="card-header">
            <div class="profile-ring">
              <img src="https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&q=80&w=200" alt="Vikram Joshi">
            </div>
            <div class="user-info">
              <h4 class="user-name">Vikram Joshi</h4>
              <p class="user-role">SEO Analyst</p>
              <div class="star-rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
            </div>
          </div>
          <div class="gold-divider"><span class="logo-badge">Li-Mat</span></div>
          <div class="card-body">
            Technical SEO and Audit modules were super detailed. Thanks to the practical training, I passed my interviews effortlessly.
          </div>
        </div>
      </div>

      <!-- Card 8 -->
      <div class="card">
        <div class="card-inner">
          <div class="card-header">
            <div class="profile-ring">
              <img src="https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&q=80&w=200" alt="Kavita Sharma">
            </div>
            <div class="user-info">
              <h4 class="user-name">Kavita Sharma</h4>
              <p class="user-role">Digital Marketer</p>
              <div class="star-rating">
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
                <i class="fa-solid fa-star"></i>
              </div>
            </div>
          </div>
          <div class="gold-divider"><span class="logo-badge">Li-Mat</span></div>
          <div class="card-body">
            Comprehensive course structure covering everything from scratch to advanced level. Highly recommended institute for practical learning.
          </div>
        </div>
      </div>

    </div>
  </div>


          {{-- end --}}


            <section class="pricing-section">
                <div class="container">
                    <div class="section-header text-center fade-in-up">
                        <h2>Invest In Your Future</h2>
                        <p>Transform your career with the best digital marketing training in Bangalore.</p>
                    </div>

                    <div class="pricing-card fade-in-up">
                        <div class="popular-badge">
                            <i class="fa-solid fa-sparkles"></i> Best Value
                        </div>

                        <div class="pricing-header">
                            
                            <div class="price">Rs. 60,000 + GST</div>
                            <p class="payment-note"> Duration 6 Month </p>
                            <p style="color: gray;font-size:20px">100% Job Guarantee</p>
                        </div>

                        <ul class="pricing-list">
                            <li><i class="fa-solid fa-circle-check"></i> 100% Practical Training Sessions</li>
                            <li><i class="fa-solid fa-circle-check"></i> Hands-on experience with 50+ tools</li>
                           
                            <li><i class="fa-solid fa-circle-check"></i> Internship Certificate & LOR</li>
                            <li><i class="fa-solid fa-circle-check"></i> Resume Building & Interview Prep</li>
                            <li><i class="fa-solid fa-circle-check"></i> Access to 300+ Placement Partners</li>
                            <li><i class="fa-solid fa-circle-check"></i> 1-on-1 Personal Mentorship</li>
                            <li><i class="fa-solid fa-circle-check"></i> Freelancing & Startup Guidance</li>
                            <li><i class="fa-solid fa-circle-check"></i> Lifetime Learning Support</li>
                        </ul>

                        <a href="{{ route('enroll', ['course' => 'digital-marketing']) }}" class="btn btn-pricing">Enroll
                            Now - Start Your Journey</a>

                        <div class="cohort-info">
                            <i class="fa-solid fa-calendar-days"></i> Next cohort starts March 1, 2026
                        </div>
                    </div>
                </div>
            </section>

            <section class="trust-stats">
                <div class="container">
                    <div class="stats-wrapper fade-in-up">
                        <div class="stat-card">
                            <h2>60,000+</h2>
                            <p>Students Trained</p>
                        </div>
                        <div class="stat-card">
                            <h2>300+</h2>
                            <p>Hiring Companies</p>
                        </div>
                        <div class="stat-card">
                            <h2>51,000+</h2>
                            <p>Placements Secured</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- DM Hiring Companies Section -->
            <section class="dm-hiring-section">
                <div class="container fade-in-up">
                    <h2 class="hire-title">Our Students Got Placed In Companies</h2>
                    <div class="company-logos">
                        <div class="company-logo-item"><img src="{{ ('images/flipkart.png') }}" alt="Flipkart"></div>
                        <div class="company-logo-item"><img src="{{('images/amazon.jpeg') }}" alt="Amazon"></div>
                        <div class="company-logo-item"><img src="{{('images/merkle.png') }}" alt="Merkle Sokrati">
                        </div>
                        <div class="company-logo-item"><img src="{{('images/gobant.jpeg') }}" alt="Globant"></div>
                        <div class="company-logo-item"><img src="{{('images/duzon.jpeg') }}" alt="Dunzo"></div>
                        <div class="company-logo-item"><img src="{{('images/genpect.jpeg') }}" alt="Genpact"></div>
                        <div class="company-logo-item"><img src="{{('images/futurism.jpeg') }}" alt="Futurism"></div>
                        <div class="company-logo-item"><img src="{{('images/bluestar.png') }}" alt="Blue Star"></div>
                        <div class="company-logo-item"><img src="{{('images/wipro.png') }}" alt="Wipro"></div>
                        <div class="company-logo-item"><img src="{{('images/growkey.png') }}" alt="Grow Keys"></div>
                    </div>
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

            <section class="faq-section">
                <div class="container">
                    <div class="section-header text-center fade-in-up">
                        <h2>Frequently Asked Questions</h2>
                        <p>Everything you need to know about the Digital Marketing program.</p>
                    </div>

                    {{-- <div class="faq-accordion fade-in-up">
                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Is there any age or background limit for this course?</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>No, our course is open to students, graduates, professionals, entrepreneurs, and even
                                    small business owners looking to digitize their brand.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Will I get hands-on experience during the training?</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Yes, 100%. You will work on live client projects and spend the majority of your time
                                    implementing strategies rather than just learning theory.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Is the internship guaranteed?</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Yes, all students who complete the foundation course are eligible for a 30-day
                                    internship to practice their skills in a real business environment.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>What job roles can I apply for after this course?</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>You can apply for roles like SEO Specialist, Social Media Manager, Digital Marketing
                                    Executive, Content Strategist, or PPC Expert.</p>
                            </div>
                        </div>

                        <div class="faq-item">
                            <div class="faq-question">
                                <h3>Do you provide placement assistance?</h3>
                                <i class="fa-solid fa-chevron-down"></i>
                            </div>
                            <div class="faq-answer">
                                <p>Absolutely. We have a network of 300+ placement partners and provide complete
                                    assistance
                                    with resume building and interview preparation.</p>
                            </div>
                        </div>
                    </div> --}}
                    <div class="faq-accordion fade-in-up">

    <div class="faq-item">
        <div class="faq-question">
            <h3>Who can join this Digital Marketing course?</h3>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Anyone can join this course, including students, graduates, working professionals, business owners, and freelancers. No prior technical knowledge is required.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <h3>Will I get practical training?</h3>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Yes. The course includes live projects, real-world case studies, practical assignments, and hands-on sessions to help you gain industry experience.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <h3>Do you provide an internship after the course?</h3>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Yes. Eligible students receive internship opportunities where they can apply their digital marketing skills on real business projects.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <h3>What job opportunities are available after completing this course?</h3>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>After completing the course, you can apply for roles such as SEO Executive, Social Media Executive, PPC Executive, Content Marketer, Digital Marketing Executive, and Performance Marketer.</p>
        </div>
    </div>

    <div class="faq-item">
        <div class="faq-question">
            <h3>Do you provide placement assistance?</h3>
            <i class="fa-solid fa-chevron-down"></i>
        </div>
        <div class="faq-answer">
            <p>Yes. We provide placement assistance, resume building, mock interviews, and interview preparation to help students secure jobs in leading companies.</p>
        </div>
    </div>

</div>

{{-- js --}}

<script>
    document.querySelectorAll(".faq-question").forEach(question => {
    question.addEventListener("click", () => {
        const item = question.parentElement;

        // Sabhi FAQ close karo
        document.querySelectorAll(".faq-item").forEach(faq => {
            if (faq !== item) {
                faq.classList.remove("active");
            }
        });

        // Current FAQ toggle karo
        item.classList.toggle("active");
    });
});
</script>

{{-- end --}}

                </div>
            </section>
            <section class="final-cta">
                <div class="container text-center fade-in-up">
                    <span class="cta-label">LET'S ENROLL NOW</span>
                    <h2>Be future ready, start learning</h2>
                    <a href="{{ route('enroll', ['course' => 'digital-marketing']) }}"
                        class="btn btn-primary btn-large cta-enroll-btn">Enroll Now</a>
                </div>
            </section>

            <section class="compliances-section">
                <div class="container">
                    <div class="section-header text-center fade-in-up">
                        <h2 class="text-black">Our Compliances</h2>
                    </div>

                    <div class="compliances-wrapper fade-in-up">
                        <div class="compliances-container">
                            <div class="cert-grid">
                                <div class="cert-item"><img src="{{('images/cmm1.png') }}"
                                        alt="CMMI Level 3 Compliance Certificate">
                                </div>
                                <div class="cert-item"><img src="{{('images/iso.png') }}"
                                        alt="ISO/IEC 20000 Compliance Certificate">
                                </div>
                                <div class="cert-item"><img src="{{('images/iso1.png') }}"
                                        alt="ISO/IEC 27001 Compliance Certificate">
                                </div>
                                <div class="cert-item"><img src="{{('images/iso1.png') }}"
                                        alt="ISO 9001 Compliance Certificate">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="tech-pattern-overlay"></div>

                <div class="request-bar">
                    <div class="container bar-content">
                        <a href="https://wa.me/918799488096" class="btn-request">Request a Call Back</a>
                        <div class="back-to-top" id="backToTop">
                            <i class="fa-solid fa-angles-up"></i>
                        </div>
                    </div>
                </div>
                <div class="wave-bg"></div>
            </section>
        </main>


@endsection