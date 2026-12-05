@extends('layouts.site')
@section('title', 'Devlints | Get Paid the Day the Job Is Done')
@section('meta_description', 'Operations software, workflow automation and AI document processing for field service, logistics and commerce businesses.')
@section('robots', 'noindex, nofollow')
@section('body_class', 'theme-b')

@push('styles')
    <link href="https://fonts.googleapis.com/css2?family=Schibsted+Grotesk:wght@400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('static/css/site-b.css') }}?v=1">
@endpush

@section('content')

    {{-- Hero: quote-to-cash track is the signature element --}}
    <section class="b-hero">
        <div class="s-wrap">
            <div class="b-hero-top">
                <h1 class="s-display">Get paid the day the job is done.</h1>
                <div>
                    <p class="s-lead">We build the systems that take a job from enquiry to invoice without anyone re-typing it. For field service, logistics and commerce businesses.</p>
                    <div class="s-hero-actions">
                        <a class="s-btn s-btn-primary" href="{{ route('contact_us') }}">Book a 20-minute review</a>
                        <a class="s-btn s-btn-ghost" href="{{ route('work') }}">See our work</a>
                    </div>
                </div>
            </div>

            <figure class="b-track" id="b-track" aria-label="Example: one tree-care job, from enquiry to payment, before and after">
                <div class="b-track-head">
                    <p>One tree-care job, from enquiry to paid</p>
                    <span>An illustrative example</span>
                </div>

                <div class="b-row is-before">
                    <div class="b-row-label">Today<small>Spreadsheets and WhatsApp</small></div>
                    <div class="b-line">
                        <div class="b-stop"><b>Enquiry</b><span>Mon</span></div>
                        <div class="b-stop"><b>Quote sent</b><span>Wed</span><br><em>Priced by hand</em></div>
                        <div class="b-stop"><b>Scheduled</b><span>Fri</span></div>
                        <div class="b-stop"><b>Job done</b><span>Tue</span><br><em>Paperwork lost</em></div>
                        <div class="b-stop"><b>Invoiced</b><span>Next Fri</span><br><em>Re-typed</em></div>
                        <div class="b-stop"><b>Paid</b><span>+30 days</span></div>
                    </div>
                    <div class="b-row-total">6 weeks<small>enquiry to cash</small></div>
                </div>

                <div class="b-row is-after">
                    <div class="b-row-label">With your own system<small>One flow, no re-typing</small></div>
                    <div class="b-line">
                        <span class="b-runner" aria-hidden="true"></span>
                        <div class="b-stop"><b>Enquiry</b><span>Mon 09:10</span></div>
                        <div class="b-stop"><b>Quote sent</b><span>Mon 09:40</span><br><em>From rate card</em></div>
                        <div class="b-stop"><b>Scheduled</b><span>Accepted, booked</span></div>
                        <div class="b-stop"><b>Job done</b><span>Thu</span><br><em>Signed on site</em></div>
                        <div class="b-stop"><b>Invoiced</b><span>Thu, automatic</span></div>
                        <div class="b-stop"><b>Paid</b><span>Card link</span></div>
                    </div>
                    <div class="b-row-total">Same week<small>enquiry to cash</small></div>
                </div>
            </figure>
        </div>
    </section>

    {{-- Niches --}}
    <section class="s-section">
        <div class="s-wrap">
            <div class="s-section-head">
                <h2 class="s-h2">Built for businesses with crews, vehicles or stock.</h2>
            </div>
            <div class="b-niches">
                <a class="b-niche" href="{{ route('industry', 'field-service') }}">
                    <h3>Field service and trades</h3>
                    <p>Tree care, landscaping, facilities and cleaning.</p>
                    <span>Field service software</span>
                </a>
                <a class="b-niche" href="{{ route('industry', 'logistics') }}">
                    <h3>Logistics and fleet</h3>
                    <p>Transport, limousine and delivery operators.</p>
                    <span>Fleet and dispatch software</span>
                </a>
                <a class="b-niche" href="{{ route('industry', 'commerce') }}">
                    <h3>Commerce and manufacturing</h3>
                    <p>Brands that sell online and make their own product.</p>
                    <span>Order-to-delivery software</span>
                </a>
            </div>
        </div>
    </section>

    {{-- Capabilities --}}
    <section class="s-section" style="padding-top:0">
        <div class="s-wrap b-caps">
            <div class="b-caps-title">
                <h2 class="s-h2">Three things we build.</h2>
                <p class="s-lead">Most clients start with one and add the others as they grow.</p>
                <p style="margin-top:22px"><a class="s-textlink" href="{{ route('services') }}">How each one works</a></p>
            </div>
            <div>
                <div class="b-cap">
                    <span class="b-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="4" width="18" height="16" rx="2"/><path d="M3 9h18M8 4v16"/></svg></span>
                    <div>
                        <h3>Operations platforms</h3>
                        <p>Your business's own system for jobs or orders, the people and vehicles doing the work, and the money coming in.</p>
                        <ul class="b-tags"><li>Scheduling</li><li>Quoting</li><li>Job sheets</li><li>Fleet</li><li>Customer portals</li></ul>
                    </div>
                </div>
                <div class="b-cap">
                    <span class="b-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="6" cy="6" r="3"/><circle cx="18" cy="18" r="3"/><path d="M9 6h4a4 4 0 0 1 4 4v5"/></svg></span>
                    <div>
                        <h3>Workflow automation</h3>
                        <p>Connect the tools you already pay for, and remove the copy-paste between them.</p>
                        <ul class="b-tags"><li>Xero and QuickBooks</li><li>CRM sync</li><li>Reminders</li><li>Reporting</li></ul>
                    </div>
                </div>
                <div class="b-cap">
                    <span class="b-icon" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h9l4 4v14H6z"/><path d="M9 12h7M9 16h7M9 8h3"/></svg></span>
                    <div>
                        <h3>AI document processing</h3>
                        <p>Invoices, receipts and bank statements turned into clean data, using our own extraction engine.</p>
                        <ul class="b-tags"><li>Supplier invoices</li><li>Receipts</li><li>Bank statements</li><li>Human review</li></ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Case study --}}
    <section class="b-case">
        <div class="s-wrap b-case-grid">
            <p class="b-big">4<small>years in production</small></p>
            <div>
                <h2 class="s-h2">A UK tree-care business runs its whole day on a platform we built.</h2>
                <p>Enquiries, quotes from rate cards, crew scheduling, job sheets and invoicing in one system, built and maintained by the same team since day one. Client name withheld under NDA; reference call available.</p>
                <div class="s-hero-actions">
                    <a class="s-btn s-btn-primary" href="{{ route('work.tree_care') }}">Read the case study</a>
                </div>
            </div>
        </div>
    </section>

    {{-- Process --}}
    <section class="s-section">
        <div class="s-wrap b-process">
            <div>
                <h2 class="s-h2">Start small. Pay a fixed price.</h2>
                <p class="s-lead" style="margin-top:18px">You see working software before you commit to a full build.</p>
            </div>
            <ol class="b-steps">
                <li class="b-step"><div><h3>20-minute review</h3><p>We look at how work moves through your business today.</p></div><span class="b-step-tag">Free</span></li>
                <li class="b-step"><div><h3>Operations sprint</h3><p>Two weeks. A written plan plus one working automation you keep.</p></div><span class="b-step-tag">Fixed price</span></li>
                <li class="b-step"><div><h3>Build in releases</h3><p>Working software every two weeks, demoed on a call.</p></div><span class="b-step-tag">Fortnightly</span></li>
                <li class="b-step"><div><h3>Support and improve</h3><p>A monthly retainer for fixes and new features.</p></div><span class="b-step-tag">Cancel anytime</span></li>
            </ol>
        </div>
    </section>

    {{-- Own products --}}
    @if(isset($products) && $products->count())
        <section class="s-section-tight" style="background:var(--b-mist)">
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

    {{-- Close --}}
    <section class="b-close">
        <div class="s-wrap b-close-grid">
            <div>
                <h2 class="s-h2">Tell us how your operations run today.</h2>
                <p>In 20 minutes we'll show you what to automate first and roughly what it costs. Free, and no sales deck.</p>
                <div class="s-hero-actions">
                    <a class="s-btn s-btn-primary" href="{{ route('contact_us') }}">Book a 20-minute review</a>
                </div>
            </div>
            <ul class="b-promise">
                <li>Fixed-price first step before any big commitment</li>
                <li>You own all code and data from day one</li>
                <li>Building software since 2018; our longest client has stayed four years</li>
            </ul>
        </div>
    </section>

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        var t = document.getElementById('b-track');
        if (t) t.classList.add('is-live');
    });
</script>
@endpush
