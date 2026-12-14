{{--
    COURSE PAGE TEMPLATE — Li-Mat Redesign
    ─────────────────────────────────────────────────────────────
    HOW TO USE: Each course page extends layouts.app and
    overrides the variables below in its @section('head').

    Required variables (set via @php ... @endphp at top of page):
      $course        = URL slug  e.g. 'data-science'
      $pageTitle     = SEO title
      $heroLabel     = Small badge text
      $heroTitle     = H1 (may include <em> tags)
      $heroSubtitle  = H3 below title
      $heroDesc      = Paragraph description
      $accentColor   = Hex/var e.g. '#22c55e'
      $accentLight   = Light tint e.g. 'rgba(34,197,94,.1)'
      $heroIcon      = FontAwesome class e.g. 'fa-database'
      $stat1Num, $stat1Label  (hero stat card 1)
      $stat2Num, $stat2Label  (hero stat card 2)
      $highlights    = array of { icon, text } strings
      $duration, $mode, $cohort, $certificate (course meta)
      $curriculum    = array of { module, topics[] }
      $toolsLogos    = array of { name, icon/img }
      $placements    = array of company logo asset paths
      $faqItems      = array of { q, a }

    This template is fully standalone — it contains all
    sections used across all course pages.
    ─────────────────────────────────────────────────────────────
--}}
@extends('layouts.app')

@section('head')
    <title>{{ $pageTitle ?? 'Course | Li-Mat Soft Solutions' }}</title>
    <meta name="description" content="{{ $heroDesc ?? 'Enroll in this course at Li-Mat Soft Solutions, Bengaluru.' }}">
@endsection

@section('content')
<main>

{{-- ============================================================
     COURSE HERO
     ============================================================ --}}
