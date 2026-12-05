@extends('layouts.site_c')
@section('title', 'Book a 20-Minute Operations Review | Devlints')
@section('page_type', 'ContactPage')
@section('meta_description', 'Tell us how your operations run today. In 20 minutes we\'ll show you what to automate first and roughly what it costs.')

@section('content')

<section class="c-page-hero">
    <div class="c-wrap c-contact">
        <div>
            <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>Contact</p>
            <h1 class="c-h1">Book a 20-minute operations review.</h1>
            <p class="c-lead">Tell us a little about your business. We'll reply within one working day to set a time, and on the call we'll show you what to automate first and roughly what it costs.</p>
            <ul class="c-ways">
                <li><span class="c-ico">@include('partials.c_icon', ['i' => 'mail'])</span><span><small>Email</small><a href="mailto:info@devlints.com">info@devlints.com</a></span></li>
                <li><span class="c-ico">@include('partials.c_icon', ['i' => 'chat'])</span><span><small>WhatsApp</small><a href="https://wa.me/923070861396" target="_blank" rel="noopener">+92 307 0861396</a></span></li>
                <li><span class="c-ico">@include('partials.c_icon', ['i' => 'clock'])</span><span><small>Hours</small><b>Mon–Fri, overlapping UK working hours</b></span></li>
            </ul>
        </div>

        <div>
            @if(session('success'))
                <p class="c-success" role="status">Thanks, your message is in. We'll reply within one working day.</p>
            @endif
            @if($errors->any())
                <div class="c-errors" role="alert">Please check the form: {{ implode(' ', $errors->all()) }}</div>
            @endif
            <form class="c-form" method="POST" action="{{ url('/contact') }}">
                @csrf
                <label>First name<input name="first_name" type="text" autocomplete="given-name" value="{{ old('first_name') }}" required></label>
                <label>Last name<input name="last_name" type="text" autocomplete="family-name" value="{{ old('last_name') }}"></label>
                <label>Work email<input name="email" type="email" autocomplete="email" value="{{ old('email') }}" required></label>
                <label>Phone or WhatsApp<input name="phone" type="tel" autocomplete="tel" value="{{ old('phone') }}"></label>
                <label>Company<input name="company" type="text" autocomplete="organization" value="{{ old('company') }}"></label>
                @php($industry = old('industry', request('industry')))
                <label>Your business
                    <select name="industry">
                        <option value="">Choose one</option>
                        <option value="field-service" @selected($industry === 'field-service')>Field service or trades</option>
                        <option value="logistics" @selected($industry === 'logistics')>Logistics or fleet</option>
                        <option value="commerce" @selected($industry === 'commerce')>Commerce or manufacturing</option>
                        <option value="team" @selected($industry === 'team')>Agency or product team</option>
                        <option value="other" @selected($industry === 'other')>Something else</option>
                    </select>
                </label>
                <label class="full">What's taking the most time right now?<textarea name="message" required placeholder="Quotes are priced by hand and invoices go out a week late.">{{ old('message') }}</textarea></label>
                <button class="full" type="submit">Send and book a review</button>
                <small class="full">We reply within one working day. NDA on request.</small>
            </form>
        </div>
    </div>
</section>

<section class="c-sec" style="padding-top:clamp(24px,4vw,48px)">
    <div class="c-wrap">
        <div class="c-head">
            <p class="c-kicker">What happens next</p>
            <h2 class="c-h2">Three steps, no pressure.</h2>
        </div>
        <ol class="c-roll">
            <li><div class="c-roll-top"><span>01</span><span>Within a day</span></div><h3 class="c-h3">We reply</h3><p>A short email to set a time for the call that suits you.</p></li>
            <li><div class="c-roll-top"><span>02</span><span>20 minutes</span></div><h3 class="c-h3">Review call</h3><p>You walk us through how work moves today. We ask questions.</p></li>
            <li><div class="c-roll-top"><span>03</span><span>Within 2 days</span></div><h3 class="c-h3">Written summary</h3><p>What we'd automate first, why, and a rough cost. Yours to keep.</p></li>
            <li><div class="c-roll-top"><span>04</span><span>Your call</span></div><h3 class="c-h3">Decide</h3><p>Start a fixed-price sprint, or don't. No chasing either way.</p></li>
        </ol>
    </div>
</section>

@endsection
