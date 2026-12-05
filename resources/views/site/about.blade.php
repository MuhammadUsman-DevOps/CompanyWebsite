@extends('layouts.site_c')
@section('title', 'About Devlints | Operations Software Team')
@section('page_type', 'AboutPage')
@section('meta_description', 'Devlints builds operations software for UK businesses and keeps running it after launch. Building since 2018, with nearly all new work from referrals.')

@section('content')

<section class="c-hero">
    <div class="c-wrap c-hero-grid">
        <div>
            <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>About</p>
            <h1 class="c-h1">We build your software, then keep it running.</h1>
            <p class="c-lead">Most software agencies hand over the code and move on. We stay. Our longest client has run their business on a platform we built for four years, and nearly all of our new work comes from referrals.</p>
            <div class="c-actions">
                <a class="c-btn c-btn-primary" href="#book">Book a 20-min review @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
                <a class="c-btn c-btn-ghost" href="{{ route('careers') }}">Careers</a>
            </div>
        </div>
        <div class="c-stats" style="grid-template-columns:1fr 1fr">
            <div class="c-stat"><b>2018</b><span>building software since</span></div>
            <div class="c-stat"><b>10</b><span>of our own products live</span></div>
            <div class="c-stat" style="border-left:0;border-top:1px solid var(--c-line)"><b>~8</b><span>engineers on the team</span></div>
            <div class="c-stat" style="border-top:1px solid var(--c-line)"><b>4 yrs</b><span>longest client, still running</span></div>
        </div>
    </div>
</section>

@php
    $storyLogos = array_values(array_filter(config('products.items', []), fn ($p) => $p['status'] === 'live'));
@endphp
<section class="c-sec c-story">
    <div class="c-wrap c-story-grid">
        <div class="c-story-intro">
            <p class="c-kicker">Our story</p>
            <h2 class="c-h2">Launch day is where the real work starts.</h2>
            <p class="c-lead">Anyone can ship an app. The hard part comes after go-live: the job that doesn't sync at 7am, the invoice that reaches the wrong customer, the crew with no signal in a field. Everything we know about operations software, we learned keeping it running.</p>
            <p class="c-story-note">Most of our client work is under NDA and arrives by referral, so names are withheld here. On a call, we'll walk you through the systems themselves.</p>
        </div>

        <ol class="c-story-rail">
            <li class="c-chapter">
                <span class="c-chapter-when">2018</span>
                <h3 class="c-h3">We started by building for other people.</h3>
                <p>Web apps, mobile apps and integrations, built to other people's specs. We learned to ship. We also saw how often well-built software fails because nobody first mapped how the business actually runs.</p>
            </li>
            <li class="c-chapter">
                <span class="c-chapter-when">2022 to today</span>
                <h3 class="c-h3">One project became a company's operating system.</h3>
                <p>A UK tree-care business asked us to replace their spreadsheets. Four years later their quotes, crew schedules, job sheets and invoices all run on that platform, and we still run it alongside them.</p>
                <div class="c-chapter-proof">
                    <div class="c-proof-flow" aria-label="What the platform handles">
                        <span>Enquiry</span><i></i><span>Quote</span><i></i><span>Crew</span><i></i><span>Job sheet</span><i></i><span>Invoice</span>
                    </div>
                    <div class="c-proof-stat"><b>4 years</b><span>in daily use</span></div>
                </div>
                <a class="c-link" href="{{ route('work.tree_care') }}">Read the case study @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
            </li>
            <li class="c-chapter">
                <span class="c-chapter-when">Alongside</span>
                <h3 class="c-h3">Then we became our own client.</h3>
                <p>We built and launched our own products, starting with OrderConnects for restaurant chains. When the product is yours, every failed payment, support email and slow page lands on your desk. There's nobody to hand it to.</p>
                <div class="c-chapter-proof">
                    <div class="c-proof-logos">
                        @foreach(array_slice($storyLogos, 0, 6) as $sp)
                            @if($sp['logo'])
                                <span class="c-prod-logo" title="{{ $sp['name'] }}"><img src="{{ asset($sp['logo']) }}" alt="{{ $sp['name'] }}" loading="lazy"></span>
                            @else
                                <span class="c-prod-logo is-letter" style="--pc: {{ $sp['color'] }}" title="{{ $sp['name'] }}">{{ mb_substr($sp['name'], 0, 1) }}</span>
                            @endif
                        @endforeach
                    </div>
                    <div class="c-proof-stat"><b>{{ count($storyLogos) }}</b><span>products live</span></div>
                </div>
                <a class="c-link" href="{{ route('devlints_apps') }}">See our products @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
            </li>
            <li class="c-chapter is-now">
                <span class="c-chapter-when">Now</span>
                <h3 class="c-h3">Operations software, and nothing else.</h3>
                <p>All of it now points one way: systems that run the day-to-day for UK businesses, and automations that connect the tools they already pay for.</p>
                <div class="c-proof-links">
                    <a href="{{ route('industry', 'field-service') }}">Field service and trades</a>
                    <a href="{{ route('industry', 'logistics') }}">Logistics and fleet</a>
                    <a href="{{ route('industry', 'commerce') }}">Commerce and manufacturing</a>
                </div>
            </li>
        </ol>
    </div>
