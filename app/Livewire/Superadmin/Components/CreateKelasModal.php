<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\Classes;
use App\Models\User;
use App\Models\University;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Gate;

class CreateKelasModal extends Component
{
    public string $classMode = 'new';
    public ?int $university_id = null;
    public ?int $user_id = null;
    public ?int $existing_class_id = null;
    public string $name = '';
    public string $description = '';

    public bool $isEditingClass = false;
    public string $edit_class_name = '';

    #[On('university-selected')]
    public function syncUniversity(int $universityId): void
    {
        $this->university_id = $universityId;
        $this->user_id = null;
        $this->existing_class_id = null;
        $this->isEditingClass = false;
    }

    #[On('dosen-selected')]
    public function syncDosen(int $universityId, int $dosenId): void
    {
        $this->university_id = $universityId;
        $this->user_id = $dosenId;
    }

    public function updatedUniversityId(): void
    {
        $this->user_id = null;
        $this->existing_class_id = null;
        $this->isEditingClass = false;
        $this->resetValidation();
    }

    public function updatedExistingClassId(): void
    {
        $this->isEditingClass = false;
        $this->resetValidation();
    }

    public function updatedClassMode(): void
    {
        $this->isEditingClass = false;
        $this->resetValidation();
    }

    public function startEditClass(): void
    {
        $this->validate([
            'existing_class_id' => 'required|exists:classes,id',
        ], [
            'existing_class_id.required' => 'Pilih kelas yang ingin diedit terlebih dahulu.',
        ]);

        $cls = Classes::findOrFail($this->existing_class_id);

        if ($cls->class_code === 'GST-Guest') {
            $this->addError('existing_class_id', 'Nama Kelas Guest SIMPRA dilindungi sistem dan tidak dapat diubah.');
            return;
        }

        $this->edit_class_name = $cls->name;
        $this->isEditingClass = true;
        $this->resetValidation();
    }

    public function cancelEditClass(): void
    {
        $this->isEditingClass = false;
        $this->edit_class_name = '';
        $this->resetValidation();
    }

    public function requestSaveClassEdit(): void
    {
        Gate::authorize('access-superadmin');

        $validated = $this->validate([
            'existing_class_id' => 'required|exists:classes,id',
            'edit_class_name' => 'required|string|max:255',
        ], [
            'edit_class_name.required' => 'Nama kelas wajib diisi.',
        ]);

        $cls = Classes::findOrFail($validated['existing_class_id']);

        if ($cls->class_code === 'GST-Guest') {
            $this->addError('existing_class_id', 'Kelas Guest SIMPRA dilindungi sistem.');
            return;
        }

        $this->dispatch(
            'request-edit-confirmation',
            entityType: 'kelas',
            entityId: $cls->id,
            entityTitle: "Ubah Nama Kelas: \"{$cls->name}\" → \"{$validated['edit_class_name']}\"",
            payload: [
                'university_id' => $this->university_id,
                'name' => $validated['edit_class_name'],
            ]
        );
    }

    #[On('edit-confirmed-success')]
    public function handleEditSuccess(): void
    {
        $this->isEditingClass = false;
        $this->edit_class_name = '';
    }

    private function generateUniqueClassCode(): string
    {
        do {
            $code = 'KLS-' . strtoupper(Str::random(5));
        } while (Classes::where('class_code', $code)->exists());

        return $code;
    }

    public function save(): void
    {
        Gate::authorize('access-superadmin');

        if ($this->classMode === 'existing') {
            $validated = $this->validate([
                'university_id' => 'required|exists:universities,id',
                'user_id' => 'required|exists:users,id',
                'existing_class_id' => 'required|exists:classes,id',
            ], [
                'university_id.required' => 'Perguruan Tinggi wajib dipilih.',
                'user_id.required' => 'Dosen Pengampu wajib dipilih.',
                'existing_class_id.required' => 'Silakan pilih kelas yang tersedia.',
            ]);

            $templateClass = Classes::findOrFail($validated['existing_class_id']);

            if ($templateClass->class_code === 'GST-Guest') {
                $templateClass->update([
                    'dosen_id' => $validated['user_id'],
                    'user_id' => $templateClass->user_id ?? $validated['user_id'],
                    'is_active' => true,
                ]);

                $this->reset(['existing_class_id']);
                $this->resetValidation();

                $this->dispatch('toast-notification', [
                    'type' => 'success',
                    'message' => 'Dosen pengampu berhasil ditugaskan ke Kelas Guest (GST-Guest)!',
                ]);
                $this->dispatch('close-wizard-modal');
                $this->dispatch('refresh-admin-data');
                return;
            }

            $alreadyHasSameClass = Classes::where('university_id', $validated['university_id'])
                ->where('name', $templateClass->name)
                ->where(function ($q) use ($validated) {
                    $q->where('dosen_id', $validated['user_id'])
                        ->orWhere('user_id', $validated['user_id']);
                })
                ->exists();

            if ($alreadyHasSameClass) {
                $this->addError('user_id', 'Dosen ini sudah memiliki kelas dengan nama tersebut.');
                return;
            }

            $generatedCode = $this->generateUniqueClassCode();

            Classes::create([
                'university_id' => $validated['university_id'],
                'user_id' => $validated['user_id'],
                'dosen_id' => $validated['user_id'],
                'name' => $templateClass->name,
                'description' => $templateClass->description,
                'class_code' => $generatedCode,
                'is_active' => true,
            ]);

            $this->reset(['existing_class_id']);
            $this->resetValidation();

            $this->dispatch('toast-notification', [
                'type' => 'success',
                'message' => "Kelas baru \"{$templateClass->name}\" untuk dosen berhasil dibuat (Kode: {$generatedCode})!",
            ]);
            $this->dispatch('close-wizard-modal');
            $this->dispatch('refresh-admin-data');
            return;
        }

        $validated = $this->validate([
            'university_id' => 'required|exists:universities,id',
            'user_id' => 'required|exists:users,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string|max:1000',
        ], [
            'university_id.required' => 'Perguruan Tinggi wajib dipilih.',
            'user_id.required' => 'Dosen Pengampu wajib dipilih.',
            'name.required' => 'Nama kelas / mata kuliah wajib diisi.',
        ]);

        $generatedCode = $this->generateUniqueClassCode();

        Classes::create([
            'university_id' => $validated['university_id'],
            'user_id' => $validated['user_id'],
            'dosen_id' => $validated['user_id'],
            'name' => trim($validated['name']),
            'description' => trim($validated['description']) ?: null,
            'class_code' => $generatedCode,
            'is_active' => true,
        ]);

        $this->reset(['name', 'description']);
        $this->resetValidation();

        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => "Kelas baru berhasil dibuat dengan Kode: {$generatedCode}",
        ]);
        $this->dispatch('close-wizard-modal');
        $this->dispatch('refresh-admin-data');
    }

    public function render()
    {
        $dosens = $this->university_id
            ? User::whereIn('role', ['dosen', 'admin'])->where('university_id', $this->university_id)->orderBy('name', 'asc')->get()
            : collect();

        $existingClasses = $this->university_id
            ? Classes::where(function ($q) {
                $q->where('university_id', $this->university_id)
                    ->orWhere('class_code', 'GST-Guest');
            })
                ->orderByRaw("CASE WHEN class_code = 'GST-Guest' THEN 0 ELSE 1 END")
                ->orderBy('name', 'asc')
                ->get()
            : collect();

        return view('livewire.superadmin.components.create-kelas-modal', [
            'universities' => University::orderBy('name', 'asc')->get(),
            'dosens' => $dosens,
            'existingClasses' => $existingClasses,
        ]);
    }
}