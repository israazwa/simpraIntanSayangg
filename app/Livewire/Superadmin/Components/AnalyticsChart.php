<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use App\Services\DashboardStatsService;

class AnalyticsChart extends Component
{
    public function render(DashboardStatsService $statsService)
    {
        return view('livewire.superadmin.components.analytics-chart', [
            'trendData' => $statsService->getTrendData(30),
            'compositionData' => $statsService->getCompositionData(),
        ]);
    }
}