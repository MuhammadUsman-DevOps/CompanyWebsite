@extends('layouts.site_c')
@section('title', 'Devlints | Operations Software for Field Service & Logistics')
@section('meta_description', 'We build job management platforms, workflow automation and AI document processing for field service, logistics and commerce businesses. Fixed-price first step.')

@php
    $check = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>';
    $arrow = '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M5 12h13M13 6l6 6-6 6"/></svg>';
@endphp

@section('content')

{{-- =========================== HERO =========================== --}}
<section class="c-hero">
    <div class="c-wrap c-hero-grid">
        <div>
            <h1 class="c-h1">Run the whole operation from one screen.</h1>
            <p class="c-lead">Jobs, crews, vehicles, orders and invoices in one system built around how your business already works. Plus automations that stop your team re-typing the same thing three times.</p>
            <div class="c-actions">
                <a class="c-btn c-btn-primary" href="{{ route('contact_us') }}">Book a 20-min review {!! $arrow !!}</a>
                <a class="c-btn c-btn-ghost" href="{{ route('work') }}">See what we've built</a>
            </div>
            <div class="c-hero-note">
                <span>{!! $check !!}Fixed-price first step</span>
                <span>{!! $check !!}You own the code</span>
                <span>{!! $check !!}UK working hours</span>
            </div>
        </div>

        {{-- Interactive HQ mock: switches by industry --}}
        <div class="c-app c-dark" id="c-app" aria-label="Example operations dashboard. Use the tabs to see field service, fleet or commerce versions.">
            <div class="c-app-bar">
                <span class="c-app-title"><i></i><span id="c-app-name">Acme Tree Care</span> <small>/ Today</small></span>
                <span class="c-live"><span class="c-dot"></span>LIVE</span>
            </div>
            <div class="c-tabs" role="tablist" aria-label="Industry">
                <button class="c-tab" role="tab" aria-selected="true" data-ind="field">Field service</button>
                <button class="c-tab" role="tab" aria-selected="false" data-ind="fleet">Fleet</button>
                <button class="c-tab" role="tab" aria-selected="false" data-ind="commerce">Commerce</button>
            </div>
            <div class="c-kpis">
                <div class="c-kpi"><small id="k1l">Jobs today</small><b id="k1v">38</b><em id="k1d">+6 vs last Tue</em></div>
                <div class="c-kpi"><small id="k2l">Quotes out</small><b id="k2v">£24.6k</b><em id="k2d">11 awaiting reply</em></div>
                <div class="c-kpi"><small id="k3l">Unbilled work</small><b id="k3v">£0</b><em id="k3d">Auto-invoiced</em></div>
            </div>
            <div class="c-app-panels">
                <div class="c-panel">
                    <div class="c-panel-head"><span id="p1t" style="font-family:inherit;font-size:12.5px;color:inherit;font-weight:600">Crew utilisation</span><span>THIS WEEK</span></div>
                    <div id="c-bars">
                        <div class="c-bar-row"><div><span>Crew A · North</span><span>92%</span></div><div class="c-bar"><i style="width:92%"></i></div></div>
                        <div class="c-bar-row"><div><span>Crew B · South</span><span>81%</span></div><div class="c-bar"><i style="width:81%"></i></div></div>
                        <div class="c-bar-row"><div><span>Crew C · Survey</span><span>67%</span></div><div class="c-bar"><i style="width:67%"></i></div></div>
                        <div class="c-bar-row"><div><span>Stump team</span><span>54%</span></div><div class="c-bar"><i style="width:54%"></i></div></div>
                    </div>
                </div>
                <div class="c-panel">
                    <div class="c-panel-head"><span id="p2t" style="font-family:inherit;font-size:12.5px;color:inherit;font-weight:600">Live jobs</span><span>PIPELINE</span></div>
                    <ul class="c-feed" id="c-feed">
                        <li><code>#J-4812</code><span>Crown reduction · Guildford</span><span class="c-st c-st-info">On site</span></li>
                        <li><code>#J-4811</code><span>Ash dieback fell · Woking</span><span class="c-st c-st-ok">Completed</span></li>
                        <li><code>#J-4810</code><span>Hedge cut · Reading</span><span class="c-st c-st-warn">Scheduled</span></li>
                        <li><code>#J-4809</code><span>Survey · Farnham</span><span class="c-st c-st-ok">Invoiced</span></li>
                    </ul>
                </div>
            </div>
            <div class="c-toast" id="c-toast" role="status" aria-live="polite">
                <b><span id="t-title">Quote accepted</span><code id="t-id">#Q-2291</code></b>
                <p id="t-body">Crown lift, 3 beech · £1,240. Crew A booked for Thu.</p>
                <span class="c-btn c-btn-primary" id="t-btn">Open job</span>
            </div>
        </div>
    </div>
</section>

{{-- =========================== PROOF STRIP =========================== --}}
<section class="c-strip" aria-label="Software we've built">
    <div class="c-wrap">
        <p>Software we've built and run, for clients and ourselves</p>
        <ul>
            <li>OrderConnects</li>
            <li>UK arborist platform</li>
            <li>WhatsApp To PDF</li>
            <li>Mult Cleaner</li>
            <li>AutomatePDFs</li>
        </ul>
    </div>
</section>

{{-- =========================== PROBLEMS =========================== --}}
<section class="c-sec">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">The problem</p>
            <h2 class="c-h2">Running the business on WhatsApp groups, spreadsheets and five apps?</h2>
            <p class="c-lead">Every new crew, van or product line adds another chat, another sheet and another tool to reconcile at night. These three cost the most.</p>
        </div>
        <div class="c-cards-3">
            <article class="c-card">
                <span class="c-tag">Lost work</span>
                <h3 class="c-h3">Jobs slip through the gaps</h3>
                <p>An enquiry sits in someone's inbox, a quote never gets chased, a job sheet comes back days late or not at all.</p>
                <div class="c-fix">{!! $arrow !!}<span><b>Devlints:</b> one pipeline from enquiry to invoice, with alerts when anything stalls.</span></div>
            </article>
            <article class="c-card">
                <span class="c-tag">Re-typing</span>
                <h3 class="c-h3">The same data typed three times</h3>
                <p>From WhatsApp into the sheet, from the sheet into the job app, from the job app into Xero. Every copy is a chance to get it wrong.</p>
                <div class="c-fix">{!! $arrow !!}<span><b>Devlints:</b> automations that move data between your tools on their own.</span></div>
            </article>
            <article class="c-card">
                <span class="c-tag">No visibility</span>
                <h3 class="c-h3">You find out last</h3>
                <p>Which crew is over capacity? Which customer hasn't paid? The answer arrives in a spreadsheet a week later.</p>
                <div class="c-fix">{!! $arrow !!}<span><b>Devlints:</b> a live view of jobs, people and money on one screen.</span></div>
            </article>
        </div>
    </div>
</section>

