
@extends('layouts.app')

@php
$course        = 'data-science';
$pageTitle     = 'Data Science with Python | Li-Mat Soft Solutions';
$heroLabel     = 'Advanced Data Science 2026';
$heroTitle     = 'Data Science<br><em>With Python</em>';
$heroSubtitle  = 'Data Science With Python Program Certification Training';
$heroDesc      = 'Move beyond analytics. Orchestrate complex neural architectures and master the end-to-end machine learning pipeline to shape the next era of innovation.';
$accentColor   = '#22c55e';
$accentLight   = 'rgba(34,197,94,.1)';
$heroIcon      = 'fa-database';
$stat1Num      = '140k+';
$stat1Label    = 'Jobs Available';
$stat2Num      = '4.9/5';
$stat2Label    = 'Student Rating';
$duration      = '6 Months';
$mode          = 'Online & Offline';
$certificate   = 'Industry Certificate';

$highlights = [
    ['icon' => 'fa-brain',        'text' => 'Machine Learning & Deep Learning'],
    ['icon' => 'fa-code',         'text' => 'Python, Pandas, NumPy, Scikit-learn'],
    ['icon' => 'fa-chart-line',   'text' => 'Data Visualization & Analytics'],
    ['icon' => 'fa-robot',        'text' => 'AI Model Deployment'],
    ['icon' => 'fa-briefcase',    'text' => '100% Placement Assistance'],
];
@endphp

{{-- Trending course responsive CSS --}}


@php
$curriculum = [
    ['module' => 'Python Fundamentals', 'topics' => ['Variables, Data Types & Operators','Functions & Object-Oriented Programming','File Handling & Exception Handling','Libraries: NumPy, Pandas, Matplotlib']],
    ['module' => 'Statistics & Math', 'topics' => ['Descriptive & Inferential Statistics','Probability Theory','Linear Algebra for Data Science','Hypothesis Testing']],
    ['module' => 'Data Wrangling', 'topics' => ['Data Cleaning & Preprocessing','Exploratory Data Analysis (EDA)','Feature Engineering','Handling Missing Values']],
    ['module' => 'Machine Learning', 'topics' => ['Supervised & Unsupervised Learning','Regression, Classification & Clustering','Model Evaluation & Tuning','Cross-validation & Regularization']],
    ['module' => 'Deep Learning', 'topics' => ['Neural Networks & Backpropagation','CNN for Image Recognition','RNN & LSTM for Sequences','Transfer Learning']],
    ['module' => 'Deployment & Capstone', 'topics' => ['Model Deployment with Flask & FastAPI','Docker & Cloud Deployment','Capstone Industry Project','Portfolio Building & Interview Prep']],
];

$toolsLogos = [
    ['name' => 'Python',     'icon' => 'fa-python'],
    ['name' => 'TensorFlow', 'icon' => ''],
    ['name' => 'PyTorch',    'icon' => ''],
    ['name' => 'Jupyter',    'icon' => ''],
    ['name' => 'Pandas',     'icon' => ''],
    ['name' => 'NumPy',      'icon' => ''],
    ['name' => 'Matplotlib', 'icon' => ''],
    ['name' => 'Scikit-learn','icon' => ''],
    ['name' => 'Flask',      'icon' => ''],
    ['name' => 'Docker',     'icon' => 'fa-docker'],
    ['name' => 'AWS',        'icon' => 'fa-aws'],
    ['name' => 'SQL',        'icon' => ''],
];


$placements = [
    'images/amazon.jpeg','images/microsoft.jpeg','images/google.jpeg',
    'images/wipro-logo.png','images/infosys.png','images/hdfc.jpeg',
    'images/j.i.morgan.jpeg','images/ey.jpeg',
];

$faqItems = [
    ['q' => 'Who is this course for?', 'a' => 'This course is designed for students, graduates, and working professionals looking to enter or advance in the Data Science field. No prior programming experience is required — we start from Python fundamentals.'],
    ['q' => 'What is the course duration?', 'a' => 'The full program spans 6 months with live sessions 3 days per week. Weekend batches are also available to accommodate working professionals.'],
    ['q' => 'Will I receive a certificate after completion?', 'a' => 'Yes. Upon successful completion of the coursework and capstone project, you will receive an industry-recognized certificate from Li-Mat Soft Solutions that can be shared on LinkedIn and your resume.'],
    ['q' => 'Is placement assistance guaranteed?', 'a' => 'We provide 100% placement assistance including resume building, mock technical interviews, and introductions to our hiring partners. Placement outcomes depend on individual performance and effort.'],
    ['q' => 'Can I take this course online?', 'a' => 'Yes. The course is available both offline at our Bengaluru center and online via live interactive sessions. All recordings are available for 6 months after the cohort ends.'],
    ['q' => 'What are the batch timings?', 'a' => 'We offer morning (9 AM–12 PM), evening (6 PM–9 PM), and weekend batches. Please contact us via WhatsApp to confirm current availability.'],
];
@endphp

@section('head')
    <title>{{ $pageTitle }}</title>
    <meta name="description" content="{{ $heroDesc }}">
@endsection

@section('content')
<main>

