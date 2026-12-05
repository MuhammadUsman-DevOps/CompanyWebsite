@extends('layouts.site_c')
{{-- =========================
   Blog Detail SEO (Devlints)
   ========================= --}}

@php
    // ---- Core values / fallbacks ----
    $title = trim($blog->meta_title ?? $blog->title ?? 'Devlints Blog');

    $description = trim(
        $blog->meta_description
        ?? $blog->excerpt
        ?? 'Read Devlints insights on web development, mobile apps, SaaS, AI, eCommerce, UI/UX, QA, and digital growth.'
    );

    $keywords = trim($blog->keywords ?? '');

    $canonical = $blog->canonical_url ?? url()->current();

    $featuredImage = $blog->og_image
        ?? ($blog->featured_image ? asset('storage/' . $blog->featured_image) : asset('static/images/og/devlints-og.webp'));

    // Dates
    $publishedAt = optional($blog->published_at ?? $blog->created_at)->toIso8601String();
    $updatedAt   = optional($blog->updated_at ?? $blog->published_at ?? $blog->created_at)->toIso8601String();

    // Author
    $authorName = $blog->author_name ?? 'Devlints Team';

    // Topic/section (optional fields)
    $section = $blog->topic ?? $blog->category ?? 'Technology';

    // Tags (optional: if stored as comma string)
    $tags = [];
    if (!empty($keywords)) {
        $tags = array_values(array_filter(array_map('trim', explode(',', $keywords))));
    }

    // Robots flags (optional)
    $noindex = (bool)($blog->noindex ?? false);
    $nofollow = (bool)($blog->nofollow ?? false);

    // Word count (optional)
    $rawText = preg_replace('/\s+/u', ' ', trim(strip_tags(html_entity_decode($blog->content ?? ''))));
    $wordCount = $rawText ? str_word_count($rawText) : null;

    // Optional custom schema JSON field
    $customSchema = [];
    if (!empty($blog->schema_markup)) {
        try {
            $customSchema = json_decode($blog->schema_markup, true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            $customSchema = [];
        }
    }

    $orgId = url('/') . '#organization';
    $siteId = url('/') . '#website';
@endphp

{{-- Basic SEO --}}
@section('no_auto_crumbs', '1')
@section('title', $title)
@section('meta_description', $description)
@section('meta_keywords', $keywords)

{{-- Canonical + Robots --}}
@section('canonical', $canonical)
@section('robots', ($noindex ? 'noindex' : 'index') . ', ' . ($nofollow ? 'nofollow' : 'follow'))

{{-- Open Graph --}}
@section('og_title', $blog->og_title ?? $title)
@section('og_description', $blog->og_description ?? $description)
@section('og_image', $featuredImage)
@section('og_url', $canonical)

{{-- Twitter --}}
@section('twitter_title', $blog->twitter_title ?? $title)
@section('twitter_description', $blog->twitter_description ?? $description)
@section('twitter_image', $blog->twitter_image ?? $featuredImage)

<meta name="author" content="@yield('meta_author', 'Devlints Team')">
<meta property="og:type" content="@yield('og_type','article')">

@section('meta_author', $authorName)
@section('og_type', 'article')

{{-- JSON-LD Structured Data --}}
@section('structured_data')
    @php
        $blogPosting = [
            "@context" => "https://schema.org",
            "@type" => "BlogPosting",
            "mainEntityOfPage" => [
                "@type" => "WebPage",
                "@id" => $canonical,
            ],
            "headline" => $title,
            "description" => $description,
            "image" => [$featuredImage],
            "author" => [
                "@type" => "Person",
                "name" => $authorName,
            ],
            "publisher" => [
                "@id" => $orgId, // expects Organization schema globally in master
            ],
            "isPartOf" => [
                "@id" => $siteId, // expects WebSite schema globally in master
            ],
            "datePublished" => $publishedAt,
            "dateModified" => $updatedAt,
            "articleSection" => $section,
        ];

        if (!empty($tags)) {
            $blogPosting["keywords"] = implode(", ", $tags); // schema expects string
        }
        if (!empty($wordCount)) {
            $blogPosting["wordCount"] = $wordCount;
        }

        // Merge custom schema if provided (custom keys override base)
        if (!empty($customSchema) && is_array($customSchema)) {
            $blogPosting = array_merge($blogPosting, $customSchema);
        }

        // FAQPage schema (recommended as separate node)
        $faqSchema = null;
        if (!empty($blog->faqs) && is_array($blog->faqs)) {
            $entities = [];
            foreach ($blog->faqs as $faq) {
                $q = trim($faq['question'] ?? '');
                $a = trim($faq['answer'] ?? '');
                if ($q && $a) {
                    $entities[] = [
                        "@type" => "Question",
                        "name" => $q,
                        "acceptedAnswer" => [
                            "@type" => "Answer",
                            "text" => $a
                        ]
                    ];
                }
            }

            if (count($entities)) {
                $faqSchema = [
                    "@context" => "https://schema.org",
                    "@type" => "FAQPage",
                    "mainEntity" => $entities,
                    "isPartOf" => [
                        "@type" => "WebPage",
                        "@id" => $canonical
                    ]
                ];
            }
        }

        $breadcrumbs = [
            "@context" => "https://schema.org",
            "@type" => "BreadcrumbList",
            "itemListElement" => [
                [
                    "@type" => "ListItem",
                    "position" => 1,
                    "name" => "Home",
                    "item" => url('/')
                ],
                [
                    "@type" => "ListItem",
                    "position" => 2,
                    "name" => "Blog",
                    "item" => url('/all-blogs')
                ],
                [
                    "@type" => "ListItem",
                    "position" => 3,
                    "name" => $title,
                    "item" => $canonical
                ],
            ],
        ];

        $graph = [$blogPosting, $breadcrumbs];
        if ($faqSchema) $graph[] = $faqSchema;
    @endphp

    <script type="application/ld+json">
        @json($graph, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_PRETTY_PRINT)
    </script>
@endsection

@section('content')

<section class="c-page-hero" style="padding-bottom:clamp(32px,4vw,48px)">
    <div class="c-wrap" style="max-width:860px">
        <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span><a href="{{ route('all_blogs') }}">Blog</a></p>
        <h1 class="c-h1" style="font-size:clamp(34px,4.4vw,54px)">{{ $blog->title }}</h1>
        <p class="c-lead" style="font-size:15px;margin-top:18px">
            {{ $authorName }}@if($blog->published_at) &nbsp;·&nbsp; {{ $blog->published_at->format('j F Y') }}@endif &nbsp;·&nbsp; {{ max(1, (int) ceil(str_word_count($rawText ?? '') / 220)) }} min read
        </p>
    </div>
</section>

<section class="c-sec" style="padding-top:0">
    <div class="c-wrap" style="max-width:860px">
        @if($blog->featured_image)
            <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="{{ $blog->title }}" style="width:100%;height:auto;border-radius:16px;border:1px solid var(--c-line);margin-bottom:40px">
        @endif
        <article class="c-prose" style="max-width:none">
            {!! $blog->content !!}
        </article>
    </div>
</section>

@if(!empty($blog->faqs) && is_array($blog->faqs) && count($blog->faqs))
    <section class="c-sec c-sec-alt">
        <div class="c-wrap" style="max-width:860px">
            <h2 class="c-h2" style="margin-bottom:24px">Frequently asked questions</h2>
            <div class="c-faq">
                @foreach($blog->faqs as $faq)
                    <details @if($loop->first) open @endif>
                        <summary>{{ $faq['question'] ?? '' }}</summary>
                        <p>{{ $faq['answer'] ?? '' }}</p>
                    </details>
                @endforeach
            </div>
        </div>
    </section>
@endif

@include('partials.c_lead')

@endsection
