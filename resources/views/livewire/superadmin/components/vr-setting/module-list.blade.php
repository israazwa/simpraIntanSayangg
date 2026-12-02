<div class="bg-simpra-card p-6 rounded-3xl border border-simpra-line shadow-xs space-y-4">
    <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
        <div>
            <h2 class="text-base font-extrabold text-simpra-navy">Daftar Modul VR</h2>
            <p class="text-xs text-simpra-muted">Klik tombol Kelola Steps untuk menyusun langkah panduan Markdown per modul.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5 w-full sm:w-auto">
            <select wire:model.live="filterStatus"
                    class="py-2 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-700 focus:outline-none cursor-pointer">
                <option value="">Semua Status</option>
                <option value="1">Aktif</option>
                <option value="0">Nonaktif</option>
            </select>

            <input wire:model.live.debounce.300ms="search"
                   type="text"
                   placeholder="Cari judul atau URL VR..."
                   class="py-2 px-3.5 bg-white border-2 border-slate-300 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none w-full sm:w-60" />
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-simpra-line text-simpra-muted uppercase font-extrabold bg-simpra-bg">
                    <th class="py-3.5 px-4">Modul VR</th>
                    <th class="py-3.5 px-4">Tautan VR & Materi</th>
                    <th class="py-3.5 px-4 text-center">Langkah (Steps)</th>
                    <th class="py-3.5 px-4 text-center">Status</th>
                    <th class="py-3.5 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-simpra-line">
                @forelse($modules as $mod)
                    <tr class="hover:bg-simpra-bg/60 transition">
                        <td class="py-4 px-4 max-w-xs">
                            <span class="font-extrabold text-simpra-navy block text-sm">{{ $mod->title }}</span>
                            <p class="text-[11px] text-simpra-muted line-clamp-2 mt-0.5">{{ $mod->description ?: 'Tidak ada deskripsi.' }}</p>
                        </td>

                        <td class="py-4 px-4 space-y-1">
                            <div class="flex items-center gap-1.5">
                                <span class="px-1.5 py-0.5 rounded bg-indigo-100 text-indigo-800 font-mono text-[10px] font-black">VR</span>
                                <a href="{{ $mod->vr_url }}" target="_blank" rel="noopener noreferrer" class="text-indigo-700 hover:underline font-mono text-[11px] truncate max-w-[220px] block">
                                    {{ $mod->vr_url }}
                                </a>
                            </div>
                            @if($mod->materi_url)
                                <div class="flex items-center gap-1.5">
                                    <span class="px-1.5 py-0.5 rounded bg-emerald-100 text-emerald-800 font-mono text-[10px] font-black">PDF</span>
                                    <a href="{{ $mod->materi_url }}" target="_blank" rel="noopener noreferrer" class="text-emerald-700 hover:underline font-mono text-[11px] truncate max-w-[220px] block">
                                        {{ $mod->materi_url }}
                                    </a>
                                </div>
                            @endif
                        </td>

                        <td class="py-4 px-4 text-center">
                            <button type="button"
                                    x-data="{ opening: false }"
                                    x-on:click="opening = true; $dispatch('open-vr-step-manager', { moduleId: {{ $mod->id }} }); setTimeout(() => opening = false, 350)"
                                    :disabled="opening"
                                    style="background-color: #4f46e5; color: #ffffff;"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 hover:opacity-95 border border-indigo-800 text-xs font-extrabold rounded-xl shadow-2xs transition active:scale-95 cursor-pointer disabled:opacity-60">
                                <svg x-show="!opening" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 10h16M4 14h16M4 18h16"/>
                                </svg>
                                <svg x-show="opening" x-cloak class="w-3.5 h-3.5 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                </svg>
                                <span>{{ $mod->steps_count }} Steps</span>
                            </button>
                        </td>

                        <td class="py-4 px-4 text-center">
                            <button type="button"
                                    wire:click="toggleActive({{ $mod->id }})"
                                    wire:loading.attr="disabled"
                                    wire:target="toggleActive({{ $mod->id }})"
                                    style="{{ $mod->is_active ? 'background-color: #059669; color: #ffffff;' : 'background-color: #475569; color: #ffffff;' }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-extrabold transition active:scale-95 cursor-pointer disabled:opacity-60">
                                <svg wire:loading wire:target="toggleActive({{ $mod->id }})" class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                </svg>
                                <span>{{ $mod->is_active ? 'Aktif' : 'Nonaktif' }}</span>
                            </button>
                        </td>

                        <td class="py-4 px-4 text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button"
                                        x-data="{ editing: false }"
                                        x-on:click="editing = true; $dispatch('open-vr-module-form', { moduleId: {{ $mod->id }} }); setTimeout(() => editing = false, 350)"
                                        :disabled="editing"
                                        style="background-color: #d97706; color: #ffffff;"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 hover:opacity-95 border border-amber-800 text-xs font-extrabold rounded-xl shadow-2xs transition active:scale-95 cursor-pointer disabled:opacity-60">
                                    <svg x-show="!editing" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    <svg x-show="editing" x-cloak class="w-3.5 h-3.5 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                    </svg>
                                    <span>Edit</span>
                                </button>

                                <button type="button"
                                        wire:click="openDeleteModal({{ $mod->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="openDeleteModal({{ $mod->id }})"
                                        style="background-color: #e11d48; color: #ffffff;"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 hover:opacity-95 border border-rose-800 text-xs font-extrabold rounded-xl shadow-2xs transition active:scale-95 cursor-pointer disabled:opacity-60">
                                    <svg wire:loading.remove wire:target="openDeleteModal({{ $mod->id }})" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <svg wire:loading wire:target="openDeleteModal({{ $mod->id }})" class="w-3.5 h-3.5 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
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
                        <td colspan="5" class="py-10 text-center text-simpra-muted font-semibold">
                            Belum ada modul VR terdaftar. Klik "Tambah Modul VR" untuk membuat baru.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $modules->links() }}</div>

    @if($isDeleteOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4"
             x-data="{
                 timer: 15,
                 interval: null,
                 startTimer() {
                     this.timer = 15;
                     clearInterval(this.interval);
                     this.interval = setInterval(() => {
                         if (this.timer > 1) {
                             this.timer--;
                         } else {
                             this.timer = 15;
                             $wire.generateNewCode();
                         }
                     }, 1000);
                 }
             }"
             x-init="startTimer()"
             x-on:unmount="clearInterval(interval)">
            <div class="bg-white w-full max-w-md p-6 rounded-3xl border-2 border-slate-300 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <span class="text-sm font-black text-rose-700">Hapus Modul VR Permanen</span>
                    <span class="text-[10px] font-extrabold bg-rose-100 text-rose-800 px-2.5 py-1 rounded-lg">
                        Refresh: <span x-text="timer">15</span>d
                    </span>
                </div>

                <p class="text-xs text-slate-800 leading-relaxed">
                    Menghapus modul <strong class="text-rose-700">{{ $deletingModuleTitle }}</strong> akan menghapus seluruh langkah (steps) di dalamnya secara permanen.
                </p>

                <div class="p-3.5 bg-rose-50 border border-rose-300 rounded-2xl space-y-2">
                    <span class="block text-[11px] font-extrabold text-rose-900">Masukkan 4 karakter kode verifikasi:</span>
                    <div class="flex items-center gap-2.5">
                        <div class="px-3.5 py-2 bg-rose-200 text-rose-950 font-mono font-black tracking-widest text-base rounded-xl border border-rose-400 select-none">
                            {{ $verificationCode }}
                        </div>
                        <input wire:model="userVerificationInput"
                               type="text"
                               maxlength="4"
                               placeholder="Ketik kode..."
                               class="w-full py-2 px-3 bg-white border-2 border-rose-300 rounded-xl text-xs font-mono font-extrabold uppercase text-slate-900 focus:outline-none focus:border-rose-600" />
                    </div>
                    @error('userVerificationInput')
                        <span class="text-[10px] font-bold text-rose-600 block">{{ $message }}</span>
                    @enderror
                </div>

                <div class="flex items-center justify-end gap-2 pt-2 border-t border-slate-200">
                    <button type="button"
                            wire:click="closeDeleteModal"
                            wire:loading.attr="disabled"
                            wire:target="closeDeleteModal,deleteModule"
                            style="background-color: #ffffff; color: #0f172a;"
                            class="px-4 py-2 border-2 border-slate-300 text-xs font-extrabold rounded-xl hover:bg-slate-100 transition active:scale-95 cursor-pointer disabled:opacity-50">
                        Batal
                    </button>

                    <button type="button"
                            wire:click="deleteModule"
                            wire:loading.attr="disabled"
                            wire:target="deleteModule"
                            style="background-color: #e11d48; color: #ffffff;"
                            class="inline-flex items-center gap-1.5 px-4 py-2 hover:opacity-95 border border-rose-800 text-xs font-extrabold rounded-xl shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-60">
                        <svg wire:loading wire:target="deleteModule" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="deleteModule">Hapus Permanen</span>
                        <span wire:loading wire:target="deleteModule">Menghapus...</span>
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>