<section class="lm-hero" style="min-height:80vh;" aria-labelledby="course-hero-heading">
    <div class="lm-hero__bg" style="background:
        radial-gradient(ellipse 60% 70% at 75% 55%, {{ $accentLight ?? 'rgba(34,197,94,.12)' }} 0%, transparent 55%),
        radial-gradient(ellipse 40% 50% at 15% 25%, rgba(245,166,35,.07) 0%, transparent 50%);
    " aria-hidden="true"></div>
    <div class="lm-hero__grid-lines" aria-hidden="true"></div>

    <div class="lm-container">
        <div class="lm-hero__inner">
            <div class="lm-hero__copy">

                <div class="lm-hero__label lm-reveal" style="background:{{ $accentLight ?? 'rgba(34,197,94,.1)' }};border-color:{{ $accentColor ?? '#22c55e' }}33;color:{{ $accentColor ?? '#22c55e' }};">
                    {{ $heroLabel ?? 'Professional Certification 2026' }}
                </div>

                <h1 class="lm-hero__h1 lm-reveal lm-reveal--delay-1" id="course-hero-heading">
                    {!! $heroTitle ?? 'Course Title' !!}
                </h1>

                @if(!empty($heroSubtitle))
                <h2 class="lm-reveal lm-reveal--delay-1" style="font-family:var(--font-display);font-size:1.1rem;font-weight:500;color:rgba(255,255,255,.5);margin-bottom:1rem;letter-spacing:-.01em;">
                    {{ $heroSubtitle }}
                </h2>
                @endif

                <p class="lm-hero__desc lm-reveal lm-reveal--delay-2">{{ $heroDesc ?? '' }}</p>

                <div class="lm-hero__actions lm-reveal lm-reveal--delay-3">
                    <a href="{{ route('enroll', ['course' => $course ?? 'all-courses']) }}" class="lm-btn lm-btn--primary lm-btn--lg">
                        Enroll Now <span class="lm-btn__arrow"><i class="fa-solid fa-arrow-right"></i></span>
                    </a>
                    <a href="https://wa.me/918799488096" class="lm-btn lm-btn--outline lm-btn--lg" style="color:rgba(255,255,255,.7);border-color:rgba(255,255,255,.2);" target="_blank" rel="noopener">
                        <i class="fa-brands fa-whatsapp"></i> Free Demo
                    </a>
                </div>

                {{-- Quick meta pills --}}
                <div class="lm-reveal lm-reveal--delay-4" style="display:flex;gap:.6rem;flex-wrap:wrap;margin-top:1.75rem;">
                    @if(!empty($duration))
                    <span style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:var(--radius-pill);padding:.3rem .8rem;font-size:.78rem;color:rgba(255,255,255,.6);display:flex;align-items:center;gap:.35rem;">
                        <i class="fa-regular fa-clock"></i> {{ $duration }}
                    </span>
                    @endif
                    @if(!empty($mode))
                    <span style="background:rgba(255,255,255,.07);border:1px solid rgba(255,255,255,.12);border-radius:var(--radius-pill);padding:.3rem .8rem;font-size:.78rem;color:rgba(255,255,255,.6);display:flex;align-items:center;gap:.35rem;">
                        <i class="fa-solid fa-laptop"></i> {{ $mode }}
                    </span>
                    @endif
                    @if(!empty($certificate))
                    <span style="background:rgba(245,166,35,.12);border:1px solid rgba(245,166,35,.25);border-radius:var(--radius-pill);padding:.3rem .8rem;font-size:.78rem;color:var(--gold);display:flex;align-items:center;gap:.35rem;">
                        <i class="fa-solid fa-certificate"></i> {{ $certificate }}
                    </span>
                    @endif
                </div>

            </div>

            {{-- Hero visual --}}
            <div class="lm-hero__visual lm-reveal lm-reveal--delay-2" aria-hidden="true">
                <div style="position:relative;width:100%;max-width:400px;margin:auto;">

                    {{-- Glow ring --}}
                    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:320px;height:320px;border:1px solid {{ $accentColor ?? '#22c55e' }}22;border-radius:50%;"></div>
                    <div style="position:absolute;top:50%;left:50%;transform:translate(-50%,-50%);width:420px;height:420px;border:1px solid {{ $accentColor ?? '#22c55e' }}0f;border-radius:50%;"></div>

                    {{-- Icon core --}}
                    <div style="width:160px;height:160px;border-radius:50%;background:linear-gradient(135deg,{{ $accentColor ?? '#22c55e' }}22,{{ $accentColor ?? '#22c55e' }}44);border:2px solid {{ $accentColor ?? '#22c55e' }}33;display:flex;align-items:center;justify-content:center;margin:auto;font-size:4rem;color:{{ $accentColor ?? '#22c55e' }};">
                        <i class="fa-solid {{ $heroIcon ?? 'fa-database' }}"></i>
                    </div>

                    {{-- Floating stat 1 --}}
                    <div class="lm-hero__stat-card lm-hero__stat-card--tl" style="left:-10%;top:5%;">
                        <div class="stat-icon" style="color:{{ $accentColor ?? '#22c55e' }};"><i class="fa-solid fa-chart-line"></i></div>
                        <div class="stat-num">{{ $stat1Num ?? '95%' }}</div>
                        <div class="stat-label">{{ $stat1Label ?? 'Placement Rate' }}</div>
                    </div>

                    {{-- Floating stat 2 --}}
                    <div class="lm-hero__stat-card lm-hero__stat-card--br" style="right:-10%;bottom:5%;">
                        <div class="stat-icon" style="color:var(--gold);"><i class="fa-solid fa-star"></i></div>
                        <div class="stat-num">{{ $stat2Num ?? '4.9/5' }}</div>
                        <div class="stat-label">{{ $stat2Label ?? 'Student Rating' }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ============================================================
     COURSE HIGHLIGHTS BAR
     ============================================================ --}}
@if(!empty($highlights))
<div style="background:var(--white);border-bottom:1px solid rgba(8,13,30,.06);padding:1.25rem 0;">
    <div class="lm-container">
        <div style="display:flex;align-items:center;gap:2rem;flex-wrap:wrap;justify-content:center;">
            @foreach($highlights as $h)
            <div style="display:flex;align-items:center;gap:.5rem;font-size:.85rem;font-weight:600;color:var(--ink);">
                <i class="fa-solid {{ $h['icon'] }}" style="color:{{ $accentColor ?? 'var(--coral)' }};"></i>
                {{ $h['text'] }}
            </div>
            @endforeach
        </div>
    </div>
</div>
@endif

{{-- ============================================================
     CURRICULUM
     ============================================================ --}}
