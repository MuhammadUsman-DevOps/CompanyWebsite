<section class="s-cta">
    <div class="s-wrap s-cta-grid">
        <div>
            <h2 class="s-h2">{{ $ctaTitle ?? 'Tell us how your operations run today.' }}</h2>
            <p>{{ $ctaText ?? "In 20 minutes we'll show you what to automate first and roughly what it costs. Free, and no sales deck." }}</p>
        </div>
        <a class="s-btn s-btn-primary" href="{{ route('contact_us') }}">Book a 20-minute review</a>
    </div>
</section>
