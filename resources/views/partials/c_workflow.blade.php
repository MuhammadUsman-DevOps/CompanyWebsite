{{-- Workflow canvas: 3 lanes (customer / your system / team & tools) + the record in their own system filling in live.
     Params: $wf (from config/workflows.php), $wfKey (string) --}}
@php
    $wfEdges = array_map(fn ($e) => [$e[0], $e[1], $e[2] ?? ''], $wf['edges']);
    $wfBranch = [];
    foreach ($wfEdges as $e) { if ($e[2] !== '') { $wfBranch[$e[1]] = $e[2]; } }
    $laneOrder = ['c' => 1, 's' => 2, 't' => 3];
    $wfNodes = $wf['nodes'];
    usort($wfNodes, fn ($x, $y) => [$x['col'], $laneOrder[$x['lane']]] <=> [$y['col'], $laneOrder[$y['lane']]]);
    $wfCols = max(array_column($wfNodes, 'col'));
    $sys = $wf['screen'];
@endphp
<div class="c-wf c-dark" data-wf data-edges='@json($wfEdges)' id="wf-{{ $wfKey }}">
    <div class="c-wf-bar">
        <span class="c-wf-dots" aria-hidden="true"><i></i><i></i><i></i></span>
        <b>{{ $wf['title'] }}</b>
        <span class="c-wf-status" data-status>Ready</span>
        <button type="button" class="c-wf-run" data-run>
            <svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M8 5.5v13l10.5-6.5z"/></svg>
            <span>Run workflow</span>
        </button>
    </div>

    <div class="c-wf-canvas is-lanes" data-canvas style="--cols: {{ $wfCols }}">
        <svg class="c-wf-edges" data-svg aria-hidden="true"></svg>
        @foreach($wf['lanes'] as $lk => $lname)
            <div class="c-lane is-{{ $lk }}" style="grid-row: {{ $laneOrder[$lk] }}">
                <span class="c-lane-label">
                    <b>{{ $lname }}</b>
                    @if($lk === 's')<small>Built by Devlints</small>@endif
                </span>
            </div>
        @endforeach
        @foreach($wfNodes as $n)
            <div class="c-wfn is-lane-{{ $n['lane'] }} {{ !empty($n['kind']) ? 'is-' . $n['kind'] : '' }}" data-node="{{ $n['id'] }}" data-lane-name="{{ $wf['lanes'][$n['lane']] }}"
                 style="grid-column: {{ $n['col'] + 1 }}; grid-row: {{ $laneOrder[$n['lane']] }}">
                @if(isset($wfBranch[$n['id']]))<span class="c-wfn-branch">If {{ strtolower($wfBranch[$n['id']]) }}</span>@endif
                @include('partials.c_app_tile', ['app' => $n['app']])
                <span class="c-wfn-text"><b>{{ $n['name'] }}</b><small>{{ $n['sub'] }}</small></span>
                <span class="c-wfn-check" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><path d="M5 12.5l4.5 4.5L19 7.5"/></svg></span>
            </div>
        @endforeach
    </div>

    <div class="c-wf-result">
        <div class="c-wf-col">
            <p class="c-wf-cap"><span class="c-dot"></span>Inside your system: one record the whole team works from</p>
            <div class="c-sys">
                <aside class="c-sys-nav">
                    <b><i></i>{{ $sys['app'] }}</b>
                    @foreach($sys['nav'] as $item)
                        <span class="{{ $item === $sys['active'] ? 'is-on' : '' }}">{{ $item }}</span>
                    @endforeach
                </aside>
                <div class="c-sys-main">
                    <div class="c-sys-head">
                        <div>
                            <small>{{ $sys['active'] }} / {{ $sys['record'] }}</small>
                            <h4>{{ $sys['title'] }}</h4>
                        </div>
                        <span class="c-sys-status" data-sys-status data-final="{{ $sys['status'] }}">{{ $sys['status'] }}</span>
                    </div>
                    <div class="c-sys-grid">
                        <div class="c-sys-card">
                            <span class="c-sys-av">{{ mb_substr($sys['person'][0], 0, 1) }}</span>
                            <div>
                                <b>{{ $sys['person'][0] }}</b>
                                @foreach($sys['person'][1] as $line)<small>{{ $line }}</small>@endforeach
                            </div>
                        </div>
                        <dl class="c-sys-facts">
                            @foreach($sys['facts'] as $f)
                                <div><dt>{{ $f[0] }}</dt><dd>{{ $f[1] }}</dd></div>
                            @endforeach
                        </dl>
                    </div>
                    <div class="c-sys-log">
                        <b>Activity</b>
                        <ol>
                            @foreach($sys['events'] as $ev)
                                <li data-ev="{{ $ev[0] }}"><span>{{ $ev[1] }}</span><time>{{ $ev[2] }}</time></li>
                            @endforeach
                        </ol>
                    </div>
                </div>
            </div>
        </div>
        @if(!empty($wf['phone']))
            <div class="c-wf-col is-phone">
                <p class="c-wf-cap"><span class="c-dot"></span>What the customer sees</p>
                <div class="c-phone is-mini">
                    <div class="c-phone-head">
                        <span class="c-phone-av">{{ mb_substr($wf['phone']['contact'], 0, 1) }}</span>
                        <span><b>{{ $wf['phone']['contact'] }}</b><small>Business account</small></span>
                    </div>
                    <div class="c-phone-chat">
                        @foreach($wf['phone']['messages'] as $m)
                            <div class="c-msg {{ $m['from'] === 'them' ? 'is-me' : 'is-biz' }}" data-at="{{ $m['at'] }}">
                                <span>{{ $m['text'] }}</span>
                                @if(!empty($m['button']))<span class="c-msg-btn">{{ $m['button'] }}</span>@endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</div>

