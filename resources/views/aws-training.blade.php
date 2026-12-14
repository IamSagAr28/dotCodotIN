@extends('layouts.app')

@section('head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AWS Training and Certification | LI-MAT Soft Solutions</title>
    <meta name="description"
        content="Master AWS concepts like EC2, VPC, S3, RDS, and more. Expert-led AWS Training and Certification course at LI-MAT Soft Solutions.">
    <link rel="stylesheet" href="{{('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{('css/aws-modern.css') }}">
@endsection

@section('content')
    <main class="aws-page">
        <!-- Modern Hero Section -->
        <section class="aws-modern-hero">
            <div class="aws-hero-bg"></div>
            <div class="aws-hero-overlay"></div>
            <div class="aws-hero-grid"></div>

            <div class="container aws-hero-container">
                <div class="aws-hero-content">
                    <div class="aws-upper-tag">
                        <span class="pulsar"></span>
                        Cloud Certification 2026
                    </div>
                    <h1 class="aws-hero-title" style="font-size: 36px;margin-left:-100px">
                        AWS Training <span>& Certification</span>
                    </h1>
                    <p class="aws-hero-p">
                        Master AWS concepts like EC2, VPC, S3, and more. Learn from industry experts and get certified to
                        accelerate your career in the cloud.
                    </p>
                    <div class="aws-hero-ctas">
                        <a href="{{ route('enroll', ['course' => 'aws-training']) }}" class="btn btn-primary">
                            Enroll Now <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/918799488096" class="btn-aws-sec">
                            Free Demo Class
                        </a>
                    </div>
                </div>

                <div class="aws-hero-visual">
                    <div class="visual-container">
                        <div class="cloud-icon">
                            <i class="fa-brands fa-aws"></i>
                        </div>
                        <div class="floating-badge badge-1">Cloud Architect</div>
                        <div class="floating-badge badge-2">DevOps Engineer</div>
                        <div class="floating-badge badge-3">SysOps Admin</div>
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
                            <p class="stat-label">Interactive Sessions</p>
                            <h4 class="stat-value">Expert-led training</h4>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-regular fa-clock"></i></div>
                        <div class="stat-text">
                            <p class="stat-label">90+ Hours</p>
                            <h4 class="stat-value">Dedicated learning</h4>
                        </div>
                    </div>

                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-solid fa-certificate"></i></div>
                        <div class="stat-text">
                            <p class="stat-label">Certifications</p>
                            <h4 class="stat-value">Key projects included</h4>
                        </div>

                    </div>

                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-brands fa-whatsapp"></i></div>
                        <div class="stat-text">
                            <p class="stat-label">24/7 Support</p>
                            <h4 class="stat-value">WhatsApp Group</h4>
                        </div>



                    </div>
                </div>
                <br><br>

                <!-- Section Heading -->
                <div class="section-header text-center fade-in-up">
                    <h2>What We Learn In AWS</h2>
                    <p>Our curriculum is designed to transform you into a job-ready AWS Cloud professional by mastering
                        essential skills in cloud computing, infrastructure management, security, deployment, and DevOps.
                    </p>
                </div>
                <br>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-aws"></i></div>
                        <h3>AWS Cloud Fundamentals</h3>
                        <p>Learn the fundamentals of AWS cloud services, infrastructure, security, and scalable cloud
                            solutions.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <h3>AWS Networking</h3>
                        <p>Learn to design, configure, and manage secure and scalable cloud networks using AWS networking
                            services.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <h3>AWS Security & IAM</h3>
                        <p>Learn how to secure AWS resources, manage user permissions, and protect cloud infrastructure
                            using IAM.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                        <h3>AWS Cloud Deployment</h3>
                        <p>Learn how to deploy, configure, and manage applications efficiently on AWS cloud infrastructure.
                        </p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-cloud"></i></div>
                        <h3>Cloud Security</h3>
                        <p>Master the skills to protect data and applications in complex cloud computing environments.
                        </p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-diagram-project"></i></div>
                        <h3>Hands-on AWS Projects</h3>
                        <p>Work on real-world AWS projects and cloud labs to gain practical experience and build a strong
                            professional portfolio.</p>
                    </div>
                </div>
            </div>
        </section>



        <!-- Overview Section -->


        <section class="course-overview" style="margin-top: -80px">
            <div class="container">
                <h2 class="text-center section-main-title">AWS Training Overview</h2>

                <div class="course-overview-layout">

                    <div class="course-overview-image fade-in-up">
                        <img src="{{ asset('images/aws.png') }}" alt="AWS Training" style="height:450px">
                    </div>

                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Master AWS Cloud Computing</h3>

                        <p>
                            Our comprehensive AWS Training program teaches you essential
                            cloud skills like EC2, S3, IAM, VPC, CloudWatch, Lambda,
                            databases, security, and AWS infrastructure management.
                        </p>

                        <ul class="course-features">
                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                60+ Hours Live Training
                            </li>

                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                AWS Cloud & Infrastructure
                            </li>

                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                EC2, S3, IAM & VPC
                            </li>

                            <li>
                                <i class="fa-solid fa-check-circle"></i>
                                AWS Security & Cloud Monitoring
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

        <!-- Prerequisites & Takeaways -->

        <section class="prerequisites-career-section" style="margin-top: -90px">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Prerequisites & Career Path</h2>
                    <p>Anyone interested in the AWS domain may register. No specific technical background is required to
                        start.</p>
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
                            <ul>
                                <li><i class="fa-solid fa-check" style="color:rgb(5, 133, 43);"></i><span
                                        style="color:rgb(53, 56, 53);margin-left:20px;">Expert-Led Live Interactive
                                        Sessions.</span></li><br>
                                <li><i class="fa-solid fa-check" style="color:rgb(5, 133, 43)"></i><span
                                        style="color:rgb(53, 56, 53);margin-left:20px"> 60+ hours of dedicated
                                        learning.</span></li><br>
                                <li><i class="fa-solid fa-check" style="color:rgb(5, 133, 43)"></i><span
                                        style="color:rgb(53, 56, 53);margin-left:20px">Regular Assignments.</span></li><br>
                                <li><i class="fa-solid fa-check" style="color:rgb(5, 133, 43)"></i><span
                                        style="color:rgb(53, 56, 53);margin-left:20px;"> Assessment (Quiz/Test).</span></li>
                                <br>
                                <li><i class="fa-solid fa-check" style="color:rgb(5, 133, 43)"></i><span
                                        style="color:rgb(53, 56, 53);margin-left:20px;">WhatsApp Support Groups.</span></li>
                                <br>
                                <li><i class="fa-solid fa-check" style="color:rgb(5, 133, 43)"></i><span
                                        style="color:rgb(53, 56, 53);margin-left:20px;"> Class Recordings.</span></li><br>
                                <li><i class="fa-solid fa-check" style="color:rgb(5, 133, 43)"></i><span
                                        style="color:rgb(53, 56, 53);margin-left:20px;"> Internship Grade projects and
                                        certification.</span></li>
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
                                    <div class="career-icon"><i class="fa-solid fa-user-tie"></i></div>
                                    <span>Cloud Architect</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-desktop"></i></div>
                                    <span>Cloud Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-server"></i></div>
                                    <span>Cloud Systems Administrator</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-code"></i></div>
                                    <span>Cloud DevOps Engineer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-pen-nib"></i></div>
                                    <span>Cloud Security Engineer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-mobile-screen"></i></div>
                                    <span>Cloud Network Engineer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-brands fa-node-js"></i></div>
                                    <span>Cloud Data Architect</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-database"></i></div>
                                    <span>Cloud Data Architect</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-brands fa-node"></i></div>
                                    <span>Cloud Consultant</span>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <br><br><br>
                <style>
                    .outcome-hover:hover span {
                        color: #000000 !important;
                    }

                    .outcome-hover:hover i {
                        color: #000000 !important;
                    }
                </style>

                <div
                    style="max-width:100%; margin:30px auto; height:auto; min-height:500px; background:#2347e2; border-radius:22px; padding:45px 40px; font-family:Inter, sans-serif; box-sizing:border-box;">

                    <div style="text-align:center; margin-bottom:32px;">
                        <h2 style="font-size:36px; font-weight:800; color:#fff; margin:0 0 10px 0;">AWS Course Outcomes</h2>
                        <p style="font-size:20px; color:#dbe4ff; margin:0;">You can master the following skills by getting
                            ready for and earning this<br> AWS cloud practitioner certification:</p>
                    </div>

                    <div style="display:grid; grid-template-columns:1fr 1fr; gap:18px 20px;">

                        <!-- ITEM 1 -->
                        <div class="outcome-hover"
                            style="display:flex; align-items:center; background:#5ed6f7; border-radius:10px; padding:18px 16px 14px 16px; min-height:100px; position:relative; box-sizing:border-box; cursor:pointer; transition: all 0.3s ease-in-out;">
                            <i class="fa-solid fa-circle-check"
                                style="color:#000; font-size:30px; position:absolute; left:16px; transition: all 0.3s ease-in-out;"></i>
                            <span
                                style="flex:1; font-size:18px; color:#fff; line-height:1.4; text-align:center; padding-left:20px; margin-top:10px; transition: all 0.3s ease-in-out;">Understand
                                AWS architecture best practices and <br>the Shared Responsibility Model.</span>
                        </div>

                        <!-- ITEM 2 -->
                        <div class="outcome-hover"
                            style="display:flex; align-items:center; background:#5ed6f7; border-radius:10px; padding:18px 16px 14px 16px; min-height:100px; position:relative; box-sizing:border-box; gap:10px; cursor:pointer; transition: all 0.3s ease-in-out;">
                            <i class="fa-solid fa-circle-check"
                                style="color:#000; font-size:30px; position:absolute; left:16px; transition: all 0.3s ease-in-out;"></i>
                            <span
                                style="flex:1; font-size:19px; color:#fff; line-height:1.4; text-align:center; padding-left:20px; margin-top:10px; transition: all 0.3s ease-in-out;">Develop
                                serverless and cloud applications<br> using AWS.</span>
                        </div>

                        <!-- ITEM 3 -->
                        <div class="outcome-hover"
                            style="display:flex; align-items:center; background:#5ed6f7; border-radius:10px; padding:18px 16px 14px 16px; min-height:100px; position:relative; box-sizing:border-box; cursor:pointer; transition: all 0.3s ease-in-out;">
                            <i class="fa-solid fa-circle-check"
                                style="color:#000; font-size:30px; position:absolute; left:16px; transition: all 0.3s ease-in-out;"></i>
                            <span
                                style="flex:1; font-size:19px; color:#fff; line-height:1.4; text-align:center; padding-left:20px; margin-top:10px; transition: all 0.3s ease-in-out;">Ability
                                to use AWS service APIs, AWS CLI,<br> and SDKs.</span>
                        </div>

                        <!-- ITEM 4 -->
                        <div class="outcome-hover"
                            style="display:flex; align-items:center; background:#5ed6f7; border-radius:10px; padding:18px 16px 14px 16px; min-height:100px; position:relative; box-sizing:border-box; cursor:pointer; transition: all 0.3s ease-in-out;">
                            <i class="fa-solid fa-circle-check"
                                style="color:#000; font-size:30px; position:absolute; left:16px; transition: all 0.3s ease-in-out;"></i>
                            <span
                                style="flex:1; font-size:20px; color:#fff; line-height:1.4; text-align:center; padding-left:20px; margin-top:10px; transition: all 0.3s ease-in-out;">Grasp
                                of cloud-native applications and <br>containers.</span>
                        </div>

                    </div>
                </div>


            </div>
            {{-- top companies --}}

            <div class="hiring-companies-section fade-in-up">
                <h3 class="text-center hire-title">Top Companies Hiring AWS <br>Professionals</h3>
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


            {{-- pricing--}}

            <div class="container" style="margin-top: 80px">
                <div class="section-header text-center fade-in-up">
                    <h2>Invest In Your Developer Career</h2>
                    <p>Unlock high-demand developer roles with our expert-led AWS program.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Best Value
                    </div>

                    <div class="pricing-header">
                        <h3 style="color: black">Certified AWS Traning</h3>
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


            {{-- end --}}




        </section>


        {{-- curriculum --}}

        <section class="curriculum-roadmap">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Complete Curriculum Roadmap</h2>

                    <p>A complete journey from AWS fundamentals to advanced cloud deployment.</p>
                </div>



                <div class="main-container">
                    <!-- Left Side -->
                    <div class="left-section">


                        {{-- phase 1 --}}
                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip=" AWS Fundamentals" onclick="openPhase(this)">
                                <span class="arrow">▶</span>
                                Phase 1 AWS Fundamentals
                            </button>


                            {{-- first phase --}}
                            <div class="phase-modules">

                                {{-- module first --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-cubes"></i></div>
                                        <div class="roadmapp-title-area">

                                            <h3>Introduction to Cloud Computing</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li><i class="fa-regular fa-circle-check"></i>About the course</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Introduction - Cloud Computing and
                                                Virtualization</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Cloud Service & Deployment Models
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i>Mapping - Enterprise DC & AWS</li>
                                            <li><i class="fa-regular fa-circle-check"></i>AWS Virtualization, Xen</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Web Servers, Web Services, APIs
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i>SLA, RPO & RTO</li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 2 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-server"></i></div>
                                        <div class="roadmapp-title-area">

                                            <h3>Compute - EC2</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i>Pre-EC2: Virtual Machines, EC2
                                                definition</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Regions and Availability Zones
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i>AMI, Instance Types, Demo</li>
                                            <li><i class="fa-regular fa-circle-check"></i>vCPU, Root Device Volume, Key
                                                Pair, Demo</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Elastic IP, Instance Metadata,
                                                Public Key, Demo</li>
                                            <li><i class="fa-regular fa-circle-check"></i>AMI Copy, AMI Permissions, Demo
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i>ENI, Instance Tenancy, Dedicated
                                                Instance, and Host</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Pricing, Reserved and Spot
                                                Instances, Design Patterns</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Using Bootstrap scripts</li>
                                            <li><i class="fa-regular fa-circle-check"></i>EC2 Summary & Assignments</li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 3 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-hard-drive"></i></div>
                                        <div class="roadmapp-title-area">

                                            <h3> Storage - EBS</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li><i class="fa-regular fa-circle-check"></i>Pre-EBS - File System and Storage
                                                Layer Concepts</li>
                                            <li><i class="fa-regular fa-circle-check"></i>EBS concepts, Throughput & IOPS
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i>Volume Types - GP2, IO1, ST1, and
                                                SC1</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Demo - Volume Operations</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Snapshots & Copy operations</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Encryption, Pricing, EBS
                                                Optimization</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Design Patterns (RAID, DR)</li>
                                            <li><i class="fa-regular fa-circle-check"></i>Assignment 2: EBS Assignments</li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 4 --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-network-wired"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Network - VPC</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Basic Networking, Router, CIDR, IP address detail
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Subnets, Public & Private Subnets, Default VPC
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Firewalls in AWS VPC - Security Groups and NACLs
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Demo: 3-tier architecture with SG & NACLs
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Route Tables, NAT Gateway & NAT Instance
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                VPC Peering - Concepts & Demo
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                VPC Endpoints, VPN Connection, VPC Flow Logs
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Bastion Host, Multi-IP ENI
                                            </li>

                                        </ul>
                                    </div>
                                </div>


                                {{-- section 5 --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-scale-balanced"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Network - ELB</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Pre-ELB, Classic Load Balancer architecture
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                CLB Demo, Listeners, and Health Checks
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                NACLs in LB Architecture
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Application Load Balancer, Target Groups, Rules
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                SSL connections, Network Load Balancer
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                High Availability using Load Balancer - Demo
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Pricing and Design Patterns
                                            </li>

                                        </ul>
                                    </div>
                                </div>



                                {{-- end --}}

                            </div>
                        </div>

                        {{-- phase 1 --}}
                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip="Advanced AWS Services & Security"
                                onclick="openPhase(this)">
                                <span class="arrow">▶</span>
                                Phase 2 Advanced AWS Services & Security
                            </button>


                            {{-- second phase --}}
                            <div class="phase-modules">


                                {{-- section 7 --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-globe"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Network - Route53</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                How DNS works, A Name, CNAME, Alias, Latency
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Public/Private Hosted Zone, DNS Support
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Routing Policies: Simple, Failover, Latency, Geolocation
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                DNS Failover & Complex Routing Demo
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Route53 with ELB, Blue-Green Deployment
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 8 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-database"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Storage - S3</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Consistency Models & Storage Hierarchy
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Transfer Acceleration, Requestor Pays, Object Keys
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Storage Classes, Versioning, Lifecycle Mgmt
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Cross Region Replication & Metadata
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Static Website Hosting, VPC Endpoints
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Performance Optimization & Encryption
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 9 --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-folder-open"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Storage - EFS</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Shared File System Introduction
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                EFS Mount Targets & File Systems
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                EFS Sync, Mount Demo & Pricing
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 10 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-user-shield"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Security & Identity - IAM</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Authentication, Authorization, Users, Groups
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Amazon Resource Name (ARN) & Hierarchy
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                MFA, Root User, JSON Policies
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Resource-Based vs User-Based Policies
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                IAM Roles & Cross-Account Roles
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Identity Federation (Web ID & SAML)
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 11 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-terminal"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Command Line Interface</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                CLI concepts and setup
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Using users or roles with CLI - Demo
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Assignment 9: CLI Assignments
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 12 --}}


                                {{-- end --}}
                            </div>

                        </div>

                        {{-- phase 3 --}}

                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip="AWS Databases & Application Services"
                                onclick="openPhase(this)">
                                <span class="arrow">▶</span>
                                Phase 3 AWS Databases & Application Services
                            </button>


                            <div class="phase-modules">

                                {{-- section 13 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-database"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Database - DynamoDB</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                NoSQL Introduction & Requirements
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Table Components, Primary Key, GSI/LSI
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Consistency Model, Capacity Units (RCU/WCU)
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Partitions, Streams, Backup & Restore
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Replication using Global Tables
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 14 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-database"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Database - RDS</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                RDBMS Intro & DB Instances
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Subnet Groups, Multi-AZ deployment
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Maintenance, Upgrades, Backup & Restore
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Read Replicas, Option & Parameter Groups
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                RDS Aurora Cluster & Master User
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 15 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-bell"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Notification - SNS</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Subscriptions, SNS Topics - Demo
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Sending SMS messages
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Design Patterns and Pricing
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- end --}}

                            </div>
                        </div>

                        {{-- phase 4 --}}

                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip="AWS Monitoring & Management" onclick="openPhase(this)">
                                <span class="arrow">▶</span>
                                Phase 4 AWS Monitoring & Management
                            </button>


                            <div class="phase-modules">
                                {{-- section 16 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-chart-line"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Monitoring - CloudWatch</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Architecture, Metrics, Namespaces, Dimensions
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                CW Dashboards & Alarms Demo
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Logs Specialist: Send app logs to CloudWatch
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                CloudWatch Events & Design Patterns
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 17--}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-clipboard-check"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Auditing & Management</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                CloudTrail: Event History & Trails
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Trusted Advisor - Optimization Demo
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                AWS Config - Compliance Tracking
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- section 18 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-cloud-arrow-up"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Migration Service</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Migration Strategies: 6 R's, Landing Zone
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                SMS (Server Migration Service)
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                AWS Import/Export & Snowball
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                VM Import/Export
                                            </li>

                                        </ul>
                                    </div>
                                </div>
                                {{-- end --}}
                            </div>
                        </div>


                        {{-- phase 5 --}}


                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip="AWS Automation & Career Preparation"
                                onclick="openPhase(this)">
                                <span class="arrow">▶</span>
                                Phase 5 AWS Automation & Career Preparation
                            </button>


                            <div class="phase-modules">

                                {{-- section 19 --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-gears"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Automation - IaC</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                CloudFormation: Templates, Resources, Parameters
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                CF Demo: Launch EC2 & Deletion Policies
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Mappings, Functions, Pseudo Parameters
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                                {{-- section 20 --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-graduation-cap"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Final Preparation</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Certificate Preparations
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Mock Interviews & Resume Building
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Cloud Career Roadmap
                                            </li>

                                        </ul>
                                    </div>
                                </div>

                                {{-- end --}}

                                {{-- --}}

                            </div>

                            <script>
                                function openPhase(btn) {

                                    let modules = btn.nextElementSibling;
                                    let arrow = btn.querySelector(".arrow");


                                    if (modules.classList.contains("active")) {

                                        modules.classList.remove("active");
                                        arrow.innerHTML = "▶";

                                    }
                                    else {

                                        modules.classList.add("active");
                                        arrow.innerHTML = "▼";

                                    }

                                }
                            </script>

                        </div>

                        {{-- phase 6 --}}

                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip="Compute - Auto Scaling" onclick="openPhase(this)">
                                <span class="arrow">▶</span>
                                Phase 6 Compute - Auto Scaling
                            </button>


                            <div class="phase-modules">

                                {{-- section 6 --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon">
                                            <i class="fa-solid fa-arrows-up-down"></i>
                                        </div>

                                        <div class="roadmapp-title-area">
                                            <h3>Compute - Auto Scaling</h3>
                                        </div>

                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>

                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Vertical and Horizontal Scaling
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Launch Templates & Dynamic Scaling
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Simple vs Step Scaling Policies
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Cooldown Periods & Desired Capacity
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                Manual & Scheduled Scaling Demo
                                            </li>

                                            <li>
                                                <i class="fa-regular fa-circle-check"></i>
                                                LB and Auto Scaling Integration
                                            </li>

                                        </ul>
                                    </div>
                                </div>


                                {{-- end --}}

                                {{-- --}}

                            </div>

                            <script>
                                function openPhase(btn) {

                                    let modules = btn.nextElementSibling;
                                    let arrow = btn.querySelector(".arrow");


                                    if (modules.classList.contains("active")) {

                                        modules.classList.remove("active");
                                        arrow.innerHTML = "▶";

                                    }
                                    else {

                                        modules.classList.add("active");
                                        arrow.innerHTML = "▼";

                                    }

                                }
                            </script>

                        </div>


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

                                <div class="formm-group" style="color: black">
                                    <input type="text" placeholder="Name*" required>
                                </div>

                                <div class="formm-group" style="color: black">
                                    <input type="email" placeholder="Email*" required>
                                </div>

                                <div class="formm-group phone-input-group" style="color: black">
                                    <select class="country-code">
                                        <option value="IN">IN</option>
                                        <option value="US">US</option>
                                        <option value="UK">UK</option>
                                    </select>

                                    <span style="color: black">+91</span>

                                    <input type="tel" placeholder="Phone Number*" required style="color: black">
                                </div>

                                <div class="radio-group" style="color: black">
                                    <span>Inquiry for :</span>

                                    <div class="radio-items" style="color: black">
                                        <label class="radio-item">
                                            <input type="radio" name="inquiry_type" value="student" checked>
                                            Student
                                        </label>

                                        <label class="radio-item" style="color: black">
                                            <input type="radio" name="inquiry_type" value="professional">
                                            Professional
                                        </label>
                                    </div>
                                </div>

                                <div class="checkbox-group" style="color: black">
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

                        <script>
                            function toggleDropdown(button) {

                                let content = button.closest(".roadmapp-card")
                                    .querySelector(".dropdown-content");


                                content.classList.toggle("show");

                                button.classList.toggle("active");

                            }
                        </script>
                    </div>

        </section>

        {{-- end --}}


        <script>
            function toggleSection(button) {

                let currentContent = button.nextElementSibling;

                document.querySelectorAll(".section-content").forEach(content => {
                    if (content !== currentContent) {
                        content.classList.remove("active");
                    }
                });


                document.querySelectorAll(".section-btn").forEach(btn => {
                    if (btn !== button) {
                        btn.classList.remove("active");
                    }
                });


                currentContent.classList.toggle("active");
                button.classList.toggle("active");
            }
        </script>

        <div class="tech-stack-container fade-in-up" style="width:80%;margin-left:190px">
            <h3>Tools & Libraries Mastered</h3>
            <div class="tech-grid">
                <span class="tech-pill">Python</span>
                <span class="tech-pill">Django</span>
                <span class="tech-pill">PostgreSQL</span>
                <span class="tech-pill">HTML5/CSS3</span>
                <span class="tech-pill">JavaScript</span>
                <span class="tech-pill">REST APIs</span>
                <span class="tech-pill">Docker</span>
                <span class="tech-pill">AWS</span>
                <span class="tech-pill">Git/GitHub</span>
                <span class="tech-pill">Celery/Redis</span>
            </div>
        </div>
        </section>





        <!-- FAQ/Info Section -->
        {{-- <section class="aws-faq section-padding">
            <div class="container">
                <div class="faq-grid">
                    <div class="faq-item">
                        <h4>Who should seek this certification?</h4>
                        <p>All professionals who wish to learn about cloud computing, cloud automation, DevOps, and
                            developing SaaS-based goods and apps should take this course.</p>
                    </div>
                    <div class="faq-item">
                        <h4>Is AWS a good career choice?</h4>
                        <p>AWS provides a variety of options for users to expand their abilities, making it a suitable
                            choice for career advancement. Enroll today to build a career as an AWS professional.</p>
                    </div>
                    <div class="faq-item">
                        <h4>What programming languages does AWS use?</h4>
                        <p>Programming languages such as .NET, Java, and Python are available to AWS developers. Our course
                            covers these integrations.</p>
                    </div>
                </div>
            </div>
        </section> --}}

        <section class="faq-section" style="background-color: white">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Frequently Asked Questions</h2>
                    <p>Everything you need to know about the AWS.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item" style="background:white">
                        <div class="faq-question">
                            <h3>Who should seek this certification?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p style="color: black">All professionals who wish to learn about cloud computing, cloud
                                automation, DevOps, and
                                developing SaaS-based goods and apps should take this course.</p>
                        </div>
                    </div>

                    <div class="faq-item" style="background:white">
                        <div class="faq-question">
                            <h3>Is AWS a good career choice?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p style="color: black">AWS provides a variety of options for users to expand their abilities,
                                making it a suitable
                                choice for career advancement. Enroll today to build a career as an AWS professional.</p>
                        </div>
                    </div>

                    <div class="faq-item" style="background:white">
                        <div class="faq-question">
                            <h3>What programming languages does AWS use?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p style="color: black">Programming languages such as .NET, Java, and Python are available to
                                AWS developers. Our course
                                covers these integrations.</p>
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

        <div class="container" style="margin-top: 100px">
            <div class="stats-wrapper fade-in-up">
                <div class="stat-card">
                    <h2>$125k</h2>
                    <p>Average Annual Salary</p>
                </div>
                <div class="stat-card">
                    <h2>427+</h2>
                    <p>New job vacancies in India (Glassdoor)</p>
                </div>
                <div class="stat-card">
                    <h2>4.9/5</h2>
                    <p>Course Satisfaction Rating</p>
                </div>


            </div>
        </div>
        {{-- end --}}

        <!-- Final CTA -->
        <br><br><br>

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

        {{-- final cta --}}

        <section class="final-cta">
            <div class="container text-center fade-in-up">
                <span class="cta-label">LET'S SECURE THE FUTURE</span>
                <h2>Be future ready, start learning</h2>
                <a href="{{ route('enroll', ['course' => 'ceh-cyber-security']) }}"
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