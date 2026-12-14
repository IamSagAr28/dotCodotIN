@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Analytics Certification | Excel, SQL, Power BI & Python</title>
    <meta name="description"
        content="Master Data Analytics with Excel, SQL, Power BI and Python. 12-week comprehensive certification program with hands-on projects.">
    <link rel="stylesheet" href="{{('css/data-analytics.css') }}">
    <link rel="stylesheet" href="{{('css/style.css') }}">

    <!-- Google Fonts -->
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
            <div class="hero-background da-hero-bg">
                <div class="circuit-pattern"></div>
                <div class="glow-effect"></div>
                <div class="ai-watermark">DATA</div>
            </div>

            <div class="container hero-content">
                <div class="badge fade-in">
                    <span>🚀 12-Week Data Analytics Certification</span>
                </div>

                <h1 class="fade-in-up">
                    Master <span class="highlight">Data Analytics</span> <br>
                    & Business Intelligence
                </h1>

                <p class="description fade-in-up delay-1">
                    Transform raw data into actionable insights. Master Excel, SQL, Power BI, and Python
                    to drive strategic decision-making in top corporate environments.
                </p>

                <div class="cta-group fade-in-up delay-2">
                    <a href="{{ route('enroll', ['course' => 'data-analytics']) }}" class="btn btn-primary">Enroll Now <i
                            class="fa-solid fa-arrow-right"></i></a>
                    <a href="#curriculum" class="btn btn-secondary">Download Syllabus <i
                            class="fa-solid fa-download"></i></a>
                </div>

                <div class="info-cards fade-in-up delay-3">
                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div class="info-text">
                            <h3>12 Weeks Duration</h3>
                            <p>6-8 Contact Hours/Week</p>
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
        </section> --}}

          <section class="hero python-hero">
            <div class="hero-background ceh-hero-bg">
                <div class="circuit-pattern"></div>
                <div class="glow-effect"></div>
                <div class="ai-watermark">DATA</div>
            </div>

            <div class="container hero-content">

                <!-- LEFT CONTENT -->
                <div class="hero-left">

                    <!-- Top Badge -->
                    <div class="badge fade-in" style="width: 500px">
                        <span style="font-size: 15px;">
                     🚀 12-Week Data Analytics Certification
                        </span>
                    </div>

                    <!-- Main Heading -->

                    <h1 class="fade-in-up" style="
        font-size:36px;
        line-height: 1.15;
        font-weight: 800;
        margin: 18px 0 20px;
        white-space: nowrap;
        margin-left:-330px;
    ">
                        <span class="highlight">Data Analytics</span>
                    </h1>


                    <!-- Description -->
                    <p class="description fade-in-up delay-1" style="
                    font-size: 20px;
                    line-height: 1.7;
                    max-width: 650px;
                    margin-bottom: 25px;

                ">
                    Transform raw data into actionable insights. Master Excel, SQL, Power BI, and Python
                    to drive strategic decision-making in top corporate environments.
                    </p>
                    <br>
                    <!-- Buttons -->
                    <div class="cta-group fade-in-up delay-2">
                        <a href="{{ route('enroll', ['course' => 'data-analytics']) }}" class="btn btn-primary">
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
                                    <p>12 Weeks Duration</p>
                                </h3>
                                <p style="
                                font-size: 11px;
                                margin: 2px 0 0;
                                white-space: nowrap;
                            ">
                                <p>6-8 Contact Hours/Week</p>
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
                        <img src="{{ ('images/data2.png') }}" alt="image">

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
                            <h4 class="stat-value">On-site and Live Sessions</h4>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-regular fa-clock"></i></div>
                        <div class="stat-text">
                            <p class="stat-label">Cohort Starts On</p>
                            <h4 class="stat-value">March 15, 2026</h4>
                        </div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <div class="stat-text">
                            <p class="stat-label">Course Duration</p>
                            <h4 class="stat-value">12 Weeks</h4>
                        </div>
                    </div>
                </div>

                <!-- Section Heading -->
                <div class="section-header text-center fade-in-up">
                    <h2>What Makes This Course Unique</h2>
                    <p>Go beyond simple spreadsheets. Our curriculum focuses on real-world business intelligence,
                        automated data pipelines, and advanced predictive analytics.</p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/2821/2821637.png"
                                alt="SQL"></div>
                        <h3>Advanced SQL Mastery</h3>
                        <p>Detailed exploration of complex joins, window functions, and CTEs for data manipulation.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/3090/3090114.png"
                                alt="Visuals"></div>
                        <h3>Dynamic Visualizations</h3>
                        <p>Create interactive dashboards in Power BI and Tableau that drive business decisions.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/2103/2103633.png"
                                alt="ML"></div>
                        <h3>Predictive Modeling</h3>
                        <p>Learn to forecast trends and analyze customer behavior using Python libraries.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/3201/3201558.png"
                                alt="ETL"></div>
                        <h3>ETL Pipelines</h3>
                        <p>Master the Extract, Transform, and Load processes to clean and prepare massive datasets.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/1055/1055644.png"
                                alt="EDA"></div>
                        <h3>Exploratory Data Analysis</h3>
                        <p>Use statistical methods to identify patterns and anomalies in complex data structures.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/1087/1087815.png"
                                alt="Projects"></div>
                        <h3>Real-World Projects</h3>
                        <p>Work on live datasets from Retail, Finance, and Healthcare sectors in your capstone project.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="course-overview">
            <div class="container">
                <h2 class="text-center section-main-title">Data Analytics Overview</h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="{{('images/dataana.png') }}" alt="Data Analytics Training" style="height: 520px">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Transform Data Into Strategic Decisions</h3>
                        <p>Master the complete data analytics lifecycle - from raw data collection to actionable business
                            insights. Our comprehensive program equips you with industry-standard tools and methodologies
                            used by top companies worldwide.</p>
                        <ul class="course-features">
                            <li><i class="fa-solid fa-check-circle"></i> Excel Mastery & Advanced Dashboards</li>
                            <li><i class="fa-solid fa-check-circle"></i> SQL for Data Extraction & Analysis</li>
                            <li><i class="fa-solid fa-check-circle"></i> Power BI Business Intelligence</li>
                            <li><i class="fa-solid fa-check-circle"></i> Python for Data Science (Pandas, NumPy)</li>
                            <li><i class="fa-solid fa-check-circle"></i> Real-world Projects & Case Studies</li>
                    
                        </ul>
                        {{-- <a href="#curriculum" class="btn btn-primary">View Curriculum</a> --}}
                    </div>
                </div>
            </div>
        </section>

        <section class="curriculum-roadmap" id="curriculum">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Complete Curriculum Roadmap</h2>
                    <p>A structured 12-week journey from data foundations to advanced business intelligence and
                        predictive analytics.</p>
                </div>



                <div class="main-container">

                    <!-- Left Side -->
                    <div class="left-section">

                        {{-- module first --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-table"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Introduction to Data Analytics & Excel Basics</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Laying the foundation of data literacy and mastering essential Excel
                                    functions for analysis.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Data Analytics Lifecycle & Types of Data
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Excel Interface &
                                        Functions</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Basic Formulas: SUM, AVERAGE, COUNT, IF
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Lab: Clean and organize a raw dataset
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- second module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-broom"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Data Cleaning & Preparation</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Mastering the critical step of preparing messy data for professional
                                    insights and analysis.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Handling Missing Values & Duplicates</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Data Formatting, Validation & Text
                                        Functions</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Data Storytelling</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Lab: Prepare a cleaned business dataset
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- third module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-chart-column"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Advanced Excel & Dashboards</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Developing advanced logic and creating the first set of interactive
                                    business visualizations.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Pivot Tables, VLOOKUP, HLOOKUP & XLOOKUP
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Conditional Formatting & Visual Logic
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Creating Interactive Excel Dashboards
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Mini Project: Sales Performance Dashboard
                                    </li>
                                </ul>
                            </div>
                        </div>
                        {{--fourth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-file-excel"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Excel Project & Case Study</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Applying full-scale Excel skills to solve complex business problems
                                    and presenting findings.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Business Case Study Analysis & KPI
                                        Calculations</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Dashboard Optimization & Fine-tuning</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Presentation Skills for Analysts</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Milestone Project Submission & Review
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-database"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Introduction to SQL & Databases</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Stepping into the world of relational databases and learning the
                                    language of data retrieval.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Database Concepts (Tables, Rows, Columns)
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> SQL Fundamentals: SELECT, WHERE, ORDER BY
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to MySQL/PostgreSQL</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Lab: Basic SQL Queries Practice</li>
                                </ul>
                            </div>
                        </div>

                        {{-- sixth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-code"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Advanced SQL for Analytics</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Mastering complex data relationships and advanced aggregations for
                                    deep insights.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> JOINS (INNER, LEFT, RIGHT) & Aggregations
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Subqueries & Nested Queries Logic</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Real-world Dataset Querying</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Mini Project: Customer Insights Analysis
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- seventh module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-chart-pie"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3 style="margin-right:50px ">Power BI Fundamentals</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Introduction to the powerhouse of business intelligence and modern
                                    visualization standards.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Power BI Interface & Data Import</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Data Modeling Basics & Visual Principles
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Dashboard Design Principles</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Lab: Build Basic BI Dashboard</li>
                                </ul>
                            </div>
                        </div>

                        {{-- eight module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-chart-line"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Advanced Power BI & DAX</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Leveling up with Data Analysis Expressions (DAX) and professional
                                    report publishing.</p>
                                <ul class="roadmap-list">
                                    <li><i class="fa-regular fa-circle-check"></i> DAX Basics & Calculated Columns</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Measures, KPIs, Interactive Filters &
                                        Slicers</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Publishing & Sharing Reports</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Project: Professional Business Dashboard
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- nine module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-brands fa-python"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Python – Basics</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Transitioning to data programming. Learning the basics of Python for
                                    data manipulation.</p>
                                <ul class="roadmap-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Python Fundamentals, Data Types & Loops
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Pandas & NumPy</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Reading CSV/Excel Files</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Lab: Basic Data Exploration using Python
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- tenth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-filter"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Data Wrangling with Python</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Deep dive into data transformation and merging complex datasets
                                    using
                                    code.</p>
                                <ul class="roadmap-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Data Cleaning using Pandas</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Grouping & Aggregation Logic</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Merging & Joining Datasets</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Mini Project: Data Transformation Task
                                    </li>
                                </ul>
                            </div>
                        </div>

                        {{-- eleven module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-chart-area"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Data Visualization & EDA</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Mastering Exploratory Data Analysis (EDA) and generating insights
                                    via
                                    visual code.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Matplotlib & Seaborn Visualization</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Correlation & Trend Analysis</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Insight Generation Techniques</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Lab: Visual Analytics Report</li>
                                </ul>
                            </div>
                        </div>

                        {{-- twelth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-trophy"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Final Capstone Project</h3>
                                </div>
                                <button class="session-badge dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">The ultimate integration of all tools. Solving a real-world business
                                    challenge from end-to-end.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> End-to-End Analytics Workflow</li>
                                    <li><i class="fa-regular fa-circle-check"></i> SQL Extraction & Python Analysis Chain
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Power BI Dashboard Creation</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Final Presentation & Evaluation</li>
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
                    <h3>Analytics Stack You'll Master</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">Excel</span>
                        <span class="tech-pill">SQL</span>
                        <span class="tech-pill">Power BI</span>
                        <span class="tech-pill">Python</span>
                        <span class="tech-pill">Pandas</span>
                        <span class="tech-pill">NumPy</span>
                        <span class="tech-pill">Matplotlib</span>
                        <span class="tech-pill">Seaborn</span>
                        <span class="tech-pill">MySQL</span>
                        <span class="tech-pill">PostgreSQL</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-black">Why Choose Our Program</h2>
                    <p class="text-black-50">Equipping you with the mastery to turn complex data into strategic business
                        leverage.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-brain"></i></div>
                        <h3>Analytical Mastery</h3>
                        <p style="color: #555">Go beyond simple reporting. Learn to think like a data scientist, identifying
                            trends and
                            anomalies that drive growth.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3>BI Specialization</h3>
                        <p style="color: #555">Deep-dive into Power BI and Excel. Build predictive models and real-time
                            dashboards that
                            wow board members.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-vial"></i></div>
                        <h3>Data Labs</h3>
                        <p style="color: #555">Access our high-performance sandbox with millions of records from retail,
                            finance, and
                            healthcare for true practice.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-award"></i></div>
                        <h3>Industry Certification</h3>
                        <p style="color: #555">Earn a recognized certification that validates your expertise in Data
                            Analytics & BI.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <h3>Job-Ready Skills</h3>
                        <p style="color: #555">Master the tools and frameworks that top companies are actively seeking in
                            Data Analysts.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-users-gear"></i></div>
                        <h3>Expert Mentorship</h3>
                        <p style="color: #555">Learn directly from industry veterans with 48 hours of instructor-led
                            training and support.
                        </p>
                    </div>
                </div>

                <div class="outcomes-banner fade-in-up">
                    <div class="outcomes-header">
                        <h2>Learning Outcomes Guaranteed</h2>
                        <p>By the end of this certification, you'll be able to:</p>
                    </div>
                    <div class="outcomes-list">
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Build dynamic Excel dashboards with complex formulas</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Write advanced SQL queries for data extraction and analysis</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Create professional Power BI reports with DAX measures</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Perform end-to-end data analysis using Python</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="hiring-companies-section fade-in-up">
            <h3 class="text-center hire-title">Top Companies Hiring Data Analytics <br>Professionals </h3>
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
                <div class="section-header">
                    <p>Transform your career with the best data analytics training in Bangalore.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        Best Value
                    </div>

                    <div class="pricing-header">
                        <h3>Data Analytics Certificate Package</h3>
                        <div class="price">Rs. 45,000/- <span class="inclusive">(All Inclusive)</span></div>
                        {{-- <p class="payment-note">3 Months Training + 30 Days Internship</p> --}}
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> 100% Practical Training Sessions</li>
                        <li><i class="fa-solid fa-circle-check"></i> Hands-on experience with 5+ tools</li>
                        {{-- <li><i class="fa-solid fa-circle-check"></i> 30-Day Guaranteed Paid Internship</li> --}}
                        <li><i class="fa-solid fa-circle-check"></i> Internship Certificate & LOR</li>
                        <li><i class="fa-solid fa-circle-check"></i> Resume Building & Interview Prep</li>
                        <li><i class="fa-solid fa-circle-check"></i> Access to 300+ Placement Partners</li>
                        <li><i class="fa-solid fa-circle-check"></i> 1-on-1 Personal Mentorship</li>
                        <li><i class="fa-solid fa-circle-check"></i> Freelancing & Startup Guidance</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime Learning Support</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'data-analytics']) }}" class="btn btn-pricing">Enroll Now -
                        Start Your Journey</a>
                </div>
            </div>
        </section>

        <section class="trust-stats">
            <div class="container">
                <div class="stats-wrapper fade-in-up">
                    <div class="stat-card">
                        <h2>60,000+</h2>
                        <p>Students Trained</p>
                    </div>
                    <div class="stat-card">
                        <h2>300+</h2>
                        <p>Hiring Companies</p>
                    </div>
                    <div class="stat-card">
                        <h2>51,000+</h2>
                        <p>Placements Secured</p>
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
                    <p>Answers to common questions about the Data Analytics program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Do I need an engineering background?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>No, this course is designed for anyone with a logical mindset. We start from the absolute
                                basics of Excel and SQL before moving to advanced topics.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Which tools will I learn?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>You will master the industry-standard analytics stack: Excel, SQL, Power BI, and Python
                                (including Pandas, NumPy, Matplotlib, and Seaborn).</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How balance is practical vs theory?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Our program is 80% hands-on. Every theoretical concept is immediately followed by a lab
                                session or a mini-project using real data.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Can I join if I'm from a Finance or Business background?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Absolutely. Our Power BI and Excel training is ideal for finance and business
                                professionals looking to leverage data for budgeting, forecasting, and strategic
                                performance tracking.</p>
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
                <span class="cta-label" style="color: white ">START YOUR DATA CAREER</span>
                <h2>Data is the new oil. Learn to refine it.</h2>
                <a href="{{ route('enroll', ['course' => 'data-analytics']) }}"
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