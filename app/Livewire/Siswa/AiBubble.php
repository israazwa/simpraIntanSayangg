<?php

namespace App\Livewire\Siswa;

use App\Models\AiChatMessage;
use App\Models\AiChatSession;
use App\Models\AiConfig;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Livewire\Attributes\On;
use Livewire\Component;

class AiBubble extends Component
{
    public bool $isOpen = false;
    public bool $isTyping = false;
    public bool $isResumedSession = false;
    public ?int $sessionId = null;
    public array $messages = [];

    protected $listeners = [
        'send-ai-message' => 'handleSendMessage',
        'clear-ai-chat' => 'clearChat',
        'close-ai-modal' => 'closeModal',
    ];

    public function mount(): void
    {
        $this->loadLastSession();
    }

    protected function getWelcomeMessage(): array
    {
        return [
            'id' => 'welcome_msg',
            'role' => 'assistant',
            'content' => 'Halo! Saya SIMPRA Assistant, asisten belajar AI kamu. Ada materi pembelajaran yang ingin kamu diskusikan hari ini?',
            'time' => now()->format('H:i'),
        ];
    }

    public function loadLastSession(): void
    {
        $userId = Auth::id();

        if (!$userId) {
            $this->isResumedSession = false;
            $this->messages = [$this->getWelcomeMessage()];
            return;
        }

        $activeSession = AiChatSession::where('user_id', $userId)
            ->where('is_active', true)
            ->latest('last_message_at')
            ->latest('id')
            ->first();

        if ($activeSession) {
            $this->sessionId = $activeSession->id;

            $savedMessages = AiChatMessage::where('session_id', $activeSession->id)
                ->orderBy('id', 'asc')
                ->limit(50)
                ->get(['id', 'role', 'content', 'created_at']);

            if ($savedMessages->isNotEmpty()) {
                $this->isResumedSession = true;
                $this->messages = array_merge(
                    [$this->getWelcomeMessage()],
                    $savedMessages->map(fn($msg) => [
                        'id' => 'db_' . $msg->id,
                        'role' => $msg->role,
                        'content' => $msg->content,
                        'time' => $msg->created_at ? $msg->created_at->format('H:i') : now()->format('H:i'),
                    ])->all()
                );
                return;
            }
        }

        $this->sessionId = null;
        $this->isResumedSession = false;
        $this->messages = [$this->getWelcomeMessage()];
    }

    protected function resolveActiveSession(int $userId, string $firstPrompt): AiChatSession
    {
        if ($this->sessionId) {
            $existing = AiChatSession::where('id', $this->sessionId)
                ->where('user_id', $userId)
                ->first();

            if ($existing) {
                return $existing;
            }
        }

        $session = AiChatSession::create([
            'user_id' => $userId,
            'class_id' => session('active_class_id'),
            'title' => Str::limit($firstPrompt, 120),
            'last_message_preview' => Str::limit($firstPrompt, 200),
            'message_count' => 0,
            'is_active' => true,
            'last_message_at' => now(),
        ]);

        $this->sessionId = $session->id;

        return $session;
    }

    public function toggleModal(): void
    {
        $this->isOpen = !$this->isOpen;
        if ($this->isOpen) {
            $this->dispatch('ai-modal-opened');
        }
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
    }

    public function clearChat(): void
    {
        $userId = Auth::id();

        if ($userId) {
            AiChatSession::where('user_id', $userId)
                ->where('is_active', true)
                ->update(['is_active' => false]);
        }

        $this->sessionId = null;
        $this->isResumedSession = false;
        $this->messages = [$this->getWelcomeMessage()];
        $this->isTyping = false;
    }

