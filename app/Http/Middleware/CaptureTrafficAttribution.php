<?php

namespace App\Http\Middleware;

use App\Services\OrderAttributionService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CaptureTrafficAttribution
{
    public function __construct(public OrderAttributionService $attributionService)
    {
    }

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($this->shouldCapture($request)) {
            $this->attributionService->captureFromRequest($request);
        }

        return $next($request);
    }

    private function shouldCapture(Request $request): bool
    {
        if (! $request->isMethod('GET')) {
            return false;
        }

        if ($request->is('admin', 'admin/*', 'livewire/*', 'up', 'storage/*', 'build/*')) {
            return false;
        }

        if ($request->expectsJson() || $request->ajax()) {
            return false;
        }

        return true;
    }
}
