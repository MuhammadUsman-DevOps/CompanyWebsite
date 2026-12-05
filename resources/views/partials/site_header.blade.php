@php($s_current = request()->path())
<a class="s-skip" href="#main">Skip to content</a>
<header class="s-header" id="s-header">
    <div class="s-wrap">
        <a class="s-logo" href="{{ route('home') }}" aria-label="Devlints home">
            <img src="{{ asset('static/images/footer-logo.png') }}" alt="Devlints">
        </a>

        <button class="s-menu-btn" type="button" aria-expanded="false" aria-controls="s-nav">Menu</button>

        <ul class="s-nav" id="s-nav">
            <li class="s-has-sub">
                <button class="s-sub-toggle" type="button" aria-expanded="false">Industries</button>
                <ul class="s-sub">
                    <li><a href="{{ route('industry', 'field-service') }}">Field service and trades<small>Tree care, landscaping, facilities, cleaning</small></a></li>
                    <li><a href="{{ route('industry', 'logistics') }}">Logistics and fleet<small>Transport, limousine and delivery operators</small></a></li>
                    <li><a href="{{ route('industry', 'commerce') }}">Commerce and manufacturing<small>Brands that sell online and make their own product</small></a></li>
                </ul>
            </li>
            <li><a href="{{ route('services') }}" @if($s_current === 'services') aria-current="page" @endif>What we build</a></li>
            <li><a href="{{ route('work') }}" @if(str_starts_with($s_current, 'work')) aria-current="page" @endif>Work</a></li>
            <li><a href="{{ route('devlints_apps') }}" @if($s_current === 'devlintsapps') aria-current="page" @endif>Our products</a></li>
            <li><a href="{{ route('about_us') }}" @if($s_current === 'about-us') aria-current="page" @endif>About</a></li>
            <li class="s-nav-cta"><a class="s-btn s-btn-primary" href="{{ route('contact_us') }}">Book a 20-minute review</a></li>
        </ul>
    </div>
</header>
<script>
    (function () {
        var h = document.getElementById('s-header');
        if (!h) return;
        var menu = h.querySelector('.s-menu-btn');
        menu.addEventListener('click', function () {
            var open = h.classList.toggle('is-open');
            menu.setAttribute('aria-expanded', open ? 'true' : 'false');
            menu.textContent = open ? 'Close' : 'Menu';
        });
        h.querySelectorAll('.s-has-sub').forEach(function (li) {
            var btn = li.querySelector('.s-sub-toggle');
            btn.addEventListener('click', function (e) {
                e.stopPropagation();
                var open = li.classList.toggle('is-open');
                btn.setAttribute('aria-expanded', open ? 'true' : 'false');
            });
        });
        document.addEventListener('click', function (e) {
            h.querySelectorAll('.s-has-sub.is-open').forEach(function (li) {
                if (!li.contains(e.target)) { li.classList.remove('is-open'); li.querySelector('.s-sub-toggle').setAttribute('aria-expanded', 'false'); }
            });
        });
        document.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;
            h.querySelectorAll('.s-has-sub.is-open').forEach(function (li) { li.classList.remove('is-open'); li.querySelector('.s-sub-toggle').setAttribute('aria-expanded', 'false'); });
        });
    })();
</script>
