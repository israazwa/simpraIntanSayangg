<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Classes;
use App\Models\User;
use App\Models\Material;
use App\Models\Quiz;
use Livewire\Attributes\Layout;

#[Layout('layouts.admin')]
class Dashboard extends Component
{
    public function render()
    {
        $activeClassId = session('active_class_id');
        $activeClass = $activeClassId ? Classes::find($activeClassId) : null;
        $totalClassesCount = Classes::count();

        if (!$activeClass) {
            return view('livewire.admin.dashboard', [
                'activeClass' => null,
                'totalClassesCount' => $totalClassesCount,
                'classList' => Classes::where('is_active', true)->get()
            ]);
        }

        $totalStudents = User::where('role', 'mahasiswa')
            ->whereHas('enrolledClasses', fn($q) => $q->where('classes.id', $activeClassId))
            ->count();

        $totalMaterials = Material::where('class_id', $activeClassId)->count();
        $totalQuizzes = Quiz::where('class_id', $activeClassId)->where('is_active', true)->count();
        $totalItems = $totalMaterials + $totalQuizzes;

        $enrolledStudents = User::where('role', 'mahasiswa')
            ->whereHas('enrolledClasses', fn($q) => $q->where('classes.id', $activeClassId))
            ->with(['materialProgresses' => fn($q) => $q->where('is_completed', true)])
            ->get();

        $completedCountAll = 0;
        $passed100Count = 0;
        $needsAttentionCount = 0;

        foreach ($enrolledStudents as $student) {
            $completed = $student->materialProgresses->count();
            $completedCountAll += $completed;

            $pct = $totalItems > 0 ? ($completed / $totalItems) : 0;
            if ($pct >= 1.0) {
                $passed100Count++;
            } elseif ($pct < 0.4) {
                $needsAttentionCount++;
            }
        }

        $avgProgress = ($totalStudents > 0 && $totalItems > 0)
            ? round(($completedCountAll / ($totalStudents * $totalItems)) * 100, 1)
            : 0;

        $topStudents = $enrolledStudents->sortByDesc(fn($s) => $s->materialProgresses->count())->take(5);

        $attentionStudents = $enrolledStudents->filter(function ($s) use ($totalItems) {
            $pct = $totalItems > 0 ? ($s->materialProgresses->count() / $totalItems) : 0;
            return $pct < 0.4;
        })->take(5);

        return view('livewire.admin.dashboard', [
            'activeClass' => $activeClass,
            'totalClassesCount' => $totalClassesCount,
            'totalStudents' => $totalStudents,
            'totalMaterials' => $totalMaterials,
            'totalQuizzes' => $totalQuizzes,
            'totalItems' => $totalItems,
            'avgProgress' => $avgProgress,
            'passed100Count' => $passed100Count,
            'needsAttentionCount' => $needsAttentionCount,
            'topStudents' => $topStudents,
            'attentionStudents' => $attentionStudents,
        ]);
    }
}