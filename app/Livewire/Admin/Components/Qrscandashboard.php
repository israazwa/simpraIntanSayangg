<?php

namespace App\Livewire\Admin\Components;

use Livewire\Component;
use App\Models\Classes;
use App\Models\User;
use App\Models\PracticalEvaluation;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\On;

class Qrscandashboard extends Component
{
    public ?User $scannedStudent = null;
    public string $scanError = '';
    public string $scanSuccess = '';

    public ?int $student_id = null;
    public string $title = '';
    public string $description = '';
    public int $score = 0;
    public int $passing_score = 75;
    public string $strengths = '';
    public string $weaknesses = '';
    public string $feedback = '';

    #[On('qrCodeScanned')]
    public function processQrScan(string $code)
    {
        $rawCode = trim($code);
        $this->scanError = '';
        $this->scanSuccess = '';
        $this->scannedStudent = null;
        $this->resetEvaluationForm();

        if (empty($rawCode)) {
            $this->scanError = 'Kode QR tidak terdeteksi.';
            return;
        }

        $targetCode = $rawCode;

        if (str_contains($rawCode, ':')) {
            $parts = explode(':', $rawCode);

            if (count($parts) !== 3) {
                $this->scanError = 'Format QR Code tidak valid atau rusak.';
                return;
            }

            [$studentId, $expiresAt, $signature] = $parts;
            $expectedSignature = substr(hash_hmac('sha256', "{$studentId}:{$expiresAt}", config('app.key')), 0, 12);

            if (!hash_equals($expectedSignature, $signature)) {
                $this->scanError = 'Tanda tangan QR Code tidak valid atau telah dimanipulasi.';
                return;
            }

            if (now()->timestamp > (int) $expiresAt) {
                $this->scanError = 'QR Code sudah kadaluarsa. Silakan minta mahasiswa memperbarui QR Code.';
                return;
            }

            $targetCode = (int) $studentId;
        }

        $activeClassId = session('active_class_id');

        $student = User::where(function ($q) use ($targetCode) {
            if (is_int($targetCode)) {
                $q->where('id', $targetCode);
            } else {
                $q->where('id', $targetCode)
                    ->orWhere('nim', $targetCode)
                    ->orWhere('email', $targetCode);
            }
        })->where('role', 'mahasiswa')->first();

        if (!$student) {
            $this->scanError = "Mahasiswa dengan data QR Code tidak ditemukan.";
            return;
        }

        if ($activeClassId && !$student->enrolledClasses()->where('classes.id', $activeClassId)->exists()) {
            $this->scanError = "Mahasiswa {$student->name} ({$student->nim}) tidak terdaftar di kelas aktif ini.";
            return;
        }

        $this->scannedStudent = $student;
        $this->student_id = $student->id;

        if ($activeClassId) {
            $existingEval = PracticalEvaluation::where('user_id', $student->id)
                ->where('class_id', $activeClassId)
                ->first();

            if ($existingEval) {
                $this->title = $existingEval->title ?? '';
                $this->description = $existingEval->description ?? '';
                $this->score = $existingEval->score ?? 0;
                $this->passing_score = $existingEval->passing_score ?? 75;
                $this->strengths = $existingEval->strengths ?? '';
                $this->weaknesses = $existingEval->weaknesses ?? '';
                $this->feedback = $existingEval->feedback ?? '';
            }
        }
    }

    public function saveStudentEvaluation()
    {
        $this->validate([
            'student_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'score' => 'required|integer|min:0|max:100',
            'strengths' => 'nullable|string',
            'weaknesses' => 'nullable|string',
            'feedback' => 'nullable|string',
        ]);

        $activeClassId = session('active_class_id');
        $activeClass = $activeClassId ? Classes::find($activeClassId) : null;
        $isPassed = $this->score >= $this->passing_score;

        PracticalEvaluation::updateOrCreate(
            [
                'user_id' => $this->student_id,
                'class_id' => $activeClassId,
            ],
            [
                'dosen_id' => Auth::id(),
                'university_id' => $activeClass->university_id ?? null,
                'title' => $this->title,
                'description' => $this->description,
                'evaluated_at' => now(),
                'score' => $this->score,
                'is_passed' => $isPassed,
                'strengths' => $this->strengths,
                'weaknesses' => $this->weaknesses,
                'feedback' => $this->feedback,
            ]
        );

        $studentName = $this->scannedStudent ? $this->scannedStudent->name : 'Mahasiswa';
        $this->scanSuccess = "Penilaian praktik berhasil disimpan untuk {$studentName}!";
        $this->resetScan();
    }

    public function resetEvaluationForm()
    {
        $this->reset(['student_id', 'title', 'description', 'score', 'strengths', 'weaknesses', 'feedback']);
        $this->score = 0;
        $this->passing_score = 75;
    }

    public function resetScan()
    {
        $this->scannedStudent = null;
        $this->scanError = '';
        $this->resetEvaluationForm();
    }

    public function render()
    {
        $activeClassId = session('active_class_id');

        $students = User::where('role', 'mahasiswa')
            ->when($activeClassId, function ($q) use ($activeClassId) {
                $q->whereHas('enrolledClasses', fn($c) => $c->where('classes.id', $activeClassId));
            })
            ->get();

        return view('livewire.admin.components.qrscandashboard', [
            'students' => $students,
        ]);
    }
}