<?php

namespace App\Livewire\Siswa;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Models\AiConfig;
use App\Models\AiChatSession;
use App\Models\AiChatMessage;
use App\Models\QuizAttemptAnswer;
use App\Models\PracticalEvaluation;

#[Layout('layouts.app')]
class TanyaChatbot extends Component
{
    public ?int $sessionId = null;
    public ?int $classId = null;
    public string $contextType = 'general';
    public ?int $contextId = null;

    public string $contextTitle = '';
    public string $contextSummary = '';
    public string $contextFeedback = '';
    public string $messageInput = '';
    public bool $isSending = false;

    public function mount()
    {
        $this->classId = session('active_class_id');
        $type = request()->query('type', 'general');
        $id = request()->query('id');
        $prompt = request()->query('prompt', '');

        $this->contextType = $type;
        $this->contextId = $id ? (int) $id : null;

        $this->loadContext();
        $this->initSession();

        if (!empty($prompt) && AiChatMessage::where('session_id', $this->sessionId)->count() === 0) {
            $this->messageInput = $prompt;
            $this->sendMessage(false);
        }
    }

    protected function loadContext(): void
    {
        $userId = Auth::id();

        if ($this->contextType === 'quiz' && $this->contextId) {
            $answer = QuizAttemptAnswer::with(['question.quiz', 'attempt'])
                ->where('id', $this->contextId)
                ->whereHas('attempt', fn($q) => $q->where('user_id', $userId))
                ->first();

            if ($answer) {
                $this->classId = $answer->question->quiz->class_id ?? $this->classId;
                $this->contextTitle = 'Umpan Balik AI - ' . ($answer->question->quiz->title ?? 'Kuis');
                $this->contextSummary = strip_tags($answer->question->question_text ?? '');
                $this->contextFeedback = trim(
                    'Jawaban kamu: ' . ($answer->answer_text ?? '-') . "\n" .
                    'Status/Skor: ' . ($answer->score_given ?? 0) . "\n" .
                    'Umpan Balik AI: ' . ($answer->feedback ?? 'Jawaban pilihan ganda belum tepat.')
                );
            }
        } elseif ($this->contextType === 'practical' && $this->contextId) {
            $eval = PracticalEvaluation::where('id', $this->contextId)
                ->where('user_id', $userId)
                ->first();

            if ($eval) {
                $this->classId = $eval->class_id ?? $this->classId;
                $this->contextTitle = 'Evaluasi Praktik - ' . $eval->title;
                $this->contextSummary = 'Skor Praktik: ' . $eval->score . '/100';
                $this->contextFeedback = trim(
                    'Kelebihan: ' . ($eval->strengths ?: '-') . "\n" .
                    'Kekurangan / Area Evaluasi: ' . ($eval->weaknesses ?: '-') . "\n" .
                    'Saran Dosen: ' . ($eval->feedback ?: '-')
                );
            }
        }
    }

    protected function initSession(): void
    {
        $title = $this->contextTitle ?: 'Diskusi Belajar SIMPRA';

        $session = AiChatSession::create([
            'user_id' => Auth::id(),
            'class_id' => $this->classId,
            'title' => mb_substr($title, 0, 155),
            'last_message_preview' => mb_substr($this->contextFeedback ?: 'Sesi baru dimulai', 0, 250),
            'message_count' => 0,
            'is_active' => true,
            'last_message_at' => now(),
        ]);

        $this->sessionId = $session->id;
    }

    public function sendQuickPrompt(string $text): void
    {
        $this->messageInput = $text;
        $this->sendMessage(true);
    }

