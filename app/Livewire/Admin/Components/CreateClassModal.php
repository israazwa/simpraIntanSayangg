<?php

namespace App\Livewire\Admin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Classes;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;

class CreateClassModal extends Component
{
    public bool $isOpen = false;
    public string $name = '';
    public string $description = '';

    #[On('open-create-admin-class-modal')]
    public function openModal(): void
    {
        $this->reset(['name', 'description']);
        $this->resetValidation();
        $this->isOpen = true;
    }

    public function save(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        do {
            $generatedCode = 'KLS-' . strtoupper(Str::random(5));
        } while (Classes::where('class_code', $generatedCode)->exists());

        Classes::create([
            'university_id' => $user->university_id,
            'user_id' => $user->id,
            'dosen_id' => $user->id,
            'name' => $validated['name'],
            'description' => $validated['description'] ?? null,
            'class_code' => $generatedCode,
            'is_active' => true,
        ]);

        $this->isOpen = false;
        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Kelas baru berhasil dibuat!']);
        $this->dispatch('refresh-class-selector');
    }

    public function render()
    {
        return view('livewire.admin.components.create-class-modal');
    }
}