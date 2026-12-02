<?php

namespace App\Services;

use App\Models\AiConfig;
use App\Models\Question;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Throwable;

class AiEssayGradingService
{
    public function evaluate(Question $question, ?string $studentAnswer): array
    {
        $maxPoints = max(1, (int) ($question->points ?? 10));
        $cleanAnswer = trim((string) $studentAnswer);

        if ($cleanAnswer === '') {
            return [
                'status' => 'graded',
                'score' => 0,
                'feedback' => 'Jawaban tidak diisi oleh mahasiswa.',
            ];
        }

        $configs = AiConfig::whereIn('status', ['active', 'standby'])
            ->orderByRaw("FIELD(status, 'active', 'standby')")
            ->get();

        if ($configs->isEmpty()) {
            return [
                'status' => 'pending',
                'score' => null,
                'feedback' => 'Penilaian AI tertunda: Konfigurasi AI belum tersedia atau belum diaktifkan.',
            ];
        }

        $lastError = 'Layanan AI tidak merespons.';

        foreach ($configs as $config) {
            try {
                $result = $this->requestEvaluation($config, $question, $cleanAnswer, $maxPoints);

                if ($result !== null) {
                    return [
                        'status' => 'graded',
                        'score' => $result['score'],
                        'feedback' => $result['feedback'],
                    ];
                }
            } catch (ConnectionException $e) {
                $lastError = 'Koneksi ke server AI terputus (disconnect/timeout).';
                Log::warning("AI Grading ConnectionException [{$config->name}]: " . $e->getMessage());
            } catch (Throwable $e) {
                $lastError = 'Terjadi gangguan pada layanan AI.';
                Log::error("AI Grading Error [{$config->name}]: " . $e->getMessage());
            }
        }

        return [
            'status' => 'pending',
            'score' => null,
            'feedback' => "Status Pending ({$lastError}) Jawaban tersimpan aman dan menunggu penilaian ulang atau verifikasi dosen.",
        ];
    }

    /**
     * Dekode kolom JSON parameters secara aman.
     */
    private function parseParameters($rawParameters): array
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

    private function requestEvaluation(AiConfig $config, Question $question, string $studentAnswer, int $maxPoints): ?array
    {
        $params = $this->parseParameters($config->parameters);

        $graderSystemInstruction = <<<'SYS'
Anda adalah Sistem Evaluator Ujian Otomatis yang objektif, adil, dan lintas disiplin ilmu (mampu menilai soal definisi, analisis studi kasus, prosedur, hitungan/logika, pemrograman, maupun esai terbuka).

ATURAN MUTLAK PENILAIAN:
1. JIKA KUNCI JAWABAN & RUBRIK TERSEDIA: Jadikan [KUNCI JAWABAN REFERENSI] dan [RUBRIK PENILAIAN] sebagai standar kebenaran tertinggi dan dasar pembobotan skor.
2. JIKA KUNCI JAWABAN ATAU RUBRIK TIDAK TERSEDIA (KOSONG): Jangan menolak menilai. Gunakan pengetahuan ilmiah, faktual, dan akademis yang valid sesuai konteks [PERTANYAAN / SOAL] untuk mengevaluasi kebenaran dan kelengkapan [JAWABAN MAHASISWA].
3. PENILAIAN SEMANTIK & SUBSTANTIF: Evaluasi makna, ketepatan konsep, dan alur logika jawaban mahasiswa (parafrase yang bermakna sama tetap bernilai penuh).
4. SKALA SKOR: Berikan skor bilangan bulat dari 0 hingga [SKOR MAKSIMAL].
5. FORMAT OUTPUT: Kembalikan HANYA objek JSON valid tanpa teks tambahan atau markdown:
{"score": <integer 0 sampai max_points>, "feedback": "<umpan balik konstruktif singkat dalam Bahasa Indonesia>"}
SYS;

        $temperature = isset($params['temperature']) ? min(0.3, (float) $params['temperature']) : 0.1;
        $maxTokens = max(512, (int) ($params['max_tokens'] ?? 768));
        $topP = (float) ($params['top_p'] ?? 0.9);

        $prompt = $this->buildPrompt($question, $studentAnswer, $maxPoints);
        $provider = strtolower(trim((string) $config->provider));

        $rawText = match ($provider) {
            'gemini' => $this->callGemini($config, $graderSystemInstruction, $prompt, $temperature, $topP, $maxTokens),
            'anthropic' => $this->callAnthropic($config, $graderSystemInstruction, $prompt, $temperature, $maxTokens),
            'ollama' => $this->callOllama($config, $graderSystemInstruction, $prompt, $temperature),
            default => $this->callOpenAiCompatible($config, $graderSystemInstruction, $prompt, $temperature, $topP, $maxTokens),
        };

        return $this->parseAiResponse($rawText, $maxPoints);
    }

