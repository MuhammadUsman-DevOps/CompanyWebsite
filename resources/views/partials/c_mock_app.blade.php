{{-- Dark product mockup used in page heroes. Param: $mock = field | fleet | commerce | team | ops --}}
@php
    $m = $mock ?? 'field';
    $apps = [
        'field' => ['Acme Tree Care', 'This week', [['Jobs booked', '38', '+6 vs last week'], ['Quotes out', '£24.6k', '11 awaiting reply'], ['Unbilled work', '£0', 'Auto-invoiced']]],
        'fleet' => ['Northway Transport', 'Today', [['Trips today', '214', '+18 vs last Tue'], ['Vehicles out', '41 / 46', '3 in service'], ['Driver pay', '£0 owed', 'Auto-calculated']]],
        'commerce' => ['Oak & Iron Furniture', 'Today', [['Orders today', '67', '+12 vs last Tue'], ['In production', '23', '4 custom builds'], ['Late orders', '0', 'All on schedule']]],
        'team' => ['Client project', 'Sprint 14', [['Shipped this sprint', '18', 'tickets closed'], ['Next demo', 'Thu', '15:00 UK time'], ['Open bugs', '2', 'both low priority']]],
        'ops' => ['Automations', 'Last 24 hours', [['Runs', '1,284', 'all succeeded'], ['Hours saved', '31', 'this week'], ['Needs review', '3', 'low-confidence documents']]],
    ];
    [$appName, $appWhen, $kpis] = $apps[$m] ?? $apps['field'];
@endphp
<div class="c-app c-dark" aria-hidden="true">
    <div class="c-app-bar">
        <span class="c-app-title"><i></i>{{ $appName }} <small>/ {{ $appWhen }}</small></span>
        <span class="c-live"><span class="c-dot"></span>LIVE</span>
    </div>
    <div class="c-kpis">
        @foreach($kpis as $k)
            <div class="c-kpi"><small>{{ $k[0] }}</small><b>{{ $k[1] }}</b><em>{{ $k[2] }}</em></div>
        @endforeach
    </div>
    <div class="c-app-body">
        @if($m === 'field')
            @include('partials.c_mock_schedule')
        @elseif($m === 'fleet')
            <div class="c-panel">
                <div class="c-panel-head"><span class="c-panel-name">Dispatch board</span><span>LIVE TRIPS</span></div>
                <ul class="c-feed">
                    <li><code>#T-9920</code><span>Heathrow T5 → Canary Wharf · Driver 14</span><span class="c-st c-st-info">En route</span></li>
                    <li><code>#T-9919</code><span>Leeds → Manchester · Van 6</span><span class="c-st c-st-ok">Delivered</span></li>
                    <li><code>#T-9918</code><span>Corporate pickup · Birmingham</span><span class="c-st c-st-warn">Assigned</span></li>
                    <li><code>#T-9917</code><span>Gatwick transfer · Driver 3</span><span class="c-st c-st-bad">Delayed 12m</span></li>
                    <li><code>#T-9916</code><span>Bristol multi-drop · Van 2</span><span class="c-st c-st-ok">Delivered</span></li>
                </ul>
            </div>
        @elseif($m === 'commerce')
            <div class="c-pipe">
                <div><b>New</b><span class="c-pill">Dining table, walnut</span><span class="c-pill">Bed frame</span></div>
                <div><b>Cutting</b><span class="c-pill is-a">Sideboard, oak</span><span class="c-pill is-a">Bookshelf x2</span></div>
                <div><b>Finishing</b><span class="c-pill is-w">Custom sofa</span></div>
                <div><b>Dispatched</b><span class="c-pill is-o">Desk</span><span class="c-pill is-o">Coffee table</span><span class="c-pill is-o">Chairs x4</span></div>
            </div>
        @elseif($m === 'team')
            <div class="c-pipe">
                <div><b>To do</b><span class="c-pill">CSV export</span><span class="c-pill">Role permissions</span></div>
                <div><b>In progress</b><span class="c-pill is-a">Quote PDF v2</span><span class="c-pill is-a">Stripe webhooks</span></div>
                <div><b>Review</b><span class="c-pill is-w">Driver app login</span></div>
                <div><b>Done</b><span class="c-pill is-o">Job sheet photos</span><span class="c-pill is-o">Xero sync</span></div>
            </div>
        @else
            <div class="c-panel">
                <div class="c-panel-head"><span class="c-panel-name">Recent runs</span><span>AUTOMATIONS</span></div>
                <ul class="c-feed">
                    <li><code>09:41</code><span>Job #4812 complete → invoice in Xero</span><span class="c-st c-st-ok">0.8s</span></li>
                    <li><code>09:38</code><span>Supplier invoice read · Greenway Supplies</span><span class="c-st c-st-ok">99%</span></li>
                    <li><code>09:22</code><span>Payment reminder sent · 3 customers</span><span class="c-st c-st-info">Sent</span></li>
                    <li><code>09:05</code><span>Fuel receipt, blurry photo</span><span class="c-st c-st-warn">Review</span></li>
                    <li><code>08:50</code><span>Weekly report to owner's inbox</span><span class="c-st c-st-ok">Sent</span></li>
                </ul>
            </div>
        @endif
    </div>
</div>
