<?php

namespace App\Livewire\Superadmin\Components;

use Livewire\Component;
use App\Models\User;
use App\Mail\SuperadminOtpMail;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Auth;

class AiConfigOtpGate extends Component
{
    public string $otpInput = '';
    public string $otpError = '';
    public bool $hasSentOtp = false;
    public int $cooldown = 0;

    public function mount()
    {
        $this->calculateCooldown();
        if (session('superadmin_ai_otp')) {
            $this->hasSentOtp = true;
        }
    }

    public function calculateCooldown()
    {
        $cooldownUntil = session('superadmin_ai_otp_cooldown_until');
        if ($cooldownUntil && now()->timestamp < $cooldownUntil) {
            $this->cooldown = $cooldownUntil - now()->timestamp;
        } else {
            $this->cooldown = 0;
        }
    }

    public function triggerSendOtp()
    {
        $this->otpError = '';

        // Cek Cooldown Server Side
        $this->calculateCooldown();
        if ($this->cooldown > 0) {
            $this->otpError = "Tunggu {$this->cooldown} detik sebelum meminta kode OTP kembali.";
            return;
        }

        // 1. Generate OTP 6 Digit
        $otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        // 2. Simpan OTP di session (Berlaku 5 Menit, Cooldown 30 Detik)
        session([
            'superadmin_ai_otp' => $otp,
            'superadmin_ai_otp_expires' => now()->addMinutes(5)->timestamp,
            'superadmin_ai_otp_cooldown_until' => now()->addSeconds(30)->timestamp,
        ]);

        $this->cooldown = 30;

        // 3. Ambil semua email Superadmin & Bersihkan
        $superadminEmails = User::where('role', 'superadmin')
            ->pluck('email')
            ->map(fn($email) => trim(str_replace(["\r", "\n"], '', $email)))
            ->filter(fn($email) => filter_var($email, FILTER_VALIDATE_EMAIL))
            ->values()
            ->toArray();

        if (empty($superadminEmails) && Auth::check()) {
            $cleanUserEmail = trim(str_replace(["\r", "\n"], '', Auth::user()->email));
            if (filter_var($cleanUserEmail, FILTER_VALIDATE_EMAIL)) {
                $superadminEmails = [$cleanUserEmail];
            }
        }

        if (empty($superadminEmails)) {
            $this->otpError = 'Tidak ada alamat email Superadmin yang valid.';
            return;
        }

        try {
            // 4. Kirim email ke semua Superadmin
            Mail::to($superadminEmails)->send(new SuperadminOtpMail($otp));

            $this->hasSentOtp = true;
            session()->flash('otp_sent', 'Kode OTP berhasil dikirim ke seluruh email Superadmin. Berlaku 5 menit.');
        } catch (\Exception $e) {
            $this->otpError = 'Gagal mengirim email: ' . $e->getMessage();
        }
    }

    public function verifyOtp()
    {
        $this->validate([
            'otpInput' => 'required|numeric|digits:6',
        ]);

        $savedOtp = session('superadmin_ai_otp');
        $expiresAt = session('superadmin_ai_otp_expires');

        if (!$savedOtp || !$expiresAt || now()->timestamp > $expiresAt) {
            $this->otpError = 'Kode OTP sudah kadaluarsa (lebih dari 5 menit). Silakan tekan tombol kirim ulang.';
            return;
        }

        if ($this->otpInput !== $savedOtp) {
            $this->otpError = 'Kode OTP yang Anda masukkan salah.';
            return;
        }

        session([
            'ai_config_verified_until' => now()->addMinutes(30)->timestamp
        ]);

        session()->forget(['superadmin_ai_otp', 'superadmin_ai_otp_expires', 'superadmin_ai_otp_cooldown_until']);

        $this->dispatch('otp-verified');
    }

    public function render()
    {
        return view('livewire.superadmin.components.ai-config-otp-gate');
    }
}