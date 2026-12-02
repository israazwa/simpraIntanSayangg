<?php

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Livewire\Volt\Component;

new class extends Component
{
    public string $name = '';
    public string $email = '';

    public function mount(): void
    {
        $this->name = Auth::user()->name;
        $this->email = Auth::user()->email;
    }

    public function updateProfileInformation(): void
    {
        $user = Auth::user();

        $validated = $this->validate([
            'name' => ['required', 'string', 'max:255'],
        ]);

        $user->fill($validated);
        $user->save();

        $this->dispatch('profile-updated', name: $user->name);
    }

    public function sendVerification(): void
    {
        $user = Auth::user();

        if ($user->hasVerifiedEmail()) {
            $this->redirectIntended(default: route('dashboard', absolute: false));
            return;
        }

        $user->sendEmailVerificationNotification();
        Session::flash('status', 'verification-link-sent');
    }
}; ?>

<section x-data="{ 
    confirmModalOpen: false,
    sliderPos: 0,
    isDragging: false,
    maxSlide: 0,
    
    initSlider() {
        this.$nextTick(() => {
            const track = this.$refs.sliderTrack;
            const thumb = this.$refs.sliderThumb;
            if (track && thumb) {
                this.maxSlide = track.clientWidth - thumb.clientWidth - 8;
            }
        });
    },

    openModal() {
        this.sliderPos = 0;
        this.confirmModalOpen = true;
        this.initSlider();
    },

    closeModal() {
        this.confirmModalOpen = false;
        this.sliderPos = 0;
    },

    startDrag(e) {
        this.isDragging = true;
        this.onDrag(e);
    },

    onDrag(e) {
        if (!this.isDragging) return;
        const track = this.$refs.sliderTrack;
        const rect = track.getBoundingClientRect();
        const clientX = e.touches ? e.touches[0].clientX : e.clientX;
        let pos = clientX - rect.left - 24;
        
        if (pos < 0) pos = 0;
        if (pos > this.maxSlide) pos = this.maxSlide;
        this.sliderPos = pos;

        if (this.sliderPos >= this.maxSlide - 5) {
            this.isDragging = false;
            this.sliderPos = this.maxSlide;
            this.executeSave();
        }
    },

    stopDrag() {
        if (!this.isDragging) return;
        this.isDragging = false;
        if (this.sliderPos < this.maxSlide - 5) {
            this.sliderPos = 0;
        }
    },

    executeSave() {
        setTimeout(() => {
            $wire.updateProfileInformation();
            this.closeModal();
        }, 200);
    }
}"
@mousemove.window="onDrag($event)"
@mouseup.window="stopDrag()"
@touchmove.window="onDrag($event)"
@touchend.window="stopDrag()">

    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Profile Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your account's profile information.") }}
        </p>
    </header>

    <form @submit.prevent="openModal()" class="mt-6 space-y-6">
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input wire:model="name" id="name" name="name" type="text" class="mt-1 block w-full" required autofocus autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('name')" />
        </div>

        <div>
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input wire:model="email" id="email" name="email" type="email" class="mt-1 block w-full bg-gray-100 text-gray-500 cursor-not-allowed" disabled readonly />
            <p class="mt-1 text-xs text-gray-500">Email tidak dapat diubah.</p>

            @if (auth()->user() instanceof \Illuminate\Contracts\Auth\MustVerifyEmail && ! auth()->user()->hasVerifiedEmail())
                <div>
                    <p class="text-sm mt-2 text-gray-800">
                        {{ __('Your email address is unverified.') }}

                        <button wire:click.prevent="sendVerification" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            {{ __('Click here to re-send the verification email.') }}
                        </button>
                    </p>

                    @if (session('status') === 'verification-link-sent')
                        <p class="mt-2 font-medium text-sm text-green-600">
                            {{ __('A new verification link has been sent to your email address.') }}
                        </p>
                    @endif
                </div>
            @endif
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button type="submit">{{ __('Save') }}</x-primary-button>

            <x-action-message class="me-3" on="profile-updated">
                {{ __('Saved.') }}
            </x-action-message>
        </div>
    </form>

    <!-- MODAL KONFIRMASI SLIDE TO SAVE -->
    <template x-teleport="body">
        <div x-show="confirmModalOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[99999] bg-slate-900/40 backdrop-blur-xs flex items-center justify-center p-4"
             x-cloak>
            
            <div @click.outside="closeModal()" 
                 x-show="confirmModalOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="bg-white p-6 rounded-3xl border border-slate-200 shadow-2xl w-full max-w-sm space-y-5 text-center">
                
                <div class="w-12 h-12 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center mx-auto">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                    </svg>
                </div>

                <div class="space-y-1">
                    <h3 class="text-base font-bold text-slate-900">Konfirmasi Perubahan</h3>
                    <p class="text-xs text-slate-500">Geser tombol di bawah ke kanan untuk menyimpan perubahan nama akun Anda.</p>
                </div>

                <!-- SLIDER TRACK DENGAN BACKGROUND BERWARNA KONTRAS SAAT DISLIDE -->
                <div x-ref="sliderTrack" 
                     class="relative w-full h-14 bg-slate-200 rounded-2xl p-1 select-none flex items-center overflow-hidden border border-slate-300">
                    
                    <!-- JALUR PROGRES ISI WARNA (INDIGO ACCENT FILL) -->
                    <div class="absolute left-0 top-0 bottom-0 bg-indigo-600 transition-all duration-75 rounded-2xl"
                         :style="{ width: (sliderPos + 48) + 'px' }"></div>

                    <!-- TEKS INTRUKSI BELAKANG (TEKS GELAP / TERANG REAKTIF) -->
                    <span class="absolute inset-0 flex items-center justify-center text-xs font-bold tracking-wider pointer-events-none transition-colors duration-150 z-0"
                          :class="sliderPos > (maxSlide / 2) ? 'text-white' : 'text-slate-600'">
                        Geser ke kanan untuk Simpan &rarr;
                    </span>

                    <!-- THUMB BUTTON (GESER) -->
                    <div x-ref="sliderThumb"
                         @mousedown="startDrag($event)"
                         @touchstart="startDrag($event)"
                         class="absolute left-1 w-12 h-12 bg-white text-indigo-600 border border-indigo-200 rounded-xl shadow-md flex items-center justify-center cursor-grab active:cursor-grabbing z-10 touch-none transition-transform duration-75"
                         :style="{ transform: 'translateX(' + sliderPos + 'px)' }">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </div>
                </div>

                <button type="button" 
                        @click="closeModal()" 
                        class="text-xs font-bold text-slate-400 hover:text-slate-600 transition">
                    Batal
                </button>
            </div>
        </div>
    </template>
</section>