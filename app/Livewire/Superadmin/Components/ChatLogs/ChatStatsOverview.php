<?php

namespace App\Livewire\Superadmin\Components\ChatLogs;

use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;

class ChatStatsOverview extends Component
{
    public string $days = '30';

    public function mount(string $days = '30'): void
    {
        $this->days = $days;
    }

    #[On('chat-logs-filter-updated')]
    public function updateRange(string $days = '30'): void
    {
        $this->days = $days;
    }

    public function render()
    {
        $sessionQuery = DB::table('ai_chat_sessions');
        $messageQuery = DB::table('ai_chat_messages');

        if ($this->days !== 'all' && is_numeric($this->days)) {
            $cutoff = now()->subDays((int) $this->days);
            $sessionQuery->where('created_at', '>=', $cutoff);
            $messageQuery->where('created_at', '>=', $cutoff);
        }

        $totalSessions = (clone $sessionQuery)->count();
        $activeStudents = (clone $sessionQuery)->distinct('user_id')->count('user_id');
        $totalUserPrompts = (clone $messageQuery)->where('role', 'user')->count();
        $outOfScopeCount = (clone $messageQuery)->where('role', 'assistant')->where('is_out_of_scope', true)->count();
        $errorCount = (clone $messageQuery)->where('role', 'assistant')->where('is_error', true)->count();
        $avgLatencyMs = (int) round((clone $messageQuery)->where('role', 'assistant')->whereNotNull('response_time_ms')->avg('response_time_ms') ?? 0);

        $topTopics = (clone $messageQuery)
            ->where('role', 'user')
            ->whereNotNull('topic_tag')
            ->selectRaw('topic_tag, COUNT(*) as total')
            ->groupBy('topic_tag')
            ->orderByDesc('total')
            ->limit(5)
            ->get();

        $modelUsage = (clone $messageQuery)
            ->where('role', 'assistant')
            ->whereNotNull('model_name')
            ->selectRaw('provider, model_name, COUNT(*) as total, ROUND(AVG(response_time_ms)) as avg_ms, SUM(CASE WHEN is_error = 1 THEN 1 ELSE 0 END) as errors')
            ->groupBy('provider', 'model_name')
            ->orderByDesc('total')
            ->limit(4)
            ->get();

        return view('livewire.superadmin.components.chat-logs.chat-stats-overview', [
            'totalSessions' => $totalSessions,
            'activeStudents' => $activeStudents,
            'totalUserPrompts' => $totalUserPrompts,
            'outOfScopeCount' => $outOfScopeCount,
            'errorCount' => $errorCount,
            'avgLatencyMs' => $avgLatencyMs,
            'topTopics' => $topTopics,
            'modelUsage' => $modelUsage,
        ]);
    }
}