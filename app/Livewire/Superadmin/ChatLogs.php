<?php

namespace App\Livewire\Superadmin;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use Livewire\Attributes\Title;
use Livewire\Component;

#[Layout('layouts.superadmin')]
#[Title('Monitoring & Analitik Chat AI - SIMPRA')]
class ChatLogs extends Component
{
    public bool $isVerified = false;
    public string $search = '';
    public string $topicFilter = 'all';
    public string $scopeFilter = 'all';
    public string $dateRange = '30';

    public function mount(): void
    {
        $this->checkVerificationState();
    }

    protected function checkVerificationState(): void
    {
        $verifiedUntil = (int) session('chat_logs_verified_until', 0);
        $verifiedUserId = session('chat_logs_verified_user_id');

        $this->isVerified = ($verifiedUserId === Auth::id() && $verifiedUntil > now()->timestamp);
    }

    #[On('chat-logs-unlocked')]
    public function handleUnlocked(): void
    {
        $this->checkVerificationState();
    }

    public function lockPage(): void
    {
        session()->forget(['chat_logs_verified_until', 'chat_logs_verified_user_id']);
        $this->isVerified = false;
    }

    public function updatedSearch(): void
    {
        $this->dispatchFilterUpdate();
    }

    public function updatedTopicFilter(): void
    {
        $this->dispatchFilterUpdate();
    }

    public function updatedScopeFilter(): void
    {
        $this->dispatchFilterUpdate();
    }

    public function updatedDateRange(): void
    {
        $this->dispatchFilterUpdate();
    }

    public function resetFilters(): void
    {
        $this->reset(['search', 'topicFilter', 'scopeFilter']);
        $this->dateRange = '30';
        $this->dispatchFilterUpdate();
    }

    protected function dispatchFilterUpdate(): void
    {
        $this->dispatch(
            'chat-logs-filter-updated',
            search: $this->search,
            topic: $this->topicFilter,
            scope: $this->scopeFilter,
            days: $this->dateRange
        );
    }

    public function openExportModal(): void
    {
        if (!$this->isVerified) {
            return;
        }

        $this->dispatch(
            'open-chat-export-modal',
            search: $this->search,
            topic: $this->topicFilter,
            scope: $this->scopeFilter,
            days: $this->dateRange
        );
    }

    public function render()
    {
        return view('livewire.superadmin.chat-logs');
    }
}