{{-- =========================== FLOW =========================== --}}
<section class="c-sec c-band c-dark">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">How it fits together</p>
            <h2 class="c-h2">Every enquiry, job and payment in one flow.</h2>
            <p class="c-lead">What we typically build, start to finish. You can start with any one piece.</p>
        </div>
        <div class="c-flow">
            <div class="c-flow-col">
                <h4>01 · Comes in</h4>
                <div class="c-node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18"/></svg>Website form</div>
                <div class="c-node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 12a8.5 8.5 0 0 1-12.6 7.4L3 21l1.6-5.2A8.5 8.5 0 1 1 21 12z"/></svg>WhatsApp</div>
                <div class="c-node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/></svg>Email</div>
                <div class="c-node"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2"/></svg>Phone</div>
            </div>
            <div class="c-flow-col">
                <h4>02 · Pipeline</h4>
                <div class="c-node"><small>01</small>Enquiry</div>
                <div class="c-node"><small>02</small>Quoted</div>
                <div class="c-node is-hot"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg>Accepted</div>
                <div class="c-node"><small>04</small>Scheduled</div>
                <div class="c-node"><small>05</small>Completed</div>
            </div>
            <div class="c-flow-col">
                <h4>03 · In the field</h4>
                <div class="c-node">Crews and drivers</div>
                <div class="c-node">Vehicles and kit</div>
                <div class="c-node">Job sheets and photos</div>
                <div class="c-node">Customer sign-off</div>
            </div>
            <div class="c-flow-col">
                <h4>04 · Money</h4>
                <div class="c-node">Invoice raised</div>
                <div class="c-node">Xero or QuickBooks</div>
                <div class="c-node">Payment link</div>
                <div class="c-node">Supplier bills via AI</div>
            </div>
            <div class="c-flow-col">
                <h4>05 · You see it</h4>
                <div class="c-flow-end">
                    <b>Owner dashboard</b>
                    <p>Jobs, utilisation, cash in and cash owed</p>
                    <strong>Live</strong>
                </div>
            </div>
        </div>
        <p class="c-flow-loop c-muted"><b style="font-weight:600;color:var(--c-text)">Customers stay in the loop:</b> booking confirmations, "on our way" texts and review requests go out automatically.</p>
    </div>
</section>

{{-- =========================== CAPABILITIES (tabs) =========================== --}}
<section class="c-sec">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">What we build</p>
            <h2 class="c-h2">Three kinds of work. One goal: fewer manual steps.</h2>
        </div>

        <div class="c-captabs" role="tablist" aria-label="Capabilities">
            <button class="c-captab" role="tab" id="ct-1" aria-controls="cp-1" aria-selected="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M9 9v11"/></svg>Operations platforms</button>
            <button class="c-captab" role="tab" id="ct-2" aria-controls="cp-2" aria-selected="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="6" r="3"/><circle cx="18" cy="18" r="3"/><path d="M9 6h4a4 4 0 0 1 4 4v5"/></svg>Workflow automation</button>
            <button class="c-captab" role="tab" id="ct-3" aria-controls="cp-3" aria-selected="false"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h9l4 4v14H6z"/><path d="M9 12h7M9 16h7"/></svg>AI document processing</button>
        </div>

        <div class="c-cappanel" role="tabpanel" id="cp-1" aria-labelledby="ct-1">
            <div class="c-capcopy">
                <h3 class="c-h3">Your business's own system</h3>
                <p>When off-the-shelf tools almost fit, we build the one that does: jobs or orders, the people and vehicles doing the work, and the money coming in.</p>
                <ul class="c-ticks">
                    <li>{!! $check !!}Scheduling for crews, drivers and equipment</li>
                    <li>{!! $check !!}Quoting from your own rate cards</li>
                    <li>{!! $check !!}Mobile job sheets, photos and sign-off</li>
                    <li>{!! $check !!}Customer portals and status updates</li>
                </ul>
                <a class="c-link" href="{{ route('services') }}#platforms">How we build platforms {!! $arrow !!}</a>
            </div>
            <div class="c-capvis">
                <div class="c-sched" aria-hidden="true">
                    <div class="c-sched-row"><span></span><span>MON</span><span>TUE</span><span>WED</span><span>THU</span><span>FRI</span></div>
                    <div class="c-sched-row"><span>Crew A</span><span><i class="c-job c-job-a">Crown lift</i></span><span><i class="c-job c-job-a">Fell, oak</i></span><span></span><span><i class="c-job c-job-b">Survey</i></span><span><i class="c-job c-job-a">Hedges</i></span></div>
                    <div class="c-sched-row"><span>Crew B</span><span><i class="c-job c-job-b">Grounds</i></span><span></span><span><i class="c-job c-job-c">Stump x4</i></span><span><i class="c-job c-job-a">Pruning</i></span><span></span></div>
                    <div class="c-sched-row"><span>Van 2</span><span><i class="c-job c-job-c">Chipper</i></span><span><i class="c-job c-job-c">Chipper</i></span><span></span><span></span><span><i class="c-job c-job-b">Service</i></span></div>
                    <div class="c-sched-row"><span>Survey</span><span></span><span><i class="c-job c-job-b">Farnham</i></span><span><i class="c-job c-job-b">Reading</i></span><span></span><span></span></div>
                </div>
            </div>
        </div>

        <div class="c-cappanel" role="tabpanel" id="cp-2" aria-labelledby="ct-2" hidden>
            <div class="c-capcopy">
                <h3 class="c-h3">Connect the tools you already pay for</h3>
                <p>The waste is usually in the gaps: someone copying a finished job into the accounts, chasing an invoice, rebuilding Monday's report.</p>
                <ul class="c-ticks">
                    <li>{!! $check !!}Job completed to invoice, automatically</li>
                    <li>{!! $check !!}CRM, accounting, email and WhatsApp in sync</li>
                    <li>{!! $check !!}Payment chasers and review requests</li>
                    <li>{!! $check !!}Reports that build themselves</li>
                </ul>
                <a class="c-link" href="{{ route('services') }}#automation">How we automate {!! $arrow !!}</a>
            </div>
            <div class="c-capvis">
                <div class="c-recipe" aria-hidden="true">
                    <div class="c-step"><i style="background:var(--c-accent-soft);color:var(--c-accent)">WHEN</i><div>Job marked complete<small>Crew signs off on the mobile job sheet</small></div><span class="c-st c-st-info">Trigger</span></div>
                    <div class="c-joint"></div>
                    <div class="c-step"><i style="background:var(--c-ok-soft);color:var(--c-ok)">DO</i><div>Create invoice in Xero<small>Line items from the accepted quote</small></div><span class="c-st c-st-ok">0.8s</span></div>
                    <div class="c-joint"></div>
                    <div class="c-step"><i style="background:var(--c-ok-soft);color:var(--c-ok)">DO</i><div>Send payment link by WhatsApp<small>With photos of the finished job</small></div><span class="c-st c-st-ok">1.2s</span></div>
                    <div class="c-joint"></div>
                    <div class="c-step"><i style="background:var(--c-warn-soft);color:var(--c-warn)">IF</i><div>Unpaid after 7 days<small>Polite reminder, then flag to the office</small></div><span class="c-st c-st-warn">Waiting</span></div>
                </div>
            </div>
        </div>

        <div class="c-cappanel" role="tabpanel" id="cp-3" aria-labelledby="ct-3" hidden>
            <div class="c-capcopy">
                <h3 class="c-h3">Paperwork into clean data</h3>
                <p>Invoices, receipts, delivery notes and bank statements read by our own extraction engine and posted where they belong. Anything uncertain goes to a person first.</p>
                <ul class="c-ticks">
                    <li>{!! $check !!}Supplier invoices into your accounts</li>
                    <li>{!! $check !!}Fuel receipts and expenses from photos</li>
                    <li>{!! $check !!}Bank statements for reconciliation</li>
                    <li>{!! $check !!}Confidence scores and an audit trail</li>
                </ul>
                <a class="c-link" href="{{ route('services') }}#ai">How the AI works {!! $arrow !!}</a>
            </div>
            <div class="c-capvis">
                <div class="c-extract" aria-hidden="true">
                    <div class="c-doc">
                        <b>Greenway Supplies Ltd</b>
                        Invoice <mark>INV-20931</mark><br>Date <mark>14/11/2026</mark>
                        <hr>
                        <div class="r"><span>Chainsaw chain x6</span><span>£138.00</span></div>
                        <div class="r"><span>Bar oil 20L</span><span>£64.50</span></div>
                        <div class="r"><span>PPE gloves x10</span><span>£42.00</span></div>
                        <hr>
                        <div class="r"><span>VAT 20%</span><span>£48.90</span></div>
                        <div class="r"><b style="font-size:11px;margin:0">Total</b><mark><b style="font-size:11px;margin:0;display:inline">£293.40</b></mark></div>
                    </div>
                    <div>
                        <div class="c-json">{<br>&nbsp;&nbsp;<span class="k">"supplier"</span>: <span class="s">"Greenway Supplies"</span>,<br>&nbsp;&nbsp;<span class="k">"invoice_no"</span>: <span class="s">"INV-20931"</span>,<br>&nbsp;&nbsp;<span class="k">"date"</span>: <span class="s">"2026-11-14"</span>,<br>&nbsp;&nbsp;<span class="k">"vat"</span>: <span class="n">48.90</span>,<br>&nbsp;&nbsp;<span class="k">"total"</span>: <span class="n">293.40</span>,<br>&nbsp;&nbsp;<span class="k">"lines"</span>: <span class="n">3</span><br>}</div>
                        <div class="c-conf"><span class="c-st c-st-ok">Confidence 99%</span><span class="c-st c-st-info">Posted to Xero</span></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- =========================== AUTOMATIONS =========================== --}}
