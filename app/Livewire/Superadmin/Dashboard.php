<?php

namespace App\Livewire\Superadmin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Services\DashboardStatsService;
use Illuminate\Support\Facades\Gate;

#[Layout('layouts.superadmin')]
class Dashboard extends Component
{
    public function mount(): void
    {
        Gate::authorize('access-superadmin');
    }

    #[On('refresh-dashboard')]
    public function refreshDashboard(): void
    {
    }

    public function render(DashboardStatsService $statsService)
    {
        return view('livewire.superadmin.dashboard', [
            'summary' => $statsService->getSummaryStats(30)
        ]);
    }
}