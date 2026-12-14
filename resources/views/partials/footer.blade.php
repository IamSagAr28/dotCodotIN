<footer class="lm-footer" role="contentinfo">


        <!-- <div class="lm-callback-bar">
            <div class="lm-container" style="display:flex;align-items:center;justify-content:space-between;gap:1rem;">
                <a href="https://wa.me/918799488096" target="_blank" rel="noopener">
                    <i class="fa-brands fa-whatsapp"></i> Request a Call Back — +91 8799488096
                </a>
                <button class="lm-back-top" aria-label="Back to top">
                    <i class="fa-solid fa-angles-up"></i>
                </button>
            </div>
        </div> -->
    </div>

    {{-- Main footer grid --}}
    <div class="lm-container">
        <div class="lm-footer__grid">

            {{-- Company info --}}
            <div>
                <div class="lm-footer__logo">
                    <img src="{{ asset('images/limat_logo.png') }}" alt="Li-Mat Soft Solutions" style="height:120px;width:120px">
                </div>
                <p class="lm-footer__desc">
                    Future-ready IT training and internship institute based in Bengaluru. 
                    We equip students and professionals with industry-proven skills 
                    to accelerate their careers.
                </p>
                <div class="lm-footer__address">
                    <i class="fa-solid fa-location-dot" style="color:var(--coral);margin-right:.4rem;"></i>
                    227, Axisbank Building, 4th Floor, 2nd Cross Rd,<br>
                    Neeladri Nagar, Electronic City Phase I,<br>
                    Bengaluru, Karnataka 560100
                </div>
                <div class="lm-footer__socials">
                    <a href="#" aria-label="Facebook"><i class="fa-brands fa-facebook-f"></i></a>
                    <a href="#" aria-label="Twitter"><i class="fa-brands fa-twitter"></i></a>
                    <a href="#" aria-label="LinkedIn"><i class="fa-brands fa-linkedin-in"></i></a>
                    <a href="#" aria-label="Instagram"><i class="fa-brands fa-instagram"></i></a>
                    <a href="https://wa.me/918799488096" aria-label="WhatsApp"><i class="fa-brands fa-whatsapp"></i></a>
                </div>
            </div>

            {{-- Quick contact --}}
            <div class="lm-footer__col">
                <h4>Quick Contact</h4>
                <div class="lm-footer__contact-card">
                    <div class="label">Talk to Our Expert</div>
                    <div class="phone">(+91) 8799488096</div>
                </div>
                <div style="margin-top:1rem;">
                    <a href="mailto:info@limat.com" style="color:rgba(255,255,255,.45);font-size:.85rem;display:flex;align-items:center;gap:.4rem;margin-bottom:.5rem;">
                        <i class="fa-solid fa-envelope" style="color:var(--coral);"></i> info@limat.com
                    </a>
                    <a href="https://wa.me/918799488096" style="color:rgba(255,255,255,.45);font-size:.85rem;display:flex;align-items:center;gap:.4rem;">
                        <i class="fa-brands fa-whatsapp" style="color:#25d366;"></i> WhatsApp Chat
                    </a>
                </div>
            </div>

            {{-- Internships --}}
            <div class="lm-footer__col">
                <h4>Internships</h4>
                <ul>
                    <li><a href="{{ url('/agentic-ai') }}">AI Internship</a></li>
                    <li><a href="{{ url('/data-analytics') }}">Data Analytics Internship</a></li>
                    <li><a href="{{ url('/embedded-systems') }}">Embedded Systems</a></li>
                    <li><a href="{{ url('/iot-internship') }}">IoT Internship</a></li>
                    <li><a href="{{ url('/vlsi-internship') }}">VLSI Internship</a></li>
                    <li><a href="{{ url('/python-fullstack') }}">Python Full Stack</a></li>
                    <li><a href="{{ url('/core-java') }}">Core Java</a></li>
                </ul>
            </div>

            {{-- Others --}}
            <div class="lm-footer__col">
                <h4>Company</h4>
                <ul>
                    <li><a href="{{ url('/about') }}">About Us</a></li>
                    <li><a href="{{ url('/blog') }}">Blog</a></li>
                    <li><a href="{{ url('/contact') }}">Contact</a></li>
                    <li><a href="{{ url('/summer-training-in-bangalore') }}">Training in Bangalore</a></li>
                    <li><a href="{{ url('/summer-training-in-hyderabad') }}">Training in Hyderabad</a></li>
                    <li><a href="{{ url('/winter-summer-training-kolkata') }}">Training in Kolkata</a></li>
                </ul>
            </div>

        </div>

        {{-- Footer bottom --}}
        <div class="lm-footer__bottom">
            <span>© {{ date('Y') }} Li-Mat Soft Solutions Pvt. Ltd. All rights reserved.</span>
            <div class="lm-footer__bottom-links">
                <a href="#">Privacy Policy</a>
                <a href="#">Terms of Service</a>
                <a href="#">Refund Policy</a>
            </div>
        </div>
    </div>

</footer>
