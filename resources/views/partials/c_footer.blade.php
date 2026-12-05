<footer class="c-footer c-band c-dark">
    <div class="c-wrap">
        <div class="c-foot-grid">
            <div>
                <a class="c-logo" href="{{ route('home') }}"><img src="{{ asset('static/images/footer-logo.png') }}" alt="Devlints"></a>
                <p>Operations software, workflow automation and AI document processing.</p>
                <p><a class="c-link" href="mailto:info@devlints.com">info@devlints.com</a></p>
            </div>
            <div>
                <h2>Industries</h2>
                <ul>
                    <li><a href="{{ route('industry', 'field-service') }}">Field service and trades</a></li>
                    <li><a href="{{ route('industry', 'logistics') }}">Logistics and fleet</a></li>
                    <li><a href="{{ route('industry', 'commerce') }}">Commerce and manufacturing</a></li>
                    <li><a href="{{ route('dedicated_team') }}">Dedicated teams</a></li>
                </ul>
            </div>
            <div>
                <h2>Company</h2>
                <ul>
                    <li><a href="{{ route('services') }}">What we build</a></li>
                    <li><a href="{{ route('automations') }}">Example automations</a></li>
                    <li><a href="{{ route('work') }}">Work</a></li>
                    <li><a href="{{ route('about_us') }}">About</a></li>
                    <li><a href="{{ route('careers') }}">Careers</a></li>
                    <li><a href="{{ route('contact_us') }}">Contact</a></li>
                </ul>
            </div>
            <div>
                <h2>Our products</h2>
                <ul>
                    <li><a href="https://orderconnects.com/" target="_blank" rel="noopener">OrderConnects</a></li>
                    <li><a href="https://www.whatsapptopdf.com/" target="_blank" rel="noopener">WhatsApp To PDF</a></li>
                    <li><a href="https://multcleaner.com/" target="_blank" rel="noopener">Mult Cleaner</a></li>
                    <li><a href="https://automatepdfs.com/" target="_blank" rel="noopener">AutomatePDFs</a></li>
                    <li><a href="{{ route('devlints_apps') }}">All products</a></li>
                </ul>
            </div>
        </div>
        <div class="c-foot-base">
            <span>© {{ date('Y') }} Devlints. All rights reserved.</span>
            <span><a class="c-muted" href="https://www.linkedin.com/company/devlints" target="_blank" rel="noopener">LinkedIn</a> &nbsp; <a class="c-muted" href="{{ route('privacy_policy') }}">Privacy</a> &nbsp; <a class="c-muted" href="{{ route('terms_conditions') }}">Terms</a></span>
        </div>
    </div>
</footer>

<div class="c-consent" id="c-consent" role="region" aria-label="Cookie consent" hidden>
    <b>Cookies</b>
    <p>We use analytics cookies to see which pages help visitors. <a href="{{ route('privacy_policy') }}">Privacy policy</a></p>
    <div>
        <button type="button" class="is-primary" data-consent="all">Accept all</button>
        <button type="button" data-consent="essential">Essential only</button>
    </div>
</div>

<a class="c-wa" href="https://wa.me/923070861396" target="_blank" rel="noopener" aria-label="Message Devlints on WhatsApp">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.6-5.2A8.5 8.5 0 1 1 21 12z"/></svg>
</a>

<script>
(function () {
    var root = document.documentElement;
    var themeBtn = document.getElementById('c-theme');
    function syncThemeLabel() {
        var dark = root.getAttribute('data-theme') !== 'light';
        themeBtn.setAttribute('aria-label', dark ? 'Switch to light theme' : 'Switch to dark theme');
    }
    syncThemeLabel();
    themeBtn.addEventListener('click', function () {
        var next = root.getAttribute('data-theme') === 'light' ? 'dark' : 'light';
        root.setAttribute('data-theme', next);
        try { localStorage.setItem('dl-theme', next); } catch (e) {}
        syncThemeLabel();
    });

    var consent = document.getElementById('c-consent');
    var saved = null;
    try { saved = localStorage.getItem('dl-consent'); } catch (e) {}
    if (!saved) consent.hidden = false;
    consent.querySelectorAll('button').forEach(function (b) {
        b.addEventListener('click', function () {
            var v = b.getAttribute('data-consent');
            try { localStorage.setItem('dl-consent', v); } catch (e) {}
            if (v === 'all' && window.dlLoadAnalytics) window.dlLoadAnalytics();
            consent.hidden = true;
        });
    });

    var header = document.getElementById('c-header');
    var burger = document.getElementById('c-burger');
    burger.addEventListener('click', function () {
        var open = header.classList.toggle('is-open');
        burger.setAttribute('aria-expanded', open ? 'true' : 'false');
    });

    var megas = header.querySelectorAll('.c-has-mega');
    function closeAll(except) {
        megas.forEach(function (li) { if (li !== except) { li.classList.remove('is-open'); li.querySelector('button').setAttribute('aria-expanded', 'false'); } });
    }
    megas.forEach(function (li) {
        var b = li.querySelector('button');
        b.addEventListener('click', function (e) {
            e.stopPropagation();
            closeAll(li);
            var open = li.classList.toggle('is-open');
            b.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    });
    document.addEventListener('click', function (e) { if (!header.contains(e.target)) closeAll(); });
    document.addEventListener('keydown', function (e) { if (e.key === 'Escape') closeAll(); });
})();
</script>
