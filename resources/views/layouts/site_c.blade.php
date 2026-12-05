<!DOCTYPE html>
<html lang="en-GB" data-theme="light">
<head>
    <meta charset="UTF-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1"/>
    <script>
        try { var t = localStorage.getItem('dl-theme'); if (t === 'light' || t === 'dark') document.documentElement.setAttribute('data-theme', t); } catch (e) {}
    </script>
    <link rel="icon" href="{{ asset('static/images/favicons/favicon.ico') }}" sizes="any">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('static/images/favicons/apple-touch-icon.png') }}">
    <meta name="theme-color" content="#F6F7FB">

    <title>@yield('title', 'Devlints | Operations Software & AI Automation')</title>
    <meta name="description" content="@yield('meta_description', 'Devlints builds operations software, workflow automation and AI document processing for field service, logistics and commerce businesses.')">
    <link rel="canonical" href="@yield('canonical', url()->current())">
    <meta name="robots" content="@yield('robots', request()->is('preview/*') ? 'noindex, follow' : 'index, follow, max-image-preview:large, max-snippet:-1')">
    @hasSection('meta_keywords')<meta name="keywords" content="@yield('meta_keywords')">@endif
    <meta name="author" content="@yield('meta_author', 'Devlints')">
    <meta property="og:site_name" content="Devlints">
    <meta property="og:locale" content="en_GB">
    <meta property="og:type" content="@yield('og_type', 'website')">
    <meta property="og:title" content="@yield('og_title', $__env->yieldContent('title', 'Devlints | Operations Software & AI Automation'))">
    <meta property="og:description" content="@yield('og_description', $__env->yieldContent('meta_description', 'Operations software, workflow automation and AI document processing.'))">
    <meta property="og:image" content="@yield('og_image', asset('static/images/og/devlints-og.png'))">
    @if(!$__env->hasSection('og_image'))
    <meta property="og:image:width" content="1200">
    <meta property="og:image:height" content="630">
    @endif
    <meta property="og:image:alt" content="@yield('og_image_alt', 'Devlints: operations software and AI automation')">
    <meta property="og:url" content="@yield('og_url', url()->current())">
    <meta name="twitter:card" content="summary_large_image">
    <meta name="twitter:title" content="@yield('twitter_title', $__env->yieldContent('title', 'Devlints'))">
    <meta name="twitter:description" content="@yield('twitter_description', $__env->yieldContent('meta_description', ''))">
    <meta name="twitter:image" content="@yield('twitter_image', asset('static/images/og/devlints-og.png'))">

    @php
        $seoHome = rtrim(url('/'), '/') . '/';
        $seoUrl = url()->current();
        $seoTitle = html_entity_decode(trim($__env->yieldContent('title', 'Devlints | Operations Software & AI Automation')), ENT_QUOTES | ENT_HTML5);
        $seoDesc = html_entity_decode(trim($__env->yieldContent('meta_description', '')), ENT_QUOTES | ENT_HTML5);
        $seoOrgId = $seoHome . '#organization';
        $seoNodes = [
            [
                '@type' => 'Organization',
                '@id' => $seoOrgId,
                'name' => 'Devlints',
                'url' => $seoHome,
                'logo' => ['@type' => 'ImageObject', 'url' => asset('static/images/footer-logo.png')],
                'image' => asset('static/images/og/devlints-og.png'),
                'description' => 'Operations software, workflow automation and AI document processing for field service, logistics and commerce businesses.',
                'email' => 'info@devlints.com',
                'telephone' => '+92 307 0861396',
                'areaServed' => ['@type' => 'Country', 'name' => 'United Kingdom'],
                'contactPoint' => [['@type' => 'ContactPoint', 'contactType' => 'sales', 'email' => 'info@devlints.com', 'telephone' => '+92 307 0861396', 'availableLanguage' => ['English'], 'areaServed' => 'GB']],
                'sameAs' => ['https://www.linkedin.com/company/devlints'],
            ],
            [
                '@type' => 'WebSite',
                '@id' => $seoHome . '#website',
                'url' => $seoHome,
                'name' => 'Devlints',
                'inLanguage' => 'en-GB',
                'publisher' => ['@id' => $seoOrgId],
            ],
        ];
        $seoPage = [
            '@type' => trim($__env->yieldContent('page_type', 'WebPage')),
            '@id' => $seoUrl . '#webpage',
            'url' => $seoUrl,
            'name' => $seoTitle,
            'isPartOf' => ['@id' => $seoHome . '#website'],
            'about' => ['@id' => $seoOrgId],
            'inLanguage' => 'en-GB',
            'primaryImageOfPage' => ['@type' => 'ImageObject', 'url' => trim($__env->yieldContent('og_image', asset('static/images/og/devlints-og.png')))],
        ];
        if ($seoDesc !== '') { $seoPage['description'] = $seoDesc; }

        // Breadcrumbs from the URL, unless the page prints its own
        $seoPath = trim(request()->path(), '/');
        if ($seoPath !== '' && !request()->is('preview/*') && !$__env->hasSection('no_auto_crumbs')) {
            $seoNames = [
                'work' => ['Our work', url('/work')], 'case-study' => ['Our work', url('/work')],
                'about-us' => ['About'], 'contact-us' => ['Contact'], 'products' => ['Products'],
                'services' => ['What we build'], 'automations' => ['Example automations'],
                'dedicated-team' => ['Dedicated team'], 'careers' => ['Careers'],
                'privacy-policy' => ['Privacy policy'], 'terms-conditions' => ['Terms and conditions'],
                'field-service' => ['Field service'], 'logistics' => ['Logistics and fleet'], 'commerce' => ['Commerce and manufacturing'],
            ];
            $seoParts = explode('/', $seoPath);
            $seoItems = [['@type' => 'ListItem', 'position' => 1, 'name' => 'Home', 'item' => $seoHome]];
            foreach ($seoParts as $i => $seg) {
                $last = $i === count($seoParts) - 1;
                $map = $seoNames[$seg] ?? null;
                if ($last) {
                    $name = html_entity_decode(trim($__env->yieldContent('crumb', '')), ENT_QUOTES | ENT_HTML5) ?: ($map[0] ?? trim(explode('|', $seoTitle)[0]));
                    $seoItems[] = ['@type' => 'ListItem', 'position' => count($seoItems) + 1, 'name' => $name, 'item' => $seoUrl];
                } elseif ($map) {
                    $seoItems[] = ['@type' => 'ListItem', 'position' => count($seoItems) + 1, 'name' => $map[0], 'item' => $map[1] ?? url($seg)];
                }
            }
            $seoNodes[] = ['@type' => 'BreadcrumbList', '@id' => $seoUrl . '#breadcrumb', 'itemListElement' => $seoItems];
            $seoPage['breadcrumb'] = ['@id' => $seoUrl . '#breadcrumb'];
        }
        $seoNodes[] = $seoPage;
    @endphp
    <script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@graph' => $seoNodes], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>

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

    <link rel="preload" href="{{ asset('static/fonts/onest-latin-wght-normal.woff2') }}" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="{{ asset('static/css/site-c.css') }}?v=3">
    @stack('structured_data')
    @hasSection('structured_data')
        @yield('structured_data')
    @endif
    @stack('styles')
</head>
<body class="c-body @yield('body_class')">
<a class="c-skip" href="#main">Skip to content</a>

@include('partials.c_header')

<main id="main">
    @yield('content')
</main>

@include('partials.c_footer')
@stack('scripts')
</body>
</html>
