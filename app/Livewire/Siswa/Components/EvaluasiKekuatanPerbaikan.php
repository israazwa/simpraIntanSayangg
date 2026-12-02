<?php

namespace App\Livewire\Siswa\Components;

use Livewire\Component;
use App\Models\PracticalEvaluation;
use Illuminate\Support\Facades\Auth;
class EvaluasiKekuatanPerbaikan extends Component
{
    public function render()
    {
        $userId = auth::id();

        // Ambil evaluasi praktik manual terbaru dari database
        $latestEvaluation = PracticalEvaluation::where('user_id', $userId)
            ->latest('evaluated_at')
            ->first();

        $kekuatan = [];
        $perbaikan = [];

        if ($latestEvaluation) {
            if ($latestEvaluation->strengths) {
                $kekuatan = array_filter(explode("\n", str_replace("\r", "", $latestEvaluation->strengths)));
            }
            if ($latestEvaluation->weaknesses) {
                $perbaikan = array_filter(explode("\n", str_replace("\r", "", $latestEvaluation->weaknesses)));
            }
        }

        return view('livewire.siswa.components.evaluasi-kekuatan-perbaikan', [
            'kekuatan' => $kekuatan,
            'perbaikan' => $perbaikan,
        ]);
    }
}