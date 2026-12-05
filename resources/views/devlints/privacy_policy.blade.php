@extends('layouts.site_c')
@section('title', 'Privacy Policy | Devlints')
@section('meta_description', 'How Devlints collects, uses, stores and protects your information across our website and products.')

@section('content')

<section class="c-page-hero">
    <div class="c-wrap">
        <p class="c-crumb"><a href="{{ route('home') }}">Home</a><span>/</span>Privacy policy</p>
        <h1 class="c-h1">Privacy policy</h1>
        <p class="c-lead">Last updated: July 11, 2025. This policy covers devlints.com and the products we build and run.</p>
        <div class="c-glance">
            <div>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])<span>We never sell your data to anyone.</span></div>
            <div>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])<span>Secure OAuth — we never see your passwords.</span></div>
            <div>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])<span>Data is processed temporarily, then deleted.</span></div>
            <div>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])<span>No AI training without your explicit opt-in.</span></div>
            <div>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])<span>You can access, export, or delete your data anytime.</span></div>
            <div>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4])<span>Compliant with GDPR, CCPA & FTC regulations.</span></div>
        </div>
    </div>
</section>

<section class="c-sec" style="padding-top:clamp(24px,4vw,48px)">
    <div class="c-wrap c-legal">
        <nav class="c-toc" aria-label="Contents">
            <b>CONTENTS</b>
            <ol>
                    <li><a href="#s1">Introduction</a></li>
                    <li><a href="#s2">Data We Collect</a></li>
                    <li><a href="#s3">How We Use Your Data</a></li>
                    <li><a href="#s4">OAuth Permissions &amp; Third-Party Access</a></li>
                    <li><a href="#s5">AI Training &amp; User Consent</a></li>
                    <li><a href="#s6">Data Storage &amp; Retention</a></li>
                    <li><a href="#s7">Data Sharing</a></li>
                    <li><a href="#s8">Data Security Measures</a></li>
                    <li><a href="#s9">Your Rights (GDPR &amp; Global Standards)</a></li>
                    <li><a href="#s10">CCPA Notice — California Residents</a></li>
                    <li><a href="#s11">Changes to This Policy</a></li>
                    <li><a href="#s12">Website Enquiries &amp; Cookies</a></li>
                    <li><a href="#s13">Contact Us</a></li>
            </ol>
        </nav>
        <article class="c-prose">
            <section id="s1">
                <h2>1. Introduction</h2>
                <p>At Devlints, your privacy and data security are our highest priorities. This Privacy Policy explains how we collect, use, store, and protect your information when you use our website and services, including any connected third-party integrations such as Reddit, Gmail, Google Drive, OneDrive, Outlook, and others.</p>
                    <p>We comply with applicable global privacy laws including the <strong>GDPR</strong>, <strong>CCPA</strong>, and <strong>FTC Regulations</strong>. By using our services, you agree to the practices described in this policy.</p>
            </section>

            <section id="s2">
                <h2>2. Data We Collect</h2>
                <p>We collect the minimum amount of data required to operate our services.</p>
                    <p><strong>A. Information You Provide</strong></p>
                    <ul>
                        <li><strong>Name & Email:</strong> When creating an account or registering for a service.</li>
                        <li><strong>Support communication:</strong> When you contact us for help or inquiries.</li>
                    </ul>
                    <p><strong>B. OAuth-Authorized Data from Connected Services</strong></p>
                    <p>Depending on the service you connect (Gmail, Google Drive, Reddit, OneDrive, Outlook), we may temporarily access:</p>
                    <ul>
                        <li>Reddit posts, comments, and messages (for filtering or deleting).</li>
                        <li>Gmail emails grouped by sender or category.</li>
                        <li>Google Drive / OneDrive file metadata (name, size, type, timestamps).</li>
                        <li>Outlook emails (subject, sender, date, size).</li>
                    </ul>
                    <div class="c-note"><p>We do NOT store the content of your emails, files, or Reddit messages unless required for processing — and only temporarily.</p></div>
                    <p><strong>C. Device & Usage Information</strong></p>
                    <ul>
                        <li>IP address and browser type.</li>
                        <li>Pages visited and actions taken on our platform.</li>
                    </ul>
            </section>

            <section id="s3">
                <h2>3. How We Use Your Data</h2>
                <p>Your data is used strictly for the following purposes:</p>
                    <ul>
                        <li>Performing cleaning or management actions you initiate.</li>
                        <li>Improving platform performance and accuracy.</li>
                        <li>Account management and customer communication.</li>
                        <li>Security, fraud detection, and legal compliance.</li>
                        <li>Analyzing website usage to enhance user experience (anonymous metrics only).</li>
                    </ul>
            </section>

            <section id="s4">
                <h2>4. OAuth Permissions &amp; Third-Party Access</h2>
                <p>Devlints uses official OAuth systems from Google, Microsoft, Reddit, and others. This means:</p>
                    <ul>
                        <li>We never see or store your passwords.</li>
                        <li>You control exactly what access you grant us.</li>
                        <li>You may revoke access at any time from your account dashboard on the provider's website.</li>
                    </ul>
                    <p>Our website may also contain links to third-party sites. We are not responsible for their privacy practices and encourage you to review their respective policies.</p>
            </section>

            <section id="s5">
                <h2>5. AI Training &amp; User Consent</h2>
                <div class="c-note"><p>We do not use any part of your personal data, email content, files, or activity to train AI models without your explicit opt-in.</p></div>
                    <p>Your default setting is: <strong>No AI usage.</strong> You will always be asked before any data is used for AI-related purposes, and you may opt out at any time.</p>
            </section>

            <section id="s6">
                <h2>6. Data Storage &amp; Retention</h2>
                <p>We store the minimum required user information (e.g., email address, account preferences). Any data fetched from your connected services is:</p>
                    <ul>
                        <li>Processed temporarily — only while performing the action you requested.</li>
                        <li>Deleted automatically after task completion.</li>
                        <li>Never used for purposes other than what you authorized.</li>
                    </ul>
            </section>

            <section id="s7">
                <h2>7. Data Sharing</h2>
                <div class="c-note"><p>We do not sell your personal data. Period.</p></div>
                    <p>We only share data with the following trusted categories of partners, all of whom follow strict confidentiality and security requirements:</p>
                    <ul>
                        <li>Cloud hosting and infrastructure providers.</li>
                        <li>Analytics tools (anonymous usage metrics only).</li>
                        <li>Customer support tools.</li>
                        <li>Legal or regulatory bodies when required by law.</li>
                    </ul>
            </section>

            <section id="s8">
                <h2>8. Data Security Measures</h2>
                <p>We implement industry-standard security measures to protect your information:</p>
                    <ul>
                        <li>Encryption in transit and at rest.</li>
                        <li>OAuth-secured authentication — no password storage.</li>
                        <li>Role-based access control for internal systems.</li>
                        <li>Regular security audits and vulnerability assessments.</li>
                    </ul>
                    <p>However, no method of transmission over the internet is completely secure. We continuously work to improve our security practices.</p>
            </section>

            <section id="s9">
                <h2>9. Your Rights (GDPR &amp; Global Standards)</h2>
                <p>You have the following rights regarding your personal data:</p>
                    <ul>
                        <li><strong>Access</strong> — Request a copy of the data we hold about you.</li>
                        <li><strong>Deletion</strong> — Request deletion of your account and all associated data.</li>
                        <li><strong>Correction</strong> — Ask us to correct inaccurate information.</li>
                        <li><strong>Limitation</strong> — Limit or object to how we process your data.</li>
                        <li><strong>Portability</strong> — Export your data in a machine-readable format.</li>
                        <li><strong>Opt-out</strong> — Opt out of marketing communications at any time.</li>
                    </ul>
                    <p>To exercise any of these rights, please contact us at <a href="mailto:info@devlints.com">info@devlints.com</a>.</p>
            </section>

            <section id="s10">
                <h2>10. CCPA Notice — California Residents</h2>
                <p>Under the California Consumer Privacy Act (CCPA), California residents have additional rights:</p>
                    <ul>
                        <li>Request to know what personal information we have collected about you.</li>
                        <li>Request deletion of your personal information.</li>
                        <li>Opt-out of the sale of personal information — <strong>we do not sell data.</strong></li>
                        <li>Exercise your rights without discrimination or penalty.</li>
                    </ul>
                    <p>To submit a CCPA request, contact us at <a href="mailto:info@devlints.com">info@devlints.com</a>.</p>
            </section>

            <section id="s11">
                <h2>11. Changes to This Policy</h2>
                <p>We may update this Privacy Policy from time to time to reflect changes in our practices or applicable law. Any updates will be posted on this page with a revised "Last Updated" date. We encourage you to review this policy periodically.</p>
            </section>

            <section id="s12">
                <h2>12. Website Enquiries &amp; Cookies</h2>
                <p>When you contact us through a form on devlints.com, we collect the details you enter (such as your name, email address, phone number, company and message) and send them to our team by email so we can reply. We keep enquiries only as long as needed to respond and follow up, and we do not add you to marketing lists without asking.</p>
<p>Our website uses Google Analytics to understand which pages are useful. Analytics cookies are set only if you choose <strong>Accept all</strong> in the cookie banner. If you choose <strong>Essential only</strong>, no analytics cookies are set. Your choice is stored in your browser, and you can change it by clearing your browser's site data.</p>
            </section>

            <section id="s13">
                <h2>13. Contact Us</h2>
                <p>Questions about this policy or your data? Email <a href="mailto:info@devlints.com">info@devlints.com</a>. We typically respond within 1–2 business days.</p>
            </section>
        </article>
    </div>
</section>

@endsection

@push('scripts')
<script>
(function () {
    var links = document.querySelectorAll('.c-toc a');
    if (!('IntersectionObserver' in window)) return;
    var obs = new IntersectionObserver(function (entries) {
        entries.forEach(function (e) {
            if (!e.isIntersecting) return;
            links.forEach(function (a) { a.classList.toggle('is-on', a.getAttribute('href') === '#' + e.target.id); });
        });
    }, { rootMargin: '-25% 0px -65% 0px' });
    document.querySelectorAll('.c-prose section[id]').forEach(function (s) { obs.observe(s); });
})();
</script>
@endpush
