@extends('layouts.app')

@section('head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Microsoft Azure Certification Training | LI-MAT Soft Solutions</title>
    <meta name="description"
        content="Master Microsoft Azure concepts like AZ-900, AZ-104, AZ-305, and more. Expert-led Azure Training and Certification course at LI-MAT Soft Solutions.">
    <link rel="stylesheet" href="{{('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{('css/azure-modern.css') }}">
@endsection

@section('content')
    <main class="azure-page">
        <!-- Modern Hero Section -->
        <section class="azure-modern-hero">
            <div class="azure-hero-bg"></div>
            <div class="azure-hero-overlay"></div>
            <div class="azure-hero-grid"></div>

            <div class="container azure-hero-container">
                <div class="azure-hero-content">
                    <div class="azure-upper-tag">
                        <span class="pulsar"></span>
                        Microsoft Cloud Specialist 2026
                    </div>
                    <h1 class="azure-hero-title" style="margin-left: -99PX">
                        Microsoft Azure <br>
                        <span class="azure-gradient-text" style="margin-left: -86px;font-size:45px">Certification Training</span>
                    </h1>
                    <p class="azure-hero-p">
                        Launch Your Cloud Career. Dive into the dynamic world of cloud computing with our industry-leading
                        Microsoft Azure Training at Li-Mat Soft Solutions. Master the certification path from foundational
                        knowledge to advanced architectures.
                    </p>
                    <div class="azure-hero-ctas">
                        <a href="{{ route('enroll', ['course' => 'azure-training']) }}" class="btn btn-primary">
                            Enroll Now <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/918799488096" class="btn-azure-sec">
                            Free Demo Class
                        </a>
                    </div>
                </div>

                <div class="azure-hero-visual">
                    <div class="visual-container">
                        <div class="azure-logo-v2">
                            <i class="fa-brands fa-microsoft"></i>
                            <div class="rings">
                                <span class="ring r-1"></span>
                                <span class="ring r-2"></span>
                                <span class="ring r-3"></span>
                            </div>
                        </div>
                        <div class="floating-badge b-1">AZ-900</div>
                        <div class="floating-badge b-2">AZ-104</div>
                        <div class="floating-badge b-3">AZ-305</div>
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
                        <div class="stat-icon"><i class="fa-solid fa-book-open"></i></div>
                        <div class="stat-text">
                            <p class="stat-label">Learning Format</p>
                            <h4 class="stat-value">Live Interactive Sessions</h4>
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
                <br>
                <!-- Section Heading -->
                <div class="section-header text-center fade-in-up">
                    <h2>Build Your Cloud Career</h2>
                    <p>Our Microsoft Azure Certification course bridges the gap between cloud concepts and professional
                        implementation, preparing you for high-demand roles in cloud computing and Microsoft Azure.</p>
                </div>
                <br>
                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-cloud"></i></div>
                        <h3>Azure Fundamentals</h3>
                        <p>Learn core Azure concepts, services, architecture, and cloud computing fundamentals.</p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-server"></i></div>
                        <h3>Azure Administration</h3>
                        <p>Manage Azure virtual machines, storage, networking, users, and cloud resources.</p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <h3>Azure Networking</h3>
                        <p>Understand virtual networks, load balancing, DNS, VPN, and secure cloud connectivity.</p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <h3>Cloud Security</h3>
                        <p>Learn Azure security, identity management, access control, and data protection.</p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-gears"></i></div>
                        <h3>Azure DevOps</h3>
                        <p>Explore CI/CD pipelines, automation, monitoring, and application deployment with Azure DevOps.
                        </p>
                    </div>

                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-diagram-project"></i></div>
                        <h3>Real-World Projects</h3>
                        <p>Build and deploy practical cloud solutions using Microsoft Azure services and tools.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="prerequisites-career-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Prerequisites & Career Path</h2>
                    <p>Designed for beginners and IT professionals. Basic Windows/Linux, virtualization, or networking
                        knowledge is helpful but not required.</p>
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
                                    <span>Azure Cloud Engineer</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-server"></i>
                                    </div>
                                    <span>Azure Administrator</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-cloud-arrow-up"></i>
                                    </div>
                                    <span>Cloud Engineer</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-gears"></i>
                                    </div>
                                    <span>Azure DevOps Engineer</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-diagram-project"></i>
                                    </div>
                                    <span>Cloud Solutions Architect</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-shield-halved"></i>
                                    </div>
                                    <span>Azure Security Engineer</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-headset"></i>
                                    </div>
                                    <span>Cloud Support Engineer</span>
                                </div>

                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-database"></i>
                                    </div>
                                    <span>Azure Data Engineer</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="curriculum-roadmap">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Complete Azure Certification Roadmap</h2>
                    <p>What will you learn throughout the course? A comprehensive journey from Azure fundamentals to
                        advanced cloud services, security, networking, and deployment.</p>
                </div>

                {{-- cirriculam --}}

                <div class="main-container">

                    <!-- Left Side -->
                    <div class="left-section">

                        {{-- module first --}}

                        <div class="roadmapp-card fade-in-up">

                            <div class="roadmapp-header">

                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-cloud"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Foundation</span>
                                    <h3>1. Azure Fundamentals</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Build a strong foundation in Microsoft Azure and cloud computing concepts.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Cloud Computing Basics</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Architecture</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Core Services</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Resource Management</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Regions & Availability</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Pricing & Subscriptions</li>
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
                                    <h3>2. Azure Core Services</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Explore essential Azure services for building and managing cloud applications.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Virtual Machines</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Storage</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure App Services</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Functions</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Resource Groups</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Containers</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Database Services</li>
                                </ul>

                            </div>

                        </div>

                        {{-- third module --}}


                        <div class="roadmapp-card fade-in-up">

                            <div class="roadmapp-header">

                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-network-wired"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Networking</span>
                                    <h3>3. Azure Networking</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Learn how to design, configure, and manage secure networking solutions in Azure.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Virtual Networks</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Subnets and IP Addressing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Network Security Groups</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Load Balancer</li>
                                    <li><i class="fa-regular fa-circle-check"></i> VPN Gateway</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure DNS</li>
                                </ul>

                            </div>

                        </div>

                        {{--fourth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-shield-halved"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Security</span>
                                    <h3>4. Azure Security & Identity</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">
                                <p class="modulee-desc">Learn to secure Azure resources, identities, applications, and cloud
                                    data.</p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Identity & Access Management</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Microsoft Entra ID</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Role-Based Access Control (RBAC)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Key Vault</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Network Security</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Data Protection</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Security Center</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Security Best Practices</li>
                                </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-database"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Data Services</span>
                                    <h3>5. Azure Storage & Databases</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Learn how to store, manage, and access data using Azure storage and database services.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Storage Accounts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Blob Storage</li>
                                    <li><i class="fa-regular fa-circle-check"></i> File & Queue Storage</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure SQL Database</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Azure Cosmos DB</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Data Backup & Recovery</li>
                                </ul>

                            </div>
                        </div>

                        {{-- sixth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-user-shield"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Identity & Access</span>
                                    <h3>6. Microsoft Entra ID</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">
                                <p class="modulee-desc">
                                    Manage identities, users, roles, and secure access to Azure resources.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Microsoft Entra ID</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Users and Groups</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Role-Based Access Control</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Authentication & Authorization</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Identity Protection</li>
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

       {{-- princing --}}
        <section class="pricing-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Invest In Your Cloud Career</h2>
                    <p>Build in-demand cloud skills with our expert-led Azure Training program.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Best Value
                    </div>

                    <div class="pricing-header">
                        <h3>Certified Microsoft Azure Cloud</h3>
                        <div class="price">₹ 31,000 + GST</div>
                        <p class="payment-note">
                            Includes 6 Months ILT + Assessments + Cloud Projects
                        </p>
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> 6 Months of Expert-Led Live Azure Training</li>
                        <li><i class="fa-solid fa-circle-check"></i> Hands-on Azure Labs & Practical Assignments</li>
                        <li><i class="fa-solid fa-circle-check"></i> Real-World Cloud Deployment Projects</li>
                        <li><i class="fa-solid fa-circle-check"></i> Azure Virtual Machines & Cloud Services</li>
                        <li><i class="fa-solid fa-circle-check"></i> Azure Storage, Networking & Databases</li>
                        <li><i class="fa-solid fa-circle-check"></i> Azure Security & Identity Management</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime Access to Class Recordings</li>
                        <li><i class="fa-solid fa-circle-check"></i> Dedicated WhatsApp Support Group</li>
                        <li><i class="fa-solid fa-circle-check"></i> Placement Guidance & Interview Support</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'azure-training']) }}" class="btn btn-pricing">
                        Enroll Now - Build Your Cloud Career
                    </a>

                  
                </div>
            </div>
        </section>
        {{--end --}}

        <section class="why-choose">
    <div class="container">

        <div class="section-header text-center fade-in-up">
            <h2 class="text-dark">Why Choose Microsoft Azure Certification</h2>
            <p class="text-muted">
                Build in-demand cloud skills and prepare for high-growth careers in Microsoft Azure and cloud computing.
            </p>
        </div>

        <div class="choose-grid">

            <div class="choose-card fade-in-up">
                <div class="choose-icon">
                    <i class="fa-solid fa-cloud"></i>
                </div>
                <h3>Cloud Expertise</h3>
                <p style="color:rgb(44, 43, 43)">
                    Build a strong foundation in Azure services, cloud architecture, storage, networking, and computing.
                </p>
            </div>

            <div class="choose-card fade-in-up">
                <div class="choose-icon">
                    <i class="fa-solid fa-server"></i>
                </div>
                <h3>Azure Administration</h3>
                <p style="color:rgb(44, 43, 43)">
                    Learn to configure, manage, monitor, and maintain Azure resources and cloud environments.
                </p>
            </div>

            <div class="choose-card fade-in-up">
                <div class="choose-icon">
                    <i class="fa-solid fa-network-wired"></i>
                </div>
                <h3>Networking Skills</h3>
                <p style="color:rgb(44, 43, 43)">
                    Master virtual networks, subnets, security groups, VPNs, load balancing, and Azure connectivity.
                </p>
            </div>

            <div class="choose-card fade-in-up">
                <div class="choose-icon">
                    <i class="fa-solid fa-shield-halved"></i>
                </div>
                <h3>Cloud Security</h3>
                <p style="color:rgb(44, 43, 43)">
                    Understand identity, access management, security controls, data protection, and Azure security best practices.
                </p>
            </div>

            <div class="choose-card fade-in-up">
                <div class="choose-icon">
                    <i class="fa-solid fa-gears"></i>
                </div>
                <h3>DevOps & Automation</h3>
                <p style="color:rgb(44, 43, 43)">
                    Gain practical knowledge of Azure DevOps, CI/CD pipelines, automation, deployment, and monitoring.
                </p>
            </div>

            <div class="choose-card fade-in-up">
                <div class="choose-icon">
                    <i class="fa-solid fa-user-tie"></i>
                </div>
                <h3>Career Readiness</h3>
                <p style="color:rgb(44, 43, 43)">
                    Prepare for roles such as Azure Administrator, Cloud Engineer, DevOps Engineer, and Azure Security Engineer.
                </p>
            </div>

        </div>

        <div class="outcomes-banner fade-in-up">

            <div class="outcomes-header">
                <h2>Azure Learning Outcomes</h2>
                <p>By the end of this course, you'll be able to:</p>
            </div>

            <div class="outcomes-list">

                <div class="outcome-item">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Manage Azure compute, storage, networking, and database services</span>
                </div>

                <div class="outcome-item">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Configure secure identities, permissions, and access using Microsoft Entra ID</span>
                </div>

                <div class="outcome-item">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Deploy and manage applications using Azure services and DevOps tools</span>
                </div>

                <div class="outcome-item">
                    <i class="fa-solid fa-circle-check"></i>
                    <span>Monitor, secure, and optimize Azure cloud environments</span>
                </div>

            </div>

        </div>

    </div>

           <div class="hiring-companies-section fade-in-up">
    <h3 class="text-center hire-title">
        Top Companies Hiring Microsoft Azure Professionals
    </h3>

    <div class="company-logos">
        <div class="company-logo-item">
            <img src="{{ ('images/microsoft.jpeg') }}" alt="Microsoft">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/amazon.jpeg') }}" alt="Amazon">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/google.jpeg') }}" alt="Google">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/hdfc.jpeg') }}" alt="HDFC Bank">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/icici.jpeg') }}" alt="ICICI Bank">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/j.i.morgan.jpeg') }}" alt="J.P. Morgan">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/wamart.jpeg') }}" alt="Walmart">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/reliance.jpeg') }}" alt="Reliance">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/jio.jpeg') }}" alt="Jio">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/airtel.jpeg') }}" alt="Airtel">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/tcs.jpeg') }}" alt="TCS">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/kpmg.jpeg') }}" alt="KPMG">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/ey.jpeg') }}" alt="EY">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/goldman.jpeg') }}" alt="Goldman Sachs">
        </div>

        <div class="company-logo-item">
            <img src="{{ ('images/accenture.jpeg') }}" alt="Accenture">
        </div>
    </div>