@if(!empty($curriculum))
<section class="lm-section lm-section--cream" aria-labelledby="curriculum-heading">
    <div class="lm-container">
        <div class="lm-text-center lm-reveal">
            <div class="lm-section-label" style="justify-content:center;">What You'll Learn</div>
            <h2 class="lm-section-h2" id="curriculum-heading">Course Curriculum</h2>
            <p class="lm-section-sub" style="margin-inline:auto;">A structured, industry-aligned syllabus built with hiring managers in mind.</p>
        </div>

        <div style="display:grid;grid-template-columns:repeat(auto-fill,minmax(300px,1fr));gap:1.25rem;margin-top:2.5rem;">
            @foreach($curriculum as $i => $mod)
            <div class="lm-reveal lm-reveal--delay-{{ min($i,4) }}" style="background:var(--white);border:1px solid rgba(8,13,30,.07);border-radius:var(--radius-lg);padding:1.5rem;transition:all .3s var(--ease-out);" onmouseenter="this.style.boxShadow='var(--shadow-md)';this.style.borderColor='{{ $accentColor ?? 'var(--coral)' }}33'" onmouseleave="this.style.boxShadow='';this.style.borderColor='rgba(8,13,30,.07)'">
                <div style="display:flex;align-items:center;gap:.6rem;margin-bottom:1rem;">
                    <div style="width:32px;height:32px;border-radius:var(--radius-sm);background:{{ $accentLight ?? 'rgba(34,197,94,.1)' }};display:flex;align-items:center;justify-content:center;font-size:.8rem;font-weight:800;color:{{ $accentColor ?? '#22c55e' }};flex-shrink:0;">
                        {{ str_pad($i + 1, 2, '0', STR_PAD_LEFT) }}
                    </div>
                    <h3 style="font-family:var(--font-display);font-size:.95rem;font-weight:700;color:var(--navy);">{{ $mod['module'] }}</h3>
                </div>
                <ul style="list-style:none;display:flex;flex-direction:column;gap:.4rem;">
                    @foreach($mod['topics'] as $topic)
                    <li style="display:flex;align-items:flex-start;gap:.4rem;font-size:.82rem;color:var(--slate);">
                        <i class="fa-solid fa-circle-dot" style="color:{{ $accentColor ?? '#22c55e' }};font-size:.5rem;margin-top:.35rem;flex-shrink:0;"></i>
                        {{ $topic }}
                    </li>
                    @endforeach
                </ul>
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================================================
     TOOLS & TECHNOLOGIES
     ============================================================ --}}
@if(!empty($toolsLogos))
<section class="lm-section lm-section--white" aria-labelledby="tools-heading">
    <div class="lm-container lm-text-center">
        <div class="lm-reveal">
            <div class="lm-section-label" style="justify-content:center;">Tech Stack</div>
            <h2 class="lm-section-h2" id="tools-heading">Tools &amp; Technologies You'll Master</h2>
        </div>
        <div class="lm-reveal lm-reveal--delay-1" style="display:flex;flex-wrap:wrap;gap:1rem;justify-content:center;margin-top:2rem;">
            @foreach($toolsLogos as $tool)
            <div style="background:var(--mist);border:1px solid rgba(8,13,30,.07);border-radius:var(--radius-lg);padding:.9rem 1.4rem;display:flex;align-items:center;gap:.6rem;font-size:.85rem;font-weight:600;color:var(--ink);transition:all .2s;" onmouseenter="this.style.borderColor='{{ $accentColor ?? 'var(--coral)' }}';this.style.color='{{ $accentColor ?? 'var(--coral)' }}'" onmouseleave="this.style.borderColor='rgba(8,13,30,.07)';this.style.color='var(--ink)'">
                @if(!empty($tool['icon']))
                <i class="fa-brands {{ $tool['icon'] }}" style="font-size:1.2rem;"></i>
                @endif
                {{ $tool['name'] }}
            </div>
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================================================
     WHY CHOOSE THIS COURSE
     ============================================================ --}}
