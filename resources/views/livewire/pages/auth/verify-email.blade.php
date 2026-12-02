<?php

use App\Livewire\Actions\Logout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;

use function Livewire\Volt\layout;

layout('layouts.guest');

$sendVerification = function () {
    if (Auth::user()->hasVerifiedEmail()) {
        $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);

        return;
    }

    Auth::user()->sendEmailVerificationNotification();

    Session::flash('status', 'verification-link-sent');
};

$logout = function (Logout $logout) {
    $logout();

    $this->redirect('/', navigate: true);
};

?>

<div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 bg-[#F8F5FF]">
    
    <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl border border-[#D9E2F2] rounded-3xl overflow-hidden transition-all duration-300 ease-in-out relative">
        
        <div class="flex justify-center mb-4">
            <a href="/" wire:navigate>
                <x-application-logo class="w-16 h-16 fill-current text-[#8B5CF6]" />
            </a>
        </div>

        <div class="mb-6 text-center">
            <h2 class="text-2xl font-extrabold text-[#1E1B4B]">Verifikasi Alamat Email</h2>
            <p class="text-xs text-[#6B7280] mt-2 leading-relaxed">
                Terima kasih telah mendaftar! Sebelum memulai, silakan verifikasi email Anda dengan mengklik tautan yang baru saja kami kirimkan. Jika tidak menerimanya, kami dapat mengirimkannya kembali.
            </p>
        </div>

        <!-- Status Email Terkirim -->
        @if (session('status') == 'verification-link-sent')
            <div class="mb-5 p-3 rounded-xl bg-emerald-50 border border-emerald-200 text-xs font-semibold text-emerald-600 text-center">
                Tautan verifikasi baru telah dikirimkan ke alamat email yang Anda gunakan saat pendaftaran.
            </div>
        @endif

        <div class="space-y-3 pt-2">
            <!-- Tombol Kirim Ulang Email Verifikasi (Dengan Loading State) -->
            <button wire:click="sendVerification" 
                    type="button" 
                    wire:loading.attr="disabled"
                    wire:target="sendVerification"
                    class="w-full py-2.5 px-4 bg-[#8B5CF6] hover:bg-[#7C3AED] disabled:opacity-75 disabled:cursor-wait text-white font-bold text-xs rounded-xl shadow-xs transition duration-150 ease-in-out cursor-pointer flex items-center justify-center gap-2">
                
                <svg wire:loading wire:target="sendVerification" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>

                <svg wire:loading.remove wire:target="sendVerification" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                </svg>
                
                <span wire:loading.remove wire:target="sendVerification">Kirim Ulang Email Verifikasi</span>
                <span wire:loading wire:target="sendVerification">Mengirimkan Email...</span>
            </button>

            <!-- Tombol Keluar / Log Out (Dengan Loading State) -->
            <button wire:click="logout" 
                    type="button" 
                    wire:loading.attr="disabled"
                    wire:target="logout"
                    class="w-full py-2.5 px-4 bg-[#F8F5FF] hover:bg-rose-50 text-[#6B7280] hover:text-rose-600 border border-[#D9E2F2] hover:border-rose-200 disabled:opacity-75 disabled:cursor-wait font-bold text-xs rounded-xl shadow-xs transition duration-150 ease-in-out cursor-pointer flex items-center justify-center gap-2">
                
                <svg wire:loading wire:target="logout" class="animate-spin w-4 h-4 text-rose-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                </svg>

                <svg wire:loading.remove wire:target="logout" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                </svg>
                
                <span wire:loading.remove wire:target="logout">Keluar (Log Out)</span>
                <span wire:loading wire:target="logout">Mengeluarkan Akun...</span>
            </button>
        </div>

    </div>
</div>