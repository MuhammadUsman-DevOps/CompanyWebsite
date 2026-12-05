{{-- FAQ block. Params: $faqs (array of [question, answer]), $faqTitle (optional), $faqAlt (optional bool: tinted background) --}}
<section class="c-sec {{ !empty($faqAlt) ? 'c-sec-alt' : '' }}">
    <div class="c-wrap c-faq-grid">
        <div>
            <p class="c-kicker">FAQ</p>
            <h2 class="c-h2">{{ $faqTitle ?? 'Questions owners ask us.' }}</h2>
            <p class="c-lead" style="margin-top:16px">Something else? <a href="https://wa.me/923070861396" target="_blank" rel="noopener">Message us on WhatsApp</a>.</p>
        </div>
        <div class="c-faq">
            @foreach($faqs as $qa)
                <details @if($loop->first) open @endif>
                    <summary>{{ $qa[0] }}</summary>
                    <p>{{ $qa[1] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

@push('structured_data')
<script type="application/ld+json">{!! json_encode(['@context' => 'https://schema.org', '@type' => 'FAQPage', 'mainEntity' => array_map(fn ($qa) => ['@type' => 'Question', 'name' => $qa[0], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $qa[1]]], array_values($faqs))], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG) !!}</script>
@endpush
