@extends('layouts.app')

@section('head')
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AWS Training and Certification | Li-Mat Soft Solutions</title>
    <meta name="description" content="Learn AWS concepts like EC2, VPC, S3, DynamoDB and more with expert-led interactive sessions. Get certified with Li-Mat Soft Solutions.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --aws-orange: #FF9900;
            --aws-dark: #232F3E;
            --aws-light: #FAFAFA;
        }

        /* ===== HERO ===== */
        .cloud-hero {
            position: relative;
            min-height: 88vh;
            background: linear-gradient(135deg, #0D1117 0%, #161B22 50%, #232F3E 100%);
            display: flex;
            align-items: center;
            overflow: hidden;
            padding: 6rem 0 4rem;
        }
        .cloud-hero::before {
            content: '';
            position: absolute; inset: 0;
            background: radial-gradient(ellipse at 70% 50%, rgba(255,153,0,0.12) 0%, transparent 60%);
        }
        .cloud-hero-grid {
            position: absolute; inset: 0;
            background-image: linear-gradient(rgba(255,153,0,0.04) 1px, transparent 1px), linear-gradient(90deg, rgba(255,153,0,0.04) 1px, transparent 1px);
            background-size: 50px 50px;
        }
        .cloud-hero-inner { position: relative; z-index: 2; display: grid; grid-template-columns: 1fr 1fr; gap: 3rem; align-items: center; }
        .cloud-badge { display: inline-flex; align-items: center; gap: 0.5rem; background: rgba(255,153,0,0.15); border: 1px solid rgba(255,153,0,0.3); color: #FF9900; padding: 0.5rem 1.2rem; border-radius: 50px; font-size: 0.85rem; font-weight: 600; letter-spacing: 0.5px; margin-bottom: 1.5rem; }
        .cloud-badge .dot { width: 8px; height: 8px; background: #FF9900; border-radius: 50%; animation: pulse 2s infinite; }
        @keyframes pulse { 0%,100%{opacity:1;transform:scale(1)} 50%{opacity:0.5;transform:scale(1.3)} }
        .cloud-hero h1 { font-size: 3.4rem; font-weight: 900; line-height: 1.15; color: #fff; margin-bottom: 1.2rem; }
        .cloud-hero h1 span { color: #FF9900; }
        .cloud-hero-p { font-size: 1.1rem; color: rgba(255,255,255,0.65); line-height: 1.7; margin-bottom: 2rem; max-width: 520px; }
        .cloud-hero-ctas { display: flex; gap: 1rem; flex-wrap: wrap; }
        .btn-cloud-primary { display: inline-flex; align-items: center; gap: 0.6rem; background: #FF9900; color: #000; padding: 0.9rem 2rem; border-radius: 8px; font-weight: 700; font-size: 1rem; text-decoration: none; transition: all 0.3s ease; }
        .btn-cloud-primary:hover { background: #e68a00; transform: translateY(-2px); box-shadow: 0 10px 30px rgba(255,153,0,0.35); }
        .btn-cloud-secondary { display: inline-flex; align-items: center; gap: 0.6rem; background: transparent; color: #fff; padding: 0.9rem 2rem; border-radius: 8px; font-weight: 700; font-size: 1rem; text-decoration: none; border: 1.5px solid rgba(255,255,255,0.3); transition: all 0.3s ease; }
        .btn-cloud-secondary:hover { border-color: #FF9900; color: #FF9900; }

        /* Visual Panel */
        .cloud-visual { position: relative; display: flex; align-items: center; justify-content: center; }
        .cloud-icon-ring { width: 320px; height: 320px; border-radius: 50%; border: 1.5px solid rgba(255,153,0,0.2); display: flex; align-items: center; justify-content: center; animation: rotateSlow 20s linear infinite; position: relative; }
        @keyframes rotateSlow { from{transform:rotate(0deg)} to{transform:rotate(360deg)} }
        .cloud-icon-ring-inner { width: 220px; height: 220px; border-radius: 50%; border: 1.5px solid rgba(255,153,0,0.1); display: flex; align-items: center; justify-content: center; animation: rotateSlow 12s linear infinite reverse; }
        .aws-logo-center { font-size: 6rem; color: #FF9900; filter: drop-shadow(0 0 30px rgba(255,153,0,0.5)); animation: none; }
        .orbit-dot { position: absolute; width: 10px; height: 10px; border-radius: 50%; background: #FF9900; }
        .orbit-dot:nth-child(1) { top: 0; left: 50%; transform: translateX(-50%); }
        .orbit-dot:nth-child(2) { bottom: 0; left: 50%; transform: translateX(-50%); }
        .orbit-dot:nth-child(3) { left: 0; top: 50%; transform: translateY(-50%); }
        .orbit-dot:nth-child(4) { right: 0; top: 50%; transform: translateY(-50%); }

        /* Stats bar */
        .cloud-stats-bar { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1rem; background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 2rem; margin: 3rem 0; }
        .cloud-stat { text-align: center; }
        .cloud-stat h3 { font-size: 1.8rem; font-weight: 800; color: #FF9900; margin-bottom: 0.3rem; }
        .cloud-stat p { font-size: 0.85rem; color: rgba(255,255,255,0.5); }

        /* Sections */
        .cloud-section { padding: 5rem 0; }
        .cloud-section.dark-bg { background: #0D1117; }
        .cloud-section.mid-bg { background: #161B22; }
        .section-tag { font-size: 0.8rem; font-weight: 700; color: #FF9900; text-transform: uppercase; letter-spacing: 2px; margin-bottom: 1rem; display: block; }
        .cloud-section h2 { font-size: 2.2rem; font-weight: 800; color: #fff; margin-bottom: 1rem; }
        .cloud-section p { color: rgba(255,255,255,0.6); line-height: 1.8; }

        /* Feature Cards */
        .feature-cards-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1.5rem; margin-top: 2.5rem; }
        .f-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 16px; padding: 2rem; transition: all 0.3s ease; }
        .f-card:hover { border-color: rgba(255,153,0,0.3); transform: translateY(-4px); background: rgba(255,153,0,0.06); }
        .f-card-icon { width: 48px; height: 48px; background: rgba(255,153,0,0.15); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 1.3rem; color: #FF9900; margin-bottom: 1rem; }
        .f-card h4 { color: #fff; font-size: 1rem; font-weight: 700; margin-bottom: 0.5rem; }
        .f-card p { font-size: 0.9rem; color: rgba(255,255,255,0.5); }

        /* Overview Two Col */
        .two-col { display: grid; grid-template-columns: 1fr 1fr; gap: 4rem; align-items: center; }
        .two-col img { width: 100%; border-radius: 16px; border: 1px solid rgba(255,255,255,0.08); }
        .check-list { list-style: none; margin: 1.5rem 0; }
        .check-list li { display: flex; align-items: flex-start; gap: 0.75rem; color: rgba(255,255,255,0.7); margin-bottom: 0.85rem; font-size: 0.95rem; }
        .check-list li i { color: #FF9900; margin-top: 3px; flex-shrink: 0; }

        /* Career Grid */
        .career-tags { display: flex; flex-wrap: wrap; gap: 0.75rem; margin-top: 1.5rem; }
        .career-tag { background: rgba(255,153,0,0.1); border: 1px solid rgba(255,153,0,0.25); color: #FF9900; padding: 0.5rem 1.2rem; border-radius: 50px; font-size: 0.9rem; font-weight: 600; }

        /* Skills Grid */
        .skills-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 1rem; margin-top: 2rem; }
        .skill-item { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 10px; padding: 1rem 1.2rem; display: flex; align-items: center; gap: 0.75rem; color: rgba(255,255,255,0.75); font-size: 0.9rem; }
        .skill-item i { color: #FF9900; }

        /* Curriculum */
        .curriculum-accordion { margin-top: 2rem; }
        .cur-section { border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; margin-bottom: 1rem; overflow: hidden; }
        .cur-header { background: rgba(255,255,255,0.04); padding: 1.2rem 1.5rem; display: flex; align-items: center; gap: 1rem; cursor: pointer; transition: background 0.3s; }
        .cur-header:hover { background: rgba(255,153,0,0.08); }
        .cur-num { width: 36px; height: 36px; background: #FF9900; color: #000; border-radius: 8px; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 0.85rem; flex-shrink: 0; }
        .cur-title { color: #fff; font-weight: 700; font-size: 1rem; flex: 1; }
        .cur-body { padding: 1.2rem 1.5rem; border-top: 1px solid rgba(255,255,255,0.06); display: none; }
        .cur-body.open { display: block; }
        .cur-topics { display: grid; grid-template-columns: 1fr 1fr; gap: 0.5rem; }
        .cur-topic { display: flex; align-items: flex-start; gap: 0.5rem; color: rgba(255,255,255,0.6); font-size: 0.88rem; }
        .cur-topic i { color: #FF9900; margin-top: 2px; flex-shrink: 0; font-size: 0.75rem; }

        /* Companies */
        .companies-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 1.5rem; margin-top: 2rem; }
        .company-card { background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08); border-radius: 12px; padding: 1.5rem; text-align: center; color: rgba(255,255,255,0.7); font-weight: 600; transition: all 0.3s; }
        .company-card:hover { border-color: rgba(255,153,0,0.3); color: #FF9900; }
        .company-card i { font-size: 2rem; margin-bottom: 0.75rem; display: block; color: #FF9900; }

        /* CTA Section */
        .cloud-cta { background: linear-gradient(135deg, rgba(255,153,0,0.15), rgba(255,153,0,0.05)); border: 1px solid rgba(255,153,0,0.2); border-radius: 24px; padding: 4rem; text-align: center; margin: 3rem 0; }
        .cloud-cta h2 { font-size: 2.5rem; color: #fff; font-weight: 800; margin-bottom: 1rem; }
        .cloud-cta p { color: rgba(255,255,255,0.6); margin-bottom: 2rem; font-size: 1.05rem; }

        /* Compliances */
        .compliances-section { background: var(--navy-blue); padding: 4rem 0 0; }
        .cert-grid { display: flex; justify-content: center; gap: 2rem; flex-wrap: wrap; padding: 2rem 0; }
        .cert-item img { height: 80px; filter: brightness(0.8); transition: filter 0.3s; }
        .cert-item img:hover { filter: brightness(1); }
        .request-bar { background: #FFC107; padding: 1.2rem 0; }
        .bar-content { display: flex; justify-content: space-between; align-items: center; }
        .btn-request { background: #0A0C2B; color: #fff; padding: 0.75rem 2rem; border-radius: 50px; text-decoration: none; font-weight: 700; transition: all 0.3s; }
        .btn-request:hover { background: #12164A; }
        .back-to-top { width: 40px; height: 40px; background: #0A0C2B; color: #fff; border-radius: 50%; display: flex; align-items: center; justify-content: center; cursor: pointer; }

        @media (max-width: 768px) {
            .cloud-hero-inner, .two-col { grid-template-columns: 1fr; }
            .cloud-hero h1 { font-size: 2.2rem; }
            .cloud-stats-bar, .feature-cards-grid, .skills-grid, .companies-grid { grid-template-columns: 1fr 1fr; }
            .cur-topics { grid-template-columns: 1fr; }
        }
    </style>
@endsection

@section('content')
<main>
    <!-- HERO -->
    <section class="cloud-hero">
        <div class="cloud-hero-grid"></div>
        <div class="container">
            <div class="cloud-hero-inner">
                <div>
                    <div class="cloud-badge"><span class="dot"></span> AWS Training & Certification</div>
                    <h1>Master <span>Amazon Web Services</span> & Get Certified</h1>
                    <p class="cloud-hero-p">Learn AWS concepts like EC2, VPC, S3, DynamoDB, Cloud Watch, Migration Services and more with expert-led interactive sessions. 60+ hours of dedicated learning.</p>
                    <div class="cloud-hero-ctas">
                        <a href="{{ route('enroll', ['course' => 'aws-cloud']) }}" class="btn-cloud-primary">Enroll Now <i class="fa-solid fa-arrow-right"></i></a>
                        <a href="https://wa.me/918799488096" class="btn-cloud-secondary"><i class="fa-brands fa-whatsapp"></i> Free Demo Class</a>
                    </div>
                </div>
                <div class="cloud-visual">
                    <div class="cloud-icon-ring">
                        <span class="orbit-dot"></span><span class="orbit-dot"></span><span class="orbit-dot"></span><span class="orbit-dot"></span>
                        <div class="cloud-icon-ring-inner">
                            <i class="fa-brands fa-aws aws-logo-center"></i>
                        </div>
                    </div>
                </div>
            </div>

            <div class="cloud-stats-bar fade-in-up">
                <div class="cloud-stat"><h3>427+</h3><p>AWS Jobs in India</p></div>
                <div class="cloud-stat"><h3>60+</h3><p>Hours of Learning</p></div>
                <div class="cloud-stat"><h3>1M+</h3><p>AWS Customers Globally</p></div>
                <div class="cloud-stat"><h3>₹5.9L</h3><p>Avg AWS/DevOps Salary</p></div>
            </div>
        </div>
    </section>

    <!-- WHAT YOU LEARN -->
    <section class="cloud-section dark-bg">
        <div class="container">
            <span class="section-tag">Key Highlights</span>
            <h2>AWS Training & Certification Course</h2>
            <p>Learn AWS concepts like AWS Elastic Cloud Compute (EC2), Elastic Block Store, Virtual Private Cloud (VPC), Elastic Load Balancer (ELB), Network Route 53, AWS S3, DynamoDB, Cloud Watch, Migration Services, and more.</p>
            <div class="feature-cards-grid">
                <div class="f-card fade-in-up">
                    <div class="f-card-icon"><i class="fa-solid fa-person-chalkboard"></i></div>
                    <h4>Expert-Led Interactive Sessions</h4>
                    <p>Learn from industry-experienced AWS professionals in live, interactive training sessions.</p>
                </div>
                <div class="f-card fade-in-up">
                    <div class="f-card-icon"><i class="fa-regular fa-clock"></i></div>
                    <h4>60+ Hours of Learning</h4>
                    <p>Comprehensive curriculum covering all major AWS services and concepts in depth.</p>
                </div>
                <div class="f-card fade-in-up">
                    <div class="f-card-icon"><i class="fa-solid fa-medal"></i></div>
                    <h4>Key Projects & Certifications</h4>
                    <p>Work on real-world projects and earn an industry-recognized AWS intern certificate.</p>
                </div>
                <div class="f-card fade-in-up">
                    <div class="f-card-icon"><i class="fa-brands fa-whatsapp"></i></div>
                    <h4>WhatsApp Support Group</h4>
                    <p>Get continuous support through dedicated WhatsApp groups and doubt clearing sessions.</p>
                </div>
                <div class="f-card fade-in-up">
                    <div class="f-card-icon"><i class="fa-solid fa-video"></i></div>
                    <h4>Class Recordings</h4>
                    <p>Lifetime access to all class recordings so you never miss a session.</p>
                </div>
                <div class="f-card fade-in-up">
                    <div class="f-card-icon"><i class="fa-solid fa-clipboard-check"></i></div>
                    <h4>Assessments & Quizzes</h4>
                    <p>Regular assignments and quizzes to test your knowledge at every module.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- OVERVIEW -->
    <section class="cloud-section mid-bg">
        <div class="container">
            <div class="two-col">
                <div>
                    <span class="section-tag">Overview</span>
                    <h2>About AWS Training</h2>
                    <p style="margin-bottom:1rem;">This in-depth AWS training and certification, taught by industry experts, covers AWS Elastic Cloud Compute (EC2), Virtual Private Cloud (VPC), Elastic Load Balancer (ELB), Auto Scaling, Route 53, S3, RDS, SNS, Cloud Watch, Migration Services, IaaC, and more.</p>
                    <p>After finishing this AWS Cloud practitioner certification, LI-MAT Soft Solutions will provide you with an AWS intern certificate attesting to your knowledge of the most recent AWS skill set.</p>
                    <ul class="check-list" style="margin-top:1.5rem;">
                        <li><i class="fa-solid fa-check"></i> Understanding of fundamental AWS architecture best practices</li>
                        <li><i class="fa-solid fa-check"></i> Proficiency in writing code for serverless applications</li>
                        <li><i class="fa-solid fa-check"></i> Ability to build code using cloud-native application design</li>
                        <li><i class="fa-solid fa-check"></i> Create, update and troubleshoot code modules on AWS</li>
                        <li><i class="fa-solid fa-check"></i> Anyone interested in the AWS domain may register</li>
                    </ul>
                </div>
                <div>
                    <div style="background: rgba(255,153,0,0.06); border: 1px solid rgba(255,153,0,0.2); border-radius: 20px; padding: 2rem;">
                        <h4 style="color:#FF9900; margin-bottom:1.5rem; font-size:1.1rem;">Prerequisites</h4>
                        <p style="margin-bottom:1.5rem;">Anyone interested in the AWS domain may register. No specific prior experience required.</p>
                        <h4 style="color:#FF9900; margin-bottom:1rem; font-size:1.1rem;">Who Should Enroll?</h4>
                        <ul class="check-list">
                            <li><i class="fa-solid fa-check"></i> Developers building SaaS-based products & applications</li>
                            <li><i class="fa-solid fa-check"></i> Programmers looking to create cloud automation products</li>
                            <li><i class="fa-solid fa-check"></i> System/Network Administrators moving to AWS cloud</li>
                            <li><i class="fa-solid fa-check"></i> Solution Architects for data centre migration</li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CAREER OPPORTUNITIES -->
    <section class="cloud-section dark-bg">
        <div class="container">
            <div class="two-col">
                <div>
                    <span class="section-tag">Career Path</span>
                    <h2>Career Opportunities</h2>
                    <p>AWS cloud professionals are among the highest-paid in the tech industry. With 427+ new AWS job openings in India and an average salary of ₹5.9L+ for AWS/DevOps engineers, this certification opens doors to top companies.</p>
                    <div class="career-tags">
                        <span class="career-tag">Cloud Architect</span>
                        <span class="career-tag">Cloud Developer</span>
                        <span class="career-tag">Cloud Systems Admin</span>
                        <span class="career-tag">Cloud DevOps Engineer</span>
                        <span class="career-tag">Cloud Security Engineer</span>
                        <span class="career-tag">Cloud Network Engineer</span>
                        <span class="career-tag">Cloud Data Architect</span>
                        <span class="career-tag">Cloud Consultant</span>
                    </div>
                </div>
                <div>
                    <span class="section-tag">Skills Covered</span>
                    <h2 style="font-size:1.6rem;">What You'll Master</h2>
                    <div class="skills-grid">
                        <div class="skill-item"><i class="fa-solid fa-check-circle"></i> AWS Foundations</div>
                        <div class="skill-item"><i class="fa-solid fa-check-circle"></i> AWS Console</div>
                        <div class="skill-item"><i class="fa-solid fa-check-circle"></i> AWS CLI & SDK</div>
                        <div class="skill-item"><i class="fa-solid fa-check-circle"></i> Metrics & Monitoring</div>
                        <div class="skill-item"><i class="fa-solid fa-check-circle"></i> High Availability</div>
                        <div class="skill-item"><i class="fa-solid fa-check-circle"></i> Networking & Security</div>
                        <div class="skill-item"><i class="fa-solid fa-check-circle"></i> Big Data & Analytics</div>
                        <div class="skill-item"><i class="fa-solid fa-check-circle"></i> Cost Optimization</div>
                        <div class="skill-item"><i class="fa-solid fa-check-circle"></i> Cloud Best Practices</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CURRICULUM -->
    <section class="cloud-section mid-bg" id="curriculum">
        <div class="container">
            <span class="section-tag">Course Curriculum</span>
            <h2>What Will We Cover?</h2>
            <p>A comprehensive, structured curriculum covering every major AWS service — from foundations to advanced topics and certification preparation.</p>

            <div class="curriculum-accordion">
                <div class="cur-section">
                    <div class="cur-header" onclick="toggleCur(this)">
                        <div class="cur-num">1</div>
                        <span class="cur-title">Section 1: Foundations & Cloud Concepts</span>
                        <i class="fa-solid fa-chevron-down" style="color:rgba(255,255,255,0.4);"></i>
                    </div>
                    <div class="cur-body open">
                        <div class="cur-topics">
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Cloud Computing & Virtualization</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Cloud Service & Deployment Models</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> AWS Virtualization, Xen</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Web Servers, Web Services, APIs</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> SLA, RPO & RTO</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> High Availability vs Fault Tolerance</div>
                        </div>
                    </div>
                </div>
                <div class="cur-section">
                    <div class="cur-header" onclick="toggleCur(this)">
                        <div class="cur-num">2</div>
                        <span class="cur-title">Section 2: Compute – EC2 (Elastic Compute Cloud)</span>
                        <i class="fa-solid fa-chevron-down" style="color:rgba(255,255,255,0.4);"></i>
                    </div>
                    <div class="cur-body">
                        <div class="cur-topics">
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> AMI, Instance Types, Key Pair</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Regions and Availability Zones</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Elastic IP, Instance Metadata</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> ENI, Instance Tenancy</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Pricing, Reserved & Spot Instances</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Bootstrap Scripts & EC2 Summary</div>
                        </div>
                    </div>
                </div>
                <div class="cur-section">
                    <div class="cur-header" onclick="toggleCur(this)">
                        <div class="cur-num">3</div>
                        <span class="cur-title">Section 3: Storage – EBS (Elastic Block Store)</span>
                        <i class="fa-solid fa-chevron-down" style="color:rgba(255,255,255,0.4);"></i>
                    </div>
                    <div class="cur-body">
                        <div class="cur-topics">
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Volume Types – GP2, IO1, ST1, SC1</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Throughput & IOPS</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Snapshots & Copy Operations</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Encryption & Pricing</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> EBS Optimization & Design Patterns</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> RAID & Disaster Recovery</div>
                        </div>
                    </div>
                </div>
                <div class="cur-section">
                    <div class="cur-header" onclick="toggleCur(this)">
                        <div class="cur-num">4</div>
                        <span class="cur-title">Section 4: Network – VPC (Virtual Private Cloud)</span>
                        <i class="fa-solid fa-chevron-down" style="color:rgba(255,255,255,0.4);"></i>
                    </div>
                    <div class="cur-body">
                        <div class="cur-topics">
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Subnets, Public & Private</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Security Groups and NACLs</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Route Tables, NAT Gateway</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> VPC Peering & Endpoints</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> VPN Connection & Flow Logs</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Bastion Host & 3-tier Architecture</div>
                        </div>
                    </div>
                </div>
                <div class="cur-section">
                    <div class="cur-header" onclick="toggleCur(this)">
                        <div class="cur-num">5</div>
                        <span class="cur-title">Section 5 & 6: ELB & Auto Scaling</span>
                        <i class="fa-solid fa-chevron-down" style="color:rgba(255,255,255,0.4);"></i>
                    </div>
                    <div class="cur-body">
                        <div class="cur-topics">
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Classic, Application & Network Load Balancer</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Target Groups & Listener Rules</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Launch Config & Launch Templates</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Dynamic, Step & Schedule Scaling</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Cross-Zone Load Balancing</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> LB & Auto Scaling Integration</div>
                        </div>
                    </div>
                </div>
                <div class="cur-section">
                    <div class="cur-header" onclick="toggleCur(this)">
                        <div class="cur-num">6</div>
                        <span class="cur-title">Sections 7–9: Route 53, S3 & EFS</span>
                        <i class="fa-solid fa-chevron-down" style="color:rgba(255,255,255,0.4);"></i>
                    </div>
                    <div class="cur-body">
                        <div class="cur-topics">
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Route53 Routing Policies & DNS Failover</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> S3 Storage Classes & Versioning</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> S3 Lifecycle & Cross-Region Replication</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Static Website Hosting on S3</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> EFS Mount Targets & File Sync</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Blue-Green Deployment</div>
                        </div>
                    </div>
                </div>
                <div class="cur-section">
                    <div class="cur-header" onclick="toggleCur(this)">
                        <div class="cur-num">7</div>
                        <span class="cur-title">Sections 10–13: IAM, KMS, CLI & DynamoDB</span>
                        <i class="fa-solid fa-chevron-down" style="color:rgba(255,255,255,0.4);"></i>
                    </div>
                    <div class="cur-body">
                        <div class="cur-topics">
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> IAM Users, Groups, Roles & MFA</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> IAM Policies & Cross-Account Roles</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> KMS Encryption & Key Management</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> AWS CLI Setup & Usage</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> DynamoDB Tables, Indexes & Streams</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> DynamoDB Global Tables & Pricing</div>
                        </div>
                    </div>
                </div>
                <div class="cur-section">
                    <div class="cur-header" onclick="toggleCur(this)">
                        <div class="cur-num">8</div>
                        <span class="cur-title">Sections 14–17: RDS, SNS, CloudWatch & Auditing</span>
                        <i class="fa-solid fa-chevron-down" style="color:rgba(255,255,255,0.4);"></i>
                    </div>
                    <div class="cur-body">
                        <div class="cur-topics">
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> RDS Multi-AZ & Read Replicas</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Aurora Cluster & Endpoints</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> SNS Topics & SMS Messages</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> CloudWatch Alarms, Dashboards & Logs</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> CloudTrail & Trusted Advisor</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> AWS Config & Compliance</div>
                        </div>
                    </div>
                </div>
                <div class="cur-section">
                    <div class="cur-header" onclick="toggleCur(this)">
                        <div class="cur-num">9</div>
                        <span class="cur-title">Sections 18–20: Migration, IaaC & Certification Prep</span>
                        <i class="fa-solid fa-chevron-down" style="color:rgba(255,255,255,0.4);"></i>
                    </div>
                    <div class="cur-body">
                        <div class="cur-topics">
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Migration Strategies & Landing Zone</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Server Migration Service (SMS)</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> AWS Snowball & VM Import/Export</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> CloudFormation Templates & Stacks</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> CloudFormation Mappings & Functions</div>
                            <div class="cur-topic"><i class="fa-solid fa-circle-dot"></i> Certificate Prep & Mock Interviews</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- TOP COMPANIES -->
    <section class="cloud-section dark-bg">
        <div class="container">
            <span class="section-tag">Hiring Partners</span>
            <h2>Leading Companies Hiring AWS Experts</h2>
            <div class="companies-grid">
                <div class="company-card"><i class="fa-brands fa-amazon"></i>Amazon</div>
                <div class="company-card"><i class="fa-solid fa-building"></i>Wipro</div>
                <div class="company-card"><i class="fa-solid fa-building"></i>Accenture</div>
                <div class="company-card"><i class="fa-solid fa-building"></i>HCL</div>
                <div class="company-card"><i class="fa-solid fa-building"></i>Cognizant</div>
                <div class="company-card"><i class="fa-solid fa-building"></i>Dell</div>
                <div class="company-card"><i class="fa-solid fa-building"></i>Deloitte</div>
                <div class="company-card"><i class="fa-brands fa-facebook"></i>Meta</div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cloud-section mid-bg">
        <div class="container">
            <div class="cloud-cta">
                <h2>Ready to Become an AWS Expert?</h2>
                <p>Join hundreds of students who have transformed their careers with our industry-leading AWS certification program.</p>
                <a href="{{ route('enroll', ['course' => 'aws-cloud']) }}" class="btn-cloud-primary">Enroll Now <i class="fa-solid fa-arrow-right"></i></a>
            </div>
        </div>
    </section>

    <!-- COMPLIANCES -->
    <section class="compliances-section">
        <div class="container">
            <div class="section-header text-center fade-in-up">
                <h2 class="text-white">Our Compliances</h2>
            </div>
            <div class="compliances-wrapper fade-in-up">
                <div class="cert-grid">
                    <div class="cert-item"><img src="{{ asset('assets/1.png') }}" alt="CMMI Level 3"></div>
                    <div class="cert-item"><img src="{{ asset('assets/2.png') }}" alt="ISO/IEC 20000"></div>
                    <div class="cert-item"><img src="{{ asset('assets/3.png') }}" alt="ISO/IEC 27001"></div>
                    <div class="cert-item"><img src="{{ asset('assets/4.png') }}" alt="ISO 9001"></div>
                </div>
            </div>
        </div>
        <div class="request-bar">
            <div class="container bar-content">
                <a href="https://wa.me/918799488096" class="btn-request">Request a Call Back</a>
                <div class="back-to-top" id="backToTop"><i class="fa-solid fa-angles-up"></i></div>
            </div>
        </div>
    </section>
</main>

<script>
function toggleCur(header) {
    const body = header.nextElementSibling;
    const icon = header.querySelector('.fa-chevron-down');
    const isOpen = body.classList.contains('open');
    document.querySelectorAll('.cur-body').forEach(b => b.classList.remove('open'));
    document.querySelectorAll('.cur-header .fa-chevron-down').forEach(i => i.style.transform = '');
    if (!isOpen) {
        body.classList.add('open');
        icon.style.transform = 'rotate(180deg)';
    }
}
</script>
@endsection
