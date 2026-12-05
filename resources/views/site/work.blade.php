@extends('layouts.site_c')
@section('title', 'Our Work | Case Studies & Products | Devlints')
@section('page_type', 'CollectionPage')
@section('meta_description', 'Operations platforms and products built and run by Devlints: a four-year UK field service platform, OrderConnects, and our own SaaS tools.')

@section('content')

<section class="c-page-hero">
    <div class="c-wrap">
        <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>Work</p>
        <h1 class="c-h1" style="max-width:16ch">Software that runs real businesses every day.</h1>
        <p class="c-lead">Most of our client work is under NDA, so client names are withheld. Reference calls are available on request. Our own products are public, so you can try them yourself.</p>
    </div>
</section>

<section class="c-sec" style="padding-top:0">
    <div class="c-wrap c-work">
        <a class="c-work-card is-wide" href="{{ route('work.tree_care') }}">
            <div class="c-work-vis">@include('partials.c_mock_schedule')</div>
            <div class="c-work-body">
                <span class="c-ind-tag">Client work, UK field service, 4 years</span>
                <h3>Operations platform for a UK tree-care business</h3>
                <p>Enquiries, rate-card quotes, crew scheduling, mobile job sheets and invoicing in one system. Built and maintained by the same team since day one.</p>
                <div class="c-tags"><span>Django</span><span>AWS</span><span>Scheduling</span><span>Quoting</span></div>
                <span class="c-link">Read the case study @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</span>
            </div>
        </a>

        <a class="c-work-card" href="https://orderconnects.com/" target="_blank" rel="noopener">
            <div class="c-work-vis">
                <div class="c-pipe" aria-hidden="true">
                    <div><b>Accepted</b><span class="c-pill is-a">#BS-21284 · Web</span><span class="c-pill is-a">#BS-21283 · App</span></div>
                    <div><b>Preparing</b><span class="c-pill is-w">#BS-21282 · POS</span></div>
                    <div><b>On the way</b><span class="c-pill">#BS-21281 · QR</span></div>
                    <div><b>Delivered</b><span class="c-pill is-o">#BS-21280</span><span class="c-pill is-o">#BS-21279</span></div>
                </div>
            </div>
            <div class="c-work-body">
                <span class="c-ind-tag">Our product for restaurants</span>
                <h3>OrderConnects</h3>
                <p>A restaurant operating system for multi-location brands: online ordering, POS, QR dine-in, delivery dispatch, inventory and HQ reporting.</p>
                <div class="c-tags"><span>Multi-branch</span><span>POS</span><span>Dispatch</span></div>
                <span class="c-link">Visit orderconnects.com @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</span>
            </div>
        </a>

        <a class="c-work-card" href="{{ route('devlints_apps') }}">
            <div class="c-work-vis">
                <div class="c-panel" aria-hidden="true">
                    <div class="c-panel-head"><span class="c-panel-name">Our products</span><span>LIVE</span></div>
                    <ul class="c-feed">
                        <li><code>SaaS</code><span>WhatsApp To PDF</span><span class="c-st c-st-ok">Live</span></li>
                        <li><code>SaaS</code><span>Mult Cleaner</span><span class="c-st c-st-ok">Live</span></li>
                        <li><code>SaaS</code><span>Plouro</span><span class="c-st c-st-ok">Live</span></li>
                        <li><code>Desktop</code><span>AutomatePDFs</span><span class="c-st c-st-ok">Live</span></li>
                    </ul>
                </div>
            </div>
            <div class="c-work-body">
                <span class="c-ind-tag">Our own SaaS products</span>
                <h3>Tools we build and run ourselves</h3>
                <p>Consumer and SaaS products with paying users. Running our own software keeps us honest about what "done" means.</p>
                <div class="c-tags"><span>SaaS</span><span>Payments</span><span>AI</span></div>
                <span class="c-link">See all products @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</span>
            </div>
        </a>
    </div>
</section>

@if(isset($caseStudies) && $caseStudies->count())
<section class="c-sec" style="padding-top:0">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">More case studies</p>
            <h2 class="c-h2">Other projects we've delivered.</h2>
        </div>
        <div class="c-posts">
            @foreach($caseStudies as $cs)
                <a class="c-post" href="{{ route('case_study_detail', $cs->slug) }}">
                    @if($cs->thumbnail || $cs->featured_image)
                        <img src="{{ asset('storage/' . ($cs->thumbnail ?: $cs->featured_image)) }}" alt="" loading="lazy">
                    @endif
                    <div>
                        <h3>{{ $cs->title }}</h3>
                        @if($cs->short_description)<p>{{ \Illuminate\Support\Str::limit($cs->short_description, 140) }}</p>@endif
                        <span class="c-link" style="margin-top:auto;padding-top:6px">Read the case study</span>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endif

<section class="c-wrap" aria-label="Devlints in numbers" style="padding-bottom:clamp(24px,4vw,40px)">
    <div class="c-stats">
        <div class="c-stat"><b>4 yrs</b><span>our longest client relationship, still running</span></div>
        <div class="c-stat"><b>2018</b><span>building software since</span></div>
        <div class="c-stat"><b>~8</b><span>engineers on the team</span></div>
        <div class="c-stat"><b>2 wks</b><span>to your first working automation</span></div>
    </div>
</section>

@include('partials.c_lead', ['leadTitle' => 'Want something like this for your business?'])

@endsection
