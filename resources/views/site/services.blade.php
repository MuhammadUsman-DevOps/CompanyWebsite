@extends('layouts.site_c')
@section('title', 'Operations Software, Automation & AI Services | Devlints')
@section('meta_description', 'Operations platforms, workflow automation and AI document processing for growing UK field service, logistics and commerce businesses.')

@section('content')

<section class="c-hero">
    <div class="c-wrap c-hero-grid">
        <div>
            <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>What we build</p>
            <h1 class="c-h1">Fewer manual steps between an enquiry and getting paid.</h1>
            <p class="c-lead">We do three kinds of work. Most clients start with one, usually the step that wastes the most hours, and add the others as they grow.</p>
            <div class="c-actions">
                <a class="c-btn c-btn-primary" href="#book">Book a 20-min review @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
                <a class="c-btn c-btn-ghost" href="{{ route('work') }}">See what we've built</a>
            </div>
        </div>
        @include('partials.c_mock_app', ['mock' => 'ops'])
    </div>
</section>

<section class="c-sec">
    <div class="c-wrap">
        <div class="c-split" id="platforms">
            <div>
                <p class="c-kicker">01 · Operations platforms</p>
                <h2 class="c-h2">Your business's own system.</h2>
                <p class="c-lead">When off-the-shelf tools almost fit, we build the one that does: jobs or orders, the people and vehicles doing the work, and the money coming in. Built around how you already work, not the other way round.</p>
                <ul class="c-ticks">
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Scheduling for crews, drivers and equipment</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Quoting from your own rate cards and rules</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Mobile job sheets, photos and customer sign-off</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Customer portals and automatic status updates</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Owner dashboards with live numbers</li>
                </ul>
            </div>
            <div class="c-visual">@include('partials.c_mock_schedule')</div>
        </div>

        <div class="c-split is-flip" id="automation">
            <div>
                <p class="c-kicker">02 · Workflow automation</p>
                <h2 class="c-h2">Connect the tools you already pay for.</h2>
                <p class="c-lead">Most businesses already have good tools. The waste is in the gaps between them: someone copying a finished job into the accounts, chasing an unpaid invoice, rebuilding the same report every Monday.</p>
                <ul class="c-ticks">
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Job completed to invoice, automatically</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])CRM, accounting, email and WhatsApp in sync</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Payment chasers and review requests</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Reports that build and send themselves</li>
                </ul>
                <a class="c-link" href="{{ route('automations') }}">See example automations by industry @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
            </div>
            <div class="c-visual">@include('partials.c_mock_recipe')</div>
        </div>

        <div class="c-split" id="ai">
            <div>
                <p class="c-kicker">03 · AI document processing</p>
                <h2 class="c-h2">Paperwork into clean data.</h2>
                <p class="c-lead">Invoices, receipts, delivery notes and bank statements read by our own extraction engine and posted where they belong. Anything the AI is unsure about goes to a person before it touches your books.</p>
                <ul class="c-ticks">
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Supplier invoices posted to Xero or QuickBooks</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Fuel receipts and expenses captured from photos</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Bank statements parsed for reconciliation</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Confidence scores and a full audit trail</li>
                </ul>
            </div>
            <div class="c-visual">@include('partials.c_mock_extract')</div>
        </div>
    </div>
</section>

<section class="c-sec c-band c-dark">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">How we build</p>
            <h2 class="c-h2">Proven tools, chosen for the job.</h2>
            <p class="c-lead">We pick well-supported technology so any good team could maintain what we build, including yours.</p>
        </div>
        <div class="c-stack">
            <div class="c-int"><i style="background:#FF2D20">L</i><span><b>Laravel</b><span>Web platforms and APIs</span></span></div>
            <div class="c-int"><i style="background:#0C4B33">D</i><span><b>Django</b><span>Operations platforms</span></span></div>
            <div class="c-int"><i style="background:#009688">F</i><span><b>FastAPI</b><span>AI and data services</span></span></div>
            <div class="c-int"><i style="background:#2B3654">N</i><span><b>React and Next.js</b><span>Dashboards and portals</span></span></div>
            <div class="c-int"><i style="background:#027DFD">F</i><span><b>Flutter</b><span>iOS and Android apps</span></span></div>
            <div class="c-int"><i style="background:#FF9900">A</i><span><b>AWS</b><span>Hosting and storage</span></span></div>
            <div class="c-int"><i style="background:#4285F4">G</i><span><b>Google Cloud</b><span>AI and hosting</span></span></div>
            <div class="c-int"><i style="background:#EA4B71">n8n</i><span><b>n8n and Make</b><span>Lightweight automations</span></span></div>
        </div>
    </div>
</section>

<section class="c-sec">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">How we work</p>
            <h2 class="c-h2">First automation live in two weeks.</h2>
        </div>
        <ol class="c-roll">
            <li><div class="c-roll-top"><span>01</span><span>Day 1</span></div><h3 class="c-h3">20-minute review</h3><p>We look at how work moves through your business and where the time goes. Free.</p></li>
            <li><div class="c-roll-top"><span>02</span><span>Day 2–14</span></div><h3 class="c-h3">Operations sprint</h3><p>Fixed price. A written plan, plus one working automation you keep.</p></li>
            <li><div class="c-roll-top"><span>03</span><span>Week 3+</span></div><h3 class="c-h3">Build in releases</h3><p>Working software every two weeks, demoed on a call. Sprint fee comes off the build.</p></li>
            <li><div class="c-roll-top"><span>04</span><span>Ongoing</span></div><h3 class="c-h3">Support and improve</h3><p>A monthly retainer for fixes and new features. Cancel anytime.</p></li>
        </ol>
    </div>
</section>

@include('partials.c_faq', ['faqAlt' => true, 'faqs' => [
    ['Which of the three should we start with?', 'Usually automation, because it pays back fastest. If your tools genuinely don\'t fit how you work, a platform makes more sense. The 20-minute review is where we work that out together.'],
    ['Do we have to replace the tools we already use?', 'No. Most of our work connects the tools you already pay for and fills the gaps between them. We only build a new system where nothing off the shelf fits.'],
    ['How accurate is the AI document processing?', 'Clean, typed documents are read very reliably. Every field gets a confidence score, and anything below the threshold goes to a person to check before it is posted.'],
    ['Who owns the code and the data?', 'You do, from day one. The code lives in your repository and runs on your hosting account.'],
]])

@include('partials.c_lead')

@endsection