<section class="lm-section lm-section--cream" aria-labelledby="why-course-heading">
    <div class="lm-container">
        <div class="lm-text-center lm-reveal">
            <div class="lm-section-label" style="justify-content:center;">Why Li-Mat</div>
            <h2 class="lm-section-h2" id="why-course-heading">Why Choose Li-Mat for This Course?</h2>
        </div>
        <div class="lm-why__grid lm-mt-3">
            @php
            $whyPoints = [
                ['icon'=>'fa-chalkboard-user','bg'=>'linear-gradient(135deg,#dbeafe,#bfdbfe)','color'=>'#1d4ed8','title'=>'Expert Instructors','desc'=>'Industry veterans with 10+ years of hands-on experience teach every module.'],
                ['icon'=>'fa-laptop-code','bg'=>'linear-gradient(135deg,#ffedd5,#fed7aa)','color'=>'#c2410c','title'=>'Hands-On Projects','desc'=>'Build a real portfolio that employers actually want to see.'],
                ['icon'=>'fa-certificate','bg'=>'linear-gradient(135deg,#dcfce7,#bbf7d0)','color'=>'#15803d','title'=>'Globally Recognized Certificate','desc'=>'Certificate valued by companies across India and abroad.'],
                ['icon'=>'fa-briefcase','bg'=>'linear-gradient(135deg,#f3e8ff,#e9d5ff)','color'=>'#7e22ce','title'=>'Placement Support','desc'=>'Resume building, mock interviews, and direct recruiter connects.'],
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

{{-- ============================================================
     PLACEMENT COMPANIES
     ============================================================ --}}
@if(!empty($placements))
<section class="lm-section lm-section--white" aria-labelledby="placements-heading">
    <div class="lm-container lm-text-center">
        <div class="lm-reveal">
            <div class="lm-section-label" style="justify-content:center;">Placement Partners</div>
            <h2 class="lm-section-h2" id="placements-heading">Our Students Work At</h2>
            <p class="lm-section-sub" style="margin-inline:auto;">Top companies that recruit our graduates.</p>
        </div>
        <div class="lm-reveal lm-reveal--delay-1" style="display:flex;flex-wrap:wrap;align-items:center;justify-content:center;gap:2rem;margin-top:2.5rem;">
            @foreach($placements as $logo)
            <img src="{{ asset($logo) }}" alt="Placement company" style="height:44px;width:auto;object-fit:contain;filter:grayscale(1) opacity(.6);transition:filter .2s;" onmouseenter="this.style.filter='grayscale(0) opacity(1)'" onmouseleave="this.style.filter='grayscale(1) opacity(.6)'" loading="lazy">
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- ============================================================
     FAQ SECTION
     ============================================================ --}}
@if(!empty($faqItems))
<section class="lm-section lm-section--cream" aria-labelledby="faq-heading">
    <div class="lm-container">
        <div style="max-width:760px;margin:0 auto;">
            <div class="lm-text-center lm-reveal" style="margin-bottom:2.5rem;">
                <div class="lm-section-label" style="justify-content:center;">FAQ</div>
                <h2 class="lm-section-h2" id="faq-heading">Frequently Asked Questions</h2>
            </div>
            <div style="display:flex;flex-direction:column;gap:.75rem;">
                @foreach($faqItems as $i => $faq)
                <div class="lm-reveal lm-reveal--delay-{{ min($i,3) }}" style="background:var(--white);border:1px solid rgba(8,13,30,.07);border-radius:var(--radius-lg);overflow:hidden;">
                    <button
                        style="width:100%;display:flex;align-items:center;justify-content:space-between;padding:1.1rem 1.4rem;font-size:.95rem;font-weight:600;color:var(--navy);background:none;border:none;cursor:pointer;text-align:left;gap:1rem;font-family:var(--font-display);"
                        onclick="
                            const body = this.nextElementSibling;
                            const icon = this.querySelector('i');
                            const isOpen = body.style.display === 'block';
                            body.style.display = isOpen ? 'none' : 'block';
                            icon.style.transform = isOpen ? 'rotate(0deg)' : 'rotate(45deg)';
                        "
                        aria-expanded="false"
                    >
                        <span>{{ $faq['q'] }}</span>
                        <i class="fa-solid fa-plus" style="transition:transform .25s;flex-shrink:0;font-size:.85rem;color:var(--coral);"></i>
                    </button>
                    <div style="display:none;padding:0 1.4rem 1.2rem;font-size:.9rem;color:var(--slate);line-height:1.7;border-top:1px solid rgba(8,13,30,.06);">
                        <div style="padding-top:1rem;">{{ $faq['a'] }}</div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
@endif

{{-- ============================================================
     ENROLL CTA
     ============================================================ --}}
<section class="lm-cta-strip">
    <div class="lm-container">
        <div class="lm-cta-strip__inner">
            <div class="lm-reveal">
                <div class="lm-cta-strip__eyebrow">Limited Seats — Next Cohort Filling Fast</div>
                <h2 class="lm-cta-strip__h2">Ready to start your journey in {{ $heroLabel ?? 'this course' }}?</h2>
            </div>
            <div class="lm-reveal lm-reveal--delay-1" style="display:flex;gap:1rem;flex-wrap:wrap;align-items:center;">
                <a href="{{ route('enroll', ['course' => $course ?? 'all-courses']) }}" class="lm-btn lm-btn--gold lm-btn--lg lm-btn--pill">
                    Enroll Now <span class="lm-btn__arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
                <a href="https://wa.me/918799488096" class="lm-btn lm-btn--outline lm-btn--lg lm-btn--pill" style="color:rgba(255,255,255,.7);border-color:rgba(255,255,255,.2);" target="_blank">
                    <i class="fa-brands fa-whatsapp"></i> WhatsApp Us
                </a>
            </div>
        </div>
    </div>
</section>

</main>
@endsection
