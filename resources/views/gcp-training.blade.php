@extends('layouts.app')

@section('head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Google Cloud Platform (GCP) Training and Certification | LI-MAT Soft Solutions</title>
    <meta name="description"
        content="Master Google Cloud concepts like Compute Engine, App Engine, and BigQuery. Expert-led GCP Training and Certification course at LI-MAT Soft Solutions.">
    <link rel="stylesheet" href="{{('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{('css/gcp-modern.css') }}">
@endsection

@section('content')
    <main class="gcp-page">
        <!-- Modern Hero Section -->
        <section class="gcp-modern-hero">
            <div class="gcp-hero-bg"></div>
            <div class="gcp-hero-overlay"></div>
            <div class="gcp-hero-grid"></div>

            <div class="container gcp-hero-container">
                <div class="gcp-hero-content">
                    <div class="gcp-upper-tag">
                        <span class="pulsar"></span>
                        Google Cloud Mastery 2026
                    </div>
                    <h1 class="gcp-hero-title" style="margin-left:-170px">
                        Google Cloud <br><span class="gcp-gradient-text" style="margin-left: -10px;font-size:45px">Certification Training</span>
                       
                    </h1>
                    <p class="gcp-hero-p">
                        Enhance your cloud computing skills with our top-rated Google Cloud training. From infrastructure to
                        real-world deployment, become a Google certified professional.
                    </p>
                    <div class="gcp-hero-ctas">
                        <a href="{{ route('enroll', ['course' => 'gcp-training']) }}" class="btn btn-primary">
                            Enroll Now <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/918799488096" class="btn-gcp-sec">
                            Free Demo Class
                        </a>
                    </div>
                </div>

                <div class="gcp-hero-visual">
                    <div class="visual-container">
                        <div class="gcp-logo-anim">
                            <span class="dot g-blue"></span>
                            <span class="dot g-red"></span>
                            <span class="dot g-yellow"></span>
                            <span class="dot g-green"></span>
                            <i class="fa-brands fa-google"></i>
                        </div>
                        <div class="floating-card c-1">Cloud Architect</div>
                        <div class="floating-card c-2">Data Engineer</div>
                        <div class="floating-card c-3">GKE Expert</div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Stats Section -->

        <section class="unique-features">
            <div class="container">
                <!-- Stats Bar -->
                <div class="stats-bar fade-in-up">
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-solid fa-graduation-cap"></i></div>
                        <div class="stat-text">
                            <h4 class="stat-value">Expert-led Classes</h4>
                            <p class="stat-label">Hand-picked trainers</p>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                        <div class="stat-text">
                            <h4 class="stat-value">60+ Hours</h4>
                            <p class="stat-label">Structured learning</p>
                        </div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-solid fa-vial"></i></div>
                        <div class="stat-text">
                            <h4 class="stat-value">Mock Tests</h4>
                            <p class="stat-label">Certification prep</p>
                        </div>

                    </div>

                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <div class="stat-text">
                            <h4 class="stat-value">Career Guidance</h4>
                            <p class="stat-label">Placement support</p>
                        </div>



                    </div>
                </div>
                <br><br>

                <!-- Section Heading -->
                <div class="section-header text-center fade-in-up">
                    <h2>What We Learn In GCP</h2>
                    <p>Our curriculum is designed to transform you into a job-ready Google Cloud professional by mastering
                        essential skills in cloud computing, infrastructure management, networking, security, data
                        analytics, deployment, and DevOps.
                    </p>
                </div>
                <br>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-google"></i></div>
                        <h3>GCP Cloud Fundamentals</h3>
                        <p>Learn the fundamentals of Google Cloud services, infrastructure, security, and scalable cloud
                            solutions.</p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <h3>GCP Networking</h3>
                        <p>Learn to design, configure, and manage secure and scalable cloud networks using Google Cloud
                            networking services.</p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <h3>GCP Security & IAM</h3>
                        <p>Learn how to secure Google Cloud resources, manage permissions, and protect cloud infrastructure
                            using IAM.</p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <h3>GCP Cloud Deployment</h3>
                        <p>Learn how to deploy, configure, and manage applications efficiently on Google Cloud
                            infrastructure.</p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-database"></i></div>
                        <h3>GCP Data & Analytics</h3>
                        <p>Learn to manage, process, and analyze cloud data using powerful Google Cloud data and analytics
                            services.</p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-diagram-project"></i></div>
                        <h3>Hands-on GCP Projects</h3>
                        <p>Work on real-world GCP projects and cloud labs to gain practical experience and build a strong
                            professional portfolio.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- Overview Section -->


        <section class="course-overview" style="margin-top: -80px">
            <div class="container">
                <h2 class="text-center section-main-title">GCP Training Overview</h2>

                <div class="course-overview-layout">

                    <div class="course-overview-image fade-in-up">
                        <img src="{{ asset('images/image.png') }}" alt="GCP Training" style="height:470px">
                    </div>

                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Master Google Cloud Platform</h3>

                        <p>
                            Our comprehensive GCP Training program teaches you essential
                            cloud skills including Compute Engine, Cloud Storage, IAM,
                            VPC, Cloud Monitoring, databases, security, and Google Cloud
                            infrastructure management.
                        </p>

                        <ul class="course-features">
                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                60+ Hours Live Training
                            </li>

                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                Google Cloud & Infrastructure
                            </li>

                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                Compute Engine, Cloud Storage & IAM
                            </li>

                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                GCP Security & Cloud Monitoring
                            </li>

                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                Internship-Grade Cloud Projects
                            </li>
                        </ul>

                        {{-- <a href="#curriculum" class="btn btn-primary">View Curriculum</a> --}}

                    </div>
                </div>
            </div>


        </section>

        <section class="prerequisites-career-section" style="margin-top:-90px">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Prerequisites & Career Path</h2>
                    <p>Anyone interested can register. A basic understanding
                        of cloud computing, networking, and Linux
                        fundamentals is helpful. If you're new to cloud, we include a foundational module to build your
                        skills!</p>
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
                                <li><i class="fa-solid fa-check-circle"></i>WhatsApp Support Groups</li>
                                <li><i class="fa-solid fa-check-circle"></i>Class Recordings</li>
                                <li><i class="fa-solid fa-check-circle"></i>Optimizing ML Work Flow</li>
                                <li><i class="fa-solid fa-check-circle"></i>Internship Grade projects and certification</li>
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
                                        <i class="fa-solid fa-cloud"></i>
                                    </div>
                                    <span>Google Cloud Engineer</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-building"></i>
                                    </div>
                                    <span>Cloud Architect</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-code"></i>
                                    </div>
                                    <span>Cloud Developer</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-gears"></i>
                                    </div>
                                    <span>Cloud DevOps Engineer</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-database"></i>
                                    </div>
                                    <span>Cloud Data Engineer</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </div>
                                    <span>Cloud Security Engineer</span>
                                </div>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>


        {{-- Curriculumn Roadmap --}}
        <section class="curriculum-roadmap">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Complete Curriculum Roadmap</h2>
                    <p>What will you learn? A complete journey from GCP fundamentals to advanced cloud, security,
                        networking, and DevOps.</p>
                </div>

                {{-- cirriculam --}}

                <div class="main-container">

                    <!-- Left Side -->
                    <div class="left-section">

                        {{-- module first --}}

                        <div class="roadmapp-card fade-in-up">

                            <div class="roadmapp-header">

                                <div class="roadmapp-icon">
                                    <i class="fa-brands fa-google"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Foundation</span>
                                    <h3>1. GCP Fundamentals</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Essential Google Cloud concepts and services for building a strong cloud foundation.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Cloud Computing Basics</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Google Cloud Platform Overview</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Google Cloud Console</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Compute Engine</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Cloud Storage</li>
                                    <li><i class="fa-regular fa-circle-check"></i> IAM Fundamentals</li>
                                </ul>

                            </div>

                        </div>

                        {{-- second module --}}
                        <div class="roadmapp-card fade-in-up">

                            <div class="roadmapp-header">

                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-server"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Foundation</span>
                                    <h3>2. Compute Engine & Virtual Machines</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Learn how to create, configure, manage, and scale virtual machines on Google Cloud.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Compute Engine</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Creating Virtual Machines</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Machine Types & Configurations</li>
                                    <li><i class="fa-regular fa-circle-check"></i> VM Instance Management</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Persistent Disks & Snapshots</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Instance Groups & Scaling</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Monitoring Compute Resources</li>
                                </ul>

                            </div>

                        </div>

                        {{-- third module --}}


                        <div class="roadmapp-card fade-in-up">

                            <div class="roadmapp-header">

                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-database"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Cloud Storage</span>
                                    <h3>3. Google Cloud Storage</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Learn how to store, manage, and protect data using Google Cloud Storage.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Cloud Storage</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Creating Storage Buckets</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Uploading & Managing Objects</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Storage Classes</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Access Control & Permissions</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Data Backup & Lifecycle Management</li>
                                </ul>

                            </div>

                        </div>

                        {{--fourth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-network-wired"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Networking</span>
                                    <h3>4. GCP Networking & VPC</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">
                                <p class="modulee-desc">
                                    Learn to build, configure, and secure networks using Google Cloud VPC.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to GCP Networking</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Virtual Private Cloud (VPC)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Subnets & IP Addressing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Firewall Rules</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Routes & Network Connectivity</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Cloud Load Balancing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> VPN & Hybrid Connectivity</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Network Security Best Practices</li>
                                </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-database"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Database Services</span>
                                    <h3>5. GCP Databases</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Learn to work with Google Cloud database services for storing and managing application
                                    data.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to GCP Databases</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Cloud SQL</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Firestore</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Bigtable</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Database Configuration & Management</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Data Backup & Security</li>
                                </ul>

                            </div>
                        </div>

                        {{-- sixth module --}}

                        {{-- <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-user-shield"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Cloud Security</span>
                                    <h3>6. GCP IAM & Security</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">
                                <p class="modulee-desc">
                                    Learn how to secure Google Cloud resources and manage access using IAM and cloud
                                    security services.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to GCP Security</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Identity & Access Management (IAM)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Users, Groups & Service Accounts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Roles & Permissions</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Cloud Security Best Practices</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Monitoring & Security Auditing</li>
                                </ul>
                            </div>
                        </div> --}}



                        {{-- fourteen module --}}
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
                    <h3>Tools & Libraries Mastered</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">Python</span>
                        <span class="tech-pill">Scikit-Learn</span>
                        <span class="tech-pill">XGBOOST</span>
                        <span class="tech-pill">Open CV</span>
                        <span class="tech-pill">Pandas</span>
                        <span class="tech-pill">NumPy</span>
                        <span class="tech-pill">Matplotlib</span>
                        <span class="tech-pill">SciPy</span>
                        <span class="tech-pill">Beautiful Soup</span>
                        <span class="tech-pill">Jupyter</span>
                    </div>
                </div>
            </div>
        </section>
      
        <!-- Hiring Organizations -->

        <div class="hiring-companies-section fade-in-up">
            <h3 class="text-center hire-title">Top Companies Hiring GCP <br>Professionals</h3>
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
                    <h2>Invest In Your Developer Career</h2>
                    <p>Unlock high-demand developer roles with our expert-led GCP program.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Best Value
                    </div>

                    <div class="pricing-header">
                        <h3>Certified GCP Traning</h3>
                        <div class="price">₹ 31,000 +GST</div>
                        <p class="payment-note">Includes 3 Months ILT + Assessments + Capstone</p>
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> 3 Months of Expert-Led Live Training</li>
                        <li><i class="fa-solid fa-circle-check"></i> Assignments &amp; Projects based execution</li>
                        <li><i class="fa-solid fa-circle-check"></i> Capstone Internship-grade Project integration</li>
                        <li><i class="fa-solid fa-circle-check"></i> Mastering modern UI/UX Web Toolkits</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime access to class recordings</li>
                        <li><i class="fa-solid fa-circle-check"></i> Certified Industry Recognition Credential</li>
                        <li><i class="fa-solid fa-circle-check"></i> Dedicated WhatsApp support group</li>
                        <li><i class="fa-solid fa-circle-check"></i> Placement guidance &amp; interview support</li>
                        <li><i class="fa-solid fa-circle-check"></i> Continuous Code review feedback</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'mern-fullstack']) }}" class="btn btn-pricing">Enroll Now -
                        Secure the Future</a>

                    {{-- <div class="cohort-info">
                        <i class="fa-solid fa-calendar-days"></i> Next cohort starts March 1, 2026
                    </div> --}}
                </div>
            </div>
        </section>

        {{-- tranding course --}}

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
            <p>Clear your doubts about the Google Cloud Platform (GCP) Training program.</p>
        </div>

        <div class="faq-accordion fade-in-up">

            <div class="faq-item">
                <div class="faq-question">
                    <h3>What are the prerequisites for this GCP course?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p style="color: darkblue">Basic knowledge of computers, networking, and cloud computing is helpful, but no advanced experience is required. Beginners can also start with the course.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>What Google Cloud services will I learn?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p style="color: darkblue">You will learn essential GCP services including Compute Engine, Cloud Storage, IAM, VPC, Cloud SQL, Cloud Monitoring, and other core Google Cloud services.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>Will this course cover GCP security and networking?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p style="color: darkblue">Yes, the course covers GCP IAM, roles and permissions, VPC networking, firewall rules, security best practices, and cloud monitoring.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>Are hands-on GCP projects included?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p style="color: darkblue">Yes, you will work on practical cloud labs and real-world GCP projects to develop hands-on experience and build a professional portfolio.</p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>Can I prepare for a GCP certification after this course?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p style="color: darkblue">Yes, the training provides a strong foundation in Google Cloud services and practical skills that can help you prepare for relevant GCP certification exams.</p>
                </div>
            </div>

        </div>
    </div>
        </section>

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

        <section class="final-cta">
            <div class="container text-center fade-in-up">
                <span class="cta-label">LET'S ENROLL NOW</span>
                <h2>Be future ready, start learning</h2>
                <a href="{{ route('enroll', ['course' => 'ai-internship']) }}"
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

        {{-- end fag --}}
    </main>
@endsection