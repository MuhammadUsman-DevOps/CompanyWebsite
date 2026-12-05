@extends('layouts.site_c')
@section('title', 'Careers at Devlints | Open Roles')
@section('meta_description', 'Join a senior team building operations software for UK businesses and our own products. See open roles and apply.')

@section('content')

<section class="c-page-hero">
    <div class="c-wrap">
        <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>Careers</p>
        <h1 class="c-h1" style="max-width:16ch">Build software that real businesses run on.</h1>
        <p class="c-lead">We build operations software for UK clients and run our own products. You'll work on real systems with real users, not throwaway demos.</p>
        <div class="c-actions">
            <a class="c-btn c-btn-primary" href="#roles">See open roles @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
        </div>
    </div>
</section>

<section class="c-sec c-sec-alt">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">Working here</p>
            <h2 class="c-h2">What it's like on the team.</h2>
        </div>
        <div class="c-cards-4">
            <article class="c-feat"><span class="c-ico">@include('partials.c_icon', ['i' => 'layers'])</span><h3 class="c-h3">Real products</h3><p>Client platforms in daily use, plus products we own and run.</p></article>
            <article class="c-feat"><span class="c-ico">@include('partials.c_icon', ['i' => 'users'])</span><h3 class="c-h3">Senior people around you</h3><p>You'll work directly with the founder and senior engineers.</p></article>
            <article class="c-feat"><span class="c-ico">@include('partials.c_icon', ['i' => 'code'])</span><h3 class="c-h3">Modern stack</h3><p>Laravel, Django, FastAPI, React, Flutter and AI tooling.</p></article>
            <article class="c-feat"><span class="c-ico">@include('partials.c_icon', ['i' => 'chart'])</span><h3 class="c-h3">Room to grow</h3><p>Ownership of features from first ticket to production.</p></article>
        </div>
    </div>
</section>

<section class="c-sec" id="roles">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">Open roles</p>
            <h2 class="c-h2">Current openings.</h2>
        </div>
        {{-- TODO(Usman): keep this list current; remove roles once filled --}}
        <div class="c-roles">
            <div class="c-role">
                <h3>Senior Python Developer</h3>
                <span>2–3 years of experience</span>
                <a class="c-btn c-btn-ghost c-btn-sm" href="mailto:info@devlints.com?subject=Application%3A%20Senior%20Python%20Developer">Apply by email</a>
            </div>
            <div class="c-role">
                <h3>Social Media Marketing Executive</h3>
                <span>1–2 years of experience</span>
                <a class="c-btn c-btn-ghost c-btn-sm" href="mailto:info@devlints.com?subject=Application%3A%20Social%20Media%20Marketing%20Executive">Apply by email</a>
            </div>
        </div>
        <p class="c-muted" style="margin-top:24px">Don't see your role? Send your CV and a short note about what you'd like to work on to <a class="c-link" href="mailto:info@devlints.com?subject=General%20application">info@devlints.com</a>.</p>
    </div>
</section>

@endsection
