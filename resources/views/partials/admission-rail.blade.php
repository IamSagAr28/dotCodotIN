@php
    $courseSlug = $courseSlug ?? 'all-courses';
    $title = $title ?? 'Admissions Close On 26<sup>th</sup> Feb';
    $subtitle = $subtitle ?? 'Speak with our advisor before the next cohort fills up.';
@endphp

<aside class="lm-admission-rail" aria-labelledby="lm-admission-heading">
    <div class="lm-admission-rail__card">
        <div class="lm-admission-rail__eyebrow">Limited Seats</div>
        <h2 class="lm-admission-rail__title" id="lm-admission-heading">{!! $title !!}</h2>
        <p class="lm-admission-rail__subtitle">{{ $subtitle }}</p>

        <div class="lm-admission-rail__countdown" id="countdown" aria-label="Admission countdown">
            <div class="lm-admission-rail__timer">
                <span>Days</span>
                <strong id="days">03</strong>
            </div>
            <div class="lm-admission-rail__timer">
                <span>Hours</span>
                <strong id="hours">06</strong>
            </div>
            <div class="lm-admission-rail__timer">
                <span>Minutes</span>
                <strong id="minutes">54</strong>
            </div>
            <div class="lm-admission-rail__timer">
                <span>Seconds</span>
                <strong id="seconds">35</strong>
            </div>
        </div>

        <a href="{{ route('enroll', ['course' => $courseSlug]) }}" class="lm-admission-rail__button">Talk to Our Advisor</a>
    </div>
</aside>