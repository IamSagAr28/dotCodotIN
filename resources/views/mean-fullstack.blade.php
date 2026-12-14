@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MEAN Full Stack Web Development | Advanced Certification Training</title>
    <meta name="description"
        content="Master full-stack web development using MongoDB, Express, Angular, and Node.js with our comprehensive MEAN Stack certification program in Bangalore.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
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
        <section class="hero">
            <div class="hero-background ceh-hero-bg">
                <div class="circuit-pattern"></div>
                <div class="glow-effect"></div>
                <div class="ai-watermark">MEAN</div>
            </div>

            <div class="container hero-content">
                <div class="badge fade-in">
                    <span>🚀 6 Months of Dedicated Learning</span>
                </div>

                <h1 class="fade-in-up">
                    Advanced Certification in <br>
                    <span class="highlight">MEAN Stack Web Development</span>
                </h1>

                <p class="description fade-in-up delay-1">
                    Master full-stack web development using MongoDB, Express, Angular, and Node.js.
                    Build end-to-end robust applications from UI to Database with our complete MEAN stack training.
                </p>

                <div class="cta-group fade-in-up delay-2">
                    <a href="{{ route('enroll', ['course' => 'mean-fullstack']) }}" class="btn btn-primary">Enroll Now <i class="fa-solid fa-arrow-right"></i></a>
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
                        mastering the core techniques spanning frontend, backend, databases, and continuous integration.
                    </p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-angular"></i></div>
                        <h3>Angular</h3>
                        <p>Create dynamic and responsive single-page applications (SPAs) providing seamless interactions
                            and rich UI.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-node-js"></i></div>
                        <h3>Node.js & Express</h3>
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
                        <div class="feature-icon"><i class="fa-brands fa-docker"></i></div>
                        <h3>Docker & Integration</h3>
                        <p>Master container deployment. Seamlessly package, deploy and manage scaling applications using
                            Docker Swarm.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-aws"></i></div>
                        <h3>AWS Cloud Services</h3>
                        <p>Learn cloud deployment natively. Manage EC2, S3, IAM to securely host your full stack web
                            application.</p>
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
                <h2 class="text-center section-main-title">MEAN Stack Overview</h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="https://images.unsplash.com/photo-1593720213428-28a5b9e94613?auto=format&fit=crop&q=80&w=1000"
                            alt="MEAN Stack Development" style="height:570px">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Master Full Stack JavaScript Development</h3>
                        <p>MEAN Stack combines MongoDB, Express.js, Angular, and Node.js to create powerful web
                            applications. Learn to build scalable, real-time applications using a single language -
                            JavaScript - across the entire stack.</p>
                        <ul class="course-features">
                            <li><i class="fa-solid fa-check-circle"></i> MongoDB NoSQL Database</li>
                            <li><i class="fa-solid fa-check-circle"></i> Express.js Backend Framework</li>
                            <li><i class="fa-solid fa-check-circle"></i> Angular Frontend Framework</li>
                            <li><i class="fa-solid fa-check-circle"></i> Node.js Runtime Environment</li>
                            <li><i class="fa-solid fa-check-circle"></i> AWS Cloud Deployment</li>
                            <li><i class="fa-solid fa-check-circle"></i> Real-World Capstone Projects</li>
                        </ul>
                        {{-- <a href="#curriculum" class="btn btn-primary">View Curriculum</a> --}}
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
                    <h2 style="color: #2b2b2b;">Skills Covered - MEAN</h2>
                    <p style="color: #6c757d; margin-top: 10px;">Master these essential technologies to become a
                        full-stack expert</p>
                </div>
                <div class="modern-skills-grid fade-in-up">
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Agile project planning and development</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Version control with Git and GitHub</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">HTML and CSS fundamentals</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">JavaScript programming concepts</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Bootstrap for responsive web design</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">JSON server for creating a backend</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Angular application development</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Angular components, directives, and pipes</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Routing and navigation in Angular</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Forms handling and validation in Angular</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Jasmine for unit testing in Angular</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Progressive Web App (PWA) development</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Node.js and Express.js for backend development</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Asynchronous programming with Node.js</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">MongoDB for NoSQL database management</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">SQL fundamentals and database operations</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Mocha for unit testing in Node.js</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Docker for containerization</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Jenkins for continuous integration</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">AWS cloud services and deployment</div>
                    </div>
                    <div class="modern-skill-card">
                        <div class="modern-skill-icon"><i class="fa-solid fa-check"></i></div>
                        <div class="modern-skill-text">Full-stack development with MEAN</div>
                    </div>
                </div>
            </div>
        </section>

        <section class="prerequisites-career-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Prerequisites & Career Path</h2>
                    <p>Prerequisites: No prior MEAN Stack knowledge is necessary. Enthusiastic candidates from any
                        domain can apply.</p>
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
                                <li><i class="fa-solid fa-check-circle"></i>6 months of dedicated learning.</li>
                                <li><i class="fa-solid fa-check-circle"></i>Regular Assignments.</li>
                                <li><i class="fa-solid fa-check-circle"></i>Assessment (Quiz/Test).</li>
                                <li><i class="fa-solid fa-check-circle"></i>WhatsApp Support Groups.</li>
                                <li><i class="fa-solid fa-check-circle"></i>Class Recordings.</li>
                                <li><i class="fa-solid fa-check-circle"></i>Internship Grade projects and certification.
                                </li>
                            </ul>
                            <div style="margin-top: auto;margin-top:30px; text-align: center;">
                                <img src="https://images.unsplash.com/photo-1593720213428-28a5b9e94613?auto=format&fit=crop&q=80&w=400"
                                    alt="MEAN Stack Training"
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
                                <a href="{{ route('enroll', ['course' => 'mean-stack']) }}" class="btn-dm-main">
                                    Enroll Now <i class="fa-solid fa-arrow-right"></i>
                                </a>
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
                                    <div class="career-icon"><i class="fa-solid fa-wand-magic-sparkles"></i></div>
                                    <span>UI/UX Engineer</span>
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
                                    <div class="career-icon"><i class="fa-brands fa-angular"></i></div><span>Angular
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
                    <p>A structured journey covering all frameworks and methodologies to master MEAN stack web
                        development.</p>
                </div>

               <div class="main-container">
                    <!-- Left Side -->
                    <div class="left-section">

                        

                            <div class="phase-box">

                                <button class="phase-btn" data-tooltip="Building a strong MEAN foundation"
                                    onclick="openPhase(this)">
                                    <span class="arrow">▶</span>
                                    Phase 1 Building a strong MEAN foundation
                                </button>



                                <div class="phase-modules">

                                    {{-- module first --}}

                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Planning projects with Agile</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to Agile</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Scrum Roles</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Scrum Practices</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Scrum Estimation</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Scrum Planning</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Q&A with Knowledge Checks (5)
                                                </li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{-- second module --}}

                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Version Control with Git</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Working with Git</li>
                                                <li><i class="fa-regular fa-circle-check"></i> GitHub as a SCM tool</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create and Clone a GitHub
                                                    Repository</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Fork, Push, and Pull in Git
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create a Pull Request in Git
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Push file to GitHub
                                                    Repository
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Branching in Git</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create a Branch in Git</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Switching Branches in Git
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Merging Branches in Git</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Check the status of a file
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Q&A with Knowledge Checks (5)
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Lesson-End Project</li>
                                            </ul>
                                        </div>
                                    </div>
                                    {{-- third module --}}


                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3> HTML/CSS</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Links, lists, and images</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Tables and forms</li>
                                                <li><i class="fa-regular fa-circle-check"></i> ID, classes, header, and
                                                    footer
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> CSS foundation</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Selectors</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Text, colours, and forms
                                                    styling
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Links and positioning</li>
                                                <li><i class="fa-regular fa-circle-check"></i> CSS Units</li>
                                                <li><i class="fa-regular fa-circle-check"></i> CSS Box Model</li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{--fourth module --}}

                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Javascript</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Javascript Introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> JavaScript basics</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Form Validation</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Primitives and Objects</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Functions and Prototyping
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Working with functions</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Functions and Prototyping
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> IIFEs, callbacks, and
                                                    closures
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> IIFEs and functions</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Maps and Classes</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Promises and Async</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Ajax Calls</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Webpack and Modern JavaScript
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Babel</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Working with Babel</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Canvas</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Q&A with Knowledge Checks (5)
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Section-end project</li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{-- fifth module --}}
                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Bootstrap</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Starter Template Guide</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Import Bootstrap into your
                                                    application
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Browsers and Devices
                                                    Compatibility</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Bootstrap: Themes</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Bootstrap: Alerts</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Implement Alerts</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Bootstrap: Cards, Tables, and
                                                    Lists</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Develop a static webpage</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Bootstrap: Accordion and
                                                    Carousel
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Implement a Slideshow to a
                                                    Static
                                                    Webpage
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Bootstrap: Forms and Form
                                                    Validations
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Bootstrap: Modal Components
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Implement a Modal to a Static
                                                    Web
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Bootstrap: Nav and Navbar
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Implement Navbars to a Static
                                                    Web
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Bootstrap: Pagination and
                                                    Progress</li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>


                            <div class="phase-box">

                                <button class="phase-btn" data-tooltip="Develop Rich Frontend with Angular"
                                    onclick="openPhase(this)">
                                    <span class="arrow">▶</span>
                                    Phase 2 Develop Rich Frontend with Angular
                                </button>



                                <div class="phase-modules">
                                    {{-- sixth module --}}


                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>JSON server</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> JSON Server</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create a JSON server File
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> HTML elements</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create HTML Elements for JSON
                                                    Server
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Set up a JSON DB</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Performing GET, POST, PUT,
                                                    and DELETE
                                                    in
                                                    JSON DB</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Fetching Data</li>
                                            </ul>
                                        </div>
                                    </div>


                                    {{-- seventh module --}}

                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Working with Angular Application</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to Angular</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Angular Components</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Creating an Angular Project
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Data Binding and Event
                                                    Handling Scope
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Animations</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create an Angular Application
                                                    using
                                                    Animations</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Angular Expressions
                                                    Directives</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Pipes</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Nesting Components</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Component Level interactions
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Forms</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Validations</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Angular Route</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Navigation</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Angular Route and Navigation
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Services and dependency</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Services and Injectables</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Routing Mechanisms</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Authentication with JWT and
                                                    Security
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> REST API Calls</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Deploying an Angular
                                                    application on
                                                    server</li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{-- eight module --}}

                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Jasmine</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Installation and testing</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Testing a Basic Application
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Testing an application</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Testing Source code and using
                                                    Various
                                                    Functions</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Jasmine Features</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Use Matchers, Spies, Checks
                                                    in
                                                    Jasmine
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Jasmine Hooks</li>
                                                <li><i class="fa-regular fa-circle-check"></i> A Simple Hook Demo</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Asynchronous specs</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Debugging Jasmine Tests</li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{-- nine module --}}

                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Create your first Progressive Web App with Angular</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Set up PWA</li>
                                                <li><i class="fa-regular fa-circle-check"></i> PWA - Deep dive</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Application to Home Screen
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Creating a Responsive App
                                                    Design</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Design a Responsive App</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Angular Application Shell
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Notification Management</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Service Worker</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Dynamic Data</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Working with Offline Page
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>

                            </div>



                            <div class="phase-box">

                                <button class="phase-btn" data-tooltip="Complete MEAN backend with NodeJS and MongoDB"
                                    onclick="openPhase(this)" style="margin-top: 50px">
                                    <span class="arrow">▶</span>
                                    Phase 3 Complete MEAN backend with NodeJS and MongoDB
                                </button>


                                <div class="phase-modules">





                                    {{-- tenth module --}}
                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>NodeJS</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Installing and creating an app
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Node server</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Requests and Responses</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Asynchronous Node.js- part 1</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Asynchronous Node.js- part 2</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Export and Require</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Events and Event Emitter</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Functions and arrays</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Node.js: HTTP</li>
                                                <li><i class="fa-regular fa-circle-check"></i> TCP/IP and routing</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Node.js: App deployment</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Node Package Manager</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Install Node Package Manager</li>
                                                <li><i class="fa-regular fa-circle-check"></i> File System commands</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Events</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Debugging Node JS Application:
                                                    Assisted
                                                    Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Debugging with Visual Studio</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Database connectivity</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Database connectivity commands:
                                                    Assisted
                                                    Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Template Engines</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Multiprocessing in Node.js</li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{-- eleven module --}}
                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>ExpressJS</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Installation of ExpressJS along
                                                    with
                                                    Hello world program</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Working with Express.js</li>
                                                <li><i class="fa-regular fa-circle-check"></i> ExpressJS frameworks</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Configuration</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Types of Middleware</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Request Handlers</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Response methods</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Error Handling</li>
                                                <li><i class="fa-regular fa-circle-check"></i> CRUD operations</li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{-- twelth module --}}
                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>SQL</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to SQL</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Demo: Creating Databases and
                                                    Tables:
                                                    Assisted Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Filtering, Consolidating, and
                                                    grouping
                                                    data</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Logical Operators: Assisted
                                                    Practice
                                                    SQL
                                                    Commands</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Demo: Insert, Update, and Delete
                                                    Records
                                                    from Table: Assisted Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Demo: Using Select Statement with
                                                    various
                                                    clauses: Assisted Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Demo: Working with SubQueries:
                                                    Assisted
                                                    Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> SQL Joins</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Demo: Joins on Tables: Assisted
                                                    Practice
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Demo: Working with Related
                                                    tables:
                                                    Assisted Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> SQL Scripts</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Triggers and cursors</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Creating Triggers and cursors
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Built-in Functions- part 1</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Built-in Functions- part 2</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Working with various built in SQL
                                                    functions: Assisted Practice</li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{-- thirteen --}}

                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>MongoDB</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to MongoDB</li>
                                                <li><i class="fa-regular fa-circle-check"></i> JSON and BSON structure</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Databases, Collections &
                                                    Documents
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to NoSQL database
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> MongoDB as Document Database</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Document Store</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Schemas</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Shell and server in MongoDB</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Scaling and Replicating</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Managing memory</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Relationships in MongoDB</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create and insert</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Update Operation</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Update operation commands</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Delete Operation</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Operations in MongoDB</li>
                                            </ul>
                                        </div>
                                    </div>

                                </div>
                            </div>



                            <div class="phase-box">

                                <button class="phase-btn" data-tooltip="Integrate and Deploy your MEAN app on Cloud"
                                    onclick="openPhase(this)"style="margin-top:-80px;">
                                    <span class="arrow">▶</span>
                                    Phase 4 Integrate and Deploy your MEAN app on Cloud
                                </button>


                                <div class="phase-modules">


                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Mocha</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>

                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to Mocha</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Hello world unit test with
                                                    Mocha:
                                                    Assisted Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Mocha Overview</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Testing a Promise: Assisted
                                                    Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Detect multiple calls to
                                                    done(): Assisted
                                                    Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Assertion Libraries: Assisted
                                                    Practice
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Asynchronous and Synchronous
                                                    Code:
                                                    Assisted Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Arrow Functions: Assisted
                                                    Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Hooks: Assisted Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Dynamically generating tests:
                                                    Assisted
                                                    Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Timeouts: Assisted Practice
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Command-line Usage</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Plugins, Fixtures,
                                                    Interfaces, and
                                                    Reporters in Mocha</li>
                                                <li><i class="fa-regular fa-circle-check"></i> BDD, TDD, Exports, QUnit and
                                                    Require-style interfaces: Assisted Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Configuring Mocha</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Testing Mocha and test
                                                    duration: Assisted
                                                    Practice</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Running Mocha in Browser:
                                                    Assisted
                                                    Practice</li>
                                            </ul>
                                        </div>
                                    </div>
                                    {{-- fourteen --}}


                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Docker</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Docker Overview</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Docker Image: Build a
                                                    customer docker
                                                    image</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to Docker Hub
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Push an image to Docker Hub
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to Docker Swarm
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Container a Deployment Using
                                                    Docker Swarm
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Container Scaling with Docker
                                                    Swarm</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Distribute your app across a
                                                    cluster</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Deploy your app to production
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Setting up Jenkins pipeline
                                                    with Docker
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to Docker
                                                    Compose</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Docker CE</li>
                                            </ul>
                                        </div>
                                    </div>


                                    {{-- fifteen --}}


                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>Jenkins</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Introduction to Jenkins</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Jenkins Overview</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Creating the First Jenkins
                                                    Job</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Jenkins Plugins</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create and deploy a Maven
                                                    project on
                                                    Tomcat</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Build Jobs and Jenkins
                                                    Security</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Creating a basic Jenkins
                                                    pipeline</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Creating a basic build job to
                                                    clone a git
                                                    and display the contents</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Jenkins Metrics to Improve
                                                    Quality</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Managing and Monitoring
                                                    Jenkins</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Managing Plugins on Jenkins
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Managing Users on Jenkins
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Automated and Continuous
                                                    Deployment</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Deployment of an App as per
                                                    Jenkins
                                                    project</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Deployment of an app with
                                                    Jenkins
                                                    pipeline</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Jenkins Integration with
                                                    GitHub</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Jenkins Pipeline</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Pipeline code project</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Enable Jenkins Pipeline
                                                    Plugin</li>
                                            </ul>
                                        </div>
                                    </div>

                                    {{-- sixteen --}}

                                    <div class="roadmapp-card fade-in-up">
                                        <div class="roadmapp-header">
                                            <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                            <div class="roadmapp-title-area">
                                                <h3>AWS</h3>
                                            </div>
                                            <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                                <i class="fa-solid fa-chevron-down"></i>
                                            </button>
                                        </div>
                                        <div class="dropdown-content">
                                            <ul class="roadmapp-list">
                                                <li><i class="fa-regular fa-circle-check"></i> Cloud Introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Sign up for AWS</li>
                                                <li><i class="fa-regular fa-circle-check"></i> EC2 Introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Instance Types of EC2</li>
                                                <li><i class="fa-regular fa-circle-check"></i> EC2 Pricing</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Launch and connect to an EC2
                                                    Linux
                                                    instance</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Change the volume size of the
                                                    instance
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Placement Groups</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Launch instances in a
                                                    placement group
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Security Groups</li>
                                                <li><i class="fa-regular fa-circle-check"></i> VPC</li>
                                                <li><i class="fa-regular fa-circle-check"></i> EBS</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create an EBS volume</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Attaching an Amazon EBS
                                                    Volume to an
                                                    Instance</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Format and Mount an EBS
                                                    volume</li>
                                                <li><i class="fa-regular fa-circle-check"></i> EBS snapshots</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create EBS snapshot</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Initialize a volume restored
                                                    from a
                                                    snapshot on Linux</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Auto Scaling</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Create and deploy a load
                                                    balancer</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Auto Scaling with launch
                                                    templates</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Amazon S3 introduction</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Amazon S3 bucket</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Bucket Restrictions and
                                                    Limitations</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Delete an S3 bucket</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Empty an S3 Bucket</li>
                                                <li><i class="fa-regular fa-circle-check"></i> S3 objects</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Object key and metadata</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Storage classes</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Set the storage class of an
                                                    object</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Operations on Objects</li>
                                                <li><i class="fa-regular fa-circle-check"></i> EFS</li>
                                                <li><i class="fa-regular fa-circle-check"></i> IAM</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Creating an IAM user</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Creating an IAM role</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Creating an IAM group</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Understanding policies and
                                                    permissions
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Web hosting</li>
                                                <li><i class="fa-regular fa-circle-check"></i> Deploying your application
                                                </li>
                                                <li><i class="fa-regular fa-circle-check"></i> Session end project</li>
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
            <!-- Right Side -->


               

                <!-- Tech Stack Section -->
                <div class="tech-stack-container fade-in-up">
                    <h3>Tools You'll Master</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">MongoDB</span>
                        <span class="tech-pill">Express.js</span>
                        <span class="tech-pill">Angular</span>
                        <span class="tech-pill">Node.js</span>
                        <span class="tech-pill">JavaScript</span>
                        <span class="tech-pill">TypeScript</span>
                        <span class="tech-pill">Bootstrap</span>
                        <span class="tech-pill">Git</span>
                        <span class="tech-pill">Docker</span>
                        <span class="tech-pill">Jenkins</span>
                        <span class="tech-pill">AWS</span>
                    </div>
                </div>
                </div>
            </div>
        </section>

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-black">Why Learn MEAN Stack Web Development?</h2>
                    <p class="text-black ">MEAN Stack is a comprehensive web development toolkit handling both the
                        frontend and backend of web applications smoothly via JavaScript.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-code"></i></div>
                        <h3>Unified Language Stack</h3>
                        <p style="color:rgb(82, 77, 77)">MEAN revolves around a single language, JavaScript, simplifying development and making full
                            stack processes efficient and productive.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-rocket"></i></div>
                        <h3>Open-Source & Agile</h3>
                        <p style="color:rgb(82, 77, 77)">Entirely open-source with widespread adoption, making prototyping extremely fast and
                            supportive for deploying minimum viable products.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-brain"></i></div>
                        <h3>Simplicity with TypeScript</h3>
                        <p style="color:rgb(82, 77, 77)">Angular, a key component, leverages TypeScript which strictly enhances code quality,
                            readability, and maintainability.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <h3>Robust MVC Architecture</h3>
                        <p style="color:rgb(82, 77, 77)">MEAN employs MVC architecture reliably, separating concerns gracefully and providing
                            organized integration capabilities.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <h3>High Industry Demand</h3>
                        <p style="color:rgb(82, 77, 77)">Skills highly sought after across eCommerce, Health IT, Finance, leveraging scalable Node.js
                            I/O and Angular frameworks.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-users-gear"></i></div>
                        <h3>Backed by Tech Giants</h3>
                        <p style="color:rgb(82, 77, 77)">Supported heavily (Google backs Angular), guaranteeing long-term viability, efficiency, and
                            continuous tech ecosystem upgrades.</p>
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
                            <span>Develop rich frontend architectures with components, routes & forms.</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Build robust REST APIs using Node.js and Express Middleware.</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Manipulate and model complex business data via MongoDB NoSQL natively.</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Containerize, Test, and Deploy to AWS using CI/CD pipelines natively.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="hiring-companies-section fade-in-up">
            <h3 class="text-center hire-title">Top Companies Hiring MEAN Stack Developers in 2026</h3>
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
                    <h2>Invest In Your Developer Career</h2>
                    <p>Unlock high-demand developer roles with our expert-led MEAN Stack program.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Best Value
                    </div>

                    <div class="pricing-header">
                        <h3>Certified MEAN Stack Professional</h3>
                        <div class="price">₹ 24,999 * Full Program</div>
                        <p class="payment-note">Includes 6 Months ILT + Assessments + Capstone</p>
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> 6 Months of Expert-Led Live Training</li>
                        <li><i class="fa-solid fa-circle-check"></i> Assignments & Projects based execution</li>
                        <li><i class="fa-solid fa-circle-check"></i> Capstone Internship-grade Project integration</li>
                        <li><i class="fa-solid fa-circle-check"></i> Mastering modern UI/UX Web Toolkits</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime access to class recordings</li>
                        <li><i class="fa-solid fa-circle-check"></i> Certified Industry Recognition Credential</li>
                        <li><i class="fa-solid fa-circle-check"></i> Dedicated WhatsApp support group</li>
                        <li><i class="fa-solid fa-circle-check"></i> Placement guidance & interview support</li>
                        <li><i class="fa-solid fa-circle-check"></i> Continuous Code review feedback</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'mean-fullstack']) }}" class="btn btn-pricing">Enroll Now - Secure the Future</a>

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
                            <img src="{{('images/python.png') }}" alt="Python for Data Science Course">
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
                    <p>Everything you need to know about the MEAN Full Stack Development program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Is the MEAN Stack course worth it?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Absolutely. Master both frontend and backend of web applications natively within a
                                JavaScript ecosystem, giving you comprehensive credibility sought directly by startups
                                and enterprise tech alike to quickly execute robust architecture.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What are the prerequisites for this course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>There are no stern prior programming criteria to join. It starts right from Agile and Git
                                basics, building up to Javascript. Passion and basic aptitude are required.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Will I get hands-on experience with real project tools?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, our program mandates real-world applications covering UI/UX building, backend data
                                piping, MongoDB clustering, testing with Mocha/Jasmine, and AWS Docker deployments
                                precisely mapping real tech enterprise systems.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Do you provide certification?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, upon successful completion of the curriculum and capstone tasks, you will receive a
                                MEAN Developer Intern Certificate from Li-Mat Soft Solutions, validating your technical
                                proficiency explicitly.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What support do you provide during the course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>You’ll gain engaging live interactive sessions, constant post-session evaluation loops,
                                dedicated WhatsApp support, and a repository of class recording materials to ensure a
                                consistently supported transition into development.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="final-cta">
            <div class="container text-center fade-in-up">
                <span class="cta-label">START YOUR DEVELOPMENT JOURNEY</span>
                <h2>Be future ready, start learning</h2>
                <a href="{{ route('enroll', ['course' => 'mean-fullstack']) }}" class="btn btn-primary btn-large cta-enroll-btn">Enroll Now</a>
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