</div>
       </section>

       <section class="faq-section">
    <div class="container">

        <div class="section-header text-center fade-in-up">
            <h2>Frequently Asked Questions</h2>
            <p>Clear your doubts about the Microsoft Azure Certification program.</p>
        </div>

        <div class="faq-accordion fade-in-up">

            <div class="faq-item">
                <div class="faq-question">
                    <h3>What are the prerequisites for this Azure course?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>
                        No advanced prerequisites are required. Basic knowledge of computers,
                        Windows/Linux, networking, or virtualization is helpful but not mandatory.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>What will I learn in the Microsoft Azure course?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>
                        You will learn Azure fundamentals, compute, storage, networking,
                        databases, security, identity management, DevOps, and cloud deployment.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>Is this course suitable for beginners?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>
                        Yes. The course starts with Azure fundamentals and gradually progresses
                        to advanced cloud services, making it suitable for beginners and IT professionals.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>Does the course include practical projects?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>
                        Yes, the course includes hands-on labs and real-world projects to help
                        you gain practical experience with Microsoft Azure services.
                    </p>
                </div>
            </div>

            <div class="faq-item">
                <div class="faq-question">
                    <h3>What career opportunities are available after this course?</h3>
                    <i class="fa-solid fa-chevron-down"></i>
                </div>
                <div class="faq-answer">
                    <p>
                        You can pursue roles such as Azure Administrator, Cloud Engineer,
                        Azure DevOps Engineer, Cloud Solutions Architect, and Azure Security Engineer.
                    </p>
                </div>
            </div>

        </div>

    </div>
</section>

<script>
    document.querySelectorAll(".faq-question").forEach(question => {
        question.addEventListener("click", () => {
            const item = question.parentElement;

            document.querySelectorAll(".faq-item").forEach(faq => {
                if (faq !== item) {
                    faq.classList.remove("active");
                }
            });

            item.classList.toggle("active");
        });
    });
</script>



       

       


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

        {{-- end --}}
    </main>



@endsection