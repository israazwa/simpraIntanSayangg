<div>
    @if($isOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-lg p-6 rounded-3xl border-2 border-slate-300 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <div>
                        <h3 class="text-base font-black text-slate-900">
                            {{ $moduleId ? 'Edit Modul VR' : 'Tambah Modul VR Baru' }}
                        </h3>
                        <p class="text-[11px] text-slate-600">Lengkapi informasi tautan WebVR dan materi pembelajaran.</p>
                    </div>
                    <button type="button"
                            wire:click="closeModal"
                            wire:loading.attr="disabled"
                            wire:target="closeModal,save"
                            class="p-1.5 rounded-xl text-slate-600 hover:bg-slate-100 hover:text-slate-900 transition cursor-pointer disabled:opacity-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <form wire:submit="save" class="space-y-3.5">
                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1">Judul Modul VR <span class="text-rose-600">*</span></label>
                        <input wire:model="title"
                               type="text"
                               placeholder="Contoh: Eksplorasi 3D Anatomi Plasenta & Uterus"
                               class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
                        @error('title') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1">URL Simulasi WebVR <span class="text-rose-600">*</span></label>
                        <input wire:model="vr_url"
                               type="text"
                               placeholder="https://... atau /vr/plasenta/index.html"
                               class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-mono font-bold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
                        @error('vr_url') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1">URL Materi Pendukung (Opsional)</label>
                        <input wire:model="materi_url"
                               type="text"
                               placeholder="https://... atau /storage/materi/plasenta.pdf"
                               class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-mono font-bold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
                        @error('materi_url') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1">Deskripsi Modul (Opsional)</label>
                        <textarea wire:model="description"
                                  rows="3"
                                  placeholder="Ringkasan tujuan pembelajaran simulasi VR..."
                                  class="w-full py-2 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none"></textarea>
                        @error('description') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                    </div>

                    <div class="p-3 bg-slate-100 rounded-2xl border border-slate-300 flex items-center justify-between">
                        <div>
                            <span class="block text-xs font-extrabold text-slate-900">Status Publikasi Modul</span>
                            <span class="text-[10px] text-slate-600">Modul aktif akan langsung tampil pada ruang belajar mahasiswa.</span>
                        </div>
                        <label class="inline-flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" wire:model="is_active" class="w-4 h-4 rounded border-slate-400 text-indigo-600 focus:ring-indigo-600" />
                            <span class="text-xs font-extrabold text-slate-900">{{ $is_active ? 'Aktif' : 'Draft' }}</span>
                        </label>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-3 border-t border-slate-200">
                        <button type="button"
                                wire:click="closeModal"
                                wire:loading.attr="disabled"
                                wire:target="closeModal,save"
                                style="background-color: #ffffff; color: #0f172a;"
                                class="inline-flex items-center gap-1.5 px-4 py-2 border-2 border-slate-300 text-xs font-extrabold rounded-xl hover:bg-slate-100 transition active:scale-95 cursor-pointer disabled:opacity-50">
                            <svg wire:loading wire:target="closeModal" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span>Batal</span>
                        </button>

                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="save"
                                style="background-color: #4f46e5; color: #ffffff;"
                                class="inline-flex items-center gap-1.5 px-5 py-2 hover:opacity-95 border border-indigo-800 text-xs font-extrabold rounded-xl shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-60 disabled:cursor-wait">
                            <svg wire:loading.remove wire:target="save" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                            <svg wire:loading wire:target="save" class="w-3.5 h-3.5 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="save">{{ $moduleId ? 'Simpan Perubahan' : 'Simpan Modul' }}</span>
                            <span wire:loading wire:target="save">Menyimpan...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>