@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cyber Security Course in Bangalore | Training & Placement Support</title>
    <meta name="description"
        content="Master Cyber Security with our comprehensive training in Bangalore. Learn ethical hacking, network security, cryptography, SQL injection, and penetration testing. Expert-led cyber security course with placement support.">
    <link rel="stylesheet" href="{{('css/style.css') }}">
    <link rel="stylesheet" href="{{('css/ceh-hero.css') }}">
    <link rel="stylesheet" href="{{('css/certifications-carousel.css') }}">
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

                    <h1 class="dm-hero-title" style="margin-left: -90px;font-size:40px">
                        Cyber Security Course In<br> <span style="margin-left: -280px">Bangalore</span>
                       
                    </h1>
                    <h3>IT TRAININGS & DEVELOPMENT</h3>

                    <p class="dm-description">
                        Learn Cybersecurity concepts like Cryptography, Hijacking, SQL Injection, Penetration Testing,
                        Hacking, Vulnerability, and Protection..
                    </p>

                    <div class="dm-hero-ctas">
                        <a href="{{ route('enroll', ['course' => 'cyber-security']) }}" class="btn-cs-main">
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
                                <img src="{{ asset('images/cybera.jpeg') }}" alt="Cyber Security Expert"
                                    onerror="this.src='https://images.unsplash.com/photo-1550745165-9bc0b252726a?q=80&w=1500&auto=format&fit=crop'">
                            </div>
                        </div>

                        <!-- Floating KPI Cards -->
                        <div class="dm-floating-card dm-card-1">
                            <div class="icon-box-float"><i class="fa-solid fa-shield-halved"></i></div>
                            <div class="text-float">
                                <h5>Network Security</h5>
                                <p>Comprehensive Defense</p>
                            </div>
                        </div>

                        <div class="dm-floating-card dm-card-2">
                            <div class="icon-box-float"><i class="fa-solid fa-lock"></i></div>
                            <div class="text-float">
                                <h5>Cyber Security</h5>
                                <p>Certified Training</p>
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
                    <h2>What We Learn In Cyber Security?</h2>
                    <p>Our curriculum is designed to transform you into a job-ready Cyber Security professional by
                        mastering
                        essential skills in network defense, ethical hacking, and digital protection.</p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-user-ninja"></i></div>
                        <h3>Security Core</h3>
                        <p>Learn real-world hacking techniques to identify systems and protect them from malicious
                            actors.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <h3>Network Security</h3>
                        <p>Master techniques for securing network infrastructures and identifying potential threats.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-key"></i></div>
                        <h3>Cryptography</h3>
                        <p>Understand data encryption methods used to protect sensitive information across platforms.
                        </p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-bug"></i></div>
                        <h3>Vulnerability Analysis</h3>
                        <p>Discover methods to identify, assess, and mitigate cyber threats before they can be
                            exploited.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-cloud"></i></div>
                        <h3>Cloud Security</h3>
                        <p>Master the skills to protect data and applications in complex cloud computing environments.
                        </p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-diagram-project"></i></div>
                        <h3>Hands-on Labs</h3>
                        <p>Work on internship-grade projects and professional labs to build a real-world portfolio.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="course-overview">
            <div class="container">
                <h2 class="text-center section-main-title">Cyber Security Training Overview</h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="{{ asset('images/cybertraning.png') }}" alt="Cyber Security Training"
                            style="height:490px">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Master Cyber Security & Digital Defense</h3>
                        <p>Our comprehensive program teaches you critical skills like IAM, network security,
                            cryptography, Linux, SQL injection, application security, and vulnerability analysis.</p>
                        <ul class="course-features">
                            <li><i class="fa-solid fa-check-circle"></i> 90+ Hours Live Training</li>
                            <li><i class="fa-solid fa-check-circle"></i> Kali Linux & Security Tools</li>
                            <li><i class="fa-solid fa-check-circle"></i> Network Security & Cryptography</li>
                            <li><i class="fa-solid fa-check-circle"></i> Network & Web App Security</li>
                            <li><i class="fa-solid fa-check-circle"></i> Internship-Grade Projects</li>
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
                                <div class="header-icon">
                                    <i class="fa-solid fa-key"></i>
                                </div>
                                <h3>Key Takeaways</h3>
                            </div>
                            <ul class="takeaways-list">
                                <li><i class="fa-solid fa-check-circle"></i>Expert-Led Live Interactive Sessions</li>
                                <li><i class="fa-solid fa-check-circle"></i>90+ hours of dedicated learning</li>
                                <li><i class="fa-solid fa-check-circle"></i>Regular Assignments</li>
                                <li><i class="fa-solid fa-check-circle"></i>Assessment (Quiz/Test)</li>
                                <li><i class="fa-solid fa-check-circle"></i>High Salary Potential</li>
                                <li><i class="fa-solid fa-check-circle"></i>WhatsApp Support Groups</li>
                                <li><i class="fa-solid fa-check-circle"></i>Varied Career Paths</li>
                                <li><i class="fa-solid fa-check-circle"></i>Internship Grade projects and certification
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="right-panel fade-in-up delay-1">
                        <div class="career-opportunities-card">
                            <div class="card-header">
                                <div class="header-icon">
                                    <i class="fa-solid fa-briefcase"></i>
                                </div>
                                <h3>Career Opportunities</h3>
                            </div>
                            <div class="career-grid">
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </div>
                                    <span>Network Security Engineer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-user-shield"></i>
                                    </div>
                                    <span>Cyber Security Analyst</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-sitemap"></i>
                                    </div>
                                    <span>Security Architect</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-chess-king"></i>
                                    </div>
                                    <span>Chief Information Security Officer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-mobile-screen"></i>
                                    </div>
                                    <span>Application Security Engineer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-user-ninja"></i>
                                    </div>
                                    <span>Cyber Security Expert</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-handshake"></i>
                                    </div>
                                    <span>Cyber Security Consultant</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-cloud"></i>
                                    </div>
                                    <span>Cloud Security Engineer</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="cyber-certifications-carousel">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Cyber Security Certifications Courses</h2>
                    <p>Explore our comprehensive range of industry-recognized cybersecurity certification programs</p>
                </div>

                <div class="certifications-carousel-wrapper fade-in-up">
                    <div class="carousel-container">
                        <div class="carousel-track">
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/cismlogo.png')}}" alt="CISM Certification">
                                </div>
                                <h3>CISM</h3>
                                <p>Certified Information Security Manager</p>
                                <div class="certification-level">Advanced</div>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/cisalogo.png') }}" alt="CISA Certification">
                                </div>
                                <h3>CISA</h3>
                                <p>Certified Information Systems Auditor</p>
                                <div class="certification-level">Intermediate</div>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{ asset('images/security.png') }}" alt="Security+ Certification">
                                </div>
                                <h3>Security+</h3>
                                <p>CompTIA Security+</p>
                                <div class="certification-level">Foundation</div>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/OSCP Certification.jpg') }}" alt="OSCP Certification">
                                </div>
                                <h3>OSCP</h3>
                                <p>Offensive Security Certified Professional</p>
                                <div class="certification-level">Expert</div>
                            </div>

                            <!-- Duplicate cards for infinite scroll effect -->
                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{ ('images/cismlogo.png') }}" alt="CISM Certification">
                                </div>
                                <h3>CISM</h3>
                                <p>Certified Information Security Manager</p>
                                <div class="certification-level">Advanced</div>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{ ('images/cisalogo.png') }}" alt="CISA Certification">
                                </div>
                                <h3>CISA</h3>
                                <p>Certified Information Systems Auditor</p>
                                <div class="certification-level">Intermediate</div>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{ ('images/security.png') }}" alt="Security+ Certification">
                                </div>
                                <h3>Security+</h3>
                                <p>CompTIA Security+</p>
                                <div class="certification-level">Foundation</div>
                            </div>

                            <div class="certification-card">
                                <div class="certification-logo">
                                    <img src="{{('images/OSCP Certification.jpg') }}" alt="OSCP Certification">
                                </div>
                                <h3>OSCP</h3>
                                <p>Offensive Security Certified Professional</p>
                                <div class="certification-level">Expert</div>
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
                    <h2>Complete Curriculum Roadmap</h2>
                    <p>A structured journey from foundational security concepts to advanced penetration testing and
                        auditing.</p>
                </div>




                <div class="main-container">

                    <!-- Left Side -->
                    <div class="left-section">

                        {{-- module first --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-shield-halved"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Introduction to Cyber Security</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Information Security Overview</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Information Security Threats and
                                        Attack
                                        Vectors</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Hacking Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Cyber Security Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Information Security Controls</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Penetration Testing Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Information Security Laws and
                                        Standards</li>
                                </ul>
                            </div>
                        </div>

                        {{-- second module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-shoe-prints"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Footprint & Reconnaissance</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Footprinting Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. WordPress Website</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Footprinting through Web Services</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Footprinting through Social Networking
                                        Sites
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Website Footprinting Email
                                        Footprinting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Competitive Intelligence</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Whois Footprinting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 8. DNS Footprinting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 9. Network Footprinting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 10. Footprinting Through Social
                                        Engineering
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 11. Footprinting Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 12. Footprinting Countermeasures</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 13. Footprinting Penetration Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- third module --}}


                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-network-wired"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Scanning Network</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Network Scanning Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Scanning Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Scanning Techniques</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Scanning Beyond IDS and Firewall</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Banner Grabbing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Draw Network Diagrams</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Scanning Pen Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{--fourth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-list-check"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Enumeration</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Enumeration Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. NetBIOS Enumeration</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. SANP Enumeration</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. LDP Enumeration</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. SMTP and DNS Enumeration</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Other Enumeration Techniques
                                        Countermeasures
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Enumeration Pen Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Vulnerability Analysis</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Vulnerability Assessment Concept</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Vulnerability Assessment Solutions
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Vulnerability Scoring Systems</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Vulnerability Assessment Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Vulnerability Assessment Reports</li>
                                </ul>
                            </div>
                        </div>
                        {{-- sixth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-terminal"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>System Hacking</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. System Hacking Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Cracking Passwords</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Escalating Privileges</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Executing Applications</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Hiding Files</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Covering</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 8. Penetration Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- seventh module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-bug-slash"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3> Malware Threats Malware Concepts</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Trojan Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Virus and Worm Concepts</li>
                                </ul>
                            </div>
                        </div>

                        {{-- eight module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-mask"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Sniffing</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Sniffing Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Sniffing Technique: MAC Attacks</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Sniffing Technique: DHCP Attacks</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Sniffing Technique: ARP Poisoning</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Sniffing Technique: Spoofing Attacks
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Sniffing Technique: DNS Poisoning</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Sniffing Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 8. Countermeasures</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 9. Sniffing Detection Techniques</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 10. Pen Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- nine module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-user-group"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Social Engineering</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Social Engineering Concepts Techniques
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Insider Threats</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Impersonation on Social Networking
                                        Sites
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Identity Theft</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Countermeasures</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Social Engineering Pen Testing</li>
                                </ul>
                            </div>
                        </div>
                        {{-- tenth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-ban"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Denial-of-Service</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. DoS/DDoS Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. DoS/DDoS Attack Techniques</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Botnets</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. DDoS Case Study</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. DoS/DDoS Attack Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Countermeasures</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. DoS/DDoS Protection Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 8. DoS/DDoS Penetration Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- eleven module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-user-secret"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Session Hijacking</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Session Hijacking Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Application-Level Session Hijacking
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Network Level Session Hijacking</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Session Hijacking Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Countermeasures</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Penetration Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- twelth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-ghost"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Evading IDS, Firewall & Honeypot</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. IDS, Firewall, and Honeypot Concepts
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Evading IDS</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Evading Firewalls</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. IDS/Firewall Evading Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Detecting Honeypots</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. IDS/Firewall Evasion Countermeasures
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Penetration Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- thirteen module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-server"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>MHacking Web Server</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Web Server Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Web Server Attacks</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Web Server Attacks Methodology</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Web Server Attack Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Countermeasures</li>
                                </ul>
                            </div>
                        </div>
                        {{-- fourteen module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-window-maximize"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Hacking Web Application</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Web App Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Web App Threats</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Hacking Methodology</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Web App Hacking Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Countermeasures</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Web App Security Testing Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Web App Pen Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- fiftheen module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-database"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>SQL Injection</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. SQL Injection Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Types of SQL Injection</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. SQL Injection Methodology</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. SQL Injection Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Evasion Techniques</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Countermeasures</li>
                                </ul>
                            </div>
                        </div>
                        {{-- sixteen module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-wifi"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Hijacking Wireless Networks</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmap-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Wireless Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Wireless Encryptions</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Wireless Threats</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Wireless Hacking Methodology</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Wireless Hacking Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Countermeasures</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Wireless Penetration Testing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 8. Bluetooth Hacking</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 9. Wireless Security Tools</li>
                                </ul>
                            </div>
                        </div>

                        {{-- seventeen module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-mobile-screen-button"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Hacking Mobile Platforms</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Mobile Platform Attack Vectors</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Hacking Android OS</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Hacking iOS</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Mobile Spyware</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Mobile Device Management</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Mobile Security Guidelines Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Mobile Pen Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- eighteen module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-cloud"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Cloud Computing</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Cloud Computing Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Cloud Computing Threats</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Cloud Computing Attacks</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Cloud Security</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Cloud Security Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Cloud Penetration Testing</li>
                                </ul>
                            </div>
                        </div>

                        {{-- ninteen module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-key"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Cryptography</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmap-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. Cryptography Concepts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. Encryption Algorithms</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. Cryptography Tools</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Public Key Infrastructure (PKI)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Email Encryption</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 6. Disk Encryption</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 7. Countermeasures</li>
                                </ul>
                            </div>
                        </div>
                        {{-- twenty module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-file-signature"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Project work and documentation</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> 1. OS (Windows/Linux) Exploit</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 2. MITM</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3. SQL Injection</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 4. Web Penetration Testing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 5. Cloud Penetration Testing</li>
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
                    <h3>Skills You'll Master</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">Vulnerability analysis</span>
                        <span class="tech-pill">Reconnaissance and information</span>
                        <span class="tech-pill">IDS, Firewalls, and Honeypots</span>
                        <span class="tech-pill">Ethical Hacking</span>
                        <span class="tech-pill">Cryptography</span>
                        <span class="tech-pill">Web Application Security</span>
                        <span class="tech-pill">Penetration Testing</span>
                        <span class="tech-pill">Network Security</span>
                        <span class="tech-pill">Security Auditing</span>
                        <span class="tech-pill">Cloud Security</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="cyber-certifications-carousel">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-dark">Cyber-Security Tools Covered In Our Course Curriculum</h2>
                    <p class="text-muted">Master essential tools with our cybersecurity course in Bangalore, designed to
                        equip you with practical skills. Learn to defend against real-world cyber threats using
                        industry-leading technologies.</p>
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

        <section class="ceh-certification-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Our Cyber Security Training & Certification</h2>
                    <p>Master the essential skills and knowledge required to become a Cyber Security professional with
                        our
                        comprehensive training program.</p>
                </div>

                <div class="certification-layout">
                    <div class="certification-left">
                        <div class="certification-rows">
                            <div class="certification-row fade-in-up">
                                <div class="certification-row-icon">
                                    <i class="fa-solid fa-network-wired"></i>
                                </div>
                                <div class="certification-row-content">
                                    <h3>Network Security</h3>
                                    <p>Learn techniques for securing network infrastructures and identifying potential
                                        threats.</p>
                                </div>
                            </div>

                            <div class="certification-row fade-in-up">
                                <div class="certification-row-icon">
                                    <i class="fa-solid fa-key"></i>
                                </div>
                                <div class="certification-row-content">
                                    <h3>Cryptography</h3>
                                    <p>Understand data encryption methods used to protect sensitive information.</p>
                                </div>
                            </div>

                            <div class="certification-row fade-in-up">
                                <div class="certification-row-icon">
                                    <i class="fa-solid fa-user-ninja"></i>
                                </div>
                                <div class="certification-row-content">
                                    <h3>Security Analysis Techniques</h3>
                                    <p>Gain hands-on experience in penetration testing, system recovery, and
                                        vulnerability management.</p>
                                </div>
                            </div>

                            <div class="certification-row fade-in-up">
                                <div class="certification-row-icon">
                                    <i class="fa-solid fa-shield-halved"></i>
                                </div>
                                <div class="certification-row-content">
                                    <h3>Identity and Access Management (IAM)</h3>
                                    <p>Master access controls to protect user data and sensitive information.</p>
                                </div>
                            </div>

                            <div class="certification-row fade-in-up">
                                <div class="certification-row-icon">
                                    <i class="fa-solid fa-bug"></i>
                                </div>
                                <div class="certification-row-content">
                                    <h3>Vulnerability Analysis, Malware Threats, and SQL Injection</h3>
                                    <p>Discover methods to identify, assess, and mitigate cyber threats.</p>
                                </div>
                            </div>

                            <div class="certification-row fade-in-up">
                                <div class="certification-row-icon">
                                    <i class="fa-solid fa-cloud"></i>
                                </div>
                                <div class="certification-row-content">
                                    <h3>Cloud Security</h3>
                                    <p>Master cloud platform security, including AWS, Azure, and Google Cloud protection
                                        strategies.</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="certification-right fade-in-up delay-1">
                        <div class="certification-image-container">
                            <img src="{{('images/limatcer.png') }}" alt="Cyber Security Certification"
                                class="img-fluid certification-image" style="width:500px;object-fit:cover;">

                            <div class="image-overlay">
                                <div class="overlay-content">
                                    <h3>Industry-Recognized Certification</h3>
                                    <p>Join thousands of certified professionals worldwide</p>
                                    <div class="certification-badge">
                                        <i class="fa-solid fa-award"></i>
                                        <span>Cyber Security Certification</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        {{-- Check Out Our Online Cyber Security Course According To Your City : --}}

        {{-- <section class="city-course-section">
            <div class="container">

                <h2>
                    Check Out Our Online Cyber Security Course <br> According To Your City :
                </h2>

                <div class="city-grid">

                    <ul>
                        <li><a href="#">Mumbai</a></li>
                        <li><a href="#">Delhi</a></li>
                    </ul>

                    <ul>
                        <li><a href="#">Bangalore</a></li>
                        <li><a href="#">Chennai</a></li>
                    </ul>

                    <ul>
                        <li><a href="#">Hyderabad</a></li>
                        <li><a href="#">CEH Course</a></li>
                    </ul>

                    <ul>
                        <li><a href="#">CISSP Certification</a></li>
                        <li><a href="#">Vijayawada</a></li>
                    </ul>

                </div>

            </div>
        </section> --}}

        {{-- end --}}

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-dark">Why Learn Cyber Security?</h2>
                    <p class="text-muted">Join the high-demand field of cybersecurity with a certification that is
                        recognized globally.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-coins"></i></div>
                        <h3>Lucrative Career Prospects</h3>
                        <p style="color:rgb(54, 53, 53)">Cybersecurity professionals are in high demand, offering excellent
                            career opportunities and competitive salaries.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3>Exponential Growth in the Market</h3>
                        <p style="color:rgb(54, 53, 53)">As businesses and governments go digital, the demand for
                            cybersecurity professionals continues to grow.
                        </p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <h3>Wide Range of Opportunities</h3>
                        <p style="color:rgb(54, 53, 53)">Cybersecurity offers diverse career paths, including ethical
                            hacking, network security, risk management, and compliance.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-user-shield"></i></div>
                        <h3>High Demand for Skilled Experts</h3>
                        <p style="color:rgb(54, 53, 53)">With cybersecurity jobs growing rapidly worldwide, our training
                            equips you with in-demand skills for a successful career.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-earth-americas"></i></div>
                        <h3>A Global Career Path</h3>
                        <p style="color:rgb(54, 53, 53)">Cybersecurity skills are in demand worldwide, opening doors to
                            global career opportunities.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-building-shield"></i></div>
                        <h3>Critical in Every Industry</h3>
                        <p style="color:rgb(54, 53, 53)">Secure digital systems are essential across industries, creating
                            opportunities in healthcare, finance, manufacturing, and more.</p>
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
                            <span>Perform advanced penetration testing on networks and apps</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Implement robust network defense and monitoring systems</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Identify and mitigate complex malware and DoS threats</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Audit infrastructures for security compliance and risks</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="hiring-companies-section fade-in-up">
            <h3 class="text-center hire-title">Top Companies Hiring Cyber Security <br> Professionals</h3>
            <div class="company-logos">
                <div class="company-logo-item"><img src="{{ ('images/microsoft.jpeg') }}"
                        alt="Microsoft"></div>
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
                    <p>Unlock high-demand security roles with our expert-led Cyber Security training program.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Best Value
                    </div>

                    <div class="pricing-header">
                        <h3>Cyber Security Certificate Course</h3>
                        <div class="price">₹ 31,000 <small>+GST</small></div>
                       
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> Duration 3 Month (90 Hours) </li>
                        <li><i class="fa-solid fa-circle-check"></i> Industry Standard Curriculum</li>
                        <li><i class="fa-solid fa-circle-check"></i> Hands-on Penetration Testing Labs</li>
                        <li><i class="fa-solid fa-circle-check"></i> Mastering Kali Linux & Security Tools</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime access to class recordings</li>
                        <li><i class="fa-solid fa-circle-check"></i> Industry-recognized certification</li>
                        <li><i class="fa-solid fa-circle-check"></i> Dedicated WhatsApp support group</li>
                        <li><i class="fa-solid fa-circle-check"></i> Resume building & Interview support</li>
                        <li><i class="fa-solid fa-circle-check"></i> Internship Grade Capstone Project</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'cyber-security']) }}" class="btn btn-pricing">Enroll Now -
                        Secure the Future</a>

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
                        <h2>₹ 18L</h2>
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

        <section class="dual-promo-section">
            <div class="container">
                <div class="dual-promo-grid">
                    <!-- CEH Card -->
                    <div class="promo-compact-card ceh-card fade-in-up">
                        <div class="promo-badge">
                            <i class="fa-solid fa-user-ninja"></i>
                            <span>CEH v12</span>
                        </div>
                        <h3>Ethical Hacking Expert</h3>
                        <p>Master the world's most advanced certified ethical hacking course. Learn to think like a
                            hacker to defend against complex cyber threats.</p>
                        <div class="promo-footer">
                            <div class="promo-stat-mini">
                                <span class="stat-val">20+ Modules</span>
                                <span class="stat-name">Comprehensive Labs</span>
                            </div>
                            <a href="{{ url('/ceh-cyber-security') }}" class="btn-promo-compact">
                                Learn More <i class="fa-solid fa-arrow-right"></i>
                            </a>
                        </div>
                    </div>

                    <!-- CISSP Card -->
                    <div class="promo-compact-card cissp-card fade-in-up delay-1">
                        <div class="promo-badge">
                            <i class="fa-solid fa-shield-halved"></i>
                            <span>CISSP</span>
                        </div>
                        <h3>Security Leadership</h3>
                        <p>Join the elite tier of cybersecurity professionals with the gold-standard CISSP
                            certification.
                            Elevate your career into management.</p>
                        <div class="promo-footer">
                            <div class="promo-stat-mini">
                                <span class="stat-val">8 Domains</span>
                                <span class="stat-name">Global Credential</span>
                            </div>
                            <a href="{{ url('/cissp-cyber-security') }}" class="btn-promo-compact">
                                Learn More <i class="fa-solid fa-arrow-right"></i>
                            </a>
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
                    <p>Everything you need to know about the Cyber Security program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Who can Learn Cyber Security course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Anyone interested in protecting digital assets, including IT professionals, network
                                administrators, software developers, and individuals looking to pursue a career in cyber
                                security, should consider taking this course. It is also beneficial for businesses aiming to
                                enhance their security infrastructure.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>
                                What topics are covered in Cyber Security course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Network security</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Ethical Hacking</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Encryption methods</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Firewalls and VPNs</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Incident response</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Risk management</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Malware analysis</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Compliance and regulations</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What career opportunities are available in Cyber Security?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Cyber Security Analyst</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Ethical Hacker (Penetration Tester)
                            </p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Network Security Engineer</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Security Consultant</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Incident Responder</p>

                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How long does it take to complete an online Cyber Security course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>The duration of the Cyber Security course is typically 60 hours. This time frame is spread
                                across various modules, covering fundamental and advanced topics such as network security,
                                ethical hacking, malware analysis, and incident response..</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Can I pursue Cyber Security training online?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, many institutions offer Cyber Security training online. Online courses provide
                                flexibility for learners to study at their own pace while accessing the same high-quality
                                content and resources as in-person classes.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What tools and software are used in online Cyber Security training?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Wireshark (network protocol
                                analyzer)</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Metasploit (penetration testing
                                framework)</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Nessus (vulnerability scanner)</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Nmap (network mapping tool)</p>
                            <p style="color:#0d6efd;font-size:16px;font-weight:bold;">➜ Kali Linux (ethical hacking OS)</p>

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
                <a href="{{ route('enroll', ['course' => 'cyber-security']) }}"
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