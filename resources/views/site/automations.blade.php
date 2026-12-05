@extends('layouts.site_c')
@section('title', 'Example Automations by Industry | Devlints')
@section('page_type', 'CollectionPage')
@section('meta_description', 'Real examples of the automations we build for field service, logistics, commerce, property, professional services and restaurant businesses.')

@php($autoSets = config('automations', []))
@php($wfSets = config('workflows', []))

@section('content')

<section class="c-page-hero">
    <div class="c-wrap">
        <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('services') }}">What we build</a><span>/</span>Automations</p>
        <h1 class="c-h1" style="max-width:17ch">Workflows that remove a manual step every week.</h1>
        <p class="c-lead">Examples of what we build, by industry. Each starts with something that already happens in your business, like a form submitted, a job finished or an invoice received, and does the follow-up work for you.</p>
        <nav class="c-jump" aria-label="Jump to industry">
            @foreach($autoSets as $key => $set)
                <a href="#{{ $key }}">{{ $set['name'] }}</a>
            @endforeach
        </nav>
    </div>
</section>

<section class="c-sec" style="padding-top:clamp(24px,4vw,48px)">
    <div class="c-wrap">
        @foreach($autoSets as $key => $set)
            <div class="c-auto-group" id="{{ $key }}" style="scroll-margin-top:96px">
                <div class="c-auto-group-head">
                    <h2>{{ $set['name'] }}</h2>
                    @if(!empty($set['page']))
                        <a class="c-link" href="{{ route('industry', $set['page']) }}">{{ $set['name'] }} software @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
                    @endif
                </div>
                @if(isset($wfSets[$key]))
                    <p class="c-lead" style="margin:-6px 0 18px">{{ $wfSets[$key]['summary'] }}</p>
                    @include('partials.c_workflow', ['wf' => $wfSets[$key], 'wfKey' => 'all-' . $key])
                @endif
                <div class="c-autos" style="margin-top:18px">
                    @foreach($set['items'] as $a)
                        @include('partials.c_auto_card', ['a' => $a])
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

<section class="c-sec c-band c-dark">
    <div class="c-wrap c-case">
        <div>
            <p class="c-kicker">How we build them</p>
            <h2 class="c-h2">Your first automation, live in two weeks.</h2>
            <p class="c-lead" style="margin-top:16px">We start with a fixed-price sprint: map how work moves through your business, pick the automation with the fastest payback, and build it. You keep it whether or not you go further.</p>
            <div class="c-actions"><a class="c-btn c-btn-primary" href="#book">Book a 20-min review @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a></div>
        </div>
        <div class="c-case-vis">
            @include('partials.c_mock_recipe')
        </div>
    </div>
</section>

@include('partials.c_lead', ['leadTitle' => "Don't see your process here?", 'leadText' => "Tell us the step your team repeats most often. We'll tell you whether it can be automated and roughly what it costs."])

@endsection
