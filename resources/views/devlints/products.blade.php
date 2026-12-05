@extends('layouts.site_c')
@php
    $catalog = config('products');
    $items = $catalog['items'];
    $flag = current(array_filter($items, fn ($p) => !empty($p['flagship']))) ?: null;
    $liveCount = count(array_filter($items, fn ($p) => $p['status'] === 'live'));
    $soonCount = count($items) - $liveCount;
@endphp
@section('title', 'Our Products | Software Built and Run by Devlints')
@section('meta_description', 'Products Devlints builds and runs: OrderConnects for restaurant chains, AutomatePDFs, MultCleaner, Plouro, Name Pilot and WhatsApp tools.')
@section('page_type', 'CollectionPage')

@php
    $appCats = ['business' => 'BusinessApplication', 'email' => 'UtilitiesApplication', 'whatsapp' => 'CommunicationApplication', 'ai' => 'BusinessApplication', 'extension' => 'BrowserApplication'];
    $prodLd = [];
    foreach ($items as $i => $p) {
        $os = str_contains($p['type'], 'Chrome') ? 'Chrome' : (str_contains($p['type'], 'Windows and Mac') ? 'Windows, macOS' : (str_contains($p['type'], 'Windows') ? 'Windows' : 'Web'));
        $app = array_filter(['@type' => 'SoftwareApplication', 'name' => $p['name'], 'description' => $p['tagline'], 'applicationCategory' => $appCats[$p['tags'][0]] ?? 'BusinessApplication', 'operatingSystem' => $os, 'url' => $p['link'][1] ?? null, 'image' => $p['logo'] ? asset($p['logo']) : null, 'publisher' => ['@id' => rtrim(url('/'), '/') . '/#organization']]);
        $prodLd[] = ['@type' => 'ListItem', 'position' => $i + 1, 'item' => $app];
    }
@endphp
@push('structured_data')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'ItemList', 'name' => 'Devlints products', 'itemListElement' => $prodLd], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

<section class="c-page-hero">
    <div class="c-wrap">
        <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>Our products</p>
        <h1 class="c-h1" style="max-width:15ch">Software we build and run ourselves.</h1>
        <p class="c-lead">Alongside client work, we design, launch and operate our own products, with real users, payments and support. The same team would build yours.</p>
        <div class="c-prod-count">
            <span><b>{{ count($items) }}</b> products</span>
            <span><i class="is-live"></i><b>{{ $liveCount }}</b> live</span>
            @if($soonCount)<span><i class="is-soon"></i><b>{{ $soonCount }}</b> in development</span>@endif
        </div>
    </div>
</section>

@if($flag)
<section class="c-sec c-band c-dark">
    <div class="c-wrap c-case">
        <div>
            <div class="c-prod-flag-id">
                <span class="c-prod-logo is-lg"><img src="{{ asset($flag['logo']) }}" alt="" loading="lazy"></span>
                <div><h2 class="c-h2" style="margin:0">{{ $flag['name'] }}</h2><small>Flagship · {{ $flag['type'] }}</small></div>
            </div>
            <p class="c-lead" style="margin-top:18px">{{ $flag['tagline'] }} Online ordering, POS, QR dine-in, delivery dispatch, inventory and WhatsApp marketing run on one system.</p>
            <ul class="c-ticks">
                @foreach($flag['points'] as $pt)
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4]){{ $pt }}</li>
                @endforeach
            </ul>
            <div class="c-actions"><a class="c-btn c-btn-primary" href="{{ $flag['link'][1] }}" target="_blank" rel="noopener">Visit {{ $flag['link'][0] }} @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a></div>
        </div>
        <div class="c-case-vis">
            <div class="c-panel-head"><span class="c-panel-name">Live orders</span><span>PIPELINE</span></div>
            <ul class="c-feed">
                <li><code>#BS-21284</code><span>DHA Phase 6 · Web</span><span class="c-st c-st-ok">Delivered</span></li>
                <li><code>#BS-21283</code><span>Clifton Block 5 · Web</span><span class="c-st c-st-warn">Preparing</span></li>
                <li><code>#BS-21282</code><span>Gulberg III · POS</span><span class="c-st c-st-info">Out for delivery</span></li>
                <li><code>#BS-21281</code><span>F-7 Markaz · QR</span><span class="c-st c-st-ok">Accepted</span></li>
            </ul>
        </div>
    </div>
