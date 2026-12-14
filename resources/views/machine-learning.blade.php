@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Machine Learning with Python | Advanced Certification Training</title>
    <meta name="description"
        content="Master Machine Learning algorithms like Regression, Clustering, and Neural Networks. Expert-led Machine Learning with Python Top Companies Hiring Machine Learning Professionals in 2026 in Bangalore.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="stylesheet" href="{{ asset('css/ml-modern.css') }}">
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
        <section class="ml-modern-hero">
            <!-- Background Elements -->
            <div class="ml-dynamic-bg"></div>
            <div class="ml-gradient-overlay"></div>
            <div class="circuit-pattern" style="opacity: 0.2"></div>

            <div class="container ml-hero-container">
                <!-- Content Left Side -->
                <div class="ml-hero-content">
                    <div class="ml-tagline">New 2026 Batch Enrollment Open</div>

                    <h1 class="ml-hero-title" style="font-size: 40px;margin-left:-100px">
                        Machine Learning Course<br>
                        <span style="margin-left: -250px">with Python</span>
                    </h1>

                    <p class="ml-description">
                        Master the future of technology. Gain expertise in Regression, Clustering, Decision Trees, and
                        Ensemble techniques with hands-on projects in Healthcare, Aviation, and Fintech.
                    </p>

                    <div class="ml-hero-ctas">
                        <a href="{{ route('enroll', ['course' => 'machine-learning']) }}" class="btn-ml-main">
                            Enroll Now <i class="fa-solid fa-arrow-right"></i>
                        </a>
                        <a href="https://wa.me/918799488096" class="btn-ml-sec">
                            Free Demo Class
                        </a>
                    </div>
                </div>

                <!-- Visual Right Side -->
                <div class="ml-hero-visuals">
                    <div class="ml-visual-wrapper">
                        <!-- Main Image Element -->
                        <div class="ml-main-img-container">
                            <div class="ml-main-img-inner">
                                <img src="{{ asset('assets/ML home.jpg') }}" alt="Machine Learning Expert"
                                    onerror="this.src='https://images.unsplash.com/photo-1555949963-ff9fe0c870eb?q=80&w=1500&auto=format&fit=crop'">
                            </div>
                        </div>

                        <!-- Floating KPI Cards -->
                        <div class="ml-floating-card ml-card-1">
                            <div class="icon-box-float"><i class="fa-solid fa-brain"></i></div>
                            <div class="text-float">
                                <h5>ML Models</h5>
                                <p>20+ Algorithms</p>
                            </div>
                        </div>

                        <div class="ml-floating-card ml-card-2">
                            <div class="icon-box-float"><i class="fa-solid fa-code"></i></div>
                            <div class="text-float">
                                <h5>Python</h5>
                                <p>Expert Level</p>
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

                <!-- Section Heading -->
                <div class="section-header text-center fade-in-up">
                    <h2>Build Intelligent Systems</h2>
                    <p>Our Machine Learning course bridges the gap between mathematical theory and professional
                        implementation,
                        preparing you for the most sought-after roles in the AI industry.</p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <h3>Supervised Learning</h3>
                        <p>Master Logistic Regression, NaÃ¯ve Bayes, SVM, and deep Decision Tree architectures.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-burst"></i></div>
                        <h3>Ensemble Techniques</h3>
                        <p>Learn powerful boosting algorithms like AdaBoost, Gradient Boosting, and XGBOOST.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <h3>Unsupervised Learning</h3>
                        <p>Master K-means, Agglomerative Clustering, and Principal Component Analysis (PCA).</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-gears"></i></div>
                        <h3>ML Workflows</h3>
                        <p>Understand Bias-Variance tradeoff, Overfitting, and Hyperparameter Optimization.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-code"></i></div>
                        <h3>Automated Pipelines</h3>
                        <p>Learn to build robust Scikit-learn pipelines for automated data processing and modeling.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-microchip"></i></div>
                        <h3>Real-World Projects</h3>
                        <p>Build Recommendation Systems and Computer Vision projects using Open CV.</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="course-overview">
            <div class="container">
                <h2 class="text-center section-main-title">Machine Learning Training Overview</h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="{{ asset('images/machine.jpeg') }}" alt="Machine Learning Training in Bangalore" style="height:460px">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Master the Future of Machine Learning</h3>
                        <p>Transform your career with our comprehensive Machine Learning program that covers everything from
                            Python fundamentals to advanced algorithms like XGBOOST and Neural Networks.</p>
                        <ul class="course-features">
                            <li><i class="fa-solid fa-check-circle"></i> Master 20+ ML Algorithms & Tools</li>
                            <li><i class="fa-solid fa-check-circle"></i> Hands-on with Real-World Projects</li>
                            <li><i class="fa-solid fa-check-circle"></i> 90+ Hours of Expert-Led Training</li>
                            <li><i class="fa-solid fa-check-circle"></i> Industry-Recognized Certification</li>
                        </ul>
                        {{-- <a href="#curriculum-roadmap" class="btn btn-primary">Explore Full Curriculum</a> --}}
                    </div>
                </div>
            </div>
        </section>

        <section class="prerequisites-career-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Prerequisites & Career Path</h2>
                    <p>Note: Understanding basic programming concepts will give you an advantage. However, if you need to
                        catch up, a Python refresher is available to help you get started.</p>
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
                                        <i class="fa-solid fa-robot"></i>
                                    </div>
                                    <span>AI Engineer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-brain"></i>
                                    </div>
                                    <span>Machine Learning Engineer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-chart-line"></i>
                                    </div>
                                    <span>Data Analyst</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-database"></i>
                                    </div>
                                    <span>Data Engineer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-code"></i>
                                    </div>
                                    <span>Python Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-cogs"></i>
                                    </div>
                                    <span>Machine Learning Developer</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-sitemap"></i>
                                    </div>
                                    <span>Machine Learning Software Architect</span>
                                </div>
                                <div class="career-item">
                                    <div class="career-icon">
                                        <i class="fa-solid fa-sitemap"></i>
                                    </div>
                                    <span>MLOps Engineer</span>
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
                    <p>What will you learn in the upcoming months? A comprehensive journey from Python basics to advanced
                        Machine Learning algorithms.</p>
                </div>

                {{-- cirriculam --}}

                <div class="main-container">

                    <!-- Left Side -->
                    <div class="left-section">

