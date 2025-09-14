<?php

namespace App\Filament\Widgets;

use App\Models\ContactSubmission;
use App\Models\PageVisit;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class DashboardStatsWidget extends StatsOverviewWidget
{
    protected function getStats(): array
    {
        $todayVisits = PageVisit::today()->count();
        $thisWeekVisits = PageVisit::thisWeek()->count();
        $thisMonthVisits = PageVisit::thisMonth()->count();
        $totalVisits = PageVisit::count();
        
        $todaySubmissions = ContactSubmission::whereDate('created_at', today())->count();
        $thisWeekSubmissions = ContactSubmission::whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])->count();
        $thisMonthSubmissions = ContactSubmission::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->count();
        $totalSubmissions = ContactSubmission::count();
        
        $newSubmissions = ContactSubmission::where('status', 'new')->count();
        $completedSubmissions = ContactSubmission::where('status', 'completed')->count();
        $urgentSubmissions = ContactSubmission::where('urgent', true)->count();

        return [
            Stat::make('Today\'s Visitors', $todayVisits)
                ->description('Page visits today')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
                
            Stat::make('This Week\'s Visitors', $thisWeekVisits)
                ->description('Page visits this week')
                ->descriptionIcon('heroicon-m-chart-bar')
                ->color('info'),
                
            Stat::make('Total Visitors', $totalVisits)
                ->description('All time page visits')
                ->descriptionIcon('heroicon-m-eye')
                ->color('primary'),
                
            Stat::make('Today\'s Inquiries', $todaySubmissions)
                ->description('Contact form submissions today')
                ->descriptionIcon('heroicon-m-envelope')
                ->color('warning'),
                
            Stat::make('New Inquiries', $newSubmissions)
                ->description('Pending contact submissions')
                ->descriptionIcon('heroicon-m-clock')
                ->color('danger'),
                
            Stat::make('Urgent Inquiries', $urgentSubmissions)
                ->description('Urgent contact submissions')
                ->descriptionIcon('heroicon-m-exclamation-triangle')
                ->color('danger'),
        ];
    }
}