@include('partials.c_auto_tabs', ['autoLink' => true, 'autoAlt' => true])

{{-- =========================== STATS =========================== --}}
<section class="c-wrap" aria-label="Devlints in numbers" style="padding-top:clamp(56px,7vw,88px)">
    <div class="c-stats">
        <div class="c-stat"><b>4 yrs</b><span>our longest client relationship, still running</span></div>
        <div class="c-stat"><b>2018</b><span>building software since</span></div>
        <div class="c-stat"><b>10</b><span>products of our own built and launched</span></div>
        <div class="c-stat"><b>2 wks</b><span>to your first working automation</span></div>
    </div>
</section>

{{-- =========================== CALCULATOR =========================== --}}
<section class="c-sec">
    <div class="c-wrap c-calc-grid">
        <div>
            <p class="c-kicker">The cost of re-typing</p>
            <h2 class="c-h2">How much is admin costing you?</h2>
            <p class="c-lead" style="margin-top:16px">Move the sliders to match your office. Most of that time is copying data between tools, and most of it can be automated.</p>
            <div class="c-actions"><a class="c-btn c-btn-ghost" href="{{ route('contact_us') }}">Get a proper estimate</a></div>
        </div>
        <div class="c-calc" id="c-calc">
            <div class="c-range">
                <label for="r-people">People doing admin<output id="o-people">3</output></label>
                <input type="range" id="r-people" min="1" max="15" value="3">
            </div>
            <div class="c-range">
                <label for="r-hours">Hours each per week on manual admin<output id="o-hours">10</output></label>
                <input type="range" id="r-hours" min="2" max="30" value="10">
            </div>
            <div class="c-range">
                <label for="r-rate">Hourly cost per person<output id="o-rate">£18</output></label>
                <input type="range" id="r-rate" min="12" max="45" value="18">
            </div>
            <div class="c-calc-out">
                <div><small>Admin cost per year</small><strong id="o-total">£28,080</strong></div>
                <div style="text-align:right"><small>If we automate half</small><b id="o-save" style="font-size:20px;color:var(--c-ok);font-variant-numeric:tabular-nums">£14,040 saved</b></div>
            </div>
            <p class="c-calc-note">Estimate only: people × hours × hourly cost × 52 weeks. Your review call gives a real number.</p>
        </div>
    </div>
</section>

{{-- =========================== INDUSTRIES =========================== --}}
<section class="c-sec c-sec-alt">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">Industries</p>
            <h2 class="c-h2">Built for businesses with crews, vehicles or stock.</h2>
        </div>
        <div class="c-cards-3">
            <a class="c-card c-ind" href="{{ route('industry', 'field-service') }}">
                <span class="c-ind-tag">UK, 10 to 100 staff</span>
                <h3 class="c-h3">Field service and trades</h3>
                <ul><li>Quoting from rate cards</li><li>Crew scheduling</li><li>Mobile job sheets</li><li>Job-to-invoice</li></ul>
                <span class="c-link">See field service {!! $arrow !!}</span>
            </a>
            <a class="c-card c-ind" href="{{ route('industry', 'logistics') }}">
                <span class="c-ind-tag">UK fleets</span>
                <h3 class="c-h3">Logistics and fleet</h3>
                <ul><li>Booking intake</li><li>Live dispatch board</li><li>Vehicle compliance</li><li>Driver pay</li></ul>
                <span class="c-link">See logistics {!! $arrow !!}</span>
            </a>
            <a class="c-card c-ind" href="{{ route('industry', 'commerce') }}">
                <span class="c-ind-tag">Make and sell</span>
                <h3 class="c-h3">Commerce and manufacturing</h3>
                <ul><li>Order hub</li><li>Production queues</li><li>Live stock</li><li>Order status updates</li></ul>
                <span class="c-link">See commerce {!! $arrow !!}</span>
            </a>
        </div>
    </div>
</section>

{{-- =========================== CASE STUDIES =========================== --}}
<section class="c-sec c-band c-dark">
    <div class="c-wrap c-case">
        <div>
            <p class="c-kicker">Case study</p>
            <h2 class="c-h2">A UK tree-care business has run on our platform for four years.</h2>
            <p class="c-lead" style="margin-top:16px">Enquiries, rate-card quotes, crew scheduling, job sheets and invoicing in one system. Built and maintained by the same team since day one. Client name withheld under NDA; reference call available.</p>
            <div class="c-actions"><a class="c-btn c-btn-primary" href="{{ route('work.tree_care') }}">Read the case study {!! $arrow !!}</a></div>
            {{-- TODO(Usman): swap these for real numbers once confirmed with the client --}}
            <div class="c-case-facts">
                <div><b>4 yrs</b><span>in daily production</span></div>
                <div><b>1</b><span>system instead of five</span></div>
                <div><b>Same</b><span>team since day one</span></div>
            </div>
        </div>
        <div class="c-case-vis">
            <div class="c-panel-head"><span style="font-family:inherit;font-size:13px;color:inherit;font-weight:600">Also built and run by us</span><span>PRODUCT</span></div>
            <h3 class="c-h3" style="font-size:22px">OrderConnects</h3>
            <p class="c-muted" style="margin-top:8px;font-size:15px">A restaurant operating system for multi-location brands: online ordering, POS, QR dine-in, delivery, inventory and WhatsApp marketing on one platform. Designed, built and operated by Devlints.</p>
            <ul class="c-ticks" style="margin-bottom:16px">
                <li>{!! $check !!}Multi-branch order pipeline with live alerts</li>
                <li>{!! $check !!}POS, kitchen and dispatch in one system</li>
                <li>{!! $check !!}HQ reporting across every location</li>
            </ul>
            <a class="c-link" href="https://orderconnects.com/" target="_blank" rel="noopener">Visit orderconnects.com {!! $arrow !!}</a>
        </div>
    </div>
