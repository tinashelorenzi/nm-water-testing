<?php

namespace App\Services;

use App\Models\PageVisit;
use Illuminate\Http\Request;

class VisitorTrackingService
{
    public function trackVisit(Request $request, string $pageName = null): void
    {
        // Skip tracking for admin routes
        if (str_starts_with($request->path(), 'water-admin')) {
            return;
        }

        // Skip tracking for bots
        if ($this->isBot($request->userAgent())) {
            return;
        }

        $pageName = $pageName ?: $this->getPageNameFromUrl($request->url());

        PageVisit::create([
            'url' => $request->url(),
            'page_name' => $pageName,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'referer' => $request->header('referer'),
            'device_type' => $this->getDeviceType($request->userAgent()),
            'browser' => $this->getBrowser($request->userAgent()),
            'os' => $this->getOperatingSystem($request->userAgent()),
            'is_bot' => $this->isBot($request->userAgent()),
        ]);
    }

    private function getPageNameFromUrl(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH);
        
        return match($path) {
            '/' => 'Home',
            '/services' => 'Services',
            '/sample-collection' => 'Sample Collection',
            '/laboratory-results' => 'Laboratory Results',
            '/about' => 'About Us',
            '/contact' => 'Contact',
            '/faq' => 'FAQ',
            default => 'Other'
        };
    }

    private function isBot(string $userAgent): bool
    {
        $botPatterns = [
            'bot', 'crawler', 'spider', 'scraper', 'facebook', 'twitter',
            'linkedin', 'whatsapp', 'telegram', 'slack', 'discord',
            'googlebot', 'bingbot', 'yandexbot', 'baiduspider'
        ];

        $userAgent = strtolower($userAgent);
        
        foreach ($botPatterns as $pattern) {
            if (str_contains($userAgent, $pattern)) {
                return true;
            }
        }

        return false;
    }

    private function getDeviceType(string $userAgent): string
    {
        $userAgent = strtolower($userAgent);
        
        if (str_contains($userAgent, 'mobile') || str_contains($userAgent, 'android') || str_contains($userAgent, 'iphone')) {
            return 'mobile';
        }
        
        if (str_contains($userAgent, 'tablet') || str_contains($userAgent, 'ipad')) {
            return 'tablet';
        }
        
        return 'desktop';
    }

    private function getBrowser(string $userAgent): string
    {
        $userAgent = strtolower($userAgent);
        
        if (str_contains($userAgent, 'chrome')) return 'Chrome';
        if (str_contains($userAgent, 'firefox')) return 'Firefox';
        if (str_contains($userAgent, 'safari')) return 'Safari';
        if (str_contains($userAgent, 'edge')) return 'Edge';
        if (str_contains($userAgent, 'opera')) return 'Opera';
        
        return 'Other';
    }

    private function getOperatingSystem(string $userAgent): string
    {
        $userAgent = strtolower($userAgent);
        
        if (str_contains($userAgent, 'windows')) return 'Windows';
        if (str_contains($userAgent, 'mac')) return 'macOS';
        if (str_contains($userAgent, 'linux')) return 'Linux';
        if (str_contains($userAgent, 'android')) return 'Android';
        if (str_contains($userAgent, 'ios')) return 'iOS';
        
        return 'Other';
    }
}
