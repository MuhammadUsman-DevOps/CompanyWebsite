{{-- App tile icon. Params: $app (key) or $tool (free-text tool name from config/automations.php), $size (sm|md) --}}
@php
    $tiles = [
        'form'     => ['#5B8CFF', '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M9 8h6M9 12h6M9 16h3"/>'],
        'calc'     => ['#7C5CFF', '<rect x="5" y="3" width="14" height="18" rx="2"/><path d="M8 7h8M8.5 11h.01M12 11h.01M15.5 11h.01M8.5 14.5h.01M12 14.5h.01M15.5 14.5h.01M8.5 18h.01M12 18h3.5"/>'],
        'whatsapp' => ['#25D366', '<path d="M20.5 12a8.5 8.5 0 0 1-12.6 7.4L3.5 20.5l1.1-4.2A8.5 8.5 0 1 1 20.5 12z"/><path d="M9 9.5c.3 1.8 2.6 4.6 5.5 5.3l1-1.3-1.6-.9-.7.6c-1-.4-2-1.4-2.4-2.4l.6-.7-.9-1.6z"/>'],
        'if'       => ['#F6B54A', '<path d="M12 3 21 12l-9 9-9-9z"/><path d="M12 8.5v4M12 15.5h.01"/>'],
        'calendar' => ['#3DA4F5', '<rect x="3.5" y="5" width="17" height="15.5" rx="2"/><path d="M3.5 10h17M8 3v4M16 3v4M8 14h3"/>'],
        'clock'    => ['#9AA6C4', '<circle cx="12" cy="12" r="8.5"/><path d="M12 7.5V12l3 2"/>'],
        'email'    => ['#EA4335', '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="m3 7.5 9 6 9-6"/>'],
        'ai'       => ['#B36BFF', '<path d="M12 3l1.8 5.2L19 10l-5.2 1.8L12 17l-1.8-5.2L5 10l5.2-1.8z"/><path d="M18.5 15.5l.8 2.2 2.2.8-2.2.8-.8 2.2-.8-2.2-2.2-.8 2.2-.8z"/>'],
        'route'    => ['#14B8A6', '<circle cx="6" cy="18.5" r="2.3"/><circle cx="18" cy="5.5" r="2.3"/><path d="M8.3 18.5H16a3.2 3.2 0 0 0 0-6.5H8a3.2 3.2 0 0 1 0-6.5h7.7"/>'],
        'bell'     => ['#F26464', '<path d="M6 16v-5a6 6 0 0 1 12 0v5l1.8 1.8H4.2z"/><path d="M10 21h4"/>'],
        'sms'      => ['#22C55E', '<rect x="3.5" y="4.5" width="17" height="12.5" rx="2.5"/><path d="M8 17v3.5l4-3.5M8 10.5h.01M12 10.5h.01M16 10.5h.01"/>'],
        'shop'     => ['#95BF47', '<path d="M5 8h14l-1.3 12H6.3z"/><path d="M9 8a3 3 0 0 1 6 0"/>'],
        'doc'      => ['#F97316', '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 12h6M9 16h6"/>'],
        'box'      => ['#C08A4D', '<path d="M3.5 7.5 12 3l8.5 4.5v9L12 21l-8.5-4.5z"/><path d="M3.5 7.5 12 12l8.5-4.5M12 12v9"/>'],
        'truck'    => ['#0EA5E9', '<path d="M2.5 6h11.5v10H2.5zM14 9h4l3.5 3.5V16H14"/><circle cx="6.5" cy="17.5" r="2"/><circle cx="17.5" cy="17.5" r="2"/>'],
        'factory'  => ['#64748B', '<path d="M2.5 20.5V10l6 4v-4l6 4V6h4l2.5 14.5z"/>'],
        'phone'    => ['#10B981', '<path d="M5.5 3.5h3.5l1.8 4.6-2.3 1.4a11 11 0 0 0 6 6l1.4-2.3 4.6 1.8v3.5a2 2 0 0 1-2 2A16.5 16.5 0 0 1 3.5 5.5a2 2 0 0 1 2-2"/>'],
        'upload'   => ['#6366F1', '<path d="M12 15.5V4M7.5 8.5 12 4l4.5 4.5"/><path d="M4 15v3.5a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V15"/>'],
        'xero'     => ['#13B5EA', '<circle cx="12" cy="12" r="8.5"/><path d="m9 9 6 6M15 9l-6 6"/>'],
        'user'     => ['#F59E0B', '<circle cx="12" cy="8" r="3.8"/><path d="M4.5 20.5a7.5 7.5 0 0 1 15 0"/>'],
        'ticket'   => ['#EF4444', '<path d="M6 3h12v18l-2-1.5L14 21l-2-1.5L10 21l-2-1.5L6 21z"/><path d="M9 8h6M9 12h6"/>'],
        'stripe'   => ['#635BFF', '<rect x="3" y="5.5" width="18" height="13" rx="2"/><path d="M3 10h18M7 15h4"/>'],
        'google'   => ['#4285F4', '<path d="M12 3.5l2.5 5.3 5.8.7-4.3 4 1.1 5.7L12 16.4l-5.1 2.8L8 13.5l-4.3-4 5.8-.7z"/>'],
        'chart'    => ['#5B8CFF', '<path d="M4 20V11M10 20V5M16 20v-6M22 20H2"/>'],
        'db'       => ['#8B5CF6', '<ellipse cx="12" cy="6" rx="7.5" ry="2.8"/><path d="M4.5 6v12c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8V6M4.5 12c0 1.5 3.4 2.8 7.5 2.8s7.5-1.3 7.5-2.8"/>'],
        'pdf'      => ['#DC2626', '<path d="M6 3h8l4 4v14H6z"/><path d="M14 3v4h4M9 13h1.5a1.5 1.5 0 0 1 0 3H9v-3zM9 16v2"/>'],
    ];
    $toolMap = [
        'whatsapp' => 'whatsapp', 'email' => 'email', 'sms' => 'sms', 'xero' => 'xero', 'quickbooks' => 'xero', 'stripe' => 'stripe',
        'shopify' => 'shop', 'order hub' => 'shop', 'ordering' => 'shop', 'orderconnects' => 'shop', 'pos' => 'shop',
        'calendar' => 'calendar', 'scheduler' => 'calendar', 'job app' => 'form', 'form' => 'form', 'mobile' => 'phone', 'driver app' => 'phone',
        'google' => 'google', 'dispatch' => 'route', 'fleet' => 'truck', 'courier' => 'truck', 'supplier' => 'truck', 'payroll' => 'stripe',
        'ai' => 'ai', 'pdf' => 'pdf', 'portal' => 'upload', 'e-signature' => 'doc', 'hubspot' => 'user', 'contractor' => 'user', 'customer data' => 'user',
        'kitchen' => 'ticket', 'inventory' => 'box', 'production' => 'factory', 'workshop' => 'factory', 'records' => 'db', 'accounts' => 'chart',
        'bank' => 'chart', 'time tracking' => 'clock', 'task' => 'calendar', 'tenant' => 'form', 'web form' => 'form', 'data' => 'db',
    ];
    // Laravel shares the application as \$app in every view, so only trust a string here.
    $key = (isset($app) && is_string($app)) ? $app : null;
    if (!$key && isset($tool)) {
        $t = strtolower($tool);
        foreach ($toolMap as $needle => $k) { if (str_contains($t, $needle)) { $key = $k; break; } }
    }
    [$tileColor, $tilePath] = $tiles[$key ?? 'db'] ?? $tiles['db'];
@endphp
<span class="c-tile {{ ($size ?? 'md') === 'sm' ? 'is-sm' : '' }}" style="--tile: {{ $tileColor }}" aria-hidden="true"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" stroke-linecap="round" stroke-linejoin="round">{!! $tilePath !!}</svg></span>