</section>

{{-- =========================== INTEGRATIONS =========================== --}}
<section class="c-sec c-sec-alt">
    <div class="c-wrap">
        <div class="c-head-row">
            <div class="c-head">
                <p class="c-kicker">Integrations</p>
                <h2 class="c-h2">Works with the tools you already pay for.</h2>
            </div>
            <a class="c-link" href="{{ route('services') }}#automation">How we connect tools {!! $arrow !!}</a>
        </div>
        <div class="c-integrations">
            <div class="c-int"><i class="c-int-logo"><svg viewBox="0 0 256 256" aria-hidden="true"><path fill="#1fc0e7" d="M128.003 256C198.693 256 256 198.689 256 128C256 57.3 198.699 0 128.003 0S0 57.3 0 128c0 70.689 57.307 128 128.003 128"/><path fill="#fff" d="m62.367 127.968l21.8-21.902a3.913 3.913 0 0 0-2.782-6.656c-1.052 0-2.036.41-2.776 1.166L56.821 122.38l-21.874-21.845a3.9 3.9 0 0 0-2.76-1.126a3.908 3.908 0 0 0-2.736 6.695l21.8 21.829l-21.788 21.845c-.763.762-1.184 1.752-1.184 2.805a3.913 3.913 0 0 0 3.909 3.914a3.87 3.87 0 0 0 2.759-1.138l21.845-21.857l21.76 21.771c.774.797 1.764 1.224 2.833 1.224a3.91 3.91 0 0 0 3.903-3.914c0-1.041-.398-2.02-1.138-2.76l-21.788-21.879zm129.599-.006a7.114 7.114 0 0 0 7.111 7.111c3.903 0 7.088-3.186 7.088-7.11c0-3.926-3.185-7.112-7.094-7.112c-3.908 0-7.088 3.186-7.088 7.111zm-13.454 0c0-11.35 9.216-20.594 20.56-20.594c11.32 0 20.553 9.245 20.553 20.594s-9.227 20.594-20.554 20.594c-11.338 0-20.56-9.233-20.56-20.594m-8.09 0c0 15.815 12.857 28.695 28.65 28.695s28.649-12.868 28.649-28.69c0-15.814-12.857-28.694-28.65-28.694c-15.798 0-28.649 12.874-28.649 28.695zm-2.03-28.2h-1.196c-3.612 0-7.094 1.138-10 3.385c-.399-1.74-1.969-3.072-3.835-3.072a3.87 3.87 0 0 0-3.868 3.891l.011 48.327c0 2.145 1.764 3.892 3.897 3.892a3.914 3.914 0 0 0 3.908-3.903v-29.719c0-9.898.91-13.903 9.375-14.961c.797-.097 1.639-.08 1.65-.08c2.31-.085 3.96-1.684 3.96-3.84a3.923 3.923 0 0 0-3.926-3.914zm-75.015 23.484c0-.114.012-.228.017-.33c2.265-8.988 10.388-15.627 20.054-15.627c9.785 0 17.977 6.792 20.138 15.94H93.372zm48.202-.74c-1.684-7.981-6.047-14.54-12.686-18.75c-9.716-6.178-22.54-5.837-31.915.853c-7.657 5.444-12.077 14.365-12.077 23.552c0 2.304.284 4.63.853 6.924c2.89 11.377 12.664 20.002 24.315 21.43c3.458.42 6.826.227 10.297-.683c3.003-.74 5.899-1.946 8.567-3.664c2.77-1.78 5.086-4.136 7.339-6.952c.034-.056.08-.096.125-.153c1.559-1.934 1.268-4.7-.438-6.008c-1.445-1.109-3.869-1.558-5.769.888c-.41.592-.87 1.195-1.365 1.792c-1.519 1.678-3.402 3.3-5.655 4.562a20.6 20.6 0 0 1-9.614 2.43c-11.366-.131-17.442-8.079-19.61-13.745a21 21 0 0 1-.87-3.3l-.057-.597h40.79c5.586-.125 8.59-4.079 7.759-8.59z"/></svg></i><span><b>Xero</b><span>Accounting</span></span></div>
            <div class="c-int"><i class="c-int-logo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#2CA01C" d="M12 0A12 12 0 0 0 0 12a12 12 0 0 0 12 12 12 12 0 0 0 12-12A12 12 0 0 0 12 0zm.642 4.1335c.9554 0 1.7296.776 1.7296 1.7332v9.0667h1.6c1.614 0 2.9275-1.3156 2.9275-2.933 0-1.6173-1.3136-2.9333-2.9276-2.9333h-.6654V7.3334h.6654c2.5722 0 4.6577 2.0897 4.6577 4.667 0 2.5774-2.0855 4.6666-4.6577 4.6666H12.642zM7.9837 7.333h3.3291v12.533c-.9555 0-1.73-.7759-1.73-1.7332V9.0662H7.9837c-1.6146 0-2.9277 1.316-2.9277 2.9334 0 1.6175 1.3131 2.9333 2.9277 2.9333h.6654v1.7332h-.6654c-2.5725 0-4.6577-2.0892-4.6577-4.6665 0-2.5771 2.0852-4.6666 4.6577-4.6666Z"/></svg></i><span><b>QuickBooks</b><span>Accounting</span></span></div>
            <div class="c-int"><i class="c-int-logo"><svg viewBox="0 0 256 258" aria-hidden="true"><defs><linearGradient id="SVGK3KZq49U" x1="50%" x2="50%" y1="100%" y2="0%"><stop offset="0%" stop-color="#1faf38"/><stop offset="100%" stop-color="#60d669"/></linearGradient><linearGradient id="SVGefMkoEOd" x1="50%" x2="50%" y1="100%" y2="0%"><stop offset="0%" stop-color="#f9f9f9"/><stop offset="100%" stop-color="#fff"/></linearGradient></defs><path fill="url(#SVGK3KZq49U)" d="M5.463 127.456c-.006 21.677 5.658 42.843 16.428 61.499L4.433 252.697l65.232-17.104a123 123 0 0 0 58.8 14.97h.054c67.815 0 123.018-55.183 123.047-123.01c.013-32.867-12.775-63.773-36.009-87.025c-23.23-23.25-54.125-36.061-87.043-36.076c-67.823 0-123.022 55.18-123.05 123.004"/><path fill="url(#SVGefMkoEOd)" d="M1.07 127.416c-.007 22.457 5.86 44.38 17.014 63.704L0 257.147l67.571-17.717c18.618 10.151 39.58 15.503 60.91 15.511h.055c70.248 0 127.434-57.168 127.464-127.423c.012-34.048-13.236-66.065-37.3-90.15C194.633 13.286 162.633.014 128.536 0C58.276 0 1.099 57.16 1.071 127.416m40.24 60.376l-2.523-4.005c-10.606-16.864-16.204-36.352-16.196-56.363C22.614 69.029 70.138 21.52 128.576 21.52c28.3.012 54.896 11.044 74.9 31.06c20.003 20.018 31.01 46.628 31.003 74.93c-.026 58.395-47.551 105.91-105.943 105.91h-.042c-19.013-.01-37.66-5.116-53.922-14.765l-3.87-2.295l-40.098 10.513z"/><path fill="#fff" d="M96.678 74.148c-2.386-5.303-4.897-5.41-7.166-5.503c-1.858-.08-3.982-.074-6.104-.074c-2.124 0-5.575.799-8.492 3.984c-2.92 3.188-11.148 10.892-11.148 26.561s11.413 30.813 13.004 32.94c1.593 2.123 22.033 35.307 54.405 48.073c26.904 10.609 32.379 8.499 38.218 7.967c5.84-.53 18.844-7.702 21.497-15.139c2.655-7.436 2.655-13.81 1.859-15.142c-.796-1.327-2.92-2.124-6.105-3.716s-18.844-9.298-21.763-10.361c-2.92-1.062-5.043-1.592-7.167 1.597c-2.124 3.184-8.223 10.356-10.082 12.48c-1.857 2.129-3.716 2.394-6.9.801c-3.187-1.598-13.444-4.957-25.613-15.806c-9.468-8.442-15.86-18.867-17.718-22.056c-1.858-3.184-.199-4.91 1.398-6.497c1.431-1.427 3.186-3.719 4.78-5.578c1.588-1.86 2.118-3.187 3.18-5.311c1.063-2.126.531-3.986-.264-5.579c-.798-1.593-6.987-17.343-9.819-23.64"/></svg></i><span><b>WhatsApp Business</b><span>Messaging</span></span></div>
            <div class="c-int"><i class="c-int-logo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#635BFF" d="M13.976 9.15c-2.172-.806-3.356-1.426-3.356-2.409 0-.831.683-1.305 1.901-1.305 2.227 0 4.515.858 6.09 1.631l.89-5.494C18.252.975 15.697 0 12.165 0 9.667 0 7.589.654 6.104 1.872 4.56 3.147 3.757 4.992 3.757 7.218c0 4.039 2.467 5.76 6.476 7.219 2.585.92 3.445 1.574 3.445 2.583 0 .98-.84 1.545-2.354 1.545-1.875 0-4.965-.921-6.99-2.109l-.9 5.555C5.175 22.99 8.385 24 11.714 24c2.641 0 4.843-.624 6.328-1.813 1.664-1.305 2.525-3.236 2.525-5.732 0-4.128-2.524-5.851-6.594-7.305h.003z"/></svg></i><span><b>Stripe</b><span>Payments</span></span></div>
            <div class="c-int"><i class="c-int-logo"><svg viewBox="0 0 256 292" aria-hidden="true"><path fill="#95bf46" d="M223.774 57.34c-.201-1.46-1.48-2.268-2.537-2.357a19614 19614 0 0 0-23.383-1.743s-15.507-15.395-17.209-17.099c-1.703-1.703-5.029-1.185-6.32-.805c-.19.056-3.388 1.043-8.678 2.68c-5.18-14.906-14.322-28.604-30.405-28.604c-.444 0-.901.018-1.358.044C129.31 3.407 123.644.779 118.75.779c-37.465 0-55.364 46.835-60.976 70.635c-14.558 4.511-24.9 7.718-26.221 8.133c-8.126 2.549-8.383 2.805-9.45 10.462C21.3 95.806.038 260.235.038 260.235l165.678 31.042l89.77-19.42S223.973 58.8 223.775 57.34M156.49 40.848l-14.019 4.339c.005-.988.01-1.96.01-3.023c0-9.264-1.286-16.723-3.349-22.636c8.287 1.04 13.806 10.469 17.358 21.32m-27.638-19.483c2.304 5.773 3.802 14.058 3.802 25.238c0 .572-.005 1.095-.01 1.624c-9.117 2.824-19.024 5.89-28.953 8.966c5.575-21.516 16.025-31.908 25.161-35.828m-11.131-10.537c1.617 0 3.246.549 4.805 1.622c-12.007 5.65-24.877 19.88-30.312 48.297l-22.886 7.088C75.694 46.16 90.81 10.828 117.72 10.828"/><path fill="#5e8e3e" d="M221.237 54.983a19614 19614 0 0 0-23.383-1.743s-15.507-15.395-17.209-17.099c-.637-.634-1.496-.959-2.394-1.099l-12.527 256.233l89.762-19.418S223.972 58.8 223.774 57.34c-.201-1.46-1.48-2.268-2.537-2.357"/><path fill="#fff" d="m135.242 104.585l-11.069 32.926s-9.698-5.176-21.586-5.176c-17.428 0-18.305 10.937-18.305 13.693c0 15.038 39.2 20.8 39.2 56.024c0 27.713-17.577 45.558-41.277 45.558c-28.44 0-42.984-17.7-42.984-17.7l7.615-25.16s14.95 12.835 27.565 12.835c8.243 0 11.596-6.49 11.596-11.232c0-19.616-32.16-20.491-32.16-52.724c0-27.129 19.472-53.382 58.778-53.382c15.145 0 22.627 4.338 22.627 4.338"/></svg></i><span><b>Shopify</b><span>Commerce</span></span></div>
            <div class="c-int"><i class="c-int-logo"><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#FF7A59" d="M18.164 7.93V5.084a2.198 2.198 0 001.267-1.978v-.067A2.2 2.2 0 0017.238.845h-.067a2.2 2.2 0 00-2.193 2.193v.067a2.196 2.196 0 001.252 1.973l.013.006v2.852a6.22 6.22 0 00-2.969 1.31l.012-.01-7.828-6.095A2.497 2.497 0 104.3 4.656l-.012.006 7.697 5.991a6.176 6.176 0 00-1.038 3.446c0 1.343.425 2.588 1.147 3.607l-.013-.02-2.342 2.343a1.968 1.968 0 00-.58-.095h-.002a2.033 2.033 0 102.033 2.033 1.978 1.978 0 00-.1-.595l.005.014 2.317-2.317a6.247 6.247 0 104.782-11.134l-.036-.005zm-.964 9.378a3.206 3.206 0 113.215-3.207v.002a3.206 3.206 0 01-3.207 3.207z"/></svg></i><span><b>HubSpot</b><span>CRM</span></span></div>
            <div class="c-int"><i class="c-int-logo"><svg viewBox="0 0 256 262" aria-hidden="true"><path fill="#4285f4" d="M255.878 133.451c0-10.734-.871-18.567-2.756-26.69H130.55v48.448h71.947c-1.45 12.04-9.283 30.172-26.69 42.356l-.244 1.622l38.755 30.023l2.685.268c24.659-22.774 38.875-56.282 38.875-96.027"/><path fill="#34a853" d="M130.55 261.1c35.248 0 64.839-11.605 86.453-31.622l-41.196-31.913c-11.024 7.688-25.82 13.055-45.257 13.055c-34.523 0-63.824-22.773-74.269-54.25l-1.531.13l-40.298 31.187l-.527 1.465C35.393 231.798 79.49 261.1 130.55 261.1"/><path fill="#fbbc05" d="M56.281 156.37c-2.756-8.123-4.351-16.827-4.351-25.82c0-8.994 1.595-17.697 4.206-25.82l-.073-1.73L15.26 71.312l-1.335.635C5.077 89.644 0 109.517 0 130.55s5.077 40.905 13.925 58.602z"/><path fill="#eb4335" d="M130.55 50.479c24.514 0 41.05 10.589 50.479 19.438l36.844-35.974C195.245 12.91 165.798 0 130.55 0C79.49 0 35.393 29.301 13.925 71.947l42.211 32.783c10.59-31.477 39.891-54.251 74.414-54.251"/></svg></i><span><b>Google Workspace</b><span>Email and calendar</span></span></div>
            <div class="c-int"><i class="c-int-logo"><svg viewBox="0 0 256 367" aria-hidden="true"><path fill="#34a853" d="M70.585 271.865a371 371 0 0 1 28.911 42.642c7.374 13.982 10.448 23.463 15.837 40.31c3.305 9.308 6.292 12.086 12.714 12.086c6.998 0 10.173-4.726 12.626-12.035c5.094-15.91 9.091-28.052 15.397-39.525c12.374-22.15 27.75-41.833 42.858-60.75c4.09-5.354 30.534-36.545 42.439-61.156c0 0 14.632-27.035 14.632-64.792c0-35.318-14.43-59.813-14.43-59.813l-41.545 11.126l-25.23 66.451l-6.242 9.163l-1.248 1.66l-1.66 2.078l-2.914 3.319l-4.164 4.163l-22.467 18.304l-56.17 32.432z"/><path fill="#fbbc04" d="M12.612 188.892c13.709 31.313 40.145 58.839 58.031 82.995l95.001-112.534s-13.384 17.504-37.662 17.504c-27.043 0-48.89-21.595-48.89-48.825c0-18.673 11.234-31.501 11.234-31.501l-64.489 17.28z"/><path fill="#4285f4" d="M166.705 5.787c31.552 10.173 58.558 31.53 74.893 63.023l-75.925 90.478s11.234-13.06 11.234-31.617c0-27.864-23.463-48.68-48.81-48.68c-23.969 0-37.735 17.475-37.735 17.475v-57z"/><path fill="#1a73e8" d="M30.015 45.765C48.86 23.218 82.02 0 127.736 0c22.18 0 38.89 5.823 38.89 5.823L90.29 96.516H36.205z"/><path fill="#ea4335" d="M12.612 188.892S0 164.194 0 128.414c0-33.817 13.146-63.377 30.015-82.649l60.318 50.759z"/></svg></i><span><b>Google Maps</b><span>Routes and zones</span></span></div>
            <div class="c-int"><i class="c-int-logo"><svg viewBox="0 0 256 153" aria-hidden="true"><path fill="#252f3e" d="M72.392 55.438c0 3.137.34 5.68.933 7.545a45.4 45.4 0 0 0 2.712 6.103c.424.678.593 1.356.593 1.95c0 .847-.508 1.695-1.61 2.543l-5.34 3.56c-.763.509-1.526.763-2.205.763c-.847 0-1.695-.424-2.543-1.187a26 26 0 0 1-3.051-3.984c-.848-1.44-1.696-3.052-2.628-5.001q-9.919 11.697-24.922 11.698c-7.12 0-12.8-2.035-16.954-6.103c-4.153-4.07-6.272-9.495-6.272-16.276c0-7.205 2.543-13.054 7.714-17.462c5.17-4.408 12.037-6.612 20.768-6.612c2.882 0 5.849.254 8.985.678c3.137.424 6.358 1.102 9.749 1.865V29.33c0-6.443-1.357-10.935-3.985-13.563c-2.712-2.628-7.29-3.9-13.817-3.9c-2.967 0-6.018.34-9.155 1.103s-6.188 1.695-9.155 2.882c-1.356.593-2.373.932-2.967 1.102s-1.017.254-1.356.254c-1.187 0-1.78-.848-1.78-2.628v-4.154c0-1.356.17-2.373.593-2.966c.424-.594 1.187-1.187 2.374-1.78q4.45-2.29 10.68-3.815C33.908.763 38.316.255 42.978.255c10.088 0 17.463 2.288 22.21 6.866c4.662 4.577 7.036 11.528 7.036 20.853v27.464zM37.976 68.323c2.798 0 5.68-.508 8.731-1.526c3.052-1.017 5.765-2.882 8.053-5.425c1.357-1.61 2.374-3.39 2.882-5.425c.509-2.034.848-4.493.848-7.375v-3.56a71 71 0 0 0-7.799-1.441a64 64 0 0 0-7.968-.509c-5.68 0-9.833 1.102-12.63 3.391s-4.154 5.51-4.154 9.748c0 3.984 1.017 6.951 3.136 8.986c2.035 2.119 5.002 3.136 8.901 3.136m68.069 9.155c-1.526 0-2.543-.254-3.221-.848c-.678-.508-1.272-1.695-1.78-3.305L81.124 7.799c-.51-1.696-.764-2.798-.764-3.391c0-1.356.678-2.12 2.035-2.12h8.307c1.61 0 2.713.255 3.306.848c.678.509 1.187 1.696 1.695 3.306l14.241 56.117l13.224-56.117c.424-1.695.933-2.797 1.61-3.306c.679-.508 1.866-.847 3.392-.847h6.781c1.61 0 2.713.254 3.39.847c.679.509 1.272 1.696 1.611 3.306l13.394 56.795L168.01 6.442c.508-1.695 1.102-2.797 1.695-3.306c.678-.508 1.78-.847 3.306-.847h7.883c1.357 0 2.12.678 2.12 2.119c0 .424-.085.848-.17 1.356s-.254 1.187-.593 2.12l-20.43 65.525q-.762 2.544-1.78 3.306c-.678.509-1.78.848-3.22.848h-7.29c-1.611 0-2.713-.254-3.392-.848c-.678-.593-1.271-1.695-1.61-3.39l-13.14-54.676l-13.054 54.59c-.423 1.696-.932 2.798-1.61 3.391c-.678.594-1.865.848-3.39.848zm108.927 2.289c-4.408 0-8.816-.509-13.054-1.526c-4.239-1.017-7.544-2.12-9.748-3.39c-1.357-.764-2.29-1.611-2.628-2.374a6 6 0 0 1-.509-2.374V65.78c0-1.78.678-2.628 1.95-2.628a4.8 4.8 0 0 1 1.526.255c.508.17 1.271.508 2.119.847a46 46 0 0 0 9.324 2.967a51 51 0 0 0 10.088 1.017c5.34 0 9.494-.932 12.376-2.797s4.408-4.577 4.408-8.053c0-2.373-.763-4.323-2.289-5.934s-4.408-3.051-8.561-4.408l-12.292-3.814c-6.188-1.95-10.765-4.832-13.563-8.647c-2.797-3.73-4.238-7.883-4.238-12.291q0-5.34 2.289-9.41c1.525-2.712 3.56-5.085 6.103-6.95c2.543-1.95 5.425-3.391 8.816-4.408c3.39-1.017 6.95-1.441 10.68-1.441c1.865 0 3.815.085 5.68.339c1.95.254 3.73.593 5.51.932c1.695.424 3.306.848 4.832 1.357q2.288.762 3.56 1.525c1.187.679 2.034 1.357 2.543 2.12q.763 1.017.763 2.797v3.984c0 1.78-.678 2.713-1.95 2.713c-.678 0-1.78-.34-3.22-1.018q-7.25-3.306-16.276-3.306c-4.832 0-8.647.763-11.275 2.374c-2.627 1.61-3.984 4.069-3.984 7.544c0 2.374.848 4.408 2.543 6.019s4.832 3.221 9.325 4.662l12.037 3.815c6.103 1.95 10.511 4.662 13.139 8.137s3.9 7.46 3.9 11.868c0 3.645-.764 6.951-2.205 9.833c-1.525 2.882-3.56 5.425-6.188 7.46c-2.628 2.119-5.764 3.645-9.409 4.747c-3.815 1.187-7.799 1.78-12.122 1.78"/><path fill="#f90" d="M230.993 120.964c-27.888 20.599-68.408 31.534-103.247 31.534c-48.827 0-92.821-18.056-126.05-48.064c-2.628-2.373-.255-5.594 2.881-3.73c35.942 20.854 80.276 33.484 126.136 33.484c30.94 0 64.932-6.442 96.212-19.666c4.662-2.12 8.646 3.052 4.068 6.442m11.614-13.224c-3.56-4.577-23.566-2.204-32.636-1.102c-2.713.34-3.137-2.034-.678-3.814c15.936-11.19 42.13-7.968 45.181-4.239c3.052 3.815-.848 30.008-15.767 42.554c-2.288 1.95-4.492.933-3.475-1.61c3.39-8.393 10.935-27.296 7.375-31.789"/></svg></i><span><b>AWS</b><span>Hosting</span></span></div>
            <div class="c-int"><i class="c-int-logo is-pair"><svg viewBox="0 0 256 135" aria-hidden="true"><path fill="#ea4b71" d="M229.053 53.895c-12.557 0-23.107-8.588-26.099-20.21h-30.886a13.474 13.474 0 0 0-13.29 11.258l-1.107 6.645a26.9 26.9 0 0 1-8.757 15.78a26.9 26.9 0 0 1 8.757 15.78l1.107 6.646a13.474 13.474 0 0 0 13.29 11.259h3.939c2.992-11.623 13.542-20.21 26.098-20.21c14.883 0 26.948 12.064 26.948 26.946s-12.065 26.948-26.948 26.948c-12.556 0-23.107-8.588-26.098-20.21h-3.939c-13.173 0-24.415-9.524-26.58-22.518l-1.108-6.645a13.474 13.474 0 0 0-13.29-11.259h-10.676c-2.99 11.623-13.542 20.21-26.098 20.21c-12.557 0-23.107-8.587-26.099-20.21H53.046c-2.992 11.623-13.542 20.21-26.099 20.21C12.065 94.316 0 82.252 0 67.369s12.065-26.947 26.947-26.947c12.557 0 23.107 8.588 26.099 20.21h15.171c2.992-11.622 13.542-20.21 26.099-20.21c12.556 0 23.107 8.588 26.098 20.21h10.676a13.474 13.474 0 0 0 13.29-11.258l1.107-6.645c2.166-12.994 13.408-22.517 26.581-22.517h30.886C205.945 8.588 216.496 0 229.053 0C243.935 0 256 12.065 256 26.947s-12.065 26.948-26.947 26.948m0-13.474c7.441 0 13.473-6.032 13.473-13.474c0-7.441-6.032-13.473-13.473-13.473s-13.474 6.032-13.474 13.473s6.032 13.474 13.474 13.474M26.947 80.842c7.442 0 13.474-6.032 13.474-13.474c0-7.44-6.032-13.473-13.474-13.473c-7.441 0-13.473 6.032-13.473 13.473s6.032 13.474 13.473 13.474m80.842-13.474c0 7.442-6.032 13.474-13.473 13.474S80.842 74.81 80.842 67.368c0-7.44 6.032-13.473 13.474-13.473c7.441 0 13.473 6.032 13.473 13.473m107.79 40.421c0 7.442-6.032 13.474-13.474 13.474c-7.441 0-13.473-6.032-13.473-13.474c0-7.441 6.032-13.473 13.473-13.473s13.474 6.032 13.474 13.473"/></svg><svg viewBox="0 0 24 24" aria-hidden="true"><path fill="#6D00CC" d="M13.38 3.498c-.27 0-.511.19-.566.465L9.85 18.986a.578.578 0 0 0 .453.678l4.095.826a.58.58 0 0 0 .682-.455l2.963-15.021a.578.578 0 0 0-.453-.678l-4.096-.826a.589.589 0 0 0-.113-.012zm-5.876.098a.576.576 0 0 0-.516.318L.062 17.697a.575.575 0 0 0 .256.774l3.733 1.877a.578.578 0 0 0 .775-.258l6.926-13.781a.577.577 0 0 0-.256-.776L7.762 3.658a.571.571 0 0 0-.258-.062zm11.74.115a.576.576 0 0 0-.576.576v15.426c0 .318.258.578.576.578h4.178a.58.58 0 0 0 .578-.578V4.287a.578.578 0 0 0-.578-.576Z"/></svg></i><span><b>n8n and Make</b><span>Automation</span></span></div>
        </div>
    </div>
