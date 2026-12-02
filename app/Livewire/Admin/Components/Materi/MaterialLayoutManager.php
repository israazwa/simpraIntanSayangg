<?php

namespace App\Livewire\Admin\Components\Materi;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\LearningLayout;
use App\Models\Material;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class MaterialLayoutManager extends Component
{
    // State Hapus Item Layout
    public bool $isDeleteOpen = false;
    public ?int $deletingLayoutId = null;
    public string $deletingTitle = '';
    public string $verificationCode = '';
    public string $userVerificationInput = '';

    // Event Listener untuk Re-render Otomatis
    #[On('refresh-materi-page')]
    public function refreshLayouts(): void
    {
    }

    // --- MANAJEMEN URUTAN DENGAN DRAG AND DROP ---
    public function updateOrder(array $orderedIds): void
    {
        $activeClassId = session('active_class_id');

        foreach ($orderedIds as $position => $id) {
            LearningLayout::where('id', $id)
                ->where('class_id', $activeClassId)
                ->update(['order_position' => $position + 1]);
        }

        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Urutan alur pembelajaran berhasil diperbarui!']);
    }

    // --- MANAJEMEN HAPUS ITEM ---
    public function confirmDelete(int $layoutId): void
    {
        $layout = LearningLayout::with('learnable')->findOrFail($layoutId);
        $this->deletingLayoutId = $layout->id;
        $this->deletingTitle = $layout->learnable->title ?? 'Materi/Kuis';

        // Buat kode verifikasi awal SECARA LANGSUNG sebelum modal dibuka
        $this->generateNewVerificationCode();
        $this->isDeleteOpen = true;
    }

    public function generateNewVerificationCode(): void
    {
        // Selalu hasilkan 4 karakter acak huruf kapital & reset input pengguna
        $this->verificationCode = strtoupper(Str::random(4));
        $this->userVerificationInput = '';
        $this->resetValidation('userVerificationInput');
    }

    public function deleteItem(): void
    {
        if (strtoupper(trim($this->userVerificationInput)) !== $this->verificationCode) {
            $this->addError('userVerificationInput', 'Kode verifikasi tidak cocok!');
            return;
        }

        $layout = LearningLayout::with('learnable')->findOrFail($this->deletingLayoutId);

        if ($layout->learnable) {
            if ($layout->learnable_type === Material::class && $layout->learnable->file_path) {
                if (Storage::disk('public')->exists($layout->learnable->file_path)) {
                    Storage::disk('public')->delete($layout->learnable->file_path);
                }
            }
            $layout->learnable->delete();
        }

        $layout->delete();

        $this->isDeleteOpen = false;
        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Item berhasil dihapus!']);

        // Tembakkan event global untuk re-render layout dan update FAB secara simultan
        $this->dispatch('refresh-materi-page');
        $this->dispatch('refresh-fab');
        $this->dispatch('quiz-deleted');
    }

    public function render()
    {
        $activeClassId = session('active_class_id');

        $layouts = LearningLayout::query()
            ->where('class_id', $activeClassId)
            ->with('learnable')
            ->orderBy('order_position', 'asc')
            ->get();

        return view('livewire.admin.components.materi.material-layout-manager', [
            'layouts' => $layouts
        ]);
    }
}