<?php

namespace App\Livewire\Admin\Components\Nilai;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\PracticalEvaluation;
use App\Models\Classes;
use App\Models\User;
use Illuminate\Support\Facades\Auth;

class PenilaianPraktik extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $activeClassId = null;

    public bool $showModal = false;
    public ?int $editingId = null;
    public ?int $student_id = null;
    public string $title = '';
    public string $description = '';
    public int $score = 0;
    public int $passing_score = 75;
    public string $strengths = '';
    public string $weaknesses = '';
    public string $feedback = '';

    public bool $showScannerModal = false;

    protected $listeners = ['qrCodeScanned' => 'handleScannedQr'];

    public function mount()
    {
        $this->activeClassId = session('active_class_id');

        if (request()->has('scan_token')) {
            $this->handleScannedQr(request()->get('scan_token'));
        }
    }

    public function handleScannedQr(string $token)
    {
        $parts = explode(':', trim($token));

        if (count($parts) !== 3) {
            session()->flash('error_praktik', 'Format QR Code tidak valid atau rusak.');
            return;
        }

        [$studentId, $expiresAt, $signature] = $parts;
        $expectedSignature = substr(hash_hmac('sha256', "{$studentId}:{$expiresAt}", config('app.key')), 0, 12);

        if (!hash_equals($expectedSignature, $signature)) {
            session()->flash('error_praktik', 'Tanda tangan QR Code tidak valid atau telah dimanipulasi.');
            return;
        }

        if (now()->timestamp > (int) $expiresAt) {
            session()->flash('error_praktik', 'QR Code sudah kadaluarsa (lebih dari 30 detik). Minta siswa memperbarui QR Code.');
            return;
        }

        $student = User::find((int) $studentId);
        if ($student) {
            $this->showScannerModal = false;
            $this->openModalForStudent($student->id);
            session()->flash('message_praktik', 'Siswa berhasil terdeteksi via QR Code: ' . $student->name);
        } else {
            session()->flash('error_praktik', 'Data siswa tidak ditemukan.');
        }
    }

    public function openModalForStudent(int $studentId)
    {
        $this->openModal();
        $this->student_id = $studentId;
    }

    public function openModal(?int $id = null)
    {
        $this->resetValidation();
        $this->reset(['editingId', 'student_id', 'title', 'description', 'score', 'strengths', 'weaknesses', 'feedback']);
        $this->score = 0;
        $this->passing_score = 75;

        if ($id) {
            $eval = PracticalEvaluation::findOrFail($id);
            $this->editingId = $eval->id;
            $this->student_id = $eval->user_id;
            $this->title = $eval->title;
            $this->description = $eval->description ?? '';
            $this->score = $eval->score;
            $this->strengths = $eval->strengths ?? '';
            $this->weaknesses = $eval->weaknesses ?? '';
            $this->feedback = $eval->feedback ?? '';
        }

        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
    }

    public function saveEvaluation()
    {
        $this->validate([
            'student_id' => 'required|exists:users,id',
            'title' => 'required|string|max:255',
            'score' => 'required|integer|min:0|max:100',
            'strengths' => 'nullable|string',
            'weaknesses' => 'nullable|string',
            'feedback' => 'nullable|string',
        ]);

        $activeClass = $this->activeClassId ? Classes::find($this->activeClassId) : null;
        $isPassed = $this->score >= $this->passing_score;

        if ($this->editingId) {
            $eval = PracticalEvaluation::findOrFail($this->editingId);
            $eval->update([
                'user_id' => $this->student_id,
                'dosen_id' => Auth::id(),
                'class_id' => $this->activeClassId,
                'university_id' => $activeClass->university_id ?? null,
                'title' => $this->title,
                'description' => $this->description,
                'score' => $this->score,
                'is_passed' => $isPassed,
                'strengths' => $this->strengths,
                'weaknesses' => $this->weaknesses,
                'feedback' => $this->feedback,
            ]);
            session()->flash('message_praktik', 'Data penilaian praktik berhasil diperbarui.');
        } else {
            PracticalEvaluation::create([
                'user_id' => $this->student_id,
                'dosen_id' => Auth::id(),
                'class_id' => $this->activeClassId,
                'university_id' => $activeClass->university_id ?? null,
                'title' => $this->title,
                'description' => $this->description,
                'evaluated_at' => now(),
                'score' => $this->score,
                'is_passed' => $isPassed,
                'strengths' => $this->strengths,
                'weaknesses' => $this->weaknesses,
                'feedback' => $this->feedback,
            ]);
            session()->flash('message_praktik', 'Penilaian praktik baru berhasil ditambahkan.');
        }

        $this->dispatch('refreshTrendPerforma');
        $this->closeModal();
    }

    public function deleteEvaluation(int $id)
    {
        PracticalEvaluation::findOrFail($id)->delete();
        $this->dispatch('refreshTrendPerforma');
        session()->flash('message_praktik', 'Data penilaian praktik berhasil dihapus.');
    }

    public function render()
    {
        $evaluations = PracticalEvaluation::with(['student', 'class', 'dosen'])
            ->when($this->activeClassId, function ($q) {
                $q->where('class_id', $this->activeClassId);
            })
            ->when($this->search, function ($query) {
                $query->whereHas('student', function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                })->orWhere('title', 'like', '%' . $this->search . '%');
            })
            ->latest('evaluated_at')
            ->paginate(10);

        $students = User::when($this->activeClassId, function ($q) {
            $q->whereHas('enrolledClasses', function ($c) {
                $c->where('classes.id', $this->activeClassId);
            });
        })->get();

        return view('livewire.admin.components.nilai.penilaian-praktik', [
            'evaluations' => $evaluations,
            'students' => $students,
        ]);
    }
}