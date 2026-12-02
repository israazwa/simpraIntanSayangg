<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\University;
use Illuminate\Support\Facades\Gate;

class CreateUnivModal extends Component
{
    public string $univMode = 'existing'; // 'existing' | 'new'
    public ?int $selected_university_id = null;
    public string $name = '';

    // State Edit Nama Univ Terdaftar
    public bool $isEditingUniv = false;
    public string $edit_univ_name = '';

    public function updatedUnivMode(): void
    {
        $this->isEditingUniv = false;
        $this->edit_univ_name = '';
        $this->resetValidation();
    }

    public function updatedSelectedUniversityId(): void
    {
        $this->isEditingUniv = false;
        $this->edit_univ_name = '';
        $this->resetValidation();
    }

    public function startEditUniv(): void
    {
        $this->validate([
            'selected_university_id' => 'required|exists:universities,id',
        ], [
            'selected_university_id.required' => 'Pilih Perguruan Tinggi yang ingin diedit.',
        ]);

        $univ = University::findOrFail($this->selected_university_id);
        $this->edit_univ_name = $univ->name;
        $this->isEditingUniv = true;
        $this->resetValidation();
    }

    public function cancelEditUniv(): void
    {
        $this->isEditingUniv = false;
        $this->edit_univ_name = '';
        $this->resetValidation();
    }

    public function requestSaveUnivEdit(): void
    {
        Gate::authorize('access-superadmin');

        $validated = $this->validate([
            'selected_university_id' => 'required|exists:universities,id',
            'edit_univ_name' => 'required|string|max:255|unique:universities,name,' . $this->selected_university_id,
        ], [
            'edit_univ_name.required' => 'Nama Perguruan Tinggi wajib diisi.',
            'edit_univ_name.unique' => 'Nama Perguruan Tinggi tersebut sudah digunakan.',
        ]);

        $univ = University::findOrFail($validated['selected_university_id']);

        $this->dispatch(
            'request-edit-confirmation',
            entityType: 'university',
            entityId: $univ->id,
            entityTitle: "Ubah Perguruan Tinggi: \"{$univ->name}\" → \"{$validated['edit_univ_name']}\"",
            payload: ['name' => $validated['edit_univ_name']]
        );
    }

    #[On('edit-confirmed-success')]
    public function handleEditSuccess(): void
    {
        $this->isEditingUniv = false;
        $this->edit_univ_name = '';
    }

    public function proceed(): void
    {
        Gate::authorize('access-superadmin');

        if ($this->univMode === 'existing') {
            $validated = $this->validate([
                'selected_university_id' => 'required|exists:universities,id',
            ], [
                'selected_university_id.required' => 'Silakan pilih Perguruan Tinggi terlebih dahulu.',
            ]);

            $this->dispatch('university-selected', universityId: (int) $validated['selected_university_id']);
            $this->dispatch('wizard-go-step', step: 2);
            return;
        }

        $validated = $this->validate([
            'name' => 'required|string|max:255|unique:universities,name',
        ], [
            'name.required' => 'Nama Perguruan Tinggi baru wajib diisi.',
            'name.unique' => 'Perguruan Tinggi tersebut sudah terdaftar.',
        ]);

        $univ = University::create(['name' => trim($validated['name'])]);

        $this->selected_university_id = $univ->id;
        $this->univMode = 'existing';
        $this->reset(['name']);
        $this->resetValidation();

        $this->dispatch('toast-notification', ['type' => 'success', 'message' => 'Universitas baru berhasil ditambahkan!']);
        $this->dispatch('university-selected', universityId: $univ->id);
        $this->dispatch('wizard-go-step', step: 2);
        $this->dispatch('refresh-admin-data');
    }

    public function render()
    {
        return view('livewire.superadmin.components.create-univ-modal', [
            'universities' => University::orderBy('name', 'asc')->get(),
        ]);
    }
}