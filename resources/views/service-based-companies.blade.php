@extends('layouts.app')

@section('head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Service Based Companies Placement Training | Li-Mat Soft Solutions</title>
    <meta name="description"
        content="Prepare for top service-based companies like TCS, Infosys, Capgemini, and Accenture with our placement-oriented training program.">
    <link rel="stylesheet" href="{{ ('css/style.css') }}">
    <!-- Google Fonts: Montserrat & Open Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{('css/pbc-modern.css') }}">
@endsection

@section('content')
    <main>
        <section class="hero pbc-hero-section">
            <div class="pbc-hero-background">
                <img src="{{ asset('assets/pbc_hero_bg.png') }}" alt="Modern Tech Background" class="bg-img">
                <div class="mesh-overlay"></div>
                <div class="digital-noise"></div>
            </div>

            <div class="container pbc-hero-container">
                <div class="pbc-hero-content">
                    <div class="pbc-badge fade-in">
                        <span class="dot"></span>
                        Service Tracking Placement Track
                    </div>
                    <h1 class="pbc-title fade-in-up">
                        Service Based <br>
                        <span class="gradient-accent text-glow">Placement Training</span>
                    </h1>
                    <p class="pbc-subtitle fade-in-up delay-1">
                        Comprehensive program designed to prepare students to crack competitive exams and interviews at top
                        service-based companies like TCS, Infosys, and Accenture.
                    </p>
                    <div class="pbc-cta-group fade-in-up delay-2">
                        <a href="{{ route('enroll', ['course' => 'service-based-companies']) }}"
                            class="btn btn-primary btn-glow-y">Start Your Journey <i class="fa-solid fa-bolt"></i></a>
                        <a href="#curriculum" class="btn btn-outline-white">View Curriculum</a>
                    </div>
                    <div class="pbc-hero-trust fade-in-up delay-3">
                        <p>Prepare for recruitment processes of:</p>
                        <div class="trust-icons">
                            <span>TCS</span>
                            <span>Infosys</span>
                            <span>Capgemini</span>
                            <span>Cognizant</span>
                            <span>Accenture</span>
                        </div>
                    </div>
                </div>

                <div class="pbc-hero-visual fade-in-right">
                    <div class="pbc-visual-wrapper">
                        <div class="pbc-ide-mockup glass-morphism">
                            <div class="pbc-ide-header">
                                <div class="window-dots">
                                    <span class="dot red"></span>
                                    <span class="dot yellow"></span>
                                    <span class="dot green"></span>
                                </div>
                                <div class="file-name">AptitudeMaster.py</div>
                            </div>
                            <div class="pbc-ide-body">
                                <code>
                                        <span class="keyword">def</span> <span class="func">prepare_candidate</span>():<br>
                                        &nbsp;&nbsp;<span class="var">modules</span> = [<span class="string">"Aptitude"</span>, <span class="string">"Reasoning"</span>, <span class="string">"Verbal"</span>, <span class="string">"Coding"</span>]<br>
                                        &nbsp;&nbsp;<span class="keyword">for</span> <span class="var">module</span> <span class="keyword">in</span> <span class="var">modules</span>:<br>
                                        &nbsp;&nbsp;&nbsp;&nbsp;<span class="var">candidate</span>.<span class="func">master</span>(<span class="var">module</span>)<br>
                                        &nbsp;&nbsp;<span class="var">candidate</span>.<span class="func">mock_interview</span>()<br>
                                        &nbsp;&nbsp;<span class="keyword">return</span> <span class="string">"HIRED!"</span>
                                    </code>
                            </div>
                        </div>
                        <div class="pbc-stat-card pbc-stat-1 float-animation">
                            <div class="stat-icon"><i class="fa-solid fa-award"></i></div>
                            <div class="stat-text">
                                <span class="stat-val">100%</span>
                                <span class="stat-label">Preparation</span>
                            </div>
                        </div>
                        <div class="glow-orb"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="unique-features">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2>What is Placement-Oriented Training?</h2>
                    <p>A comprehensive program designed to prepare students for top service-based companies like TCS NQT,
                        Infosys, Capgemini, Cognizant, Accenture, and Deloitte.</p>
                </div>
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-brain"></i></div>
                        <h3>Aptitude & Reasoning</h3>
                        <p>Master quantitative aptitude, logical reasoning, and verbal ability modules to crack written
                            tests.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-code"></i></div>
                        <h3>Technical Preparation</h3>
                        <p>Deep dive into data structures, programming skills, and core computer science fundamentals.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-comments"></i></div>
                        <h3>Mock Interviews</h3>
                        <p>Gain confidence with personalized guidance and simulated interview sessions with industry
                            experts.</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- What is “placement-oriented training” for service-based companies? --}}

        <div class="pot-companies">
            <h1>What is “placement-oriented training” for<br> service-based companies?</h1>
            <div class="p">
                <p>Placement-oriented training for service-based companies is a comprehensive program designed to prepare
                students to crack competitive exams and interviews at the top service-based companies. These companies
                include TCS NQT, Infosys, Capgemini, Cognizant, Accenture, and Deloitte, among others. The program includes
                various modules, such as data structures, aptitude, reasoning, and verbal and mock interviews, to help
                students gain a competitive edge over other candidates. The training also helps them understand the
                recruitment process and the expectations of these companies. The students are taught how to solve problems
                quickly and accurately, which can help them score better in exams and interviews. They are also given tips
                and strategies to answer questions confidently and successfully. The comprehensive Courses with job
                placement training ensures that the students can get placed in the best service-based companies.</p>
            </div>
        </div>

        {{-- --}}

        <section class="why-enroll-section">
            <div class="we-bg-orb we-orb-1"></div>
            <div class="we-bg-orb we-orb-2"></div>
            <div class="container">
                <div class="we-header fade-in-up">
                    <span class="we-label"><i class="fa-solid fa-fire-flame-curved"></i> Why Enroll</span>
                    <h2>Why Should You Enroll<br><span class="gradient-accent">In This Program?</span></h2>
                    <p class="we-subtitle">Placement-oriented training allows students to develop their skills and learn the
                        interview process of top service-based companies.</p>
                </div>
                <div class="we-body">
                    <div class="we-left fade-in-up">
                        <div class="we-highlight-card">
                            <div class="we-highlight-icon"><i class="fa-solid fa-bullseye"></i></div>
                            <div class="we-highlight-text">
                                <span class="we-highlight-val">TCS NQT Prep</span>
                                <span class="we-highlight-desc">Specific training for TCS recruitment processes.</span>
                            </div>
                        </div>
                        <div class="we-highlight-card">
                            <div class="we-highlight-icon"><i class="fa-solid fa-laptop-code"></i></div>
                            <div class="we-highlight-text">
                                <span class="we-highlight-val">Infosys & Capgemini</span>
                                <span class="we-highlight-desc">Crack HackwithInfy and other specialized drives.</span>
                            </div>
                        </div>
                        <div class="we-highlight-card">
                            <div class="we-highlight-icon"><i class="fa-solid fa-user-check"></i></div>
                            <div class="we-highlight-text">
                                <span class="we-highlight-val">Mock Tests</span>
                                <span class="we-highlight-desc">Regular assessments to track your progress and
                                    confidence.</span>
                            </div>
                        </div>
                    </div>
                    <div class="we-right fade-in-up delay-1">
                        <div class="we-content-block">
                            <div class="we-content-icon"><i class="fa-solid fa-chart-line"></i></div>
                            <div>
                                <h4>A Competitive Edge</h4>
                                <p>The program includes various modules such as data structures, aptitude, reasoning, and
                                    verbal ability to help students gain a competitive edge. It ensures students can get
                                    placed in the best service-based companies.</p>
                            </div>
                        </div>
                        <div class="we-content-block">
                            <div class="we-content-icon"><i class="fa-solid fa-shield-halved"></i></div>
                            <div>
                                <h4>Personalized Guidance</h4>
                                <p>We providing personalized guidance and mock interviews to build the confidence and
                                    aptitude of every candidate. Stand out in the competitive job market with our Best
                                    course with placement.</p>
                            </div>
                        </div>
                        <div class="we-cta-strip fade-in-up delay-2">
                            <div class="we-cta-text">
                                <i class="fa-solid fa-star"></i>
                                <span>Kickstart your career at top service-based companies and become a pioneer.</span>
                            </div>
                            <a href="{{ route('enroll', ['course' => 'service-based-companies']) }}"
                                class="btn btn-primary btn-glow-y we-cta-btn">Enroll Now <i
                                    class="fa-solid fa-arrow-right"></i></a>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section class="limat-help-section">
            <div class="lh-top-border"></div>
            <div class="container">
                <div class="lh-header fade-in-up">
                    <span class="lh-label"><i class="fa-solid fa-handshake"></i> How We Help</span>
                    <h2>How Can <span class="gradient-accent">LI-MAT Soft Solutions</span> Help?</h2>
                </div>
                <div class="lh-perks-grid">
                    <div class="lh-perk-card fade-in-up">
                        <div class="lh-perk-icon-wrap"><i class="fa-solid fa-user-tie"></i></div>
                        <div class="lh-perk-body">
                            <h4>Industry Experts</h4>
                            <p>Learn from industry-experienced experts and real-life mentors.</p>
                        </div>
                    </div>
                    <div class="lh-perk-card fade-in-up">
                        <div class="lh-perk-icon-wrap"><i class="fa-solid fa-headset"></i></div>
                        <div class="lh-perk-body">
                            <h4>Doubt Support</h4>
                            <p>Real-time support through screen-sharing for complex problems.</p>
                        </div>
                    </div>
                    <div class="lh-perk-card fade-in-up">
                        <div class="lh-perk-icon-wrap"><i class="fa-solid fa-medal"></i></div>
                        <div class="lh-perk-body">
                            <h4>Certification</h4>
                            <p>Earn an industry-recognized certification upon completion.</p>
                        </div>
                    </div>
                </div>
            </div>
        </section>

        <section id="curriculum" class="curriculum-section">
            <div class="container">
                
                 <h1 style="color: white;font-size:40px;font-weight:700;">What Will You Learn?</h1>
                 <h2 style="text-align: center; margin-top: -30px; color: white;font-size:26px;font-weight:700;">Course Curriculum</h2>
                 <br><br>

                <div class="curriculum-grid">
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-calculator"></i></div>
                        <span class="curr-name" style="color:#555">Quantitative Aptitude I </span>
                    </div>

                      <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-calculator"></i></div>
                        <span class="curr-name" style="color:#555">Quantitative Aptitude II</span>
                    </div>

                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-language"></i></div>
                        <span class="curr-name" style="color: #555">Verbal Ability</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-puzzle-piece"></i></div>
                        <span class="curr-name" style="color:#555">Logical Reasoning</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-code"></i></div>
                        <span class="curr-name" style="color:#555">Coding and Technical Interview Prep</span>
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

        <section class="final-cta">
            <div class="container text-center fade-in-up">
                <h2>Ready to Crack Your Dream Company?</h2>
                <a href="{{ route('enroll', ['course' => 'service-based-companies']) }}"
                    class="btn btn-primary btn-large cta-enroll-btn">Enroll Now</a>
            </div>
        </section>

        {{-- What companies you will be able to crack? --}}
          {{-- <div class="companies-section">
    <h2>What companies you will be able to crack?</h2>

    <div class="companies-grid">

        <div class="company-card">
            <img src="{{ ('images/infosys.png') }}" alt="Company 1">
        </div>

        <div class="company-card">
            <img src="{{ ('images/wipro.png') }}" alt="Company 2">
        </div>

        <div class="company-card">
            <img src="{{ ('images/tcs.png') }}" alt="Company 3">
        </div>

        <div class="company-card">
            <img src="{{ ('images/conizant.jpeg') }}" alt="Company 4">
        </div>

    </div>


    {{-- company certificate --}}

     

    {{-- end --}}
{{-- </div> --}} 

 <section class="compliances-section" sty="background:blue">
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