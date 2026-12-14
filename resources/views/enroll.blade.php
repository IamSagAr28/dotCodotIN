@extends('layouts.app')

@section('head')
    <title>Enroll in {{ $courseName }} | Li-Mat Soft Solutions</title>
    <meta name="description"
        content="Register for {{ $courseName }} at Li-Mat Soft Solutions. Industry-focused training in Bengaluru with placement support and certification.">
@endsection

@section('content')
    <main>

        {{-- Hero --}}
        <div class="lm-enroll-hero">
            <div class="lm-container lm-reveal">
                <div class="lm-hero__label" style="margin-bottom:1rem;display:inline-flex;">
                    <i class="fa-solid fa-graduation-cap"></i> Enroll Now
                </div>
                <h1>Digital Marketing Course</h1>
                {{-- <h1>{{ $courseName }}</h1> --}}
                <p>Complete the form below and our team will reach out within 24 hours.</p>
            </div>
        </div>

        {{-- Body --}}
        <div class="lm-enroll-body">
            <div class="lm-container">
                <div class="lm-enroll-wrap">

                    {{-- Form card --}}
                    <div class="lm-enroll-form-card lm-reveal">
                        <h2>Your Details</h2>
                        <p class="sub">All fields marked * are required.</p>

                        {{-- Success flash --}}
                        {{-- @if(session('success'))
                        <div class="lm-alert-success" role="alert">
                            <i class="fa-solid fa-circle-check"></i>
                            Thank you! Your enrollment request has been received. We'll contact you within 24 hours.
                        </div>
                        @endif --}}

                        @if(session('success'))
                            <div class="lm-alert-success">
                                {{ session('success') }}
                            </div>
                        @endif

                        <form id="lm-enroll-form" action="{{ route('enroll.submit') }}" method="POST" novalidate>
                            @csrf
                            <div class="lm-form-grid-2">

                                <div class="lm-field">
                                    <label for="name">Full Name *</label>
                                    <input type="text" id="name" name="name" value="{{ old('name') }}"
                                        placeholder="Priya Sharma" required autocomplete="name">
                                    @error('name')
                                        <div class="lm-alert-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="lm-field">
                                    <label for="email">Email Address *</label>
                                    <input type="email" id="email" name="email" value="{{ old('email') }}"
                                        placeholder="priya@example.com" required autocomplete="email">
                                    @error('email')
                                        <div class="lm-alert-error">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="lm-field">
                                    <label for="phone">Phone / WhatsApp *</label>
                                    <input type="tel" id="phone" name="phone" value="{{ old('phone') }}"
                                        placeholder="+91 98765 43210" required autocomplete="tel">
                                    @error('phone')
                                        <div class="lm-alert-error">{{ $message }}</div>
                                    @enderror
                                </div>



                                <div class="lm-field">
                                    <label for="experience">Fresher Or Student</label>
                                    <select id="experience" name="experience">
                                        <option value="fresher" {{ old('experience') === 'fresher' ? 'selected' : '' }}>
                                            Fresher / Student</option>
                                        <option value="0-1" {{ old('experience') === '0-1' ? 'selected' : '' }}>0–1 years
                                        </option>
                                        <option value="1-3" {{ old('experience') === '1-3' ? 'selected' : '' }}>1–3 years
                                        </option>
                                        <option value="3-5" {{ old('experience') === '3-5' ? 'selected' : '' }}>3–5 years
                                        </option>
                                        <option value="5+" {{ old('experience') === '5+' ? 'selected' : '' }}>5+ years
                                        </option>
                                    </select>
                                </div>

                                <div class="lm-field full">
                                    <label for="course">Course Interested In *</label>
                                    <select id="course" name="course" onchange="changeCourse(this.value)" required>
                                        <option value="" disabled {{ old('course') ? '' : 'selected' }}>Select a course
                                        </option>
                                        <option value="data-science" {{ old('course', $courseName ?? '') === 'data-science' || str_contains(old('course', $courseName ?? ''), 'Data Science') ? 'selected' : '' }}>Data Science</option>
                                        <option value="machine-learning" {{ str_contains(old('course', $courseName ?? ''), 'Machine Learning') ? 'selected' : '' }}>Machine Learning</option>
                                        <option value="agentic-ai" {{ str_contains(old('course', $courseName ?? ''), 'Agentic AI') ? 'selected' : '' }}>Agentic AI</option>
                                        <option value="digital-marketing" {{ str_contains(old('course', $courseName ?? ''), 'Digital Marketing') ? 'selected' : '' }}>Digital Marketing</option>
                                        <option value="cyber-security" {{ str_contains(old('course', $courseName ?? ''), 'Cyber Security') ? 'selected' : '' }}>Cyber Security</option>
                                        <option value="ceh" {{ str_contains(old('course', $courseName ?? ''), 'CEH') ? 'selected' : '' }}>CEH Training</option>
                                        <option value="cissp" {{ str_contains(old('course', $courseName ?? ''), 'CISSP') ? 'selected' : '' }}>CISSP Training</option>
                                        <option value="fullstack-java" {{ str_contains(old('course', $courseName ?? ''), 'Full Stack Java') ? 'selected' : '' }}>Full Stack Java</option>
                                        <option value="mean-stack" {{ str_contains(old('course', $courseName ?? ''), 'MEAN') ? 'selected' : '' }}>MEAN Stack</option>
                                        <option value="mern-stack" {{ str_contains(old('course', $courseName ?? ''), 'MERN') ? 'selected' : '' }}>MERN Stack</option>
                                        <option value="python-fullstack" {{ str_contains(old('course', $courseName ?? ''), 'Python') ? 'selected' : '' }}>Python Full Stack</option>
                                        <option value="aws" {{ str_contains(old('course', $courseName ?? ''), 'AWS') ? 'selected' : '' }}>AWS Training</option>
                                        <option value="gcp" {{ str_contains(old('course', $courseName ?? ''), 'GCP') ? 'selected' : '' }}>GCP Training</option>
                                        <option value="azure" {{ str_contains(old('course', $courseName ?? ''), 'Azure') ? 'selected' : '' }}>Azure Training</option>
                                        <option value="data-analytics" {{ str_contains(old('course', $courseName ?? ''), 'Data Analytics') ? 'selected' : '' }}>Data Analytics</option>
                                        <option value="core-java" {{ str_contains(old('course', $courseName ?? ''), 'Core Java') ? 'selected' : '' }}>Core Java</option>
                                        <option value="ds-algorithms" {{ str_contains(old('course', $courseName ?? ''), 'DS') ? 'selected' : '' }}>DS &amp; Algorithms</option>
                                        <option value="embedded" {{ str_contains(old('course', $courseName ?? ''), 'Embedded') ? 'selected' : '' }}>Embedded Systems</option>
                                        <option value="iot" {{ str_contains(old('course', $courseName ?? ''), 'IoT') ? 'selected' : '' }}>IoT Internship</option>
                                        <option value="vlsi" {{ str_contains(old('course', $courseName ?? ''), 'VLSI') ? 'selected' : '' }}>VLSI Internship</option>
                                        <option value="all-courses">All Courses / Not Sure Yet</option>
                                    </select>
                                    @error('course')
                                        <div class="lm-alert-error">{{ $message }}</div>
                                    @enderror
                                </div>
                                {{-- js --}}

                                <script>
                                    function changeCourse(course) {
                                        window.location.href = "/enroll/" + course;
                                    }
                                </script>

                                {{-- end --}}


                            </div>

                            <button type="submit" class="lm-btn lm-btn--primary lm-btn--lg"
                                style="width:100%;justify-content:center;margin-top:.5rem;">
                                Submit Enrollment Request
                                <span class="lm-btn__arrow"><i class="fa-solid fa-arrow-right"></i></span>
                            </button>

                            <p style="text-align:center;font-size:.78rem;color:var(--slate);margin-top:.9rem;">
                                <i class="fa-solid fa-lock" style="color:var(--gold);"></i>
                                Your information is secure and will never be shared.
                            </p>
                        </form>
                    </div>

                    {{-- Sidebar info card --}}
                    <aside class="lm-enroll-sidebar-card lm-reveal lm-reveal--delay-1">
                        <h3>Course Investment</h3>

                        <div class="lm-price-row">
                            <span class="label">Original Fee</span>
                            <span class="val" style="text-decoration:line-through;opacity:.5;">
                                ₹{{ number_format($fees) }}
                            </span>
                        </div>
                        <div class="lm-price-row">
                            <span class="label">Discount</span>
                            <span class="val" style="color:var(--gold);">{{ $discount }}% OFF</span>
                        </div>
                        <div class="lm-price-total">
                            <span class="label">You Pay</span>
                            <span class="val">₹{{ number_format($feesAfterDiscount) }}</span>
                        </div>

                        <div
                            style="background:rgba(245,166,35,.1);border:1px solid rgba(245,166,35,.25);border-radius:var(--radius-md);padding:.75rem 1rem;margin-top:1.25rem;font-size:.8rem;color:rgba(255,255,255,.6);display:flex;align-items:center;gap:.5rem;">
                            <i class="fa-solid fa-fire" style="color:var(--gold);"></i>
                            Limited-time offer — prices may increase after this cohort fills.
                        </div>

                        <ul class="lm-enroll-perks lm-mt-2">
                            <li><i class="fa-solid fa-check"></i> Industry-certified instructors</li>
                            <li><i class="fa-solid fa-check"></i> Hands-on real-world projects</li>
                            <li><i class="fa-solid fa-check"></i> Globally recognized certificate</li>
                            <li><i class="fa-solid fa-check"></i> Dedicated placement support</li>
                            <li><i class="fa-solid fa-check"></i> Resume + interview coaching</li>
                            <li><i class="fa-solid fa-check"></i> Lifetime access to study materials</li>
                            <li><i class="fa-solid fa-check"></i> Both online and offline options</li>
                        </ul>

                        <div style="margin-top:2rem;border-top:1px solid rgba(255,255,255,.1);padding-top:1.25rem;">
                            <p style="font-size:.8rem;color:rgba(255,255,255,.4);margin-bottom:.75rem;">Have questions? Talk
                                to us directly:</p>
                            <a href="https://wa.me/918799488096" class="lm-btn lm-btn--gold"
                                style="width:100%;justify-content:center;" target="_blank" rel="noopener">
                                <i class="fa-brands fa-whatsapp"></i> WhatsApp Us
                            </a>
                            <a href="tel:+918799488096" class="lm-btn lm-btn--outline"
                                style="width:100%;justify-content:center;margin-top:.65rem;color:rgba(255,255,255,.6);border-color:rgba(255,255,255,.15);">
                                <i class="fa-solid fa-phone"></i> Call +91 8799488096
                            </a>
                        </div>
                    </aside>

                </div>
            </div>
        </div>

    </main>
@endsection