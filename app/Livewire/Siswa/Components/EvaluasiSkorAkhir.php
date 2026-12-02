<?php

namespace App\Livewire\Siswa\Components;

use Livewire\Component;
use App\Models\QuizAttempt;
use App\Models\PracticalEvaluation;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class EvaluasiSkorAkhir extends Component
{
    public bool $showQrModal = false;
    public string $qrPayload = '';
    public string $qrImage = '';

    public function openQrModal()
    {
        $this->generateQrPayload();
        $this->showQrModal = true;
    }

    public function closeQrModal()
    {
        $this->showQrModal = false;
    }

    public function generateQrPayload()
    {
        $userId = Auth::id();
        $expiresAt = now()->addSeconds(30)->timestamp;
        $raw = "{$userId}:{$expiresAt}";
        $signature = substr(hash_hmac('sha256', $raw, config('app.key')), 0, 12);

        $this->qrPayload = "{$raw}:{$signature}";

        $logoPath = public_path('logo.png');

        if (file_exists($logoPath) && extension_loaded('imagick')) {
            $png = QrCode::format('png')
                ->size(240)
                ->margin(1)
                ->errorCorrection('H')
                ->merge($logoPath, 0.22, true)
                ->generate($this->qrPayload);

            $this->qrImage = 'data:image/png;base64,' . base64_encode($png);
        } else {
            $svg = QrCode::format('svg')
                ->size(240)
                ->margin(1)
                ->errorCorrection('H')
                ->generate($this->qrPayload);

            $this->qrImage = 'data:image/svg+xml;base64,' . base64_encode($svg);
        }
    }

    public function render()
    {
        $userId = Auth::id();

        $latestQuiz = QuizAttempt::where('user_id', $userId)
            ->latest('completed_at')
            ->first();

        $latestPractical = PracticalEvaluation::where('user_id', $userId)
            ->latest('evaluated_at')
            ->first();

        $skor = 0;
        if ($latestQuiz && $latestPractical) {
            $skor = $latestQuiz->completed_at > $latestPractical->evaluated_at
                ? $latestQuiz->score
                : $latestPractical->score;
        } elseif ($latestQuiz) {
            $skor = $latestQuiz->score;
        } elseif ($latestPractical) {
            $skor = $latestPractical->score;
        }

        $predikat = 'Belum Ada Data';
        if ($skor >= 85) {
            $predikat = 'Sangat Baik';
        } elseif ($skor >= 75) {
            $predikat = 'Baik';
        } elseif ($skor >= 60) {
            $predikat = 'Cukup';
        } elseif ($skor > 0) {
            $predikat = 'Perlu Perbaikan';
        }

        return view('livewire.siswa.components.evaluasi-skor-akhir', [
            'skor' => $skor,
            'predikat' => $predikat,
        ]);
    }
}