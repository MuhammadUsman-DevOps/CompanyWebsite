<!DOCTYPE html>
<html lang="en-GB" data-theme="light" data-legacy>

<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>

    <link rel="icon" href="{{ asset('static/images/favicons/favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('static/images/favicons/favicon-16x16.png') }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('static/images/favicons/favicon-32x32.png') }}">

    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('static/images/favicons/apple-touch-icon.png') }}">

    <link rel="icon" type="image/png" sizes="192x192" href="{{ asset('static/images/favicons/android-chrome-192x192.png') }}">
    <link rel="icon" type="image/png" sizes="512x512" href="{{ asset('static/images/favicons/android-chrome-512x512.png') }}">

    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#ffffff">

    {{-- Title --}}
    <title>@yield('title', 'Devlints – Delivering Custom Software with Agile Processes')</title>

    {{-- Basic SEO --}}
    <meta name="description"
          content="@yield('meta_description', 'Devlints builds scalable web apps, mobile apps, and SaaS platforms. We believe in fast delivery, clean architecture, and reliable long-term support.')">
    <meta name="keywords"
          content="@yield('meta_keywords', 'web app development, mobile app development, saas development, full stack development, custom software development, devlints')">

    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="robots" content="@yield('robots', 'index, follow')">

    {{-- Open Graph --}}
    <meta property="og:type" content="website">
    <meta property="og:title" content="@yield('og_title', 'Devlints – Custom Software, Web Apps, Mobile Apps & SaaS')">
    <meta property="og:description"
          content="@yield('og_description', 'We build modern web apps, mobile apps, and SaaS products for US/UK/EU clients with secure, scalable architecture.')">
    <meta property="og:image" content="@yield('og_image', asset('static/images/og/devlints-og.webp'))">
    <meta property="og:url" content="@yield('og_url', url()->current())">

    {{-- Twitter --}}
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', 'Devlints – Web Apps, Mobile Apps & SaaS Development')">
    <meta name="twitter:description"
          content="@yield('twitter_description', 'Build secure, scalable software with Devlints — web apps, mobile apps, and SaaS platforms.')">
    <meta name="twitter:image" content="@yield('twitter_image', asset('static/images/og/devlints-og.webp'))">
    <meta property="og:type" content="@yield('og_type','website')">
    <meta name="author" content="@yield('meta_author','Devlints Team')">

    @stack('meta')


    @php
        $schemaOrgName = config('app.name', 'Devlints');
        $schemaOrgUrl  = url('/');
        $schemaLogo    = asset('static/images/logo.png');
        $schemaPageName = trim($__env->yieldContent('schema_name', $__env->yieldContent('title', $schemaOrgName)));
        $schemaPageDesc = trim($__env->yieldContent('schema_description', $__env->yieldContent('meta_description', '')));
        $schemaPageUrl  = trim($__env->yieldContent('canonical', url()->current()));
    @endphp

    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Organization",
          "@id": @json($schemaOrgUrl . "#organization"),
  "name": @json($schemaOrgName),
  "url": @json($schemaOrgUrl),
  "logo": {
    "@type": "ImageObject",
    "url": @json($schemaLogo)
        },
        "sameAs": [
        @json("https://www.linkedin.com/company/devlints")
        ]
      }
    </script>

    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "WebSite",
          "@id": @json($schemaOrgUrl . "#website"),
  "url": @json($schemaOrgUrl),
  "name": @json($schemaOrgName),
  "publisher": { "@id": @json($schemaOrgUrl . "#organization") }
}
    </script>

    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "@yield('schema_page_type', 'WebPage')",
  "@id": @json($schemaPageUrl . "#webpage"),
  "url": @json($schemaPageUrl),
  "name": @json($schemaPageName),
  "description": @json($schemaPageDesc),
  "isPartOf": { "@id": @json($schemaOrgUrl . "#website") },
  "about": { "@id": @json($schemaOrgUrl . "#organization") }
}
    </script>

    @stack('structured_data')

    @hasSection('structured_data')
        @yield('structured_data')
    @endif


    <script>
        // Analytics loads only after the visitor accepts cookies (UK GDPR / PECR).
        window.dlLoadAnalytics = function () {
            if (window.__dlGa) return; window.__dlGa = true;
            var s = document.createElement('script'); s.async = true; s.src = 'https://www.googletagmanager.com/gtag/js?id=G-8X297200ZK';
            document.head.appendChild(s);
            window.dataLayer = window.dataLayer || []; window.gtag = function () { dataLayer.push(arguments); };
            gtag('js', new Date()); gtag('config', 'G-8X297200ZK');
        };
        try { if (localStorage.getItem('dl-consent') === 'all') window.dlLoadAnalytics(); } catch (e) {}
    </script>

    <!-- Stylesheets -->

    <link rel="stylesheet" href="{{ asset('static/css/home.css') }}">
    <link rel="stylesheet" href="{{ asset('static/css/responsive.css') }}">
    <link rel="stylesheet" href="{{ asset('static/css/index.css') }}">
    <!-- Google Fonts -->
    {{--    <link rel="preconnect" href="https://fonts.googleapis.com">--}}
    {{--    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>--}}
    {{--    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@100..900&display=swap" rel="stylesheet">--}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,100..900;1,100..900&family=Onest:wght@100..900&display=swap"
        rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Onest:wght@400..700&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('static/css/site-c.css') }}?v=2">
    @stack('styles')
</head>

<body>

@include('partials.c_header')

<!-- Main content -->
<main id="main">
    @yield('content')
</main>

@include('partials.c_footer')

<!-- Scripts -->




@stack('scripts')
</body>

</html>