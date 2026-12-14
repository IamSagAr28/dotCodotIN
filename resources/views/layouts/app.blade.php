<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#080d1e">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Montserrat:wght@300;400;500;600;700;800;900&family=Open+Sans:wght@300;400;500;600;700;800&family=Instrument+Sans:ital,wght@0,400..700;1,400..700&display=swap" rel="stylesheet">
    @yield('head')
    {{-- Fallback title --}}
    @hasSection('head')
    @else
    <title>Li-Mat Soft Solutions | Future-Ready Courses</title>
    @endif
    {{-- Shared global assets via Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- Font Awesome (CDN) --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>
<body>

    {{-- Scroll progress indicator --}}
    <div id="lm-progress"></div>

    {{-- Top announcement + social bar --}}
    @include('partials.topbar')

    {{-- Sticky navigation --}}
    @include('partials.navbar')

    {{-- Mobile navigation drawer --}}
    @include('partials.mobile-nav')

    {{-- Page content --}}
    @yield('content')

    {{-- Fixed right-side social and call actions --}}
    <aside class="lm-side-actions" aria-label="Quick contact and social links">
        <a href="#" class="lm-side-action lm-side-action--facebook" aria-label="Facebook" title="Facebook">
            <i class="fa-brands fa-facebook-f"></i>
        </a>
        <a href="https://wa.me/918799488096" class="lm-side-action lm-side-action--whatsapp" target="_blank" rel="noopener" aria-label="WhatsApp chat" title="WhatsApp">
            <i class="fa-brands fa-whatsapp"></i>
        </a>
        <a href="#" class="lm-side-action lm-side-action--linkedin" aria-label="LinkedIn" title="LinkedIn">
            <i class="fa-brands fa-linkedin-in"></i>
        </a>
        <a href="#" class="lm-side-action lm-side-action--instagram" aria-label="Instagram" title="Instagram">
            <i class="fa-brands fa-instagram"></i>
        </a>
        <a href="tel:+918799488096" class="lm-side-action lm-side-action--call" aria-label="Call +91 8799488096" title="Call Us">
            <i class="fa-solid fa-phone"></i>
        </a>
    </aside>

    {{-- AI Chatbot widget --}}
    @include('partials.chatbot')

    {{-- Footer --}}
    @include('partials.footer')
    @yield('scripts')

</body>
</html>
