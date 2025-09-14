<?php

namespace App\Http\Middleware;

use App\Services\VisitorTrackingService;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TrackVisits
{
    public function __construct(
        private VisitorTrackingService $trackingService
    ) {}

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Track the visit after the response is generated
        try {
            $this->trackingService->trackVisit($request);
        } catch (\Exception $e) {
            // Log error but don't break the request
            \Log::error('Failed to track visit: ' . $e->getMessage());
        }

        return $response;
    }
}
