<div x-data="{ 
        activeStep: @entangle('step').live,
        isStepCompleted(stepNum) {
            if (stepNum === 1) return $wire.name.trim().length >= 3;
            if (stepNum === 2) return $wire.email.includes('@') && $wire.email.includes('.');
            if (stepNum === 3) return $wire.password.length >= 8;
            if (stepNum === 4) return $wire.role !== '';
            return false;
        }
     }"
     x-on:user-created.window="tab = 'list'"
     class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden p-6 space-y-4 font-sans">
    
    <div class="flex items-center justify-between border-b border-slate-100 pb-3">
        <h2 class="text-sm font-extrabold text-[#1E1B4B]">Tambah Pengguna Baru (Accordion Wizard)</h2>
        <span class="text-xs font-mono font-bold text-violet-600 bg-violet-50 px-3 py-1 rounded-full">
            Langkah {{ $step }} dari 5
        </span>
    </div>

    @if (session()->has('success_user'))
        <div class="p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success_user') }}</span>
        </div>
    @endif

    <div class="space-y-3">
        <div class="border rounded-2xl overflow-hidden transition-all duration-300 ease-in-out"
             :class="isStepCompleted(1) && activeStep !== 1 ? 'border-emerald-200 bg-emerald-50/20' : 'border-slate-200'">
            <div @click="$wire.setStep(1)"
                 class="w-full px-5 py-3.5 text-left font-bold text-xs flex items-center justify-between transition-colors duration-200 cursor-pointer select-none"
                 :class="isStepCompleted(1) && activeStep !== 1 ? 'bg-emerald-50/60 hover:bg-emerald-50' : 'bg-slate-50 hover:bg-slate-100/80'">
                
                <span class="flex items-center gap-2.5 text-slate-800">
                    <span class="w-6 h-6 rounded-full text-white text-[11px] flex items-center justify-center font-mono shrink-0 transition-colors duration-300"
                          :class="isStepCompleted(1) ? 'bg-emerald-500' : 'bg-violet-600'">
                        <template x-if="isStepCompleted(1) && activeStep !== 1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="!isStepCompleted(1) || activeStep === 1">
                            <span>1</span>
                        </template>
                    </span>
                    <span class="transition-colors duration-200" :class="isStepCompleted(1) && activeStep !== 1 ? 'text-emerald-950' : 'text-slate-800'">
                        Identitas & Nama Lengkap
                    </span>
                </span>

                <div class="flex items-center gap-3">
                    <template x-if="isStepCompleted(1) && activeStep !== 1">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-700 border border-emerald-200">
                            Selesai
                        </span>
                    </template>
                    <span class="text-slate-400 text-xs font-normal" x-text="$wire.name ? $wire.name : 'Belum diisi'"></span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-300 ease-in-out shrink-0" 
                         :class="activeStep === 1 ? 'rotate-180 text-violet-600' : 'rotate-0'" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            <div x-show="activeStep === 1" 
                 x-collapse.duration.400ms
                 x-cloak
                 class="p-5 space-y-3 bg-white border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Nama Lengkap Mahasiswa / Dosen</label>
                    <input type="text" wire:model.live="name" placeholder="Contoh: Budi Pratama" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-violet-600 focus:outline-none transition">
                    @error('name') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-end">
                    <button type="button" 
                            wire:click="nextStep" 
                            wire:loading.attr="disabled"
                            class="px-5 py-2 bg-violet-600 hover:bg-violet-700 disabled:opacity-60 text-white font-bold text-xs rounded-xl transition cursor-pointer flex items-center gap-2">
                        <span wire:loading.remove wire:target="nextStep">Lanjut ke Email &rarr;</span>
                        <span wire:loading wire:target="nextStep" class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Memproses...</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <div class="border rounded-2xl overflow-hidden transition-all duration-300 ease-in-out"
             :class="isStepCompleted(2) && activeStep !== 2 ? 'border-emerald-200 bg-emerald-50/20' : 'border-slate-200'">
            <div @click="$wire.setStep(2)"
                 class="w-full px-5 py-3.5 text-left font-bold text-xs flex items-center justify-between transition-colors duration-200 cursor-pointer select-none"
                 :class="isStepCompleted(2) && activeStep !== 2 ? 'bg-emerald-50/60 hover:bg-emerald-50' : 'bg-slate-50 hover:bg-slate-100/80'">
                
                <span class="flex items-center gap-2.5 text-slate-800">
                    <span class="w-6 h-6 rounded-full text-white text-[11px] flex items-center justify-center font-mono shrink-0 transition-colors duration-300"
                          :class="isStepCompleted(2) ? 'bg-emerald-500' : 'bg-violet-600'">
                        <template x-if="isStepCompleted(2) && activeStep !== 2">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="!isStepCompleted(2) || activeStep === 2">
                            <span>2</span>
                        </template>
                    </span>
                    <span class="transition-colors duration-200" :class="isStepCompleted(2) && activeStep !== 2 ? 'text-emerald-950' : 'text-slate-800'">
                        Alamat Email Akses
                    </span>
                </span>

                <div class="flex items-center gap-3">
                    <template x-if="isStepCompleted(2) && activeStep !== 2">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-700 border border-emerald-200">
                            Selesai
                        </span>
                    </template>
                    <span class="text-slate-400 text-xs font-mono font-normal" x-text="$wire.email ? $wire.email : 'Belum diisi'"></span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-300 ease-in-out shrink-0" 
                         :class="activeStep === 2 ? 'rotate-180 text-violet-600' : 'rotate-0'" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            <div x-show="activeStep === 2" 
                 x-collapse.duration.400ms
                 x-cloak
                 class="p-5 space-y-3 bg-white border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Alamat Email Pengguna</label>
                    <input type="email" wire:model.live="email" placeholder="budi.pratama@example.com" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-violet-600 focus:outline-none transition">
                    @error('email') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-between">
                    <button type="button" wire:click="prevStep" wire:loading.attr="disabled" class="px-4 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl cursor-pointer hover:bg-slate-200 transition">&larr; Kembali</button>
                    <button type="button" 
                            wire:click="nextStep" 
                            wire:loading.attr="disabled"
                            class="px-5 py-2 bg-violet-600 hover:bg-violet-700 disabled:opacity-60 text-white font-bold text-xs rounded-xl transition cursor-pointer flex items-center gap-2">
                        <span wire:loading.remove wire:target="nextStep">Lanjut ke Kata Sandi &rarr;</span>
                        <span wire:loading wire:target="nextStep" class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Memproses...</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <div class="border rounded-2xl overflow-hidden transition-all duration-300 ease-in-out"
             :class="isStepCompleted(3) && activeStep !== 3 ? 'border-emerald-200 bg-emerald-50/20' : 'border-slate-200'">
            <div @click="$wire.setStep(3)"
                 class="w-full px-5 py-3.5 text-left font-bold text-xs flex items-center justify-between transition-colors duration-200 cursor-pointer select-none"
                 :class="isStepCompleted(3) && activeStep !== 3 ? 'bg-emerald-50/60 hover:bg-emerald-50' : 'bg-slate-50 hover:bg-slate-100/80'">
                
                <span class="flex items-center gap-2.5 text-slate-800">
                    <span class="w-6 h-6 rounded-full text-white text-[11px] flex items-center justify-center font-mono shrink-0 transition-colors duration-300"
                          :class="isStepCompleted(3) ? 'bg-emerald-500' : 'bg-violet-600'">
                        <template x-if="isStepCompleted(3) && activeStep !== 3">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="!isStepCompleted(3) || activeStep === 3">
                            <span>3</span>
                        </template>
                    </span>
                    <span class="transition-colors duration-200" :class="isStepCompleted(3) && activeStep !== 3 ? 'text-emerald-950' : 'text-slate-800'">
                        Kata Sandi (Password)
                    </span>
                </span>

                <div class="flex items-center gap-3">
                    <template x-if="isStepCompleted(3) && activeStep !== 3">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-700 border border-emerald-200">
                            Selesai
                        </span>
                    </template>
                    <span class="text-slate-400 text-xs font-normal" x-text="$wire.password ? '••••••••' : 'Belum diisi'"></span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-300 ease-in-out shrink-0" 
                         :class="activeStep === 3 ? 'rotate-180 text-violet-600' : 'rotate-0'" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            <div x-show="activeStep === 3" 
                 x-collapse.duration.400ms
                 x-cloak
                 class="p-5 space-y-3 bg-white border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Password Baru (Min 8 Karakter)</label>
                    <input type="password" wire:model.live="password" placeholder="••••••••" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-violet-600 focus:outline-none transition">
                    @error('password') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>
                <div class="flex justify-between">
                    <button type="button" wire:click="prevStep" wire:loading.attr="disabled" class="px-4 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl cursor-pointer hover:bg-slate-200 transition">&larr; Kembali</button>
                    <button type="button" 
                            wire:click="nextStep" 
                            wire:loading.attr="disabled"
                            class="px-5 py-2 bg-violet-600 hover:bg-violet-700 disabled:opacity-60 text-white font-bold text-xs rounded-xl transition cursor-pointer flex items-center gap-2">
                        <span wire:loading.remove wire:target="nextStep">Lanjut ke Role & Kelas &rarr;</span>
                        <span wire:loading wire:target="nextStep" class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Memproses...</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <div class="border rounded-2xl overflow-hidden transition-all duration-300 ease-in-out"
             :class="isStepCompleted(4) && activeStep !== 4 ? 'border-emerald-200 bg-emerald-50/20' : 'border-slate-200'">
            <div @click="$wire.setStep(4)"
                 class="w-full px-5 py-3.5 text-left font-bold text-xs flex items-center justify-between transition-colors duration-200 cursor-pointer select-none"
                 :class="isStepCompleted(4) && activeStep !== 4 ? 'bg-emerald-50/60 hover:bg-emerald-50' : 'bg-slate-50 hover:bg-slate-100/80'">
                
                <span class="flex items-center gap-2.5 text-slate-800">
                    <span class="w-6 h-6 rounded-full text-white text-[11px] flex items-center justify-center font-mono shrink-0 transition-colors duration-300"
                          :class="isStepCompleted(4) ? 'bg-emerald-500' : 'bg-violet-600'">
                        <template x-if="isStepCompleted(4) && activeStep !== 4">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M5 13l4 4L19 7"/></svg>
                        </template>
                        <template x-if="!isStepCompleted(4) || activeStep === 4">
                            <span>4</span>
                        </template>
                    </span>
                    <span class="transition-colors duration-200" :class="isStepCompleted(4) && activeStep !== 4 ? 'text-emerald-950' : 'text-slate-800'">
                        Peran (Role) & Pendaftaran Kelas
                    </span>
                </span>

                <div class="flex items-center gap-3">
                    <template x-if="isStepCompleted(4) && activeStep !== 4">
                        <span class="px-2.5 py-0.5 rounded-full text-[10px] font-extrabold bg-emerald-100 text-emerald-700 border border-emerald-200">
                            Selesai
                        </span>
                    </template>
                    <span class="text-xs font-extrabold uppercase text-violet-700" x-text="$wire.role ? $wire.role : 'Belum Dipilih'"></span>
                    <svg class="w-4 h-4 text-slate-400 transition-transform duration-300 ease-in-out shrink-0" 
                         :class="activeStep === 4 ? 'rotate-180 text-violet-600' : 'rotate-0'" 
                         fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            <div x-show="activeStep === 4" 
                 x-collapse.duration.400ms
                 x-cloak
                 class="p-5 space-y-4 bg-white border-t border-slate-100">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Pilih Peran (Role)</label>
                    <select wire:model.live="role" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-violet-600 focus:outline-none transition">
                        <option value="">-- Pilih Peran --</option>
                        <option value="siswa">Mahasiswa / Siswa</option>
                        <option value="dosen">Dosen / Penguji</option>
                        <option value="superadmin">Superadmin (Memerlukan OTP)</option>
                    </select>
                    @error('role') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                </div>

                @if($role !== '' && $role !== 'superadmin')
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Universitas / Instansi</label>
                        <select wire:model.live="university_id" class="w-full px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-900 focus:bg-white focus:border-violet-600 focus:outline-none transition">
                            <option value="">-- Guest / Kelas Umum SIMPRA --</option>
                            @if(isset($universities) && count($universities) > 0)
                                @foreach($universities as $univ)
                                    <option value="{{ $univ->id }}">{{ $univ->name }}</option>
                                @endforeach
                            @endif
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Pilih Kelas ({{ $university_id ? 'Universitas Terpilih' : 'Kelas Guest / Umum' }})
                        </label>
                        
                        @if(isset($classList) && count($classList) > 0)
                            <div class="grid grid-cols-1 sm:grid-cols-2 gap-2 max-h-44 overflow-y-auto p-3 bg-slate-50 border border-slate-200 rounded-xl">
                                @foreach($classList as $cls)
                                    <label class="flex items-center gap-2 p-2 bg-white rounded-lg border border-slate-200/80 hover:border-violet-300 text-xs font-medium text-slate-700 cursor-pointer transition">
                                        <input type="checkbox" wire:model="selectedClasses" value="{{ $cls->id }}" class="rounded text-violet-600 focus:ring-violet-500">
                                        <span>{{ $cls->name }}</span>
                                    </label>
                                @endforeach
                            </div>
                        @else
                            <div class="p-4 bg-slate-50 border border-slate-200 rounded-xl text-center text-xs text-slate-400 italic">
                                Tidak ada kelas aktif yang tersedia untuk instansi ini.
                            </div>
                        @endif
                    </div>
                @endif

                <div class="flex justify-between pt-2">
                    <button type="button" wire:click="prevStep" wire:loading.attr="disabled" class="px-4 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl cursor-pointer hover:bg-slate-200 transition">&larr; Kembali</button>
                    <button type="button" 
                            wire:click="nextStep" 
                            wire:loading.attr="disabled"
                            class="px-5 py-2 bg-violet-600 hover:bg-violet-700 disabled:opacity-60 text-white font-bold text-xs rounded-xl transition cursor-pointer flex items-center gap-2">
                        <span wire:loading.remove wire:target="nextStep">Konfirmasi & Simpan &rarr;</span>
                        <span wire:loading wire:target="nextStep" class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Memproses...</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>

        <div class="border border-slate-200 rounded-2xl overflow-hidden transition-all duration-300 ease-in-out">
            <div @click="$wire.setStep(5)"
                 class="w-full px-5 py-3.5 text-left font-bold text-xs flex items-center justify-between bg-slate-50 hover:bg-slate-100/80 transition-colors duration-200 cursor-pointer select-none">
                <span class="flex items-center gap-2.5 text-slate-800">
                    <span class="w-6 h-6 rounded-full bg-violet-600 text-white text-[11px] flex items-center justify-center font-mono shrink-0">5</span>
                    <span>Eksekusi Pembuatan Akun</span>
                </span>
                <svg class="w-4 h-4 text-slate-400 transition-transform duration-300 ease-in-out shrink-0" 
                     :class="activeStep === 5 ? 'rotate-180 text-violet-600' : 'rotate-0'" 
                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>

            <div x-show="activeStep === 5" 
                 x-collapse.duration.400ms
                 x-cloak
                 class="p-5 space-y-4 bg-white border-t border-slate-100">
                @if($role === 'superadmin')
                    <div class="p-4 bg-amber-50 border border-amber-200 rounded-2xl space-y-3">
                        <div class="flex items-center gap-2 text-amber-800 text-xs font-bold">
                            <svg class="w-4 h-4 text-amber-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                            <span>Proteksi Keamanan: Tambah Superadmin Baru</span>
                        </div>
                        <p class="text-[11px] text-amber-700 leading-relaxed">Kode OTP 6 digit telah dikirimkan ke seluruh email Superadmin. Masukkan kode untuk memverifikasi pembuatan akun ini.</p>

                        @if(session()->has('otp_message'))
                            <p class="text-[11px] font-bold text-emerald-700">{{ session('otp_message') }}</p>
                        @endif

                        @if($otpError)
                            <p class="text-[11px] font-bold text-rose-600">{{ $otpError }}</p>
                        @endif

                        <input type="text" wire:model="otpInput" maxlength="6" placeholder="000000" class="w-48 text-center text-xl font-mono tracking-widest py-2 bg-white border border-amber-300 rounded-xl font-bold text-slate-900 focus:outline-none">
                    </div>
                @else
                    <div class="p-4 bg-violet-50 border border-violet-200 rounded-2xl">
                        <p class="text-xs text-violet-800 font-medium">Periksa kembali ringkasan pengguna: <strong x-text="$wire.name"></strong> (<span x-text="$wire.email"></span>) sebagai <strong x-text="$wire.role ? $wire.role.toUpperCase() : 'BELUM DIPILIH'"></strong>.</p>
                    </div>
                @endif

                <div class="flex justify-between">
                    <button type="button" wire:click="prevStep" wire:loading.attr="disabled" class="px-4 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl cursor-pointer hover:bg-slate-200 transition">&larr; Kembali</button>
                    <button type="button" 
                            wire:click="saveUser" 
                            wire:loading.attr="disabled"
                            class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 disabled:opacity-60 text-white font-extrabold text-xs rounded-xl shadow-md transition cursor-pointer flex items-center gap-2">
                        <span wire:loading.remove wire:target="saveUser">Simpan & Daftarkan User</span>
                        <span wire:loading wire:target="saveUser" class="flex items-center gap-2">
                            <svg class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                            <span>Menyimpan User...</span>
                        </span>
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>