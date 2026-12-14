@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Structures & Algorithms | Placement Oriented Course</title>
    <meta name="description"
        content="Master Data Structures and Algorithms with our comprehensive 6-month crash course to excel in your technical interviews with ease.">
    <link rel="stylesheet" href="{{ ('css/style.css') }}">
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
                <div class="ai-watermark">DSA</div>
            </div>

            <div class="container hero-content">
                <div class="badge fade-in">
                    <span>🚀 6 Months of Dedicated Learning</span>
                </div>

                <h1 class="fade-in-up">
                    Placement Oriented Course in <br>
                    <span class="highlight">Data Structures & Algorithms</span>
                </h1>

                <p class="description fade-in-up delay-1">
                    Mastering CPP, STL, Arrays and Matrices, Bit Manipulation, Searching Algorithms, Dynamic Programming,
                    BackTracking, Binary Trees, and Advanced Graphs.
                </p>

                <div class="cta-group fade-in-up delay-2">
                    <a href="{{ route('enroll', ['course' => 'ds-algorithms']) }}" class="btn btn-primary">Enroll Now <i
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
                <div class="ai-watermark">DSA</div>
            </div>

            <div class="container hero-content">

                <!-- LEFT CONTENT -->
                <div class="hero-left">

                    <!-- Top Badge -->
                    <div class="badge fade-in" style="width: 500px">
                        <span style="font-size: 15px;">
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
        margin-left:-70px;
    ">
                        <span class="highlight">Data Structures & Algorithms</span>
                    </h1>


                    <!-- Description -->
                    <p class="description fade-in-up delay-1" style="
                    font-size: 20px;
                    line-height: 1.7;
                    max-width: 650px;
                    margin-bottom: 25px;

                ">
                    Mastering CPP, STL, Arrays and Matrices, Bit Manipulation, Searching Algorithms, Dynamic Programming,
                    BackTracking, Binary Trees, and Advanced Graphs.
                    </p>
                    <br>
                    <!-- Buttons -->
                    <div class="cta-group fade-in-up delay-2">
                        <a href="{{ route('enroll', ['course' => 'ds-algorithms']) }}" class="btn btn-primary">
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
                        padding: 10px 16px;
                        display: flex;
                        align-items: center;
                        gap: 9px;
                        min-width: 220px;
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
                                    <p>6 Months</p>
                                    

                                </h3>
                                <p style="
                                font-size: 11px;
                                margin: 2px 0 0;
                                white-space: nowrap;
                            ">
                                <p>Dedicated Learning</p>
                                </p>
                            </div>
                        </div>

                        <!-- Certification -->
                        <div class="info-card" style="
                        padding: 12px 14px;
                        display: flex;
                        align-items: center;
                        gap: 9px;
                        min-width: 200px;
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
                                   Li-Mat Soft Solutions
                                </p>
                            </div>
                        </div>

                        <!-- Training -->
                        <div class="info-card" style="
                        padding: 12px 14px;
                        display: flex;
                        align-items: center;
                        gap: 9px;
                        min-width: 200px;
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
                                   Instructor-Led Training
                                </p>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- RIGHT IMAGE -->


                <div class="image"
                    style="border-radius: 50%; border: 1px solid black; height: 450px;width:450px;margin-left:110px;">
                    <div class="ima">
                        <img src="{{ ('images/dsaa.png') }}" alt="image">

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
                    <h2>Master the Core Concepts</h2>
                    <p>Our curriculum is designed to transform you into a job-ready developer by
                        mastering the core computer science foundations and problem solving techniques.
                    </p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-brands fa-cuttlefish"></i></div>
                        <h3>C++ & STL</h3>
                        <p>Mastering C++ programming constructs, pointers, dynamic memory allocation and Standard Template
                            Library.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-code"></i></div>
                        <h3>Algorithm Design</h3>
                        <p>Learn searching, sorting, greedy algorithms, divide & conquer, and dynamic programming
                            approaches.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-sitemap"></i></div>
                        <h3>Data Structures</h3>
                        <p>Deep dive into arrays, linked lists, stacks, queues, hash tables, and priority queues.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <h3>Advanced Trees & Graphs</h3>
                        <p>Master Binary Search Trees, Tries, Segment Trees, Disjoint Sets, and Graph algorithms.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-calculator"></i></div>
                        <h3>Number Theory</h3>
                        <p>Sieve of Eratosthenes, Euclid's Algorithm, Modular Arithmetic, Combinatorics and probability.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-person-chalkboard"></i></div>
                        <h3>Interview Preparation</h3>
                        <p>Solve previous years FAANG Data Structures and Algorithms interview questions collections.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="course-overview">
            <div class="container">
                <h2 class="text-center section-main-title">DS & Algorithms Overview</h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="https://images.unsplash.com/photo-1593720213428-28a5b9e94613?auto=format&fit=crop&q=80&w=1000"
                            alt="MEAN Stack Development" style="height: 540px">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Excel in Your Technical Interviews</h3>
                        <p>Has the placement season arrived? Join our crash course and excel in your technical interviews
                            with ease! Master the intricacies of strings, trees, dynamic programming, and graphs.</p>
                        <ul class="course-features">
                            <li><i class="fa-solid fa-check-circle"></i> Mastering CPP and STL</li>
                            <li><i class="fa-solid fa-check-circle"></i> String Symphony and Greedy Gems</li>
                            <li><i class="fa-solid fa-check-circle"></i> Recursive Reflections & DP</li>
                            <li><i class="fa-solid fa-check-circle"></i> Tales of Trees and BST</li>
                            <li><i class="fa-solid fa-check-circle"></i> Graph Gurus & Shortest Paths</li>
                            <li><i class="fa-solid fa-check-circle"></i> FAANG Interview Prep Guide</li>
                        </ul>
                        {{-- <a href="#curriculum" class="btn btn-primary">View Curriculum</a> --}}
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

                        {{-- module first --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Intro & C++ STL</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> C++ Time and Space Complexity</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Pointers and memory</li>
                                    <li><i class="fa-regular fa-circle-check"></i> STL in C++</li>
                                </ul>
                            </div>
                        </div>

                        {{-- second module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Searching Algorithms</h3>
                                </div>
                                <!-- #region -->
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Linear Search</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Binary Search</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Interpolation Search</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Fibonacci Search</li>
                                </ul>
                            </div>
                        </div>
                        {{-- third module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Sorting Algorithms</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Bubble, Insertion, Selection</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Merge, Quick, Radix</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Bucket & Count Sort</li>
                                </ul>
                            </div>
                        </div>
                        {{--fourth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Strings & Pattern Matching</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> KMP & Z Algorithm</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Manachers & Rabin-Karp Algorithm</li>
                                </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Bit Manipulation</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Bit Manipulation Basics</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Bit Masking & Nim Game</li>
                                </ul>
                            </div>
                        </div>
                        {{-- sixth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Core Data Structures</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Hash Tables, Heaps</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Stacks, Queues, Dequeues</li>
                                </ul>
                            </div>
                        </div>


                        {{-- seventh module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3 style="margin-right:130px "> Greedy Algorithms</h3>
                                </div>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Activity Selection</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Job Sequencing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Fractional Knapsack</li>
                                </ul>
                            </div>
                        </div>


                        {{-- eighth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Recursion & DP</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Backtracking & Tail Recursion</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Memoization & Bottom up DP</li>
                                </ul>
                            </div>
                        </div>
                        {{-- nineth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Trees & BST</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Binary Trees, Binary Search Trees</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Binary Heaps</li>
                                </ul>
                            </div>
                        </div>

                        {{-- tenth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Advanced Trees & Range Queries</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Trie, Segment Tree & BIT</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Disjoint Sets, MO's Algorithm</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Sparse Tables, Centroid Decomposition
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- eleventh module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Geometry</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Sweep Line Methods</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Convex Hull</li>
                                </ul>
                            </div>
                        </div>

                        {{-- twelfth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Number Theory</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Sieve of Eratosthenes, Euclid's</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Euler Totient, Modular Arithmetic</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Linear Diophantine Equation, CRT</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Combinatorics</li>
                                </ul>
                            </div>
                        </div>

                        {{-- thirteenth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-play"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Interview Guide</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> FAANG Data Structures Topics</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Important Questions Collections</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Problem Solving Approaches</li>
                                </ul>
                            </div>
                        </div>

                        {{-- Fourteenth module --}}



                        {{-- --}}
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


                {{-- client overview --}}
                <section class="clients-section">
                    <div class="container">
                        <h1>Look Inside the <span>Running out of time?</span>Has the placement season arrived?<span>Join our
                                crash course</span> and
                            <span> excel in your technical</span> interviews with ease!
                        </h1>
                        <h2 class="clients-title">Our Happy Clients</h2>

                        <div class="clients-grid">

                            <div class="client-card" style="height: 400px;width:300px;">
                                <h3>IIIT Pune</h3>
                                <div class="logo-box">
                                    <img src="{{ ('images/iitpune.jpg') }}" alt="IIIT Pune">
                                </div>
                            </div>

                            <div class="client-card"style="height: 400px;width:300px;">
                                <h3>IIIT Bhagalpur</h3>
                                <div class="logo-box">
                                    <img src="{{ ('images/iitbhagalpur.jpg') }}" alt="IIIT Bhagalpur">
                                </div>
                            </div>

                            <div class="client-card"style="height: 400px;width:300px;">
                                <h3>IIIT Basara</h3>
                                <div class="logo-box">
                                    <img src="{{ ('images/iitbasara.png') }}" alt="IIIT Basara">
                                </div>
                            </div>

                            <div class="client-card"style="height: 400px;width:300px;">
                                <h3>JEC, Assam</h3>
                                <div class="logo-box">
                                    <img src="{{ ('images/jec-logo.jpg') }}" alt="JEC Assam">
                                </div>
                            </div>

                        </div>
                    </div>
                </section>


                {{-- end --}}


                <!-- Tech Stack Section -->
                <div class="tech-stack-container fade-in-up">
                    <h3>Tools You'll Master</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">C++</span>
                        <span class="tech-pill">STL</span>
                        <span class="tech-pill">Algorithms</span>
                        <span class="tech-pill">Data Structures</span>
                        <span class="tech-pill">Dynamic Programming</span>
                        <span class="tech-pill">Graphs</span>
                        <span class="tech-pill">Trees</span>
                        <span class="tech-pill">Bit Manipulation</span>
                        <span class="tech-pill">Number Theory</span>
                        <span class="tech-pill">Geometry</span>
                        <span class="tech-pill">Problem Solving</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-black">Why Learn Data Structures & Algorithms?</h2>
                    <p class="text-black-50">Mastering DSA is the most definitive way to crack top tech company interviews
                        and become a profoundly effective problem solver.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-code"></i></div>
                        <h3>FAANG Interview Ready</h3>
                        <p style="color:#555">Solve previous years' FAANG questions and master problem solving approaches to ace highly
                            technical engineering interviews.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-rocket"></i></div>
                        <h3>Algorithm Optimization</h3>
                        <p style="color:#555">Learn to design searching, sorting, and geometric algorithms perfectly optimized for time and
                            space complexities.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-brain"></i></div>
                        <h3>Competitive Programming</h3>
                        <p style="color:#555">Enhance your competitive programming skills in C++ using advanced techniques like Segment Trees
                            and String Symphony algorithms.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <h3>In-Depth Data Structures</h3>
                        <p style="color:#555">Get profound insights into implementing advanced trees, graphs, heaps, and disjoint sets
                            natively.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <h3>Number Theory Magic</h3>
                        <p style="color:#555">Unveil the secrets of combinatorics, prime factorizations, and Modular Arithmetic to optimize
                            extreme constraints.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-users-gear"></i></div>
                        <h3>Dynamic Programming & Recursion</h3>
                        <p style="color:#555">Develop an intuition for spotting repeating subproblems to memoize and eliminate redundant
                            calculations efficiently.</p>
                    </div>
                </div>

                <div class="outcomes-banner fade-in-up">
                    <div class="outcomes-header">
                        <h2>Placement Course Outcomes</h2>
                        <p>By the end of this course, you'll be able to:</p>
                    </div>
                    <div class="outcomes-list">
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Consistently clear technical coding rounds in top product-based companies.</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Write hyper-optimized code utilizing advanced competitive programming algorithms.</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Efficiently architect data pipelines identifying precise Data Strictures to apply.</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Implement complex DP, Trees, and Backtracking without recursion limits.</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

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
                        <h3>Certified Data Structures & Algorithms Specialist</h3>
                        <div class="price">₹ 1Lakh +GST</div>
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

                    <a href="{{ route('enroll', ['course' => 'ds-algorithms']) }}" class="btn btn-pricing">Enroll Now -
                        Secure the Future</a>

                    {{-- <div class="cohort-info">
                        <i class="fa-solid fa-calendar-days"></i> Next cohort starts March 1, 2026
                    </div> --}}
                </div>
            </div>
        </section>

        {{-- companies hiring --}}
<div class="hiring-companies-section fade-in-up">
            <h3 class="text-center hire-title">Top Companies Hiring DS-ALGORITHMS <br>Professionals</h3>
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
        {{-- end --}}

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

        {{-- trenading course --}}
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
                    <p>Everything you need to know about the Data Structures and Algorithms program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What is DSA?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>DSA stands for Data Structures and Algorithms. It is a fundamental concept in computer
                                science that deals with organizing and processing data efficiently.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3> Why is data structures and algorithms important for students and professionals?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>DSA is crucial for students and professionals in the field of computer science as it forms
                                the backbone of problem-solving and efficient algorithm design. It is essential for
                                technical interviews, coding competitions, and building robust software applications.</p>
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
                            <h3>What will be the duration of the Data structures and algorithms course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>The standard dsa course will be of 6 months but if you are in your placement season and need
                                to brush up DSA concepts quickly, then we also provide crash-courses of 1 month or 2 months.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3> What topics are covered in the course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>The course covers a comprehensive range of DSA topics, including data structures like arrays,
                                linked lists, trees, graphs, and algorithms such as sorting, searching, dynamic programming,
                                and more. We have provided the complete details in our page itself. Also if someone is
                                revising, they can follow our monthly curriculum. Apart from these topics, data structures
                                and algorithms interview questions will also be covered in the course.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Who can apply for the 6-month Data structures and algorithms course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>The 6-month DSA course is open to students and professionals from various backgrounds,
                                including B.Tech, BCA, and other branches. Anyone interested in learning and improving their
                                DSA skills and problem solving ability can apply.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Are there any prerequisites for the course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Basic programming knowledge is recommended as a prerequisite for the course. Familiarity with
                                any programming language like C++, Java, or Python, specially, loops, conditionals,
                                functions will be beneficial. The course is designed in c++, but along with theories and
                                algorithms, pseudo code and and proper working code will also be discussed in the class. You
                                just need to brush up the syntax and little bit logical part.</p>
                        </div>
                    </div>


                    <div class="faq-item">
                        <div class="faq-question">
                            <h3> Is there any certification provided after completing the course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, upon successful completion of the 6-month DSA course, participants will receive a
                                certification acknowledging their proficiency and grade in DSA concepts.</p>
                        </div>
                    </div>


                    <div class="faq-item">
                        <div class="faq-question">
                            <h3> Are there any placement opportunities after completing the course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Li-Mat Soft Solutions assists students in enhancing their placement prospects. The course
                                includes dedicated sessions on interview preparation, resume building, and technical
                                problem-solving to help students excel in job interviews. So, there won't be any direct
                                placements, but if you perform well and follow the classes properly you will be able to
                                crack interviews very easily.</p>
                        </div>
                    </div>


                    {{-- eight --}}


                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How can I enroll in the course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>To enroll in the course, you can visit our website and fill out the enrollment form. Our team
                                will guide you through the registration process and provide further details. After
                                registration, you will be given a date for your Pre-Assessment Test and depending on your
                                score there will be 1-1 interview. After the interview you will be notified discount based
                                on your performance, and you will be informed the starting date.</p>
                        </div>
                    </div>



                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Can I access course materials and lectures after the course completion?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, participants will have access to the course materials and recorded lectures even after
                                completing the course. This allows for revision, reference, and continued learning at your
                                own pace.</p>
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

        {{-- end js --}}

        <section class="final-cta">
            <div class="container text-center fade-in-up">
                <span class="cta-label">START YOUR DEVELOPMENT JOURNEY</span>
                <h2>Be future ready, start learning</h2>
                <a href="{{ route('enroll', ['course' => 'ds-algorithms']) }}"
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