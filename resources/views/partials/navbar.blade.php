<nav class="lm-nav" role="navigation" aria-label="Main navigation">
    <div class="lm-container">
        <div class="lm-nav__inner">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="lm-nav__logo" aria-label="Li-Mat Soft Solutions Home">
                <img src="{{ asset('images/limat_logo.png') }}" alt="Li-Mat Soft Solutions" style="height:80px; width:100px;">
            </a>

            {{-- Desktop links --}}
            <ul class="lm-nav__links" role="list">

                <li class="lm-nav__item">
                    <a href="{{ url('/') }}" class="lm-nav__link">Home</a>
                </li>

                {{-- Internships dropdown --}}
                <li class="lm-nav__item">
                    <a href="#" class="lm-nav__link" aria-haspopup="true">
                        Internships <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <div class="lm-drop" role="menu">
                        <a href="{{ url('/summer-training-in-hyderabad') }}" role="menuitem">Training Internship Hyderabad</a>
                        <a href="{{ url('/summer-training-in-bangalore') }}" role="menuitem">Training Internship Bangalore</a>
                        
                        <a href="{{ url('/cse-summer-training') }}" role="menuitem">Internship For CSE Students</a>
                        <a href="{{ url('/ece-summer-training') }}" role="menuitem">Internship For ECE Students</a>
                    </div>
                </li>

                {{-- Courses mega menu --}}
                <li class="lm-nav__item">
                    <a href="#" class="lm-nav__link" aria-haspopup="true">
                        All Courses <i class="fa-solid fa-chevron-down"></i>
                    </a>
                    <div class="lm-mega" role="menu">
                        <div class="lm-mega__group">
                            <h4>Offline / Online</h4>
                            <a href="{{ url('/digital-marketing') }}">Digital Marketing</a>
                            <a href="{{ url('/data-science') }}">Data Science</a>
                            <a href="{{ url('/machine-learning') }}">Machine Learning</a>
                            <a href="{{ url('/cyber-security') }}">Cyber Security</a>
                            <a href="{{ url('/ceh-cyber-security') }}">CEH Training</a>
                            <a href="{{ url('/cissp-cyber-security') }}">CISSP Training</a>
                        </div>
                        <div class="lm-mega__group">
                            <h4>Full Stack & Cloud</h4>
                            <a href="{{ url('/fullstack-java') }}">Full Stack Java</a>
                            {{-- <a href="{{ url('/mean-fullstack') }}">MEAN Stack</a> --}}
                            <a href="{{ url('/mern-fullstack') }}">MERN Stack</a>
                            <a href="{{ url('/python-fullstack') }}">Python Full Stack</a>
                            <a href="{{ url('/aws-training') }}">AWS Training</a>
                            <a href="{{ url('/gcp-training') }}">GCP Training</a>
                            <a href="{{ url('/azure-training') }}">Azure Training</a>
                        </div>
                        <div class="lm-mega__group">
                            <h4>Placement & AI</h4>
                            <a href="{{ url('/agentic-ai') }}">Agentic AI</a>
                            <a href="{{ url('/ds-algorithms') }}">DS &amp; Algorithms</a>
                            {{-- <a href="{{ url('/product-based-companies') }}">Product Based Companies</a>
                            <a href="{{ url('/service-based-companies') }}">Service Based Companies</a> --}}
                            <a href="{{ url('/data-analytics') }}">Data Analytics</a>
                            {{-- <a href="{{ url('/core-java') }}">Core Java</a> --}}
                        </div>
                    </div>
                </li>

                <li class="lm-nav__item">
                    <a href="{{ url('/about') }}" class="lm-nav__link">About</a>
                </li>
                <li class="lm-nav__item">
                    <a href="{{ url('/blog') }}" class="lm-nav__link">Blog</a>
                </li>
                <li class="lm-nav__item">
                    <a href="{{ url('/contact') }}" class="lm-nav__link">Contact</a>
                </li>

            </ul>

            {{-- CTA buttons --}}
            <div class="lm-nav__cta">
                <a href="#" class="lm-btn lm-btn--outline lm-btn--sm">Login</a>
                <a href="{{ route('enroll', ['course' => 'all-courses']) }}" class="lm-btn lm-btn--primary lm-btn--sm">
                    Register Now <span class="lm-btn__arrow"><i class="fa-solid fa-arrow-right"></i></span>
                </a>
            </div>

            {{-- Mobile toggle --}}
            <button class="lm-nav__mobile-toggle" id="lm-mobile-toggle" aria-label="Open menu" aria-expanded="false">
                <i class="fa-solid fa-bars"></i>
            </button>

        </div>
    </div>
</nav>
