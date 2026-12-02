<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Services\DashboardStatsService;

class StatsOverview extends Component
{
    public int $daysPeriod = 30;

    #[On('period-changed')]
    public function updatePeriod(int $daysPeriod): void
    {
        $this->daysPeriod = $daysPeriod;
    }

    public function render(DashboardStatsService $statsService)
    {
        return view('livewire.superadmin.components.stats-overview', [
            'summary' => $statsService->getSummaryStats($this->daysPeriod)
        ]);
    }
}