<?php

namespace App\Livewire\Superadmin\Components\VrSetting;

use App\Models\VrModule;
use Illuminate\Support\Facades\Gate;
use Livewire\Attributes\On;
use Livewire\Component;

class ModuleFormModal extends Component
{
    public bool $isOpen = false;
    public ?int $moduleId = null;

    public string $title = '';
    public string $description = '';
    public string $vr_url = '';
    public string $materi_url = '';
    public bool $is_active = true;

    #[On('open-vr-module-form')]
    public function openForm(?int $moduleId = null): void
    {
        Gate::authorize('access-superadmin');
        $this->resetValidation();

        if ($moduleId) {
            $module = VrModule::findOrFail($moduleId);
            $this->moduleId = $module->id;
            $this->title = $module->title;
            $this->description = $module->description ?? '';
            $this->vr_url = $module->vr_url;
            $this->materi_url = $module->materi_url ?? '';
            $this->is_active = (bool) $module->is_active;
        } else {
            $this->reset(['moduleId', 'title', 'description', 'vr_url', 'materi_url']);
            $this->is_active = true;
        }

        $this->isOpen = true;
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
        $this->reset(['moduleId', 'title', 'description', 'vr_url', 'materi_url']);
        $this->is_active = true;
        $this->resetValidation();
    }

    public function save(): void
    {
        Gate::authorize('access-superadmin');

        $validated = $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:2000',
            'vr_url' => [
                'required',
                'string',
                'max:500',
                function ($attribute, $value, $fail) {
                    $isValidRelative = str_starts_with($value, '/');
                    $isValidHttp = filter_var($value, FILTER_VALIDATE_URL) && in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true);
                    if (!$isValidRelative && !$isValidHttp) {
                        $fail('URL VR harus berupa URL http/https yang valid atau path relatif (diawali /).');
                    }
                }
            ],
            'materi_url' => [
                'nullable',
                'string',
                'max:500',
                function ($attribute, $value, $fail) {
                    if (empty($value)) {
                        return;
                    }
                    $isValidRelative = str_starts_with($value, '/');
                    $isValidHttp = filter_var($value, FILTER_VALIDATE_URL) && in_array(parse_url($value, PHP_URL_SCHEME), ['http', 'https'], true);
                    if (!$isValidRelative && !$isValidHttp) {
                        $fail('URL Materi harus berupa URL http/https yang valid atau path relatif (diawali /).');
                    }
                }
            ],
            'is_active' => 'boolean',
        ], [
            'title.required' => 'Judul modul VR wajib diisi.',
            'vr_url.required' => 'URL simulasi WebVR wajib diisi.',
        ]);

        $payload = [
            'title' => trim($validated['title']),
            'description' => trim($validated['description']) ?: null,
            'vr_url' => trim($validated['vr_url']),
            'materi_url' => trim($validated['materi_url']) ?: null,
            'is_active' => $validated['is_active'],
        ];

        if ($this->moduleId) {
            $module = VrModule::findOrFail($this->moduleId);
            $module->update($payload);
            $msg = "Modul VR \"{$module->title}\" berhasil diperbarui!";
        } else {
            $module = VrModule::create($payload);
            $msg = "Modul VR \"{$module->title}\" berhasil ditambahkan!";
        }

        $this->closeModal();
        $this->dispatch('refresh-vr-modules');
        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => $msg,
        ]);
    }

    public function render()
    {
        return view('livewire.superadmin.components.vr-setting.module-form-modal');
    }
}