    private function buildPrompt(Question $question, string $studentAnswer, int $maxPoints): string
    {
        // Ambil atribut secara aman (anti-error meskipun null atau kolom tidak ter-select)
        $rawKey = trim((string) ($question->getAttribute('correct_answer') ?? ''));
        $rawRubric = trim((string) ($question->getAttribute('ai_evaluation_rubric') ?? ''));
        $questionText = trim((string) ($question->getAttribute('question_text') ?? $question->getAttribute('question') ?? 'Pertanyaan tidak tersedia.'));

        $hasKey = $rawKey !== '';
        $hasRubric = $rawRubric !== '';

        $sections = [
            "Lakukan penilaian objektif terhadap jawaban mahasiswa berikut.",
            "[PERTANYAAN / SOAL]\n{$questionText}",
        ];

        if ($hasKey) {
            $sections[] = "[KUNCI JAWABAN REFERENSI (DARI DOSEN/ADMIN)]\n{$rawKey}\n(WAJIB: Jadikan kunci jawaban di atas sebagai acuan kebenaran utama.)";
        } else {
            $sections[] = "[KUNCI JAWABAN REFERENSI]\nTidak disediakan oleh dosen. Nilai kebenaran jawaban secara mandiri berdasarkan teori/fakta akademis yang berlaku untuk pertanyaan di atas.";
        }

        if ($hasRubric) {
            $sections[] = "[RUBRIK PENILAIAN (DARI DOSEN/ADMIN)]\n{$rawRubric}\n(WAJIB: Ikuti pembobotan dan kriteria penilaian pada rubrik di atas.)";
        } else {
            $sections[] = "[RUBRIK PENILAIAN STANDAR]\n- Ketepatan konsep / hasil akhir (50%)\n- Kelengkapan argumen / langkah penyelesaian (30%)\n- Kejelasan dan relevansi jawaban (20%)";
        }

        $sections[] = "[SKOR MAKSIMAL]\n{$maxPoints}";
        $sections[] = "[JAWABAN MAHASISWA]\n{$studentAnswer}";
        $sections[] = "Kembalikan HANYA JSON valid:\n{\"score\": 0, \"feedback\": \"penjelasan singkat\"}";

        return implode("\n\n", $sections);
    }