    public function handleSendMessage(string $prompt, bool $isQuickPrompt = false): void
    {
        $prompt = trim($prompt);
        if ($prompt === '' || $this->isTyping) {
            return;
        }

        $userId = Auth::id();
        $topicTag = $this->detectTopicTag($prompt);
        $msgId = uniqid('msg_');

        if ($userId) {
            $session = $this->resolveActiveSession($userId, $prompt);

            $savedUserMsg = AiChatMessage::create([
                'session_id' => $session->id,
                'user_id' => $userId,
                'role' => 'user',
                'content' => $prompt,
                'topic_tag' => $topicTag,
                'is_quick_prompt' => $isQuickPrompt,
            ]);

            $session->update([
                'last_message_preview' => Str::limit($prompt, 200),
                'message_count' => $session->message_count + 1,
                'last_message_at' => now(),
            ]);

            $msgId = 'db_' . $savedUserMsg->id;
        }

        $this->messages[] = [
            'id' => $msgId,
            'role' => 'user',
            'content' => $prompt,
            'time' => now()->format('H:i'),
        ];

        $this->isTyping = true;
        $this->dispatch('scroll-ai-chat');

        $this->dispatch('process-ai-response', prompt: $prompt, topicTag: $topicTag);
    }

    protected function detectTopicTag(string $text): string
    {
        $lower = Str::lower($text);

        $keywords = [
            'Retensio Plasenta' => ['retensio', 'tertahan', 'sisa plasenta', 'perdarahan'],
            'Manual Plasenta' => ['manual plasenta', 'pelepasan plasenta', 'eksplorasi', 'obstetric hand'],
            'Anatomi Plasenta' => ['plasenta', 'kotiledon', 'vili korialis', 'tali pusat', 'desidua'],
            'Anatomi Uterus' => ['uterus', 'rahim', 'fundus', 'miometrium', 'endometrium', 'perimetrium'],
            'Anatomi Pelvis' => ['pelvis', 'panggul', 'jalan lahir', 'simfisis', 'promontorium', 'carus'],
            'Latihan Kasus & Kuis' => ['soal', 'kasus', 'kuis', 'quiz', 'rasional', 'latihan'],
        ];

        foreach ($keywords as $tag => $terms) {
            foreach ($terms as $term) {
                if (str_contains($lower, $term)) {
                    return $tag;
                }
            }
        }

        return 'Diskusi Umum Materi';
    }

    protected function detectOutOfScope(string $reply): bool
    {
        $lower = Str::lower($reply);
        $rejectionSignals = [
            'di luar topik',
            'di luar konteks',
            'hanya dapat membantu',
            'tidak berkaitan dengan materi',
            'maaf, saya tidak dapat menjawab',
            'fokus pada materi',
        ];

        foreach ($rejectionSignals as $signal) {
            if (str_contains($lower, $signal)) {
                return true;
            }
        }

        return false;
    }

    protected function parseConfigParameters($rawParameters): array
    {
        if (is_array($rawParameters)) {
            return $rawParameters;
        }

        if (is_string($rawParameters) && trim($rawParameters) !== '') {
            $decoded = json_decode($rawParameters, true);
            if (is_string($decoded)) {
                $decoded = json_decode($decoded, true);
            }
            if (is_array($decoded)) {
                return $decoded;
            }
        }

        return [];
    }

