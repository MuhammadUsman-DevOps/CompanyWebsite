@extends('layouts.site_c')
@section('title', $page['seo_title'])
@section('meta_description', $page['seo_description'])
@section('crumb', $page['name'])
@push('structured_data')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Service', 'name' => $page['name'] . ' software', 'serviceType' => 'Custom operations software and workflow automation', 'description' => $page['seo_description'], 'url' => url()->current(), 'provider' => ['@id' => rtrim(url('/'), '/') . '/#organization'], 'areaServed' => ['@type' => 'Country', 'name' => 'United Kingdom'], 'audience' => ['@type' => 'BusinessAudience', 'name' => $page['name'] . ' businesses']], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

{{-- Hero --}}
<section class="c-hero">
    <div class="c-wrap c-hero-grid">
        <div>
            <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>Industries<span>/</span>{{ $page['name'] }}</p>
            <h1 class="c-h1">{{ $page['headline'] }}</h1>
            <p class="c-lead">{{ $page['subhead'] }}</p>
            <div class="c-actions">
                <a class="c-btn c-btn-primary" href="#book">Book a 20-min review @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
                @if($page['case_route'])
                    <a class="c-btn c-btn-ghost" href="{{ route($page['case_route']) }}">Read the case study</a>
                @else
                    <a class="c-btn c-btn-ghost" href="{{ route('work') }}">See what we've built</a>
                @endif
            </div>
            <div class="c-hero-note">
                <span>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Fixed-price first step</span>
                <span>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])You own the code</span>
                <span>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])UK working hours</span>
            </div>
        </div>
        @include('partials.c_mock_app', ['mock' => $page['mock']])
    </div>
</section>

{{-- Problems --}}
<section class="c-sec">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">The problem</p>
            <h2 class="c-h2">{{ $page['pains_title'] }}</h2>
        </div>
        <div class="c-cards-2">
            @foreach($page['pains'] as $pain)
                <article class="c-card">
                    <span class="c-tag">{{ $pain[0] }}</span>
                    <h3 class="c-h3">{{ $pain[1] }}</h3>
                    <p>{{ $pain[2] }}</p>
                    <div class="c-fix">@include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])<span><b>Devlints:</b> {{ $pain[3] }}</span></div>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- What we build --}}
<section class="c-sec c-sec-alt">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">What we build</p>
            <h2 class="c-h2">{{ $page['build_title'] }}</h2>
            <p class="c-lead">{{ $page['build_intro'] }}</p>
        </div>
        <div class="c-feats">
            @foreach($page['features'] as $f)
                <article class="c-feat">
                    <span class="c-ico">@include('partials.c_icon', ['i' => $f[0]])</span>
                    <h3 class="c-h3">{{ $f[1] }}</h3>
                    <p>{{ $f[2] }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

{{-- Example workflow + automations for this industry (config/workflows.php, config/automations.php) --}}
@php
    $autoSet = config('automations.' . $slug);
    $wfSet = config('workflows.' . $slug);
@endphp
@if($autoSet)
<section class="c-sec">
    <div class="c-wrap">
        <div class="c-head-row">
            <div class="c-head">
                <p class="c-kicker">Example workflows</p>
                <h2 class="c-h2">What we'd automate first.</h2>
                <p class="c-lead">@if($wfSet){{ $wfSet['summary'] }}@else Typical automations for {{ strtolower($page['name']) }} businesses.@endif</p>
            </div>
            <a class="c-link" href="{{ route('automations') }}">See all automations @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
        </div>
        @if($wfSet)
            @include('partials.c_workflow', ['wf' => $wfSet, 'wfKey' => 'ind-' . $slug])
        @endif
        <div class="c-autos-mini" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr));margin-top:18px">
            @foreach($autoSet['items'] as $a)
                @include('partials.c_auto_card', ['a' => $a, 'compact' => true])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Proof --}}
<section class="c-sec c-band c-dark">
    <div class="c-wrap c-case">
        <div>
            <p class="c-kicker">{{ $page['proof_label'] }}</p>
            <h2 class="c-h2">{{ $page['proof_title'] }}</h2>
            <p class="c-lead" style="margin-top:16px">{{ $page['proof_text'] }}</p>
            <div class="c-actions">
                @if($page['case_route'])
                    <a class="c-btn c-btn-primary" href="{{ route($page['case_route']) }}">Read the case study @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
                @else
                    <a class="c-btn c-btn-primary" href="{{ route('work') }}">See our work @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
                @endif
            </div>
            <div class="c-case-facts">
                @foreach($page['facts'] as $fact)
                    <div><b>{{ $fact[0] }}</b><span>{{ $fact[1] }}</span></div>
                @endforeach
            </div>
        </div>
        <div class="c-case-vis">
            @if($page['mock'] === 'field')
                <div class="c-panel-head"><span class="c-panel-name">Crew schedule</span><span>THIS WEEK</span></div>
                @include('partials.c_mock_schedule')
            @else
                <div class="c-panel-head"><span class="c-panel-name">OrderConnects</span><span>BUILT AND RUN BY US</span></div>
                <h3 class="c-h3" style="font-size:22px">One pipeline, every channel</h3>
                <p class="c-muted" style="margin-top:8px;font-size:15px">Online ordering, POS, kitchen, delivery dispatch and HQ reporting for multi-branch food businesses, designed, built and operated by Devlints.</p>
                <ul class="c-ticks" style="margin-bottom:16px">
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Orders routed to the right branch</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Driver assignment and live tracking</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Stock deducted as orders are made</li>
                </ul>
                <a class="c-link" href="https://orderconnects.com/" target="_blank" rel="noopener">Visit orderconnects.com @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
            @endif
        </div>
    </div>
</section>

{{-- Offer --}}
<section class="c-sec">
    <div class="c-wrap c-offer">
        <div>
            <p class="c-kicker">How to start</p>
            <h2 class="c-h2">Start with a two-week sprint.</h2>
            <p class="c-lead">Before you commit to a full build, we map how work moves through your business and build one automation you keep.</p>
            <ol class="c-mini-steps">
                <li><div><b>20-minute review</b><span>Free call. We look at where the time goes.</span></div></li>
                <li><div><b>Two-week sprint</b><span>Written plan plus one working automation.</span></div></li>
                <li><div><b>Build in releases</b><span>Working software every two weeks, if you go ahead.</span></div></li>
            </ol>
        </div>
        <div class="c-price">
            <small>{{ $page['offer_name'] }}</small>
            {{-- TODO(Usman): confirm sprint price --}}
            <strong>{{ $page['offer_price'] }} <em>fixed price, 2 weeks</em></strong>
            <ul class="c-ticks">
                @foreach($page['offer_items'] as $item)
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4]){{ $item }}</li>
                @endforeach
            </ul>
            <a class="c-btn c-btn-primary" href="#book">Book a 20-min review @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
        </div>
    </div>
</section>

@include('partials.c_faq', ['faqs' => $page['faq'], 'faqTitle' => 'Questions we get asked.', 'faqAlt' => true])

@include('partials.c_lead', ['leadTitle' => $page['lead_title'], 'industry' => $slug])

@endsection
