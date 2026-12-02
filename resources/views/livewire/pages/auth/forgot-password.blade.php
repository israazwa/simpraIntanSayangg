<?php

use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;

use function Livewire\Volt\layout;
use function Livewire\Volt\rules;
use function Livewire\Volt\state;

layout('layouts.guest');

state(['email' => '']);

rules(['email' => ['required', 'string', 'email']]);

$sendPasswordResetLink = function () {
    $this->validate();

    $status = Password::sendResetLink(
        $this->only('email')
    );

    if ($status != Password::RESET_LINK_SENT) {
        $this->addError('email', __($status));

        return;
    }

    $this->reset('email');

    Session::flash('status', __($status));
};

?>

<div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 bg-[#F8F5FF]">
    
    <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl border border-[#D9E2F2] rounded-3xl overflow-hidden transition-all duration-300 ease-in-out relative">
        
        <!-- Tombol Kembali ke Halaman Login -->
        <div class="mb-4">
            <a href="{{ route('login') }}" 
               wire:navigate 
               class="inline-flex items-center gap-2 px-3.5 py-2 bg-[#F8F5FF] hover:bg-[#8B5CF6]/10 text-[#8B5CF6] border border-[#8B5CF6]/30 hover:border-[#8B5CF6] rounded-xl font-bold text-xs shadow-xs transition-all duration-200 cursor-pointer group">
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali ke Login</span>
            </a>
        </div>

        <div class="flex justify-center mb-4">
            <a href="/" wire:navigate>
                <x-application-logo class="w-16 h-16 fill-current text-[#8B5CF6]" />
            </a>
        </div>

        <div class="mb-6 text-center">
            <h2 class="text-2xl font-extrabold text-[#1E1B4B]">Lupa Password?</h2>
            <p class="text-xs text-[#6B7280] mt-1 leading-relaxed">
                Masukkan alamat email akun Anda. Kami akan mengirimkan tautan untuk mengatur ulang password baru.
            </p>
        </div>

        <!-- Session Status Notification -->
        <x-auth-session-status class="mb-4 text-xs font-semibold text-emerald-600 bg-emerald-50 p-3 rounded-xl border border-emerald-200" :status="session('status')" />

        <form wire:submit="sendPasswordResetLink" class="space-y-4">
            <!-- Email Address -->
            <div>
                <x-input-label for="email" :value="__('Alamat Email')" class="font-bold text-xs text-[#1E1B4B]" />
                <x-text-input 
                    wire:model="email" 
                    id="email" 
                    class="block mt-1 w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B]" 
                    type="email" 
                    name="email" 
                    required 
                    autofocus 
                    placeholder="nama@email.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px]" />
            </div>

            <!-- Tombol Submit Kirim Email dengan Loading State -->
            <div class="pt-2">
                <button type="submit" 
                        wire:loading.attr="disabled"
                        wire:target="sendPasswordResetLink"
                        class="w-full py-2.5 px-4 bg-[#8B5CF6] hover:bg-[#7C3AED] disabled:opacity-75 disabled:cursor-wait text-white font-bold text-xs rounded-xl shadow-xs transition duration-150 ease-in-out cursor-pointer flex items-center justify-center gap-2">
                    
                    <!-- Spinner Loader (Tampil Saat Memproses) -->
                    <svg wire:loading wire:target="sendPasswordResetLink" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>

                    <!-- Icon Surat (Sembunyi Saat Loading) -->
                    <svg wire:loading.remove wire:target="sendPasswordResetLink" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                    </svg>
                    
                    <span wire:loading.remove wire:target="sendPasswordResetLink">Kirim Link Reset Password</span>
                    <span wire:loading wire:target="sendPasswordResetLink">Mengirimkan Link...</span>
                </button>
            </div>
        </form>

    </div>
</div>