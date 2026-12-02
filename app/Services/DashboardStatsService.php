<?php

namespace App\Services;

use App\Models\User;
use App\Models\Classes;
use App\Models\Quiz;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardStatsService
{
    public function getSummaryStats(int $days = 30): array
    {
        return Cache::remember("sa_stats_{$days}", 60, function () use ($days) {
            return [
                'total_users' => User::count(),
                'new_users' => User::where('created_at', '>=', Carbon::now()->subDays($days))->count(),
                'total_classes' => Classes::count(),
                'active_quizzes' => Quiz::where('is_active', true)->count(),
            ];
        });
    }

    public function getTrendData(int $days = 30): array
    {
        return Cache::remember("sa_trend_{$days}", 60, function () use ($days) {
            $registrations = User::select(
                DB::raw('DATE(created_at) as date'),
                DB::raw('count(*) as total')
            )
                ->where('created_at', '>=', Carbon::now()->subDays($days))
                ->groupBy('date')
                ->pluck('total', 'date');

            $labels = [];
            $data = [];

            for ($i = $days - 1; $i >= 0; $i--) {
                $dateStr = Carbon::now()->subDays($i)->format('Y-m-d');
                $labels[] = Carbon::now()->subDays($i)->format('d M');
                $data[] = $registrations[$dateStr] ?? 0;
            }

            return ['labels' => $labels, 'data' => $data];
        });
    }

    public function getCompositionData(): array
    {
        $mahasiswaCount = User::where('role', 'mahasiswa')->count();
        $dosenAdminCount = User::whereIn('role', ['dosen', 'admin'])->count();
        $superadminCount = User::where('role', 'superadmin')->count();

        return [
            'labels' => ['Mahasiswa', 'Admin / Dosen', 'Superadmin'],
            'data' => [$mahasiswaCount, $dosenAdminCount, $superadminCount],
        ];
    }

    public function clearCache(): void
    {
        Cache::forget('sa_composition');
        Cache::forget('sa_stats_7');
        Cache::forget('sa_stats_30');
        Cache::forget('sa_stats_365');
        Cache::forget('sa_trend_7');
        Cache::forget('sa_trend_30');
        Cache::forget('sa_trend_365');
    }
}