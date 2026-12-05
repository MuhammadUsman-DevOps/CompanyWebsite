{{-- Illustration of what a workflow produces. Param: $out (output array from config/workflows.php) --}}
@if($out['type'] === 'phone')
    <div class="c-phone" aria-label="Example messages the customer receives">
        <div class="c-phone-notch"></div>
        <div class="c-phone-head">
            <span class="c-phone-av">{{ mb_substr($out['contact'], 0, 1) }}</span>
            <span><b>{{ $out['contact'] }}</b><small>Business account</small></span>
        </div>
        <div class="c-phone-chat">
            @foreach($out['messages'] as $i => $m)
                <div class="c-msg {{ $m['from'] === 'them' ? 'is-me' : 'is-biz' }}" data-msg style="--i: {{ $i }}">
                    @if(!empty($m['attach']))
                        <span class="c-msg-file">@include('partials.c_app_tile', ['app' => str_ends_with($m['attach'], '.pdf') ? 'pdf' : 'upload', 'size' => 'sm']){{ $m['attach'] }}</span>
                    @endif
                    <span>{{ $m['text'] }}</span>
                    @if(!empty($m['button']))
                        <span class="c-msg-btn">{{ $m['button'] }}</span>
                    @endif
                </div>
            @endforeach
        </div>
    </div>
@elseif($out['type'] === 'doc')
    <div class="c-paper" aria-label="Example job card">
        <div class="c-paper-head"><b>{{ $out['heading'] }}</b><code>{{ $out['ref'] }}</code></div>
        <dl>
            @foreach($out['rows'] as $i => $r)
                <div data-msg style="--i: {{ $i }}"><dt>{{ $r[0] }}</dt><dd>{{ $r[1] }}</dd></div>
            @endforeach
        </dl>
        <div class="c-stages">
            @foreach($out['stages'] as $i => $s)
                <span class="{{ $i < $out['stage'] ? 'is-done' : ($i === $out['stage'] ? 'is-now' : '') }}">{{ $s }}</span>
            @endforeach
        </div>
        <div class="c-stamp">In production</div>
    </div>
@elseif($out['type'] === 'data')
    <div class="c-paper" aria-label="Example extracted invoice data">
        <div class="c-paper-head"><b>{{ $out['heading'] }}</b><code>{{ $out['ref'] }}</code></div>
        <ul class="c-fields">
            @foreach($out['fields'] as $i => $f)
                <li data-msg style="--i: {{ $i }}"><span>{{ $f[0] }}</span><b>{{ $f[1] }}</b><em>{{ $f[2] }}%</em></li>
            @endforeach
        </ul>
        <div class="c-stamp is-ok">{{ $out['status'] }}</div>
    </div>
@elseif($out['type'] === 'ticket')
    <div class="c-ticket" aria-label="Example kitchen ticket">
        <div class="c-ticket-head"><b>{{ $out['heading'] }}</b><span>{{ $out['ref'] }}</span></div>
        <ul>
            @foreach($out['lines'] as $i => $l)
                <li data-msg style="--i: {{ $i }}"><b>{{ $l[0] }}</b>{{ $l[1] }}</li>
            @endforeach
        </ul>
        <p class="c-ticket-note">{{ $out['note'] }}</p>
        <div class="c-ticket-foot"><span>Prep timer</span><b>{{ $out['timer'] }}</b></div>
    </div>
@endif