</section>
@endif

<section class="c-sec" id="all">
    <div class="c-wrap">
        <div class="c-head-row">
            <div class="c-head">
                <p class="c-kicker">All products</p>
                <h2 class="c-h2">Everything we've shipped, and what's next.</h2>
            </div>
        </div>

        <div class="c-prod-filters" role="toolbar" aria-label="Filter products" data-prod-filters>
            @foreach($catalog['filters'] as $fk => $fl)
                @php($n = $fk === 'all' ? count($items) : count(array_filter($items, fn ($p) => in_array($fk, $p['tags']))))
                <button type="button" data-filter="{{ $fk }}" aria-pressed="{{ $fk === 'all' ? 'true' : 'false' }}">{{ $fl }} <span>{{ $n }}</span></button>
            @endforeach
        </div>

        <div class="c-prod-grid" data-prod-grid>
            @foreach($items as $p)
                <article class="c-prod {{ $p['status'] === 'soon' ? 'is-soon' : '' }}" data-tags="{{ implode(' ', $p['tags']) }}" id="{{ $p['slug'] }}">
                    <div class="c-prod-top">
                        @if($p['logo'])
                            <span class="c-prod-logo"><img src="{{ asset($p['logo']) }}" alt="" loading="lazy"></span>
                        @else
                            <span class="c-prod-logo is-letter" style="--pc: {{ $p['color'] }}">{{ mb_substr($p['name'], 0, 1) }}</span>
                        @endif
                        <span class="c-prod-status is-{{ $p['status'] }}">{{ $p['status'] === 'live' ? 'Live' : 'Coming soon' }}</span>
                    </div>
                    <h3 class="c-h3">{{ $p['name'] }}</h3>
                    <small class="c-prod-type">{{ $p['type'] }}</small>
                    <p class="c-prod-tag">{{ $p['tagline'] }}</p>
                    @if(!empty($p['points']))
                        <ul class="c-prod-points">
                            @foreach($p['points'] as $pt)
                                <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4]){{ $pt }}</li>
                            @endforeach
                        </ul>
                    @endif
                    <div class="c-prod-foot">
                        @if($p['link'])
                            <a class="c-link" href="{{ $p['link'][1] }}" target="_blank" rel="noopener">{{ $p['link'][0] }} @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
                        @elseif($p['status'] === 'soon')
                            <span class="c-muted">In development</span>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>
        <p class="c-prod-empty" data-prod-empty hidden>No products in this group yet.</p>
    </div>
</section>

<section class="c-sec c-sec-alt">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">Why it matters to you</p>
            <h2 class="c-h2">The hard parts are ones we've already done.</h2>
        </div>
        <div class="c-prod-lessons">
            <div><h3 class="c-h3">Google and Microsoft integrations</h3><p>MultCleaner and Plouro connect to Gmail, Outlook, Drive and OneDrive through OAuth, with the permissions and review those platforms require.</p></div>
            <div><h3 class="c-h3">Payments and subscriptions</h3><p>Our products take payments and run subscriptions, so billing, refunds and failed payments aren't new to us.</p></div>
            <div><h3 class="c-h3">Running it after launch</h3><p>OrderConnects handles live orders across multiple branches. Support, uptime and updates are part of the job.</p></div>
        </div>
    </div>
</section>

@include('partials.c_lead', ['leadTitle' => 'Want a product like this built for your business?', 'leadText' => "Tell us what you're trying to build. We'll tell you how we'd approach it and roughly what it costs."])

@endsection

@push('scripts')
<script>
(function () {
    var bar = document.querySelector('[data-prod-filters]');
    if (!bar) return;
    var cards = document.querySelectorAll('[data-prod-grid] .c-prod');
    var empty = document.querySelector('[data-prod-empty]');
    bar.addEventListener('click', function (e) {
        var btn = e.target.closest('button[data-filter]');
        if (!btn) return;
        var f = btn.getAttribute('data-filter'), shown = 0;
        bar.querySelectorAll('button').forEach(function (b) { b.setAttribute('aria-pressed', b === btn ? 'true' : 'false'); });
        cards.forEach(function (c) {
            var on = f === 'all' || (' ' + c.getAttribute('data-tags') + ' ').indexOf(' ' + f + ' ') > -1;
            c.hidden = !on; if (on) shown++;
        });
        empty.hidden = shown > 0;
    });
})();
</script>
@endpush
