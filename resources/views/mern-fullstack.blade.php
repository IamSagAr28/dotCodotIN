@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MERN Full Stack Web Development | Advanced Certification Training</title>
    <meta name="description"
        content="Master full-stack web development using MongoDB, Express, React, and Node.js with our comprehensive MERN Stack certification program in Bangalore.">
    <link rel="stylesheet" href="{{('css/style.css') }}">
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
        {{-- <section class="hero">
            <div class="hero-background ceh-hero-bg">
                <div class="circuit-pattern"></div>
                <div class="glow-effect"></div>
                <div class="ai-watermark">MERN</div>
            </div>

            <div class="container hero-content">
                <div class="badge fade-in">
                    <span>🚀 6 Months of Dedicated Learning</span>
                </div>

                <h1 class="fade-in-up">
                    Advanced Certification in <br>
                    <span class="highlight">MERN Stack Web Development</span>
                </h1>

                <p class="description fade-in-up delay-1">
                    Master full-stack web development using MongoDB, Express, React, and Node.js.
                    Build interactive, data-driven applications from UI to Database with our complete MERN stack
                    training.
                </p>

                <div class="cta-group fade-in-up delay-2">
                    <a href="{{ route('enroll', ['course' => 'mern-stack']) }}" class="btn btn-primary">Enroll Now <i
                            class="fa-solid fa-arrow-right"></i></a>
                    <a href="#" class="btn btn-secondary">Download Syllabus <i class="fa-solid fa-download"></i></a>
                </div>

                <div class="info-cards fade-in-up delay-3">
                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div class="info-text">
                            <h3>6 Months</h3>
                            <p>Dedicated Learning</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-solid fa-medal"></i>
                        </div>
                        <div class="info-text">
                            <h3>Certification</h3>
                            <p>Li-Mat Soft Solutions</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-solid fa-users"></i>
                        </div>
                        <div class="info-text">
                            <h3>ILT Format</h3>
                            <p>Instructor-Led Training</p>
                        </div>
                    </div>
                </div>
            </div>
        </section> --}}


<section class="hero python-hero">
    <div class="hero-background ceh-hero-bg">
        <div class="circuit-pattern"></div>
        <div class="glow-effect"></div>
        <div class="ai-watermark">MERN</div>
    </div>

    <div class="container hero-content">

        <!-- LEFT CONTENT -->
        <div class="hero-left">

            <!-- Top Badge -->
            <div class="badge fade-in" style="width: 500px">
                <span style="font-size: 18px;">
                    🚀 6 Months of Dedicated Learning
                </span>
            </div>

            <!-- Main Heading -->
        
<h1 class="fade-in-up" style="
    font-size:36px;
    line-height: 1.15;
    font-weight: 800;
    margin: 18px 0 20px;
    white-space: nowrap;
    margin-left:-40px;
">
    <span class="highlight">MERN Stack Web Development</span>
</h1>


            <!-- Description -->
            <p class="description fade-in-up delay-1" style="
                font-size: 20px;
                line-height: 1.7;
                max-width: 650px;
                margin-bottom: 25px;
                
            ">
                Master full-stack web development using MongoDB, Express, React,
                and Node.js. Build interactive, data-driven applications from
                UI to Database with our complete MERN Stack training.
            </p>
