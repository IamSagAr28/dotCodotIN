@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product Based Placement-Oriented Training | Li-Mat Soft Solutions</title>
    <meta name="description"
        content="Master Data Structures and Algorithms with our comprehensive 6-month crash course to excel in your technical interviews with ease.">
    <link rel="stylesheet" href="{{('css/style.css') }}">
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
                        Top Tier Placement Track
                    </div>
                    <h1 class="pbc-title fade-in-up">
                        Product Based <br>
                        <span class="gradient-accent text-glow">Placement Training</span>
                    </h1>
                    <p class="pbc-subtitle fade-in-up delay-1">
                        A focused ecosystem for software engineers aiming at FAANG, top-tier product startups, and deep
                        tech roles.
                    </p>
                    <div class="pbc-cta-group fade-in-up delay-2">
                        <a href="{{ route('enroll', ['course' => 'product-based-companies']) }}"
                            class="btn btn-primary btn-glow-y">Start Your Journey <i class="fa-solid fa-bolt"></i></a>
                        <a href="#curriculum" class="btn btn-outline-white">View Curriculum</a>
                    </div>
                    <div class="pbc-hero-trust fade-in-up delay-3">
                        <p>Trusted by students placed at:</p>
                        <div class="trust-icons">
                            <i class="fa-brands fa-amazon"></i>
                            <i class="fa-brands fa-google"></i>
                            <i class="fa-brands fa-microsoft"></i>
                            <i class="fa-brands fa-apple"></i>
                            <i class="fa-brands fa-meta"></i>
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
                                <div class="file-name">CareerOptimizer.cpp</div>
                            </div>
                            <div class="pbc-ide-body">
                                <code>
                                                <span class="keyword">class</span> <span class="class">FutureCandidate</span> {<br>
                                                &nbsp;&nbsp;<span class="keyword">void</span> <span class="func">optimizePath</span>() {<br>
                                                &nbsp;&nbsp;&nbsp;&nbsp;<span class="type">auto</span> <span class="var">skills</span> = <span class="string">"Advanced DSA + HLD"</span>;<br>
                                                &nbsp;&nbsp;&nbsp;&nbsp;<span class="keyword">while</span>(<span class="var">dream_company</span> <span class="op">!=</span> <span class="var">REACHED</span>) {<br>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="var">practice</span>(); <span class="comment">// 6 Months Track</span><br>
                                                &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<span class="var">mentorSupport</span>.<span class="func">get</span>();<br>
                                                &nbsp;&nbsp;&nbsp;&nbsp;}<br>
                                                &nbsp;&nbsp;}<br>
                                                };
                                            </code>
                            </div>
                        </div>

                        <!-- Floating Stat Cards -->
                        <div class="pbc-stat-card pbc-stat-1 float-animation">
                            <div class="stat-icon"><i class="fa-solid fa-rocket"></i></div>
                            <div class="stat-text">
                                <span class="stat-val">45 LPA+</span>
                                <span class="stat-label">Max. CTC</span>
                            </div>
                        </div>

                        <div class="pbc-stat-card pbc-stat-2 float-animation-delayed">
                            <div class="stat-icon"><i class="fa-solid fa-users-gear"></i></div>
                            <div class="stat-text">
                                <span class="stat-val">1:1 Mentorship</span>
                                <span class="stat-label">Industry Experts</span>
                            </div>
                        </div>

                        <div class="glow-orb"></div>
                    </div>
                </div>
            </div>
        </section>

        <section class="unique-features">
            <div class="container">
                <!-- Section Heading -->
                <div class="section-header text-center fade-in-up">
                    <h2>What You’ll Gain Here</h2>
                    <p>Master the core concepts and advanced techniques that top tech companies look for in candidates.
                    </p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-code-branch"></i></div>
                        <h3>Interview-Oriented DSA</h3>
                        <p>Master the exact data structures and problem patterns that FAANG and top product companies
                            test in every hiring round.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-microchip"></i></div>
                        <h3>Product Architecture</h3>
                        <p>Design scalable systems the way product companies like Google and Amazon do — covering HLD,
                            LLD, and real-world trade-offs.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-trophy"></i></div>
                        <h3>Problem Solving Practice</h3>
                        <p>Crack placement rounds with targeted practice on LeetCode, company-specific OAs, and timed
                            mock coding assessments.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-users-viewfinder"></i></div>
                        <h3>Mock Interviews</h3>
                        <p>Simulated technical rounds with industry experts from FAANG companies.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-file-invoice"></i></div>
                        <h3>Resume & Portfolio</h3>
                        <p>Crafting high-impact resumes and building projects that stand out to recruiters.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><i class="fa-solid fa-comment-dots"></i></div>
                        <h3>Personalized Feedback</h3>
                        <p>One-on-one sessions to identify weak areas and provide actionable interview goals.</p>
                    </div>
                </div>
            </div>
        </section>

        <!-- ===== WHY ENROLL SECTION ===== -->
        <section class="why-enroll-section">
            <!-- Decorative BG elements -->
            <div class="we-bg-orb we-orb-1"></div>
            <div class="we-bg-orb we-orb-2"></div>

            <div class="container">

                <!-- Section badge + heading -->
                <div class="we-header fade-in-up">
                    <span class="we-label"><i class="fa-solid fa-fire-flame-curved"></i> Why Enroll</span>
                    <h2>Why Should You Enroll<br><span class="gradient-accent">In This Program?</span></h2>
                    <p class="we-subtitle">Designed to transform ambitious engineers into dream-company candidates —
                        with mentorship, rigour, and real outcomes.</p>
                </div>

                <!-- Main two-column layout -->
                <div class="we-body">

                    <!-- LEFT COLUMN — highlights -->
                    <div class="we-left fade-in-up">

                        <div class="we-highlight-card">
                            <div class="we-highlight-icon"><i class="fa-solid fa-rocket"></i></div>
                            <div class="we-highlight-text">
                                <span class="we-highlight-val">Top LPA Offers</span>
                                <span class="we-highlight-desc">Our students have bagged whopping salary packages at
                                    leading product companies</span>
                            </div>
                        </div>

                        <div class="we-highlight-card">
                            <div class="we-highlight-icon"><i class="fa-solid fa-brain"></i></div>
                            <div class="we-highlight-text">
                                <span class="we-highlight-val">Dedicated Mentors</span>
                                <span class="we-highlight-desc">Industry veterans who keep you motivated, on track and
                                    interview-ready at all times</span>
                            </div>
                        </div>

                        <div class="we-highlight-card">
                            <div class="we-highlight-icon"><i class="fa-solid fa-layer-group"></i></div>
                            <div class="we-highlight-text">
                                <span class="we-highlight-val">Proven Curriculum</span>
                                <span class="we-highlight-desc">DSA · Advanced Data Structures · Competitive Programming
                                    — everything top companies test</span>
                            </div>
                        </div>

                        <div class="we-highlight-card">
                            <div class="we-highlight-icon"><i class="fa-solid fa-handshake-angle"></i></div>
                            <div class="we-highlight-text">
                                <span class="we-highlight-val">1-on-1 Mentorship</span>
                                <span class="we-highlight-desc">Mock interviews, personalised practice sessions and
                                    real-time feedback loops</span>
                            </div>
                        </div>

                        <!-- Target companies strip -->
                        <div class="we-companies fade-in-up">
                            <p class="we-companies-label">Train to crack</p>
                            <div class="we-company-badges">
                                <span class="company-badge"><i class="fa-brands fa-microsoft"></i> Microsoft</span>
                                <span class="company-badge"><i class="fa-brands fa-google"></i> Google</span>
                                <span class="company-badge"><i class="fa-brands fa-amazon"></i> Amazon</span>
                                <span class="company-badge"><i class="fa-brands fa-meta"></i> Meta</span>
                                <span class="company-badge"><i class="fa-brands fa-apple"></i> Apple</span>
                                <span class="company-badge"><i class="fa-solid fa-n"></i> Netflix</span>
                                <span class="company-badge"><i class="fa-solid fa-s"></i> SAP</span>
                            </div>
                        </div>
                    </div>

                    <!-- RIGHT COLUMN — content paragraphs -->
                    <div class="we-right fade-in-up delay-1">

                        <div class="we-content-block">
                            <div class="we-content-icon"><i class="fa-solid fa-bullseye"></i></div>
                            <div>
                                <h4>A Career-Defining Edge</h4>
                                <p>Placement-oriented training is an essential component of any software engineer's
                                    career. It allows individuals to learn the necessary skills to compete and be
                                    successful in the highly competitive market for product-based companies. It is not
                                    easy to crack these companies, but with the right training, anyone can gain the
                                    technical knowledge required to be successful. Our mentors make sure to keep you
                                    motivated every step of the way.</p>
                            </div>
                        </div>

                        <div class="we-content-block">
                            <div class="we-content-icon"><i class="fa-solid fa-code"></i></div>
                            <div>
                                <h4>Comprehensive & Rigorous Training</h4>
                                <p>The placement-oriented training program offers comprehensive and rigorous training to
                                    prepare software engineers for the recruitment process of product-based companies
                                    such as Microsoft, Google, Amazon, Netflix, Meta, Apple, and SAP. The program covers
                                    data structures and algorithms, advanced data structures, and competitive
                                    programming — all essential for getting recruited into these prestigious companies.
                                </p>
                            </div>
                        </div>

                        <div class="we-content-block">
                            <div class="we-content-icon"><i class="fa-solid fa-chalkboard-user"></i></div>
                            <div>
                                <h4>Expert Instructors. Real Support.</h4>
                                <p>The instructors at the program are experienced professionals with in-depth knowledge
                                    who provide guidance and support throughout. They help students understand topics
                                    and apply them to their advantage. The program also provides mock interviews,
                                    one-on-one mentorship, and practice sessions to prepare applicants for the actual
                                    recruitment process.</p>
                            </div>
                        </div>

                        <div class="we-content-block">
                            <div class="we-content-icon"><i class="fa-solid fa-chart-line"></i></div>
                            <div>
                                <h4>Your Future Starts Here</h4>
                                <p>Our comprehensive Placement Preparation Course for CSE is designed to skyrocket your
                                    success. Dive into essential algorithms, data structures, and coding practices while
                                    mastering problem-solving techniques. Our expert-led sessions ensure you're
                                    well-equipped for technical interviews. Get ahead in the competitive tech world with
                                    our proven curriculum and guidance.</p>
                            </div>
                        </div>

                        <!-- CTA strip -->
                        <div class="we-cta-strip fade-in-up delay-2">
                            <div class="we-cta-text">
                                <i class="fa-solid fa-star"></i>
                                <span>Join our Placement Preparation Course for CSE and secure your dream job in
                                    top-tier companies.</span>
                            </div>
                            <a href="{{ route('enroll', ['course' => 'product-based-companies']) }}"
                                class="btn btn-primary btn-glow-y we-cta-btn">Enroll Now <i
                                    class="fa-solid fa-arrow-right"></i></a>
                        </div>

                    </div>
                </div>
            </div>
        </section>
        <!-- ===== END WHY ENROLL SECTION ===== -->

        <!-- ===== LI-MAT HELP SECTION ===== -->
        <section class="limat-help-section">
            <div class="lh-top-border"></div>

            <div class="container">

                <!-- Heading block -->
                <div class="lh-header fade-in-up">
                    <span class="lh-label"><i class="fa-solid fa-handshake"></i> Our Support</span>
                    <h2>How Can <span class="gradient-accent">LI-MAT Soft Solutions</span> Help?</h2>
                    <p class="lh-subtitle">We help you in various ways throughout your preparation for product-based
                        companies — from day one until you land your dream offer.</p>
                </div>

                <!-- Central hero icon band -->
                <div class="lh-center-band fade-in-up">
                    <div class="lh-band-inner">
                        <div class="lh-band-icon">
                            <i class="fa-solid fa-building-columns"></i>
                        </div>
                        <div class="lh-band-text">
                            <h3>360° Placement Preparation — Built Around <em>You</em></h3>
                            <p>From expert mentors to mock interview loops and personalized problem sets, every element
                                of our program is engineered to get you hired at top product-based companies like
                                Microsoft, Google, Amazon & more.</p>
                        </div>
                        <div class="lh-band-stat">
                            <div class="lh-stat-item">
                                <span class="lh-stat-num">6+</span>
                                <span class="lh-stat-lbl">Months Program</span>
                            </div>
                            <div class="lh-stat-divider"></div>
                            <div class="lh-stat-item">
                                <span class="lh-stat-num">1:1</span>
                                <span class="lh-stat-lbl">Mentorship</span>
                            </div>
                            <div class="lh-stat-divider"></div>
                            <div class="lh-stat-item">
                                <span class="lh-stat-num">100%</span>
                                <span class="lh-stat-lbl">Support</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Perks grid -->
                <div class="lh-perks-grid">

                    <div class="lh-perk-card fade-in-up">
                        <div class="lh-perk-icon-wrap">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div class="lh-perk-body">
                            <h4>Industry-Experienced Experts</h4>
                            <p>Learn directly from professionals who have worked at and cracked interviews with top
                                product-based companies.</p>
                        </div>
                        <div class="lh-perk-num">01</div>
                    </div>

                    <div class="lh-perk-card fade-in-up">
                        <div class="lh-perk-icon-wrap">
                            <i class="fa-solid fa-person-chalkboard"></i>
                        </div>
                        <div class="lh-perk-body">
                            <h4>Real-Life Mentors</h4>
                            <p>Work with mentors who have been in your shoes — they know the challenges and inspire you
                                to push through every obstacle.</p>
                        </div>
                        <div class="lh-perk-num">02</div>
                    </div>

                    <div class="lh-perk-card fade-in-up">
                        <div class="lh-perk-icon-wrap">
                            <i class="fa-solid fa-desktop"></i>
                        </div>
                        <div class="lh-perk-body">
                            <h4>Doubt Support via Screen-Sharing</h4>
                            <p>Stuck on a problem? Get live, real-time doubt resolution through one-on-one
                                screen-sharing sessions with our experts.</p>
                        </div>
                        <div class="lh-perk-num">03</div>
                    </div>

                    <div class="lh-perk-card fade-in-up">
                        <div class="lh-perk-icon-wrap">
                            <i class="fa-solid fa-circle-nodes"></i>
                        </div>
                        <div class="lh-perk-body">
                            <h4>Mock Interviews &amp; Tests</h4>
                            <p>Simulate the real hiring process with timed mock interviews and online assessment tests
                                modelled on actual company patterns.</p>
                        </div>
                        <div class="lh-perk-num">04</div>
                    </div>

                    <div class="lh-perk-card fade-in-up">
                        <div class="lh-perk-icon-wrap">
                            <i class="fa-solid fa-comments"></i>
                        </div>
                        <div class="lh-perk-body">
                            <h4>Guidance &amp; Feedback Sessions</h4>
                            <p>Receive in-depth feedback on performance, personalized interview problems, and strategic
                                guidance tailored to your profile.</p>
                        </div>
                        <div class="lh-perk-num">05</div>
                    </div>

                    <div class="lh-perk-card fade-in-up">
                        <div class="lh-perk-icon-wrap">
                            <i class="fa-solid fa-certificate"></i>
                        </div>
                        <div class="lh-perk-body">
                            <h4>Industry-Recognized Certification</h4>
                            <p>Complete the program and earn a certificate from LI-MAT Soft Solutions, validating your
                                skills to every future employer.</p>
                        </div>
                        <div class="lh-perk-num">06</div>
                    </div>

                </div>
            </div>

            <!-- Background decoration -->
            <div class="lh-bg-grid"></div>
        </section>
        <!-- ===== END LI-MAT HELP SECTION ===== -->

        <!-- ===== CURRICULUM SECTION ===== -->
        <section id="curriculum" class="curriculum-section">
            <div class="container">
                <div class="curriculum-header text-center fade-in-up">
                    <span class="curriculum-label"><i class="fa-solid fa-book-open"></i> Mastery Path</span>
                    <h2>What will you <span class="gradient-accent text-glow">learn?</span></h2>
                    <p class="curriculum-subtitle">Our 360° syllabus is engineered to cover every critical domain tested
                        by FAANG and top product companies.</p>
                </div>

                <div class="curriculum-grid">
                    <!-- Row 1 -->
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-code"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Programming refresher</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Complexity Analysis</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-brackets-curly"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Arrays and strings</span>
                    </div>
                    <!-- Row 2 -->
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-cubes"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">OOP Concepts</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-brain"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Problem Solving skills</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-rotate-left"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Recursion</span>
                    </div>
                    <!-- Row 3 -->
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-list-ol"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Linear Data structures</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-puzzle-piece"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Dynamic Programming</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-coins"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Greedy algorithms</span>
                    </div>
                    <!-- Row 4 -->
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-undo"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Backtracking</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-scissors"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Divide and Conquer</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-layer-group"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Heap</span>
                    </div>
                    <!-- Row 5 -->
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-file-invoice"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Resume Guidance</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-users-viewfinder"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Mock Interviews</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-magnifying-glass-chart"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Range Query</span>
                    </div>
                    <!-- Row 6 -->
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-mask"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Bit Masking</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-gears"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Algorithms</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-vial-circle-check"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Tests and Assessments</span>
                    </div>
                    <!-- Row 7 -->
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-hashtag"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Hashing and mapping</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-binary"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Bit manipulation</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-tree"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Trees</span>
                    </div>
                    <!-- Row 8 -->
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-ranking-star"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Priority Queues</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-network-wired"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Tries</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-table-list"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">HashMap</span>
                    </div>
                    <!-- Row 9 -->
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-calculator"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Number theory</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-link-slash"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Disjoint set</span>
                    </div>
                    <div class="curriculum-item fade-in-up">
                        <div class="curr-icon"><i class="fa-solid fa-chess"></i></div>
                        <span class="curr-name" style="color:rgb(99, 93, 93)">Game theory</span>
                    </div>
                </div>

                <!-- Specialized Curriculum CTA -->
                <div class="curriculum-cta-block fade-in-up">
                    <div class="curr-cta-inner">
                        <div class="curr-cta-content">
                            <h3>Accelerate Your Tech Career</h3>
                            <p>Want to learn from highly skilled industry experts and ace your careers in the top
                                product-based companies? Hurry up and register to land your dream job.</p>
                        </div>
                        <div class="curr-cta-action">
                            <a href="{{ route('enroll', ['course' => 'product-based-companies']) }}"
                                class="btn btn-primary btn-glow-y">Enroll Today <i
                                    class="fa-solid fa-bolt-lightning"></i></a>
                        </div>
                    </div>
                    <div class="curr-cta-decoration"></div>
                </div>
                <br><br>
                <div class="conculsions" >
                    <h2>Conclusion</h2>
                    <p>Placement-oriented training provides an invaluable opportunity to acquire the skills and knowledge
                        necessary to obtain a job in a product-based company such as Microsoft, Google, Amazon, Netflix,
                        Meta, Apple, or SAP. The training helps learners to become well-acquainted with the core technical
                        competencies required for success in these competitive job markets. It covers a range of topics such
                        as data structures and algorithms, advanced data structures, and competitive programming. With
                        practice in online competitive programming platforms, expert guidance, Data structures and
                        algorithms interview questions, mock interviews and a bold resume, students are meant to crack any
                        dream job.</p>
                        <br>

                    <p>Best data structures and algorithms course are fundamental topics that are covered in
                        placement-oriented training. This area provides an understanding of the basics of algorithms,
                        including complexity analysis, sorting algorithms, and searching algorithms. Students also get
                        hands-on practice in implementing these algorithms in real time. Advanced data structures, such as
                        Binary Search Trees, Heaps, and Graphs, are also covered.</p>
                        <br>

                    <p>Competitive programming is another key topic in placement-oriented training. This area teaches
                        students how to solve complex programming problems by understanding and applying a wide range of
                        problem-solving techniques. Students learn how to solve problems efficiently and how to identify the
                        most efficient solution in a time-bound environment.</p>
                </div>
            </div>
        </section>
        <!-- ===== END CURRICULUM SECTION ===== -->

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

        <section class="conclusion-section">
            <div class="container">
                <div class="conclusion-grid">
                    <div class="conclusion-text-content fade-in-left">
                        <span class="conclusion-label">Your Future in Tech</span>
                        <h2>Empowering Your <br><span class="gradient-accent">Career Growth</span></h2>
                        <p class="conclusion-main-para">
                            Placement-oriented training is a transformative opportunity to acquire the technical
                            competencies required by giants like Microsoft, Google, and Amazon. By mastering Algorithms,
                            System Design, and Competitive Programming, you prepare yourself for the most rigorous
                            hiring tracks in the global market.
                        </p>

                        <div class="conclusion-highlights">
                            <div class="conclusion-highlight-item">
                                <i class="fa-solid fa-code-merge"></i>
                                <h4>Advanced Mastery</h4>
                                <p>From Sorting to Graphs, we cover the full spectrum of DSA patterns.</p>
                            </div>
                            <div class="conclusion-highlight-item">
                                <i class="fa-solid fa-stopwatch"></i>
                                <h4>Strategic Efficiency</h4>
                                <p>Learn to solve complex problems with optimal time-bound performance.</p>
                            </div>
                        </div>
                    </div>

                    <div class="conclusion-visual fade-in-right">
                        <div class="conclusion-card">
                            <h3>Ready for Success?</h3>
                            <p>Elevate your programming prowess with our hands-on Python Data Structures and Algorithms
                                course. Solve real-world challenges and gain a competitive edge in coding interviews.
                            </p>
                            <a href="{{ route('enroll', ['course' => 'product-based-companies']) }}"
                                class="btn btn-primary btn-glow-y">Get Started Now <i class="fa-solid fa-rocket"></i></a>
                        </div>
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
                <span class="cta-label">START YOUR DEVELOPMENT JOURNEY</span>
                <h2>Be future ready, start learning</h2>
                <a href="{{ route('enroll', ['course' => 'product-based-companies']) }}"
                    class="btn btn-primary btn-large cta-enroll-btn">Enroll Now</a>
            </div>
        </section>

        <section class="compliances-section">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 style="color:black">Our Compliances</h2>
                </div>

                <div class="compliances-wrapper fade-in-up">
                    <div class="compliances-container">
                       <div class="cert-grid">
                                <div class="cert-item"><img src="{{('images/cmm1.png') }}"
                                        alt="CMMI Level 3 Compliance Certificate">
                                </div>
                                <div class="cert-item"><img src="{{('images/iso.png') }}"
                                        alt="ISO/IEC 20000 Compliance Certificate">
                                </div>
                                <div class="cert-item"><img src="{{('images/iso1.png') }}"
                                        alt="ISO/IEC 27001 Compliance Certificate">
                                </div>
                                <div class="cert-item"><img src="{{('images/iso1.png') }}"
                                        alt="ISO 9001 Compliance Certificate">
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