{{-- Hero --}}
<section class="lm-hero" style="min-height:80vh;" aria-labelledby="ds-heading">
    <div class="lm-hero__bg" style="background:
        radial-gradient(ellipse 60% 70% at 75% 55%, {{ $accentLight }} 0%, transparent 55%),
        radial-gradient(ellipse 40% 50% at 15% 25%, rgba(245,166,35,.07) 0%, transparent 50%);"
        aria-hidden="true"></div>
    <div class="lm-hero__grid-lines" aria-hidden="true"></div>

    <div class="lm-container">
        <div class="lm-hero__inner">
            <div class="lm-hero__copy">
                <div class="lm-hero__label lm-reveal" style="background:{{ $accentLight }};border-color:{{ $accentColor }}33;color:{{ $accentColor }};">
                    {{ $heroLabel }}
                </div>
                <h1 class="lm-hero__h1 lm-reveal lm-reveal--delay-1" id="ds-heading">{!! $heroTitle !!}</h1>
                <h2 class="lm-reveal lm-reveal--delay-1" style="font-family:var(--font-display);font-size:1.05rem;font-weight:500;color:rgba(255,255,255,.5);margin-bottom:1rem;">{{ $heroSubtitle }}</h2>
                <p class="lm-hero__desc lm-reveal lm-reveal--delay-2">{{ $heroDesc }}</p>
                <div class="lm-hero__actions lm-reveal lm-reveal--delay-3">
                    <a href="{{ route('enroll', ['course' => $course]) }}" class="lm-btn lm-btn--primary lm-btn--lg">
                        Enroll Now <span class="lm-btn__arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                    <a href="https://wa.me/918799488096" class="lm-btn lm-btn--outline lm-btn--lg" style="color:rgba(255,255,255,.7);border-color:rgba(255,255,255,.2);" target="_blank" rel="noopener">
                        <i class="fa-brands fa-whatsapp"></i> Free Demo
                    </a>
                </div>
                <div class="lm-reveal lm-reveal--delay-4" style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:1.75rem;">
                    <span style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:var(--radius-pill);padding:.3rem .8rem;font-size:.78rem;color:rgba(255,255,255,.6);display:flex;align-items:center;gap:.35rem;">
                        <i class="fa-regular fa-clock"></i> {{ $duration }}
                    </span>
                    <span style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:var(--radius-pill);padding:.3rem .8rem;font-size:.78rem;color:rgba(255,255,255,.6);display:flex;align-items:center;gap:.35rem;">
                        <i class="fa-solid fa-laptop"></i> {{ $mode }}
                    </span>
                    <span style="background:rgba(245,166,35,.12);border:1px solid rgba(245,166,35,.25);border-radius:var(--radius-pill);padding:.3rem .8rem;font-size:.78rem;color:var(--gold);display:flex;align-items:center;gap:.35rem;">
                        <i class="fa-solid fa-certificate"></i> {{ $certificate }}
                    </span>
                </div>
            </div>

            <div class="lm-hero__visual lm-reveal lm-reveal--delay-2" aria-hidden="true">
                <div style="position:relative;width:100%;max-width:400px;margin:auto;">
                    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:320px;height:320px;border:1px solid {{ $accentColor }}22;border-radius:50%;"></div>
                    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:420px;height:420px;border:1px solid {{ $accentColor }}0f;border-radius:50%;"></div>
                    <div style="width:160px;height:160px;border-radius:50%;background:linear-gradient(135deg,{{ $accentColor }}22,{{ $accentColor }}44);border:2px solid {{ $accentColor }}33;display:flex;align-items:center;justify-content:center;margin:auto;font-size:4rem;color:{{ $accentColor }};">
                        <i class="fa-solid {{ $heroIcon }}"></i>
                    </div>
                    <div class="lm-hero__stat-card lm-hero__stat-card--tl" style="left:-10%;top:5%;">
                        <div class="stat-icon" style="color:{{ $accentColor }};"><i class="fa-solid fa-chart-line"></i></div>
                        <div class="stat-num">{{ $stat1Num }}</div>
                        <div class="stat-label">{{ $stat1Label }}</div>
                    </div>
                    <div class="lm-hero__stat-card lm-hero__stat-card--br" style="right:-10%;bottom:5%;">
                        <div class="stat-icon" style="color:var(--gold);"><i class="fa-solid fa-star"></i></div>
                        <div class="stat-num">{{ $stat2Num }}</div>
                        <div class="stat-label">{{ $stat2Label }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Highlights bar --}}
<div style="background:var(--white);border-bottom:1px solid rgba(8,13,30,.06);padding:1.25rem 0;">
    <div class="lm-container">
        <div style="display:flex;align-items:center;gap:2rem;flex-wrap:wrap;justify-content:center;">
            @foreach($highlights as $h)
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.85rem;font-weight:600;color:var(--ink);">
                <i class="fa-solid {{ $h['icon'] }}" style="color:{{ $accentColor }};"></i>
                {{ $h['text'] }}
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- Curriculum --}}
<section class="lm-section lm-section--cream" aria-labelledby="ds-curr-heading">
    <div class="lm-container">
        <div class="lm-text-center lm-reveal">
            <div class="lm-section-label" style="justify-content:center;">What You'll Learn</div>
            <h2 class="lm-section-h2" id="ds-curr-heading">Course Curriculum</h2>
            <p class="lm-section-sub" style="margin-inline:auto;">6 structured modules, built with real industry hiring requirements.</p>
        </div>
        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1.25rem;margin-top:2.5rem;">
            @foreach($curriculum as $i => $mod)
            <div class="lm-reveal lm-reveal--delay-{{ min($i,4) }}" style="background:var(--white);border:1px solid rgba(8,13,30,.07);border-radius:var(--radius-lg);padding:1.5rem;transition:box-shadow .3s,border-color .3s;" onmouseenter="this.style.boxShadow='var(--shadow-md)';this.style.borderColor='{{ $accentColor }}33'" onmouseleave="this.style.boxShadow='';this.style.borderColor='rgba(8,13,30,.07)'">
                <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1rem;">
                    <div style="width:32px;height:32px;border-radius:var(--radius-sm);background:{{ $accentLight }};display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:800;color:{{ $accentColor }};flex-shrink:0;">
                        {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h3 style="font-family:var(--font-display);font-size:.95rem;font-weight:700;color:var(--navy);">{{ $mod['module'] }}</h3>
                </div>
                <ul style="list-style:none;display:flex;flex-direction:column;gap:.4rem;">
                    @foreach($mod['topics'] as $topic)
                    <li style="display:flex;align-items:flex-start;gap:.4rem;font-size:.82rem;color:var(--slate);">
                        <i class="fa-solid fa-circle-dot" style="color:{{ $accentColor }};font-size:.5rem;margin-top:.35rem;flex-shrink:0;"></i>
                        {{ $topic }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Tools --}}
