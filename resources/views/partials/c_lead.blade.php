{{-- Lead band with inline booking form. Params (all optional): $leadTitle, $leadText, $leadPoints (array), $industry (preselect), $leadButton --}}
@php
    $leadIndustry = $industry ?? request('industry');
    $leadPoints = $leadPoints ?? ['Free, with no sales deck', 'Reply within one working day', 'NDA on request before we talk'];
@endphp
<section class="c-lead-band" id="book">
    <div class="c-wrap">
        <div class="c-lead-box">
            <div>
                <h2 class="c-h2">{{ $leadTitle ?? 'See what to automate first.' }}</h2>
                <p>{{ $leadText ?? "A 20-minute call about how work moves through your business. We'll show you where the time goes and roughly what fixing it costs." }}</p>
                <ul>
                    @foreach($leadPoints as $point)
                        <li>@include('partials.c_icon', ['i' => 'check', 'sw' => 2.4]){{ $point }}</li>
                    @endforeach
                </ul>
            </div>
            <form class="c-form" method="POST" action="{{ url('/contact') }}">
                @csrf
                @if(session('success'))<p class="c-success full" role="status">Thanks, your message is in. We'll reply within one working day.</p>@endif
                @if($errors->any())<div class="c-errors full" role="alert">{{ implode(' ', $errors->all()) }}</div>@endif
                <label>Name<input name="name" type="text" autocomplete="name" placeholder="Sarah Collins" value="{{ old('name') }}" required></label>
                <label>Work email<input name="email" type="email" autocomplete="email" placeholder="sarah@company.co.uk" value="{{ old('email') }}" required></label>
                <label>Phone or WhatsApp<input name="phone" type="tel" autocomplete="tel" placeholder="+44 7700 900123" value="{{ old('phone') }}"></label>
                <label>Your business
                    <select name="industry">
                        <option value="field-service" @selected($leadIndustry === 'field-service')>Field service or trades</option>
                        <option value="logistics" @selected($leadIndustry === 'logistics')>Logistics or fleet</option>
                        <option value="commerce" @selected($leadIndustry === 'commerce')>Commerce or manufacturing</option>
                        <option value="team" @selected($leadIndustry === 'team')>Agency or product team</option>
                        <option value="other" @selected($leadIndustry === 'other')>Something else</option>
                    </select>
                </label>
                <label class="full">What takes the most time right now?<textarea name="message" required placeholder="Quotes are priced by hand and invoices go out a week late.">{{ old('message') }}</textarea></label>
                <button class="full" type="submit">{{ $leadButton ?? 'Book my review' }}</button>
                <small class="full">Or <a href="https://wa.me/923070861396" target="_blank" rel="noopener">message us on WhatsApp</a></small>
            </form>
        </div>
    </div>
</section>
