<?php

namespace App\Livewire\Siswa\Components;

use Livewire\Component;
use App\Models\QuizAttempt;
use App\Models\PracticalEvaluation;
use Illuminate\Support\Facades\Auth;

class EvaluasiTrendPerforma extends Component
{
    // Listener jika komponen penilaian QR mengirim event refresh
    protected $listeners = ['refreshTrendPerforma' => '$refresh'];

    public function render()
    {
        $userId = Auth::id();

        // Ambil 5 riwayat kuis online terbaru yang sudah selesai & dinilai
        $quizItems = QuizAttempt::where('user_id', $userId)
            ->whereNotNull('completed_at')
            ->where('grading_status', 'graded')
            ->latest('completed_at')
            ->take(5)
            ->get()
            ->reverse()
            ->values();

        // Ambil 5 riwayat praktik luring (termasuk penilaian via QR) terbaru
        // Gunakan fallback created_at jika evaluated_at belum terisi
        $practicalItems = PracticalEvaluation::where('user_id', $userId)
            ->orderByRaw('COALESCE(evaluated_at, created_at) DESC')
            ->take(5)
            ->get()
            ->reverse()
            ->values();

        $buildChart = function ($items, string $dateField) {
            if ($items->isEmpty()) {
                return ['path' => '', 'points' => []];
            }

            $points = [];
            $pathParts = [];
            $count = $items->count();
            // Lebar area grafik dari x=40 sampai x=470 (memberi ruang untuk angka sumbu Y di kiri)
            $step = $count > 1 ? 430 / ($count - 1) : 0;

            foreach ($items as $i => $item) {
                $score = max(0, min(100, (float) $item->score));
                $x = $count > 1 ? 40 + ($i * $step) : 255; // Jika hanya 1 data, taruh di tengah
                $y = 135 - (($score / 100) * 110); // Area Y dari 25 (nilai 100) sampai 135 (nilai 0)

                $dateObj = $item->{$dateField} ?? $item->created_at;
                $dateLabel = $dateObj ? $dateObj->format('d/m') : '-';

                $pathParts[] = "$x $y";
                $points[] = [
                    'x' => $x,
                    'y' => $y,
                    'score' => (int) round($score),
                    'date' => $dateLabel,
                    'title' => $item->title ?? ($item->quiz->title ?? 'Evaluasi'),
                ];
            }

            return [
                'path' => count($pathParts) > 1 ? 'M ' . implode(' L ', $pathParts) : '',
                'points' => $points,
            ];
        };

        $quizChart = $buildChart($quizItems, 'completed_at');
        $practicalChart = $buildChart($practicalItems, 'evaluated_at');

        return view('livewire.siswa.components.evaluasi-trend-performa', [
            'quizChart' => $quizChart,
            'practicalChart' => $practicalChart,
            'hasData' => $quizItems->isNotEmpty() || $practicalItems->isNotEmpty(),
        ]);
    }
}