<?php

namespace App\Livewire\Superadmin\Components\ChatLogs;

use App\Models\AiChatSession;
use Livewire\Attributes\On;
use Livewire\Component;
use Livewire\WithPagination;

class ChatSessionTable extends Component
{
    use WithPagination;

    public string $search = '';
    public string $topic = 'all';
    public string $scope = 'all';
    public string $days = '30';

    public function mount(string $search = '', string $topic = 'all', string $scope = 'all', string $days = '30'): void
    {
        $this->search = $search;
        $this->topic = $topic;
        $this->scope = $scope;
        $this->days = $days;
    }

    #[On('chat-logs-filter-updated')]
    public function applyFilters(string $search = '', string $topic = 'all', string $scope = 'all', string $days = '30'): void
    {
        $this->search = $search;
        $this->topic = $topic;
        $this->scope = $scope;
        $this->days = $days;
        $this->resetPage();
    }

    public function inspectSession(int $sessionId): void
    {
        $this->dispatch('open-chat-detail-modal', sessionId: $sessionId);
    }

    public function deleteSession(int $sessionId): void
    {
        AiChatSession::where('id', $sessionId)->delete();
        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => 'Riwayat sesi percakapan berhasil dihapus.'
        ]);
    }

    public function render()
    {
        $query = AiChatSession::query()
            ->with(['user:id,name,nim,email'])
            ->withCount([
                'messages as out_of_scope_count' => fn($q) => $q->where('is_out_of_scope', true),
                'messages as error_count' => fn($q) => $q->where('is_error', true),
            ]);

        if ($this->days !== 'all' && is_numeric($this->days)) {
            $query->where('last_message_at', '>=', now()->subDays((int) $this->days));
        }

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $query->where(function ($q) use ($term) {
                $q->where('title', 'like', $term)
                    ->orWhere('last_message_preview', 'like', $term)
                    ->orWhereHas('user', fn($u) => $u->where('name', 'like', $term)->orWhere('nim', 'like', $term));
            });
        }

        if ($this->topic !== 'all') {
            $query->whereHas('messages', fn($m) => $m->where('topic_tag', $this->topic));
        }

        if ($this->scope === 'out_of_scope') {
            $query->whereHas('messages', fn($m) => $m->where('is_out_of_scope', true));
        } elseif ($this->scope === 'error') {
            $query->whereHas('messages', fn($m) => $m->where('is_error', true));
        } elseif ($this->scope === 'quick_prompt') {
            $query->whereHas('messages', fn($m) => $m->where('is_quick_prompt', true));
        }

        $sessions = $query->orderByDesc('last_message_at')->paginate(12);

        return view('livewire.superadmin.components.chat-logs.chat-session-table', [
            'sessions' => $sessions,
        ]);
    }
}