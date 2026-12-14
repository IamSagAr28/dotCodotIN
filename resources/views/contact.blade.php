@extends('layouts.app')

@section('head')
    <title>Contact Us | Li-Mat Soft Solutions</title>
    <meta name="description" content="Get in touch with Li-Mat Soft Solutions. Offices in Bengaluru, Hyderabad, and Canada. Call +91 8799488096 or fill the form for a callback.">
@endsection

@section('content')
<main>

{{-- Page Header --}}
<div class="lm-page-header">
    <div class="lm-container lm-page-header__inner lm-reveal">
        <h1>Contact Us</h1>
        <nav class="lm-breadcrumb" aria-label="Breadcrumb">
            <a href="{{ url('/') }}">Home</a>
            <i class="fa-solid fa-chevron-right"></i>
            <span>Contact</span>
        </nav>
    </div>
</div>

{{-- Contact Section --}}
<section class="lm-section lm-section--cream" aria-labelledby="contact-heading">
    <div class="lm-container">
        <div style="display:grid;grid-template-columns:1fr 1.6fr;gap:3rem;align-items:start;">

            {{-- Info cards --}}
            <div class="lm-reveal">
                <div class="lm-section-label">Reach Us</div>
                <h2 class="lm-section-h2" id="contact-heading">Let's Connect</h2>
                <p class="lm-section-sub" style="margin-bottom:2rem;">
                    We're here to help you find the right course and guide your learning journey.
                </p>

                @php
                $offices = [
                    ['icon' => 'fa-phone', 'color' => '#22c55e', 'title' => 'Phone & WhatsApp', 'lines' => ['(+91) 8799488096', '(+1) 6476403015']],
                    ['icon' => 'fa-envelope', 'color' => '#3b82f6', 'title' => 'Email Address', 'lines' => ['info@limatsoftsolutions.co.in']],
                    ['icon' => 'fa-location-dot', 'color' => 'var(--coral)', 'title' => 'Bengaluru (Head Office)', 'lines' => ['227, Axisbank Building, 4th Floor, 2nd Cross Rd, Neeladri Nagar, Electronic City Phase I, Bengaluru, Karnataka 560100']],
                    ['icon' => 'fa-location-dot', 'color' => 'var(--gold)', 'title' => 'Hyderabad Office', 'lines' => ['6-3-248/B/1, Dhruv Arcade, Road No. 1, Banjara Hills, Hyderabad, Telangana 500034']],
                    ['icon' => 'fa-location-dot', 'color' => '#a855f7', 'title' => 'Canada Office', 'lines' => ['3525 Kariya Dr #8, Mississauga, ON L5B0C2, Canada']],
                ];
                @endphp

                <div style="display:flex;flex-direction:column;gap:1rem;">
                    @foreach($offices as $i => $office)
                    <div class="lm-reveal lm-reveal--delay-{{ $i }}" style="display:flex;align-items:flex-start;gap:1rem;background:var(--white);border:1px solid rgba(8,13,30,.07);border-radius:var(--radius-lg);padding:1.1rem 1.25rem;">
                        <div style="width:42px;height:42px;border-radius:var(--radius-md);background:rgba(8,13,30,.04);display:flex;align-items:center;justify-content:center;font-size:1rem;color:{{ $office['color'] }};flex-shrink:0;">
                            <i class="fa-solid {{ $office['icon'] }}"></i>
                        </div>
                        <div>
                            <div style="font-size:.75rem;font-weight:700;text-transform:uppercase;letter-spacing:.06em;color:var(--slate);margin-bottom:.25rem;">{{ $office['title'] }}</div>
                            @foreach($office['lines'] as $line)
                            <div style="font-size:.88rem;color:var(--ink);line-height:1.6;">{{ $line }}</div>
                            @endforeach
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>

            {{-- Contact form --}}
            <div class="lm-enroll-form-card lm-reveal lm-reveal--delay-1">
                <h2>Send Us a Message</h2>
                <p class="sub">We'll get back to you within 24 hours.</p>

                <form action="#" method="POST">
                    @csrf
                    <div class="lm-form-grid-2">
                        <div class="lm-field">
                            <label for="c-name">Your Name *</label>
                            <input type="text" id="c-name" name="name" placeholder="Ravi Kumar" required autocomplete="name">
                        </div>
                        <div class="lm-field">
                            <label for="c-email">Email Address *</label>
                            <input type="email" id="c-email" name="email" placeholder="ravi@example.com" required autocomplete="email">
                        </div>
                        <div class="lm-field">
                            <label for="c-phone">Phone Number *</label>
                            <input type="tel" id="c-phone" name="phone" placeholder="+91 98765 43210" required autocomplete="tel">
                        </div>
                        <div class="lm-field">
                            <label for="c-subject">Subject *</label>
                            <input type="text" id="c-subject" name="subject" placeholder="Course enquiry" required>
                        </div>
                        <div class="lm-field full">
                            <label for="c-message">Your Message *</label>
                            <textarea id="c-message" name="message" rows="5" placeholder="Tell us how we can help you…" required></textarea>
                        </div>
                    </div>
                    <button type="submit" class="lm-btn lm-btn--primary lm-btn--lg" style="width:100%;justify-content:center;margin-top:.25rem;">
                        Send Message <span class="lm-btn__arrow"><i class="fa-solid fa-paper-plane"></i></span>
                    </button>
                </form>
            </div>

        </div>
    </div>
</section>

{{-- Map --}}
<div style="height:400px;overflow:hidden;" aria-label="Google Maps location of Li-Mat Soft Solutions">
    <iframe
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3889.3780775836263!2d77.6534!3d12.8517!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zMTLCsDUxJzA2LjEiTiA3N8KwMzknMTIuMiJF!5e0!3m2!1sen!2sin!4v1625654321098!5m2!1sen!2sin"
        width="100%"
        height="400"
        style="border:0;display:block;"
        allowfullscreen=""
        loading="lazy"
        title="Li-Mat Soft Solutions office location"
    ></iframe>
</div>

</main>
@endsection