</section>

{{-- =========================== ROLLOUT =========================== --}}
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
        <div class="c-trust">
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3 4 6v6c0 4.5 3.4 8.3 8 9 4.6-.7 8-4.5 8-9V6z"/></svg><span><b>You own everything</b><span>Code, data and accounts are yours from day one</span></span></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/></svg><span><b>NDA first</b><span>Signed before the first detailed call</span></span></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg><span><b>Your working hours</b><span>Overlap with UK time every weekday</span></span></div>
            <div><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M4 5h16v11H4zM8 20h8M12 16v4"/></svg><span><b>Demo every two weeks</b><span>You see real progress, not status reports</span></span></div>
        </div>
    </div>
</section>

{{-- =========================== FAQ =========================== --}}
@include('partials.c_faq', ['faqs' => [
    ['What does the two-week sprint cost?', 'A fixed price agreed before we start, usually £1,950 for UK businesses. You get a written plan of what to automate first and one working automation you keep. If you go ahead with a bigger build, the sprint fee comes off it.'],
    ['Do we have to replace the tools we already use?', 'No. Most of our work connects the tools you already pay for, such as Xero, QuickBooks or Shopify, and fills the gaps between them. We only build a new system where nothing off the shelf fits.'],
    ['Who owns the code and the data?', 'You do, from day one. The code lives in your repository, the app runs on your hosting account, and you can take it to another team at any time.'],
    ['We are not in your office. How does working together look?', 'We overlap with UK working hours every weekday, demo working software on a call every two weeks, and sign an NDA before the first detailed call.'],
    ['Can you take over software someone else built?', 'Yes. We start with a code review so you know what you have before anything changes, then fix the urgent problems first.'],
    ['What happens after launch?', 'We stay on a monthly retainer for fixes and new features, sized to what you need. Cancel anytime.'],
]])

