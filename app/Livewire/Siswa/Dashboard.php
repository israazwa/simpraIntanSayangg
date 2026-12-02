<?php

namespace App\Livewire\Siswa;

use App\Models\Quiz;
use App\Models\Material;
use App\Models\QuizAttempt;
use Livewire\Component;
use Livewire\Attributes\Layout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

#[Layout('layouts.app')]
class Dashboard extends Component
{
    public int $progressPercentage = 0;
    public int $completedModules = 0;
    public int $totalModules = 0;

    public ?int $lastScore = null;
    public string $lastScorePredicate = 'Belum Ada';

    public string $lastActivityTitle = 'Belum ada aktivitas';
    public string $lastActivityDate = '-';

    public string $recommendationText = 'Mulai kerjakan materi dan kuis evaluasi pertama Anda untuk memantau perkembangan belajar.';
    public ?string $recommendedUrl = null;
    public bool $showDetailModal = false;

    public array $chartLabels = [];
    public array $chartScores = [];

    public function mount()
    {
        $user = Auth::user();
        if (!$user) {
            return;
        }

        // 1. Deteksi class_id aktif siswa secara akurat
        $classId = session('active_class_id')
            ?? session('selected_class_id')
            ?? session('class_id')
            ?? $user->class_id
            ?? DB::table('class_user')->where('user_id', $user->id)->value('class_id')
            ?? 1;

        // 2. Ambil seluruh item kurikulum dari learning_layouts untuk kelas tersebut
        $layouts = DB::table('learning_layouts')
            ->where('class_id', $classId)
            ->orderBy('order_position', 'asc')
            ->get();

        $this->totalModules = $layouts->count();

        // 3. Ambil daftar material_id yang sudah diselesaikan siswa dari materials_progress
        $completedMaterialIds = [];
        if (Schema::hasTable('materials_progress')) {
            $progressQuery = DB::table('materials_progress')->where('user_id', $user->id);

            if (Schema::hasColumn('materials_progress', 'is_completed')) {
                $progressQuery->where('is_completed', 1);
            } elseif (Schema::hasColumn('materials_progress', 'completed_at')) {
                $progressQuery->whereNotNull('completed_at');
            } elseif (Schema::hasColumn('materials_progress', 'status')) {
                $progressQuery->whereIn('status', ['completed', 'done', 'selesai', 1]);
            }

            $completedMaterialIds = $progressQuery->pluck('material_id')->map(fn($id) => (int) $id)->toArray();
        }

        // 4. Ambil daftar quiz_id yang sudah lulus dari quiz_attempts
        $passedQuizIds = QuizAttempt::where('user_id', $user->id)
            ->where('is_passed', true)
            ->distinct('quiz_id')
            ->pluck('quiz_id')
            ->map(fn($id) => (int) $id)
            ->toArray();

        $completedCount = 0;
        $nextUnfinishedItem = null;

        foreach ($layouts as $item) {
            $isDone = false;
            $learnableId = (int) $item->learnable_id;

            if ($item->learnable_type === Material::class || str_ends_with($item->learnable_type, 'Material')) {
                $isDone = in_array($learnableId, $completedMaterialIds, true);
            } elseif ($item->learnable_type === Quiz::class || str_ends_with($item->learnable_type, 'Quiz')) {
                $isDone = in_array($learnableId, $passedQuizIds, true);
            }

            if ($isDone) {
                $completedCount++;
            } elseif (!$nextUnfinishedItem) {
                $nextUnfinishedItem = $item;
            }
        }

        $this->completedModules = $completedCount;
        $this->progressPercentage = $this->totalModules > 0
            ? (int) round(($this->completedModules / $this->totalModules) * 100)
            : 0;

        // 5. Skor Evaluasi Terakhir & Aktivitas Terakhir
        $latestAttempt = QuizAttempt::with('quiz')
            ->where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->latest('completed_at')
            ->first();

        if ($latestAttempt) {
            $this->lastScore = (int) $latestAttempt->score;
            $this->lastScorePredicate = match (true) {
                $this->lastScore >= 85 => 'Sangat Baik',
                $this->lastScore >= 70 => 'Baik / Lulus',
                $this->lastScore >= 50 => 'Cukup',
                default => 'Perlu Latihan Lagi',
            };

            $this->lastActivityTitle = $latestAttempt->quiz->title ?? 'Evaluasi Kuis';
            $this->lastActivityDate = $latestAttempt->completed_at->translatedFormat('d F Y');
        }

        // 6. Rekomendasi Selanjutnya (item pertama yang belum selesai sesuai urutan learning_layouts)
        if ($nextUnfinishedItem) {
            if ($nextUnfinishedItem->learnable_type === Material::class || str_ends_with($nextUnfinishedItem->learnable_type, 'Material')) {
                $material = Material::find($nextUnfinishedItem->learnable_id);
                $title = $material->title ?? 'Materi Selanjutnya';
                $this->recommendationText = "Lanjutkan urutan belajar Anda dengan membaca dan menyelesaikan materi \"{$title}\".";
                $this->recommendedUrl = route('siswa.materi');
            } elseif ($nextUnfinishedItem->learnable_type === Quiz::class || str_ends_with($nextUnfinishedItem->learnable_type, 'Quiz')) {
                $quiz = Quiz::find($nextUnfinishedItem->learnable_id);
                $title = $quiz->title ?? 'Evaluasi Selanjutnya';
                $this->recommendationText = "Uji pemahaman Anda dengan mengerjakan evaluasi \"{$title}\" sesuai urutan pembelajaran.";
                $this->recommendedUrl = url('/siswa/quiz/' . $nextUnfinishedItem->learnable_id);
            }
        } else {
            $this->recommendationText = "Luar biasa! Anda telah menyelesaikan seluruh rangkaian materi dan evaluasi pada kelas ini.";
            $this->recommendedUrl = route('siswa.materi');
        }

        // 7. Tren Perkembangan 4 Sesi Terakhir
        $recentAttempts = QuizAttempt::with('quiz')
            ->where('user_id', $user->id)
            ->whereNotNull('completed_at')
            ->latest('completed_at')
            ->take(4)
            ->get()
            ->reverse()
            ->values();

        foreach ($recentAttempts as $idx => $att) {
            $this->chartLabels[] = 'Sesi ' . ($idx + 1) . ' (' . ($att->completed_at->format('d/m')) . ')';
            $this->chartScores[] = (int) $att->score;
        }
    }

    public function toggleDetailModal()
    {
        $this->showDetailModal = !$this->showDetailModal;
    }

    public function render()
    {
        return view('livewire.siswa.dashboard');
    }
}