<!DOCTYPE html>
<html lang="en-GB">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>

    <link rel="icon" href="{{ asset('static/images/favicons/favicon.ico') }}" sizes="any">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('static/images/favicons/favicon-32x32.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('static/images/favicons/apple-touch-icon.png') }}">
    <link rel="manifest" href="{{ asset('site.webmanifest') }}">
    <meta name="theme-color" content="#12231F">

    <title>@yield('title', 'Devlints | Operations Software & AI Automation')</title>
    <meta name="description" content="@yield('meta_description', 'Devlints builds operations software, workflow automation and AI document processing for field service, logistics and commerce businesses.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="robots" content="@yield('robots', 'index, follow')">

    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('title', 'Devlints | Operations Software & AI Automation')">
    <meta property="og:description" content="@yield('meta_description', 'Devlints builds operations software, workflow automation and AI document processing for field service, logistics and commerce businesses.')">
    <meta property="og:image" content="@yield('og_image', asset('static/images/og/devlints-og.webp'))">
    <meta property="og:url" content="{{ url()->current() }}">
    <meta name="twitter:card" content="summary_large_image">

    <script type="application/ld+json">
        {
          "@context": "https://schema.org",
          "@type": "Organization",
          "@id": @json(url('/') . "#organization"),
          "name": "Devlints",
          "url": @json(url('/')),
          "logo": @json(asset('static/images/logo.png')),
          "email": "info@devlints.com",
          "sameAs": ["https://www.linkedin.com/company/devlints"]
        }
    </script>
    @stack('structured_data')

    <script async src="https://www.googletagmanager.com/gtag/js?id=G-8X297200ZK"></script>
    <script>
        window.dataLayer = window.dataLayer || [];
        function gtag() { dataLayer.push(arguments); }
        gtag('js', new Date());
        gtag('config', 'G-8X297200ZK');
    </script>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Archivo:wdth,wght@62..125,400..800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('static/css/site.css') }}?v=2">
    @stack('styles')
</head>
<body class="s-body @yield('body_class')">

@include('partials.site_header')

<main id="main">
    @yield('content')
</main>

@include('partials.site_footer')

@stack('scripts')
</body>
</html>
