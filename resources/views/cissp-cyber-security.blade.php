@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CISSP Certification | Advanced Certification Training</title>
    <meta name="description"
        content="Build expertise to design, implement, and manage secure organizational frameworks. Gain global credibility with CISSP certification in Bangalore.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ceh-hero.css') }}">
    <link rel="stylesheet" href="{{ asset('css/certifications-carousel.css') }}">
    <!-- Google Fonts: Montserrat & Open Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection

@section('content')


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

                    <h1 class="dm-hero-title" style="font-size: 40px;margin-left:-220px">
                        CISSP Certification<br>
                    </h1>
                    <h2 class="dm-gradient-text">Certified Information Systems Security Professional Training</h2>
                    <h3>IT TRAININGS & DEVELOPMENT</h3>

                    <p class="dm-description">
                        Build expertise to design, implement, and manage secure organizational frameworks. Gain global
                        credibility with CISSP certification.
                    </p>

                    <div class="dm-hero-ctas">
                        <a href="{{ route('enroll', ['course' => 'cissp-training']) }}" class="btn-dm-main">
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
                                <img src="{{('images/image2.png') }}" alt="CISSP Security Expert" style="height:470px; margin-top:-40px;"
                                    onerror="this.src='https://images.unsplash.com/photo-1550745165-9bc0b252726a?q=80&w=1500&auto=format&fit=crop'">
                            </div>
                        </div>

                        <!-- Floating KPI Cards -->
                        <div class="dm-floating-card dm-card-1">
                            <div class="icon-box-float"><i class="fa-solid fa-shield-alt"></i></div>
                            <div class="text-float">
                                <h5>Security Management</h5>
                                <p>Advanced Protection</p>
                            </div>
                        </div>

                        <div class="dm-floating-card dm-card-2">
                            <div class="icon-box-float"><i class="fa-solid fa-certificate"></i></div>
                            <div class="text-float">
                                <h5>CISSP Certified</h5>
                                <p>Global Standard</p>
                            </div>
                        </div>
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
                            <h4 class="stat-value">Interactive Live Sessions</h4>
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
                    <h2>Why Choose Our CISSP Training?</h2>
                    <p>Gain expertise with the CISSP training, featuring comprehensive content designed to cover all
                        critical domains. This course provides hands-on learning and real-world case studies.</p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-book-open"></i></div>
                        <h3>Course Content by ISC2</h3>
                        <p>Comprehensive content designed to cover all critical domains. Providing hands-on learning and
                            real-world case studies.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                        <h3>Instructor-Led Live Online</h3>
                        <p>Learn directly from experts in real-time, with interactive sessions and practical insights to
                            enhance your exam preparation.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h3>Hands-On Project Based Learning</h3>
                        <p>Get hands-on CISSP training with real-world scenarios and interactive exercises to enhance
                            your skills.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-headset"></i></div>
                        <h3>24x7 Support</h3>
                        <p>Get 24x7 support during your CISSP classes with one-on-one learning assistance and a
                            dedicated help desk.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-award"></i></div>
                        <h3>Industry Recognised Certification</h3>
                        <p>Earn an industry-recognized certification with CISSP training from an accredited ISC2
                            partner.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-handshake"></i></div>
                        <h3>Post Course Support</h3>
                        <p>Access dedicated post-course support sessions with CISSP experts to address all your queries
                            and build confidence.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="course-overview">
            <div class="container">
                <h2 class="text-center section-main-title">CISSP Certification Overview</h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="{{ ('images/cisscyber.png') }}" alt="CISSP Cyber Security Training" style="height:500px">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Become a Certified Security Professional</h3>
                        <p>CISSP is the world's premier cybersecurity certification. Master all 8 domains of information
                            security including risk management, asset security, security architecture, and software
                            development security.</p>
                        <ul class="course-features">
                            <li><i class="fa-solid fa-check-circle"></i> 90+ Hours Expert-Led Training</li>
                            <li><i class="fa-solid fa-check-circle"></i> ISC2 Official Curriculum</li>
                            <li><i class="fa-solid fa-check-circle"></i> Risk Management Mastery</li>
                            <li><i class="fa-solid fa-check-circle"></i> Real-World Case Studies</li>
                            <li><i class="fa-solid fa-check-circle"></i> Exam Preparation Support</li>
                        </ul>
                        {{-- <a href="#curriculum" class="btn btn-primary">View Curriculum</a> --}}
                    </div>
                </div>
            </div>
        </section>

        <section class="prerequisites-career-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Prerequisites & Career Path</h2>
                    <p>Note: Understanding basic networking and computer concepts will give you an advantage. However,
                        if you need to catch up, foundational security concepts are available to help you get started.
                    </p>
                </div>

                <div class="prerequisites-career-layout">
                    <div class="left-panel fade-in-up">
                        <div class="key-takeaways-card">
                            <div class="card-header">
                                <div class="header-content">
                                    <h3>Key Takeaways from Our CISSP Training Program</h3>
                                    <p class="header-description">Comprehensive training program designed to equip you
                                        with essential cybersecurity skills and knowledge</p>
                                </div>
                            </div>
                            <ul class="takeaways-list">
                                <li><i class="fa-solid fa-check-circle"></i>Expert-Led Live Interactive Sessions</li>
                                <li><i class="fa-solid fa-check-circle"></i>60+ hours of dedicated learning</li>
                                <li><i class="fa-solid fa-check-circle"></i>Regular Assignments</li>
                                <li><i class="fa-solid fa-check-circle"></i>Assessment (Quiz/Test)</li>
                                <li><i class="fa-solid fa-check-circle"></i>WhatsApp Support Groups</li>
                                <li><i class="fa-solid fa-check-circle"></i>Class Recordings</li>
                                <li><i class="fa-solid fa-check-circle"></i>Post Course Support Session</li>
                                <li><i class="fa-solid fa-check-circle"></i>CISSP Official Book Soft Copy</li>
                            </ul>
                        </div>
                    </div>

                    <div class="right-panel fade-in-up delay-1">
                        <div class="career-opportunities-card">
                            <div class="card-header">
                                <h3>Career After Completing the CISSP Certification</h3>
                            </div>
                            <div class="career-grid">
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </div>
                                    <span>Information Security Manager</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-user-shield"></i>
                                    </div>
                                    <span>Cyber Security Consultant</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-chess-king"></i>
                                    </div>
                                    <span>Chief Information Security Officer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-sitemap"></i>
                                    </div>
                                    <span>IT Security Architect</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-chart-line"></i>
                                    </div>
                                    <span>Risk Management Specialist</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-cloud"></i>
                                    </div>
                                    <span>Cloud Security Specialist</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-balance-scale"></i>
                                    </div>
                                    <span>Compliance Manager</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-user-ninja"></i>
                                    </div>
                                    <span>Security Analyst</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- <section class="why-cissp-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Why Take CISSP Certification?</h2>
                    <p>With a globally recognized certification and robust career support, CISSP graduates are
                        well-positioned for success.</p>
                </div>

                <div class="why-cissp-rows">
                    <div class="why-cissp-row">
                        <div class="why-cissp-card fade-in-up">
                            <div class="why-cissp-icon">
                                <i class="fa-solid fa-dollar-sign"></i>
                            </div>
                            <div class="why-cissp-content">
                                <h3>High Salary Potential</h3>
                                <p>CISSP-certified professionals are among the highest-paid in the cybersecurity
                                    industry. Their advanced skills and global recognition make them indispensable to
                                    organizations.</p>
                            </div>
                        </div>

                        <div class="why-cissp-card fade-in-up">
                            <div class="why-cissp-icon">
                                <i class="fa-solid fa-chart-line"></i>
                            </div>
                            <div class="why-cissp-content">
                                <h3>Rising Demand for Cybersecurity Experts</h3>
                                <p>The increasing frequency of cyberattacks has created a strong demand for certified
                                    professionals capable of safeguarding systems and data.</p>
                            </div>
                        </div>
                    </div>

                    <div class="why-cissp-row">
                        <div class="why-cissp-card fade-in-up">
                            <div class="why-cissp-icon">
                                <i class="fa-solid fa-briefcase"></i>
                            </div>
                            <div class="why-cissp-content">
                                <h3>Diverse Career Opportunities</h3>
                                <p>CISSP course opens the door to roles such as Chief Information Security Officer
                                    (CISO), Security Architect, IT Manager, Risk Analyst, and Compliance Specialist.</p>
                            </div>
                        </div>

                        <div class="why-cissp-card fade-in-up">
                            <div class="why-cissp-icon">
                                <i class="fa-solid fa-globe"></i>
                            </div>
                            <div class="why-cissp-content">
                                <h3>Global Recognition</h3>
                                <p>The CISSP course is acknowledged worldwide as a gold standard in cybersecurity.
                                    Certified professionals have opportunities across industries and regions.</p>
                            </div>
                        </div>
                    </div>

                    <div class="why-cissp-row">
                        <div class="why-cissp-card fade-in-up">
                            <div class="why-cissp-icon">
                                <i class="fa-solid fa-industry"></i>
                            </div>
                            <div class="why-cissp-content">
                                <h3>Cross-Industry Relevance</h3>
                                <p>CISSP-certified individuals are in demand across sectors such as finance, healthcare,
                                    technology, education, and government.</p>
                            </div>
                        </div>

                        <div class="why-cissp-card fade-in-up">
                            <div class="why-cissp-icon">
                                <i class="fa-solid fa-tools"></i>
                            </div>
                            <div class="why-cissp-content">
                                <h3>Practical Expertise</h3>
                                <p>A CISSP course emphasizes hands-on training, preparing professionals to design,
                                    implement, and manage secure systems effectively.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="cyber-certifications-carousel">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-dark">Essential Cyber-Security Tools Taught In Our CISSP Training</h2>
                    <p class="text-muted">Master essential tools with our CISSP course, specifically designed to help
                        you
                        pass the CISSP certification exam. Our CISSP exam-oriented curriculum ensures you learn and
                        apply these tools effectively, gaining the skills needed to tackle real-world cyber threats and
                        excel in the exam.</p>
                </div>

                <div class="certifications-carousel-wrapper fade-in-up">
                    <div class="carousel-container">
                        <div class="carousel-track">
                            <!-- Tool 1 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/reconing.png') }}" alt="Recon-NG">
                                </div>
                                <h3>Recon-NG</h3>
                            </div>

                            <!-- Tool 2 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/maltego.png') }}" alt="MALTEGO">
                                </div>
                                <h3>MALTEGO</h3>
                            </div>

                            <!-- Tool 3 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/msf.png') }}" alt="MSFVenom">
                                </div>
                                <h3>MSFVenom</h3>
                            </div>

                            <!-- Tool 4 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/nessue.png') }}" alt="Nessus">
                                </div>
                                <h3>Nessus</h3>
                            </div>

                            <!-- Tool 5 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/nikto.jpg') }}" alt="Nikto">
                                </div>
                                <h3>Nikto</h3>
                            </div>

                            <!-- Tool 6 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/wireshark.png') }}" alt="WIRESHARK">
                                </div>
                                <h3>WIRESHARK</h3>
                            </div>

                            <!-- Tool 7 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/ossec.jpg') }}" alt="OSSEC">
                                </div>
                                <h3>OSSEC</h3>
                            </div>

                            <!-- Tool 8 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/splunk.png') }}" alt="splunk">
                                </div>
                                <h3>splunk</h3>
                            </div>

                            <!-- Tool 9 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/kali linux.png') }}" alt="KALI LINUX">
                                </div>
                                <h3>KALI LINUX</h3>
                            </div>

                            <!-- Tool 10 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/burpsuit.png') }}" alt="BURPSUITE">
                                </div>
                                <h3>BURPSUITE</h3>
                            </div>

                            <!-- Tool 11 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/meta sploit.png') }}" alt="Metasploit">
                                </div>
                                <h3>Metasploit</h3>
                            </div>

                            <!-- Tool 12 -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/sitelock.png') }}" alt="SiteLock">
                                </div>
                                <h3>SiteLock</h3>
                            </div>

                            <!-- Duplicate cards for infinite scroll effect -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/reconing.png') }}" alt="Recon-NG">
                                </div>
                                <h3>Recon-NG</h3>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/maltego.png') }}" alt="MALTEGO">
                                </div>
                                <h3>MALTEGO</h3>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/msf.png') }}" alt="MSFVenom">
                                </div>
                                <h3>MSFVenom</h3>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/nessue.png') }}" alt="Nessus">
                                </div>
                                <h3>Nessus</h3>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/nikto.jpg') }}" alt="Nikto">
                                </div>
                                <h3>Nikto</h3>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/wireshark.png') }}" alt="WIRESHARK">
                                </div>
                                <h3>WIRESHARK</h3>
                            </div>
                        </div>
                    </div>

                    <div class="carousel-controls">
                        <button class="carousel-btn carousel-btn-prev" id="prevBtn">
                            <i class="fa-solid fa-chevron-left"></i>
                        </button>
                        <button class="carousel-btn carousel-btn-next" id="nextBtn">
                            <i class="fa-solid fa-chevron-right"></i>
                        </button>
                    </div>
                </div>
            </div>
        </section>

        <section class="curriculum-roadmap">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Curriculum of Our CISSP Certification Course</h2>
                    <p>A structured journey covering all domains of the Certified Information Systems Security
                        Professional certification.</p>
                </div>


                <div class="main-container">

                    <!-- Left Side -->
                    <div class="left-section">

                        {{-- module first --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-book-open"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Course Introduction</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Basics of Information System Security
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Prerequisites for CISSP</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Course Outline</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Exam Experience</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Domains in CISSP</li>
                                </ul>
                            </div>
                        </div>

                        {{-- second module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-shield-halved"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Security and Risk Management Part - I</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Professional ethics</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Applied Security and Implementation
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Security Governance Principles</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Compliance and Requirements</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Legal and Regulatory issues</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Investigation Types</li>
                                </ul>
                            </div>
                        </div>
                        {{-- third module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-tower-observation"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Security and Risk Management Part - II</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Implement security policies</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Business Continuity (BC) requirements
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Personnel Security Policies and
                                        Procedures</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Risk Management Implementations</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Threat modeling and methodology</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Supply Chain Risk Management (SCRM)
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Security Awareness and Training
                                        Program</li>
                                </ul>
                            </div>
                        </div>


                        {{--fourth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-vault"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Asset Security</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Information and Assets Classification
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. NetBIOS Enumeration</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Information and Asset handling
                                        requirements</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Provision resources securely</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Manage data lifecycle</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Asset Retention (e.g., End-of-Life
                                        (EOL))</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Data Security Controls and Compliance
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-building-shield"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Security Architecture and Engineering</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Secure Design Engineering Principles
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Security Models (e.g., Biba, Star
                                        Model)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Systems Security Controls Requirements
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Information Systems (IS) Security
                                        Capabilities</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Security Architecture Vulnerabilities
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Cryptographic Solutions</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Cryptanalytic Attacks</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 8. Facility and Site Design Principles
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 9. Facility and Site Security Controls
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- sixth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-network-wired"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Communication and Network Security</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Secure Network Design Principles</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Network Architecture Security</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Secure Network Components</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Secure Communication Channel Design
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- seventh module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-user-lock"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Identity and Access Management (IAM)</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Physical and Logical Asset Control
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. IAM of people, devices, and services
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Federated Identity with a third-party
                                        service</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Authorization Mechanisms</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Access Provisioning Lifecycle</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Authentication Systems</li>
                                </ul>
                            </div>
                        </div>

                        {{-- eight module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-flask-vial"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Security Assessment and Testing</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Assessment and Testing Strategies</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Security Control Testing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Collect security process data</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Analysis and Report Generation</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Facilitate Security Audits</li>
                                </ul>
                            </div>
                        </div>

                        {{-- nine module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-gears"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Security Operations Part - I</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Infrastructure Security Investigations
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Logging and Monitoring</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Configuration Management (CM)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Security Operations concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Apply resource protection</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Conduct incident management</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Detective and Preventive measures</li>
                                </ul>
                            </div>
                        </div>

                        {{-- tenth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-toolbox"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Security Operations Part - II</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Patch and Vulnerability Management
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Change Management Processes</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Implement Recovery Strategies</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Implement Disaster Recovery (DR)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Test Disaster Recovery Plans (DRP)
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Business Continuity (BC) planning</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Physical Security</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 8. Personnel Safety and Security</li>
                                </ul>
                            </div>
                        </div>

                        {{-- eleven module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-code"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Software Development Security</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Software Development Life Cycle (SDLC)
                                        security</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Software Development Ecosystem
                                        Security</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Software Effectiveness Security</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Software Acquisition Assessment</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Secure Coding Guidelines</li>
                                </ul>
                            </div>
                        </div>
                        {{-- twelth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Real Time Case Studies</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Scenarios on 8 CISSP domains</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Best and Worst case analysis</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Co-Relate to CISSP Exam</li>
                                </ul>
                            </div>
                        </div>

                        {{-- end --}}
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
                    <h3>Skills Covered</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">Software Development Security</span>
                        <span class="tech-pill">Security Assessment and Testing</span>
                        <span class="tech-pill">Security Operations</span>
                        <span class="tech-pill">Asset Security</span>
                        <span class="tech-pill">Security Architecture</span>
                        <span class="tech-pill">Risk Management</span>
                        <span class="tech-pill">Network Security</span>
                        <span class="tech-pill">Identity and Access Management</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-dark">Why Take CISSP Certification?</h2>
                    <p class="text-muted">Earning a CISSP certification demonstrates advanced expertise in protecting
                        organizations from sophisticated cyber threats.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-hand-holding-dollar"></i></div>
                        <h3>High Salary Potential</h3>
                        <p style="color: rgb(44, 43, 43)">CISSP-certified professionals are among the highest-paid in the cybersecurity industry.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3>Rising Demand for Experts</h3>
                        <p style="color: rgb(44, 43, 43)">The increasing frequency of cyberattacks has created a strong demand for certified
                            professionals capable of safeguarding systems.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <h3>Diverse Career Opportunities</h3>
                        <p style="color: rgb(44, 43, 43)">Opens the door to roles such as Chief Information Security Officer (CISO), Security
                            Architect, IT Manager, Risk Analyst.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-globe"></i></div>
                        <h3>Global Recognition</h3>
                        <p style="color: rgb(44, 43, 43)">Acknowledged worldwide as a gold standard in cybersecurity with opportunities across regions.
                        </p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-building"></i></div>
                        <h3>Cross-Industry Relevance</h3>
                        <p style="color: rgb(44, 43, 43)">CISSP-certified individuals are in demand across sectors such as finance, healthcare,
                            technology, education, and government.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h3>Practical Expertise</h3>
                        <p style="color: rgb(44, 43, 43)">Emphasizes hands-on training, preparing professionals to design, implement, and manage secure
                            systems.</p>
                    </div>
                </div>

                <div class="outcomes-banner fade-in-up">
                    <div class="outcomes-header">
                        <h2>Cybersecurity Program Outcomes</h2>
                        <p>By the end of this course, you'll be able to:</p>
                    </div>
                    <div class="outcomes-list">
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Design secure architectures and manage risk</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Implement robust network defense and asset security</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Protect sensitive information with identity management</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Audit infrastructures for security testing and operations</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="hiring-companies-section fade-in-up">
            <h3 class="text-center hire-title">Top Companies Hiring Cyber Security <br>Professionals</h3>
            <div class="company-logos">
                <div class="company-logo-item"><img src="{{ ('images/microsoft.jpeg') }}" alt="Microsoft"></div>
                <div class="company-logo-item"><img src="{{ ('images/amazon.jpeg') }}" alt="Amazon"></div>
                <div class="company-logo-item"><img src="{{('images/google.jpeg') }}" alt="Google"></div>
                <div class="company-logo-item"><img src="{{('images/hdfc.jpeg') }}" alt="HDFC Bank"></div>
                <div class="company-logo-item"><img src="{{ ('images/icici.jpeg') }}" alt="ICICI Bank"></div>
                <div class="company-logo-item"><img src="{{ ('images/j.i.morgan.jpeg') }}" alt="J.P.Morgan"></div>
                <div class="company-logo-item"><img src="{{ ('images/wamart.jpeg') }}" alt="Walmart"></div>
                <div class="company-logo-item"><img src="{{ ('images/reliance.jpeg') }}" alt="Reliance"></div>
                <div class="company-logo-item"><img src="{{ ('images/jio.jpeg') }}" alt="Jio"></div>
                <div class="company-logo-item"><img src="{{ ('images/airtel.jpeg') }}" alt="Airtel"></div>
                <div class="company-logo-item"><img src="{{ ('images/tcs.jpeg') }}" alt="TCS"></div>
                <div class="company-logo-item"><img src="{{ ('images/kpmg.jpeg') }}" alt="KPMG"></div>
                <div class="company-logo-item"><img src="{{ ('images/ey.jpeg') }}" alt="EY"></div>
                <div class="company-logo-item"><img src="{{ ('images/goldman.jpeg') }}" alt="Goldman Sachs"></div>
                <div class="company-logo-item"><img src="{{ ('images/accenture.jpeg') }}" alt="Accenture"></div>
            </div>
        </div>

        <section class="pricing-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Invest In Your Cybersecurity Career</h2>
                    <p>Unlock high-demand security roles with our expert-led CISSP training program.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Best Value
                    </div>

                    <div class="pricing-header">
                        <h3>Certified Information Systems Security Professional (CISSP)</h3>
                        <div class="price">₹ 50,000 +GST</div>
                        <p class="payment-note">Includes 60+ Hours ILT + Practice Assessments</p>
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> 60+ Hours of Expert-Led Live Training</li>
                        <li><i class="fa-solid fa-circle-check"></i> ISC2 CISSP Official Curriculum Concepts</li>
                        <li><i class="fa-solid fa-circle-check"></i> Hands-on Scenarios & Case Studies</li>
                        <li><i class="fa-solid fa-circle-check"></i> Mastering Security Architecture Tools</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime access to class recordings</li>
                        <li><i class="fa-solid fa-circle-check"></i> Industry-recognized certification preparation</li>
                        <li><i class="fa-solid fa-circle-check"></i> Dedicated WhatsApp support group</li>
                        <li><i class="fa-solid fa-circle-check"></i> Resume building & Interview support</li>
                        <li><i class="fa-solid fa-circle-check"></i> CISSP Official Study Material Support</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'cissp-cyber-security']) }}" class="btn btn-pricing">Enroll Now
                        - Secure the Future</a>

                    {{-- <div class="cohort-info">
                        <i class="fa-solid fa-calendar-days"></i> Next cohort starts March 1, 2026
                    </div> --}}
                </div>
            </div>
        </section>

        <section class="trust-stats">
            <div class="container">
                <div class="stats-wrapper fade-in-up">
                    <div class="stat-card">
                        <h2>₹ 25L</h2>
                        <p>Average Annual Salary</p>
                    </div>
                    <div class="stat-card">
                        <h2>3.5M+</h2>
                        <p>Global Job Vacancies (Cybersecurity)</p>
                    </div>
                    <div class="stat-card">
                        <h2>4.9/5</h2>
                        <p>Course Satisfaction Rating</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="ceh-promo-section">
            <div class="container">
                <div class="ceh-promo-wrapper fade-in-up">
                    <div class="ceh-background-image">
                        <img src="{{('images/CEH certifications.jpg') }}" alt="CEH Background" class="ceh-bg-img">
                    </div>
                    <div class="ceh-content">
                        <div class="ceh-badge">
                            <i class="fa-solid fa-user-ninja"></i>
                            <span>CEH Certification</span>
                        </div>
                        <h3>Master Ethical Hacking with CEH v12</h3>
                        <p>Become a certified ethical hacker and learn to think like a cybercriminal to better defend
                            organizations. Master the latest hacking tools and techniques used by professionals.</p>
                        <ul class="ceh-highlights">
                            <li><i class="fa-solid fa-check"></i>Hands-on Hacking Labs</li>
                            <li><i class="fa-solid fa-check"></i>20 Modules of Advanced Security</li>
                            <li><i class="fa-solid fa-check"></i>Global Gold Standard for Hacking</li>
                        </ul>
                        <a href="{{ url('/ceh-cyber-security') }}" class="btn-ceh">Learn More About CEH</a>
                    </div>
                    <div class="ceh-visual">
                        <div class="ceh-icon-large">
                            <i class="fa-solid fa-laptop-code"></i>
                        </div>
                        <div class="ceh-stats">
                            <div class="ceh-stat">
                                <span class="stat-number">200K+</span>
                                <span class="stat-label">CEH Professionals Globally</span>
                            </div>
                            <div class="ceh-stat">
                                <span class="stat-number">₹ 18 Lakhs</span>
                                <span class="stat-label">Average Annual Salary</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
        <!-- Trending Courses Section -->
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
                    <p>Everything you need to know about the CISSP program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>1. What is the CISSP Certification?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>CISSP (Certified Information Systems Security Professional) is an independent information
                                security certification granted by the International Information System Security
                                Certification Consortium, also known as ISC2. It globally validates your advanced
                                cybersecurity expertise.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>2. What does the CISSP Course cover?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>
                                The CISSP course focuses on eight core domains: Security and Risk Management, Asset
                                Security, Security Architecture and Engineering, Communication and Network Security,
                                Identity and Access Management (IAM), Security Assessment and Testing, Security Operations,
                                and Software Development Security.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>3. What will I learn in CISSP training?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>In CISSP training, you will learn how to design, implement, and manage security programs.
                                Topics include risk management, cryptography, network security, and security operations,
                                with practical insights to prepare you for real-world challenges.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>4. What is the ISC2 Certified in Cybersecurity credential?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>The ISC2 Certified in Cybersecurity credential is an entry-level certification by ISC2,
                                designed for those new to cybersecurity. It focuses on foundational knowledge and serves as
                                a stepping stone to advanced certifications like the CISSP.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>5.What support do you provide during the course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>We provide live interactive sessions, hands-on scenarios, a dedicated WhatsApp support
                                group for 24/7 help, and lifetime access to all session recordings and post-course
                                support sessions.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>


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
        <section class="final-cta">
            <div class="container text-center fade-in-up">
                <span class="cta-label">LET'S SECURE THE FUTURE</span>
                <h2>Be future ready, start learning</h2>
                <a href="{{ route('enroll', ['course' => 'cissp-cyber-security']) }}"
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
                            <div class="cert-item"><img src="{{ ('images/cmm1.png') }}"
                                    alt="CMMI Level 3 Compliance Certificate">
                            </div>
                            <div class="cert-item"><img src="{{('images/iso.png')}}"
                                    alt="ISO/IEC 20000 Compliance Certificate">
                            </div>
                            <div class="cert-item"><img src="{{('images/iso1.png') }}"
                                    alt="ISO/IEC 27001 Compliance Certificate">
                            </div>
                            <div class="cert-item"><img src="{{('images/qm.png')}}" alt="ISO 9001 Compliance Certificate">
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