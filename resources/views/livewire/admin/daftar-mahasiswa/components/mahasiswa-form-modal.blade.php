<div>
    <div x-data="{ open: $wire.entangle('isOpen') }"
        x-show="open" 
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto">
        
        <!-- BACKDROP -->
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" x-on:click="$wire.closeModal()"></div>

        <div class="min-h-screen px-4 flex items-center justify-center py-6">
            <div class="bg-white w-full max-w-lg p-6 rounded-3xl border border-slate-100 shadow-2xl relative z-10 space-y-4">
                
                <!-- HEADER -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">
                            {{ $mahasiswaId ? 'Edit Data Mahasiswa' : 'Tambah Mahasiswa Baru' }}
                        </h3>
                        @if($activeClass)
                            <p class="text-xs text-violet-600 font-bold mt-0.5">
                                Ditambahkan ke Kelas: {{ $activeClass->name }} ({{ $activeClass->class_code }})
                            </p>
                        @endif
                    </div>
                    <button type="button" x-on:click="$wire.closeModal()" class="text-slate-400 hover:text-slate-700 cursor-pointer">✕</button>
                </div>

                <!-- FORM -->
                <form wire:submit.prevent="save" class="space-y-4">
                    
                    <!-- NIM -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">NIM (Nomor Induk Mahasiswa)</label>
                        <input wire:model.live.debounce.150ms="nim" type="text" placeholder="Contoh: A11.2023.12345" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none" />
                        @error('nim') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- NAMA LENGKAP -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Nama Lengkap <span class="text-rose-500">*</span></label>
                        <input wire:model.live.debounce.150ms="name" type="text" placeholder="Masukkan nama lengkap..." class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none" required />
                        @error('name') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- EMAIL -->
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Email <span class="text-rose-500">*</span></label>
                        <input wire:model.live.debounce.150ms="email" type="email" placeholder="contoh@mhs.dinus.ac.id" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none" required />
                        @error('email') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- FOOTER -->
                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" x-on:click="$wire.closeModal()" class="px-4 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-200 cursor-pointer">Batal</button>
                        <button type="submit" wire:loading.attr="disabled" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-md cursor-pointer">
                            {{ $mahasiswaId ? 'Simpan Perubahan' : 'Tambah ke Kelas' }}
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>