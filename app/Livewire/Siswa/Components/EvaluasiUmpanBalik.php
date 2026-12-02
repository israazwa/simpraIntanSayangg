<?php

namespace App\Livewire\Siswa\Components;

use Livewire\Component;
use App\Models\QuizAttemptAnswer;
use App\Models\PracticalEvaluation;
use Illuminate\Support\Facades\Auth;
class EvaluasiUmpanBalik extends Component
{
    public function render()
    {
        $userId = auth::id();

        // 1. Ambil feedback evaluasi AI dari jawaban kuis essay terbaru
        $latestAiFeedback = QuizAttemptAnswer::whereHas('quizAttempt', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
            ->whereNotNull('feedback')
            ->where('feedback', '!=', '')
            ->latest()
            ->value('feedback');

        // 2. Ambil feedback dari evaluasi praktik manual dosen
        $latestPracticalFeedback = PracticalEvaluation::where('user_id', $userId)
            ->whereNotNull('feedback')
            ->where('feedback', '!=', '')
            ->latest('evaluated_at')
            ->value('feedback');

        // Gabungkan atau pilih umpan balik real yang tersedia
        $umpanBalik = $latestAiFeedback ?? $latestPracticalFeedback ?? 'Belum ada umpan balik atau evaluasi AI yang tercatat pada akun Anda.';

        return view('livewire.siswa.components.evaluasi-umpan-balik', [
            'umpanBalik' => $umpanBalik,
        ]);
    }
}