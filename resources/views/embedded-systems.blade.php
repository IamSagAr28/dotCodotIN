@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Embedded Systems & IoT Internship Training | 45 Days Program</title>
    <meta name="description"
        content="Join our 45 days Embedded Systems internship. Master Microcontrollers, Embedded C, RTOS, and IoT with hands-on projects.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <!-- Google Fonts: Montserrat & Open Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection

@section('content')


    <main>
        <section class="hero">
            <div class="hero-background es-hero-bg">
                <div class="circuit-pattern"></div>
                <div class="glow-effect"></div>
                <div class="ai-watermark">CHIP</div>
            </div>

            <div class="container hero-content">
                <div class="badge fade-in">
                    <span>30-45 Days Intensive Internship</span>
                </div>

                <h1 class="fade-in-up">
                    Master <span class="highlight">Industry-Oriented</span> <br>
                    Embedded Systems Training
                </h1>

                <p class="description fade-in-up delay-1">
                    Kickstart your career in the world of hardware and automation. Master Microcontrollers, Embedded C,
                    RTOS, and Cloud IoT integration with industry-grade hardware kits and real-world projects.
                </p>

                <div class="cta-group fade-in-up delay-2">
                    <a href="{{ route('enroll', ['course' => 'embedded-systems']) }}" class="btn btn-primary">Join Internship <i class="fa-solid fa-arrow-right"></i></a>
                </div>

                <div class="info-cards fade-in-up delay-3">
                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div class="info-text">
                            <h3>45 Days Duration</h3>
                            <p>Intensive Practical Training</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-solid fa-medal"></i>
                        </div>
                        <div class="info-text">
                            <h3>Certification</h3>
                            <p>Internship Certificate</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-solid fa-microchip"></i>
                        </div>
                        <div class="info-text">
                            <h3>Live Hardware</h3>
                            <p>Hands-on Kit Practice</p>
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
                            <h4 class="stat-value">Workshop & Lab Sessions</h4>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-regular fa-calendar"></i></div>
                        <div class="stat-text">
                            <p class="stat-label">Batch Starts</p>
                            <h4 class="stat-value">Every Fortnight</h4>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-solid fa-microchip"></i></div>
                        <div class="stat-text">
                            <p class="stat-label">Core Tech</p>
                            <h4 class="stat-value">ARM & ESP32</h4>
                        </div>
                    </div>
                </div>

                <!-- Section Heading -->
                <div class="section-header text-center fade-in-up">
                    <h2>Internship Core Highlights</h2>
                    <p>Designed for aspiring engineers, this program covers the vertical stack of modern
                        electronicsâ€”from bare-metal programming to cloud-connected IoT nodes.</p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/1055/1055644.png"
                                alt="Embedded C"></div>
                        <h3>Embedded C Mastery</h3>
                        <p>Write memory-efficient, high-performance code for constrained environments and real-time
                            systems.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/3201/3201558.png"
                                alt="Hardware"></div>
                        <h3>ARM Architecture</h3>
                        <p>Deep dive into 32-bit Cortex families, memory mapping, registers, and clock configurations.
                        </p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/2103/2103633.png"
                                alt="IoT"></div>
                        <h3>IoT & Cloud Nodes</h3>
                        <p>Connect sensors to the internet using ESP32/NodeMCU and monitor data via MQTT & HTTP
                            protocols.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/3090/3090114.png"
                                alt="Protocols"></div>
                        <h3>Communication Bus</h3>
                        <p>Master industry-standard protocols like UART, SPI, I2C, and CAN for inter-IC communication.
                        </p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/2821/2821637.png"
                                alt="RTOS"></div>
                        <h3>RTOS Fundamentals</h3>
                        <p>Learn multitasking, semaphores, and mutexes using FreeRTOS for mission-critical applications.
                        </p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/1087/1087815.png"
                                alt="PCB"></div>
                        <h3>Hardware Interfacing</h3>
                        <p>Practical interfacing of Sensors, Actuators, Motors, and Displays with Microcontrollers.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="course-overview">
            <div class="container">
                <h2 class="text-center section-main-title">Embedded Systems Overview</h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="https://images.unsplash.com/photo-1518770660439-4636190af475?auto=format&fit=crop&q=80&w=1000"
                            alt="Embedded Systems Training">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Master Hardware-Software Co-Design</h3>
                        <p>Embedded systems are the "brains" inside modern machinery. Our internship takes you through
                            the complete development lifecycle—from circuit design on breadboards to writing firmware
                            and debugging with Logic Analyzers.</p>
                        <ul class="course-features">
                            <li><i class="fa-solid fa-check-circle"></i> Microcontroller Theory & Architecture</li>
                            <li><i class="fa-solid fa-check-circle"></i> Embedded C Programming</li>
                            <li><i class="fa-solid fa-check-circle"></i> Peripheral Interfacing (LCD, Sensors, Motors)
                            </li>
                            <li><i class="fa-solid fa-check-circle"></i> Wireless Connectivity (BLE, Wi-Fi)</li>
                            <li><i class="fa-solid fa-check-circle"></i> Debugging with DSO & Logic Analyzers</li>
                            <li><i class="fa-solid fa-check-circle"></i> 45-Day Hands-on Internship</li>
                        </ul>
                        <a href="#curriculum" class="btn btn-primary">View Curriculum</a>
                    </div>
                </div>
            </div>
        </section>

        <section class="curriculum-roadmap">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>5-Phase Internship Roadmap</h2>
                    <p>A structured 45-day transition from electronics basics to cloud-connected hardware prototypes.
                    </p>
                </div>

                <div class="roadmap-container">
                    <div class="roadmap-grid">
                        <!-- Phase 1 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-bolt"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Phase 1</span>
                                    <h3>Electronics & Microcontroller Foundations</h3>
                                </div>
                            </div>
                            <p class="module-desc">Building strong fundamentals in electronics and 8-bit
                                microcontrollers.</p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> Electronic Components & Digital Logic
                                    Gates</li>
                                <li><i class="fa-regular fa-circle-check"></i> Digital Logic & Number Systems (Binary,
                                    Hex)</li>
                                <li><i class="fa-regular fa-circle-check"></i> 8051 / AVR Architecture & Circuit
                                    Building</li>
                                <li><i class="fa-regular fa-circle-check"></i> GPIO Programming & Breadboard Practice
                                </li>
                            </ul>
                        </div>

                        <!-- Phase 2 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-gears"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Phase 2</span>
                                    <h3>Embedded C & Peripheral Programming</h3>
                                </div>
                            </div>
                            <p class="module-desc">Strengthening programming skills and understanding microcontroller
                                peripherals.</p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> Embedded C: Functions, Arrays, Pointers
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Timers, Counters & Interrupt Handling
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> PWM for Motor/LED Control</li>
                                <li><i class="fa-regular fa-circle-check"></i> LCD & Keypad Interfacing</li>
                            </ul>
                        </div>

                        <!-- Phase 3 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-network-wired"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Phase 3</span>
                                    <h3>Communication & Sensor Interfacing</h3>
                                </div>
                            </div>
                            <p class="module-desc">Learning how devices communicate and collect real-world data.</p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> Serial Communication: UART, I2C & SPI
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> ADC Basics & Sensor Data Reading</li>
                                <li><i class="fa-regular fa-circle-check"></i> Temperature / Humidity Sensor Interfacing
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Serial Monitor Data Logging</li>
                            </ul>
                        </div>

                        <!-- Phase 4 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-microchip"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Phase 4</span>
                                    <h3>Introduction to 32-bit Controllers</h3>
                                </div>
                            </div>
                            <p class="module-desc">Getting familiar with ARM Cortex architecture and professional tools.
                            </p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> ARM Cortex-M Architecture & GPIO</li>
                                <li><i class="fa-regular fa-circle-check"></i> Basic Clock Configuration</li>
                                <li><i class="fa-regular fa-circle-check"></i> Simple Multitasking Concepts</li>
                                <li><i class="fa-regular fa-circle-check"></i> Debugging Using IDE Tools</li>
                            </ul>
                        </div>

                        <!-- Phase 5 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-cloud-arrow-up"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Phase 5</span>
                                    <h3>Mini IoT Project & Completion</h3>
                                </div>
                            </div>
                            <p class="module-desc">Applying learned skills to build a real-world cloud-connected mini
                                project.</p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> Wi-Fi Modules (ESP8266/ESP32 Basics)</li>
                                <li><i class="fa-regular fa-circle-check"></i> Sending Sensor Data to Cloud (HTTP/MQTT)
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> IoT Dashboard & Project Development</li>
                                <li><i class="fa-regular fa-circle-check"></i> Final Evaluation & Presentation</li>
                            </ul>
                        </div>
                    </div>

                    <div class="roadmap-cta fade-in-up">
                        <div class="cta-card">
                            <h2>Limited Slots for March Batch</h2>

                            <div class="countdown-container" id="countdown">
                                <div class="timer-item">
                                    <span class="timer-label">Days</span>
                                    <div class="timer-box" id="days">05</div>
                                </div>
                                <div class="timer-item">
                                    <span class="timer-label">Hours</span>
                                    <div class="timer-box" id="hours">12</div>
                                </div>
                                <div class="timer-item">
                                    <span class="timer-label">Mins</span>
                                    <div class="timer-box" id="minutes">45</div>
                                </div>
                                <div class="timer-item">
                                    <span class="timer-label">Secs</span>
                                    <div class="timer-box" id="seconds">20</div>
                                </div>
                            </div>

                            <form class="inquiry-form">
    @csrf
                                <div class="form-group">
                                    <input type="text" placeholder="Full Name*" required>
                                </div>
                                <div class="form-group">
                                    <input type="email" placeholder="Email Address*" required>
                                </div>
                                <div class="form-group phone-input-group">
                                    <span>+91</span>
                                    <input type="tel" placeholder="Phone Number*" required>
                                </div>
                                <button type="submit" class="btn-advisor">Apply for Internship</button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Tech Stack Section -->
                <div class="tech-stack-container fade-in-up">
                    <h3>Embedded Stack You'll Master</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">Embedded C</span>
                        <span class="tech-pill">ARM Cortex</span>
                        <span class="tech-pill">ESP32</span>
                        <span class="tech-pill">FreeRTOS</span>
                        <span class="tech-pill">MQTT</span>
                        <span class="tech-pill">Keil uVision</span>
                        <span class="tech-pill">STM32Cube</span>
                        <span class="tech-pill">Arduino IDE</span>
                        <span class="tech-pill">SPI/I2C</span>
                        <span class="tech-pill">CAN Bus</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-white">Why Join Our Internship?</h2>
                    <p class="text-white-50">Bridge the gap between academic theory and industrial embedded development.
                    </p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-microchip"></i></div>
                        <h3>Live HW Access</h3>
                        <p>Work on real STM32, ESP32, and Arduino boards during every practical session.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-code-merge"></i></div>
                        <h3>Production Coding</h3>
                        <p>Learn to write MISRA C compliant code used in automotive and medical gadgets.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-user-tie"></i></div>
                        <h3>Expert Guidance</h3>
                        <p>Get mentored by engineers with 10+ years of experience in system design.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <h3>Portfolio Ready</h3>
                        <p>Build a fully functional IoT prototype to showcase in your engineering resume.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-certificate"></i></div>
                        <h3>Verified Cert</h3>
                        <p>Receive a globally recognized internship certificate upon successful project completion.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-hands-holding-circle"></i></div>
                        <h3>Placement Prep</h3>
                        <p>Special sessions on embedded system interview rounds and technical assessment tasks.</p>
                    </div>
                </div>

                <div class="hiring-companies-section fade-in-up">
                    <h3 class="text-center hire-title">Top Companies Hiring Embedded Engineers</h3>
                    <div class="company-logos">
                        <div class="company-logo-item"><img src="{{ asset('assets/Microsoft.png') }}" alt="Microsoft"></div>
                        <div class="company-logo-item"><img src="{{ asset('assets/amazon.png') }}" alt="Amazon"></div>
                        <div class="company-logo-item"><img src="{{ asset('assets/google.png') }}" alt="Google"></div>
                        <div class="company-logo-item"><img src="{{ asset('assets/Reliance.png') }}" alt="Reliance"></div>
                        <div class="company-logo-item"><img src="{{ asset('assets/Jio.jpg') }}" alt="Jio"></div>
                        <div class="company-logo-item"><img src="{{ asset('assets/tcs.png') }}" alt="TCS"></div>
                        <div class="company-logo-item"><img src="{{ asset('assets/Accenture.png') }}" alt="Accenture"></div>
                        <!-- Add placeholders for hardware giants if needed -->
                    </div>
                </div>
            </div>
        </section>

        <section class="pricing-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>One Step Closer to Your Embedded Career</h2>
                    <p>High-quality internship program at an affordable cost for early-career growth.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-star"></i> Internship Package
                    </div>

                    <div class="pricing-header">
                        <h3>Embedded & IoT Internship</h3>
                        <div class="price">Rs. 12,000/- <small class="original-price-tag">Rs. 15,000/-</small></div>
                        <p class="payment-note">Limited Time Offer * Lifetime Support Access</p>
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> 45-Days Intensive Live Training</li>
                        <li><i class="fa-solid fa-circle-check"></i> Hands-on Hardware Kit Assignments</li>
                        <li><i class="fa-regular fa-circle-check" style="color:#666;"></i> Hardware Kit Purchase
                            Assistance</li>
                        <li><i class="fa-solid fa-circle-check"></i> Career Portal & Community Access</li>
                        <li><i class="fa-solid fa-circle-check"></i> Internship Certificate + LOR</li>
                        <li><i class="fa-solid fa-circle-check"></i> Resume Building & Mock Interviews</li>
                        <li><i class="fa-solid fa-circle-check"></i> 100% Industry Oriented Projects</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'embedded-systems']) }}" class="btn btn-pricing btn-es">Book Your Seat Now</a>

                    <div class="cohort-info">
                        <i class="fa-solid fa-calendar-days"></i> New Batch Starts March 10, 2026
                    </div>
                </div>
            </div>
        </section>

        <section class="trust-stats">
            <div class="container">
                <div class="stats-wrapper fade-in-up">
                    <div class="stat-card">
                        <h2>1200+</h2>
                        <p>Engineers Trained</p>
                    </div>
                    <div class="stat-card">
                        <h2>4.9/5</h2>
                        <p>Hardware Lab Rating</p>
                    </div>
                    <div class="stat-card">
                        <h2>88%</h2>
                        <p>Industry Placement</p>
                    </div>
                </div>
            </div>
        </section>
        <section class="final-cta">
            <div class="container text-center fade-in-up">
                <span class="cta-label">START YOUR ELECTRONICS CAREER</span>
                <h2>Hardware is the core of innovation. Build it.</h2>
                <a href="{{ route('enroll', ['course' => 'embedded-systems']) }}" class="btn btn-primary btn-large cta-enroll-btn">Enroll Now</a>
            </div>
        </section>

        <section class="compliances-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-white">Our Compliances</h2>
                </div>

                <div class="compliances-wrapper fade-in-up">
                    <div class="compliances-container">
                        <div class="cert-grid">
                            <div class="cert-item"><img src="{{ asset('assets/1.png') }}" alt="CMMI Level 3 Compliance Certificate">
                            </div>
                            <div class="cert-item"><img src="{{ asset('assets/2.png') }}" alt="ISO/IEC 20000 Compliance Certificate">
                            </div>
                            <div class="cert-item"><img src="{{ asset('assets/3.png') }}" alt="ISO/IEC 27001 Compliance Certificate">
                            </div>
                            <div class="cert-item"><img src="{{ asset('assets/4.png') }}" alt="ISO 9001 Compliance Certificate"></div>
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
