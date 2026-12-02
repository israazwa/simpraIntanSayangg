<?php

namespace App\Livewire\Superadmin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Layout;
use Livewire\Attributes\On;
use App\Models\AiConfig;

#[Layout('layouts.superadmin')]
class AiConfigIndex extends Component
{
    use WithPagination;

    public bool $isVerified = false;

    public function mount()
    {
        if (session()->has('ai_config_verified_until') && now()->timestamp < session('ai_config_verified_until')) {
            $this->isVerified = true;
        }
    }

    #[On('otp-verified')]
    public function handleOtpVerified()
    {
        $this->isVerified = true;
    }

    /**
     * Kunci kembali akses halaman Pengaturan AI
     */
    public function lockSession()
    {
        session()->forget(['ai_config_verified_until', 'superadmin_ai_otp', 'superadmin_ai_otp_expires']);
        $this->isVerified = false;
        session()->flash('message', 'Sesi Pengaturan AI berhasil dikunci kembali.');
    }

    public function openModal()
    {
        $this->dispatch('open-ai-modal');
    }

    public function edit($id)
    {
        $this->dispatch('edit-ai-modal', id: $id);
    }

    #[On('refreshAiConfigs')]
    public function refreshList()
    {
    }

    public function setActive($id)
    {
        $config = AiConfig::findOrFail($id);
        $config->update(['status' => 'active']);
        session()->flash('message', "Model AI {$config->name} berhasil diaktifkan.");
    }

    public function delete($id)
    {
        $config = AiConfig::findOrFail($id);
        if ($config->status === 'active') {
            session()->flash('error', 'Tidak dapat menghapus konfigurasi AI yang sedang aktif.');
            return;
        }

        $config->delete();
        session()->flash('message', 'Konfigurasi AI berhasil dihapus.');
    }

    public function render()
    {
        return view('livewire.superadmin.ai-config-index', [
            'configs' => $this->isVerified ? AiConfig::orderBy('status', 'asc')->latest()->paginate(10) : collect()
        ]);
    }
}