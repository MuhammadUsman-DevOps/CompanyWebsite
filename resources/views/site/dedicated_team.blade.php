@extends('layouts.site_c')
@section('title', 'Dedicated & White-Label Development Team | Devlints')
@section('meta_description', 'Senior Laravel, Django, React and Flutter engineers who join your team, or white-label development for UK agencies. UK working hours, NDA first.')

@section('content')

<section class="c-hero">
    <div class="c-wrap c-hero-grid">
        <div>
            <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>Dedicated team</p>
            <h1 class="c-h1">Senior engineers who join your team.</h1>
            <p class="c-lead">For product companies that need more engineering capacity, and for agencies that need a development team behind their own brand.</p>
            <div class="c-actions">
                <a class="c-btn c-btn-primary" href="#book">Talk to us about a team @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
                <a class="c-btn c-btn-ghost" href="{{ route('work') }}">See our work</a>
            </div>
            <div class="c-hero-note">
                <span>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])NDA first</span>
                <span>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Your tools, your process</span>
                <span>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])UK working hours</span>
            </div>
        </div>
        @include('partials.c_mock_app', ['mock' => 'team'])
    </div>
</section>

<section class="c-sec">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">Two ways to work with us</p>
            <h2 class="c-h2">Extra capacity, without hiring.</h2>
        </div>
        <div class="c-cards-2">
            <article class="c-card">
                <span class="c-ico" style="margin-bottom:16px">@include('partials.c_icon', ['i' => 'code'])</span>
                <h3 class="c-h3">For product companies</h3>
                <p>One engineer or a small team working in your tools, your standups and your code review, with overlap across UK working hours.</p>
                <ul class="c-ticks">
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Joins your Slack, Jira or Linear and GitHub</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Follows your coding standards and reviews</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Scale up or down month to month</li>
                </ul>
            </article>
            <article class="c-card">
                <span class="c-ico" style="margin-bottom:16px">@include('partials.c_icon', ['i' => 'users'])</span>
                <h3 class="c-h3">For agencies (white-label)</h3>
                <p>You own the client relationship; we build under your brand. Ideal when clients ask for apps, automation or AI work your team doesn't do in-house.</p>
                <ul class="c-ticks">
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Never in contact with your client unless you ask</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Fixed-price quotes you can mark up</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Code and IP transferred to you or your client</li>
                </ul>
            </article>
        </div>
    </div>
</section>

<section class="c-sec c-band c-dark">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">What we work in</p>
            <h2 class="c-h2">The stacks most UK teams already use.</h2>
        </div>
        <div class="c-stack">
            <div class="c-int"><i style="background:#FF2D20">L</i><span><b>Laravel and PHP</b><span>Back end and APIs</span></span></div>
            <div class="c-int"><i style="background:#0C4B33">D</i><span><b>Python and Django</b><span>Platforms and data</span></span></div>
            <div class="c-int"><i style="background:#009688">F</i><span><b>FastAPI</b><span>AI services</span></span></div>
            <div class="c-int"><i style="background:#2B3654">R</i><span><b>React, Next.js, Vue</b><span>Front end</span></span></div>
            <div class="c-int"><i style="background:#027DFD">F</i><span><b>Flutter</b><span>iOS and Android</span></span></div>
            <div class="c-int"><i style="background:#38BDF8">T</i><span><b>Tailwind</b><span>UI build</span></span></div>
            <div class="c-int"><i style="background:#FF9900">A</i><span><b>AWS and GCP</b><span>Cloud and CI/CD</span></span></div>
            <div class="c-int"><i style="background:#6E56CF">AI</i><span><b>LLM integrations</b><span>Extraction and agents</span></span></div>
        </div>
    </div>
</section>

<section class="c-sec">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">How it starts</p>
            <h2 class="c-h2">From first call to first commit.</h2>
        </div>
        <ol class="c-roll">
            <li><div class="c-roll-top"><span>01</span><span>Call</span></div><h3 class="c-h3">Scope call</h3><p>Your stack, your workload and how your team works. NDA signed first if you need one.</p></li>
            <li><div class="c-roll-top"><span>02</span><span>Proposal</span></div><h3 class="c-h3">Team proposal</h3><p>Who we'd put on it, their experience, and a monthly or fixed price.</p></li>
            <li><div class="c-roll-top"><span>03</span><span>Sprint 1</span></div><h3 class="c-h3">First sprint</h3><p>Onboarding into your tools, then real tickets shipped and reviewed.</p></li>
            <li><div class="c-roll-top"><span>04</span><span>Ongoing</span></div><h3 class="c-h3">Steady delivery</h3><p>Same people month after month. Scale up or down with a month's notice.</p></li>
        </ol>
    </div>
</section>

@include('partials.c_faq', ['faqAlt' => true, 'faqs' => [
    ['Will your engineers talk to our clients?', 'Only if you want them to. For white-label work we stay behind your brand and communicate through you.'],
    ['What hours do you work?', 'Our working day overlaps with UK hours every weekday, so standups, reviews and calls happen in your daytime.'],
    ['Who owns the code?', 'You do, or your client does. IP transfers in full, and the code lives in your repository from the first commit.'],
    ['How quickly can someone start?', 'Usually within a few weeks of the scope call, depending on the skills you need. We tell you honestly if we don\'t have the right person.'],
]])

@include('partials.c_lead', ['leadTitle' => 'Need engineers next month?', 'leadText' => "Tell us the stack and the workload. We'll tell you who's available and when they can start.", 'industry' => 'team', 'leadButton' => 'Talk to us'])

@endsection