<section class="lm-section lm-section--white" aria-labelledby="ds-tools-heading">
    <div class="lm-container lm-text-center">
        <div class="lm-reveal">
            <div class="lm-section-label" style="justify-content:center;">Tech Stack</div>
            <h2 class="lm-section-h2" id="ds-tools-heading">Tools &amp; Technologies You'll Master</h2>
        </div>
        <div class="lm-reveal lm-reveal--delay-1" style="display:flex;flex-wrap:wrap;gap:1rem;justify-content:center;margin-top:2rem;">
            @foreach($toolsLogos as $tool)
            <div style="background:var(--mist);border:1.5px solid rgba(8,13,30,.07);border-radius:var(--radius-lg);padding:.9rem 1.4rem;display:flex;align-items:center;gap:.6rem;font-size:.85rem;font-weight:600;color:var(--ink);transition:all .2s;cursor:default;" onmouseenter="this.style.borderColor='{{ $accentColor }}';this.style.color='{{ $accentColor }}'" onmouseleave="this.style.borderColor='rgba(8,13,30,.07)';this.style.color='var(--ink)'">
                @if(!empty($tool['icon']))
                <i class="fa-brands {{ $tool['icon'] }}" style="font-size:1.2rem;"></i>
                @endif
                {{ $tool['name'] }}
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Why us --}}
<section class="lm-section lm-section--cream" aria-labelledby="ds-why-heading">
    <div class="lm-container">
        <div class="lm-text-center lm-reveal">
            <div class="lm-section-label" style="justify-content:center;">Why Li-Mat</div>
            <h2 class="lm-section-h2" id="ds-why-heading">Why Choose Li-Mat for Data Science?</h2>
        </div>
        <div class="lm-why__grid lm-mt-3">
            @php
            $whyPoints = [
                ['icon'=>'fa-chalkboard-user','bg'=>'linear-gradient(135deg,#dbeafe,#bfdbfe)','color'=>'#1d4ed8','title'=>'Expert Instructors','desc'=>'Industry data scientists with 10+ years of hands-on experience teach every session.'],
                ['icon'=>'fa-laptop-code','bg'=>'linear-gradient(135deg,#dcfce7,#bbf7d0)','color'=>'#15803d','title'=>'Real Industry Projects','desc'=>'Build production-grade ML pipelines that employers want to see in your portfolio.'],
                ['icon'=>'fa-certificate','bg'=>'linear-gradient(135deg,#ffedd5,#fed7aa)','color'=>'#c2410c','title'=>'Globally Recognized Certificate','desc'=>'Certificate valued by companies across India and internationally.'],
                ['icon'=>'fa-briefcase','bg'=>'linear-gradient(135deg,#f3e8ff,#e9d5ff)','color'=>'#7e22ce','title'=>'Placement Support','desc'=>'Resume review, mock interviews, and dedicated placement drives with top companies.'],
            ];
            @endphp
            @foreach($whyPoints as $i => $p)
            <div class="lm-why-card lm-reveal lm-reveal--delay-{{ $i }}">
                <div class="lm-why-card__icon" style="background:{{ $p['bg'] }};color:{{ $p['color'] }};">
                    <i class="fa-solid {{ $p['icon'] }}"></i>
                </div>
                <h3>{{ $p['title'] }}</h3>
                <p>{{ $p['desc'] }}</p>
            </div>
            @endforeach
        </div>
    </div>
</section>

{{-- Placement logos --}}
{{-- <section class="lm-section lm-section--white" aria-labelledby="ds-placement-heading">
    <div class="lm-container lm-text-center">
        <div class="lm-reveal">
            <div class="lm-section-label" style="justify-content:center;">Placement Partners</div>
            <h2 class="lm-section-h2" id="ds-placement-heading">Our Students Work At</h2>
        </div>
        <div class="lm-reveal lm-reveal--delay-1" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:2.5rem;margin-top:2.5rem;">
            @foreach($placements as $logo)
            <img src="{{ $logo }}" alt="Placement company partner" style="height:60px;width:auto;object-fit:contain;filter:grayscale(1) opacity(.30);transition:filter .25s;" onmouseenter="this.style.filter='grayscale(0) opacity(1)'" onmouseleave="this.style.filter='grayscale(1) opacity(.55)'" loading="lazy">
            @endforeach
            
        </div>
    </div>
</section> --}}
<div class="hiring-companies-section fade-in-up" style="max-width:1100px; margin:40px auto; background-color:#ffffff; border-radius:28px; padding:50px 40px; box-shadow:0 4px 24px rgba(0,0,0,0.06); font-family:'Inter',sans-serif;">

    <h3 class="text-center hire-title" style="text-align:center; font-size:28px; font-weight:800; color:#121c2b; margin:0 0 50px 0; letter-spacing:-0.3px; line-height:1.3;">
      Top Companies Hiring Data Science <br>Professionals
    </h3>

    <div class="company-logos" style="display:grid; grid-template-columns:repeat(5, 1fr); gap:48px 30px; align-items:center; justify-items:center;">

        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:100px;"><img src="{{ ('images/microsoft.jpeg') }}" alt="Microsoft" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:100px;"><img src="{{ ('images/amazon.jpeg') }}" alt="Amazon" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:100px;"><img src="{{('images/google.jpeg') }}" alt="Google" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{('images/hdfc.jpeg') }}" alt="HDFC Bank" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/icici.jpeg') }}" alt="ICICI Bank" style="max-height:80px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/j.i.morgan.jpeg') }}" alt="J.P.Morgan" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/wamart.jpeg') }}" alt="Walmart" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/reliance.jpeg') }}" alt="Reliance" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/jio.jpeg') }}" alt="Jio" style="max-height:48px; max-width:70px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/airtel.jpeg') }}" alt="Airtel" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:50px;"><img src="{{ ('images/tcs.jpeg') }}" alt="TCS" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/kpmg.jpeg') }}" alt="KPMG" style="max-height:42px; max-width:130px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/ey.jpeg') }}" alt="EY" style="max-height:80px; max-width:80px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/goldman.jpeg') }}" alt="Goldman Sachs" style="max-height:80px; max-width:90px; width:auto; object-fit:contain; display:block;"></div>
        
        <div class="company-logo-item" style="display:flex; align-items:center; justify-content:center; min-height:70px;"><img src="{{ ('images/accenture.jpeg') }}" alt="Accenture" style="max-height:90px; max-width:120px; width:auto; object-fit:contain; display:block;"></div>

    </div>
