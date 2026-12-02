<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use Livewire\Attributes\On;
use App\Models\AiConfig;
use Illuminate\Support\Facades\Http;

class AiConfigTester extends Component
{
    public bool $showTester = false;
    public string $userPrompt = '';
    public array $chatHistory = [];
    public bool $isLoading = false;
    public ?AiConfig $activeConfig = null;

    #[On('open-ai-tester')]
    public function openTester()
    {
        $this->loadActiveConfig();
        $this->showTester = true;
    }

    #[On('refreshAiConfigs')]
    public function loadActiveConfig()
    {
        $this->activeConfig = AiConfig::where('status', 'active')->first();
    }

    public function closeTester()
    {
        $this->showTester = false;
        $this->chatHistory = [];
        $this->userPrompt = '';
    }

    public function sendMessage()
    {
        $this->validate([
            'userPrompt' => 'required|string|max:1000',
        ]);

        if (!$this->activeConfig) {
            $this->addError('userPrompt', 'Tidak ada konfigurasi AI yang aktif.');
            return;
        }

        $prompt = trim($this->userPrompt);
        $this->chatHistory[] = [
            'role' => 'user',
            'content' => $prompt,
            'time' => now()->format('H:i')
        ];

        $this->userPrompt = '';
        $this->isLoading = true;

        $this->processAiResponse($prompt);
    }

    public function processAiResponse(string $prompt)
    {
        $startTime = microtime(true);

        try {
            $responseMessage = $this->simulateAiResponse($prompt);
            $responseTime = number_format(microtime(true) - $startTime, 2);

            $this->chatHistory[] = [
                'role' => 'assistant',
                'content' => $responseMessage,
                'response_time' => $responseTime,
                'time' => now()->format('H:i')
            ];
        } catch (\Exception $e) {
            $responseTime = number_format(microtime(true) - $startTime, 2);
            $this->chatHistory[] = [
                'role' => 'error',
                'content' => 'Error API: ' . $e->getMessage(),
                'response_time' => $responseTime,
                'time' => now()->format('H:i')
            ];
        } finally {
            $this->isLoading = false;
        }
    }

    private function simulateAiResponse(string $prompt): string
    {
        $params = $this->activeConfig->parameters ?? [];
        $systemInstruction = $params['system_instruction'] ?? 'Anda adalah asisten AI SIMPRA.';
        $fallbackMessage = $params['fallback_message'] ?? 'Pertanyaan di luar konteks SIMPRA.';
        $apiKey = $this->activeConfig->api_key;

        if ($this->activeConfig->provider === 'gemini') {
            $endpoint = $this->activeConfig->api_endpoint
                ?: "https://generativelanguage.googleapis.com/v1beta/models/{$this->activeConfig->model_name}:generateContent?key={$apiKey}";

            $response = Http::timeout(30)->connectTimeout(15)->post($endpoint, [
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [
                            ['text' => "System Instruction: {$systemInstruction}\n\nUser Question: {$prompt}"]
                        ]
                    ]
                ],
                'generationConfig' => [
                    'temperature' => (float) ($params['temperature'] ?? 0.2),
                    'topP' => (float) ($params['top_p'] ?? 0.9),
                    'maxOutputTokens' => (int) ($params['max_tokens'] ?? 1000),
                ]
            ]);

            if ($response->successful()) {
                return $response->json('candidates.0.content.parts.0.text') ?? $fallbackMessage;
            }

            throw new \Exception($response->json('error.message') ?? 'Gagal me-response dari Gemini API.');
        }

        if (in_array($this->activeConfig->provider, ['openai', 'custom_api'])) {
            $endpoint = $this->activeConfig->api_endpoint ?: 'https://api.openai.com/v1/chat/completions';

            $response = Http::timeout(30)
                ->connectTimeout(15)
                ->withHeaders([
                    'Authorization' => 'Bearer ' . $apiKey,
                    'Content-Type' => 'application/json',
                ])
                ->post($endpoint, [
                    'model' => $this->activeConfig->model_name,
                    'messages' => [
                        ['role' => 'system', 'content' => $systemInstruction],
                        ['role' => 'user', 'content' => $prompt]
                    ],
                    'temperature' => (float) ($params['temperature'] ?? 0.2),
                    'top_p' => (float) ($params['top_p'] ?? 0.9),
                    'max_tokens' => (int) ($params['max_tokens'] ?? 1000),
                ]);

            if ($response->successful()) {
                return $response->json('choices.0.message.content') ?? $fallbackMessage;
            }

            throw new \Exception($response->json('error.message') ?? 'Gagal menghubungi OpenAI/Custom API.');
        }

        if ($this->activeConfig->provider === 'ollama') {
            $endpoint = $this->activeConfig->api_endpoint ?: 'http://localhost:11434/api/generate';

            $response = Http::timeout(60)->connectTimeout(10)->post($endpoint, [
                'model' => $this->activeConfig->model_name,
                'system' => $systemInstruction,
                'prompt' => $prompt,
                'stream' => false,
                'options' => [
                    'temperature' => (float) ($params['temperature'] ?? 0.2),
                    'top_p' => (float) ($params['top_p'] ?? 0.9),
                ]
            ]);

            if ($response->successful()) {
                return $response->json('response') ?? $fallbackMessage;
            }

            throw new \Exception('Gagal terhubung ke service Ollama Lokal.');
        }

        throw new \Exception("Provider '{$this->activeConfig->provider}' belum didukung.");
    }

    public function clearChat()
    {
        $this->chatHistory = [];
    }

    public function render()
    {
        return view('livewire.superadmin.components.ai-config-tester');
    }
}