{{-- =========================== LEAD FORM =========================== --}}
<section class="c-lead-band" id="book">
    <div class="c-wrap">
        <div class="c-lead-box">
            <div>
                <h2 class="c-h2">See what to automate first.</h2>
                <p>A 20-minute call about how work moves through your business. We'll show you where the time goes and roughly what fixing it costs.</p>
                <ul>
                    <li>{!! $check !!}Free, with no sales deck</li>
                    <li>{!! $check !!}Reply within one working day</li>
                    <li>{!! $check !!}NDA on request before we talk</li>
                </ul>
            </div>
            <form class="c-form" method="POST" action="{{ url('/contact') }}">
                @csrf
                @if(session('success'))<p class="c-success full" role="status">Thanks, your message is in. We'll reply within one working day.</p>@endif
                @if($errors->any())<div class="c-errors full" role="alert">{{ implode(' ', $errors->all()) }}</div>@endif
                <label>Name<input name="name" type="text" autocomplete="name" placeholder="Sarah Collins" value="{{ old('name') }}" required></label>
                <label>Work email<input name="email" type="email" autocomplete="email" placeholder="sarah@company.co.uk" value="{{ old('email') }}" required></label>
                <label>Phone or WhatsApp<input name="phone" type="tel" autocomplete="tel" placeholder="+44 7700 900123" value="{{ old('phone') }}"></label>
                <label>Your business
                    <select name="industry">
                        <option value="field-service">Field service or trades</option>
                        <option value="logistics">Logistics or fleet</option>
                        <option value="commerce">Commerce or manufacturing</option>
                        <option value="team">Agency or product team</option>
                        <option value="other">Something else</option>
                    </select>
                </label>
                <label class="full">What takes the most time right now?<textarea name="message" required placeholder="Quotes are priced by hand and invoices go out a week late.">{{ old('message') }}</textarea></label>
                <button class="full" type="submit">Book my review</button>
                <small class="full">Or <a href="https://wa.me/923070861396" target="_blank" rel="noopener">message us on WhatsApp</a></small>
            </form>
        </div>
    </div>
