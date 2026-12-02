<?php

namespace App\Livewire\Admin\Components\Nilai;

use Livewire\Component;
use App\Models\Quiz;
use App\Models\QuizAttempt;

class Overview extends Component
{
    public function render()
    {
        $totalKuis = Quiz::count();
        $totalPeserta = QuizAttempt::distinct('user_id')->count('user_id');
        $rataRataNilai = round(QuizAttempt::avg('score') ?? 0, 1);
        $lulusKuis = QuizAttempt::where('is_passed', true)
            ->distinct('user_id')
            ->count('user_id');

        return view('livewire.admin.components.nilai.overview', [
            'totalKuis' => $totalKuis,
            'totalPeserta' => $totalPeserta,
            'rataRataNilai' => $rataRataNilai,
            'lulusKuis' => $lulusKuis,
        ]);
    }
}