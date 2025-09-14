<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageVisit;
use App\Models\ContactSubmission;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function dashboard()
    {
        return response()->json([
            'visitors' => [
                'today' => PageVisit::today()->count(),
                'this_week' => PageVisit::thisWeek()->count(),
                'this_month' => PageVisit::thisMonth()->count(),
                'total' => PageVisit::count(),
            ],
            'submissions' => [
                'today' => ContactSubmission::whereDate('created_at', today())->count(),
                'this_week' => ContactSubmission::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count(),
                'this_month' => ContactSubmission::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count(),
                'total' => ContactSubmission::count(),
                'new' => ContactSubmission::where('status', 'new')->count(),
                'urgent' => ContactSubmission::where('urgent', true)->count(),
            ],
            'page_stats' => PageVisit::getPageStats(30),
            'device_stats' => PageVisit::getDeviceStats(30),
            'browser_stats' => PageVisit::getBrowserStats(30),
        ]);
    }

    public function pageStats(Request $request)
    {
        $days = $request->get('days', 30);
        
        return response()->json([
            'page_stats' => PageVisit::getPageStats($days),
            'daily_visits' => PageVisit::getDailyVisits($days),
        ]);
    }
}