    #[On('process-ai-response')]
    public function generateAiResponse(string $prompt, ?string $topicTag = null): void
    {
        $startTime = microtime(true);
        $config = AiConfig::where('status', 'active')->latest('updated_at')->first();
        $isError = false;
        $provider = null;
        $model = null;

        if (!$config) {
            $reply = 'Konfigurasi AI dengan status "active" belum ditemukan di database.';
            $isError = true;
            $this->finalizeAssistantMessage($reply, null, null, null, $topicTag, $isError, $startTime);
            return;
        }

        $provider = strtolower(trim($config->provider ?? 'openai'));
        $model = $config->model_name ?? 'gpt-4o';

        try {
            $baseUrl = rtrim($config->api_endpoint ?? '', '/');
            $apiKey = $config->api_key;
            $params = $this->parseConfigParameters($config->parameters);

            $rawInstruction = $params['system_instruction']
                ?? $params['system_prompt']
                ?? $params['instruction']
                ?? $params['context']
                ?? '';

            $rawInstruction = trim((string) $rawInstruction);

            $finalSystemInstruction = $rawInstruction !== ''
                ? "INSTRUKSI UTAMA & BATASAN KONTEKS (WAJIB DIPATUHI SEPENUHNYA):\n{$rawInstruction}\n\nATURAN KETAT: Jawab pertanyaan pengguna HANYA berdasarkan konteks dan batasan instruksi di atas. Jika pertanyaan pengguna berada di luar topik atau melanggar batasan instruksi tersebut, tolak dengan sopan dan arahkan kembali ke topik pembelajaran yang sesuai."
                : "Kamu adalah SIMPRA Assistant, asisten pembelajaran virtual yang membantu siswa memahami materi.";

            $temperature = isset($params['temperature']) ? (float) $params['temperature'] : 0.7;
            $topP = isset($params['top_p']) ? (float) $params['top_p'] : 0.9;
            $maxTokens = isset($params['max_tokens']) ? (int) $params['max_tokens'] : 1000;
            $frequencyPenalty = isset($params['frequency_penalty']) ? (float) $params['frequency_penalty'] : null;
            $presencePenalty = isset($params['presence_penalty']) ? (float) $params['presence_penalty'] : null;

            if ($baseUrl === '') {
                if ($provider === 'gemini') {
                    $baseUrl = 'https://generativelanguage.googleapis.com/v1beta';
                } elseif ($provider === 'anthropic') {
                    $baseUrl = 'https://api.anthropic.com/v1';
                } else {
                    $baseUrl = 'https://api.openai.com/v1';
                }
            }

            $recentHistory = array_slice($this->messages, -6);
            $request = Http::timeout(30)->acceptJson();

            if ($provider === 'gemini' || str_contains($baseUrl, 'generativelanguage.googleapis.com')) {
                $targetUrl = str_contains($baseUrl, ':generateContent')
                    ? $baseUrl
                    : "{$baseUrl}/models/{$model}:generateContent";

                if (!empty($apiKey)) {
                    $targetUrl .= (str_contains($targetUrl, '?') ? '&' : '?') . 'key=' . $apiKey;
                }

                $geminiContents = [];
                foreach ($recentHistory as $msg) {
                    if (($msg['id'] ?? '') === 'welcome_msg') {
                        continue;
                    }
                    $geminiContents[] = [
                        'role' => $msg['role'] === 'assistant' ? 'model' : 'user',
                        'parts' => [['text' => $msg['content']]],
                    ];
                }

                $geminiPayload = [
                    'system_instruction' => [
                        'parts' => [['text' => $finalSystemInstruction]],
                    ],
                    'contents' => $geminiContents,
                    'generationConfig' => [
                        'temperature' => $temperature,
                        'topP' => $topP,
                        'maxOutputTokens' => $maxTokens,
                    ],
                ];

                $response = $request->post($targetUrl, $geminiPayload);

                if ($response->successful()) {
                    $reply = $response->json()['candidates'][0]['content']['parts'][0]['text']
                        ?? 'Tidak ada balasan dari Gemini.';
                } else {
                    $isError = true;
                    $errorMsg = $response->json()['error']['message'] ?? $response->body();
                    $reply = "Gagal menghubungi Gemini ({$response->status()}): {$errorMsg}";
                }
            } elseif ($provider === 'anthropic' || str_contains($baseUrl, 'api.anthropic.com')) {
                $targetUrl = str_contains($baseUrl, '/messages') ? $baseUrl : "{$baseUrl}/messages";

                $anthropicMessages = [];
                foreach ($recentHistory as $msg) {
                    if (($msg['id'] ?? '') === 'welcome_msg') {
                        continue;
                    }
                    $anthropicMessages[] = [
                        'role' => $msg['role'],
                        'content' => $msg['content'],
                    ];
                }

                $response = $request->withHeaders([
                    'x-api-key' => $apiKey,
                    'anthropic-version' => '2023-06-01',
                ])->post($targetUrl, [
                            'model' => $model,
                            'system' => $finalSystemInstruction,
                            'messages' => $anthropicMessages,
                            'temperature' => $temperature,
                            'top_p' => $topP,
                            'max_tokens' => $maxTokens,
                        ]);

                if ($response->successful()) {
                    $reply = $response->json()['content'][0]['text'] ?? 'Tidak ada balasan dari Anthropic.';
                } else {
                    $isError = true;
                    $errorMsg = $response->json()['error']['message'] ?? $response->status();
                    $reply = "Gagal menghubungi Anthropic ({$response->status()}): {$errorMsg}";
                }
            } else {
                if (!empty($apiKey)) {
                    $request = $request->withToken($apiKey);
                }

                if (str_contains($baseUrl, '/chat/completions') || str_contains($baseUrl, '/api/chat')) {
                    $targetUrl = $baseUrl;
                } elseif ($provider === 'ollama') {
                    $targetUrl = $baseUrl . '/api/chat';
                } else {
                    $targetUrl = $baseUrl . '/chat/completions';
                }

                $formattedMessages = [
                    [
                        'role' => 'system',
                        'content' => $finalSystemInstruction,
                    ],
                ];

                foreach ($recentHistory as $msg) {
                    if (($msg['id'] ?? '') === 'welcome_msg') {
                        continue;
                    }
                    $formattedMessages[] = [
                        'role' => $msg['role'],
                        'content' => $msg['content'],
                    ];
                }

                $payload = [
                    'model' => $model,
                    'messages' => $formattedMessages,
                    'temperature' => $temperature,
                    'top_p' => $topP,
                    'max_tokens' => $maxTokens,
                    'stream' => false,
                ];

                if ($frequencyPenalty !== null) {
                    $payload['frequency_penalty'] = $frequencyPenalty;
                }
                if ($presencePenalty !== null) {
                    $payload['presence_penalty'] = $presencePenalty;
                }

                $response = $request->post($targetUrl, $payload);

                if ($response->successful()) {
                    $data = $response->json();
                    $reply = $data['choices'][0]['message']['content']
                        ?? $data['message']['content']
                        ?? $data['reply']
                        ?? $data['response']
                        ?? 'Format respons dari server AI tidak dikenali.';
                } else {
                    $isError = true;
                    $errorMsg = $response->json()['error']['message'] ?? $response->status();
                    $reply = "Server AI merespons dengan error ({$response->status()}): {$errorMsg}";
                }
            }
        } catch (\Throwable $e) {
            $isError = true;
            $reply = 'Terjadi kesalahan koneksi AI: ' . $e->getMessage();
        }

        $this->finalizeAssistantMessage(
            trim($reply),
            $config->id,
            $provider,
            $model,
            $topicTag,
            $isError,
            $startTime
        );
    }

