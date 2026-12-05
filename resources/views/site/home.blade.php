@extends('layouts.site')
@section('title', 'Devlints | Operations Software for Service & Logistics Businesses')
@section('meta_description', 'We build job management platforms, workflow automation and AI document processing for field service, logistics and commerce businesses. One of our platforms has run a UK operator for 4 years.')

@section('content')

    {{-- Hero: the dispatch board is the signature element --}}
    <section class="s-hero">
        <div class="s-wrap s-hero-grid">
            <div>
                <h1 class="s-display">Software that runs your operations.</h1>
                <p class="s-lead">We build job management platforms, workflow automation and AI document processing for field service, logistics and commerce businesses. One of our platforms has run a UK operator's daily work for four years.</p>
                <div class="s-hero-actions">
                    <a class="s-btn s-btn-primary" href="{{ route('contact_us') }}">Book a 20-minute review</a>
                    <a class="s-btn s-btn-ghost" href="{{ route('work') }}">See our work</a>
                </div>
                <ul class="s-trust">
                    <li>Fixed-price first step</li>
                    <li>You own the code</li>
                    <li>4+ hours daily overlap with UK time</li>
                </ul>
            </div>

            <div class="s-board" id="s-board" role="img" aria-label="Example job board showing jobs moving from enquiry to quoted, scheduled and invoiced">
                <div class="s-board-top">
                    <span class="s-board-title">Jobs this week</span>
                    <span class="s-board-date">Mon 7 – Fri 11</span>
                </div>
                <div class="s-board-cols" aria-hidden="true">
                    <div class="s-col">
                        <div class="s-col-name"><span>Enquiry</span><span>4</span></div>
                        <div class="s-job is-urgent"><b>Storm damage</b><span>Guildford, today</span></div>
                        <div class="s-job"><b>Hedge reduction</b><span>Woking</span></div>
                        <div class="s-job"><b>Site survey</b><span>Reading</span></div>
                    </div>
                    <div class="s-col">
                        <div class="s-col-name"><span>Quoted</span><span>3</span></div>
                        <div class="s-job is-moving"><b>Crown lift</b><span>£1,240 · accepted</span></div>
                        <div class="s-job"><b>Stump grinding</b><span>£380 · sent</span></div>
                        <div class="s-job"><b>Fell and clear</b><span>£2,900 · sent</span></div>
                    </div>
                    <div class="s-col">
                        <div class="s-col-name"><span>Scheduled</span><span>5</span></div>
                        <div class="s-job is-slot" style="visibility:hidden"><b>&nbsp;</b><span>&nbsp;</span></div>
                        <div class="s-job is-crew"><b>Ash dieback</b><span>Crew A, Tue 08:00</span></div>
                        <div class="s-job is-crew"><b>Grounds care</b><span>Crew B, Wed 07:30</span></div>
                    </div>
                    <div class="s-col">
                        <div class="s-col-name"><span>Invoiced</span><span>6</span></div>
                        <div class="s-job is-paid"><b>Conifer removal</b><span>£1,650 · paid</span></div>
                        <div class="s-job is-paid"><b>Tree survey</b><span>£450 · paid</span></div>
                        <div class="s-job"><b>Pruning contract</b><span>£820 · due</span></div>
                    </div>
                </div>
                <div class="s-board-foot">
                    <span>Quote to invoice: <b>one system</b></span>
                    <span>Re-typing: <b>none</b></span>
                </div>
            </div>
        </div>
    </section>

    {{-- Problems --}}
    <section class="s-section-tight s-section-white">
        <div class="s-wrap">
            <div class="s-problems">
                <div class="s-problem">
                    <h2 class="s-h3">Spreadsheets and WhatsApp run the business.</h2>
                    <p>Jobs, quotes and schedules live in five places and one person's head.</p>
                </div>
                <div class="s-problem">
                    <h2 class="s-h3">Off-the-shelf tools almost fit.</h2>
                    <p>You pay for three subscriptions and still do the hard part by hand.</p>
                </div>
                <div class="s-problem">
                    <h2 class="s-h3">Paperwork eats the day.</h2>
                    <p>Invoices, delivery notes and statements typed in manually, every week.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- What we build --}}
    <section class="s-section" id="services">
        <div class="s-wrap">
            <div class="s-section-head">
                <h2 class="s-h2">What we build</h2>
                <p class="s-lead">Three kinds of work, all aimed at the same thing: fewer manual steps between a customer asking and you getting paid.</p>
            </div>
            <div class="s-caps">
                <div class="s-cap">
                    <h3 class="s-h3">Operations platforms</h3>
                    <p>Your business's own system, built around how you already work.</p>
                    <ul>
                        <li>Job and crew scheduling</li>
                        <li>Quoting from your rate cards</li>
                        <li>Fleet and route management</li>
                        <li>Customer portals</li>
                    </ul>
                </div>
                <div class="s-cap">
                    <h3 class="s-h3">Workflow automation</h3>
                    <p>Connect the tools you already pay for and remove the copy-paste between them.</p>
                    <ul>
                        <li>Job completion to invoice</li>
                        <li>CRM, accounting and email in sync</li>
                        <li>Automatic reminders and follow-ups</li>
                        <li>Reporting without spreadsheets</li>
                    </ul>
                </div>
                <div class="s-cap">
                    <h3 class="s-h3">AI document processing</h3>
                    <p>Invoices, receipts and bank statements turned into clean data in seconds, using our own extraction engine.</p>
                    <ul>
                        <li>Supplier invoices into your accounts</li>
                        <li>Delivery notes and job sheets</li>
                        <li>Bank statement reconciliation</li>
                        <li>Checks a person reviews, not guesses</li>
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Industries --}}
    <section class="s-section s-section-white">
        <div class="s-wrap">
            <div class="s-section-head">
                <h2 class="s-h2">Who we build for</h2>
                <p class="s-lead">We focus on businesses with crews, vehicles or stock to manage. Their problems repeat, so we've solved most of them before.</p>
            </div>
            <ul class="s-industries">
                <li class="s-industry">
                    <a href="{{ route('industry', 'field-service') }}">
                        <h3>Field service and trades</h3>
                        <p>Tree care, landscaping, facilities and cleaning businesses running jobs, crews and quotes.</p>
                        <span class="s-industry-go" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 10h13M11 4l6 6-6 6"/></svg></span>
                    </a>
                </li>
                <li class="s-industry">
                    <a href="{{ route('industry', 'logistics') }}">
                        <h3>Logistics and fleet</h3>
                        <p>Transport, limousine and delivery operators managing drivers, vehicles, bookings and payments.</p>
                        <span class="s-industry-go" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 10h13M11 4l6 6-6 6"/></svg></span>
                    </a>
                </li>
                <li class="s-industry">
                    <a href="{{ route('industry', 'commerce') }}">
                        <h3>Commerce and manufacturing</h3>
                        <p>Brands that sell online and make their own product, connecting orders, production and delivery.</p>
                        <span class="s-industry-go" aria-hidden="true"><svg viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M3 10h13M11 4l6 6-6 6"/></svg></span>
                    </a>
                </li>
            </ul>
        </div>
    </section>

    {{-- Featured case study --}}
    <section class="s-section s-section-ink s-on-dark">
        <div class="s-wrap s-case">
            <div>
                <p class="s-case-label">Case study: UK tree-care operator</p>
                <h2 class="s-h2">From spreadsheets and paper to one platform, running for four years.</h2>
                <p>A growing arborist business was managing jobs, crews, quotes and risk assessments across spreadsheets, paper and phone calls. We built its operations platform and have run and improved it ever since: enquiry to quote to scheduled crew to invoice, in one system.</p>
                <div class="s-hero-actions">
                    <a class="s-btn s-btn-primary" href="{{ route('work.tree_care') }}">Read the case study</a>
                </div>
            </div>
            {{-- TODO(Usman): replace with real figures once confirmed: jobs per month, crews, measurable result --}}
            <ul class="s-facts">
                <li><b>4 years</b><span>in daily production, same team throughout</span></li>
                <li><b>1 system</b><span>enquiry, quoting, scheduling, job sheets and invoicing</span></li>
                <li><b>Django + AWS</b><span>maintained and extended release by release</span></li>
            </ul>
        </div>
    </section>

    {{-- How we work (a real sequence) --}}
    <section class="s-section">
        <div class="s-wrap">
            <div class="s-section-head">
                <h2 class="s-h2">How we work</h2>
                <p class="s-lead">Start small and fixed-price. You see working software before you commit to a full build.</p>
            </div>
            <ol class="s-steps">
                <li class="s-step">
                    <h3>20-minute review</h3>
                    <p>We look at how work moves through your business today.</p>
                    <span class="s-price">Free</span>
                </li>
                <li class="s-step">
                    <h3>Operations sprint</h3>
                    <p>Two weeks. A written plan plus one working automation you keep.</p>
                    <span class="s-price">Fixed price</span>
                </li>
                <li class="s-step">
                    <h3>Build in releases</h3>
                    <p>Working software every two weeks, demoed on a call.</p>
                </li>
                <li class="s-step">
                    <h3>Support and improve</h3>
                    <p>A monthly retainer for fixes and new features. Cancel anytime.</p>
                </li>
            </ol>
        </div>
    </section>

    {{-- Proof we ship: own products --}}
    @if(isset($products) && $products->count())
        <section class="s-section-tight s-section-white">
            <div class="s-wrap">
                <div class="s-section-head" style="margin-bottom:28px">
                    <h2 class="s-h3" style="font-size:26px">We run our own software too.</h2>
                    <p class="s-small" style="margin-top:8px">Built, launched and maintained by the same team that would build yours.</p>
                </div>
                <div class="s-products">
                    @foreach($products->take(8) as $product)
                        <a class="s-product" href="{{ $product->website_url }}" target="_blank" rel="noopener">
                            @if($product->logo)<img src="{{ asset('storage/' . $product->logo) }}" alt="" loading="lazy">@endif
                            <span><b>{{ $product->name }}</b><span>{{ $product->tagline }}</span></span>
                        </a>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- About strip --}}
    <section class="s-section">
        <div class="s-wrap s-about">
            <div>
                <h2 class="s-h2">A senior team, not a call centre.</h2>
            </div>
            <div>
                <p class="s-lead">Devlints has been building software since 2018. We're a team of about eight engineers.</p>
                <p class="s-lead">Our longest client has been with us for four years. Most of our work comes from referrals.</p>
                <p style="margin-top:24px"><a class="s-textlink" href="{{ route('about_us') }}">Meet the team</a></p>
            </div>
        </div>
    </section>

    @include('partials.site_cta')

@endsection

@push('scripts')
<script>
    // One orchestrated moment: an accepted quote slides into Scheduled.
    document.addEventListener('DOMContentLoaded', function () {
        var b = document.getElementById('s-board');
        if (b) b.classList.add('is-live');
    });
</script>
@endpush
