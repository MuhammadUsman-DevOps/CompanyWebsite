@extends('layouts.site_c')
@section('title', 'Case Study: UK Tree-Care Operations Platform | Devlints')
@section('meta_description', 'How we built and run the operations platform of a UK arborist business: quoting, crew scheduling, job sheets and invoicing in one system, for four years.')
@section('crumb', 'UK tree-care platform')
@section('page_type', 'WebPage')
@section('og_type', 'article')
@push('structured_data')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => 'Four years running a tree-care business from one platform', 'description' => 'How Devlints built and runs the operations platform of a UK arborist business: quoting, crew scheduling, job sheets and invoicing in one system.', 'image' => asset('static/images/og/devlints-og.png'), 'author' => ['@type' => 'Organization', 'name' => 'Devlints', 'url' => url('/')], 'publisher' => ['@id' => rtrim(url('/'), '/') . '/#organization'], 'mainEntityOfPage' => url()->current(), 'about' => 'Field service operations software for a UK tree-care business'], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

<section class="c-page-hero">
    <div class="c-wrap c-article">
        <div>
            <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('work') }}">Work</a><span>/</span>UK tree-care operator</p>
            <h1 class="c-h1" style="max-width:17ch">Four years running a tree-care business from one platform.</h1>
            <p class="c-lead">A growing UK arborist business replaced spreadsheets, paper job sheets and phone-based scheduling with a single operations platform we built and still run.</p>
        </div>
        <aside class="c-side">
            <dl>
                <dt>CLIENT</dt><dd>UK arborist business (name withheld under NDA)</dd>
                <dt>INDUSTRY</dt><dd>Field service: tree care</dd>
                <dt>RELATIONSHIP</dt><dd>4 years and ongoing</dd>
                <dt>BUILT WITH</dt><dd>Django and AWS</dd>
                <dt>REFERENCE</dt><dd>Call available on request</dd>
            </dl>
            <a class="c-btn c-btn-primary" href="#book">Book a 20-min review</a>
        </aside>
    </div>
</section>

{{-- TODO(Usman): add real numbers (jobs/month, crews, staff, time saved) and a client quote once approved --}}
<section class="c-sec" style="padding-top:clamp(40px,5vw,64px)">
    <div class="c-wrap">
        <div class="c-compare">
            <div class="is-before">
                <h3 class="c-h3">Before</h3>
                <ul>
                    <li>@include('partials.c_icon', ['i' => 'spark'])Enquiries by phone and email, logged in a spreadsheet</li>
                    <li>@include('partials.c_icon', ['i' => 'spark'])Quotes priced by hand from a rate sheet</li>
                    <li>@include('partials.c_icon', ['i' => 'spark'])Crews briefed by text message</li>
                    <li>@include('partials.c_icon', ['i' => 'spark'])Paper job sheets returned days later, if at all</li>
                    <li>@include('partials.c_icon', ['i' => 'spark'])Invoices waiting on all of the above</li>
                </ul>
            </div>
            <div class="is-after">
                <h3 class="c-h3">After</h3>
                <ul>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Every enquiry logged in one place</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Quotes priced from rate cards and sent as branded PDFs</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])One schedule the office and the crews both see</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])Notes, photos and risk assessments captured on site</li>
                    <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])A completed job moves straight to invoice</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<section class="c-sec" style="padding-top:0">
    <div class="c-wrap c-article">
        <article class="c-prose">
            <h2>The situation</h2>
            <p>The business had grown past what spreadsheets could handle. Enquiries came in by phone and email. Quotes were priced by hand from a rate sheet. Crews received job details by text, and completed paperwork came back days later, if at all. Invoicing waited on all of it.</p>

            <h2>What we built</h2>
            <ul>
                <li><strong>Enquiry and quoting:</strong> every enquiry logged in one place, with quotes priced from the company's own rate cards and sent as branded PDFs.</li>
                <li><strong>Crew scheduling:</strong> jobs assigned to crews and equipment on one schedule the office and the field both see.</li>
                <li><strong>Job sheets:</strong> site notes, photos and risk assessments captured on site and attached to the job.</li>
                <li><strong>Invoicing:</strong> a completed job moves straight to invoice, with no re-typing.</li>
                <li><strong>Reporting:</strong> a live view of work booked, completed and outstanding.</li>
            </ul>

            <figure class="c-visual">@include('partials.c_mock_schedule')</figure>

            <h2>How we worked</h2>
            <p>We started with the most painful part of the workflow, quoting, and released working software in short cycles. Four years on, the same team maintains the platform and ships improvements as the business changes.</p>

            <h2>The result</h2>
            <p>The business runs its day from one system instead of five. Quotes go out faster, crews have what they need on site, and invoices follow finished jobs without delay.</p>
        </article>
        <aside class="c-side">
            <h3 class="c-h3">Running a field service business on spreadsheets?</h3>
            <p class="c-muted" style="margin-top:8px;font-size:15px">We'll show you what to automate first in a free 20-minute call.</p>
            <a class="c-btn c-btn-primary" href="#book">Book a 20-min review</a>
            <a class="c-link" style="margin-top:16px" href="{{ route('industry', 'field-service') }}">Field service software @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
        </aside>
    </div>
</section>

@include('partials.c_lead', ['leadTitle' => 'Running a field service business on spreadsheets?', 'industry' => 'field-service'])

@endsection
