<?php

namespace App\Livewire\Superadmin\Users\Components;

use Livewire\Component;
use App\Models\User;
use App\Models\Classes;
use App\Models\University;
use App\Mail\UserRegistrationOtpMail;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class UserAccordionForm extends Component
{
    public int $step = 1;

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $role = '';

    public ?int $university_id = null;
    public array $selectedClasses = [];

    public bool $requiresOtp = false;
    public string $otpInput = '';
    public string $otpError = '';

    public function updatedUniversityId()
    {
        $this->selectedClasses = [];
    }

    public function setStep(int $targetStep)
    {
        if ($targetStep > $this->step) {
            $this->validateCurrentStep();
        }
        $this->step = $targetStep;
    }

    public function nextStep()
    {
        $this->validateCurrentStep();

        if ($this->step === 4 && $this->role === 'superadmin' && !$this->requiresOtp) {
            $this->triggerSendOtp();
        }

        $this->step++;
    }

    public function prevStep()
    {
        if ($this->step > 1) {
            $this->step--;
        }
    }

    public function validateCurrentStep()
    {
        if ($this->step === 1) {
            $this->validate(['name' => 'required|string|min:3|max:255']);
        } elseif ($this->step === 2) {
            $this->validate(['email' => 'required|email|unique:users,email']);
        } elseif ($this->step === 3) {
            $this->validate(['password' => 'required|string|min:8']);
        } elseif ($this->step === 4) {
            $this->validate([
                'role' => 'required|in:superadmin,dosen,siswa',
                'selectedClasses' => 'nullable|array',
            ]);
        }
    }

    public function triggerSendOtp()
    {
        $this->otpError = '';

        session()->forget(['create_superadmin_otp', 'create_superadmin_otp_expires']);

        $mailable = new UserRegistrationOtpMail(
            otpCode: null,
            recipientName: Auth::check() ? Auth::user()->name : 'Superadmin'
        );
        $newOtp = $mailable->getOtpCode();

        session([
            'create_superadmin_otp' => $newOtp,
            'create_superadmin_otp_expires' => now()->addMinutes(5)->timestamp,
        ]);

        $superadminEmails = User::where('role', 'superadmin')
            ->pluck('email')
            ->map(fn($e) => trim(str_replace(["\r", "\n"], '', $e)))
            ->filter(fn($e) => filter_var($e, FILTER_VALIDATE_EMAIL))
            ->values()
            ->toArray();

        if (empty($superadminEmails) && Auth::check()) {
            $cleanUserEmail = trim(str_replace(["\r", "\n"], '', Auth::user()->email));
            if (filter_var($cleanUserEmail, FILTER_VALIDATE_EMAIL)) {
                $superadminEmails = [$cleanUserEmail];
            }
        }

        if (empty($superadminEmails)) {
            $this->otpError = 'Tidak ada alamat email Superadmin yang valid untuk menerima OTP.';
            return;
        }

        try {
            Mail::to($superadminEmails)->send($mailable);
            $this->requiresOtp = true;
            session()->flash('otp_message', 'Kode OTP pendaftaran baru telah dikirimkan ke seluruh email Superadmin.');
        } catch (\Exception $e) {
            $this->otpError = 'Gagal mengirim email OTP: ' . $e->getMessage();
        }
    }

    public function saveUser()
    {
        $this->validate([
            'name' => 'required|string|min:3|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:8',
            'role' => 'required|in:superadmin,dosen,siswa',
        ]);

        if ($this->role === 'superadmin') {
            $savedOtp = session('create_superadmin_otp');
            $expiresAt = session('create_superadmin_otp_expires');

            if (!$savedOtp || !$expiresAt || now()->timestamp > $expiresAt) {
                $this->otpError = 'Kode OTP sudah kadaluarsa. Silakan minta kode baru.';
                return;
            }

            if ($this->otpInput !== $savedOtp) {
                $this->otpError = 'Kode OTP yang dimasukkan tidak cocok.';
                return;
            }

            session()->forget(['create_superadmin_otp', 'create_superadmin_otp_expires']);
        }

        $user = User::create([
            'name' => $this->name,
            'email' => trim(str_replace(["\r", "\n"], '', $this->email)),
            'password' => Hash::make($this->password),
            'role' => $this->role,
        ]);

        if (!empty($this->selectedClasses)) {
            $user->enrolledClasses()->sync($this->selectedClasses);
        }

        $this->reset(['name', 'email', 'password', 'role', 'university_id', 'selectedClasses', 'otpInput', 'requiresOtp', 'step']);
        $this->dispatch('user-created');
        session()->flash('success_user', 'Pengguna baru berhasil ditambahkan!');
    }

    public function render()
    {
        $universities = class_exists(University::class) ? University::orderBy('name')->get() : collect();

        $classList = collect();
        if ($this->university_id) {
            $classList = Classes::where('university_id', $this->university_id)
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        } else {
            $classList = Classes::whereNull('university_id')
                ->where('is_active', true)
                ->orderBy('name')
                ->get();
        }

        return view('livewire.superadmin.users.components.user-accordion-form', [
            'universities' => $universities,
            'classList' => $classList,
        ]);
    }
}