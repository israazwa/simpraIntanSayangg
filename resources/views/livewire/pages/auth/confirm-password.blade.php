<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

use function Livewire\Volt\layout;
use function Livewire\Volt\rules;
use function Livewire\Volt\state;

layout('layouts.guest');

state(['password' => '']);

rules(['password' => ['required', 'string']]);

$confirmPassword = function () {
    $this->validate();

    if (! Auth::guard('web')->validate([
        'email' => Auth::user()->email,
        'password' => $this->password,
    ])) {
        throw ValidationException::withMessages([
            'password' => __('auth.password'),
        ]);
    }

    session(['auth.password_confirmed_at' => time()]);

    $this->redirectIntended(default: route('dashboard', absolute: false), navigate: true);
};

?>

<div class="min-h-screen flex flex-col justify-center items-center py-12 px-4 sm:px-6 lg:px-8 bg-[#F8F5FF]">
    
    <div class="w-full sm:max-w-md px-6 py-8 bg-white shadow-xl border border-[#D9E2F2] rounded-3xl overflow-hidden transition-all duration-300 ease-in-out relative">
        
        <!-- Tombol Batal / Kembali -->
        <div class="mb-4">
            <a href="{{ route('dashboard') }}" 
               wire:navigate 
               class="inline-flex items-center gap-2 px-3.5 py-2 bg-[#F8F5FF] hover:bg-[#8B5CF6]/10 text-[#8B5CF6] border border-[#8B5CF6]/30 hover:border-[#8B5CF6] rounded-xl font-bold text-xs shadow-xs transition-all duration-200 cursor-pointer group">
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Batal & Kembali</span>
            </a>
        </div>

        <div class="flex justify-center mb-4">
            <a href="/" wire:navigate>
                <x-application-logo class="w-16 h-16 fill-current text-[#8B5CF6]" />
            </a>
        </div>

        <div class="mb-6 text-center">
            <h2 class="text-2xl font-extrabold text-[#1E1B4B]">Konfirmasi Password</h2>
            <p class="text-xs text-[#6B7280] mt-1 leading-relaxed">
                Ini adalah area aman aplikasi. Silakan konfirmasi password Anda sebelum melanjutkan tindakan.
            </p>
        </div>

        <form wire:submit="confirmPassword" class="space-y-4">
            <!-- Password Field -->
            <div x-data="{ showPass: false }">
                <x-input-label for="password" :value="__('Password')" class="font-bold text-xs text-[#1E1B4B]" />
                <div class="relative mt-1">
                    <x-text-input 
                        wire:model="password" 
                        id="password" 
                        class="block w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B] pr-10" 
                        x-bind:type="showPass ? 'text' : 'password'" 
                        name="password" 
                        required 
                        autofocus
                        autocomplete="current-password" 
                        placeholder="••••••••" />
                    
                    <button 
                        type="button" 
                        @click="showPass = !showPass" 
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#6B7280] hover:text-[#1E1B4B] focus:outline-none cursor-pointer">
                        <svg x-show="!showPass" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showPass" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 5.656m1.138-1.138A3.001 3.001 0 0112 15c-.412 0-.796-.123-1.121-.334m-3.957-3.957A9.954 9.954 0 0012 19c4.478 0 8.268-2.943 9.542-7a10.025 10.025 0 00-4.132-5.411m0 0L21 21M3 3l3.59 3.59m0 0A9.953 9.953 0 003 12c1.274 4.057 5.064 7 9.542 7.001c1.455 0 2.822-.31 4.045-.867m-11.411-1.411A5 5 0 0013.828 6.172z" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-[10px]" />
            </div>

            <!-- Tombol Submit Konfirmasi dengan Loading State -->
            <div class="pt-2">
                <button type="submit" 
                        wire:loading.attr="disabled"
                        wire:target="confirmPassword"
                        class="w-full py-2.5 px-4 bg-[#8B5CF6] hover:bg-[#7C3AED] disabled:opacity-75 disabled:cursor-wait text-white font-bold text-xs rounded-xl shadow-xs transition duration-150 ease-in-out cursor-pointer flex items-center justify-center gap-2">
                    
                    <svg wire:loading wire:target="confirmPassword" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>

                    <svg wire:loading.remove wire:target="confirmPassword" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                    
                    <span wire:loading.remove wire:target="confirmPassword">Konfirmasi Password</span>
                    <span wire:loading wire:target="confirmPassword">Memverifikasi...</span>
                </button>
            </div>
        </form>

    </div>
</div>