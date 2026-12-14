@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Core Java Programming | Advanced Certification Training</title>
    <meta name="description"
        content="Master the foundation of enterprise computing. Advanced Certification in Core Java Programming in Bangalore.">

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
        <section class="hero">
            <div class="hero-background ml-hero-bg">
                <div class="circuit-pattern"></div>
                <div class="glow-effect"></div>
                <!-- Changed watermark to JAVA -->
                <div class="ai-watermark">JAVA</div>
            </div>

            <div class="container hero-content">
                <div class="badge fade-in">
                    <span>Object-Oriented Principles & Real-world Applications</span>
                </div>

                <h1 class="fade-in-up">
                    Advanced Certification in <br>
                    <span class="highlight">Core Java Programming</span>
                </h1>

                <p class="description fade-in-up delay-1">
                    Master the foundation of enterprise computing. Gain expertise in Java syntax, OOP concepts,
                    Collections Framework, Multithreading, and Modern Java 8+ Features.
                </p>

                <div class="cta-group fade-in-up delay-2">
                    <a href="{{ route('enroll', ['course' => 'core-java']) }}" class="btn btn-primary">Enroll Now <i
                            class="fa-solid fa-arrow-right"></i></a>
                    <a href="#" class="btn btn-secondary">Download Syllabus <i class="fa-solid fa-download"></i></a>
                </div>

                <div class="info-cards fade-in-up delay-3">
                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div class="info-text">
                            <h3>30-45 Days</h3>
                            <p>Dedicated learning</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-solid fa-medal"></i>
                        </div>
                        <div class="info-text">
                            <h3>Certification</h3>
                            <p>Industry Recognized</p>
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
                            <h4 class="stat-value">Live Interactive Learning</h4>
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
                            <h4 class="stat-value">30-45 Days</h4>
                        </div>
                    </div>
                </div>

                <!-- Section Heading -->
                <div class="section-header text-center fade-in-up">
                    <h2>Build Enterprise Foundations</h2>
                    <p>Our Core Java course bridges the gap between basic coding and complex system architecture,
                        preparing you for robust enterprise software roles.</p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-java"></i></div>
                        <h3>JVM Architecture</h3>
                        <p>Deep dive into the Java Virtual Machine, Classloaders, Bytecode, and Memory Management.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-cubes"></i></div>
                        <h3>OOPs Concepts</h3>
                        <p>Master core object-oriented models: Inheritance, Polymorphism, Abstraction, and
                            Encapsulation.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-sitemap"></i></div>
                        <h3>Collections Framework</h3>
                        <p>Optimize data manipulation with Lists, Sets, Maps, Queues, and powerful internal algorithms.
                        </p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <h3>Exception Handling</h3>
                        <p>Build fault-tolerant applications seamlessly managing unchecked/checked exceptions and custom
                            flows.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-bolt"></i></div>
                        <h3>Multithreading</h3>
                        <p>Implement high-concurrency systems, synchronization primitives, thread pools, and race
                            condition prevention.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-code-branch"></i></div>
                        <h3>Java 8+ Features</h3>
                        <p>Modernize your code using Lambdas, Streams API, Functional Interfaces, and advanced I/O
                            capabilities.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="curriculum-roadmap">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Complete Curriculum Roadmap</h2>
                    <p>A comprehensive journey from syntax roots to multi-threaded engineering.</p>
                </div>



                <div class="main-container">

                    <!-- Left Side -->
                    <div class="left-section">

                        {{-- module first --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-terminal"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Java Foundations & Environment Setup</h3>
                                </div>
                                <button class="dropdown-toggle" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc"><strong>Focus:</strong> Strong basics and syntax confidence</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> JDK, JRE, JVM Architecture (Simple
                                        Understanding)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Installing Java & IDE Setup (Eclipse /
                                        IntelliJ)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Variables, Data Types & Typecasting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Operators & Control Flow (if, switch)
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Loops & Arrays Basics</li>
                                    <li><i class="fa-solid fa-wrench"></i> Basic Java programs (calculator, pattern
                                        printing)</li>
                                </ul>
                            </div>
                        </div>

                        {{-- second module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-cubes"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Object-Oriented Programming (OOP)</h3>
                                </div>
                                <button class="dropdown-toggle" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc"><strong>Focus:</strong> Writing structured and reusable code</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Classes, Objects & Constructors</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Encapsulation & Abstraction (Simple
                                        Examples)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Inheritance Basics</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Interfaces Overview</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Keywords: this, static, final</li>
                                    <li><i class="fa-solid fa-wrench"></i> Student Management System (OOP-based)</li>
                                </ul>
                            </div>
                        </div>

                        {{-- third module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-triangle-exclamation"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Strings & Exception Handling</h3>
                                </div>
                                <button class="dropdown-toggle" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc"><strong>Focus:</strong> Writing robust and optimized Java programs
                                </p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> String vs StringBuilder vs StringBuffer
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> String Pool & Immutability (Simplified)
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Exception Handling Basics
                                        (try-catch-finally)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> throw vs throws</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Custom Exceptions (Intro Level)</li>
                                    <li><i class="fa-solid fa-wrench"></i> Login validation with exception handling</li>
                                </ul>
                            </div>
                        </div>
                        {{--fourth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-shapes"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Collections Framework</h3>
                                </div>
                                <button class="dropdown-toggle" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc"><strong>Focus:</strong> Working with real-world data structures</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Collections</li>
                                    <li><i class="fa-regular fa-circle-check"></i> List (ArrayList, LinkedList)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Set (HashSet basics)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Map (HashMap basics)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Generics in Collections (Simple
                                        Understanding)</li>
                                    <li><i class="fa-solid fa-wrench"></i> Contact Manager using Collections</li>
                                </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-gauge-high"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Multithreading & Modern Java</h3>
                                </div>
                                <button class="dropdown-toggle" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc"><strong>Focus:</strong> Performance and modern Java features</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Thread Basics & Lifecycle</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Creating Threads (Runnable & Thread
                                        class)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Synchronization Basics</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Lambda Expressions (Intro)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Streams API Basics</li>
                                    <li><i class="fa-solid fa-wrench"></i> Multi-threaded task simulation</li>
                                </ul>
                            </div>
                        </div>

                        {{-- sixth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-rocket"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Project Foundation & Integration</h3>
                                </div>
                                <button class="dropdown-toggle" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc"><strong>Focus:</strong> Building project foundation with Core Java
                                    concepts</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> File Handling Basics (Read/Write Files)
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Combining OOP + Collections + Exceptions
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Project Structuring & Code Organization
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Debugging & Best Practices</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Initial Project Setup & Architecture</li>
                                    <li><i class="fa-solid fa-wrench"></i> Project foundation implementation</li>
                                </ul>
                            </div>
                        </div>

                        {{-- seventh module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-code-branch"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Industry Project & Internship Completion</h3>
                                </div>
                                <button class="dropdown-toggle" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc"><strong>Focus:</strong> Complete industry-grade project development
                                </p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Advanced Project Development</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Real-time Feature Implementation</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Code Review & Optimization</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Testing & Quality Assurance</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Final Project Presentation</li>
                                    <li><i class="fa-solid fa-wrench"></i> Complete industry-grade project delivery</li>
                                </ul>
                            </div>
                        </div>
                        {{-- end module--}}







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
                    <h3>Tools & Concepts Mastered</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">Java</span>
                        <span class="tech-pill">JVM Core</span>
                        <span class="tech-pill">OOPs Patterns</span>
                        <span class="tech-pill">Eclipse/IntelliJ</span>
                        <span class="tech-pill">Concurrency/Multithreading</span>
                        <span class="tech-pill">Collections</span>
                        <span class="tech-pill">Java 8 API</span>
                        <span class="tech-pill">Exception Flow</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-black">Why Choose Our Core Java Course?</h2>
                    <p class="text-balck-50">Java remains the undisputed king of banking, backend software, and Fortune
                        500 architecture. Secure your foundation here.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-brands fa-java"></i></div>
                        <h3>Deep JVM Intuition</h3>
                        <p style="color:#555">Learn exactly how your code is compiled, loaded, verified, and executed
                            locally and on remote
                            massive servers.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-code"></i></div>
                        <h3>Clean Architecture</h3>
                        <p style="color:#555">Adopt strict and scalable Object-Oriented norms ensuring you write robust code
                            ready for
                            enterprise scale.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-shield-halved"></i></div>
                        <h3>Thread Security</h3>
                        <p style="color: #555">Understand complex multi-threaded challenges safely optimizing software for
                            massive parallel
                            environments.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-industry"></i></div>
                        <h3>Horizontal Scaling</h3>
                        <p style="color: #555">Collections structure mastery allows you to scale massive array data
                            efficiently traversing
                            trees and maps instantly.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-award"></i></div>
                        <h3>Expert Credentials</h3>
                        <p style="color:#555">Receive an industry-recognized certification heavily strengthening your CV
                            towards major
                            corporate interviews.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-user-tie"></i></div>
                        <h3>Career Readiness</h3>
                        <p style="color:#555">Prepare for essential developer roles ranging from basic unit engineers to
                            entry-level
                            software architects.</p>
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
                            <span>Write robust enterprise Java CLI applications from scratch</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Construct complex Object paradigms preventing technical-debt</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Implement precise generic collections managing rapid throughput data</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Easily conquer deep corporate Java developer interview rounds</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="pricing-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Invest In Your Future</h2>
                    <p>Join the best Core Java certification course and crack high-demand developer roles.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Most Popular
                    </div>

                    <div class="pricing-header">
                        <h3>Advanced Core Java Certificate Package</h3>
                        <div class="price">Rs. 31,000 + GST</div>
                        <p class="payment-note">90+ Hours of Dedicated Learning + Implementation</p>
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> Live, mentor-led interactive training</li>
                        <li><i class="fa-solid fa-circle-check"></i> OOP fundamentals & real-world architecture refresh
                        </li>
                        <li><i class="fa-solid fa-circle-check"></i> Intensive 30-day structured learning</li>
                        <li><i class="fa-solid fa-circle-check"></i> Core Java + Multithreading essentials covered</li>
                        <li><i class="fa-solid fa-circle-check"></i> Hands-on projects with certification</li>
                        <li><i class="fa-solid fa-circle-check"></i> Resume & interview preparation support</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime access to course materials</li>
                        <li><i class="fa-solid fa-circle-check"></i> Active peer + mentor support group</li>
                        <li><i class="fa-solid fa-circle-check"></i> Focus on real-world coding challenges</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'core-java']) }}" class="btn btn-pricing">Enroll Now - Secure
                        Your Success</a>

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
                        <h2>Rs. 9L+</h2>
                        <p>Average Salary in Bangalore</p>
                    </div>
                    <div class="stat-card">
                        <h2>30+</h2>
                        <p>Hours of Learning</p>
                    </div>
                    <div class="stat-card">
                        <h2>100%</h2>
                        <p>Practical Implementation</p>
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
                    <p>Clear your doubts about the Core Java program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What are the prerequisites for this course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>No prior programming knowledge is required. We start from the absolute basics of
                                programming concepts and syntax before deep diving into Java architecture.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Is Advance Java (Spring, Hibernate, Servlets) covered?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>This course specifically focuses purely on building a rock-solid 'Core Java' foundation
                                first, addressing deep OOPs, Collections, and Threads. Advanced Java is highly
                                recommended as a follow-up certification.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Why should I learn Core Java right now?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Java is deeply integrated into global enterprise architectures, banking backends, Android
                                logic, and IoT systems. Having strong Core Java ensures lifetime backend employability.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Do we write code during learning?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, our training is intensely practical. Concepts like Inheritance or Exception handling
                                are immediately followed by hands-on IDE implementation.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Will I get certificate upon completion?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, post completion and successful evaluation, you will receive an industry-recognized
                                Core Java certification that you can highlight on your career profiles.</p>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <section class="final-cta">
            <div class="container text-center fade-in-up">
                <span class="cta-label">LET'S ENROLL NOW</span>
                <h2>Be future ready, start learning</h2>
                <a href="{{ route('enroll', ['course' => 'core-java']) }}"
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