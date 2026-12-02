<div x-data="{ open: @entangle('isOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
    <div class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs" x-on:click="open = false"></div>
    
    <div class="min-h-screen px-4 flex items-center justify-center">
        <div class="bg-simpra-card w-full max-w-md p-6 rounded-2xl border border-simpra-line shadow-xl relative z-10 space-y-4">
            <div class="flex items-center justify-between border-b border-simpra-line pb-3">
                <h3 class="text-base font-extrabold text-simpra-navy">Tambah Pengguna Baru</h3>
                <button type="button" x-on:click="open = false" class="text-simpra-muted hover:text-simpra-navy">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <!-- FORM TAMBAH UNIVERSITAS (MUNCUL JIKA UNIVERSITAS BELUM ADA) -->
            @if($isAddingUniversity)
                <div class="p-4 bg-simpra-bg rounded-xl border border-simpra-purple/30 space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-xs font-bold text-simpra-purple-dark">+ Tambah Perguruan Tinggi Baru</span>
                        <button type="button" wire:click="toggleAddUniversity" class="text-[11px] font-bold text-simpra-muted hover:text-simpra-navy">Batal</button>
                    </div>
                    <div>
                        <input wire:model="new_university_name" type="text" placeholder="Nama Universitas / Kampus..." class="w-full py-2 px-3 bg-white border border-simpra-border rounded-xl text-xs text-simpra-navy focus:border-simpra-purple focus:ring-simpra-purple" />
                        @error('new_university_name') <span class="text-[10px] text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>
                    <button type="button" wire:click="saveUniversity" class="w-full py-2 bg-simpra-purple text-white font-bold text-xs rounded-xl hover:bg-simpra-purple-dark transition">
                        Simpan Perguruan Tinggi
                    </button>
                </div>
            @endif

            <!-- FORM UTAMA USER -->
            <form wire:submit="save" class="space-y-3">
                
                <!-- PILIH PERGURUAN TINGGI -->
                <div>
                    <div class="flex justify-between items-center mb-1">
                        <label class="block text-xs font-bold text-simpra-navy">Perguruan Tinggi <span class="text-red-500">*</span></label>
                        @if(!$isAddingUniversity)
                            <button type="button" wire:click="toggleAddUniversity" class="text-[11px] font-bold text-simpra-purple hover:underline cursor-pointer">+ Belum Ada?</button>
                        @endif
                    </div>
                    <select wire:model="university_id" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs font-semibold text-simpra-navy focus:border-simpra-purple focus:ring-simpra-purple" required>
                        <option value="">-- Pilih Perguruan Tinggi --</option>
                        @foreach($universities as $univ)
                            <option value="{{ $univ->id }}">{{ $univ->name }}</option>
                        @endforeach
                    </select>
                    @error('university_id') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-simpra-navy mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input wire:model="name" type="text" placeholder="Masukkan nama..." class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" required />
                    @error('name') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-simpra-navy mb-1">Email <span class="text-red-500">*</span></label>
                    <input wire:model="email" type="email" placeholder="nama@email.com" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" required />
                    @error('email') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-simpra-navy mb-1">Role <span class="text-red-500">*</span></label>
                    <select wire:model="role" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs font-semibold text-simpra-navy focus:border-simpra-purple">
                        <option value="mahasiswa">Mahasiswa / Siswa</option>
                        <option value="dosen">Dosen / Pengajar</option>
                        <option value="superadmin">Superadmin</option>
                    </select>
                    @error('role') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-simpra-navy mb-1">Password <span class="text-red-500">*</span></label>
                    <input wire:model="password" type="password" placeholder="Minimal 8 karakter" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" required />
                    @error('password') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-2 pt-4 border-t border-simpra-line">
                    <button type="button" x-on:click="open = false" class="px-4 py-2 bg-simpra-bg text-simpra-navy font-bold text-xs rounded-xl hover:bg-simpra-line transition cursor-pointer">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 bg-simpra-purple text-white font-bold text-xs rounded-xl hover:bg-simpra-purple-dark transition cursor-pointer disabled:opacity-50">Simpan User</button>
                </div>
            </form>

        </div>
    </div>
</div>