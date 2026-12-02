<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\AiConfig;
use Illuminate\Support\Facades\DB;

class AiConfigModal extends Component
{
    public bool $showModal = false;
    public bool $isEdit = false;
    public ?int $configId = null;

    public string $name = '';
    public string $provider = 'gemini';
    public string $model_name = '';
    public ?string $api_endpoint = '';
    public ?string $api_key = '';
    public string $status = 'standby';

    public string $system_instruction = '';
    public float $temperature = 0.2;
    public float $top_p = 0.9;
    public int $max_tokens = 1000;
    public string $fallback_message = 'Maaf, pertanyaan Anda di luar konteks materi SIMPRA.';

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'provider' => 'required|string|in:openai,gemini,anthropic,ollama,custom_api',
            'model_name' => 'required|string|max:255',
            'api_endpoint' => 'nullable|url',
            'api_key' => 'nullable|string',
            'status' => 'required|in:active,standby',
            'system_instruction' => 'nullable|string',
            'temperature' => 'required|numeric|min:0|max:2',
            'top_p' => 'required|numeric|min:0|max:1',
            'max_tokens' => 'required|integer|min:1',
            'fallback_message' => 'nullable|string',
        ];
    }

    #[On('open-ai-modal')]
    public function openModal()
    {
        $this->resetForm();
        $this->isEdit = false;
        $this->showModal = true;
    }

    #[On('edit-ai-modal')]
    public function editModal($id)
    {
        $this->resetForm();
        $config = AiConfig::findOrFail($id);

        $this->configId = $config->id;
        $this->name = $config->name;
        $this->provider = $config->provider;
        $this->model_name = $config->model_name;
        $this->api_endpoint = $config->api_endpoint;
        $this->api_key = $config->api_key;
        $this->status = $config->status;

        $params = $config->parameters ?? [];
        $this->system_instruction = $params['system_instruction'] ?? '';
        $this->temperature = $params['temperature'] ?? 0.2;
        $this->top_p = $params['top_p'] ?? 0.9;
        $this->max_tokens = $params['max_tokens'] ?? 1000;
        $this->fallback_message = $params['fallback_message'] ?? '';

        $this->isEdit = true;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    public function resetForm()
    {
        $this->reset(['configId', 'isEdit', 'name', 'provider', 'model_name', 'api_endpoint', 'api_key', 'status', 'system_instruction', 'temperature', 'top_p', 'max_tokens', 'fallback_message']);
        $this->resetValidation();
    }

    public function save()
    {
        $this->validate();

        $parameters = [
            'system_instruction' => $this->system_instruction,
            'temperature' => (float) $this->temperature,
            'top_p' => (float) $this->top_p,
            'max_tokens' => (int) $this->max_tokens,
            'fallback_message' => $this->fallback_message,
        ];

        DB::transaction(function () use ($parameters) {
            $data = [
                'name' => $this->name,
                'provider' => $this->provider,
                'model_name' => $this->model_name,
                'api_endpoint' => $this->api_endpoint,
                'status' => $this->status,
                'parameters' => $parameters,
            ];

            if (!empty($this->api_key)) {
                $data['api_key'] = $this->api_key;
            }

            if ($this->isEdit && $this->configId) {
                $config = AiConfig::findOrFail($this->configId);
                $config->update($data);
            } else {
                AiConfig::create($data);
            }
        });

        session()->flash('message', 'Konfigurasi AI berhasil disimpan.');
        $this->dispatch('refreshAiConfigs');
        $this->closeModal();
    }

    public function render()
    {
        return view('livewire.superadmin.components.ai-config-modal');
    }
}