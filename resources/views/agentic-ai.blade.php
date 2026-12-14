@extends('layouts.app')

@section('head')

    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agentic AI Engineering | Advanced Certification</title>
    <meta name="description"
        content="Transform from Python developer to Agentic AI Engineer. Advanced Certification in Agentic AI Engineering.">
    <link rel="stylesheet" href="{{('css/agentic-ai.css') }}">
    <link rel="stylesheet" href="{{ ('css/style.css') }}" <!-- Google Fonts: Outfit -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;700;800&display=swap" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

@endsection

@section('content')


    <main>
        {{-- <section class="hero">
            <div class="hero-background">
                <div class="circuit-pattern"></div>
                <div class="glow-effect"></div>
                <div class="ai-watermark">AI</div>
            </div>

            <div class="container hero-content">
                <div class="badge fade-in">
                    <span>🚀 v2.0 Curriculum Now Available</span>
                </div>

                <h1 class="fade-in-up">
                    Advanced Certification in <br>
                    <span class="highlight">Agentic AI Engineering</span>
                </h1>

                <p class="description fade-in-up delay-1">
                    Transform from Python developer to Agentic AI Engineer. Build
                    autonomous agents, master state management with LangGraph, and
                    deploy production-ready AI system.
                </p>

                <div class="cta-group fade-in-up delay-2">
                    <a href="{{ route('enroll', ['course' => 'ai-internship']) }}" class="btn btn-primary">Enroll Now <i
                            class="fa-solid fa-arrow-right"></i></a>
                    <a href="#" class="btn btn-secondary">Download Syllabus <i class="fa-solid fa-download"></i></a>
                </div>

                <div class="info-cards fade-in-up delay-3">
                    <div class="info-card">
                        <div class="icon-box">
                            <i class="fa-regular fa-clock"></i>
                        </div>
                        <div class="info-text">
                            <h3>3 Months Duration</h3>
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
                <div class="ai-watermark">Agentic Ai</div>
            </div>

            <div class="container hero-content">

                <!-- LEFT CONTENT -->
                <div class="hero-left">

                    <!-- Top Badge -->
                    <div class="badge fade-in" style="width: 500px">
                        <span style="font-size: 15px;">
                            🚀 v2.0 Curriculum Now Available
                        </span>
                    </div>

                    <!-- Main Heading -->

                    <h1 class="fade-in-up" style="
        font-size:36px;
        line-height: 1.15;
        font-weight: 800;
        margin: 18px 0 20px;
        white-space: nowrap;
        margin-left:-160px;
    ">
                        <span class="highlight">Agentic AI Engineering</span>
                    </h1>


                    <!-- Description -->
                    <p class="description fade-in-up delay-1" style="
                    font-size: 20px;
                    line-height: 1.7;
                    max-width: 650px;
                    margin-bottom: 25px;

                ">
                        Transform from Python developer to Agentic AI Engineer. Build
                        autonomous agents, master state management with LangGraph, and
                        deploy production-ready AI system.
                    </p>
                    <br>
                    <!-- Buttons -->
                    <div class="cta-group fade-in-up delay-2">
                        <a href="{{ route('enroll', ['course' => 'ai-internship']) }}" class="btn btn-primary">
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
                                    <p>3 Month Duration</p>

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
                                    Instructor-Led
                                </p>
                            </div>
                        </div>

                    </div>
                </div>


                <!-- RIGHT IMAGE -->


                <div class="image"
                    style="border-radius: 50%; border: 1px solid black; height: 450px;width:450px;margin-left:110px;">
                    <div class="ima">
                        <img src="{{ ('images/agentic.png') }}" alt="image">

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
                    <h2>What Makes This Course Unique</h2>
                    <p>Unlike Standard LLM courses focused on simple Chatbots, this curriculum emphasizes autonomous
                        agents, tool use, state management, and production observability</p>
                </div>

                <!-- Features Grid -->
                <div class="features-grid">
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/3593/3593452.png"
                                alt="Reasoning"></div>
                        <h3>Multi-Agent Systems</h3>
                        <p>Design Systems where Specialized agents collaborated using langGraph for complex task
                            orchestration.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/2641/2641409.png"
                                alt="Tool Use"></div>
                        <h3>Advanced RAG</h3>
                        <p>Build retrieval pipeline evaluated for accuracy using RAGAS with hybrid search and
                            re-ranking.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/3208/3208726.png"
                                alt="Orchestration"></div>
                        <h3>Production Observability</h3>
                        <p>Integrate tracing and debugging tools (LangSmith) to monitor agent decision-making in
                            real-time</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/944/944039.png"
                                alt="Autonomous"></div>
                        <h3>Secure Deployment</h3>
                        <p>Implement sandboxed code execution environment for data analysis agents in production.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/3201/3201558.png"
                                alt="Code"></div>
                        <h3>Autonomous Agents</h3>
                        <p>Moved beyond chatbots to build deterministic, auditable, and fault-tolerant AI systems.</p>
                    </div>
                    <div class="feature-card fade-in-up">
                        <div class="feature-icon"><img src="https://cdn-icons-png.flaticon.com/512/3593/3593452.png"
                                alt="Projects"></div>
                        <h3>Hands-On Projects</h3>
                        <p>Complete 3 major projects and a capstone, building real-world production-ready applications.
                        </p>
                    </div>
                </div>
            </div>
        </section>

        <section class="course-overview">
            <div class="container">
                <h2 class="text-center section-main-title">Agentic AI Overview</h2>
                <div class="course-overview-layout">
                    <div class="course-overview-image fade-in-up">
                        <img src="{{('images/agent.png') }}" alt="Agentic AI Training" style="height: 590px">
                    </div>
                    <div class="course-overview-content fade-in-up delay-1">
                        <h3>Build Autonomous AI Agents That Think & Act</h3>
                        <p>Master the next generation of AI technology - autonomous agents that can reason, plan, use tools,
                            and collaborate to solve complex problems. Learn production-grade frameworks used by leading AI
                            labs worldwide.</p>
                        <ul class="course-features">
                            <li><i class="fa-solid fa-check-circle"></i> LangChain & LangGraph Mastery</li>
                            <li><i class="fa-solid fa-check-circle"></i> Advanced RAG with Evaluation</li>
                            <li><i class="fa-solid fa-check-circle"></i> Multi-Agent Orchestration</li>
                            <li><i class="fa-solid fa-check-circle"></i> Tool Use & Autonomous Actions</li>
                            <li><i class="fa-solid fa-check-circle"></i> Production Deployment (CI/CD)</li>
                            {{-- <li><i class="fa-solid fa-check-circle"></i> 30-Day Guaranteed Internship</li> --}}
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
                    <p>A Structured 6-week journey from structured intelligence to production deployment with hands-on
                        projects at every stage.</p>
                </div>

                {{-- <div class="roadmap-container">
                    <div class="roadmap-grid">
                        <!-- Module 1 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-book-open"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Week 1</span>
                                    <h3>Module 1: Structured Intelligence & Observability</h3>
                                </div>
                            </div>
                            <p class="module-desc">Master Structured outputs with Pydantic, integrate LangSmith tracing,
                                advanced prompt architecture, and asynco patterns.</p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> Structured Output Engineering with
                                    Instructor
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Observability & Tracing with LangSmith
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Advanced Prompt Architecture & A/B
                                    testing
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Asyncio & Streaming Patterns</li>
                            </ul>
                        </div>

                        <!-- Module 2 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-snowflake"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Week 2</span>
                                    <h3>Module 2: Advanced Retrieval (RAG)</h3>
                                </div>
                            </div>
                            <p class="module-desc">Build hallucination-resistant Knowledge bases with metric-driven
                                evaluation, hybrid search, and re-ranking strategies.</p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> Advanced Indexing & HyDE Strategies</li>
                                <li><i class="fa-regular fa-circle-check"></i> RAG Evaluation with RAGAS</li>
                                <li><i class="fa-regular fa-circle-check"></i> Hybrid Search & Re-ranking with
                                    Cross-Encoders</li>
                                <li><i class="fa-regular fa-circle-check"></i> Project-1: The Auditable Assistant</li>
                            </ul>
                        </div>

                        <!-- Module 3 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-code-branch"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Week 3-4</span>
                                    <h3>Module 3: State Machines & Control Flow</h3>
                                </div>
                            </div>
                            <p class="module-desc">Move beyond fragile chains to robust, cyclic state graphs using
                                LangGraph
                                with conditional routing and self-correction.</p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> Graph Theory for Agents (Nodes, Edges,
                                    Routing)</li>
                                <li><i class="fa-regular fa-circle-check"></i> Cyclic Graphs & Self-Correction Loops
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Human-in-the-Loop (HITL) Workflows</li>
                                <li><i class="fa-regular fa-circle-check"></i> Project-2: The Supervisor Agent</li>
                            </ul>
                        </div>

                        <!-- Module 4 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-wrench"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Week 4-5</span>
                                    <h3>Module 4: Tool Use & Autonomous Actions</h3>
                                </div>
                            </div>
                            <p class="module-desc">Give agents the ability to interact with APIs, databases, and
                                executes
                                code in secure sandboxed environments.</p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> Robust Tool Engineering & Error Handling
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Dynamic Tool Selection from Large
                                    Libraries
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Secure Code Interpreter Implementation
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Project-3: The Data Scientist Agent</li>
                            </ul>
                        </div>

                        <!-- Module 5 -->
                        <div class="roadmap-card fade-in-up">
                            <div class="roadmap-header">
                                <div class="roadmap-icon"><i class="fa-solid fa-rocket"></i></div>
                                <div class="roadmap-title-area">
                                    <span class="week-label">Week 6</span>
                                    <h3>Module 5: Capstone & Production Deployment</h3>
                                </div>
                            </div>
                            <p class="module-desc">Build and deploy "The Omni-Assistant" with full observability,
                                streaming
                                UI, and automated CI/CD evaluation pipeline.</p>
                            <ul class="roadmap-list">
                                <li><i class="fa-regular fa-circle-check"></i> Semantic Router Architecture</li>
                                <li><i class="fa-regular fa-circle-check"></i> Persistence Layer with
                                    PostgresCheckpointer
                                </li>
                                <li><i class="fa-regular fa-circle-check"></i> Final Capstone: The Omni_Assistant</li>
                                <li><i class="fa-regular fa-circle-check"></i> Production Deployment & CI/CD</li>
                            </ul>
                        </div>
                    </div>

                    <div class="roadmap-cta fade-in-up">
                        <div class="cta-card">
                            <h2>Admissions Close On 26<sup>th</sup> Feb</h2>

                            <div class="countdown-container" id="countdown">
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

                            <form class="inquiry-form">
                                @csrf
                                <div class="form-group">
                                    <input type="text" placeholder="Name*" required>
                                </div>
                                <div class="form-group">
                                    <input type="email" placeholder="Email*" required>
                                </div>
                                <div class="form-group phone-input-group">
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
                                            <input type="radio" name="inquiry_type" value="student" checked> Student
                                        </label>
                                        <label class="radio-item">
                                            <input type="radio" name="inquiry_type" value="professional"> Professional
                                        </label>
                                    </div>
                                </div>

                                <div class="checkbox-group">
                                    <input type="checkbox" id="privacy-rm-ai" required>
                                    <label for="privacy-rm-ai">By providing your contact details, you agree to our <a
                                            href="#">Privacy Policy</a></label>
                                </div>
                                <button type="submit" class="btn-advisor">Talk to Our Advisor</button>
                            </form>
                        </div>
                    </div>
                </div> --}}

                <div class="main-container">

                    <!-- Left Side -->
                    <div class="left-section">

                        {{-- module first --}}

                        {{-- <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-lightbulb"></i></div>
                                <div class="roadmapp-title-area">
                                    <h3>Introduction to Digital Marketing</h3>
                                </div>

                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>
                            <div class="dropdown-content">
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> What is Digital Marketing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Evolution of Digital Marketing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Core concepts of Digital Marketing
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Scope of Digital Marketing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Traditional Marketing Vs. Digital
                                        Marketing</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Benefits of Digital Marketing</li>
                                </ul>
                            </div>
                        </div> --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-book-open"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Structured Intelligence & Observability</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>

                            </div>

                            <div class="dropdown-content">
                                <p class="modulee-desc">Master Structured outputs with Pydantic, integrate LangSmith
                                    tracing,
                                    advanced prompt architecture, and asynco patterns.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Structured Output Engineering with
                                        Instructor
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Observability & Tracing with LangSmith
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Advanced Prompt Architecture & A/B
                                        testing
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Asyncio & Streaming Patterns</li>
                                </ul>
                            </div>
                        </div>

                        {{-- second module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-snowflake"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Advanced Retrieval (RAG)</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="moduler-desc">Build hallucination-resistant Knowledge bases with metric-driven
                                    evaluation, hybrid search, and re-ranking strategies.</p>
                                <ul class="roadmap-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Advanced Indexing & HyDE Strategies</li>
                                    <li><i class="fa-regular fa-circle-check"></i> RAG Evaluation with RAGAS</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Hybrid Search & Re-ranking with
                                        Cross-Encoders</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Project-1: The Auditable Assistant</li>
                                </ul>
                            </div>
                        </div>
                        {{-- third module --}}

                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-code-branch"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>State Machines & Control Flow</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Move beyond fragile chains to robust, cyclic state graphs using
                                    LangGraph
                                    with conditional routing and self-correction.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Graph Theory for Agents (Nodes, Edges,
                                        Routing)</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Cyclic Graphs & Self-Correction Loops
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Human-in-the-Loop (HITL) Workflows</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Project-2: The Supervisor Agent</li>
                                </ul>
                            </div>
                        </div>
                        {{--fourth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-wrench"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Tool Use & Autonomous Actions</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Give agents the ability to interact with APIs, databases, and
                                    executes
                                    code in secure sandboxed environments.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Robust Tool Engineering & Error Handling
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Dynamic Tool Selection from Large
                                        Libraries
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Secure Code Interpreter Implementation
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Project-3: The Data Scientist Agent</li>
                                </ul>
                            </div>
                        </div>

                        {{-- fifth module --}}
                        <div class="roadmapp-card fade-in-up">
                            <div class="roadmapp-header">
                                <div class="roadmapp-icon"><i class="fa-solid fa-rocket"></i></div>
                                <div class="roadmapp-title-area">

                                    <h3>Capstone & Production Deployment</h3>
                                </div>
                                <button class="session-badgee dropdown-btn" onclick="toggleDropdown(this)">
                                    <i class="fa-solid fa-chevron-down"></i>
                                </button>
                            </div>
                            <div class="dropdown-content">
                                <p class="modulee-desc">Build and deploy "The Omni-Assistant" with full observability,
                                    streaming
                                    UI, and automated CI/CD evaluation pipeline.</p>
                                <ul class="roadmapp-list">
                                    <li><i class="fa-regular fa-circle-check"></i> Semantic Router Architecture</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Persistence Layer with
                                        PostgresCheckpointer
                                    </li>
                                    <li><i class="fa-regular fa-circle-check"></i> Final Capstone: The Omni_Assistant</li>
                                    <li><i class="fa-regular fa-circle-check"></i> Production Deployment & CI/CD</li>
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
                    <h3>Technology Stack You'll Master</h3>
                    <div class="tech-grid">
                        <span class="tech-pill">LangChain</span>
                        <span class="tech-pill">LangGraph</span>
                        <span class="tech-pill">LangSmith</span>
                        <span class="tech-pill">Streamlit</span>
                        <span class="tech-pill">Instructor</span>
                        <span class="tech-pill">Pydantic</span>
                        <span class="tech-pill">ChromaDB</span>
                        <span class="tech-pill">HuggingFace</span>
                        <span class="tech-pill">FAISS</span>
                        <span class="tech-pill">RAGAS</span>
                    </div>
                </div>
            </div>
        </section>

        <section class="why-choose">
            <div class="container">
                <div class="section-header text-center fade-in-up">
                    <h2 class="text-black">Why Choose This Program</h2>
                    <p class="text-black-50">More than just a course - this is your pathway to becoming an expert in the
                        fastest-growing filed in AI.</p>
                </div>

                <div class="choose-grid">
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-compact-disc"></i></div>
                        <h3>Career Transformation</h3>
                        <p style="color:#555">Transistion from Python developer to sought-after Agentic AI Engineer with
                            production-ready
                            skills.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-rocket"></i></div>
                        <h3>Hands-On Learning</h3>
                        <p style="color:#555">Build 3 major projects plus a comprehensive capstone that you can showcase in
                            your portfolio.
                        </p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-users-gear"></i></div>
                        <h3>Expert Mentorship</h3>
                        <p style="color:#555">Learn directly from industry veterans with 48 hours of instructor-led training
                            and support.
                        </p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-chart-line"></i></div>
                        <h3>Production Focus</h3>
                        <p style="color:#555">Go beyond tutorials - learn to build deterministic, auditable, and
                            fault-tolerant AI systems.
                        </p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-award"></i></div>
                        <h3>Industry Certification</h3>
                        <p style="color:#555">Earn a recognized certification that validates your expertise in Agentic AI
                            Engineering.</p>
                    </div>
                    <div class="choose-card fade-in-up">
                        <div class="choose-icon"><i class="fa-solid fa-briefcase"></i></div>
                        <h3>Job-Ready Skills</h3>
                        <p style="color:#555">Master the tools and frameworks that top companies are actively seeking in AI
                            Engineers.</p>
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
                            <span>Architeture multi-agent systems using LangGraph</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Implement robst RAG with RAGAS evaluation</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Ensure observability with LangSmith tracing</span>
                        </div>
                        <div class="outcome-item">
                            <i class="fa-solid fa-circle-check"></i>
                            <span>Deploy securely with sandboxed envirnments</span>
                        </div>
                    </div>
                </div>

                <div class="hiring-companies-section fade-in-up">
                    <h3 class="text-center hire-title">Top Companies Hiring Agentic AI Professionals in 2025</h3>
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
            </div>
        </section>


        <section class="pricing-section">
            <div class="container">
                <div class="section-header">
                    <p>Transform your career with the best agentic AI training in Bangalore.</p>
                </div>

                <div class="pricing-card fade-in-up">
                    <div class="popular-badge">
                        Best Value
                    </div>

                    <div class="pricing-header">
                        <h3>Agentic AI Certificate Package</h3>
                        <div class="price">Rs. 60,000/- <span class="inclusive">(All Inclusive)</span></div>
                        {{-- <p class="payment-note">3 Months Training + 30 Days Internship</p> --}}
                    </div>

                    <ul class="pricing-list">
                        <li><i class="fa-solid fa-circle-check"></i> 100% Practical Training Sessions</li>
                        <li><i class="fa-solid fa-circle-check"></i> Hands-on experience with production tools</li>
                        {{-- <li><i class="fa-solid fa-circle-check"></i> 30-Day Guaranteed Paid Internship</li> --}}
                        <li><i class="fa-solid fa-circle-check"></i> Internship Certificate & LOR</li>
                        <li><i class="fa-solid fa-circle-check"></i> Resume Building & Interview Prep</li>
                        <li><i class="fa-solid fa-circle-check"></i> Access to 300+ Placement Partners</li>
                        <li><i class="fa-solid fa-circle-check"></i> 1-on-1 Personal Mentorship</li>
                        <li><i class="fa-solid fa-circle-check"></i> Freelancing & Startup Guidance</li>
                        <li><i class="fa-solid fa-circle-check"></i> Lifetime Learning Support</li>
                    </ul>

                    <a href="{{ route('enroll', ['course' => 'ai-internship']) }}" class="btn btn-pricing">Enroll Now -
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
                    <p>Everything you need to know about the Agentic AI Engineering program.</p>
                </div>

                <div class="faq-accordion fade-in-up">
                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What are the prerequisites for this course?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Basic proficiency in Python and familiarity with LLM concepts (like ChatGPT) is
                                recommended. We'll cover the advanced orchestration frameworks like LangGraph from
                                scratch.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>How is this different from other LLM courses?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Unlike standard courses focused on simple chatbots, this curriculum emphasizes
                                autonomous agents, multi-agent orchestration with LangGraph, state management, and
                                production-grade observability.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What Kind of projects will I build?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>You will build three major production-ready projects: The Auditable Assistant
                                (Advanced RAG), The Supervisor Agent (State Machines), and The Data Scientist Agent
                                (Tool Use), plus a massive Final Capstone.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Is the course live or pre-recorded?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>This is an Instructor-Led Training (ILT) format with live sessions to ensure hands-on
                                learning and real-time doubt clearing. However, all sessions are recorded for your
                                lifetime review.</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Will I receive a Certificate?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>Yes, upon successful completion of the course and the final capstone project, you
                                will receive an industry-recognized "Advanced Certification in Agentic AI
                                Engineering."</p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>What If I miss a live session?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>No worries! Every live session is recorded and uploaded to your student portal within
                                24 hours. You'll have lifetime access to these recordings to learn at your own pace.
                            </p>
                        </div>
                    </div>

                    <div class="faq-item">
                        <div class="faq-question">
                            <h3>Are there any additional costs?</h3>
                            <i class="fa-solid fa-chevron-down"></i>
                        </div>
                        <div class="faq-answer">
                            <p>None at all. Your course fee includes all necessary API credits for the projects,
                                access to LangSmith for tracing, and all cloud-based sandboxed environments used
                                during the program.</p>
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
                <a href="{{ route('enroll', ['course' => 'ai-internship']) }}"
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