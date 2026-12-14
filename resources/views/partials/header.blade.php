<header>
        <div class="floating-social-bar" aria-label="Social media and call links">
            <a href="#" aria-label="Facebook">
                <i class="fa-brands fa-facebook-f"></i>
            </a>
            <a href="#" aria-label="Twitter">
                <i class="fa-brands fa-twitter"></i>
            </a>
            <a href="#" aria-label="LinkedIn">
                <i class="fa-brands fa-linkedin-in"></i>
            </a>
            <a href="#" aria-label="Instagram">
                <i class="fa-brands fa-instagram"></i>
            </a>
            <a href="tel:+918799488096" class="call-button" aria-label="Call +91 8799488096">
                <i class="fa-solid fa-phone"></i>
                <span>Call</span>
            </a>
        </div>
        <nav class="container">
            <div class="logo">
                <img src="{{ asset('assets/company-logo.png') }}" alt="Li-Mat Soft Solutions Logo">
            </div>
            <ul class="nav-links">
                <li><a href="{{ url('/') }}" class="active">Home</a></li>
                <li class="dropdown">
                    <a href="#">Internships <i class="fa-solid fa-chevron-down"></i></a>
                    <ul class="dropdown-menu">
                        <li><a href="{{ url('/summer-training-in-hyderabad') }}">Training Internship Hyderabad</a></li>
                        <li><a href="{{ url('/summer-training-in-bangalore') }}">Training Internship Bangalore</a></li>
                        <li><a href="{{ url('/winter-summer-training-kolkata') }}">Training Internship Kolkata</a></li>
                        <li><a href="#">Internship For CSE Students</a></li>
                        <li><a href="#">Internship For ECE Students</a></li>
                    </ul>
                </li>
                <li class="dropdown">
                    <a href="#">All Courses<i class="fa-solid fa-chevron-down"></i></a>
                    <ul class="dropdown-menu multi-level-menu">
                        <!-- Group 1 -->
                        <li class="dropdown-item-has-children">
                            <a href="#">Offline / Online Courses</a>
                            <ul class="dropdown-submenu">
                                <li><a href="{{ url('/digital-marketing') }}">Digital Marketing</a></li>
                                <li><a href="{{ url('/data-science') }}">Data Science</a></li>
                                <li><a href="{{ url('/machine-learning') }}">Machine Learning</a></li>

                                <li class="dropdown-item-has-children-level-3">
                                    <a href="#">Cyber Security <i class="fa-solid fa-chevron-right"
                                            style="float: right; margin-top: 4px; font-size: 0.8rem; color: #888;"></i></a>
                                    <ul class="dropdown-submenu-level-3">
                                        <li><a href="{{ url('/cyber-security') }}">Cyber Security Training</a></li>
                                        <li><a href="{{ url('/ceh-cyber-security') }}">CEH Training</a></li>
                                        <li><a href="{{ url('/cissp-cyber-security') }}">CISSP Training</a></li>
                                    </ul>
                                </li>

                                <li><a href="{{ url('/fullstack-java') }}">Full Stack JAVA</a></li>

                                <li class="dropdown-item-has-children-level-3">
                                    <a href="#">FullStack Web Development <i class="fa-solid fa-chevron-right"
                                            style="float: right; margin-top: 4px; font-size: 0.8rem; color: #888;"></i></a>
                                    <ul class="dropdown-submenu-level-3">
                                        <li><a href="{{ url('/mean-fullstack') }}">MEAN Stack</a></li>
                                        <li><a href="{{ url('/mern-fullstack') }}">MERN Stack</a></li>
                                    </ul>
                                </li>

                                <li><a href="{{ url('/data-analytics') }}">Data Analytics</a></li>
                                <li class="dropdown-item-has-children-level-3">
                                    <a href="#">Cloud Computing <i class="fa-solid fa-chevron-right"
                                            style="float: right; margin-top: 4px; font-size: 0.8rem; color: #888;"></i></a>
                                    <ul class="dropdown-submenu-level-3">
                                        <li><a href="{{ url('/aws-training') }}">AWS Training</a></li>
                                        <li><a href="{{ url('/gcp-training') }}">GCP Training</a></li>
                                        <li><a href="{{ url('/azure-training') }}">Azure Training</a></li>
                                    </ul>
                                </li>
                            </ul>
                        </li>

                        <!-- Group 2 -->
                        <li class="dropdown-item-has-children">
                            <a href="#">Placement Oriented Courses</a>
                            <ul class="dropdown-submenu">
                                <li><a href="{{ url('/ds-algorithms') }}">DS & Algorithms</a></li>
                                <li><a href="{{ url('/product-based-companies') }}">Product Based Companies</a></li>
                                <li><a href="{{ url('/service-based-companies') }}">Service Based Companies</a></li>
                            </ul>
                        </li>

                        <!-- Group 3 -->
                        <li class="dropdown-item-has-children">
                            <a href="#">Global Certification</a>
                            <ul class="dropdown-submenu">
                                <li><a href="#">Syllabus & Certifications</a></li>
                            </ul>
                        </li>
                    </ul>
                </li>
                <li><a href="#">Gallery</a></li>
            </ul>
            <div class="nav-buttons">
                <a href="{{ route('enroll', ['course' => 'all-courses']) }}" class="btn btn-navy">Register Now</a>
                <a href="#" class="btn btn-navy">Login</a>
            </div>
            <div class="mobile-menu-toggle">
                <i class="fa-solid fa-bars"></i>
            </div>
        </nav>

        <style>
            .floating-social-bar {
                position: fixed;
                right: 16px;
                top: 50%;
                transform: translateY(-50%);
                z-index: 10000;
                display: flex;
                flex-direction: column;
                gap: 10px;
                align-items: flex-end;
            }

            .floating-social-bar a {
                width: 46px;
                height: 46px;
                border-radius: 999px;
                display: flex;
                align-items: center;
                justify-content: center;
                background: #0A0C2B;
                color: #fff;
                text-decoration: none;
                box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
                transition: transform 0.25s ease, background-color 0.25s ease, color 0.25s ease;
            }

            .floating-social-bar a:hover {
                transform: translateX(-4px) scale(1.05);
                background: #FFC107;
                color: #000;
            }

            .floating-social-bar .call-button {
                width: auto;
                min-width: 110px;
                padding: 0 14px;
                border-radius: 999px;
                gap: 8px;
                background: #FFC107;
                color: #000;
                font-weight: 800;
            }

            .floating-social-bar .call-button:hover {
                background: #0A0C2B;
                color: #fff;
            }

            .floating-social-bar .call-button i {
                font-size: 0.95rem;
            }

            @media (max-width: 768px) {
                .floating-social-bar {
                    right: 10px;
                    gap: 8px;
                }

                .floating-social-bar a {
                    width: 40px;
                    height: 40px;
                }

                .floating-social-bar .call-button {
                    min-width: 92px;
                    padding: 0 12px;
                }
            }
        </style>
    </header>