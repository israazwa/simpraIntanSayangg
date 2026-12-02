<?php

namespace App\Livewire\Siswa\Components;

use Livewire\Component;
use App\Models\QuizAttempt;
use App\Models\PracticalEvaluation;
use Illuminate\Support\Facades\Auth;
class EvaluasiRekomendasi extends Component
{
    public function render()
    {
        $userId = auth::id();

        $latestQuiz = QuizAttempt::where('user_id', $userId)->latest('completed_at')->first();
        $latestPractical = PracticalEvaluation::where('user_id', $userId)->latest('evaluated_at')->first();

        $rekomendasi = "Silakan selesaikan kuis online atau praktikum luring pertama Anda untuk mendapatkan analisis rekomendasi modul selanjutnya.";

        if ($latestQuiz && !$latestQuiz->is_passed) {
            $rekomendasi = "Hasil kuis online terakhir Anda belum mencapai batas kelulusan. Pelajari ulang materi dan ulangi kuis secara mandiri.";
        } elseif ($latestPractical && !$latestPractical->is_passed) {
            $rekomendasi = "Evaluasi praktik manual Anda memerlukan perbaikan. Tinjau kembali area kekurangan dan jadwalkan sesi demonstrasi ulang.";
        } elseif (($latestQuiz && $latestQuiz->is_passed) || ($latestPractical && $latestPractical->is_passed)) {
            $rekomendasi = "Performa Anda sudah sangat baik! Pertahankan capaian ini dan lanjutkan ke modul praktikum lanjutan berikutnya.";
        }

        return view('livewire.siswa.components.evaluasi-rekomendasi', [
            'rekomendasi' => $rekomendasi,
        ]);
    }
}