{{-- Workflow library across industries. Params (optional): $autoTitle, $autoLead, $autoLink (bool), $autoAlt (bool) --}}
@php
    $autoSets = config('automations', []);
    $wfSets = config('workflows', []);
    $firstAuto = array_key_first($autoSets);
@endphp
@if(count($autoSets))
<section class="c-sec {{ !empty($autoAlt) ? 'c-sec-alt' : '' }}" id="automations">
    <div class="c-wrap">
        <div class="c-head-row">
            <div class="c-head">
                <p class="c-kicker">Example workflows</p>
                <h2 class="c-h2">{{ $autoTitle ?? 'Watch the busywork run itself.' }}</h2>
                <p class="c-lead">{{ $autoLead ?? 'Pick an industry and press Run. Each workflow is the kind of thing we build: it starts with something that already happens in your business and does the follow-up for you.' }}</p>
            </div>
            @if(!empty($autoLink))
                <a class="c-link" href="{{ route('automations') }}">See all {{ array_sum(array_map(fn ($s) => count($s['items']), $autoSets)) }} automations @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
            @endif
        </div>

        <div class="c-captabs" role="tablist" aria-label="Industries">
            @foreach($autoSets as $key => $set)
                <button class="c-captab" role="tab" id="at-{{ $key }}" aria-controls="ap-{{ $key }}" aria-selected="{{ $key === $firstAuto ? 'true' : 'false' }}" data-autotab>{{ $set['name'] }}</button>
            @endforeach
        </div>

        @foreach($autoSets as $key => $set)
            <div role="tabpanel" id="ap-{{ $key }}" aria-labelledby="at-{{ $key }}" @if($key !== $firstAuto) hidden @endif>
                @if(isset($wfSets[$key]))
                    <div class="c-wf-intro">
                        <p>{{ $wfSets[$key]['summary'] }}</p>
                        @if(!empty($set['page']))
                            <a class="c-link" href="{{ route('industry', $set['page']) }}">{{ $set['name'] }} software @include('partials.c_icon', ['i' => 'arrow', 'sw' => 2.2])</a>
                        @endif
                    </div>
                    @include('partials.c_workflow', ['wf' => $wfSets[$key], 'wfKey' => 'tab-' . $key])
                @endif
                <div class="c-autos-mini" style="grid-template-columns:repeat(auto-fit,minmax(240px,1fr))">
                    @foreach($set['items'] as $a)
                        @include('partials.c_auto_card', ['a' => $a, 'compact' => true])
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</section>

@push('scripts')
<script>
{
    const tabs = document.querySelectorAll('[data-autotab]');
    tabs.forEach(function (tab) {
        tab.addEventListener('click', function () {
            tabs.forEach(function (t) {
                const on = t === tab;
                t.setAttribute('aria-selected', on ? 'true' : 'false');
                document.getElementById(t.getAttribute('aria-controls')).hidden = !on;
            });
            const panel = document.getElementById(tab.getAttribute('aria-controls'));
            requestAnimationFrame(function () { if (window.dlWorkflowShown) window.dlWorkflowShown(panel); });
        });
    });
}
</script>
@endpush
@endif
