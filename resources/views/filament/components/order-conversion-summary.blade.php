@php
    $record = $getRecord();
    $source = $record?->traffic_source ?: 'Direct';
    $sessionCount = max(1, (int) ($record?->session_count ?? 1));
    $firstVisitAt = $record?->first_visit_at ?? $record?->placed_at ?? $record?->created_at;
    $placedAt = $record?->placed_at ?? $record?->created_at ?? now();
    $daysSpan = max(1, (int) $firstVisitAt->startOfDay()->diffInDays($placedAt->startOfDay()) + 1);

    [$bg, $fg, $border] = match ($source) {
        'Google Ads' => ['rgba(59, 130, 246, 0.14)', '#60a5fa', 'rgba(59, 130, 246, 0.35)'],
        'Meta Ads' => ['rgba(99, 102, 241, 0.16)', '#818cf8', 'rgba(99, 102, 241, 0.38)'],
        'YouTube' => ['rgba(239, 68, 68, 0.14)', '#f87171', 'rgba(239, 68, 68, 0.35)'],
        'ChatGPT' => ['rgba(16, 185, 129, 0.14)', '#34d399', 'rgba(16, 185, 129, 0.35)'],
        'Google Organic', 'Bing Organic' => ['rgba(34, 197, 94, 0.14)', '#4ade80', 'rgba(34, 197, 94, 0.35)'],
        'Referral' => ['rgba(245, 158, 11, 0.14)', '#fbbf24', 'rgba(245, 158, 11, 0.35)'],
        default => ['rgba(161, 161, 170, 0.14)', '#d4d4d8', 'rgba(161, 161, 170, 0.3)'],
    };

    $hasDetails = $record && (
        $record->utm_source
        || $record->utm_medium
        || $record->utm_campaign
        || $record->referrer_url
        || $record->landing_page
    );
@endphp

@if ($record)
    <div x-data="{ open: false }" style="display: flex; flex-direction: column; gap: 10px; font-size: 13px; line-height: 1.5; max-width: 100%; overflow: hidden;">
        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
            <span style="color: #a1a1aa;">Sessions</span>
            <span style="font-weight: 500; text-align: right;">
                {{ $sessionCount }} {{ str('session')->plural($sessionCount) }} over {{ $daysSpan }} {{ str('day')->plural($daysSpan) }}
            </span>
        </div>

        <div style="display: flex; align-items: center; justify-content: space-between; gap: 8px;">
            <span style="color: #a1a1aa;">First session</span>
            <span style="display: inline-flex; align-items: center; padding: 2px 10px; border-radius: 9999px; font-size: 12px; font-weight: 600; background: {{ $bg }}; color: {{ $fg }}; border: 1px solid {{ $border }};">
                {{ $source }}
            </span>
        </div>

        @if ($hasDetails)
            <div>
                <button
                    type="button"
                    x-on:click="open = !open"
                    style="background: none; border: none; padding: 2px 0; cursor: pointer; font-size: 12px; font-weight: 600; color: #a1a1aa; display: inline-flex; align-items: center; gap: 6px;"
                >
                    <span x-text="open ? 'Hide details' : 'View all details'">View all details</span>
                    <span x-text="open ? '▲' : '▼'" style="font-size: 9px;">▼</span>
                </button>

                <div x-show="open" x-cloak style="margin-top: 10px; display: flex; flex-direction: column; gap: 8px;">
                    @if ($record->utm_source || $record->utm_medium || $record->utm_campaign)
                        <div style="border: 1px solid rgba(255, 255, 255, 0.1); background: rgba(255, 255, 255, 0.03); border-radius: 8px; padding: 8px 10px; display: flex; flex-direction: column; gap: 5px; font-size: 12px;">
                            @if ($record->utm_source)
                                <div style="display: flex; justify-content: space-between; gap: 10px;">
                                    <span style="color: #a1a1aa; flex-shrink: 0;">UTM Source</span>
                                    <span style="font-family: ui-monospace, monospace; text-align: right; overflow-wrap: anywhere;">{{ $record->utm_source }}</span>
                                </div>
                            @endif
                            @if ($record->utm_medium)
                                <div style="display: flex; justify-content: space-between; gap: 10px;">
                                    <span style="color: #a1a1aa; flex-shrink: 0;">UTM Medium</span>
                                    <span style="font-family: ui-monospace, monospace; text-align: right; overflow-wrap: anywhere;">{{ $record->utm_medium }}</span>
                                </div>
                            @endif
                            @if ($record->utm_campaign)
                                <div style="display: flex; justify-content: space-between; gap: 10px;">
                                    <span style="color: #a1a1aa; flex-shrink: 0;">Campaign</span>
                                    <span style="font-family: ui-monospace, monospace; text-align: right; overflow-wrap: anywhere;">{{ $record->utm_campaign }}</span>
                                </div>
                            @endif
                        </div>
                    @endif

                    @if ($record->referrer_url)
                        <div style="display: flex; flex-direction: column; gap: 3px;">
                            <span style="font-size: 11px; color: #a1a1aa;">Referrer</span>
                            <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 6px; padding: 5px 8px; font-family: ui-monospace, monospace; font-size: 11px; color: #d4d4d8; overflow-wrap: anywhere; word-break: break-all;">
                                {{ $record->referrer_url }}
                            </div>
                        </div>
                    @endif

                    @if ($record->landing_page)
                        <div style="display: flex; flex-direction: column; gap: 3px;">
                            <span style="font-size: 11px; color: #a1a1aa;">Landing Page</span>
                            <div style="background: rgba(255, 255, 255, 0.03); border: 1px solid rgba(255, 255, 255, 0.08); border-radius: 6px; padding: 5px 8px; font-family: ui-monospace, monospace; font-size: 11px; color: #d4d4d8; overflow-wrap: anywhere; word-break: break-all;">
                                {{ $record->landing_page }}
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@endif