</div>

{{-- tranding course --}}
<section class="trending-courses" id="trending-courses"
    style="width:100%; padding:45px 0 60px; background:linear-gradient(180deg,#6685d3 0%,#536da8 28%,#293b61 70%,#172643 100%); overflow:hidden; font-family:Arial,Helvetica,sans-serif;">

    <div class="container"
        style="width:100%; max-width:1280px; margin:0 auto; padding:0 12px; box-sizing:border-box;">

        <!-- HEADER -->
        <div class="section-header text-center fade-in-up"
            style="text-align:center; margin-bottom:22px;">

            <span class="trending-label"
                style="display:inline-flex; align-items:center; gap:10px; padding:11px 28px; border:1px solid rgba(255,193,7,.45); border-radius:35px; color:#ffc107; font-size:17px; font-weight:700; letter-spacing:1.2px; text-transform:uppercase; margin-bottom:32px;">

                <i class="fa-solid fa-fire"
                    style="color:#ff6b35; font-size:18px;"></i>

                Trending Now

            </span>

            <h2
                style="margin:0 0 38px; color:#fff; font-size:56px; line-height:1; font-weight:800; letter-spacing:-2px;">
                Trending Courses
            </h2>

            <p
                style="margin:0 auto; max-width:1000px; color:rgba(255,255,255,.68); font-size:22px; line-height:1.5; font-weight:400;">
                Explore the most popular courses handpicked by thousands of learners worldwide.
            </p>

        </div>


        <!-- GRID -->
        <div class="trending-grid fade-in-up"
            style="display:grid; grid-template-columns:repeat(4,1fr); gap:18px; align-items:stretch;">


            <!-- =====================================================
                 CARD 1 - PYTHON
            ====================================================== -->

            <div class="trending-card" id="trending-card-1"
                style="position:relative; min-width:0; overflow:hidden; background:#293a5d; border-radius:20px 20px 0 0; border:1px solid rgba(255,255,255,.13); box-shadow:0 10px 25px rgba(0,0,0,.18); transition:all .35s ease; transform:translateY(0);"
                onmouseover="this.style.transform='translateY(-10px) scale(1.02)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,.40)'; this.style.borderColor='rgba(255,193,7,.55)';"
                onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,.18)'; this.style.borderColor='rgba(255,255,255,.13)';">


                <div class="trending-card-img"
                    style="position:relative; width:100%; height:245px; overflow:hidden; background:#fff;">

                    <img src="{{ asset('images/python2.webp') }}"
                        alt="Python for Data Science Course"
                        style="width:100%; height:100%; display:block; object-fit:cover; object-position:center; transition:transform .5s ease;"
                        onmouseover="this.style.transform='scale(1.06)';"
                        onmouseout="this.style.transform='scale(1)';">

                    <span class="popular-badge"
                        style="position:absolute; top:20px; left:20px; z-index:5; display:inline-flex; align-items:center; gap:6px; padding:10px 17px; border-radius:9px; background:linear-gradient(135deg,#ff6338,#ff9544); color:#fff; font-size:13px; font-weight:800; letter-spacing:.5px; text-transform:uppercase; box-shadow:0 5px 14px rgba(255,99,56,.3);">

                        <i class="fa-solid fa-bolt"></i>
                        Popular

                    </span>

                </div>


                <div class="trending-card-body"
                    style="padding:17px 18px 16px; background:#293b60;">

                    <h3 class="trending-card-title"
                        style="min-height:52px; margin:0 0 10px; color:#fff; font-size:20px; line-height:1.3; font-weight:700;">

                        Python for Data Science & ML Bootcamp

                    </h3>

                    <p class="trending-card-desc"
                        style="min-height:50px; margin:0 0 12px; color:rgba(255,255,255,.58); font-size:15px; line-height:1.5;">

                        Master Python, NumPy, Pandas, Matplotlib, Seaborn, and Scikit-Learn for real-world data analysis.

                    </p>


                    <div class="trending-card-rating"
                        style="display:flex; align-items:center; flex-wrap:nowrap; gap:6px; padding-bottom:12px; border-bottom:1px solid rgba(255,255,255,.08);">

                        <div class="stars"
                            style="display:flex; align-items:center; gap:2px; color:#ffc107; white-space:nowrap;">

                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>

                        </div>

                        <span
                            style="color:#ffc107; font-size:15px; font-weight:700;">
                            4.7
                        </span>

                        <span
                            style="color:rgba(255,255,255,.5); font-size:13px; white-space:nowrap;">
                            (32,813 ratings)
                        </span>

                    </div>


                    <div class="trending-card-footer"
                        style="padding-top:12px;">

                        <a href="{{ url('/data-science') }}"
                            class="btn-know-more"
                            style="width:100%; min-height:43px; display:flex; align-items:center; justify-content:center; gap:8px; box-sizing:border-box; border:1px solid rgba(255,193,7,.5); border-radius:10px; background:rgba(255,255,255,.04); color:#ffc107; text-decoration:none; font-size:13px; font-weight:800; letter-spacing:1px; text-transform:uppercase; transition:all .3s ease;"
                            onmouseover="this.style.background='#ffc107'; this.style.color='#1d2d4b'; this.style.transform='translateY(-2px)';"
                            onmouseout="this.style.background='rgba(255,255,255,.04)'; this.style.color='#ffc107'; this.style.transform='translateY(0)';">

                            Know more
                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>


            <!-- =====================================================
                 CARD 2 - MACHINE LEARNING
            ====================================================== -->

            <div class="trending-card" id="trending-card-2"
                style="position:relative; min-width:0; overflow:hidden; background:#293a5d; border-radius:20px 20px 0 0; border:1px solid rgba(255,255,255,.13); box-shadow:0 10px 25px rgba(0,0,0,.18); transition:all .35s ease; transform:translateY(0);"
                onmouseover="this.style.transform='translateY(-10px) scale(1.02)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,.40)'; this.style.borderColor='rgba(255,193,7,.55)';"
                onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,.18)'; this.style.borderColor='rgba(255,255,255,.13)';">


                <div class="trending-card-img"
                    style="position:relative; width:100%; height:245px; overflow:hidden; background:#fff;">

                    <img src="{{ asset('images/machinelearning.jpg') }}"
                        alt="Machine Learning A-Z Course"
                        style="width:100%; height:100%; display:block; object-fit:cover; object-position:center; transition:transform .5s ease;"
                        onmouseover="this.style.transform='scale(1.06)';"
                        onmouseout="this.style.transform='scale(1)';">

                    <span class="popular-badge"
                        style="position:absolute; top:20px; left:20px; z-index:5; display:inline-flex; align-items:center; gap:6px; padding:10px 17px; border-radius:9px; background:linear-gradient(135deg,#ff6338,#ff9544); color:#fff; font-size:13px; font-weight:800; text-transform:uppercase; box-shadow:0 5px 14px rgba(255,99,56,.3);">

                        <i class="fa-solid fa-bolt"></i>
                        Popular

                    </span>

                </div>


                <div class="trending-card-body"
                    style="padding:17px 18px 16px; background:#293b60;">

                    <h3 class="trending-card-title"
                        style="min-height:52px; margin:0 0 10px; color:#ffc107; font-size:20px; line-height:1.3; font-weight:700;">

                        Machine Learning A-Z: AI, Python & R

                    </h3>

                    <p
                        style="min-height:50px; margin:0 0 12px; color:rgba(255,255,255,.58); font-size:15px; line-height:1.5;">

                        Learn to create Machine Learning algorithms in Python & R from industry experts with hands-on projects.

                    </p>


                    <div
                        style="display:flex; align-items:center; gap:6px; padding-bottom:12px; border-bottom:1px solid rgba(255,255,255,.08);">

                        <div
                            style="display:flex; gap:2px; color:#ffc107; white-space:nowrap;">

                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>

                        </div>

                        <span
                            style="color:#ffc107; font-size:15px; font-weight:700;">
                            4.8
                        </span>

                        <span
                            style="color:rgba(255,255,255,.5); font-size:13px; white-space:nowrap;">
                            (415,156 ratings)
                        </span>

                    </div>


                    <div style="padding-top:12px;">

                        <a href="{{ url('/machine-learning') }}"
                            style="width:100%; min-height:43px; display:flex; align-items:center; justify-content:center; gap:8px; box-sizing:border-box; border:1px solid rgba(255,193,7,.5); border-radius:10px; background:rgba(255,255,255,.04); color:#ffc107; text-decoration:none; font-size:13px; font-weight:800; letter-spacing:1px; text-transform:uppercase; transition:all .3s ease;"
                            onmouseover="this.style.background='#ffc107'; this.style.color='#1d2d4b'; this.style.transform='translateY(-2px)';"
                            onmouseout="this.style.background='rgba(255,255,255,.04)'; this.style.color='#ffc107'; this.style.transform='translateY(0)';">

                            Know more
                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>


            <!-- =====================================================
                 CARD 3 - DIGITAL MARKETING
            ====================================================== -->

            <div class="trending-card" id="trending-card-3"
                style="position:relative; min-width:0; overflow:hidden; background:#293a5d; border-radius:20px 20px 0 0; border:1px solid rgba(255,255,255,.13); box-shadow:0 10px 25px rgba(0,0,0,.18); transition:all .35s ease; transform:translateY(0);"
                onmouseover="this.style.transform='translateY(-10px) scale(1.02)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,.40)'; this.style.borderColor='rgba(255,193,7,.55)';"
                onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,.18)'; this.style.borderColor='rgba(255,255,255,.13)';">


                <div class="trending-card-img"
                    style="position:relative; width:100%; height:245px; overflow:hidden; background:#fff;">

                    <img src="{{ asset('images/digitalm.png') }}"
                        alt="Digital Marketing Specialization Course"
                        style="width:100%; height:100%; display:block; object-fit:cover; object-position:center; transition:transform .5s ease;"
                        onmouseover="this.style.transform='scale(1.06)';"
                        onmouseout="this.style.transform='scale(1)';">

                    <span class="popular-badge"
                        style="position:absolute; top:20px; left:20px; z-index:5; display:inline-flex; align-items:center; gap:6px; padding:10px 17px; border-radius:9px; background:linear-gradient(135deg,#ff6338,#ff9544); color:#fff; font-size:13px; font-weight:800; text-transform:uppercase;">

                        <i class="fa-solid fa-bolt"></i>
                        Popular

                    </span>

                </div>


                <div class="trending-card-body"
                    style="padding:17px 18px 16px; background:#293b60;">

                    <h3
                        style="min-height:52px; margin:0 0 10px; color:#fff; font-size:20px; line-height:1.3; font-weight:700;">

                        Digital Marketing Specialization

                    </h3>

                    <p
                        style="min-height:50px; margin:0 0 12px; color:rgba(255,255,255,.58); font-size:15px; line-height:1.5;">

                        Learn SEO, social media, and online advertising to grow brands digitally.

                    </p>


                    <div
                        style="display:flex; align-items:center; gap:6px; padding-bottom:12px; border-bottom:1px solid rgba(255,255,255,.08);">

                        <div
                            style="display:flex; gap:2px; color:#ffc107; white-space:nowrap;">

                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-regular fa-star"></i>

                        </div>

                        <span
                            style="color:#ffc107; font-size:15px; font-weight:700;">
                            4.6
                        </span>

                        <span
                            style="color:rgba(255,255,255,.5); font-size:13px; white-space:nowrap;">
                            (29,605 ratings)
                        </span>

                    </div>


                    <div style="padding-top:12px;">

                        <a href="{{ url('/digital-marketing') }}"
                            style="width:100%; min-height:43px; display:flex; align-items:center; justify-content:center; gap:8px; box-sizing:border-box; border:1px solid rgba(255,193,7,.5); border-radius:10px; background:rgba(255,255,255,.04); color:#ffc107; text-decoration:none; font-size:13px; font-weight:800; letter-spacing:1px; text-transform:uppercase; transition:all .3s ease;"
                            onmouseover="this.style.background='#ffc107'; this.style.color='#1d2d4b'; this.style.transform='translateY(-2px)';"
                            onmouseout="this.style.background='rgba(255,255,255,.04)'; this.style.color='#ffc107'; this.style.transform='translateY(0)';">

                            Know more
                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>


            <!-- =====================================================
                 CARD 4 - DATA ANALYTICS
            ====================================================== -->

            <div class="trending-card" id="trending-card-4"
                style="position:relative; min-width:0; overflow:hidden; background:#293a5d; border-radius:20px 20px 0 0; border:1px solid rgba(255,255,255,.13); box-shadow:0 10px 25px rgba(0,0,0,.18); transition:all .35s ease; transform:translateY(0);"
                onmouseover="this.style.transform='translateY(-10px) scale(1.02)'; this.style.boxShadow='0 20px 40px rgba(0,0,0,.40)'; this.style.borderColor='rgba(255,193,7,.55)';"
                onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 10px 25px rgba(0,0,0,.18)'; this.style.borderColor='rgba(255,255,255,.13)';">


                <div class="trending-card-img"
                    style="position:relative; width:100%; height:245px; overflow:hidden; background:#fff;">

                    <img src="{{ asset('images/digitalana.png') }}"
                        alt="Data Analytics with Power BI Course"
                        style="width:100%; height:100%; display:block; object-fit:cover; object-position:center; transition:transform .5s ease;"
                        onmouseover="this.style.transform='scale(1.06)';"
                        onmouseout="this.style.transform='scale(1)';">

                    <span class="popular-badge"
                        style="position:absolute; top:20px; left:20px; z-index:5; display:inline-flex; align-items:center; gap:6px; padding:10px 17px; border-radius:9px; background:#ffc516; color:#111; font-size:13px; font-weight:800; text-transform:uppercase; box-shadow:0 5px 14px rgba(255,197,22,.25);">

                        <i class="fa-solid fa-bolt"></i>
                        Bestseller

                    </span>

                </div>


                <div class="trending-card-body"
                    style="padding:17px 18px 16px; background:#293b60;">

                    <h3
                        style="min-height:52px; margin:0 0 10px; color:#fff; font-size:20px; line-height:1.3; font-weight:700;">

                        Data Analytics with Power BI

                    </h3>

                    <p
                        style="min-height:50px; margin:0 0 12px; color:rgba(255,255,255,.58); font-size:15px; line-height:1.5;">

                        Transform raw data into interactive dashboards. Master Power BI, DAX, and advanced analytics.

                    </p>


                    <div
                        style="display:flex; align-items:center; gap:6px; padding-bottom:12px; border-bottom:1px solid rgba(255,255,255,.08);">

                        <div
                            style="display:flex; gap:2px; color:#ffc107; white-space:nowrap;">

                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star"></i>
                            <i class="fa-solid fa-star-half-stroke"></i>

                        </div>

                        <span
                            style="color:#ffc107; font-size:15px; font-weight:700;">
                            4.7
                        </span>

                        <span
                            style="color:rgba(255,255,255,.5); font-size:13px; white-space:nowrap;">
                            (283,539 ratings)
                        </span>

                    </div>


                    <div style="padding-top:12px;">

                        <a href="{{ url('/data-analytics') }}"
                            style="width:100%; min-height:43px; display:flex; align-items:center; justify-content:center; gap:8px; box-sizing:border-box; border:1px solid rgba(255,193,7,.5); border-radius:10px; background:rgba(255,255,255,.04); color:#ffc107; text-decoration:none; font-size:13px; font-weight:800; letter-spacing:1px; text-transform:uppercase; transition:all .3s ease;"
                            onmouseover="this.style.background='#ffc107'; this.style.color='#1d2d4b'; this.style.transform='translateY(-2px)';"
                            onmouseout="this.style.background='rgba(255,255,255,.04)'; this.style.color='#ffc107'; this.style.transform='translateY(0)';">

                            Know more
                            <i class="fa-solid fa-arrow-right"></i>

                        </a>

                    </div>

                </div>

            </div>

        </div>
    </div>