@push('scripts')
<script>
if (!window.__dlWorkflows) {
    window.__dlWorkflows = true;
    (function () {
        var NS = 'http://www.w3.org/2000/svg';
        var reduce = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        var uid = 0;

        function setup(wf) {
            var edges = JSON.parse(wf.getAttribute('data-edges') || '[]');
            var canvas = wf.querySelector('[data-canvas]');
            var svg = wf.querySelector('[data-svg]');
            var nodes = {};
            wf.querySelectorAll('[data-node]').forEach(function (n) { nodes[n.getAttribute('data-node')] = n; });
            var paths = [];

            function draw() {
                svg.innerHTML = '';
                paths = [];
                if (getComputedStyle(svg).display === 'none') return;
                var cb = canvas.getBoundingClientRect();
                if (!cb.width) return;
                svg.setAttribute('viewBox', '0 0 ' + cb.width + ' ' + cb.height);
                edges.forEach(function (e) {
                    var a = nodes[e[0]], b = nodes[e[1]];
                    if (!a || !b) return;
                    var ra = a.getBoundingClientRect(), rb = b.getBoundingClientRect();
                    var acx = ra.left + ra.width / 2, bcx = rb.left + rb.width / 2;
                    var vertical = Math.abs(acx - bcx) < 12;
                    var x1, y1, x2, y2, d;
                    if (vertical) {
                        var down = rb.top > ra.top;
                        x1 = acx - cb.left; x2 = bcx - cb.left;
                        y1 = (down ? ra.bottom : ra.top) - cb.top;
                        y2 = (down ? rb.top : rb.bottom) - cb.top;
                        d = 'M' + x1 + ' ' + y1 + ' L' + x2 + ' ' + y2;
                    } else {
                        x1 = ra.right - cb.left; y1 = ra.top + ra.height / 2 - cb.top;
                        x2 = rb.left - cb.left; y2 = rb.top + rb.height / 2 - cb.top;
                        var dx = Math.max(18, (x2 - x1) / 2);
                        d = 'M' + x1 + ' ' + y1 + ' C' + (x1 + dx) + ' ' + y1 + ' ' + (x2 - dx) + ' ' + y2 + ' ' + x2 + ' ' + y2;
                    }
                    var p = document.createElementNS(NS, 'path');
                    p.setAttribute('d', d);
                    p.setAttribute('id', 'wfp' + (++uid));
                    p.setAttribute('class', 'c-edge');
                    svg.appendChild(p);
                    var end = document.createElementNS(NS, 'circle');
                    end.setAttribute('cx', x2); end.setAttribute('cy', y2); end.setAttribute('r', 3.5);
                    end.setAttribute('class', 'c-edge-end');
                    svg.appendChild(end);
                    paths.push({ from: e[0], to: e[1], el: p, end: end });
                });
                Object.keys(nodes).forEach(function (id) { if (nodes[id].classList.contains('is-done')) markEdgesInto(id, false); });
            }

            function markEdgesInto(id, animate) {
                paths.forEach(function (p) {
                    if (p.to !== id || !nodes[p.from].classList.contains('is-done')) return;
                    p.el.classList.add('is-live'); p.end.classList.add('is-live');
                    if (animate && !reduce && !p.dot) {
                        var dot = document.createElementNS(NS, 'circle');
                        dot.setAttribute('r', 4); dot.setAttribute('class', 'c-edge-dot');
                        var m = document.createElementNS(NS, 'animateMotion');
                        m.setAttribute('dur', '1.8s'); m.setAttribute('repeatCount', 'indefinite');
                        var mp = document.createElementNS(NS, 'mpath');
                        mp.setAttribute('href', '#' + p.el.id);
                        m.appendChild(mp); dot.appendChild(m); svg.appendChild(dot);
                        p.dot = dot;
                    }
                });
            }

            // the happy path: every plain edge, and only "Yes" out of a decision
            function activeOrder() {
                var start = Object.keys(nodes).filter(function (id) { return !edges.some(function (e) { return e[1] === id; }); });
                var seen = {}, queue = start.slice(), order = [];
                while (queue.length) {
                    var id = queue.shift();
                    if (seen[id]) continue;
                    seen[id] = true; order.push(id);
                    edges.forEach(function (e) { if (e[0] === id && (e[2] === '' || e[2] === 'Yes')) queue.push(e[1]); });
                }
                return order;
            }

            var running = false, timers = [];
            var status = wf.querySelector('[data-status]');
            var runBtn = wf.querySelector('[data-run]');
            var sysStatus = wf.querySelector('[data-sys-status]');
            function reveal(id) {
                wf.querySelectorAll('[data-ev="' + id + '"], [data-at="' + id + '"]').forEach(function (el) { el.classList.add('is-in'); });
            }

            function reset() {
                timers.forEach(clearTimeout); timers = [];
                Object.keys(nodes).forEach(function (id) { nodes[id].classList.remove('is-done', 'is-busy', 'is-skip'); });
                wf.querySelectorAll('[data-ev], [data-at]').forEach(function (el) { el.classList.remove('is-in'); });
                if (sysStatus) { sysStatus.textContent = 'In progress'; sysStatus.classList.add('is-wip'); }
                draw();
            }

            function run() {
                if (running) return;
                running = true;
                reset();
                wf.classList.remove('is-complete');
                wf.classList.add('is-running');
                status.textContent = 'Running';
                var order = activeOrder();
                var t = 0, step = reduce ? 0 : 800;
                Object.keys(nodes).forEach(function (id) { if (order.indexOf(id) === -1) nodes[id].classList.add('is-skip'); });
                order.forEach(function (id) {
                    timers.push(setTimeout(function () { nodes[id].classList.add('is-busy'); }, t));
                    t += step * 0.55;
                    timers.push(setTimeout(function () {
                        nodes[id].classList.remove('is-busy');
                        nodes[id].classList.add('is-done');
                        markEdgesInto(id, true);
                        reveal(id);
                    }, t));
                    t += step * 0.45;
                });
                timers.push(setTimeout(function () {
                    status.textContent = 'Completed';
                    wf.classList.remove('is-running');
                    wf.classList.add('is-complete');
                    if (sysStatus) { sysStatus.textContent = sysStatus.getAttribute('data-final'); sysStatus.classList.remove('is-wip'); }
                    runBtn.querySelector('span').textContent = 'Run again';
                    running = false;
                }, t + 100));
            }

            runBtn.addEventListener('click', run);
            draw();
            if ('ResizeObserver' in window) new ResizeObserver(function () { draw(); }).observe(canvas);
            if ('IntersectionObserver' in window) {
                new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting && !wf.__played && wf.offsetParent !== null) { wf.__played = true; run(); }
                    });
                }, { threshold: 0.3 }).observe(wf);
            } else { wf.__played = true; run(); }
            wf.__run = function () { draw(); if (!wf.__played) { wf.__played = true; run(); } };
        }

        function init() {
            document.documentElement.classList.add('wf-js');
            document.querySelectorAll('[data-wf]').forEach(function (wf) { if (!wf.__setup) { wf.__setup = true; setup(wf); } });
        }
        if (document.readyState === 'loading') document.addEventListener('DOMContentLoaded', init); else init();
        window.dlWorkflowShown = function (root) {
            (root || document).querySelectorAll('[data-wf]').forEach(function (wf) { if (wf.__run) wf.__run(); });
        };
    })();
}
</script>
@endpush
