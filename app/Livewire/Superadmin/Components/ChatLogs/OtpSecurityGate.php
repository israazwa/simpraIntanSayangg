<?php

namespace App\Livewire\Superadmin\Components\ChatLogs;

use App\Mail\ChatLogsOtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;

class OtpSecurityGate extends Component
{
    public string $otpInput = '';
    public string $statusMessage = '';
    public string $errorMessage = '';
    public int $recipientCount = 0;
    public bool $codeSent = false;

    public function mount(): void
    {
        $cached = Cache::get($this->getCacheKey());

        if ($cached && !empty($cached['hash'])) {
            $this->recipientCount = (int) ($cached['recipient_count'] ?? 0);
            $this->codeSent = true;
            $this->statusMessage = "Kode verifikasi 6 digit masih aktif dan telah dikirimkan ke {$this->recipientCount} email Superadmin.";
        }
    }

    protected function getCacheKey(): string
    {
        return 'chat_logs_otp_user_' . Auth::id();
    }

    protected function getCooldownKey(): string
    {
        return 'chat_logs_otp_cooldown_' . Auth::id();
    }

    public function sendOtpToAllSuperadmins(): void
    {
        $this->reset(['errorMessage', 'otpInput']);

        $currentUser = Auth::user();
        if (!$currentUser) {
            return;
        }

        if (Cache::has($this->getCooldownKey())) {
            $this->errorMessage = 'Tunggu 60 detik sebelum meminta pengiriman kode verifikasi baru.';
            return;
        }

        $superadminEmails = User::where('role', 'superadmin')
            ->whereNotNull('email')
            ->pluck('email')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($superadminEmails)) {
            $this->errorMessage = 'Tidak ditemukan alamat email Superadmin aktif di database.';
            return;
        }

        $plainOtp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $requestedAt = now()->format('d F Y, H:i');

        try {
            foreach ($superadminEmails as $email) {
                Mail::to($email)->send(
                    new ChatLogsOtpMail(
                        $plainOtp,
                        $currentUser->name,
                        $currentUser->email,
                        $requestedAt
                    )
                );
            }

            Cache::put($this->getCacheKey(), [
                'hash' => Hash::make($plainOtp),
                'attempts' => 0,
                'recipient_count' => count($superadminEmails),
            ], now()->addMinutes(15));

            Cache::put($this->getCooldownKey(), true, now()->addSeconds(60));

            $this->recipientCount = count($superadminEmails);
            $this->codeSent = true;
            $this->statusMessage = "Kode verifikasi 6 digit berhasil dikirimkan ke seluruh ({$this->recipientCount}) email Superadmin.";
        } catch (\Throwable $e) {
            $this->errorMessage = 'Gagal mengirim email kode verifikasi: ' . $e->getMessage();
        }
    }

    public function verifyOtp(): void
    {
        $this->reset('errorMessage');

        if (!$this->codeSent) {
            $this->errorMessage = 'Klik tombol "Kirim Kode Verifikasi" terlebih dahulu untuk mendapatkan kode OTP.';
            return;
        }

        $code = preg_replace('/\D/', '', trim($this->otpInput));
        if (strlen($code) !== 6) {
            $this->errorMessage = 'Masukkan 6 digit angka kode verifikasi dari email.';
            return;
        }

        $cacheKey = $this->getCacheKey();
        $cached = Cache::get($cacheKey);

        if (!$cached || empty($cached['hash'])) {
            $this->codeSent = false;
            $this->errorMessage = 'Kode verifikasi sudah kedaluwarsa. Silakan klik "Kirim Kode Verifikasi" lagi.';
            return;
        }

        $attempts = (int) ($cached['attempts'] ?? 0) + 1;

        if ($attempts > 5) {
            Cache::forget($cacheKey);
            $this->codeSent = false;
            $this->errorMessage = 'Batas percobaan salah terlampaui (5x). Silakan minta kode verifikasi baru.';
            return;
        }

        if (!Hash::check($code, $cached['hash'])) {
            $cached['attempts'] = $attempts;
            Cache::put($cacheKey, $cached, now()->addMinutes(15));
            $sisa = 5 - $attempts;
            $this->errorMessage = "Kode verifikasi tidak valid. Sisa percobaan: {$sisa}x.";
            return;
        }

        Cache::forget($cacheKey);
        Cache::forget($this->getCooldownKey());

        session([
            'chat_logs_verified_until' => now()->addHours(2)->timestamp,
            'chat_logs_verified_user_id' => Auth::id(),
        ]);

        $this->dispatch('chat-logs-unlocked');
    }

    public function render()
    {
        return view('livewire.superadmin.components.chat-logs.otp-security-gate');
    }
}