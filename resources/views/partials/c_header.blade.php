<header class="c-header" id="c-header">
    <div class="c-wrap">
        <a class="c-logo" href="{{ route('home') }}" aria-label="Devlints home"><img src="{{ asset('static/images/footer-logo.png') }}" alt="Devlints"></a>

        <ul class="c-nav" id="c-nav">
            <li class="c-has-mega">
                <button type="button" aria-expanded="false">Industries <svg class="c-caret" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 3.5 5 6.5 8 3.5"/></svg></button>
                <div class="c-mega">
                    <a href="{{ route('industry', 'field-service') }}"><span class="c-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14.7 6.3a4 4 0 0 0-5.4 5.4L3 18l3 3 6.3-6.3a4 4 0 0 0 5.4-5.4l-2.5 2.5-2.4-.6-.6-2.4z"/></svg></span><span><b>Field service and trades</b><span>Jobs, crews, quotes and job sheets</span></span></a>
                    <a href="{{ route('industry', 'logistics') }}"><span class="c-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 7h11v9H3zM14 10h4l3 3v3h-7"/><circle cx="7" cy="17.5" r="1.8"/><circle cx="17" cy="17.5" r="1.8"/></svg></span><span><b>Logistics and fleet</b><span>Bookings, dispatch, drivers, vehicles</span></span></a>
                    <a href="{{ route('industry', 'commerce') }}"><span class="c-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16l-1.5 12h-13zM9 7a3 3 0 0 1 6 0"/></svg></span><span><b>Commerce and manufacturing</b><span>Orders, production, stock, delivery</span></span></a>
                    <a href="{{ route('dedicated_team') }}"><span class="c-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="9" cy="8" r="3"/><path d="M3 20a6 6 0 0 1 12 0M16 4a3 3 0 0 1 0 6M21 20a6 6 0 0 0-4-5.6"/></svg></span><span><b>Agencies and product teams</b><span>Dedicated and white-label engineers</span></span></a>
                </div>
            </li>
            <li class="c-has-mega">
                <button type="button" aria-expanded="false">What we build <svg class="c-caret" viewBox="0 0 10 10" fill="none" stroke="currentColor" stroke-width="1.6"><path d="M2 3.5 5 6.5 8 3.5"/></svg></button>
                <div class="c-mega">
                    <a href="{{ route('services') }}#platforms"><span class="c-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 9v11"/></svg></span><span><b>Operations platforms</b><span>Your own system, built around how you work</span></span></a>
                    <a href="{{ route('services') }}#automation"><span class="c-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="6" r="3"/><circle cx="18" cy="18" r="3"/><path d="M9 6h4a4 4 0 0 1 4 4v5"/></svg></span><span><b>Workflow automation</b><span>Connect the tools you already pay for</span></span></a>
                    <a href="{{ route('services') }}#ai"><span class="c-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h9l4 4v14H6z"/><path d="M9 12h7M9 16h7"/></svg></span><span><b>AI document processing</b><span>Invoices and receipts to clean data</span></span></a>
                    <a href="{{ route('automations') }}"><span class="c-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M13 2 4 14h7l-1 8 9-12h-7z"/></svg></span><span><b>Example automations</b><span>What we automate, by industry</span></span></a>
                    <a href="{{ route('devlints_apps') }}"><span class="c-ico"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/></svg></span><span><b>Our own products</b><span>Software we build and run ourselves</span></span></a>
                </div>
            </li>
            <li><a href="{{ route('work') }}">Work</a></li>
            <li><a href="{{ route('about_us') }}">About</a></li>
            <li class="c-nav-cta"><a class="c-btn c-btn-primary" href="{{ route('contact_us') }}">Book a 20-min review</a></li>
        </ul>

        <div class="c-head-actions">
            <button class="c-icon-btn" type="button" id="c-theme" aria-label="Switch to light theme">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.9 4.9l1.4 1.4M17.7 17.7l1.4 1.4M2 12h2M20 12h2M4.9 19.1l1.4-1.4M17.7 6.3l1.4-1.4"/></svg>
            </button>
            <a class="c-btn c-btn-primary c-btn-sm" href="{{ route('contact_us') }}">Book a 20-min review</a>
            <button class="c-icon-btn c-burger" type="button" id="c-burger" aria-expanded="false" aria-controls="c-nav" aria-label="Open menu">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
            </button>
        </div>
    </div>
</header>
