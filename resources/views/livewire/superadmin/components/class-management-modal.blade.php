<div x-data="{ open: @entangle('isOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
    <div class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs" x-on:click="open = false"></div>
    <div class="min-h-screen px-4 flex items-center justify-center">
        <div class="bg-simpra-card w-full max-w-2xl p-6 rounded-2xl border border-simpra-line shadow-xl relative z-10 space-y-4">
            
            <!-- Header -->
            <div class="flex items-center justify-between border-b border-simpra-line pb-3">
                <div>
                    <h3 class="text-base font-extrabold text-simpra-navy">Kelola Kelas Dosen</h3>
                    <p class="text-xs text-simpra-muted mt-0.5">Daftar kelas yang diampu oleh <span class="font-bold text-simpra-purple-dark">{{ $dosenName }}</span></p>
                </div>
                <button type="button" x-on:click="open = false" class="text-simpra-muted hover:text-simpra-navy cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- List Kelas -->
            <div class="space-y-3 max-h-96 overflow-y-auto pr-1">
                @forelse($classes as $class)
                    <div class="p-4 bg-simpra-bg rounded-xl border border-simpra-border space-y-3">
                        
                        <!-- MODE EDIT NAMA -->
                        @if($editingClassId === $class->id)
                            <div class="flex items-center gap-2">
                                <input wire:model="edit_name" type="text" class="w-full py-1.5 px-3 bg-white border border-simpra-purple rounded-xl text-xs font-bold text-simpra-navy focus:outline-none" required />
                                <button type="button" wire:click="updateClass" wire:loading.attr="disabled" class="px-3 py-1.5 bg-simpra-purple text-white font-bold text-xs rounded-xl hover:bg-simpra-purple-dark cursor-pointer disabled:opacity-50 flex items-center gap-1.5">
                                    <svg wire:loading wire:target="updateClass" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                    <span>Simpan</span>
                                </button>
                                <button type="button" wire:click="cancelEditClass" class="px-3 py-1.5 bg-white border border-simpra-border text-simpra-navy font-bold text-xs rounded-xl cursor-pointer">Batal</button>
                            </div>

                        <!-- MODE KONFIRMASI HAPUS (KODE REFRESH TIAP 12 DETIK) -->
                        @elseif($deletingClassId === $class->id)
                            <div class="p-3.5 bg-rose-50 border border-rose-200 rounded-xl space-y-3"
                                 x-data="{ 
                                     timer: 12,
                                     interval: null,
                                     startTimer() {
                                         this.timer = 12;
                                         clearInterval(this.interval);
                                         this.interval = setInterval(() => {
                                             if (this.timer > 1) {
                                                 this.timer--;
                                             } else {
                                                 this.timer = 12;
                                                 $wire.generateNewVerificationCode();
                                             }
                                         }, 1000);
                                     }
                                 }"
                                 x-init="startTimer()"
                                 x-on:unmount="clearInterval(interval)">
                                
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-1.5 text-rose-700 font-extrabold text-xs">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                                        Konfirmasi Hapus Kelas
                                    </div>
                                    <span class="text-[10px] font-bold text-rose-600 bg-rose-100 px-2 py-0.5 rounded-md">
                                        Refresh kode dalam: <span x-text="timer">12</span>s
                                    </span>
                                </div>

                                <p class="text-[11px] text-rose-800">
                                    Ketik kode verifikasi di bawah untuk menghapus kelas <span class="font-bold underline">{{ $class->name }}</span>:
                                </p>

                                <div class="flex items-center gap-2">
                                    <!-- Display Kode Unik -->
                                    <div class="px-3 py-1.5 bg-rose-200/80 text-rose-900 font-mono font-black tracking-widest text-sm rounded-xl border border-rose-300 select-none shrink-0 shadow-xs">
                                        {{ $verificationCode }}
                                    </div>

                                    <!-- Input User -->
                                    <input wire:model="userVerificationInput" 
                                           type="text" 
                                           maxlength="4" 
                                           placeholder="Ketik kode..." 
                                           class="w-full py-1.5 px-3 bg-white border border-rose-300 rounded-xl text-xs font-mono font-bold uppercase text-simpra-navy focus:outline-none focus:border-rose-500" />

                                    <!-- TOMBOL DELETE DENGAN LOADING SPINNER -->
                                    <button type="button" 
                                            wire:click="deleteClass" 
                                            wire:loading.attr="disabled"
                                            class="px-4 py-1.5 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition shrink-0 cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1.5">
                                        <svg wire:loading wire:target="deleteClass" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                        </svg>
                                        <span wire:loading.remove wire:target="deleteClass">Hapus</span>
                                        <span wire:loading wire:target="deleteClass">Menghapus...</span>
                                    </button>
                                    
                                    <button type="button" 
                                            wire:click="cancelDeleteClass" 
                                            wire:loading.attr="disabled"
                                            class="px-3 py-1.5 bg-white border border-slate-300 text-simpra-navy font-bold text-xs rounded-xl hover:bg-slate-50 transition shrink-0 cursor-pointer disabled:opacity-50">
                                        Batal
                                    </button>
                                </div>
                                @error('userVerificationInput') 
                                    <span class="text-[10px] font-bold text-rose-600 block">{{ $message }}</span> 
                                @enderror
                            </div>

                        <!-- MODE TAMPILAN KELAS REGULER -->
                        @else
                            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                                <div>
                                    <h4 class="text-xs font-bold text-simpra-navy">{{ $class->name }}</h4>
                                    <span class="inline-block mt-1 px-2 py-0.5 bg-simpra-badge text-simpra-purple-dark text-[10px] font-extrabold rounded-md border border-simpra-purple-dark/10">
                                        Token: {{ $class->class_code ?? $class->code ?? '-' }}
                                    </span>
                                </div>

                                <div class="flex items-center gap-2 shrink-0">
                                    <!-- Edit Button -->
                                    <button type="button" 
                                            wire:click="startEditClass({{ $class->id }}, '{{ addslashes($class->name) }}')"
                                            class="px-3 py-1.5 bg-white hover:bg-slate-100 border border-slate-200 text-simpra-navy font-bold text-xs rounded-xl transition cursor-pointer">
                                        Edit Nama
                                    </button>

                                    <!-- Delete Trigger Button -->
                                    <button type="button" 
                                            wire:click="confirmDeleteClass({{ $class->id }}, '{{ addslashes($class->name) }}')"
                                            class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 border border-rose-200 font-bold text-xs rounded-xl transition cursor-pointer">
                                        Hapus
                                    </button>
                                </div>
                            </div>
                        @endif

                    </div>
                @empty
                    <div class="py-8 text-center text-simpra-muted text-xs">
                        Dosen ini belum memiliki kelas.
                    </div>
                @endforelse
            </div>

            <!-- Footer -->
            <div class="flex justify-end pt-3 border-t border-simpra-line">
                <button type="button" x-on:click="open = false" class="px-4 py-2 bg-simpra-bg text-simpra-navy font-bold text-xs rounded-xl hover:bg-simpra-line transition cursor-pointer">Tutup</button>
            </div>

        </div>
    </div>
</div>