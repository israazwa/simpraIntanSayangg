<?php

use App\Livewire\Forms\LoginForm;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\Rules;

use function Livewire\Volt\form;
use function Livewire\Volt\layout;
use function Livewire\Volt\rules;
use function Livewire\Volt\state;

layout('layouts.guest');

form(LoginForm::class);

state([
    'name' => '',
    'nim' => '',
    'email' => '',
    'password' => '',
    'password_confirmation' => '',
]);

$login = function () {
    $this->validate();

    $this->form->authenticate();

    Session::regenerate();
    $user = Auth::user();
    Auth::user()->touch();
    if (in_array($user->role, ['admin', 'superadmin', 'dosen'])) {
        return $this->redirect(route('destination', absolute: false));
    }

    return $this->redirectIntended(default: route('siswa.dashboard', absolute: false));
};

$register = function () {
    $validated = $this->validate([
        'name' => ['required', 'string', 'max:255'],
        'nim' => ['nullable', 'string', 'max:50'],
        'email' => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:'.User::class],
        'password' => ['required', 'string', 'confirmed', Rules\Password::defaults()],
    ]);

    $validated['password'] = Hash::make($validated['password']);

    event(new Registered($user = User::create($validated)));
    Auth::user()->touch();
    Auth::login($user);

    $this->redirect(route('dashboard', absolute: false));
};

