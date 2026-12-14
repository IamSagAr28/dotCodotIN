<div class="sticky-internship-bar">
    <div class="bar-label">
        <i class="fa-solid fa-graduation-cap"></i> <span>Now Enrolling:</span>
    </div>
    <div class="ticker-wrapper">
        <div class="ticker-content" id="internshipTicker">
            <a href="{{ url('/agentic-ai') }}">AI Internship</a>
            <a href="{{ url('/data-analytics') }}">Data Analytics Internship</a>
            <a href="{{ url('/embedded-systems') }}">Embedded Systems</a>
            <a href="{{ url('/iot-internship') }}">IoT Internship</a>
            <a href="{{ url('/vlsi-internship') }}">VLSI Internship</a>
            <a href="{{ url('/python-fullstack') }}">Python Full Stack</a>
            <a href="{{ url('/core-java') }}">Core Java</a>
            
            <!-- Duplicate for seamless loop -->
            <a href="{{ url('/agentic-ai') }}">AI Internship</a>
            <a href="{{ url('/data-analytics') }}">Data Analytics Internship</a>
            <a href="{{ url('/embedded-systems') }}">Embedded Systems</a>
            <a href="{{ url('/iot-internship') }}">IoT Internship</a>
            <a href="{{ url('/vlsi-internship') }}">VLSI Internship</a>
            <a href="{{ url('/python-fullstack') }}">Python Full Stack</a>
            <a href="{{ url('/core-java') }}">Core Java</a>
        </div>
    </div>
    <button class="close-sticky" onclick="document.body.classList.add('sticky-bar-closed'); this.parentElement.style.display='none'">&times;</button>
</div>

<style>
    .sticky-internship-bar {
        position: fixed;
        bottom: 0;
        left: 0;
        width: 100%;
        background: #0A0C2B;
        color: #fff;
        z-index: 10000;
        padding: 10px 0;
        display: flex;
        align-items: center;
        border-top: 3px solid #FFC107;
        box-shadow: 0 -5px 20px rgba(0,0,0,0.5);
    }

    .bar-label {
        background: #FFC107;
        color: #000;
        padding: 8px 20px;
        font-weight: 800;
        text-transform: uppercase;
        font-size: 0.85rem;
        white-space: nowrap;
        clip-path: polygon(0% 0%, 90% 0%, 100% 50%, 90% 100%, 0% 100%);
        margin-right: 15px;
        display: flex;
        align-items: center;
        gap: 8px;
    }

    .ticker-wrapper {
        flex: 1;
        overflow: hidden;
        white-space: nowrap;
    }

    .ticker-content {
        display: inline-block;
        animation: ticker 30s linear infinite;
        padding-left: 100%;
    }

    .ticker-content a {
        color: #fff;
        text-decoration: none;
        margin-right: 50px;
        font-weight: 600;
        font-size: 0.95rem;
        transition: color 0.3s ease;
        position: relative;
    }

    .ticker-content a::after {
        content: '•';
        position: absolute;
        right: -30px;
        color: #FFC107;
    }

    .ticker-content a:hover {
        color: #FFC107;
    }

    .close-sticky {
        background: none;
        border: none;
        color: #888;
        font-size: 1.5rem;
        cursor: pointer;
        padding: 0 15px;
        transition: color 0.3s ease;
    }

    .close-sticky:hover {
        color: #fff;
    }

    @keyframes ticker {
        0% { transform: translate3d(0, 0, 0); }
        100% { transform: translate3d(-50%, 0, 0); }
    }

    @media (max-width: 768px) {
        .bar-label span { display: none; }
        .bar-label { padding: 8px 12px; }
        .ticker-content a { font-size: 0.85rem; margin-right: 30px; }
    }
</style>
