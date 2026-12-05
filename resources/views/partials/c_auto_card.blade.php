{{-- One example automation. Params: $a (array from config/automations.php), $compact (bool) --}}
<article class="c-auto">
    <div class="c-auto-chain" aria-hidden="true">
        @foreach(array_slice($a['tools'], 0, 4) as $ti => $t)
            @if($ti > 0)<i></i>@endif
            @include('partials.c_app_tile', ['tool' => $t])
        @endforeach
    </div>
    <div class="c-auto-in">
        <h3 class="c-h3">{{ $a['title'] }}</h3>
        @if(!empty($compact))
            <p class="c-auto-when"><b>When</b> {{ lcfirst($a['when']) }}</p>
        @else
            <ol class="c-auto-flow">
                <li class="is-when"><i>When</i><span>{{ $a['when'] }}</span></li>
                @foreach($a['do'] as $step)
                    <li><i>Then</i><span>{{ $step }}</span></li>
                @endforeach
            </ol>
        @endif
        <div class="c-auto-foot">
            <p><b>Replaces:</b> {{ $a['replaces'] }}</p>
        </div>
    </div>
</article>
