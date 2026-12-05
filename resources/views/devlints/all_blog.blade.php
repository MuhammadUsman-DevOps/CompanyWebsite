@extends('layouts.site_c')
@section('no_auto_crumbs', '1')
@section('page_type', 'CollectionPage')
@section('title', 'Blog | Devlints Insights on Web, Mobile, SaaS & AI')

@section('meta_description', 'Guides from the Devlints team on operations software, automation, AI document processing and the products we build.')

@section('meta_keywords', 'devlints blog, web development blog, mobile app development blog, saas blog, ai development blog, ecommerce development blog, ui ux blog, software testing qa blog, digital marketing blog')

@section('og_title', 'Devlints Blog')
@section('og_description', 'Insights, guides, and engineering playbooks on web, mobile, SaaS, AI, eCommerce, UI/UX, QA, and marketing.')
@section('og_image', asset('static/images/og/devlints-og.webp'))
@section('og_url', url()->current())

@section('twitter_title', 'Devlints Blog')
@section('twitter_description', 'Guides and insights on web, mobile, SaaS, AI, eCommerce, UI/UX, QA, and growth.')
@section('twitter_image', asset('static/images/og/devlints-og.webp'))

@section('canonical', url()->current())
@section('robots', 'index, follow')

@section('schema_name', 'Blog')
@section('schema_description', 'Browse all Devlints blog posts on web development, mobile apps, SaaS, AI, eCommerce, UI/UX, QA, and digital marketing.')


@push('structured_data')
    <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"Blog",
          "name":"Devlints Blog",
          "url":"{{ url()->current() }}",
  "description":"Insights and guides on web app development, mobile apps, SaaS, AI, eCommerce, UI/UX, QA, and digital growth.",
  "publisher": { "@id":"{{ url('/') }}#organization" },
  "isPartOf": { "@id":"{{ url('/') }}#website" }
}
    </script>

    <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"ItemList",
          "name":"All Blog Posts",
          "itemListOrder":"https://schema.org/ItemListOrderDescending",
          "numberOfItems": {{ isset($blogs) ? $blogs->count() : 0 }},
  "itemListElement": [
        @foreach($blogs as $index => $blog)
            {
              "@type":"ListItem",
              "position": {{ $index + 1 }},
      "url":"{{ route('blog_detail', $blog->slug) }}",
      "name": "{{ addslashes($blog->title) }}"
    }@if(!$loop->last),@endif
        @endforeach
        ]
      }
    </script>

    <script type="application/ld+json">
        {
          "@context":"https://schema.org",
          "@type":"BreadcrumbList",
          "itemListElement":[
            {"@type":"ListItem","position":1,"name":"Home","item":"{{ url('/') }}"},
    {"@type":"ListItem","position":2,"name":"Blog","item":"{{ url()->current() }}"}
  ]
}
    </script>
@endpush

@section('content')

<section class="c-page-hero">
    <div class="c-wrap">
        <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>Blog</p>
        <h1 class="c-h1">Guides and notes from our team.</h1>
        <p class="c-lead">Practical write-ups on automation, operations software and the products we build and run.</p>
    </div>
</section>

<section class="c-sec" style="padding-top:clamp(24px,4vw,40px)">
    <div class="c-wrap">
        @if(isset($products) && $products->count())
            <nav class="c-filter" aria-label="Filter posts by product">
                <a href="{{ route('all_blogs') }}" class="{{ !request('product') || request('product') === 'all' ? 'is-on' : '' }}">All posts</a>
                @foreach($products as $product)
                    <a href="{{ route('all_blogs', ['product' => $product->id]) }}" class="{{ request('product') == $product->id ? 'is-on' : '' }}">{{ $product->name }}</a>
                @endforeach
            </nav>
        @endif

        @if($blogs->count())
            <div class="c-posts">
                @foreach($blogs as $blog)
                    <a class="c-post" href="{{ route('blog_detail', $blog->slug) }}">
                        @if($blog->featured_image)
                            <img src="{{ asset('storage/' . $blog->featured_image) }}" alt="" loading="lazy">
                        @endif
                        <div>
                            @if($blog->published_at)<small>{{ $blog->published_at->format('j M Y') }}</small>@endif
                            <h3>{{ $blog->title }}</h3>
                            @if($blog->meta_description)<p>{{ \Illuminate\Support\Str::limit($blog->meta_description, 140) }}</p>@endif
                            <span class="c-link" style="margin-top:auto;padding-top:6px">Read the post</span>
                        </div>
                    </a>
                @endforeach
            </div>
        @else
            <div class="c-empty">No posts here yet. <a class="c-link" href="{{ route('all_blogs') }}">See all posts</a></div>
        @endif
    </div>
</section>

@include('partials.c_lead')

@endsection
