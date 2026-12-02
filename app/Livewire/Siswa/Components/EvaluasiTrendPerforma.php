<?php

namespace App\Livewire\Siswa\Components;

use Livewire\Component;
use App\Models\QuizAttempt;
use App\Models\PracticalEvaluation;
use Illuminate\Support\Facades\Auth;
class EvaluasiTrendPerforma extends Component
{
    public function render()
    {
        $userId = auth::id();

        // Ambil 5 riwayat kuis online terbaru
        $quizScores = QuizAttempt::where('user_id', $userId)
            ->latest('completed_at')
            ->take(5)
            ->pluck('score')
            ->reverse()
            ->values()
            ->toArray();

        // Ambil 5 riwayat praktik manual terbaru
        $practicalScores = PracticalEvaluation::where('user_id', $userId)
            ->latest('evaluated_at')
            ->take(5)
            ->pluck('score')
            ->reverse()
            ->values()
            ->toArray();

        $buildPath = function (array $scores) {
            if (empty($scores))
                return '';
            $points = [];
            $count = count($scores);
            $step = $count > 1 ? 460 / ($count - 1) : 0;

            foreach ($scores as $i => $score) {
                $x = 20 + ($i * $step);
                $y = 140 - (($score / 100) * 120);
                $points[] = "$x $y";
            }

            return 'M ' . implode(' L ', $points);
        };

        return view('livewire.siswa.components.evaluasi-trend-performa', [
            'quizPath' => $buildPath($quizScores),
            'practicalPath' => $buildPath($practicalScores),
            'hasData' => !empty($quizScores) || !empty($practicalScores),
        ]);
    }
}