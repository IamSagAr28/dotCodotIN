<div class="lm-topbar">
    <div class="lm-container">
        <div class="lm-topbar__inner">

            {{-- Ticker --}}
            <div class="lm-topbar__ticker">
                <span class="lm-topbar__ticker-label">
                    <i class="fa-solid fa-graduation-cap"></i> Now Enrolling
                </span>
                <div style="overflow:hidden;flex:1;">
                    <div class="lm-topbar__ticker-track">
                        <a href="{{ url('/agentic-ai') }}">✦ AI Internship</a>
                        <a href="{{ url('/data-analytics') }}">✦ Data Analytics Internship</a>
                        <a href="{{ url('/embedded-systems') }}">✦ Embedded Systems</a>
                        <a href="{{ url('/iot-internship') }}">✦ IoT Internship</a>
                        <a href="{{ url('/vlsi-internship') }}">✦ VLSI Internship</a>
                        <a href="{{ url('/python-fullstack') }}">✦ Python Full Stack</a>
                        <a href="{{ url('/core-java') }}">✦ Core Java</a>
                        {{-- Duplicate for seamless loop --}}
                        <a href="{{ url('/agentic-ai') }}">✦ AI Internship</a>
                        <a href="{{ url('/data-analytics') }}">✦ Data Analytics Internship</a>
                        <a href="{{ url('/embedded-systems') }}">✦ Embedded Systems</a>
                        <a href="{{ url('/iot-internship') }}">✦ IoT Internship</a>
                        <a href="{{ url('/vlsi-internship') }}">✦ VLSI Internship</a>
                        <a href="{{ url('/python-fullstack') }}">✦ Python Full Stack</a>
                        <a href="{{ url('/core-java') }}">✦ Core Java</a>
                    </div>
                </div>
            </div>

            {{-- Right: contact text (icons moved to fixed side rail) --}}
            <div class="lm-topbar__right">
                <a href="tel:+918799488096" class="lm-topbar__phone">Call us: +91 8799488096</a>
            </div>

        </div>
    </div>
</div>