?>
<section class="min-h-screen flex flex-col justify-center items-center py-8 px-4 sm:px-6 lg:px-8 font-sans animate-bg-contrast" style="background-color: rgba(248, 245, 255, 0.1);">
    
    <style>
        @keyframes bg-contrast-in {
               0% {
                background-color: rgba(248, 245, 255, 1);
            }
            100% {
                background-color: rgb(130, 55, 205,0.4);   
            }
        }
        .animate-bg-contrast {
            animation: bg-contrast-in 1s cubic-bezier(0.4, 0, 0.2, 1) forwards;
        }
        .custom-scrollbar::-webkit-scrollbar {
            width: 4px;
        }
        .custom-scrollbar::-webkit-scrollbar-track {
            background: transparent;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb {
            background: #E9D5FF;
            border-radius: 9999px;
        }
        .custom-scrollbar::-webkit-scrollbar-thumb:hover {
            background: #8B5CF6;
        }
    </style>

    <div class="w-full sm:max-w-md px-6 py-7 bg-white shadow-xl border border-[#D9E2F2] rounded-3xl overflow-hidden relative" 
        x-data="{ mode: 'login' }">
        
        <div class="mb-3">
            <a href="/" 
               wire:navigate 
               class="inline-flex items-center gap-2 px-3.5 py-1.5 bg-[#F8F5FF] hover:bg-[#8B5CF6]/10 text-[#8B5CF6] border border-[#8B5CF6]/30 hover:border-[#8B5CF6] rounded-xl font-bold text-xs shadow-xs transition-all duration-200 cursor-pointer group">
                <svg class="w-4 h-4 transition-transform duration-200 group-hover:-translate-x-1" 
                    fill="none" 
                    stroke="currentColor" 
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" 
                        stroke-linejoin="round" 
                        stroke-width="2.5" 
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                <span>Kembali</span>
            </a>
        </div>

        <div class="flex justify-center mb-3">
            <a href="/" wire:navigate>
                <x-application-logo class="w-14 h-14 fill-current text-[#8B5CF6]" />
            </a>
        </div>

        <div class="mb-5 text-center">
            <h2 class="text-xl font-extrabold text-[#1E1B4B] transition-all duration-200" 
                x-text="mode === 'login' ? 'Selamat Datang Kembali' : 'Buat Akun Baru'"></h2>
            <p class="text-xs text-[#6B7280] mt-0.5 transition-all duration-200" 
               x-text="mode === 'login' ? 'Silakan masuk ke akun Anda' : 'Lengkapi data untuk mendaftar'"></p>
        </div>

        <div class="relative flex bg-[#F8F5FF] p-1.5 rounded-2xl mb-5 select-none border border-[#D9E2F2]">
            <div class="absolute top-1.5 bottom-1.5 w-[calc(50%-6px)] bg-white rounded-xl shadow-xs transition-transform duration-300 ease-out border border-[#D9E2F2]"
                :class="mode === 'login' ? 'translate-x-0' : 'translate-x-full'"></div>

            <button 
                type="button"
                @click="mode = 'login'"
                :class="mode === 'login' ? 'text-[#1E1B4B] font-extrabold' : 'text-[#6B7280] hover:text-[#1E1B4B] font-bold'"
                class="relative z-10 w-1/2 py-2 text-xs rounded-xl transition-colors duration-200 cursor-pointer">
                Masuk
            </button>

            <button 
                type="button"
                @click="mode = 'register'"
                :class="mode === 'register' ? 'text-[#1E1B4B] font-extrabold' : 'text-[#6B7280] hover:text-[#1E1B4B] font-bold'"
                class="relative z-10 w-1/2 py-2 text-xs rounded-xl transition-colors duration-200 cursor-pointer">
                Daftar
            </button>
        </div>

        <x-auth-session-status class="mb-4" :status="session('status')" />

        <div class="h-[430px] relative overflow-hidden">
            
            <div class="absolute inset-0 w-full h-full overflow-y-auto pr-1 custom-scrollbar"
                x-show="mode === 'login'"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="-translate-x-full opacity-0"
                x-transition:enter-end="translate-x-0 opacity-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="translate-x-0 opacity-100"
                x-transition:leave-end="-translate-x-full opacity-0">

                <div class="mb-4" x-data="{ shimmer: false, loading: false }">
                    <div class="relative p-[2px] rounded-2xl overflow-hidden google-border-gradient">
                        
                        <a href="/auth/google" 
                        @mouseenter="shimmer = true"
                        @mouseleave="shimmer = false"
                        @click="loading = true"
                        :class="{ 'pointer-events-none opacity-80': loading }"
                        class="group relative w-full flex items-center justify-center gap-3 px-4 py-2.5 bg-white hover:bg-[#F3E8FF] active:bg-[#E9D5FF] rounded-[14px] overflow-hidden transition-all duration-300 shadow-xs hover:shadow-md cursor-pointer">
                            
                            <div x-show="shimmer && !loading"
                                x-transition:enter="transition-transform duration-900 ease-in-out"
                                x-transition:enter-start="-translate-x-full -translate-y-full"
                                x-transition:enter-end="translate-x-full translate-y-full"
                                class="absolute -inset-[50%] w-[200%] h-[200%] bg-gradient-to-br from-transparent via-white/80 to-transparent -rotate-45 pointer-events-none z-10">
                            </div>

                            <div class="relative z-20 flex items-center justify-center gap-3 transition-transform duration-200 group-hover:scale-105 group-active:scale-95">
                                <template x-if="loading">
                                    <svg class="animate-spin w-4 h-4 text-[#8B5CF6]" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </template>
                                
                                <template x-if="!loading">
                                    <svg class="w-4 h-4 shrink-0 transition-transform duration-200 group-hover:scale-110" viewBox="0 0 24 24">
                                        <path fill="#4285F4" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                                        <path fill="#34A853" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                                        <path fill="#FBBC05" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.06H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.94l2.85-2.22.81-.63z"/>
                                        <path fill="#EA4335" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.06l3.66 2.84c.87-2.6 3.3-4.52 6.16-4.52z"/>
                                    </svg>
                                </template>

                                <span class="font-bold text-xs text-[#1E1B4B] group-hover:text-black transition-colors duration-200"
                                      x-text="loading ? 'Mengalihkan ke Google...' : 'Lanjutkan dengan Google'">
                                </span>
                            </div>

                        </a>
                    </div>
                </div>

                <style>
                    @property --google-angle {
                        syntax: '<angle>';
                        initial-value: 0deg;
                        inherits: false;
                    }
                    .google-border-gradient {
                        background: conic-gradient(from var(--google-angle), #4285F4, #EA4335, #FBBC05, #34A853, #4285F4);
                        animation: rotateGoogle 3.5s linear infinite;
                    }
                    @keyframes rotateGoogle {
                        to { --google-angle: 360deg; }
                    }
                </style>

                <div class="relative my-4">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-[#D9E2F2]"></div>
                    </div>
                    <div class="relative flex justify-center text-[10px] uppercase">
                        <span class="bg-white px-3 text-[#6B7280] font-bold">atau secara manual</span>
                    </div>
                </div>

                <form wire:submit="login" class="space-y-3.5">
                    <div>
                        <x-input-label for="login_email" :value="__('Email')" class="font-bold text-xs text-[#1E1B4B]" />
                        <x-text-input wire:model="form.email" id="login_email" class="block mt-1 w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B]" type="email" name="email" required autofocus autocomplete="username" placeholder="nama@email.com" />
                        <x-input-error :messages="$errors->get('form.email')" class="mt-1 text-[10px]" />
                    </div>

                    <div x-data="{ showLoginPass: false }">
                        <x-input-label for="login_password" :value="__('Password')" class="font-bold text-xs text-[#1E1B4B]" />
                        <div class="relative mt-1">
                            <x-text-input 
                                wire:model="form.password" 
                                id="login_password" 
                                class="block w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B] pr-10" 
                                x-bind:type="showLoginPass ? 'text' : 'password'" 
                                name="password" 
                                required 
                                autocomplete="current-password" 
                                placeholder="••••••••" />
                            
                            <button 
                                type="button" 
                                @click="showLoginPass = !showLoginPass" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#6B7280] hover:text-[#1E1B4B] focus:outline-none cursor-pointer">
                                <svg x-show="!showLoginPass" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showLoginPass" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 5.656m1.138-1.138A3.001 3.001 0 0112 15c-.412 0-.796-.123-1.121-.334m-3.957-3.957A9.954 9.954 0 0012 19c4.478 0 8.268-2.943 9.542-7a10.025 10.025 0 00-4.132-5.411m0 0L21 21M3 3l3.59 3.59m0 0A9.953 9.953 0 003 12c1.274 4.057 5.064 7 9.542 7.001c1.455 0 2.822-.31 4.045-.867m-11.411-1.411A5 5 0 0013.828 6.172z" />
                                </svg>
                            </button>
                        </div>
                        <x-input-error :messages="$errors->get('form.password')" class="mt-1 text-[10px]" />
                    </div>

                    <div class="flex items-center justify-between text-xs">
                        <label for="remember" class="inline-flex items-center cursor-pointer">
                            <input wire:model="form.remember" id="remember" type="checkbox" class="rounded-md border-[#D9E2F2] text-[#8B5CF6] shadow-xs focus:ring-[#8B5CF6]">
                            <span class="ms-2 text-[#6B7280] font-semibold">{{ __('Remember me') }}</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a class="text-xs text-[#8B5CF6] hover:text-[#7C3AED] font-bold rounded-md focus:outline-none" href="{{ route('password.request') }}" wire:navigate>
                                {{ __('Lupa password?') }}
                            </a>
                        @endif
                    </div>

                    <div class="pt-1">
                        <button type="submit" 
                                wire:loading.attr="disabled"
                                wire:target="login"
                                class="w-full py-2.5 px-4 bg-[#8B5CF6] hover:bg-[#7C3AED] disabled:opacity-75 disabled:cursor-wait text-white font-bold text-xs rounded-xl shadow-xs transition duration-150 ease-in-out cursor-pointer flex items-center justify-center gap-2">
                            
                            <svg wire:loading wire:target="login" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            
                            <span wire:loading.remove wire:target="login">{{ __('Masuk') }}</span>
                            <span wire:loading wire:target="login">{{ __('Memproses...') }}</span>
                        </button>
                    </div>
                </form>
            </div>

            <div class="absolute inset-0 w-full h-full overflow-y-auto pr-1 custom-scrollbar"
                x-show="mode === 'register'"
                x-transition:enter="transition ease-out duration-300 transform"
                x-transition:enter-start="translate-x-full opacity-0"
                x-transition:enter-end="translate-x-0 opacity-100"
                x-transition:leave="transition ease-in duration-200 transform"
                x-transition:leave-start="translate-x-0 opacity-100"
                x-transition:leave-end="translate-x-full opacity-0"
                x-cloak
                x-data="{ 
                    regEmailErr: '',
                    regPass: '',
                    regConfPass: '',
                    showRegPass: false,
                    showConfPass: false,
                    
                    validateEmail(val) {
                        if (!val || val.trim() === '') {
                            this.regEmailErr = '';
                            return;
                        }
                        const regex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                        if (!regex.test(val)) {
                            this.regEmailErr = 'Format email tidak valid (harus mengandung @ dan domain yang benar)';
                        } else {
                            this.regEmailErr = '';
                        }
                    },

                    get strengthScore() {
                        let score = 0;
                        if (this.regPass.length >= 8) score++;
                        if (/[A-Z]/.test(this.regPass)) score++;
                        if (/[0-9]/.test(this.regPass)) score++;
                        if (/[^A-Za-z0-9]/.test(this.regPass)) score++;
                        return score;
                    },

                    get strengthLabel() {
                        if (!this.regPass) return '';
                        if (this.regPass.length < 6) return 'Sangat Lemah';
                        if (this.strengthScore <= 1) return 'Weak';
                        if (this.strengthScore <= 2) return 'Moderate';
                        return 'Strong';
                    },

                    get strengthColor() {
                        if (this.strengthLabel === 'Sangat Lemah' || this.strengthLabel === 'Weak') return 'bg-rose-500';
                        if (this.strengthLabel === 'Moderate') return 'bg-amber-500';
                        if (this.strengthLabel === 'Strong') return 'bg-emerald-500';
                        return 'bg-slate-200';
                    },

                    get isFormValid() {
                        return this.regEmailErr === '' && (this.strengthLabel === 'Moderate' || this.strengthLabel === 'Strong');
                    }
                }">
                <form wire:submit="register" class="space-y-3">
                    <div>
                        <x-input-label for="register_name" :value="__('Nama Lengkap')" class="font-bold text-xs text-[#1E1B4B]" />
                        <x-text-input wire:model="name" id="register_name" class="block mt-1 w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B]" type="text" name="name" required autofocus autocomplete="name" placeholder="Nama Lengkap" />
                        <x-input-error :messages="$errors->get('name')" class="mt-1 text-[10px]" />
                    </div>

                    <div>
                        <div class="flex justify-between items-center">
                            <x-input-label for="register_nim" :value="__('NIM')" class="font-bold text-xs text-[#1E1B4B]" />
                            <span class="text-[10px] text-[#6B7280] font-semibold">(Opsional)</span>
                        </div>
                        <x-text-input wire:model="nim" id="register_nim" class="block mt-1 w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B]" type="text" name="nim" placeholder="Contoh: A11.2023.xxxxx" />
                        <x-input-error :messages="$errors->get('nim')" class="mt-1 text-[10px]" />
                    </div>

                    <div>
                        <x-input-label for="register_email" :value="__('Email')" class="font-bold text-xs text-[#1E1B4B]" />
                        <x-text-input 
                            wire:model="email" 
                            id="register_email" 
                            @blur="validateEmail($event.target.value)"
                            @input="if(regEmailErr) validateEmail($event.target.value)"
                            class="block mt-1 w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B]" 
                            type="email" 
                            name="email" 
                            required 
                            autocomplete="username" 
                            placeholder="nama@email.com" />
                        
                        <div x-show="regEmailErr" x-cloak class="mt-1 text-[10px] font-bold text-rose-500" x-text="regEmailErr"></div>
                        <x-input-error :messages="$errors->get('email')" class="mt-1 text-[10px]" />
                    </div>

                    <div>
                        <x-input-label for="register_password" :value="__('Password')" class="font-bold text-xs text-[#1E1B4B]" />
                        <div class="relative mt-1">
                            <x-text-input 
                                wire:model="password" 
                                id="register_password" 
                                x-model="regPass"
                                class="block w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B] pr-10" 
                                x-bind:type="showRegPass ? 'text' : 'password'" 
                                name="password" 
                                required 
                                autocomplete="new-password" 
                                placeholder="Minimal 8 karakter" />
                            
                            <button 
                                type="button" 
                                @click="showRegPass = !showRegPass" 
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-[#6B7280] hover:text-[#1E1B4B] focus:outline-none cursor-pointer">
                                <svg x-show="!showRegPass" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showRegPass" x-cloak class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 5.656m1.138-1.138A3.001 3.001 0 0112 15c-.412 0-.796-.123-1.121-.334m-3.957-3.957A9.954 9.954 0 0012 19c4.478 0 8.268-2.943 9.542-7a10.025 10.025 0 00-4.132-5.411m0 0L21 21M3 3l3.59 3.59m0 0A9.953 9.953 0 003 12c1.274 4.057 5.064 7 9.542 7.001c1.455 0 2.822-.31 4.045-.867m-11.411-1.411A5 5 0 0013.828 6.172z" />
                                </svg>
                            </button>
                        </div>

                        <div class="mt-2 space-y-1" x-show="regPass.length > 0" x-cloak>
                            <div class="flex justify-between items-center text-[10px] font-bold">
                                <span class="text-[#6B7280]">Kekuatan Password:</span>
                                <span :class="{
                                    'text-rose-500': strengthLabel === 'Weak' || strengthLabel === 'Sangat Lemah',
                                    'text-amber-500': strengthLabel === 'Moderate',
                                    'text-emerald-500': strengthLabel === 'Strong'
                                }" x-text="strengthLabel"></span>
                            </div>

                            <div class="h-1.5 w-full bg-slate-100 rounded-full overflow-hidden flex gap-1">
                                <div class="h-full transition-all duration-300 rounded-full w-1/3" :class="regPass.length > 0 ? strengthColor : 'bg-transparent'"></div>
                                <div class="h-full transition-all duration-300 rounded-full w-1/3" :class="strengthScore >= 2 ? strengthColor : 'bg-slate-200'"></div>
                                <div class="h-full transition-all duration-300 rounded-full w-1/3" :class="strengthScore >= 3 ? strengthColor : 'bg-slate-200'"></div>
                            </div>
                        </div>

                        <x-input-error :messages="$errors->get('password')" class="mt-1 text-[10px]" />
                    </div>

                    <div>
                        <x-input-label for="password_confirmation" :value="__('Konfirmasi Password')" class="font-bold text-xs text-[#1E1B4B]" />
                        <div class="relative mt-1">
                            <x-text-input 
                                wire:model="password_confirmation" 
                                id="password_confirmation" 
                                x-model="regConfPass"
                                class="block w-full rounded-xl border-[#D9E2F2] bg-[#F8F5FF] focus:bg-white focus:border-[#8B5CF6] focus:ring-[#8B5CF6] text-xs text-[#1E1B4B] pr-10" 
                                x-bind:type="showConfPass ? 'text' : 'password'" 
                                name="password_confirmation" 
                                required 
                                autocomplete="new-password" 
                                placeholder="Ketik ulang password" />
                            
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

                    <div class="pt-1">
                        <button type="submit" 
                                :disabled="!isFormValid"
                                wire:loading.attr="disabled"
                                wire:target="register"
                                class="w-full py-2.5 px-4 bg-[#8B5CF6] hover:bg-[#7C3AED] disabled:opacity-50 disabled:cursor-not-allowed text-white font-bold text-xs rounded-xl shadow-xs transition duration-150 ease-in-out cursor-pointer flex items-center justify-center gap-2">
                            
                            <svg wire:loading wire:target="register" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>

                            <span wire:loading.remove wire:target="register">{{ __('Daftar Sekarang') }}</span>
                            <span wire:loading wire:target="register">{{ __('Mendaftarkan...') }}</span>
                        </button>
                    </div>
                </form>
            </div>

        </div>

    </div> 
</section>