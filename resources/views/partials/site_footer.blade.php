<footer class="s-footer">
    <div class="s-wrap">
        <div class="s-footer-grid">
            <div>
                <img src="{{ asset('static/images/footer-logo.png') }}" alt="Devlints">
                <p>Operations software and AI automation for field service, logistics and commerce businesses.</p>
                <p><a href="mailto:info@devlints.com">info@devlints.com</a></p>
            </div>
            <div>
                <h2>Industries</h2>
                <ul>
                    <li><a href="{{ route('industry', 'field-service') }}">Field service and trades</a></li>
                    <li><a href="{{ route('industry', 'logistics') }}">Logistics and fleet</a></li>
                    <li><a href="{{ route('industry', 'commerce') }}">Commerce and manufacturing</a></li>
                </ul>
            </div>
            <div>
                <h2>Company</h2>
                <ul>
                    <li><a href="{{ route('services') }}">What we build</a></li>
                    <li><a href="{{ route('work') }}">Work</a></li>
                    <li><a href="{{ route('dedicated_team') }}">Dedicated team</a></li>
                    <li><a href="{{ route('about_us') }}">About</a></li>
                    <li><a href="{{ route('careers') }}">Careers</a></li>
                    <li><a href="{{ route('contact_us') }}">Contact</a></li>
                </ul>
            </div>
            <div>
                <h2>Our products</h2>
                <ul>
                    <li><a href="https://www.whatsapptopdf.com/" target="_blank" rel="noopener">WhatsApp To PDF</a></li>
                    <li><a href="https://multcleaner.com/" target="_blank" rel="noopener">Mult Cleaner</a></li>
                    <li><a href="https://orderconnects.com/" target="_blank" rel="noopener">Order Connects</a></li>
                    <li><a href="https://automatepdfs.com/" target="_blank" rel="noopener">AutomatePDFs</a></li>
                    <li><a href="{{ route('devlints_apps') }}">All products</a></li>
                </ul>
            </div>
        </div>
        <div class="s-footer-base">
            <span>© {{ date('Y') }} Devlints. All rights reserved.</span>
            <span>
                <a href="https://www.linkedin.com/company/devlints" target="_blank" rel="noopener">LinkedIn</a>
                &nbsp;&nbsp;<a href="{{ route('privacy_policy') }}">Privacy</a>
                &nbsp;&nbsp;<a href="{{ route('terms_conditions') }}">Terms</a>
            </span>
        </div>
    </div>
</footer>
