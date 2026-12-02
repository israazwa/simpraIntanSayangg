<div class="bg-simpra-card p-6 rounded-2xl border border-simpra-line shadow-xs space-y-4">
    
    <!-- Filter Controls -->
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
        <div>
            <h2 class="text-lg font-extrabold text-simpra-navy">Daftar Dosen & Admin Kampus</h2>
            <p class="text-xs text-simpra-muted">Total dosen terdaftar beserta universitas dan kelas yang dikelola.</p>
        </div>

        <div class="flex items-center gap-3 w-full sm:w-auto">
            <select wire:model.live="selectedUniversityId" class="py-2 px-3 hover:cursor-pointer bg-simpra-bg border border-simpra-border rounded-xl text-xs font-semibold text-simpra-navy focus:border-simpra-purple">
                <option value="">Semua Universitas</option>
                @foreach($universities as $univ)
                    <option value="{{ $univ->id }}">{{ $univ->name }}</option>
                @endforeach
            </select>

            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari dosen, email, NIDN..." class="py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" />
        </div>
    </div>

    <!-- Table -->
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-simpra-line text-simpra-muted uppercase font-extrabold bg-simpra-bg">
                    <th class="py-3 px-4">Nama Dosen / Admin</th>
                    <th class="py-3 px-4">NIDN / Email</th>
                    <th class="py-3 px-4">Perguruan Tinggi</th>
                    <th class="py-3 px-4 text-center">Jumlah Kelas</th>
                    <th class="py-3 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-simpra-line">
                @forelse($admins as $admin)
                    <tr class="hover:bg-simpra-bg/50 transition">
                        <!-- Nama Dosen + Tombol Edit Dosen -->
                        <td class="py-3.5 px-4 font-bold text-simpra-navy">
                            {{ $admin->name }}
                        </td>

                        <!-- NIDN / Email -->
                        <td class="py-3.5 px-4 text-simpra-muted">
                            <span class="block text-simpra-navy font-semibold">{{ $admin->email }}</span>
                            <span class="text-[10px]">NIDN: {{ $admin->nidn ?? '-' }}</span>
                        </td>

                        <!-- Perguruan Tinggi + Tombol Edit Univ -->
                        <td class="py-3.5 px-4 font-semibold text-simpra-navy">
                            @if($admin->university)
                                <button type="button"
                                        wire:click="openEditUnivModal({{ $admin->university->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="openEditUnivModal({{ $admin->university->id }})"
                                        class="p-2 inline-flex items-center gap-2 rounded-xl text-simpra-navy bg-simpra-bg hover:bg-amber-100 hover:text-amber-900 border border-simpra-border hover:border-amber-300 shadow-2xs transition-all duration-200 cursor-pointer disabled:opacity-60"
                                        title="Edit Nama Perguruan Tinggi">
                                    <span>{{ $admin->university->name }}</span>
                                    <svg wire:loading.remove wire:target="openEditUnivModal({{ $admin->university->id }})" class="w-3.5 h-3.5 shrink-0 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"/>
                                    </svg>
                                    <svg wire:loading wire:target="openEditUnivModal({{ $admin->university->id }})" class="w-3.5 h-3.5 shrink-0 animate-spin text-amber-700" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                    </svg>
                                </button>
                            @else
                                <span class="text-simpra-muted">Belum Ditentukan</span>
                            @endif
                        </td>

                        <!-- Jumlah Kelas (Klik untuk Edit / Tambah Rekan Dosen / Hapus Kelas) -->
                        <td class="py-3.5 px-4 text-center">
                            <button type="button"
                                    x-data="{ loading: false }"
                                    x-on:click="loading = true; $dispatch('open-class-management-modal', { dosenId: {{ $admin->id }} }); setTimeout(() => loading = false, 350)"
                                    :disabled="loading"
                                    class="inline-flex gap-2 items-center px-2.5 py-1 rounded-lg text-xs font-extrabold bg-simpra-badge text-simpra-purple-dark hover:bg-simpra-purple hover:text-white transition cursor-pointer disabled:opacity-60"
                                    title="Klik untuk lihat, edit & kelola kelas">
                                <span>{{ $admin->classes_count }} Kelas</span>
                                <svg x-show="!loading" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/>
                                </svg>
                                <svg x-show="loading" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                </svg>
                            </button>
                        </td>

                        <!-- Aksi -->
                        <td class="py-3.5 px-4 text-center">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button"
                                        wire:click="openEditModal({{ $admin->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="openEditModal({{ $admin->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-amber-800 bg-amber-50 hover:bg-amber-500 hover:text-white border border-amber-200 transition-all duration-200 active:scale-95 shadow-xs cursor-pointer disabled:opacity-60"
                                        title="Edit Admin/Dosen">
                                    <svg wire:loading.remove wire:target="openEditModal({{ $admin->id }})" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    <svg wire:loading wire:target="openEditModal({{ $admin->id }})" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                    </svg>
                                    <span>Edit</span>
                                </button>

                                <button type="button"
                                        wire:click="openDeleteModal({{ $admin->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="openDeleteModal({{ $admin->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white border border-rose-200 transition-all duration-200 active:scale-95 shadow-xs cursor-pointer disabled:opacity-60"
                                        title="Hapus Admin/Dosen">
                                    <svg wire:loading.remove wire:target="openDeleteModal({{ $admin->id }})" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <svg wire:loading wire:target="openDeleteModal({{ $admin->id }})" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-simpra-muted">
                            Tidak ada data dosen / admin yang sesuai.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $admins->links() }}</div>

    <!-- 1. MODAL EDIT DOSEN / ADMIN -->
    <div x-data="{ open: @entangle('isEditOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs" x-on:click="open = false"></div>
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="bg-simpra-card w-full max-w-md p-6 rounded-2xl border border-simpra-line shadow-xl relative z-10 space-y-4">
                
                <div class="flex items-center justify-between border-b border-simpra-line pb-3">
                    <h3 class="text-base font-extrabold text-simpra-navy">Edit Data Admin / Dosen</h3>
                    <button type="button" x-on:click="open = false" class="text-simpra-muted hover:text-simpra-navy cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="updateAdmin" class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-simpra-navy mb-1">Perguruan Tinggi <span class="text-red-500">*</span></label>
                        <select wire:model="edit_university_id" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs font-semibold text-simpra-navy focus:bg-white focus:border-simpra-purple" required>
                            <option value="">-- Pilih Perguruan Tinggi --</option>
                            @foreach($universities as $univ)
                                <option value="{{ $univ->id }}">{{ $univ->name }}</option>
                            @endforeach
                        </select>
                        @error('edit_university_id') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-simpra-navy mb-1">Nama Lengkap <span class="text-red-500">*</span></label>
                        <input wire:model="edit_name" type="text" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" required />
                        @error('edit_name') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-simpra-navy mb-1">Email <span class="text-red-500">*</span></label>
                        <input wire:model="edit_email" type="email" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" required />
                        @error('edit_email') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-simpra-navy mb-1">NIDN (Opsional)</label>
                        <input wire:model="edit_nidn" type="text" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" />
                        @error('edit_nidn') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-simpra-navy mb-1">Password Baru (Kosongkan jika tidak diubah)</label>
                        <input wire:model="edit_password" type="password" placeholder="Minimal 8 karakter" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" />
                        @error('edit_password') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-simpra-line">
                        <button type="button"
                                x-on:click="open = false"
                                wire:loading.attr="disabled"
                                wire:target="updateAdmin"
                                class="px-4 py-2 bg-simpra-bg text-simpra-navy font-bold text-xs rounded-xl hover:bg-simpra-line transition cursor-pointer disabled:opacity-50">
                            Batal
                        </button>
                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="updateAdmin"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-simpra-purple text-white font-bold text-xs rounded-xl hover:bg-simpra-purple-dark transition cursor-pointer disabled:opacity-60">
                            <svg wire:loading wire:target="updateAdmin" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="updateAdmin">Simpan Perubahan</span>
                            <span wire:loading wire:target="updateAdmin">Memverifikasi...</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- 2. MODAL EDIT PERGURUAN TINGGI -->
    <div x-data="{ open: @entangle('isEditUnivOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs" x-on:click="open = false"></div>
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="bg-simpra-card w-full max-w-md p-6 rounded-2xl border border-simpra-line shadow-xl relative z-10 space-y-4">
                
                <div class="flex items-center justify-between border-b border-simpra-line pb-3">
                    <h3 class="text-base font-extrabold text-simpra-navy">Edit Nama Perguruan Tinggi</h3>
                    <button type="button" x-on:click="open = false" class="text-simpra-muted hover:text-simpra-navy cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="updateUniversity" class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-simpra-navy mb-1">Nama Perguruan Tinggi <span class="text-red-500">*</span></label>
                        <input wire:model="edit_univ_name" type="text" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs font-semibold text-simpra-navy focus:bg-white focus:border-simpra-purple" required />
                        @error('edit_univ_name') <span class="text-[10px] text-red-500 font-semibold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-4 border-t border-simpra-line">
                        <button type="button"
                                x-on:click="open = false"
                                wire:loading.attr="disabled"
                                wire:target="updateUniversity"
                                class="px-4 py-2 bg-simpra-bg text-simpra-navy font-bold text-xs rounded-xl hover:bg-simpra-line transition cursor-pointer disabled:opacity-50">
                            Batal
                        </button>
                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="updateUniversity"
                                class="inline-flex items-center gap-1.5 px-4 py-2 bg-simpra-purple text-white font-bold text-xs rounded-xl hover:bg-simpra-purple-dark transition cursor-pointer disabled:opacity-60">
                            <svg wire:loading wire:target="updateUniversity" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="updateUniversity">Simpan Perubahan</span>
                            <span wire:loading wire:target="updateUniversity">Memverifikasi...</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <!-- 3. MODAL DELETE DOSEN / ADMIN (KODE REFRESH 12 DETIK) -->
    <div x-data="{ open: @entangle('isDeleteOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs" x-on:click="open = false"></div>
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="bg-simpra-card w-full max-w-md p-6 rounded-2xl border border-simpra-line shadow-xl relative z-10 space-y-4"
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
                 x-init="$watch('open', value => { if (value) startTimer(); else clearInterval(interval); })"
                 x-on:unmount="clearInterval(interval)">
                
                <div class="flex items-center justify-between border-b border-simpra-line pb-3">
                    <div class="flex items-center gap-2 text-rose-600 font-extrabold text-base">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Hapus Admin / Dosen</span>
                    </div>
                    <button type="button" x-on:click="open = false" class="text-simpra-muted hover:text-simpra-navy cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-3">
                    <p class="text-xs text-simpra-navy leading-relaxed">
                        Anda akan menghapus akun <span class="font-extrabold text-rose-600">{{ $deletingUserName }}</span>. Tindakan ini tidak dapat dibatalkan.
                    </p>

                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl space-y-2">
                        <div class="flex items-center justify-between text-[11px] font-bold text-rose-800">
                            <span>Kode Verifikasi Hapus:</span>
                            <span class="text-[10px] bg-rose-100 text-rose-700 px-2 py-0.5 rounded-md">
                                Refresh dalam: <span x-text="timer">12</span>s
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="px-3.5 py-1.5 bg-rose-200/80 text-rose-900 font-mono font-black tracking-widest text-base rounded-xl border border-rose-300 select-none shadow-xs">
                                {{ $verificationCode }}
                            </div>

                            <input wire:model="userVerificationInput" 
                                   type="text" 
                                   maxlength="4" 
                                   placeholder="Ketik 4 kode..." 
                                   class="w-full py-1.5 px-3 bg-white border border-rose-300 rounded-xl text-xs font-mono font-bold uppercase text-simpra-navy focus:outline-none focus:border-rose-500" />
                        </div>
                        @error('userVerificationInput') 
                            <span class="text-[10px] font-bold text-rose-600 block">{{ $message }}</span> 
                        @enderror
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2 pt-2">
                    <button type="button"
                            x-on:click="open = false"
                            wire:loading.attr="disabled"
                            wire:target="deleteAdmin"
                            class="px-4 py-2 bg-simpra-bg text-simpra-navy font-bold text-xs rounded-xl hover:bg-simpra-line transition cursor-pointer disabled:opacity-50">
                        Batal
                    </button>

                    <button type="button" 
                            wire:click="deleteAdmin" 
                            wire:loading.attr="disabled"
                            wire:target="deleteAdmin"
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer disabled:opacity-50 disabled:cursor-not-allowed flex items-center gap-1.5">
                        <svg wire:loading wire:target="deleteAdmin" class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="deleteAdmin">Hapus Permanen</span>
                        <span wire:loading wire:target="deleteAdmin">Memproses...</span>
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>