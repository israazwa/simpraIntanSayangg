<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';
    public string $password_confirmation = '';
    public string $verification_code = '';

    public string $generated_code = '';
    public ?int $code_expires_at = null;
    public string $errorMessage = '';

    public function generateSecurityCode(): void
    {
        $this->generated_code = strtoupper(Str::random(8));
        $this->code_expires_at = now()->addSeconds(15)->timestamp;
        $this->verification_code = '';
        $this->errorMessage = '';
        $this->resetErrorBag();
    }

    public function updatePassword(): void
    {
        $this->errorMessage = '';

        if (!$this->code_expires_at || now()->timestamp > $this->code_expires_at) {
            $this->errorMessage = 'Kode keamanan telah kedaluwarsa! Kode baru telah dibuat otomatis.';
            $this->generateSecurityCode();
            return;
        }

        if (strtoupper(trim($this->verification_code)) !== $this->generated_code) {
            $this->errorMessage = 'Kode unik yang Anda masukkan tidak sesuai. Silakan coba lagi.';
            return;
        }

        try {
            $validated = $this->validate([
                'password' => ['required', 'string', Password::defaults(), 'confirmed'],
            ]);
        } catch (ValidationException $e) {
            $this->errorMessage = 'Format kata sandi baru tidak memenuhi syarat atau tidak cocok.';
            throw $e;
        }

        Auth::user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        $this->reset('password', 'password_confirmation', 'verification_code', 'generated_code', 'code_expires_at', 'errorMessage');
        
        // Dispatch event untuk indikator tersimpan dan menutup modal
        $this->dispatch('password-updated');
        $this->dispatch('close-password-modal');
    }
}; ?>

<section x-data="{ 
    modalOpen: false,
    timeLeft: 15,
    timer: null,

    openVerificationModal() {
        if (! $wire.password || $wire.password !== $wire.password_confirmation) {
            $wire.updatePassword();
            return;
        }

        $wire.generateSecurityCode().then(() => {
            this.modalOpen = true;
            this.startTimer();
        });
    },

    closeModal() {
        this.modalOpen = false;
        clearInterval(this.timer);
        this.timeLeft = 15;
    },

    startTimer() {
        clearInterval(this.timer);
        this.timeLeft = 15;

        this.timer = setInterval(() => {
            if (this.timeLeft > 1) {
                this.timeLeft--;
            } else {
                this.refreshCode();
            }
        }, 1000);
    },

    refreshCode() {
        $wire.generateSecurityCode().then(() => {
            this.startTimer();
        });
    }
}"
@close-password-modal.window="closeModal()">

    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Update Password') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Pastikan akun Anda menggunakan kata sandi yang kuat dan aman.') }}
        </p>
    </header>

    <form @submit.prevent="openVerificationModal()" class="mt-6 space-y-6">
        <div>
            <x-input-label for="update_password_password" :value="__('New Password')" />
            <x-text-input wire:model="password" id="update_password_password" name="password" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <div>
            <x-input-label for="update_password_password_confirmation" :value="__('Confirm Password')" />
            <x-text-input wire:model="password_confirmation" id="update_password_password_confirmation" name="password_confirmation" type="password" class="mt-1 block w-full" required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button type="submit">{{ __('Save') }}</x-primary-button>

            <x-action-message class="me-3" on="password-updated">
                {{ __('Saved.') }}
            </x-action-message>
        </div>
    </form>

    <!-- MODAL VERIFIKASI KODE UNIK -->
    <template x-teleport="body">
        <div x-show="modalOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[99999] bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4"
             x-cloak>
            
            <div @click.outside="closeModal()" 
                 x-show="modalOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white p-6 rounded-3xl border border-slate-200 shadow-2xl w-full max-w-sm space-y-4 text-center">
                
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                    </svg>
                </div>

                <div class="space-y-1">
                    <h3 class="text-base font-bold text-slate-900">Konfirmasi Kode Keamanan</h3>
                    <p class="text-xs text-slate-500">Ketik kode unik 8 karakter di bawah ini untuk menyimpan password baru.</p>
                </div>

                <!-- ALERT ERROR JIKA GAGAL -->
                @if(!empty($errorMessage))
                    <div class="p-3 bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold rounded-2xl text-left flex items-start gap-2.5">
                        <svg class="w-4 h-4 text-rose-500 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        <span>{{ $errorMessage }}</span>
                    </div>
                @endif

                <!-- WADAH KODE UNIK (BERKEDIP MERAH JIKA SISA WAKTU < 6 DETIK) -->
                <div class="border rounded-2xl p-4 space-y-2 transition-all duration-300"
                     :class="timeLeft < 6 
                        ? 'bg-rose-50 border-rose-300 animate-pulse' 
                        : 'bg-slate-50 border-slate-200'">
                    
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider"
                              :class="timeLeft < 6 ? 'text-rose-600' : 'text-slate-400'">
                            Kode Unik Anda:
                        </span>
                        
                        <span class="text-xs font-bold px-2 py-0.5 rounded-md flex items-center gap-1 transition-colors duration-300"
                              :class="timeLeft < 6 
                                ? 'bg-rose-100 text-rose-700' 
                                : 'bg-indigo-50 text-indigo-600'">
                            <svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span x-text="timeLeft + 's'"></span>
                        </span>
                    </div>

                    <!-- TEKS KODE UNIK -->
                    <div class="text-2xl font-black tracking-widest font-mono select-all py-1 transition-colors duration-300"
                         :class="timeLeft < 6 ? 'text-rose-700' : 'text-slate-800'">
                        <span wire:loading.remove wire:target="generateSecurityCode" x-text="$wire.generated_code">--------</span>
                        <span wire:loading wire:target="generateSecurityCode" class="text-sm font-normal text-slate-400">Memuat kode...</span>
                    </div>

                    <!-- PROGRESS BAR (MERAH SAAT SISA WAKTU < 6 DETIK) -->
                    <div class="w-full bg-slate-200 h-1 rounded-full overflow-hidden">
                        <div class="h-full transition-all duration-1000 ease-linear"
                             :class="timeLeft < 6 ? 'bg-rose-600' : 'bg-indigo-600'"
                             :style="{ width: ((timeLeft / 15) * 100) + '%' }"></div>
                    </div>
                </div>

                <!-- FORM VERIFIKASI -->
                <form wire:submit="updatePassword" class="space-y-4">
                    <div>
                        <input type="text" 
                               wire:model="verification_code" 
                               maxlength="8" 
                               placeholder="MASUKKAN 8 KODE"
                               class="w-full text-center tracking-widest font-mono uppercase text-sm font-bold border border-slate-300 rounded-xl py-2.5 focus:ring-2 focus:ring-indigo-500 focus:border-indigo-500" 
                               required />
                    </div>

                    <div class="flex items-center gap-2">
                        <button type="button" 
                                @click="closeModal()" 
                                class="w-1/2 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                            Batal
                        </button>

                        <button type="submit" 
                                class="w-1/2 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                            Simpan Password
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </template>
</section>