    public function sendMessage(bool $isQuickPrompt = false): void
    {
        $text = trim($this->messageInput);
        if ($text === '' || !$this->sessionId) {
            return;
        }

        $this->isSending = true;
        $userId = Auth::id();
        $session = AiChatSession::findOrFail($this->sessionId);

        AiChatMessage::create([
            'session_id' => $session->id,
            'user_id' => $userId,
            'role' => 'user',
            'content' => $text,
            'topic_tag' => $this->contextType,
            'is_quick_prompt' => $isQuickPrompt,
            'is_out_of_scope' => false,
            'is_error' => false,
        ]);

        $this->messageInput = '';

        $aiConfig = AiConfig::where('status', 'active')->first();
        $replyContent = $this->requestAiReply($aiConfig, $session, $text);

        AiChatMessage::create([
            'session_id' => $session->id,
            'user_id' => $userId,
            'ai_config_id' => $aiConfig?->id,
            'role' => 'assistant',
            'content' => $replyContent['content'],
            'provider' => $aiConfig?->provider,
            'model_name' => $aiConfig?->model_name,
            'topic_tag' => $this->contextType,
            'is_quick_prompt' => $isQuickPrompt,
            'is_out_of_scope' => false,
            'is_error' => $replyContent['is_error'],
            'response_time_ms' => $replyContent['latency'],
        ]);

        $session->update([
            'message_count' => AiChatMessage::where('session_id', $session->id)->count(),
            'last_message_preview' => mb_substr($replyContent['content'], 0, 250),
            'last_message_at' => now(),
        ]);

        $this->isSending = false;
        $this->dispatch('chat-updated');
    }

    protected function requestAiReply(?AiConfig $config, AiChatSession $session, string $userMessage): array
    {
        $start = microtime(true);

        if (!$config || empty($config->api_key)) {
            return [
                'content' => 'Konfigurasi AI aktif belum tersedia. Silakan hubungi admin.',
                'is_error' => true,
                'latency' => (int) ((microtime(true) - $start) * 1000),
            ];
        }

        $params = is_array($config->parameters) ? $config->parameters : json_decode($config->parameters ?? '{}', true);
        $systemInstruction = $params['system_instruction'] ?? 'Anda adalah Asisten Belajar Virtual SIMPRA. Bantu mahasiswa memahami kesalahan kuis dan kekurangan praktik secara bertahap dengan bahasa Indonesia yang jelas.';

        if (!empty($this->contextSummary) || !empty($this->contextFeedback)) {
            $systemInstruction .= "\n\nKONTEKS EVALUASI MAHASISWA:\n"
                . "Judul: {$this->contextTitle}\n"
                . "Ringkasan: {$this->contextSummary}\n"
                . "Catatan/Umpan Balik: {$this->contextFeedback}\n"
                . "Fokuslah menjelaskan letak kekurangannya, konsep yang benar, dan langkah perbaikan praktis.";
        }

        $history = AiChatMessage::where('session_id', $session->id)
            ->orderBy('id')
            ->take(12)
            ->get()
            ->map(fn($m) => [
                'role' => $m->role === 'assistant' ? 'assistant' : 'user',
                'content' => $m->content,
            ])
            ->toArray();

        $endpoint = $config->api_endpoint ?: 'https://api.openai.com/v1/chat/completions';

        try {
            $response = Http::withToken($config->api_key)
                ->timeout(30)
                ->post($endpoint, [
                    'model' => $config->model_name,
                    'messages' => array_merge(
                        [['role' => 'system', 'content' => $systemInstruction]],
                        $history
                    ),
                    'temperature' => (float) ($params['temperature'] ?? 0.3),
                ]);

            $latency = (int) ((microtime(true) - $start) * 1000);

            if ($response->failed()) {
                return [
                    'content' => 'Maaf, layanan AI sedang tidak merespons. Coba beberapa saat lagi.',
                    'is_error' => true,
                    'latency' => $latency,
                ];
            }

            $content = data_get($response->json(), 'choices.0.message.content', 'Tidak ada balasan dari AI.');

            return [
                'content' => $content,
                'is_error' => false,
                'latency' => $latency,
            ];
        } catch (\Throwable $e) {
            return [
                'content' => 'Terjadi gangguan koneksi ke layanan AI.',
                'is_error' => true,
                'latency' => (int) ((microtime(true) - $start) * 1000),
            ];
        }
    }

    public function render()
    {
        $messages = $this->sessionId
            ? AiChatMessage::where('session_id', $this->sessionId)->orderBy('id')->get()
            : collect();

        return view('livewire.siswa.tanya-chatbot', [
            'messages' => $messages,
        ]);
    }
}