<?php

use App\Livewire\Actions\Logout;
use App\Notifications\AccountDeletedNotification;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Str;
use Livewire\Volt\Component;

new class extends Component
{
    public string $password = '';
    public string $verification_code = '';
    public string $generated_code = '';
    public ?int $code_expires_at = null;
    public string $errorMessage = '';

    /**
     * Generate Kode Unik 8 Karakter (Validasi 15 Detik)
     */
    public function generateSecurityCode(): void
    {
        $this->generated_code = strtoupper(Str::random(8));
        $this->code_expires_at = now()->addSeconds(15)->timestamp;
        $this->verification_code = '';
        $this->errorMessage = '';
        $this->resetErrorBag();
    }

    /**
     * Hapus akun pengguna setelah password dan kode unik terverifikasi.
     */
    public function deleteUser(Logout $logout): void
    {
        $this->errorMessage = '';

        // 1. Validasi Password
        if (! Hash::check($this->password, Auth::user()->password)) {
            $this->addError('password', __('Password yang Anda masukkan salah.'));
            return;
        }

        // 2. Cek Kedaluwarsa Kode Unik (15 Detik)
        if (! $this->code_expires_at || now()->timestamp > $this->code_expires_at) {
            $this->errorMessage = 'Kode keamanan telah kedaluwarsa! Kode baru telah dibuat otomatis.';
            $this->generateSecurityCode();
            return;
        }

        // 3. Cek Kesesuaian Kode Unik
        if (strtoupper(trim($this->verification_code)) !== $this->generated_code) {
            $this->errorMessage = 'Kode unik yang Anda masukkan tidak sesuai. Silakan coba lagi.';
            return;
        }

        $user = Auth::user();

        // Kirim Notifikasi Email Sebelum Dihapus
        if ($user && $user->email) {
            Notification::route('mail', $user->email)
                ->notify(new AccountDeletedNotification($user->name));
        }

        // Logout dan Hapus User
        tap($user, $logout(...))->delete();

        $this->redirect('/', navigate: true);
    }
}; ?>

<section class="space-y-6" 
         x-data="{ 
            modalOpen: false,
            timeLeft: 15,
            timer: null,

            openModal() {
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
         }">

    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Delete Account') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __('Setelah akun dihapus, seluruh data dan sumber daya akan dihapus secara permanen. Sebelum menghapus akun, pastikan Anda telah mengunduh data penting yang ingin disimpan.') }}
        </p>
    </header>

    <x-danger-button @click="openModal()">
        {{ __('Delete Account') }}
    </x-danger-button>

    <!-- MODAL HAPUS AKUN VERIFIKASI KODE UNIK -->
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
                 class="bg-white p-6 rounded-3xl border border-slate-200 shadow-2xl w-full max-w-md space-y-4 text-center">
                
                <div class="w-12 h-12 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                </div>

                <div class="space-y-1">
                    <h3 class="text-base font-bold text-slate-900">Konfirmasi Penghapusan Akun</h3>
                    <p class="text-xs text-slate-500">Masukkan password dan kode unik 8 karakter di bawah ini untuk menghapus akun permanen.</p>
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

                <!-- WADAH KODE UNIK (BERKEDIP KUNING DULU, LALU MERAH SAAT CRITICAL) -->
                <div class="border rounded-2xl p-4 space-y-2 transition-all duration-300"
                     :class="timeLeft < 5 
                        ? 'bg-rose-50 border-rose-300 animate-pulse' 
                        : (timeLeft < 8 
                            ? 'bg-amber-50 border-amber-300 animate-pulse' 
                            : 'bg-slate-50 border-slate-200')">
                    
                    <div class="flex items-center justify-between">
                        <span class="text-[10px] font-bold uppercase tracking-wider"
                              :class="timeLeft < 5 ? 'text-rose-600' : (timeLeft < 8 ? 'text-amber-600' : 'text-slate-400')">
                            Kode Konfirmasi Anda:
                        </span>
                        
                        <span class="text-xs font-bold px-2 py-0.5 rounded-md flex items-center gap-1 transition-colors duration-300"
                              :class="timeLeft < 5 
                                ? 'bg-rose-100 text-rose-700' 
                                : (timeLeft < 8 
                                    ? 'bg-amber-100 text-amber-700' 
                                    : 'bg-indigo-50 text-indigo-600')">
                            <svg class="w-3 h-3 animate-spin" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span x-text="timeLeft + 's'"></span>
                        </span>
                    </div>

                    <!-- TEKS KODE UNIK 8 KARAKTER -->
                    <div class="text-2xl font-black tracking-widest font-mono select-all py-1 transition-colors duration-300"
                         :class="timeLeft < 5 ? 'text-rose-700' : (timeLeft < 8 ? 'text-amber-700' : 'text-slate-800')">
                        <span wire:loading.remove wire:target="generateSecurityCode" x-text="$wire.generated_code">--------</span>
                        <span wire:loading wire:target="generateSecurityCode" class="text-sm font-normal text-slate-400">Memuat kode...</span>
                    </div>

                    <!-- PROGRESS BAR REAKTIF -->
                    <div class="w-full bg-slate-200 h-1 rounded-full overflow-hidden">
                        <div class="h-full transition-all duration-1000 ease-linear"
                             :class="timeLeft < 5 ? 'bg-rose-600' : (timeLeft < 8 ? 'bg-amber-500' : 'bg-indigo-600')"
                             :style="{ width: ((timeLeft / 15) * 100) + '%' }"></div>
                    </div>
                </div>

                <!-- FORM VERIFIKASI DELETE -->
                <form wire:submit="deleteUser" class="space-y-4 text-left">
                    <div>
                        <x-input-label for="password" value="{{ __('Password Anda') }}" class="text-xs font-semibold" />
                        <x-text-input wire:model="password" id="password" type="password" class="mt-1 block w-full text-xs" placeholder="Masukkan password akun" required />
                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-xs" />
                    </div>

                    <div>
                        <x-input-label for="verification_code" value="{{ __('Kode Unik 8 Karakter') }}" class="text-xs font-semibold" />
                        <input type="text" 
                               wire:model="verification_code" 
                               maxlength="8" 
                               placeholder="MASUKKAN KODE"
                               class="mt-1 w-full text-center tracking-widest font-mono uppercase text-sm font-bold border border-slate-300 rounded-xl py-2 focus:ring-2 focus:ring-rose-500 focus:border-rose-500" 
                               required />
                    </div>

                    <div class="flex items-center gap-2 pt-2">
                        <button type="button" 
                                @click="closeModal()" 
                                class="w-1/2 py-2.5 text-xs font-bold text-slate-600 hover:bg-slate-100 rounded-xl transition">
                            Batal
                        </button>

                        <button type="submit" 
                                class="w-1/2 py-2.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-sm transition">
                            Hapus Akun Permanen
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </template>
</section>