</section>

@endsection

@push('scripts')
<script>
(function () {
    // ---- Hero dashboard: three industries ----
    var data = {
        field: {
            name: 'Acme Tree Care',
            k: [['Jobs today', '38', '+6 vs last Tue'], ['Quotes out', '£24.6k', '11 awaiting reply'], ['Unbilled work', '£0', 'Auto-invoiced']],
            p1: 'Crew utilisation', p2: 'Live jobs',
            bars: [['Crew A · North', 92], ['Crew B · South', 81], ['Crew C · Survey', 67], ['Stump team', 54]],
            feed: [['#J-4812', 'Crown reduction · Guildford', 'info', 'On site'], ['#J-4811', 'Ash dieback fell · Woking', 'ok', 'Completed'], ['#J-4810', 'Hedge cut · Reading', 'warn', 'Scheduled'], ['#J-4809', 'Survey · Farnham', 'ok', 'Invoiced']],
            toast: ['Quote accepted', '#Q-2291', 'Crown lift, 3 beech · £1,240. Crew A booked for Thu.', 'Open job']
        },
        fleet: {
            name: 'Northway Transport',
            k: [['Trips today', '214', '+18 vs last Tue'], ['Vehicles out', '41 / 46', '3 in service'], ['Driver pay', '£0 owed', 'Auto-calculated']],
            p1: 'Fleet utilisation', p2: 'Live trips',
            bars: [['Sedans', 88], ['SUVs', 76], ['Vans', 63], ['Coaches', 41]],
            feed: [['#T-9920', 'Heathrow T5 → Canary Wharf', 'info', 'En route'], ['#T-9919', 'Leeds → Manchester', 'ok', 'Delivered'], ['#T-9918', 'Corporate · Birmingham', 'warn', 'Assigned'], ['#T-9917', 'Gatwick transfer', 'bad', 'Delayed']],
            toast: ['MOT due', 'LV71 KDN', 'Ford Transit MOT expires in 9 days. Booked at garage, Tue 08:00.', 'View vehicle']
        },
        commerce: {
            name: 'Oak & Iron Furniture',
            k: [['Orders today', '67', '+12 vs last Tue'], ['In production', '23', '4 custom builds'], ['Late orders', '0', 'All on schedule']],
            p1: 'Production stages', p2: 'Live orders',
            bars: [['Cutting', 84], ['Assembly', 71], ['Finishing', 58], ['Packing', 46]],
            feed: [['#O-3305', 'Dining table, walnut · Web', 'info', 'In production'], ['#O-3304', 'Bed frame · Showroom', 'ok', 'Dispatched'], ['#O-3303', 'Custom sofa · WhatsApp', 'warn', 'Awaiting spec'], ['#O-3302', 'Bookshelf · Amazon', 'ok', 'Delivered']],
            toast: ['New custom order', '#O-3306', 'Sideboard in oak, 180cm. Spec approved by customer.', 'Send to factory']
        }
    };
    var $ = function (id) { return document.getElementById(id); };
    var esc = function (s) { var d = document.createElement('div'); d.textContent = s; return d.innerHTML; };
    var toastTimer;
    function render(key) {
        var d = data[key];
        $('c-app-name').textContent = d.name;
        d.k.forEach(function (k, i) { $('k' + (i + 1) + 'l').textContent = k[0]; $('k' + (i + 1) + 'v').textContent = k[1]; $('k' + (i + 1) + 'd').textContent = k[2]; });
        $('p1t').textContent = d.p1; $('p2t').textContent = d.p2;
        $('c-bars').innerHTML = d.bars.map(function (b) { return '<div class="c-bar-row"><div><span>' + esc(b[0]) + '</span><span>' + b[1] + '%</span></div><div class="c-bar"><i style="width:' + b[1] + '%"></i></div></div>'; }).join('');
        $('c-feed').innerHTML = d.feed.map(function (f) { return '<li><code>' + esc(f[0]) + '</code><span>' + esc(f[1]) + '</span><span class="c-st c-st-' + f[2] + '">' + esc(f[3]) + '</span></li>'; }).join('');
        $('t-title').textContent = d.toast[0]; $('t-id').textContent = d.toast[1]; $('t-body').textContent = d.toast[2]; $('t-btn').textContent = d.toast[3];
        var t = $('c-toast'); t.classList.remove('is-in'); void t.offsetWidth;
        clearTimeout(toastTimer); toastTimer = setTimeout(function () { t.classList.add('is-in'); }, 600);
    }
    var tabs = document.querySelectorAll('.c-tab');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) { t.setAttribute('aria-selected', t === tab ? 'true' : 'false'); });
            render(tab.getAttribute('data-ind'));
        });
    });
    toastTimer = setTimeout(function () { $('c-toast').classList.add('is-in'); }, 1400);

    // ---- Capability tabs ----
    var capTabs = document.querySelectorAll('.c-captab');
    capTabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            capTabs.forEach(function (t) {
                var on = t === tab;
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
            });
        });
    });

    // ---- Admin cost calculator ----
    var p = $('r-people'), h = $('r-hours'), r = $('r-rate');
    var fmt = function (n) { return '£' + Math.round(n).toLocaleString('en-GB'); };
    function calc() {
        $('o-people').textContent = p.value; $('o-hours').textContent = h.value; $('o-rate').textContent = '£' + r.value;
        var total = p.value * h.value * r.value * 52;
        $('o-total').textContent = fmt(total);
        $('o-save').textContent = fmt(total / 2) + ' saved';
    }
    [p, h, r].forEach(function (el) { el.addEventListener('input', calc); });
    calc();
})();
</script>
@endpush
