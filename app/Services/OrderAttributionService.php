<?php

namespace App\Services;

use Illuminate\Http\Request;

class OrderAttributionService
{
    public const SESSION_KEY = 'order_attribution';

    /**
     * Capture and persist traffic attribution in the session from an incoming storefront request.
     */
    public function captureFromRequest(Request $request): void
    {
        if (! $request->hasSession()) {
            return;
        }

        $utmSource = $this->cleanString($request->query('utm_source'));
        $utmMedium = $this->cleanString($request->query('utm_medium'));
        $utmCampaign = $this->cleanString($request->query('utm_campaign'));
        $gclid = $this->cleanString($request->query('gclid'));
        $fbclid = $this->cleanString($request->query('fbclid'));

        $rawReferer = $this->cleanString($request->headers->get('referer'), 500);
        $refererHost = $rawReferer !== null ? $this->extractHost($rawReferer) : null;
        $currentHost = $request->getHost();
        $isExternalReferer = $refererHost !== null && strcasecmp($refererHost, $currentHost) !== 0;

        $hasCampaignParams = $utmSource !== null
            || $utmMedium !== null
            || $utmCampaign !== null
            || $gclid !== null
            || $fbclid !== null;

        $existing = $request->session()->get(self::SESSION_KEY);
        $firstVisitAt = is_array($existing) && ! empty($existing['first_visit_at'])
            ? $existing['first_visit_at']
            : now()->toIso8601String();
        $sessionCount = is_array($existing) && ! empty($existing['session_count'])
            ? (int) $existing['session_count']
            : 1;

        // Overwrite existing attribution only when a fresh external touchpoint or campaign parameter arrives.
        if (! $hasCampaignParams && ! $isExternalReferer) {
            if (is_array($existing) && ! empty($existing['traffic_source'])) {
                return;
            }

            $request->session()->put(self::SESSION_KEY, [
                'traffic_source' => 'Direct',
                'session_count' => $sessionCount,
                'first_visit_at' => $firstVisitAt,
                'utm_source' => null,
                'utm_medium' => null,
                'utm_campaign' => null,
                'referrer_url' => null,
                'landing_page' => $this->cleanString($request->fullUrl(), 500),
            ]);

            return;
        }

        $trafficSource = $this->classifyChannel(
            utmSource: $utmSource,
            utmMedium: $utmMedium,
            gclid: $gclid,
            fbclid: $fbclid,
            refererHost: $isExternalReferer ? $refererHost : null,
        );

        $request->session()->put(self::SESSION_KEY, [
            'traffic_source' => $trafficSource,
            'session_count' => is_array($existing) ? $sessionCount + 1 : 1,
            'first_visit_at' => $firstVisitAt,
            'utm_source' => $utmSource,
            'utm_medium' => $utmMedium,
            'utm_campaign' => $utmCampaign,
            'referrer_url' => $isExternalReferer ? $rawReferer : ($existing['referrer_url'] ?? null),
            'landing_page' => $this->cleanString($request->fullUrl(), 500),
        ]);
    }

    /**
     * Retrieve the stored attribution payload for order creation.
     *
     * @return array{
     *     traffic_source: string,
     *     session_count: int,
     *     first_visit_at: ?string,
     *     utm_source: ?string,
     *     utm_medium: ?string,
     *     utm_campaign: ?string,
     *     referrer_url: ?string,
     *     landing_page: ?string
     * }
     */
    public function getAttribution(?Request $request = null): array
    {
        $sessionData = null;

        if ($request !== null && $request->hasSession()) {
            $sessionData = $request->session()->get(self::SESSION_KEY);
        } elseif (session()->isStarted()) {
            $sessionData = session()->get(self::SESSION_KEY);
        }

        if (! is_array($sessionData)) {
            return [
                'traffic_source' => 'Direct',
                'session_count' => 1,
                'first_visit_at' => now()->toIso8601String(),
                'utm_source' => null,
                'utm_medium' => null,
                'utm_campaign' => null,
                'referrer_url' => null,
                'landing_page' => null,
            ];
        }

        return [
            'traffic_source' => $sessionData['traffic_source'] ?? 'Direct',
            'session_count' => max(1, (int) ($sessionData['session_count'] ?? 1)),
            'first_visit_at' => $sessionData['first_visit_at'] ?? now()->toIso8601String(),
            'utm_source' => $sessionData['utm_source'] ?? null,
            'utm_medium' => $sessionData['utm_medium'] ?? null,
            'utm_campaign' => $sessionData['utm_campaign'] ?? null,
            'referrer_url' => $sessionData['referrer_url'] ?? null,
            'landing_page' => $sessionData['landing_page'] ?? null,
        ];
    }

    /**
     * Classify the marketing/traffic channel from UTM parameters, click IDs, and referrer host.
     */
    public function classifyChannel(
        ?string $utmSource,
        ?string $utmMedium,
        ?string $gclid,
        ?string $fbclid,
        ?string $refererHost,
    ): string {
        $source = strtolower((string) $utmSource);
        $medium = strtolower((string) $utmMedium);
        $host = strtolower((string) $refererHost);

        $isPaidMedium = in_array($medium, ['cpc', 'ppc', 'paid', 'paidsocial', 'paid_social', 'ads', 'display'], true);

        if (str_contains($source, 'chatgpt') || str_contains($source, 'openai') || str_contains($host, 'chatgpt.com') || str_contains($host, 'chat.openai.com')) {
            return 'ChatGPT';
        }

        if (str_contains($source, 'youtube') || str_contains($source, 'yt') || str_contains($host, 'youtube.com') || str_contains($host, 'youtu.be')) {
            return 'YouTube';
        }

        if ($fbclid !== null || str_contains($source, 'facebook') || str_contains($source, 'instagram') || str_contains($source, 'meta') || str_contains($source, 'fb') || str_contains($source, 'ig') || str_contains($host, 'facebook.com') || str_contains($host, 'instagram.com') || str_contains($host, 'fb.com') || str_contains($host, 'l.instagram.com')) {
            return 'Meta Ads';
        }

        if ($gclid !== null || (str_contains($source, 'google') && $isPaidMedium) || $source === 'google_ads' || $source === 'adwords') {
            return 'Google Ads';
        }

        if (str_contains($source, 'google') || str_contains($host, 'google.')) {
            return 'Google Organic';
        }

        if (str_contains($source, 'bing') || str_contains($host, 'bing.com')) {
            return 'Bing Organic';
        }

        if ($source !== '') {
            return ucwords(str_replace(['_', '-'], ' ', $source));
        }

        if ($host !== '') {
            return 'Referral';
        }

        return 'Direct';
    }

    private function extractHost(string $url): ?string
    {
        $host = parse_url($url, PHP_URL_HOST);

        return is_string($host) && $host !== '' ? strtolower($host) : null;
    }

    private function cleanString(mixed $value, int $maxLength = 150): ?string
    {
        if (! is_string($value)) {
            return null;
        }

        $trimmed = trim($value);

        if ($trimmed === '') {
            return null;
        }

        return mb_substr($trimmed, 0, $maxLength);
    }
}
