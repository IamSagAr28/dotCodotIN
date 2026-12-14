@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Full Stack Java Development | Advanced Certification Training</title>
    <meta name="description"
        content="Master Full Stack Java Development. Learn Core Java, Spring Boot, Microservices, and Angular. Expert-led Java Full Stack course in Bangalore.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/java-modern.css') }}">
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
        <section class="java-modern-hero">
            <!-- Background Layer -->
            <div class="java-dynamic-bg"></div>
            <div class="java-gradient-overlay"></div>
            <div class="java-hero-circuit" style="opacity: 0.2"></div>

            <div class="container java-hero-container">
                <!-- Left: Content -->
                <div class="java-hero-content">
                    <div class="java-tagline">2026 Batch: 100% Practical Training</div>

                    <h1 class="java-hero-title" style="margin-left: -90px;font-size:47px;">
                        Full Stack <span style="color: red">Java Program</span> <br>
                       
                    </h1>
                    <h3 style="margin-left: -18px"> Full Stack Java Program Certification Training</h3>
                    <p class="java-description" style="margin-left: -18px">
                        Master the complete Java ecosystem from Core Java to Spring Boot Microservices and Angular.
                        Build high-performance, enterprise-grade applications with 60+ hours of expert-led live coding.
                    </p>

                    <div class="java-hero-ctas">
                        <a href="{{ route('enroll', ['course' => 'full-stack-java']) }}" class="btn btn-primary">
                            Enroll Now <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/918799488096" class="btn-java-sec">
                            Free Demo Class
                        </a>
                    </div>
                </div>

                <!-- Right: Visual -->
                <div class="java-hero-visuals">
                    <div class="java-visual-wrapper">
                        <!-- Glow Effect -->
                        <div class="java-hero-glow"></div>

                        <!-- Main Hero Image -->
                        <div class="java-main-img-container">
                            <div class="java-main-img-inner">
                                <img src="{{('images/java.jpeg') }}" alt="Java Full Stack Development"
                                    onerror="this.src='https://images.unsplash.com/photo-1517694712202-14dd9538aa97?q=80&w=1500&auto=format&fit=crop'" >
                            </div>
                        </div>

                        <!-- Floating Tech Cards -->
                        <div class="java-floating-card java-card-1"  style="margin-top:-60px;margin-left:-20px">
                            <div class="icon-box-float"><i class="fa-brands fa-java"></i></div>
                            <div class="text-float">
                                <h5>Spring Boot</h5>
                                <p>Microservices</p>
                            </div>
                        </div>

                        <div class="java-floating-card java-card-2" style="margin-bottom:-80px;margin-left:40px">
                            <div class="icon-box-float"><i class="fa-brands fa-angular"></i></div>
                            <div class="text-float">
                                <h5>Angular</h5>
                                <p>Frontend Pro</p>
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
                    <h2>Master the Art of Full Stack Development</h2>
                    <p>Our curriculum is designed to transform you into a job-ready Java Developer by mastering
                        the entire software development lifecycle, from database design to frontend integration.</p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-code"></i></div>
                        <h3>OOPS & Core Java</h3>
                        <p>Master encapsulation, inheritance, polymorphism, and abstraction with real-world enterprise
                            examples.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-server"></i></div>
                        <h3>Spring Boot & Microservices</h3>
                        <p>Build robust, scalable backend architectures using the most popular Java framework in the
                            industry.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h3>Front-end Mastery</h3>
                        <p>Create dynamic, responsive user interfaces with Angular, fully integrated with your Java
                            backends.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-database"></i></div>
                        <h3>Database Design</h3>
                        <p>Learn to model and manage complex data using MySQL and modern ORM tools like Hibernate.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-gears"></i></div>
                        <h3>DevOps & CI/CD</h3>
                        <p>Automate your workflow with Git, Maven, and CI/CD pipelines for seamless production
                            deployment.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-diagram-project"></i></div>
                        <h3>Technical Capstone</h3>
                        <p>Build an end-to-end full stack application to showcase your skills in a professional
                            portfolio.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="course-overview">
            <div class="container">
                <h2 class="text-center section-main-title">LI-MAT Soft Solutions Full Stack Java
                    <span>Course Description</span>
                </h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="{{('images/lsession1.jpeg') }}" alt="Full Stack Java Development Training" style="height:430px">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <p>With the help of this Java full stack development course, you will learn the fundamentals of
                            front-end, middleware, and back-end Java web developer technologies.</p>

                        <div class="who-attend-mt-4">
                            <h4>Who should attend this training in Full Stack Java?</h4>
                            <ul class="course-features">
                                <li><i class="fa-solid fa-check-circle"></i> Students and Freshers</li>
                                <li><i class="fa-solid fa-check-circle"></i> Graduates and IT Professionals</li>
                                <li><i class="fa-solid fa-check-circle"></i> Aspiring Java Developers</li>
                                <li><i class="fa-solid fa-check-circle"></i> Software Programmers</li>
                                <li><i class="fa-solid fa-check-circle"></i> Database Administrators</li>
                                <li><i class="fa-solid fa-check-circle"></i> Web Designers</li>
                            </ul>
                        </div>
                        {{-- <a href="#curriculum-roadmap" class="btn btn-primary mt-3">Explore Full Curriculum</a> --}}
                    </div>
                </div>
            </div>
        </section>

        <!-- Prerequisites, Takeaways & Career Section -->
        <section class="takeaways-careers-section" style="background-color: #f8f9fc;">
            <div class="container">
                <div class="takeaways-careers-layout">
                    <!-- Prerequisites - Spans Full Width Top -->
                    <div class="prerequisites-box fade-in-up">
                        <h3><i class="fa-solid fa-graduation-cap"></i> Prerequisites</h3>
                        <p>Anyone interested in the Full Stack Java Development domain may register. It is helpful to
                            have a basic understanding of computers, programming logic, and problem-solving, but no
                            prior extensive coding experience is strictly required as we cover fundamentals from the
                            ground up.</p>
                    </div>

                    <!-- Left Column: Key Takeaways -->
                    <div class="takeaways-panel fade-in-up">
                        <h3>Key Takeaways</h3>
                        <ul class="custom-feature-list">
                            <li><i class="fa-solid fa-circle-check"></i> Expert-Led Live Interactive Sessions.</li>
                            <li><i class="fa-solid fa-circle-check"></i> 90+ hours of dedicated learning.</li>
                            <li><i class="fa-solid fa-circle-check"></i> Regular Assignments.</li>
                            <li><i class="fa-solid fa-circle-check"></i> Assessment (Quiz/Test).</li>
                            <li><i class="fa-solid fa-circle-check"></i> WhatsApp Support Groups.</li>
                            <li><i class="fa-solid fa-circle-check"></i> Class Recordings.</li>
                            <li><i class="fa-solid fa-circle-check"></i> Internship Grade projects and certification.
                            </li>
                        </ul>
                    </div>

                    <!-- Right Column: Career Opportunities -->
                    <div class="career-panel fade-in-up delay-1">
                        <h3>Career Opportunities</h3>
                        <div class="career-grid">
                            <div class="career-item">Full Stack Java Developer</div>
                            <div class="career-item">Java Developer</div>
                            <div class="career-item">Frontend Developer</div>
                            <div class="career-item">UI Developer</div>
                            <div class="career-item">Web Application Developer</div>
                            <div class="career-item">Software Engineer</div>
                            <div class="career-item">Backend Developer</div>
                            <div class="career-item">Software Tester</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="curriculum-roadmap">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Complete Curriculum Roadmap</h2>
                    <p>A structured journey from foundational Java to advanced enterprise architecture and deployment.
                    </p>
                </div>

                 <div class="main-container">

                    <!-- Left Side -->
                    <div class="left-section">

                        {{-- module first --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-brands fa-java"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>Foundations of Java Programming</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Java Introduction</li>
                                <li><i class="fa-regular fa-circle-check"></i> Data Types & Programming constructs</li>
                                <li><i class="fa-regular fa-circle-check"></i> Classes, Objects & Methods</li>
                                <li><i class="fa-regular fa-circle-check"></i> OOPS Properties - Abstraction,
                                    Encapsulation, Polymorphism, Inheritance</li>
                                <li><i class="fa-regular fa-circle-check"></i> Constructors</li>
                            </ul>
                            </div>
                        </div>

                        {{-- second module --}}

                      <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-layer-group"></i></div>
                                <div class="roadmapp-title-area">
                                
                                    <h3>Core Java I</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Interfaces</li>
                                <li><i class="fa-regular fa-circle-check"></i> Annotations</li>
                                <li><i class="fa-regular fa-circle-check"></i> Collections Framework</li>
                                <li><i class="fa-regular fa-circle-check"></i> Generics</li>
                                <li><i class="fa-regular fa-circle-check"></i> Exception Handling</li>
                            </ul>
                            </div>
                        </div>
                        {{-- third module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-code"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>Core Java II</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Multithreading and Concurrency</li>
                                <li><i class="fa-regular fa-circle-check"></i> File IO</li>
                                <li><i class="fa-regular fa-circle-check"></i> Lambda Expressions, Functional Interfaces
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Streams API, Date & Time API</li>
                            </ul>
                            </div>
                        </div>


                        {{--fourth module --}}

                         <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-brands fa-js"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>HTML, CSS and JavaScript</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Basic Structure of an HTML Page</li>
                                <li><i class="fa-regular fa-circle-check"></i> Various Tags and Attributes</li>
                                <li><i class="fa-regular fa-circle-check"></i> Inline and Block Elements</li>
                                <li><i class="fa-regular fa-circle-check"></i> Forms</li>
                                <li><i class="fa-regular fa-circle-check"></i> Intro to CSS</li>
                                <li><i class="fa-regular fa-circle-check"></i> CSS Properties and their syntaxes</li>
                                <li><i class="fa-regular fa-circle-check"></i> Various Selectors in CSS and their
                                    preference orders</li>
                                <li><i class="fa-regular fa-circle-check"></i> Inline, Internal, and External Styling
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Box Model</li>
                                <li><i class="fa-regular fa-circle-check"></i> Programming Constructs</li>
                                <li><i class="fa-regular fa-circle-check"></i> Primitives & Datatypes Variables</li>
                                <li><i class="fa-regular fa-circle-check"></i> Built-in methods logical and or operators
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Boolean logic</li>
                                <li><i class="fa-regular fa-circle-check"></i> Logical operators</li>
                                <li><i class="fa-regular fa-circle-check"></i> Conditionals Loops - While & For</li>
                                <li><i class="fa-regular fa-circle-check"></i> Data Types in JavaScript</li>
                                <li><i class="fa-regular fa-circle-check"></i> Functions</li>
                                <li><i class="fa-regular fa-circle-check"></i> IIFEs</li>
                                <li><i class="fa-regular fa-circle-check"></i> Arrays (Including Array Methods and Array
                                    Iteration)</li>
                                <li><i class="fa-regular fa-circle-check"></i> Objects</li>
                                <li><i class="fa-regular fa-circle-check"></i> Literals, Difference between Arrays &
                                    Objects</li>
                                <li><i class="fa-regular fa-circle-check"></i> Nested Arrays & Objects</li>
                                <li><i class="fa-regular fa-circle-check"></i> JSON</li>
                                <li><i class="fa-regular fa-circle-check"></i> Method augmentation</li>
                                <li><i class="fa-regular fa-circle-check"></i> Scoping</li>
                                <li><i class="fa-regular fa-circle-check"></i> Hoisting(Variable and Function)</li>
                                <li><i class="fa-regular fa-circle-check"></i> Closures</li>
                                <li><i class="fa-regular fa-circle-check"></i> Constructors</li>
                                <li><i class="fa-regular fa-circle-check"></i> Asynchronous JavaScript</li>
                                <li><i class="fa-regular fa-circle-check"></i> Performing Ajax calls – GET and POST (XML
                                    HTTP Request object, its properties, methods, and events)</li>
                                <li><i class="fa-regular fa-circle-check"></i> ES6 Concepts (let and const), differences
                                    with var</li>
                                <li><i class="fa-regular fa-circle-check"></i> Template strings</li>
                                <li><i class="fa-regular fa-circle-check"></i> Default arguments for functions</li>
                                <li><i class="fa-regular fa-circle-check"></i> Arrow functions – syntax and semantics
                                    (context of arrow function calls)</li>
                                <li><i class="fa-regular fa-circle-check"></i> Array and object destructuring</li>
                                <li><i class="fa-regular fa-circle-check"></i> Rest operator – within arguments list,
                                    when destructuring arrays and objects</li>
                                <li><i class="fa-regular fa-circle-check"></i> Spread operator – when passing arguments
                                    as array items, creating copies of objects and arrays</li>
                                <li><i class="fa-regular fa-circle-check"></i> Classes and inheritance</li>
                                <li><i class="fa-regular fa-circle-check"></i> Iterables, for..of</li>
                                <li><i class="fa-regular fa-circle-check"></i> Map, Set</li>
                                <li><i class="fa-regular fa-circle-check"></i> Iterators and Generators</li>
                                <li><i class="fa-regular fa-circle-check"></i> Promises</li>
                                <li><i class="fa-regular fa-circle-check"></i> Fetch API for Ajax calls</li>
                                <li><i class="fa-regular fa-circle-check"></i> async..await</li>
                            </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-database"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>Databases - MySQL</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> SQL</li>
                                <li><i class="fa-regular fa-circle-check"></i> DDL, DML, and DQL</li>
                                <li><i class="fa-regular fa-circle-check"></i> Normalization</li>
                                <li><i class="fa-regular fa-circle-check"></i> Joins</li>
                                <li><i class="fa-regular fa-circle-check"></i> SubQuery</li>
                                <li><i class="fa-regular fa-circle-check"></i> Query optimization using Indexes</li>
                                <li><i class="fa-regular fa-circle-check"></i> JDBC</li>
                                <li><i class="fa-regular fa-circle-check"></i> Intro to NoSQL Databases</li>
                            </ul>
                            </div>
                        </div>

                        {{-- sixth module --}}

                         <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-compass-drafting"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>Design and Architecture</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Clean Code and Best Practices</li>
                                <li><i class="fa-regular fa-circle-check"></i> Object Oriented Design</li>
                                <li><i class="fa-regular fa-circle-check"></i> Java Design Patterns</li>
                            </ul>
                            </div>
                        </div>

                        {{-- seventh module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-server"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>Web Dev Frameworks - I</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Intro to Web dev</li>
                                <li><i class="fa-regular fa-circle-check"></i> nTier architecture</li>
                                <li><i class="fa-regular fa-circle-check"></i> Client & Server</li>
                                <li><i class="fa-regular fa-circle-check"></i> Tomcat overview</li>
                                <li><i class="fa-regular fa-circle-check"></i> Transport protocol</li>
                                <li><i class="fa-regular fa-circle-check"></i> Servlets & JSP</li>
                            </ul>
                            </div>
                        </div>

                        {{-- eight module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-leaf"></i></div>
                                <div class="roadmapp-title-area">
                                   
                                    <h3>Web Dev Frameworks - II</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Spring Framework Overview</li>
                                <li><i class="fa-regular fa-circle-check"></i> IOC, DI</li>
                                <li><i class="fa-regular fa-circle-check"></i> Spring MVC</li>
                                <li><i class="fa-regular fa-circle-check"></i> Spring JDBC, Spring ORM</li>
                            </ul>
                            </div>
                        </div>

                        {{-- nine module --}}
                          <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-leaf"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>Web Dev Frameworks - III</h3>
                                </div>
                                 <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Spring AOP</li>
                                <li><i class="fa-regular fa-circle-check"></i> Spring Boot</li>
                                <li><i class="fa-regular fa-circle-check"></i> Spring Important Annotations (revision +
                                    overview)</li>
                                <li><i class="fa-regular fa-circle-check"></i> Consuming REST API / Rest Services
                                    Interaction</li>
                                <li><i class="fa-regular fa-circle-check"></i> Spring Security (JWT?)</li>
                            </ul>
                            </div>
                        </div>

                        {{-- tenth module --}}
                               <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-brands fa-jenkins"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>DevOps</h3>
                                </div>
                                 <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Maven</li>
                                <li><i class="fa-regular fa-circle-check"></i> Build Tools</li>
                                <li><i class="fa-regular fa-circle-check"></i> POM.xml</li>
                                <li><i class="fa-regular fa-circle-check"></i> Dependency Management</li>
                                <li><i class="fa-regular fa-circle-check"></i> MVN commands</li>
                                <li><i class="fa-regular fa-circle-check"></i> DevOps</li>
                                <li><i class="fa-regular fa-circle-check"></i> What is DevOps</li>
                                <li><i class="fa-regular fa-circle-check"></i> DevOps vs Agile</li>
                                <li><i class="fa-regular fa-circle-check"></i> Git and GitHub</li>
                                <li><i class="fa-regular fa-circle-check"></i> DevOps Life cycle</li>
                                <li><i class="fa-regular fa-circle-check"></i> What is CI /CD pipeline</li>
                                <li><i class="fa-regular fa-circle-check"></i> Code Build, Code Deploy, Code Commit,
                                    Code Pipeline</li>
                            </ul>
                            </div>
                        </div>
                        {{-- eleven module --}}
                          <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-cubes"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>Microservices + Unit Testing</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Monolithic Architecture</li>
                                <li><i class="fa-regular fa-circle-check"></i> S O A</li>
                                <li><i class="fa-regular fa-circle-check"></i> Quality Requirements of a web application
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Monolithic Architecture limitations</li>
                                <li><i class="fa-regular fa-circle-check"></i> What is Microservices Architecture</li>
                                <li><i class="fa-regular fa-circle-check"></i> Creating simple Micro-services</li>
                                <li><i class="fa-regular fa-circle-check"></i> JUnit</li>
                                <li><i class="fa-regular fa-circle-check"></i> Mockito</li>
                                <li><i class="fa-regular fa-circle-check"></i> Spring Boot application testing using
                                    Mockito</li>
                            </ul>
                            </div>
                        </div>
                        
                        {{-- twelth module --}}

                       <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-brands fa-angular"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>TypeScript & Angular Fundamentals</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Declaring Variables</li>
                                <li><i class="fa-regular fa-circle-check"></i> Type & Type Assertions</li>
                                <li><i class="fa-regular fa-circle-check"></i> Interfaces</li>
                                <li><i class="fa-regular fa-circle-check"></i> Classes, Objects & Constructors</li>
                                <li><i class="fa-regular fa-circle-check"></i> Access Modifiers, Modules</li>
                                <li><i class="fa-regular fa-circle-check"></i> Angular Overview</li>
                                <li><i class="fa-regular fa-circle-check"></i> Components</li>
                            </ul>
                            </div>
                        </div>

                        {{-- thireteen module --}}
                              <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-brands fa-angular"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>Advanced Angular</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> Data Binding</li>
                                <li><i class="fa-regular fa-circle-check"></i> Building Components</li>
                                <li><i class="fa-regular fa-circle-check"></i> Directives</li>
                                <li><i class="fa-regular fa-circle-check"></i> Template Driven Forms</li>
                                <li><i class="fa-regular fa-circle-check"></i> Reactive Forms</li>
                                <li><i class="fa-regular fa-circle-check"></i> Consuming REST API</li>
                                <li><i class="fa-regular fa-circle-check"></i> Navigation and Routing</li>
                                <li><i class="fa-regular fa-circle-check"></i> Authorization and Authentication</li>
                            </ul>
                            </div>
                        </div>

                        {{-- fourteen module --}}
                          <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-diagram-project"></i></div>
                                <div class="roadmapp-title-area">
                                    
                                    <h3>Capstone Project</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                            <ul class="roadmapp-list highlight-list-v2">
                                <li><i class="fa-regular fa-circle-check"></i> This can be a group project, where a team
                                    works on an application (Agile way) from scratch and submit it by the end of the
                                    last week.</li>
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
                    <h3>Technology Stack You'll Master</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">Fundamental of Programming</span>
                        <span class="tech-pill">Core Java (Detailed)</span>
                        <span class="tech-pill">JDBC</span>
                        <span class="tech-pill">JEE(Servlets, JSP)</span>
                        <span class="tech-pill">Spring Core</span>
                        <span class="tech-pill">Spring Boot</span>
                        <span class="tech-pill">Spring REST</span>
                        <span class="tech-pill">SOA</span>
                        <span class="tech-pill">Git and GitHub</span>
                        <span class="tech-pill">HTML and CSS</span>
                        <span class="tech-pill">JavaScript</span>
                        <span class="tech-pill">MAVEN</span>
                        <span class="tech-pill">CI/CD Pipelines</span>
                        <span class="tech-pill">DevOps</span>
                        <span class="tech-pill">React JS</span>
                        <span class="tech-pill">Angular</span>
                        <span class="tech-pill">SQL-MYSQL</span>
                        <span class="tech-pill">NoSQL</span>
                    </div>
                </div>
            </div>
        </section>

        <!-- Appealing Info Section -->
        <section class="appealing-info-section">
            <div class="container">
                <div class="appealing-grid">
                    <!-- Column 1 -->
                    <div class="faq-item fade-in-up">
                        <div class="faq-question">
                            <h3>Why do you like our Java Full Stack Course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Java is an effective object-oriented, general-purpose programming language. Whether for
                                the web or a mobile platform, it is frequently utilized to create cutting-edge
                                applications. Some of the biggest software firms in the world are fond of it since it is
                                simple to understand, implement, build, and debug. You can gain the abilities you need
                                from this training course to become a skilled Java professional and land high-paying
                                employment at prestigious MNCs. Being a Java developer has the added benefit of allowing
                                you to work on the Hadoop framework or mobile development.</p>
                        </div>
                    </div>

                    <!-- Column 2 -->
                    <div class="faq-item fade-in-up delay-1">
                        <div class="faq-question">
                            <h3>Why should I study the Spring Framework?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>The most well-liked open-source Java application framework is called Spring. Most
                                currently used frameworks, like Struts or Hibernate, handle one layer or a portion of
                                the building of an application. While Struts handles the MVC model, Hibernate makes
                                interacting with databases simple. But Spring Framework unifies all the widely used
                                framework strategies (like Struts and Hibernate) into a single package. Aspect Oriented
                                Programming, Dependency Injection, and support for unit testing are all provided by
                                Spring. As a result, the developer has more time to focus on the core business logic
                                rather than non-application code. The rapid application development made possible by
                                Spring boosts developer output.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <!-- Limat Gallery Section -->
        <section class="limat-gallery-section">
            <div class="container text-center">
                <div class="limat-gallery-header fade-in-up">
                    <span class="trending-label"><i class="fa-solid fa-images"></i> Snapshot</span>
                    <h2>LI-MAT Gallery</h2>
                    <div class="section-divider mx-auto"></div>
                </div>

                <div class="gallery-slider-wrapper fade-in-up">
                    <button class="slider-nav prev" id="galleryPrev"><i class="fa-solid fa-chevron-left"></i></button>
                    <div class="limat-gallery-slider" id="gallerySlider">
                        <div class="limat-gallery-img-box">
                            <img src="{{('images/limat 3 (1).jpeg') }}" alt="Limat Soft Solutions Excellence 1">
                        </div>
                        <div class="limat-gallery-img-box">
                            <img src="{{('images/limat 3 (2).jpeg') }}" alt="Limat Soft Solutions Excellence 2">
                        </div>
                        <div class="limat-gallery-img-box">
                            <img src="{{('images/limat 2.jpeg') }}" alt="Limat Academy Session 1">
                        </div>
                        <div class="limat-gallery-img-box">
                            <img src="{{('images/limat 3 (4).jpeg') }}" alt="Limat Academy Session 2">
                        </div>
                        <div class="limat-gallery-img-box">
                            <img src="{{('images/Limat 1.jpg') }}" alt="Limat Academy Session 2">
                        </div>
                        <div class="limat-gallery-img-box">
                            <img src="{{('images/limat 3 (2).jpeg') }}" alt="Limat Academy Session 2">
                        </div>
                    </div>
                    <button class="slider-nav next" id="galleryNext"><i class="fa-solid fa-chevron-right"></i></button>
                </div>

                <div class="gallery-cta fade-in-up">
                    <a href="#" class="btn btn-secondary">View More <i class="fa-solid fa-arrow-right"></i></a>
                </div>
            </div>
        </section>

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-dark">Why Choose This Program</h2>
                    <p class="text-muted">Join the elite ranks of Full Stack Developers with a curriculum that
                        balances
                        backend strength with frontend flexibility.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3>High Demand Roles</h3>
                        <p style="color:rgb(42, 41, 41)">Prepare for roles like Full Stack Java Developer, Backend Engineer, and Software Architect in
                            top MNCs.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h3>Zero to Hero</h3>
                        <p style="color:rgb(42, 41, 41)">Start from the basics of programming and advance to building complex, scalable architectures.
                        </p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-users-gear"></i></div>
                        <h3>Personal Mentorship</h3>
                        <p style="color:rgb(42, 41, 41)">Benefit from WhatsApp support groups and expert-led live interactive sessions for continuous
                            guidance.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-microchip"></i></div>
                        <h3>Industry Standard</h3>
                        <p style="color:rgb(42, 41, 41)">Curriculum aligned with current industry requirements, focusing on Spring Boot and
                            Microservices.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-award"></i></div>
                        <h3>Global Certification</h3>
                        <p style="color:rgb(42, 41, 41)">Earn a recognized certification that validates your expertise in Java Full Stack development.
                        </p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <h3>Placement Focus</h3>
                        <p style="color:rgb(42, 41, 41)">Comprehensive support through resume building and mock interviews to secure competitive
                            developer roles.</p>
                    </div>
                </div>

                <div class="outcomes-banner fade-in-up">
                    <div class="outcomes-header">
                        <h2>Learning Outcomes Guaranteed</h2>
                        <p>By the end of this course, you'll be able to:</p>
                    </div>
                    <div class="outcomes-list">
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Develop end-to-end scalable web applications using Java</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Master Microservices architecture and REST fulfillment</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Integrate complex databases using MySQL and Hibernate</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Build dynamic frontends with Angular or React</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="hiring-companies-section fade-in-up">
            <h3 class="text-center hire-title">Top Companies Hiring Full Stack <br>Java Developers</h3>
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
                    <h2>Invest In Your Future</h2>
                    <p>Unlock high-paying software engineering roles with industry-leading Java training.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Industry Choice
                    </div>

                    <div class="pricing-header">
                        <h3>Complete Full Stack Java Package</h3>
                        <div class="price"> Rs.31,000<small> +GST</small></div>
                        <p class="payment-note">Includes 60+ Hours ILT + Internship Project</p>
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> 60+ Hours of Expert-Led Live Training</li>
                        <li><i class="fa-solid fa-circle-check"></i> Core Java & OOPS fundamentals included</li>
                        <li><i class="fa-solid fa-circle-check"></i> Frontend integration (Angular/React)</li>
                        <li><i class="fa-solid fa-circle-check"></i> Spring Boot & Microservices development</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime access to class recordings</li>
                        <li><i class="fa-solid fa-circle-check"></i> Industry-recognized certification</li>
                        <li><i class="fa-solid fa-circle-check"></i> Dedicated WhatsApp support group</li>
                        <li><i class="fa-solid fa-circle-check"></i> Resume building & Interview support</li>
                        <li><i class="fa-solid fa-circle-check"></i> Internship Grade Capstone Project</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'fullstack-java']) }}" class="btn btn-pricing">Enroll Now - Secure Your Future</a>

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
                        <h2>Rs. 8L - 15L</h2>
                        <p>Average Annual Salary</p>
                    </div>
                    <div class="stat-card">
                        <h2>850K+</h2>
                        <p>Projected New Jobs (2025)</p>
                    </div>
                    <div class="stat-card">
                        <h2>4.9/5</h2>
                        <p>Course Satisfaction</p>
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
                    <p>Everything you need to know about the Full Stack Java program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Do I need prior coding experience to enroll?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>No, prior coding experience is optional. We explore the fundamentals of Java programming
                                from scratch in the introductory modules of the course.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What job roles can I apply for after completion?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>You will be qualified for roles like Full Stack Java Developer, Backend Developer, Java
                                Programmer,
                                Software Engineer, and Web Application Developer.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Will I get hands-on experience with real projects?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Absolutely. You will build an end-to-end full stack application, integrating a Spring
                                Boot
                                backend with an Angular frontend and a robust database.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Is the certification recognized in the industry?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, our certification is industry-aligned and validates your expertise in Full Stack
                                Java Development, helping you stand out in the competitive job market.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What support do you provide during the course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>We provide live interactive sessions, a dedicated WhatsApp support group for 24/7 help,
                                and lifetime access to all session recordings.</p>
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
                <span class="cta-label">LET'S ENROLL NOW</span>
                <h2>Be future ready, start learning</h2>
                <a href="{{ route('enroll', ['course' => 'fullstack-java']) }}" class="btn btn-primary btn-large cta-enroll-btn">Enroll Now</a>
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
