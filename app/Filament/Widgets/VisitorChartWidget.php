<?php

namespace App\Filament\Widgets;

use App\Models\PageVisit;
use Filament\Widgets\ChartWidget;
use Illuminate\Support\Facades\DB;

class VisitorChartWidget extends ChartWidget
{
    protected ?string $heading = 'Daily Visitors (Last 30 Days)';

    protected function getData(): array
    {
        $dailyVisits = PageVisit::getDailyVisits(30);
        
        $labels = $dailyVisits->pluck('date')->map(function ($date) {
            return \Carbon\Carbon::parse($date)->format('M j');
        })->toArray();
        
        $data = $dailyVisits->pluck('visits')->toArray();

        return [
            'datasets' => [
                [
                    'label' => 'Daily Visitors',
                    'data' => $data,
                    'borderColor' => 'rgb(59, 130, 246)',
                    'backgroundColor' => 'rgba(59, 130, 246, 0.1)',
                    'fill' => true,
                ],
            ],
            'labels' => $labels,
        ];
    }

    protected function getType(): string
    {
        return 'line';
    }
}