</section>

<section class="c-sec c-sec-alt">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">How we work</p>
            <h2 class="c-h2">What you can expect from us.</h2>
        </div>
        <div class="c-cards-4">
            <article class="c-feat"><span class="c-ico">@include('partials.c_icon', ['i' => 'clock'])</span><h3 class="c-h3">Your working hours</h3><p>Our day overlaps with UK working hours, every weekday.</p></article>
            <article class="c-feat"><span class="c-ico">@include('partials.c_icon', ['i' => 'screen'])</span><h3 class="c-h3">Demo every two weeks</h3><p>You see working software, not status reports.</p></article>
            <article class="c-feat"><span class="c-ico">@include('partials.c_icon', ['i' => 'quote'])</span><h3 class="c-h3">Fixed-price first step</h3><p>A two-week sprint before any big commitment.</p></article>
            <article class="c-feat"><span class="c-ico">@include('partials.c_icon', ['i' => 'shield'])</span><h3 class="c-h3">You own everything</h3><p>Code, data and accounts are yours from day one.</p></article>
        </div>
    </div>
</section>

{{-- TODO(Usman): add a team section with real photos, names and roles. Real faces matter more than any copy on this page. --}}

<section class="c-sec c-band c-dark">
    <div class="c-wrap c-case">
        <div>
            <p class="c-kicker">Our own products</p>
            <h2 class="c-h2">We build software for ourselves too.</h2>
            <p class="c-lead" style="margin-top:16px">Alongside client work we design, build and run our own products, from OrderConnects for multi-branch restaurants to SaaS tools with paying users around the world.</p>
            <div class="c-actions"><a class="c-btn c-btn-primary" href="{{ route('devlints_apps') }}">See our products @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a></div>
        </div>
        <div class="c-case-vis">
            <div class="c-panel-head"><span class="c-panel-name">Built and run by Devlints</span><span>LIVE</span></div>
            <ul class="c-feed">
                <li><code>Restaurants</code><span>OrderConnects</span><span class="c-st c-st-ok">Live</span></li>
                <li><code>SaaS</code><span>WhatsApp To PDF</span><span class="c-st c-st-ok">Live</span></li>
                <li><code>SaaS</code><span>Mult Cleaner</span><span class="c-st c-st-ok">Live</span></li>
                <li><code>SaaS</code><span>Plouro</span><span class="c-st c-st-ok">Live</span></li>
                <li><code>Desktop</code><span>AutomatePDFs</span><span class="c-st c-st-ok">Live</span></li>
            </ul>
        </div>
    </div>
</section>

@include('partials.c_lead')

@endsection
