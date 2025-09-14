<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\DB;

class PageVisit extends Model
{
    protected $fillable = [
        'url',
        'page_name',
        'ip_address',
        'user_agent',
        'referer',
        'country',
        'city',
        'device_type',
        'browser',
        'os',
        'session_duration',
        'is_bot',
    ];

    protected $casts = [
        'is_bot' => 'boolean',
        'session_duration' => 'integer',
    ];

    // Scopes for analytics
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', today());
    }

    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()]);
    }

    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', now()->month)
                    ->whereYear('created_at', now()->year);
    }

    public function scopeUniqueVisitors($query)
    {
        return $query->select('ip_address')
                    ->distinct()
                    ->count();
    }

    public function scopeByPage($query, $pageName)
    {
        return $query->where('page_name', $pageName);
    }

    // Static methods for analytics
    public static function getPageStats($days = 30)
    {
        return self::where('created_at', '>=', now()->subDays($days))
            ->select('page_name', DB::raw('count(*) as visits'))
            ->groupBy('page_name')
            ->orderBy('visits', 'desc')
            ->get();
    }

    public static function getDeviceStats($days = 30)
    {
        return self::where('created_at', '>=', now()->subDays($days))
            ->select('device_type', DB::raw('count(*) as visits'))
            ->groupBy('device_type')
            ->orderBy('visits', 'desc')
            ->get();
    }

    public static function getBrowserStats($days = 30)
    {
        return self::where('created_at', '>=', now()->subDays($days))
            ->select('browser', DB::raw('count(*) as visits'))
            ->groupBy('browser')
            ->orderBy('visits', 'desc')
            ->get();
    }

    public static function getDailyVisits($days = 30)
    {
        return self::where('created_at', '>=', now()->subDays($days))
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('count(*) as visits'))
            ->groupBy('date')
            ->orderBy('date')
            ->get();
    }
}