</section>

{{-- end --}}

{{-- FAQ --}}
<section class="lm-section lm-section--cream" aria-labelledby="ds-faq-heading">
    <div class="lm-container">
        <div style="max-width:760px;margin:0 auto;">
            <div class="lm-text-center lm-reveal" style="margin-bottom:2.5rem;">
                <div class="lm-section-label" style="justify-content:center;">FAQ</div>
                <h2 class="lm-section-h2" id="ds-faq-heading">Frequently Asked Questions</h2>
            </div>
            <div style="display:flex;flex-direction:column;gap:.75rem;">
                @foreach($faqItems as $i => $faq)
                <div class="lm-reveal lm-reveal--delay-{{ min($i,3) }}" style="background:var(--white);border:1px solid rgba(8,13,30,.07);border-radius:var(--radius-lg);overflow:hidden;">
                    <button
                        style="width:100%;display:flex;align-items:center;justify-content:space-between;padding:1.1rem 1.4rem;font-size:.93rem;font-weight:600;color:var(--navy);background:none;border:none;cursor:pointer;text-align:left;gap:1rem;font-family:var(--font-display);"
                        onclick="const b=this.nextElementSibling,i=this.querySelector('i'),o=b.style.display==='block';b.style.display=o?'none':'block';i.style.transform=o?'rotate(0deg)':'rotate(45deg)';"
                    >
                        <span>{{ $faq['q'] }}</span>
                        <i class="fa-solid fa-plus" style="transition:transform .25s;flex-shrink:0;font-size:.85rem;color:{{ $accentColor }};"></i>
                    </button>
                    <div style="display:none;padding:0 1.4rem 1.2rem;font-size:.9rem;color:var(--slate);line-height:1.7;border-top:1px solid rgba(8,13,30,.06);">
                        <div style="padding-top:.9rem;">{{ $faq['a'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>

{{-- Final CTA --}}
<section class="lm-cta-strip">
    <div class="lm-container">
        <div class="lm-cta-strip__inner">
            <div class="lm-reveal">
                <div class="lm-cta-strip__eyebrow">Limited Seats — Next Cohort Filling Fast</div>
                <h2 class="lm-cta-strip__h2">Ready to start your Data Science journey?</h2>
            </div>
            <div class="lm-reveal lm-reveal--delay-1" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center;">
                <a href="{{ route('enroll', ['course' => $course]) }}" class="lm-btn lm-btn--gold lm-btn--lg lm-btn--pill">
                    Enroll Now <span class="lm-btn__arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="https://wa.me/918799488096" class="lm-btn lm-btn--outline lm-btn--lg lm-btn--pill" style="color:rgba(255,255,255,.7);border-color:rgba(255,255,255,.2);" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

<section class="compliances-section"
    style="position:relative; width:100%; padding:30px 0 95px; overflow:hidden; background:#f8f8f5; font-family:Arial,Helvetica,sans-serif;">

    <!-- Background Pattern -->
    <div class="tech-pattern-overlay"
        style="position:absolute; top:0; right:0; width:25%; height:100%; opacity:.45; background-image:radial-gradient(#d7d7d7 1.2px,transparent 1.2px); background-size:14px 14px; pointer-events:none;">
    </div>


    <div class="container"
        style="position:relative; z-index:2; width:100%; max-width:1440px; margin:0 auto; padding:0 20px; box-sizing:border-box;">

        <!-- SECTION HEADER -->
        <div class="section-header text-center fade-in-up"
            style="text-align:center; margin-bottom:20px;">

            <h2 class="text-black"
                style="margin:0 0 25px; color:#111; font-size:42px; font-weight:800; line-height:1.2;">
                Our Compliances
            </h2>

        </div>


        <!-- COMPLIANCES WRAPPER -->
        <div class="compliances-wrapper fade-in-up"
            style="position:relative; width:85%; max-width:1420px; margin:0 auto; padding:25px 40px 35px; box-sizing:border-box; background:rgba(255,255,255,.96); border-radius:50px; box-shadow:0 18px 45px rgba(0,0,0,.18);">

            <div class="compliances-container"
                style="width:100%;">

                <!-- CERTIFICATE GRID -->
                <div class="cert-grid"
                    style="display:grid; grid-template-columns:repeat(4,1fr); gap:35px; align-items:center; justify-content:center;">


                    <!-- CERTIFICATE 1 -->
                    <div class="cert-item"
                        style="display:flex; align-items:center; justify-content:center; min-width:0; padding:18px; background:#fff; border-radius:0 18px 18px 18px; box-shadow:10px 10px 0 rgba(230,230,230,.65), 0 3px 10px rgba(0,0,0,.08); transition:all .35s ease; transform:translateY(0);"
                        onmouseover="this.style.transform='translateY(-10px) scale(1.03)'; this.style.boxShadow='10px 15px 0 rgba(220,220,220,.65),0 15px 30px rgba(0,0,0,.18)';"
                        onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='10px 10px 0 rgba(230,230,230,.65),0 3px 10px rgba(0,0,0,.08)';">

                        <img src="{{ asset('images/cmm1.png') }}"
                            alt="CMMI Level 3 Compliance Certificate"
                            style="display:block; width:100%; max-width:230px; height:325px; object-fit:contain; border-radius:4px; transition:transform .4s ease;"
                            onmouseover="this.style.transform='scale(1.03)';"
                            onmouseout="this.style.transform='scale(1)';">

                    </div>


                    <!-- CERTIFICATE 2 -->
                    <div class="cert-item"
                        style="display:flex; align-items:center; justify-content:center; min-width:0; padding:18px; background:#fff; border-radius:0 18px 18px 18px; box-shadow:10px 10px 0 rgba(230,230,230,.65),0 3px 10px rgba(0,0,0,.08); transition:all .35s ease; transform:translateY(0);"
                        onmouseover="this.style.transform='translateY(-10px) scale(1.03)'; this.style.boxShadow='10px 15px 0 rgba(220,220,220,.65),0 15px 30px rgba(0,0,0,.18)';"
                        onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='10px 10px 0 rgba(230,230,230,.65),0 3px 10px rgba(0,0,0,.08)';">

                        <img src="{{ asset('images/iso.png') }}"
                            alt="ISO/IEC 20000 Compliance Certificate"
                            style="display:block; width:100%; max-width:230px; height:325px; object-fit:contain; border-radius:4px; transition:transform .4s ease;"
                            onmouseover="this.style.transform='scale(1.03)';"
                            onmouseout="this.style.transform='scale(1)';">

                    </div>


                    <!-- CERTIFICATE 3 -->
                    <div class="cert-item"
                        style="display:flex; align-items:center; justify-content:center; min-width:0; padding:18px; background:#fff; border-radius:0 18px 18px 18px; box-shadow:10px 10px 0 rgba(230,230,230,.65),0 3px 10px rgba(0,0,0,.08); transition:all .35s ease; transform:translateY(0);"
                        onmouseover="this.style.transform='translateY(-10px) scale(1.03)'; this.style.boxShadow='10px 15px 0 rgba(220,220,220,.65),0 15px 30px rgba(0,0,0,.18)';"
                        onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='10px 10px 0 rgba(230,230,230,.65),0 3px 10px rgba(0,0,0,.08)';">

                        <img src="{{ asset('images/iso1.png') }}"
                            alt="ISO/IEC 27001 Compliance Certificate"
                            style="display:block; width:100%; max-width:230px; height:325px; object-fit:contain; border-radius:4px; transition:transform .4s ease;"
                            onmouseover="this.style.transform='scale(1.03)';"
                            onmouseout="this.style.transform='scale(1)';">

                    </div>


                    <!-- CERTIFICATE 4 -->
                    <div class="cert-item"
                        style="display:flex; align-items:center; justify-content:center; min-width:0; padding:18px; background:#fff; border-radius:0 18px 18px 18px; box-shadow:10px 10px 0 rgba(230,230,230,.65),0 3px 10px rgba(0,0,0,.08); transition:all .35s ease; transform:translateY(0);"
                        onmouseover="this.style.transform='translateY(-10px) scale(1.03)'; this.style.boxShadow='10px 15px 0 rgba(220,220,220,.65),0 15px 30px rgba(0,0,0,.18)';"
                        onmouseout="this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='10px 10px 0 rgba(230,230,230,.65),0 3px 10px rgba(0,0,0,.08)';">

                        <img src="{{ asset('images/qm.png') }}"
                            alt="ISO 9001 Compliance Certificate"
                            style="display:block; width:100%; max-width:230px; height:325px; object-fit:contain; border-radius:4px; transition:transform .4s ease;"
                            onmouseover="this.style.transform='scale(1.03)';"
                            onmouseout="this.style.transform='scale(1)';">

                    </div>

                </div>

            </div>

        </div>

    </div>


    <!-- REQUEST BAR -->
    <div class="request-bar"
        style="position:absolute; left:0; bottom:25px; width:100%; z-index:5;">

        <div class="container bar-content"
            style="width:100%; max-width:1440px; margin:0 auto; padding:0 20px; display:flex; align-items:center; justify-content:space-between; box-sizing:border-box;">

            <!-- REQUEST CALL BACK -->
            <a href="https://wa.me/918799488096"
                class="btn-request"
                style="display:inline-flex; align-items:center; justify-content:center; min-width:315px; height:68px; padding:0 35px; box-sizing:border-box; background:#ffc107; color:#fff; text-decoration:none; font-size:21px; font-weight:700; border-radius:0 40px 40px 0; box-shadow:0 8px 20px rgba(255,193,7,.25); transition:all .35s ease;"
                onmouseover="this.style.background='#ffae00'; this.style.transform='translateY(-4px) scale(1.02)'; this.style.boxShadow='0 12px 25px rgba(255,193,7,.4)';"
                onmouseout="this.style.background='#ffc107'; this.style.transform='translateY(0) scale(1)'; this.style.boxShadow='0 8px 20px rgba(255,193,7,.25)';">

                Request a Call Back

            </a>


            <!-- BACK TO TOP -->
            <div class="back-to-top"
                id="backToTop"
                style="width:58px; height:58px; display:flex; align-items:center; justify-content:center; border:1px solid rgba(255,255,255,.8); border-radius:15px; background:rgba(255,255,255,.25); color:#fff; font-size:20px; cursor:pointer; transition:all .3s ease;"
                onmouseover="this.style.background='#ffc107'; this.style.transform='translateY(-5px)';"
                onmouseout="this.style.background='rgba(255,255,255,.25)'; this.style.transform='translateY(0)';">

                <i class="fa-solid fa-angles-up"></i>

            </div>

        </div>

    </div>


    <!-- WAVE / DECORATIVE BACKGROUND -->
    <div class="wave-bg"
        style="position:absolute; right:-80px; bottom:-100px; width:500px; height:300px; border-radius:50%; background:rgba(255,255,255,.25); transform:rotate(-8deg); pointer-events:none;">
    </div>

</section>

</main>
@endsection