<br>
            <!-- Buttons -->
            <div class="cta-group fade-in-up delay-2">
                <a href="{{ route('enroll', ['course' => 'mern-fullstack']) }}"
                   class="btn btn-primary">
                    Enroll Now
                    <i class="fa-solid fa-arrow-right"></i>
                </a>

                <a href="#" class="btn btn-secondary">
                    Download Syllabus
                    <i class="fa-solid fa-download"></i>
                </a>
            </div>

            <!-- Small Info Cards -->
            <div class="info-cards fade-in-up delay-3" style="
                display: flex;
                gap: 12px;
                margin-top: 28px;
                flex-wrap: nowrap;
            ">

                <!-- Duration -->
                <div class="info-card" style="
                    padding: 12px 14px;
                    display: flex;
                    align-items: center;
                    gap: 9px;
                    min-width: 155px;
                ">
                    <div class="icon-box" style="font-size: 18px;">
                        <i class="fa-regular fa-clock"></i>
                    </div>

                    <div class="info-text">
                        <h3 style="
                            font-size: 14px;
                            margin: 0;
                            white-space: nowrap;
                        ">
                            30–45 Days
                        </h3>
                        <p style="
                            font-size: 11px;
                            margin: 2px 0 0;
                            white-space: nowrap;
                        ">
                            Dedicated Learning
                        </p>
                    </div>
                </div>

                <!-- Certification -->
                <div class="info-card" style="
                    padding: 12px 14px;
                    display: flex;
                    align-items: center;
                    gap: 9px;
                    min-width: 155px;
                ">
                    <div class="icon-box" style="font-size: 18px;">
                        <i class="fa-solid fa-medal"></i>
                    </div>

                    <div class="info-text">
                        <h3 style="
                            font-size: 14px;
                            margin: 0;
                            white-space: nowrap;
                        ">
                            Certification
                        </h3>
                        <p style="
                            font-size: 11px;
                            margin: 2px 0 0;
                            white-space: nowrap;
                        ">
                            Industry Recognized
                        </p>
                    </div>
                </div>

                <!-- Training -->
                <div class="info-card" style="
                    padding: 12px 14px;
                    display: flex;
                    align-items: center;
                    gap: 9px;
                    min-width: 155px;
                ">
                    <div class="icon-box" style="font-size: 18px;">
                        <i class="fa-solid fa-users"></i>
                    </div>

                    <div class="info-text">
                        <h3 style="
                            font-size: 14px;
                            margin: 0;
                            white-space: nowrap;
                        ">
                            ILT Format
                        </h3>
                        <p style="
                            font-size: 11px;
                            margin: 2px 0 0;
                            white-space: nowrap;
                        ">
                            Instructor-Led
                        </p>
                    </div>
                </div>

            </div>
        </div>


        <!-- RIGHT IMAGE -->
        <div class="hero-right fade-in-up delay-2" style="
            flex: 1;
            display: flex;
            justify-content: center;
            align-items: center;
          
        ">
        <div class="image"
                    style="border-radius: 50%;height: 470px;width:470px;margin-left:110px;">
                    <div class="ima">
                        <img src="{{ ('images/mernn.png') }}" alt="image">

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
                            <h4 class="stat-value">6 Months</h4>
                        </div>
                    </div>
                </div>

                <!-- Section Heading -->
                <div class="section-header text-center fade-in-up">
                    <h2>Master the Complete Toolchain</h2>
                    <p>Our curriculum is designed to transform you into a job-ready Full Stack Web Developer by
                        mastering core techniques spanning frontend, backend, databases, and deployment.
                    </p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-react"></i></div>
                        <h3>React.js</h3>
                        <p>Create dynamic and responsive single-page applications with reusable components, state
                            management, and React hooks.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-node-js"></i></div>
                        <h3>Node.js &amp; Express</h3>
                        <p>Build scalable, robust backend API services leveraging the non-blocking I/O of Node.js along
                            with the Express framework.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-database"></i></div>
                        <h3>MongoDB</h3>
                        <p>Learn NoSQL document-based database handling to provide a flexible and scalable data storage
                            solution for your apps.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-fire"></i></div>
                        <h3>Firebase 9</h3>
                        <p>Integrate Firebase for real-time databases, authentication and cloud storage within your MERN
                            applications seamlessly.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-aws"></i></div>
                        <h3>AWS Cloud Deployment</h3>
                        <p>Learn cloud deployment natively. Deploy Node.js on AWS EC2, manage databases and host your
                            full stack web application.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-diagram-project"></i></div>
                        <h3>Hands-on Labs</h3>
                        <p>Work on internship-grade projects and professional labs simulating authentic environments to
                            build a real-world portfolio.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="course-overview">
            <div class="container">
                <h2 class="text-center section-main-title">MERN Stack Overview</h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="https://images.unsplash.com/photo-1633356122544-f134324a6cee?auto=format&fit=crop&q=80&w=1000"
                            alt="MERN Stack Development" style="height: 560px">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Build Modern Web Apps with MERN</h3>
                        <p>MERN Stack is the world's fastest-growing tech stack. Master MongoDB, Express.js, React.js,
                            and Node.js to create dynamic, full-stack JavaScript applications with seamless
                            frontend-backend integration.</p>
                        <ul class="course-features">
                            <li><i class="fa-solid fa-check-circle"></i> MongoDB NoSQL Database</li>
                            <li><i class="fa-solid fa-check-circle"></i> Express.js Backend Framework</li>
                            <li><i class="fa-solid fa-check-circle"></i> React.js Frontend Library</li>
                            <li><i class="fa-solid fa-check-circle"></i> Node.js Runtime Environment</li>
                            <li><i class="fa-solid fa-check-circle"></i> Firebase & Redux Integration</li>
                            <li><i class="fa-solid fa-check-circle"></i> Real-World Capstone Projects</li>
                        </ul>

                    </div>
                </div>
            </div>
        </section>

        <section class="skills-covered" style="padding: 60px 0; background-color: #f8f9fa;">
            <style>
                .modern-skills-grid {
                    display: grid;
                    grid-template-columns: repeat(auto-fill, minmax(280px, 1fr));
                    gap: 20px;
                    margin-top: 40px;
                }

                .modern-skill-card {
                    background: #ffffff;
                    padding: 18px 25px;
                    border-radius: 12px;
                    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.04);
                    display: flex;
                    align-items: center;
                    gap: 15px;
                    transition: transform 0.3s ease, box-shadow 0.3s ease;
                    border-left: 4px solid var(--primary-color, #0d6efd);
                }

                .modern-skill-card:hover {
                    transform: translateY(-5px);
                    box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
                }

                .modern-skill-icon {
                    background: rgba(13, 110, 253, 0.1);
                    color: var(--primary-color, #0d6efd);
                    width: 40px;
                    height: 40px;
                    border-radius: 50%;
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    font-size: 1.1rem;
                    flex-shrink: 0;
                }

                .modern-skill-text {
                    font-size: 1rem;
                    font-weight: 500;
                    color: #333;
                    line-height: 1.4;
                }
            </style>
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 style="color: #2b2b2b;">Skills Covered - MERN</h2>
                    <p style="color: #6c757d; margin-top: 10px;">Master these essential technologies to become a
                        full-stack expert</p>
                </div>
                <div class="modern-skills-grid fade-in-up">
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Database operations</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Building end-to-end scalable applications</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Understanding database</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Understanding oops concept</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Understanding JavaScript and Bootstrap</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Building web applications</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Building Node.js and Express.js Application</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Connecting MongoDB to Node.js</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Working with Rest APIs</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Testing Node.js Application</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Working with Mongoose</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Deployment</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Socket Programming</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Creating App Using React</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Using JSX</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">React Event Handling</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">React Components</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Routing in React</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="prerequisites-career-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Prerequisites & Career Path</h2>
                    <p>Prerequisites: No prior MERN knowledge is necessary. Anyone who is interested in taking this
                        course can apply.</p>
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
                                <li><i class="fa-solid fa-check-circle"></i>Expert-Led Live Interactive Sessions.</li>
                                <li><i class="fa-solid fa-check-circle"></i>3 months of dedicated learning.</li>
                                <li><i class="fa-solid fa-check-circle"></i>Regular Assignments.</li>
                                <li><i class="fa-solid fa-check-circle"></i>Assessment (Quiz/Test).</li>
                                <li><i class="fa-solid fa-check-circle"></i>WhatsApp Support Groups.</li>
                                <li><i class="fa-solid fa-check-circle"></i>Class Recordings.</li>
                                <li><i class="fa-solid fa-check-circle"></i>Internship Grade projects and certification.
                                </li>
                            </ul>
                            <div style="margin-top:-10px; padding-top: 30px; text-align: center;">
                                <img src="{{('images/limat 2.jpeg') }}" alt="MERN Stack Training"
                                    style="width: 100%; border-radius: 10px; object-fit: cover; max-height: 250px; box-shadow: 0 4px 15px rgba(0,0,0,0.1);">
                            </div>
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
                                    <div class="career-icon"><i class="fa-solid fa-user-tie"></i></div><span>Full-stack
                                        Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-desktop"></i></div><span>Front-end
                                        Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-server"></i></div><span>Back-end
                                        Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-code"></i></div><span>Web
                                        Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-pen-nib"></i></div><span>Web
                                        Designer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-mobile-screen"></i></div><span>Mobile
                                        App Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-brands fa-node-js"></i></div><span>Express.JS
                                        Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-database"></i></div><span>MongoDB
                                        developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-brands fa-node"></i></div><span>Node.js
                                        Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-network-wired"></i></div><span>API
                                        Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-infinity"></i></div><span>DevOps
                                        Engineer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-sitemap"></i></div><span>Solutions
                                        Architect</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-brands fa-react"></i></div><span>React.js
                                        Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-people-arrows"></i></div>
                                    <span>React.js Consultant</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-layer-group"></i></div><span>MERN
                                        stack Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon"><i class="fa-solid fa-database"></i></div><span>Database
                                        Administrator</span>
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
                    <h2>Complete Curriculum Roadmap</h2>
                    <p>A structured journey covering all frameworks and methodologies to master MERN stack web
                        development.</p>
                </div>




                <div class="main-container">
                    <!-- Left Side -->
                    <div class="left-section">



                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip="Front-end
                                            Fundamentals" onclick="openPhase(this)">
                                <span class="arrow">▶</span>
                                Phase 1: Front-end
                                Fundamentals
                            </button>



                            <div class="phase-modules">

                                {{-- module first --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>HTML &amp; CSS Fundamentals</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> Getting Started with Basics</li>
                                            <li><i class="fa-regular fa-circle-check"></i> History of Web &amp;
                                                Client-Server
                                                Architecture</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Introduction to HTML &amp; HTML
                                                Structure
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Tags, Block vs Inline Elements
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Tables &amp; Forms</li>
                                            <li><i class="fa-regular fa-circle-check"></i> CSS Introduction &amp; Styling
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> CSS Units &amp; Box Model</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Flex &amp; Responsive Designs
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Media Queries &amp; Pseudo
                                                Elements</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Animation Properties</li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- second module --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>Bootstrap &amp; Git</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> Front-end Frameworks</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Bootstrap Grid System</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Bootstrap Components</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Major Project &amp; Assignment
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Introduction to Git</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Git Branches &amp; Workflow</li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- third module --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>JavaScript Fundamentals</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                            <button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> Intro &amp; History of JS (ECMA)
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Variables, Data Types &amp;
                                                Operators
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Loops, Arrays, Functions &amp;
                                                Objects
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Execution Context, Hoisting, Call
                                                Stack
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Scope, Closures &amp; JS Runtime
                                                Environment</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Arrow, IIFE, Pure/Impure
                                                Functions</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Higher Order Functions: Map,
                                                Reduce,
                                                Filter</li>
                                        </ul>
                                    </div>
                                </div>



                                {{--fourth module --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>Advanced JavaScript</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> OOP in JS: Object &amp;
                                                Constructor
                                                Function</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Prototype &amp; Destructuring
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> ES6 Classes, Encapsulation,
                                                Inheritance
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Built-In Classes, JSON, Shallow
                                                &amp;
                                                Deep Copy</li>
                                            <li><i class="fa-regular fa-circle-check"></i> DOM Manipulation &amp; API</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Event Listeners &amp; Event
                                                Propagation
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Mini-Project: Quiz Game</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Callback, Promises &amp; Async
                                                Await</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Modules: Import/Export</li>
                                            <li><i class="fa-regular fa-circle-check"></i> jQuery: Intro &amp; Event
                                                Handling</li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- fifth module --}}

                            </div>
                        </div>


                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip="Back-end with
                                            Node.js &amp; Express" onclick="openPhase(this)">
                                <span class="arrow">▶</span>
                                Phase 2: Back-end with
                                Node.js &amp; Express
                            </button>

                            <div class="phase-modules">
                                {{-- fifth module --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>Getting Started with Node.js</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> What is NodeJS &amp; How NodeJS
                                                Works
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Creating Server</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Module in NodeJS &amp; Types of
                                                Modules
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> File System &amp; Path Modules
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> npm, nvm, nodeman</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Nodemailer &amp; Events in NodeJS
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Testing APIs</li>
                                        </ul>
                                    </div>
                                </div>



                                {{-- sixth module --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>Express.js Framework</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> Understanding Express.js</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Understanding Middleware &amp;
                                                Types of
                                                Requests</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Model-View-Controller (MVC)</li>
                                            <li><i class="fa-regular fa-circle-check"></i> View Engines &amp; Creating
                                                Layouts</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Validation Middleware &amp;
                                                Express
                                                Validator</li>
                                            <li><i class="fa-regular fa-circle-check"></i> File Uploading, Sessions &amp;
                                                Cookies
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Understanding REST APIs</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Setting Up Routes &amp; Query
                                                Params</li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- seventh module --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>API Security &amp; Advanced Features</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> Basic Authentication &amp;
                                                Understanding
                                                JWT</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Using Swagger &amp; CORS</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Handling Errors &amp; Creating
                                                Loggers
                                                Middleware</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Custom Error Handling Middleware
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Socket Programming</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Setting Up Server Using socket.io
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Task Runners: Grunt &amp; Gulp
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- eight module --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>MongoDB &amp; Mongoose</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> Types of Databases &amp;
                                                Documents and
                                                Collections</li>
                                            <li><i class="fa-regular fa-circle-check"></i> CRUD in MongoDB</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Understanding Repository Patterns
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Hash Passwords &amp;
                                                Understanding Index
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> MongoDB Operators</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Understanding Mongoose &amp;
                                                Creating
                                                Schemas</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Validations in Mongoose</li>
                                            <li><i class="fa-regular fa-circle-check"></i> References and Relationships</li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                        </div>



                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip="React.js
                                            Front-end Development" onclick="openPhase(this)" style="margin-top: 50px">
                                <span class="arrow">▶</span>
                                Phase 3: React.js
                                Front-end Development
                            </button>


                            <div class="phase-modules">





                                {{-- nine module --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>Introduction to React</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> What is React? SPAs vs. MPAs</li>
                                            <li><i class="fa-regular fa-circle-check"></i> How React Works &amp; Creating
                                                First
                                                React Element</li>
                                            <li><i class="fa-regular fa-circle-check"></i> React Components &amp; Learning
                                                JSX</li>
                                            <li><i class="fa-regular fa-circle-check"></i> JSX Expressions &amp; Rendering
                                                Arrays
                                                and Objects</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Conditional Rendering</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Score-Keeper App</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Event Handling &amp; Forms in JSX
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Accessing Input Values</li>
                                        </ul>
                                    </div>
                                </div>
                                {{-- tenth module --}}
                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>React Components &amp; State</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> Create-React-App, CDNs &amp;
                                                Webpack</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Tools Installation &amp; Folder
                                                Structure
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Import/Export</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Class Based Components &amp;
                                                Movie-App
                                                Project</li>
                                            <li><i class="fa-regular fa-circle-check"></i> State in React &amp; Props</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Styling in React &amp; Styled
                                                Components
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Dynamic Styling &amp; CSS Modules
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- eleventh module --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>React Lifecycle &amp; Hooks</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> Component Lifecycle Methods</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Mounting Phase &amp; Side Effects
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Updating Phase &amp; Un-mounting
                                                Phase
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Error-handling</li>
                                            <li><i class="fa-regular fa-circle-check"></i> React Hooks: useEffect, useState
                                                and
                                                Others</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Firebase 9: Introduction &amp;
                                                Setup</li>
                                            <li><i class="fa-regular fa-circle-check"></i> CRUD with Firebase &amp; Querying
                                                Data
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                                {{-- twelve --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>React Router &amp; Redux</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> React Router v6 &amp; Routing
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Context API</li>
                                            <li><i class="fa-regular fa-circle-check"></i> What is Redux? Store, Action,
                                                Reducers
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Thunk Middleware</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Redux Toolkit</li>
                                        </ul>
                                    </div>
                                </div>


                            </div>
                        </div>



                        <div class="phase-box">

                            <button class="phase-btn" data-tooltip="Deployment
                                        &amp; Capstone Projects" onclick="openPhase(this)" style="margin-top:-80px;">
                                <span class="arrow">▶</span>
                                Phase 4: Deployment
                                &amp; Capstone Projects
                            </button>


                            <div class="phase-modules">



                                {{-- thirteen --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3> Deployment on AWS</h3>
                                        </div>
                                        <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> AES EC2</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Creating Databases</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Deploying NodeJS on AWS</li>
                                            <li><i class="fa-regular fa-circle-check"></i> PM2 &amp; Nginx for Production
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Socket Programming with socket.io
                                            </li>
                                        </ul>
                                    </div>
                                </div>

                                {{-- fourteen --}}

                                <div class="roadmapp-card fade-in-up">
                                    <div class="roadmapp-header">
                                        <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                        <div class="roadmapp-title-area">
                                            <h3>Build End-to-End Real-Life Projects</h3>
                                        </div>
                                        <button class="session-badge dropdown-btn" onclick="toggleDropdown(this)">
                                            <i class="fa-solid fa-chevron-down"></i>
                                        </button>
                                    </div>
                                    <div class="dropdown-content">
                                        <ul class="roadmapp-list">
                                            <li><i class="fa-regular fa-circle-check"></i> Database Operations</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Building End-to-End Scalable
                                                Applications
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Building Web Applications</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Building Node.js and Express.js
                                                Application</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Connecting MongoDB to Node.js
                                            </li>
                                            <li><i class="fa-regular fa-circle-check"></i> Working with REST APIs</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Testing Node.js Application</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Working with Mongoose</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Creating App Using React</li>
                                            <li><i class="fa-regular fa-circle-check"></i> Redux for State Management</li>
                                        </ul>
                                    </div>
                                </div>





                            </div>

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


                        {{-- after ninth --}}

                    </div>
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


                <script>
                    function toggleDropdown(button) {

                        let content = button.closest(".roadmapp-card")
                            .querySelector(".dropdown-content");


                        content.classList.toggle("show");

                        button.classList.toggle("active");

                    }
                </script>

                <!-- Tech Stack Section -->
                <div class="tech-stack-container fade-in-up">
                    <h3>Tools You'll Master</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">MongoDB</span>
                        <span class="tech-pill">Express.js</span>
                        <span class="tech-pill">React.js</span>
                        <span class="tech-pill">Node.js</span>
                        <span class="tech-pill">JavaScript</span>
                        <span class="tech-pill">Redux</span>
                        <span class="tech-pill">Firebase</span>
                        <span class="tech-pill">Bootstrap</span>
                        <span class="tech-pill">Git</span>
                        <span class="tech-pill">Mongoose</span>
                        <span class="tech-pill">REST APIs</span>
                        <span class="tech-pill">AWS</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-black">Why Learn MERN Stack Web Development?</h2>
                    <p class="text-black">MERN Stack is the world's fastest-growing tech stack, handling both
                        frontend and backend of web applications using a single language — JavaScript.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-code"></i></div>
                        <h3>Unified JavaScript Stack</h3>
                        <p style="color:rgb(34, 32, 32)">MERN is entirely JavaScript-based, simplifying development across
                            both frontend and backend —
                            making fullstack processes efficient and productive.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-rocket"></i></div>
                        <h3>Quick Coding Time</h3>
                        <p style="color:rgb(34, 32, 32)">The MERN stack offers one of the fastest coding times for most
                            applications. Once you
                            understand it, you can quickly construct a simple application.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-database"></i></div>
                        <h3>NoSQL Based</h3>
                        <p style="color:rgb(34, 32, 32)">MongoDB, the most well-known NoSQL-based database, is one of the
                            essential parts of the MERN
                            stack, giving it a clear advantage over relational stacks.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <h3>Numerous Integrations</h3>
                        <p style="color:rgb(34, 32, 32)">The MERN stack integrates with multiple third-party libraries,
                            providing solid solutions for
                            every complex problem you encounter in development.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <h3>High Industry Demand</h3>
                        <p style="color:rgb(34, 32, 32)">MERN Stack Developers in India earn an average monthly salary of
                            ₹4,59,986. It is employed by
                            Infosys, TCS, Accenture, Google and Amazon.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-users-gear"></i></div>
                        <h3>Strong Ecosystem</h3>
                        <p style="color:rgb(34, 32, 32)">The MERN stack has one of the strongest developer ecosystems
                            available. Excellent
                            documentation and vast community support ensures quick learning.</p>
                    </div>
                </div>

                <div class="outcomes-banner fade-in-up">
                    <div class="outcomes-header">
                        <h2>Full Stack Program Outcomes</h2>
                        <p>By the end of this course, you'll be able to:</p>
                    </div>
                    <div class="outcomes-list">
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Gain proficiency in React.js, encompassing components, JSX, state management, and
                                lifecycle methods.</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Build robust REST APIs with Express.js and interact with them using tools like
                                Postman.</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Integrate MongoDB, a NoSQL database, into your Node.js applications.</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Deploy Node.js applications using PM2 and Nginx for production-ready solutions on
                                AWS.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="hiring-companies-section fade-in-up">
            <h3 class="text-center hire-title">Top Companies Hiring MERN<br> Stack Developers </h3>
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
                    <p>Unlock high-demand developer roles with our expert-led MERN Stack program.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Best Value
                    </div>

                    <div class="pricing-header">
                        <h3>Certified MERN Stack Professional</h3>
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

        <section class="trust-stats">
            <div class="container">
                <div class="stats-wrapper fade-in-up">
                    <div class="stat-card">
                        <h2>₹ 4.6L+</h2>
                        <p>Average Starting Salary Rate</p>
                    </div>
                    <div class="stat-card">
                        <h2>400K+</h2>
                        <p>Global Job Vacancies</p>
                    </div>
                    <div class="stat-card">
                        <h2>4.9/5</h2>
                        <p>Course Satisfaction Rating</p>
                    </div>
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

        {{-- end --}}

        <section class="faq-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Frequently Asked Questions</h2>
                    <p>Everything you need to know about the MERN Full Stack Development program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Is the MERN Stack course worth it?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Absolutely. The MERN stack is the world's fastest-growing tech stack. Learning it is an
                                excellent approach to getting ready for work as a Full Stack Developer or JavaScript
                                Developer — two highly sought-after career paths.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What are the prerequisites for this course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>No prior MERN knowledge is necessary. Anyone interested in this course can apply. The
                                course starts from fundamentals including HTML, CSS, and JavaScript, building up to
                                full-stack development.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Will I get hands-on experience with real project tools?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, you will work on assignments and real-world projects to apply your skills in genuine
                                development circumstances. You'll also work on internship-grade projects and earn an
                                intern certificate upon completion.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Do you provide certification?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, upon completion you'll receive a MERN Development Intern Certificate from LI-MAT
                                Soft Solutions, demonstrating your mastery of building dynamic and responsive web
                                applications.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What support do you provide during the course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>You'll get expert-led live interactive sessions, regular assignments, assessments,
                                dedicated WhatsApp support groups, class recordings, and continuous code review feedback
                                to ensure a well-supported learning journey.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Who should enrol in this training program?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>This course is well-suited for individuals new to web development, UI/UX developers
                                seeking to build dynamic interfaces, web developers looking to expand in front-end and
                                back-end technologies, software developers wanting to incorporate React, and freshers
                                looking to become full stack experts.</p>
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
                <span class="cta-label">START YOUR DEVELOPMENT JOURNEY</span>
                <h2>Be future ready, start learning</h2>
                <a href="{{ route('enroll', ['course' => 'mern-fullstack']) }}"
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