@extends('layouts.site_c')
@section('title', 'Terms and Conditions | Devlints')
@section('meta_description', 'The terms that govern your use of the Devlints website, our software products and the services we provide to clients.')

@section('content')

<section class="c-page-hero">
    <div class="c-wrap">
        <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>Terms and conditions</p>
        <h1 class="c-h1">Terms and conditions</h1>
        <p class="c-lead">Last updated: July 11, 2025. These Terms and Conditions govern your use of our website and services. By accessing or using our services, you agree to be bound by these terms.</p>
    </div>
</section>

<section class="c-sec" style="padding-top:clamp(24px,4vw,48px)">
    <div class="c-wrap c-legal">
        <nav class="c-toc" aria-label="Contents">
            <b>CONTENTS</b>
            <ol>
                    <li><a href="#t1">1. Use of Services</a></li>
                    <li><a href="#t2">2. Intellectual Property</a></li>
                    <li><a href="#t3">3. Limitation of Liability</a></li>
                    <li><a href="#t4">4. Third-Party Links</a></li>
                    <li><a href="#t5">5. Termination</a></li>
                    <li><a href="#t6">6. Governing Law</a></li>
                    <li><a href="#t7">7. Changes to These Terms</a></li>
                    <li><a href="#t8">8. Contact</a></li>
            </ol>
        </nav>
        <article class="c-prose">
            {{-- TODO(Usman): "[Your Jurisdiction]" in section 6 is a template placeholder. Replace it with your governing law (for example Pakistan, or England and Wales if you contract with UK clients) after checking with a lawyer. --}}
            <section id="t1">
                <h2>1. Use of Services</h2>
                <p>You agree to use our website and services only for lawful purposes and in accordance with these Terms and Conditions.</p>
        <ul>
            <li>You must not use our services to engage in any illegal or unauthorized activities.</li>
            <li>You are responsible for maintaining the confidentiality of your account credentials.</li>
            <li>We reserve the right to suspend or terminate access to our services for any violation of these terms.</li>
        </ul>
            </section>

            <section id="t2">
                <h2>2. Intellectual Property</h2>
                <p>All content on our website, including text, graphics, logos, and software, is our property or the property of our licensors and is protected by copyright and other intellectual property laws.</p>
        <ul>
            <li>You may not reproduce, distribute, or create derivative works from our content without prior written consent.</li>
            <li>You are granted a limited, non-exclusive license to access and use our services for personal, non-commercial purposes.</li>
        </ul>
            </section>

            <section id="t3">
                <h2>3. Limitation of Liability</h2>
                <p>We are not liable for any damages arising from your use of our website or services, including but not limited to direct, indirect, incidental, or consequential damages.</p>
        <ul>
            <li>Our services are provided "as is" without warranties of any kind, express or implied.</li>
            <li>We do not guarantee that our services will be uninterrupted or error-free.</li>
        </ul>
            </section>

            <section id="t4">
                <h2>4. Third-Party Links</h2>
                <p>Our website may contain links to third-party websites. We are not responsible for the content or practices of these sites and encourage you to review their terms.</p>
            </section>

            <section id="t5">
                <h2>5. Termination</h2>
                <p>We may terminate or suspend your access to our services at any time, with or without cause, and with or without notice, for any reason, including violation of these terms.</p>
            </section>

            <section id="t6">
                <h2>6. Governing Law</h2>
                <p>These Terms and Conditions are governed by the laws of [Your Jurisdiction]. Any disputes arising from these terms will be resolved in the courts of [Your Jurisdiction].</p>
            </section>

            <section id="t7">
                <h2>7. Changes to These Terms</h2>
                <p>We may update these Terms and Conditions from time to time. Changes will be posted on this page with an updated "Last Updated" date.</p>
            </section>

            <section id="t8">
                <h2>8. Contact</h2>
                <p>For any questions about these Terms and Conditions, please contact us at <a href="mailto:info@devlints.com">info@devlints.com</a>.</p>
            </section>
        </article>
    </div>
</section>

@endsection