    private function callGemini(AiConfig $config, string $systemInstruction, string $prompt, float $temperature, float $topP, int $maxTokens): string
    {
        $baseUrl = rtrim($config->api_endpoint ?: 'https://generativelanguage.googleapis.com/v1beta', '/');
        $url = str_contains($baseUrl, ':generateContent')
            ? "{$baseUrl}?key={$config->api_key}"
            : "{$baseUrl}/models/{$config->model_name}:generateContent?key={$config->api_key}";

        $response = Http::timeout(25)
            ->connectTimeout(8)
            ->post($url, [
                'system_instruction' => [
                    'parts' => [['text' => $systemInstruction]],
                ],
                'contents' => [
                    [
                        'role' => 'user',
                        'parts' => [['text' => $prompt]],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => $temperature,
                    'topP' => $topP,
                    'maxOutputTokens' => $maxTokens,
                    'responseMimeType' => 'application/json',
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'candidates.0.content.parts.0.text', '');
    }

    private function callOpenAiCompatible(AiConfig $config, string $systemInstruction, string $prompt, float $temperature, float $topP, int $maxTokens): string
    {
        $baseUrl = rtrim($config->api_endpoint ?: 'https://api.openai.com/v1/chat/completions', '/');
        $url = str_contains($baseUrl, '/chat/completions')
            ? $baseUrl
            : "{$baseUrl}/chat/completions";

        $payload = [
            'model' => $config->model_name,
            'temperature' => $temperature,
            'top_p' => $topP,
            'max_tokens' => $maxTokens,
            'response_format' => ['type' => 'json_object'],
            'messages' => [
                ['role' => 'system', 'content' => $systemInstruction],
                ['role' => 'user', 'content' => $prompt],
            ],
        ];

        $response = Http::timeout(25)
            ->connectTimeout(8)
            ->withToken($config->api_key)
            ->post($url, $payload);

        if ($response->status() === 400 && str_contains(strtolower($response->body()), 'response_format')) {
            unset($payload['response_format']);
            $response = Http::timeout(25)
                ->connectTimeout(8)
                ->withToken($config->api_key)
                ->post($url, $payload);
        }

        $response->throw();

        return (string) data_get($response->json(), 'choices.0.message.content', '');
    }

    private function callAnthropic(AiConfig $config, string $systemInstruction, string $prompt, float $temperature, int $maxTokens): string
    {
        $baseUrl = rtrim($config->api_endpoint ?: 'https://api.anthropic.com/v1/messages', '/');
        $url = str_contains($baseUrl, '/messages')
            ? $baseUrl
            : "{$baseUrl}/messages";

        $response = Http::timeout(25)
            ->connectTimeout(8)
            ->withHeaders([
                'x-api-key' => $config->api_key,
                'anthropic-version' => '2023-06-01',
                'content-type' => 'application/json',
            ])
            ->post($url, [
                'model' => $config->model_name,
                'system' => $systemInstruction,
                'temperature' => $temperature,
                'max_tokens' => $maxTokens,
                'messages' => [
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'content.0.text', '');
    }

    private function callOllama(AiConfig $config, string $systemInstruction, string $prompt, float $temperature): string
    {
        $baseUrl = rtrim($config->api_endpoint ?: 'http://localhost:11434/api/chat', '/');
        $url = str_contains($baseUrl, '/api/chat')
            ? $baseUrl
            : "{$baseUrl}/api/chat";

        $response = Http::timeout(30)
            ->connectTimeout(5)
            ->post($url, [
                'model' => $config->model_name,
                'stream' => false,
                'format' => 'json',
                'options' => [
                    'temperature' => $temperature,
                ],
                'messages' => [
                    ['role' => 'system', 'content' => $systemInstruction],
                    ['role' => 'user', 'content' => $prompt],
                ],
            ]);

        $response->throw();

        return (string) data_get($response->json(), 'message.content', '');
    }

    private function parseAiResponse(string $rawText, int $maxPoints): ?array
    {
        $cleaned = trim($rawText);
        $cleaned = preg_replace('/^```(?:json)?\s*|\s*```$/m', '', $cleaned);

        if (preg_match('/\{.*\}/s', $cleaned, $matches)) {
            $cleaned = $matches[0];
        }

        $decoded = json_decode($cleaned, true);

        if (!is_array($decoded) || !array_key_exists('score', $decoded) || !is_numeric($decoded['score'])) {
            return null;
        }

        $score = (int) round((float) $decoded['score']);
        $score = max(0, min($maxPoints, $score));
        $feedback = trim((string) ($decoded['feedback'] ?? 'Evaluasi otomatis selesai.'));

        return [
            'score' => $score,
            'feedback' => $feedback,
        ];
    }
}