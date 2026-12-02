<?php

use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;
use Illuminate\Validation\Rules;

use function Livewire\Volt\layout;
use function Livewire\Volt\rules;
use function Livewire\Volt\state;

layout('layouts.guest');

state('token')->locked();

state([
    'email' => fn () => request()->string('email')->value(),
    'password' => '',
    'password_confirmation' => ''
]);

rules([
    'token' => ['required'],
    'email' => ['required', 'string', 'email'],
    'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
]);

$resetPassword = function () {
    $this->validate();

    $status = Password::reset(
        $this->only('email', 'password', 'password_confirmation', 'token'),
        function ($user) {
            $user->forceFill([
                'password' => Hash::make($this->password),
                'remember_token' => Str::random(60),
            ])->save();

            event(new PasswordReset($user));
        }
    );

    if ($status != Password::PASSWORD_RESET) {
        $this->addError('email', __($status));

        return;
    }

    Session::flash('status', __($status));

    $this->redirectRoute('login', navigate: true);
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
                <span>Batal & Kembali</span>
            </a>
        </div>

        <div class="flex justify-center mb-4">
            <a href="/" wire:navigate>
                <x-application-logo class="w-16 h-16 fill-current text-[#8B5CF6]" />
            </a>
        </div>

        <div class="mb-6 text-center">
            <h2 class="text-2xl font-extrabold text-[#1E1B4B]">Atur Ulang Password</h2>
            <p class="text-xs text-[#6B7280] mt-1 leading-relaxed">
                Buat password baru yang aman untuk akun SIMPRA Anda.
            </p>
        </div>

        <form wire:submit="resetPassword" class="space-y-4">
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
                    autocomplete="username" 
                    placeholder="nama@email.com" />
                <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px]" />
            </div>

            <!-- Password Baru -->
            <div x-data="{ showNewPass: false }">
                <x-input-label for="password" :value="__('Password Baru')" class="font-bold text-xs text-[#1E1B4B]" />
                <div class="relative mt-1">
                    <x-text-input 
                        wire:model="password" 
                        id="password" 
                        class="block w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B] pr-10" 
                        x-bind:type="showNewPass ? 'text' : 'password'" 
                        name="password" 
                        required 
                        autocomplete="new-password" 
                        placeholder="Minimal 8 karakter" />
                    
                    <button 
                        type="button" 
                        @click="showNewPass = !showNewPass" 
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#6B7280] hover:text-[#1E1B4B] focus:outline-none cursor-pointer">
                        <svg x-show="!showNewPass" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showNewPass" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 5.656m1.138-1.138A3.001 3.001 0 0112 15c-.412 0-.796-.123-1.121-.334m-3.957-3.957A9.954 9.954 0 0012 19c4.478 0 8.268-2.943 9.542-7a10.025 10.025 0 00-4.132-5.411m0 0L21 21M3 3l3.59 3.59m0 0A9.953 9.953 0 003 12c1.274 4.057 5.064 7 9.542 7.001c1.455 0 2.822-.31 4.045-.867m-11.411-1.411A5 5 0 0013.828 6.172z" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1 text-[10px]" />
            </div>

            <!-- Konfirmasi Password Baru -->
            <div x-data="{ showConfPass: false }">
                <x-input-label for="password_confirmation" :value="__('Konfirmasi Password Baru')" class="font-bold text-xs text-[#1E1B4B]" />
                <div class="relative mt-1">
                    <x-text-input 
                        wire:model="password_confirmation" 
                        id="password_confirmation" 
                        class="block w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B] pr-10" 
                        x-bind:type="showConfPass ? 'text' : 'password'" 
                        name="password_confirmation" 
                        required 
                        autocomplete="new-password" 
                        placeholder="Ketik ulang password baru" />
                    
                    <button 
                        type="button" 
                        @click="showConfPass = !showConfPass" 
                        class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#6B7280] hover:text-[#1E1B4B] focus:outline-none cursor-pointer">
                        <svg x-show="!showConfPass" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                        </svg>
                        <svg x-show="showConfPass" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 5.656m1.138-1.138A3.001 3.001 0 0112 15c-.412 0-.796-.123-1.121-.334m-3.957-3.957A9.954 9.954 0 0012 19c4.478 0 8.268-2.943 9.542-7a10.025 10.025 0 00-4.132-5.411m0 0L21 21M3 3l3.59 3.59m0 0A9.953 9.953 0 003 12c1.274 4.057 5.064 7 9.542 7.001c1.455 0 2.822-.31 4.045-.867m-11.411-1.411A5 5 0 0013.828 6.172z" />
                        </svg>
                    </button>
                </div>
                <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1 text-[10px]" />
            </div>

            <!-- Tombol Submit Reset Password dengan Livewire Loading State -->
            <div class="pt-2">
                <button type="submit" 
                        wire:loading.attr="disabled"
                        wire:target="resetPassword"
                        class="w-full py-2.5 px-4 bg-[#8B5CF6] hover:bg-[#7C3AED] disabled:opacity-75 disabled:cursor-wait text-white font-bold text-xs rounded-xl shadow-xs transition duration-150 ease-in-out cursor-pointer flex items-center justify-center gap-2">
                    
                    <svg wire:loading wire:target="resetPassword" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>

                    <svg wire:loading.remove wire:target="resetPassword" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    
                    <span wire:loading.remove wire:target="resetPassword">Simpan Password Baru</span>
                    <span wire:loading wire:target="resetPassword">Menyimpan Password...</span>
                </button>
            </div>
        </form>

    </div>
</div>