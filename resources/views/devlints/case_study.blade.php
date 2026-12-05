@extends('layouts.site_c')
@section('title', $caseStudy->title . ' | Case Study | Devlints')
@section('meta_description', \Illuminate\Support\Str::limit(strip_tags($caseStudy->short_description ?? ''), 155))
@section('og_type', 'article')
@section('crumb', $caseStudy->title)
@push('structured_data')
<script type="application/ld+json">{!! json_encode(array_filter(['@context' => 'https://schema.org', '@type' => 'Article', 'headline' => $caseStudy->title, 'description' => \Illuminate\Support\Str::limit(strip_tags($caseStudy->short_description ?? ''), 155) ?: null, 'datePublished' => optional($caseStudy->created_at)->toAtomString(), 'dateModified' => optional($caseStudy->updated_at)->toAtomString(), 'author' => ['@type' => 'Organization', 'name' => 'Devlints', 'url' => url('/')], 'publisher' => ['@id' => rtrim(url('/'), '/') . '/#organization'], 'mainEntityOfPage' => url()->current()]), JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush

@section('content')

<section class="c-page-hero" style="padding-bottom:clamp(32px,4vw,48px)">
    <div class="c-wrap" style="max-width:860px">
        <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('work') }}">Work</a></p>
        <h1 class="c-h1" style="font-size:clamp(34px,4.4vw,54px)">{{ $caseStudy->title }}</h1>
        @if($caseStudy->short_description)
            <p class="c-lead">{{ $caseStudy->short_description }}</p>
        @endif
    </div>
</section>

<section class="c-sec" style="padding-top:0">
    <div class="c-wrap" style="max-width:860px">
        @if($caseStudy->featured_image)
            <img src="{{ asset('storage/' . $caseStudy->featured_image) }}" alt="{{ $caseStudy->title }}" style="width:100%;height:auto;border-radius:16px;border:1px solid var(--c-line);margin-bottom:40px">
        @endif
        <article class="c-prose" style="max-width:none">
            {!! $caseStudy->content !!}
        </article>
    </div>
</section>

@include('partials.c_lead', ['leadTitle' => 'Want results like this for your business?'])

@endsection