{{-- module first --}}

                        <div class="roadmapp-card fade-in-up">

                            <div class="roadmapp-header">

                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-cube"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Foundation</span>
                                    <h3>1. Python Refresher</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>


                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Essential Python programming concepts for Machine Learning.
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Basic Syntax</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Lists</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Tuples</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Dictionaries</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Lambda Functions</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Map, Filter Reduce</li>
                                </ul>

                            </div>

                        </div>

                        {{-- second module --}}
                        <div class="roadmapp-card fade-in-up">

                            <div class="roadmapp-header">

                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-cube"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Foundation</span>
                                    <h3>2.NumPy and Array Concepts</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>
                            <div class="dropdown-content">

                                <p class="modulee-desc">
                                    Master NumPy for efficient numerical computations and array operations
                                </p>

                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check">
                                        </i> Introduction to NumPy arrays</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Concepts of 1D 2D multi-D arrays</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Vectors and matrices</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Processing with NumPy arrays</li>
                                    <li><i class="fa-regular fa-circle-check"></i> NumPy over lists</li>
                                    <li><i class="fa-regular fa-circle-check"></i> NumPy functions</li>
                                    <li><i class="fa-regular fa-circle-check"></i> NumPy Array Operations</li>
                                </ul>

                            </div>

                        </div>

                        {{-- third module --}}


                        <div class="roadmapp-card fade-in-up">

                            <div class="roadmapp-header">

                                <div class="roadmapp-icon">
                                    <i class="fa-solid fa-table"></i>
                                </div>

                                <div class="pyy">
                                    <span class="weekk-label">Data Manipulation</span>
                                    <h3>3. Pandas</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">Data manipulation and analysis using Pandas library.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Pandas</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Pandas Series Vs. Data Frames</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Loading Data with Pandas (CSV, XLSX,
                                        JSON, etc.)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Creating series and data frames</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Data pre-processing techniques with
                                        pandas</li>
                                </ul>

                            </div>

                        </div>

                        {{--fourth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-chart-line"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Visualization</span>
                                    <h3>4. Seaborn & Matplotlib</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Creating compelling data visualizations and insights.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Data Visualization
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Line Plots</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Dist plots</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Join plot</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Scatterplot</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Count plot</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Heatmap</li>
                                    <li><i class="fa-regular fa-circle-check"></i> 3d plotting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Label title and grid</li>
                                </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-globe"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Data Collection</span>
                                    <h3>5. Web Scraping</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">

                                <p class="modulee-desc">Extracting data from websites for analysis and modeling.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> What is web scraping</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Accessing Web Data</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to Beautiful Soup</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Using Beautiful Soup, Requests, etc. to
                                        Scrape data</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Converting Scraped Data to a Dataset</li>
                                </ul>
                            </div>
                        </div>

                        {{-- sixth module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-layer-group"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Data Structures</span>
                                    <h3>6. Tuples</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Understanding and working with tuple data structures.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction To Tuples</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Single and Multi-Dimensional Tuples</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Tuple Methods</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Tuple Operations</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Tuple Practice Problems</li>
                                </ul>
                            </div>
                        </div>

                        {{-- seventh module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-brain"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Core ML</span>
                                    <h3>7. Machine Learning - Supervised Learning</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Building predictive models using supervised learning algorithms.</p>

                                <h4 class="sub-module-title">7.1. Regression (To predict recurring values):</h4>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Simple Linear Regression</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Multiple Linear Regression</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Polynomial and Non-Linear Regression</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Random forest regressor/ Decision Tree
                                        Regressor/ SVM Regressor</li>
                                </ul>

                                <h4 class="sub-module-title">7.2. Classification (To predict class labels):</h4>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Logistic Regression with Log loss</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Naïve Bayes theorem and Classifier</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Support Vector Machines and Support
                                        Vector
                                        Classifiers</li>
                                    <li><i class="fa-regular fa-circle-check"></i> K-Nearest Neighbours Algorithm with
                                        Euclidean
                                        Distance</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Decision Tree and Decision Tree
                                        Classifiers
                                        (Both in Gini and Entropy)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Bagging or Random Forest Classifiers</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Boosting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> AdaBoost</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Gradient Boosting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> XGBOOST</li>
                                </ul>
                            </div>
                        </div>

                        {{-- eight module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-sitemap"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Advanced ML</span>
                                    <h3>7.1 Unsupervised Learning</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">
                                <p class="modulee-desc">Discovering hidden patterns and structures in data.</p>

                                <h4 class="sub-module-title">Clustering (To identify the similar type of data):</h4>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> K-means Clustering (With mean, find the
                                        centroids)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> K-medoid Clustering</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Hierarchical/Agglomerative Clustering
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Density-Based Clustering (DBSCAN)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> PCA (Principal Component Analysis)</li>
                                </ul>
                            </div>
                        </div>

                        {{-- nine module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-star"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Applications</span>
                                    <h3>7.2 Recommendation Systems</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Building intelligent recommendation engines.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Collaborative Recommendation Systems</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Content-Based Recommendation Systems</li>
                                </ul>
                            </div>
                        </div>

                        {{-- tenth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-cogs"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Optimization</span>
                                    <h3>8. Optimizing Machine Learning Work Flow</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Best practices for optimizing machine learning models and workflows.
                                </p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction to ML Workflow</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Model Selection</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Overfitting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Underfitting</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Bias-Variance Trade-off</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Optimization</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Hyperparameter Optimization Using
                                        RandomizedSearchCV</li>
                                </ul>
                            </div>
                        </div>

                        {{-- eleven module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-code-branch"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Automation</span>
                                    <h3>9. Pipelines</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Creating automated machine learning pipelines.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Introduction To Pipelining</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Setting Up Machine Learning Pipelines
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Implementing Pipeline</li>
                                </ul>
                            </div>
                        </div>

                        {{-- twelth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-chart-bar"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Assessment</span>
                                    <h3>10. Evaluation Metrics</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">
                                <p class="modulee-desc">Measuring and evaluating machine learning model performance.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> R Squared</li>
                                    <li><i class="fa-regular fa-circle-check"></i> RMSE</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Accuracy Score</li>
                                    <li><i class="fa-regular fa-circle-check"></i> K Fold Cross Validation</li>
                                </ul>
                            </div>
                        </div>

                        {{-- thirteen module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-rocket"></i></div>
                                <div class="pyy">
                                    <span class="weekk-label">Capstone</span>
                                    <h3>11. Projects</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>

                            <div class="dropdown-content">
                                <p class="modulee-desc">Apply your knowledge to build real-world machine learning projects.
                                </p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Capstone Projects</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Recommendation System Project</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Open CV Project</li>
                                </ul>
                            </div>

                        </div>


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

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-dark">Why Choose Machine Learning</h2>
                    <p class="text-muted">Master the engine behind modern AI and secure your spot in the
                        highest-paying
                        tech roles globally.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-code-branch"></i></div>
                        <h3>End-to-End mastery</h3>
                        <p style="color:rgb(44, 43, 43)">Learn everything from basic syntax and data structures to deploying complex ML software
                            architectures.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-brain"></i></div>
                        <h3>Deep Intuition</h3>
                        <p style="color:rgb(44, 43, 43)">Gain a solid grasp of fundamental challenges like model selection, complexity, and
                            bias-variance tradeoff.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-laptop-code"></i></div>
                        <h3>Math to Code</h3>
                        <p style="color:rgb(44, 43, 43)">Understand the mathematical relationships behind supervised and unsupervised paradigms with
                            practical code.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-industry"></i></div>
                        <h3>Vertical Expertise</h3>
                        <p style="color:rgb(44, 43, 43)">Apply ML algorithms across diverse sectors like Media, Healthcare, Aviation, and Human
                            Resources.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-award"></i></div>
                        <h3>Expert Credentials</h3>
                        <p style="color:rgb(44, 43, 43)">Receive an industry-recognized certification and internship-grade project experience to boost
                            your career.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-user-tie"></i></div>
                        <h3>Career Readiness</h3>
                        <p style="color:rgb(44, 43, 43)">Prepare for roles like AI Engineer, ML Software Architect, and Data Scientist with
                            personalized mentorship.</p>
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
                            <span>Implement supervised and unsupervised learning algorithms from scratch</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Build and optimize complex XGBOOST and Random Forest models</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Develop automated data analysis and ML piplelines in Python</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Evaluate model accuracy and improve performance through hyperparameter tuning</span>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <div class="hiring-companies-section fade-in-up">
            <h3 class="text-center hire-title">Top Companies Hiring Machine Learning Professionals</h3>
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
        </section>

        <section class="pricing-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Invest In Your Future</h2>
                    <p>Join the best machine learning certification course and transform your tech career.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        <i class="fa-solid fa-sparkles"></i> Most Popular
                    </div>

                    <div class="pricing-header">
                        <h3>Advanced ML Certificate Package</h3>
                        <div class="price">Rs.31,000<small>+GST</small></div>
                        <p class="payment-note">60+ Hours of Dedicated Learning + Live Projects</p>
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> Live expert-led interactive sessions</li>
                        <li><i class="fa-solid fa-circle-check"></i> Python & Statistics Refresher included</li>
                        <li><i class="fa-solid fa-circle-check"></i> 60+ Hours of high-impact learning</li>
                        <li><i class="fa-solid fa-circle-check"></i> Real-life case studies (Aviation, Healthcare)</li>
                        <li><i class="fa-solid fa-circle-check"></i> Internship grade project & certification</li>
                        <li><i class="fa-solid fa-circle-check"></i> Resume building & Expert career guidance</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime access to session recordings</li>
                        <li><i class="fa-solid fa-circle-check"></i> 24/7 WhatsApp support group access</li>
                        <li><i class="fa-solid fa-circle-check"></i> Hyperparameter tuning & Pipeline module</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'machine-learning']) }}" class="btn btn-pricing">Enroll Now -
                        Secure Your Success</a>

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
                        <h2>Rs. 11L+</h2>
                        <p>Average Salary in Bangalore</p>
                    </div>
                    <div class="stat-card">
                        <h2>60+</h2>
                        <p>Hours of Learning</p>
                    </div>
                    <div class="stat-card">
                        <h2>100%</h2>
                        <p>Practical Implementation</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="industries-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>Which Industries Use Machine Learning?</h2>
                    <p>Enrolling in the best machine learning course can open doors to career opportunities in various
                        industries, such as:</p>
                </div>

                <div class="industries-grid" id="industriesCarousel">
                    <div class="industry-card fade-in-up">
                        <div class="industry-image">
                            <img src="{{ ('images/healthcare.jpeg') }}" alt="Healthcare Machine Learning">
                        </div>
                        <h3>Healthcare</h3>
                        <p>Disease prediction, drug discovery, personalized treatments.</p>
                    </div>

                    <div class="industry-card fade-in-up">
                        <div class="industry-image">
                            <img src="{{('images/finacial.jpeg')}}" alt="Finance Machine Learning">
                        </div>
                        <h3>Finance</h3>
                        <p>Fraud detection, risk assessment, algorithmic trading.</p>
                    </div>

                    <div class="industry-card fade-in-up">
                        <div class="industry-image">
                            <img src="{{ ('images/retail.jpeg') }}" alt="Retail E-commerce Machine Learning">
                        </div>
                        <h3>Retail & E-commerce</h3>
                        <p>Customer recommendations, inventory forecasting.</p>
                    </div>

                    <div class="industry-card fade-in-up">
                        <div class="industry-image">
                            <img src="{{ ('images/trans.jpeg') }}" alt="Transportation Machine Learning">
                        </div>
                        <h3>Transportation</h3>
                        <p>Self-driving cars, traffic prediction.</p>
                    </div>

                    <div class="industry-card fade-in-up">
                        <div class="industry-image">
                            <img src="{{ ('images/agri.jpeg') }}" alt="Agriculture Machine Learning">
                        </div>
                        <h3>Agriculture</h3>
                        <p>Crop monitoring, automated harvesting.</p>
                    </div>
                </div>

                <div class="carousel-nav">
                    <button class="carousel-btn prev" id="prevBtn">
                        <i class="fa-solid fa-chevron-left"></i>
                    </button>
                    <button class="carousel-btn next" id="nextBtn">
                        <i class="fa-solid fa-chevron-right"></i>
                    </button>
                </div>
            </div>
        </section>

        {{-- tranding Course --}}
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
                    <p>Clear your doubts about the Machine Learning with Python program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What are the prerequisites for this course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>A basic understanding of Python, linear algebra, and statistics is essential. If you
                                need to catch up, we provide a Python refresher to get you started.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Which industries will I learn to apply ML in?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>You'll work on real-life case studies across Media, Healthcare, Social Media, Aviation,
                                and Fintech sectors.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Does this course cover Deep Learning and Neural Networks?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>The course focuses on Machine Learning foundations, but covers advanced ensemble
                                techniques and provides the necessary groundwork for Deep Learning.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Is the internship project included in the fee?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, our course includes internship-grade projects and certification at no additional
                                cost beyond the enrollment fee.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Will I be able to build my own ML apps?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, by the end of the course, you will be able to create, evaluate, and optimize
                                your own machine learning models and pipelines.</p>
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
                <a href="{{ route('enroll', ['course' => 'machine-learning']) }}"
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