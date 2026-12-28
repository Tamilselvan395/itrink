<?php

namespace App\Http\Middleware;

use App\Models\SiteSetting;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Symfony\Component\HttpFoundation\Response;

class CheckLaunchCountdown
{
    /**
     * Redirect storefront visitors to the launch countdown page when enabled before launch_at.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldBypass($request)) {
            return $next($request);
        }

        if (! Schema::hasTable('site_settings')) {
            return $next($request);
        }

        $settings = SiteSetting::current();

        if ($settings->shouldShowCountdown()) {
            return response()->view('launch-countdown', [
                'settings' => $settings,
            ], 200);
        }

        return $next($request);
    }

    private function shouldBypass(Request $request): bool
    {
        if ($request->hasHeader('X-Livewire') || $request->expectsJson() || $request->ajax()) {
            return true;
        }

        if ($request->is('admin', 'admin/*', 'livewire*', 'filament*', 'tally-test', 'up', 'storage/*', 'build/*', 'image/*')) {
            return true;
        }

        return false;
    }
}