    protected function finalizeAssistantMessage(
        string $reply,
        ?int $aiConfigId,
        ?string $provider,
        ?string $model,
        ?string $topicTag,
        bool $isError,
        float $startTime
    ): void {
        $userId = Auth::id();
        $responseTimeMs = (int) round((microtime(true) - $startTime) * 1000);
        $isOutOfScope = !$isError && $this->detectOutOfScope($reply);
        $msgId = uniqid('msg_');

        if ($userId && $this->sessionId) {
            $savedAssistantMsg = AiChatMessage::create([
                'session_id' => $this->sessionId,
                'user_id' => $userId,
                'ai_config_id' => $aiConfigId,
                'role' => 'assistant',
                'content' => $reply,
                'provider' => $provider,
                'model_name' => $model,
                'topic_tag' => $topicTag,
                'is_out_of_scope' => $isOutOfScope,
                'is_error' => $isError,
                'response_time_ms' => $responseTimeMs,
            ]);

            AiChatSession::where('id', $this->sessionId)->update([
                'last_message_preview' => Str::limit(strip_tags($reply), 200),
                'message_count' => AiChatMessage::where('session_id', $this->sessionId)->count(),
                'last_message_at' => now(),
            ]);

            $msgId = 'db_' . $savedAssistantMsg->id;
        }

        $this->messages[] = [
            'id' => $msgId,
            'role' => 'assistant',
            'content' => $reply,
            'time' => now()->format('H:i'),
        ];

        $this->isTyping = false;
        $this->dispatch('scroll-ai-chat');
    }

    public function render()
    {
        return view('livewire.siswa.ai-bubble');
    }
}