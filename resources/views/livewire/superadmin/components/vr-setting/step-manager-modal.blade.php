<div>
    @if($isOpen)
        <div class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div style="height: 85vh; max-height: 720px;"
                 class="bg-white w-full max-w-5xl rounded-3xl border-2 border-slate-300 shadow-2xl overflow-hidden flex flex-col">
                <div class="px-6 py-4 bg-slate-100 border-b border-slate-300 flex items-center justify-between gap-3 shrink-0">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-indigo-700">Panduan Langkah Praktikum</span>
                        <h3 class="text-base font-black text-slate-900">{{ $moduleTitle }}</h3>
                    </div>

                    <button type="button"
                            wire:click="closeModal"
                            wire:loading.attr="disabled"
                            wire:target="closeModal"
                            style="background-color: #334155; color: #ffffff;"
                            class="inline-flex items-center gap-1.5 px-4 py-2 hover:opacity-90 text-xs font-extrabold rounded-xl transition active:scale-95 cursor-pointer disabled:opacity-50">
                        <svg wire:loading wire:target="closeModal" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Tutup</span>
                    </button>
                </div>

                <div style="flex: 1 1 0%; min-height: 0;"
                     class="p-6 grid grid-cols-1 lg:grid-cols-12 gap-6 overflow-y-auto lg:overflow-hidden">
                    <div style="min-height: 0;" class="lg:col-span-5 flex flex-col h-full">
                        <div class="flex items-center justify-between mb-3 shrink-0">
                            <h4 class="text-xs font-black uppercase tracking-wider text-slate-800">Daftar Steps ({{ $steps->count() }})</h4>
                            @if($editingStepId)
                                <button type="button"
                                        wire:click="resetStepForm"
                                        wire:loading.attr="disabled"
                                        wire:target="resetStepForm"
                                        style="background-color: #4f46e5; color: #ffffff;"
                                        class="px-2.5 py-1 text-[11px] font-extrabold rounded-lg transition active:scale-95 cursor-pointer">
                                    + Step Baru
                                </button>
                            @endif
                        </div>

                        <div style="flex: 1 1 0%; min-height: 0; overflow-y: auto; max-height: 55vh;"
                             class="space-y-2.5 pr-2">
                            @forelse($steps as $st)
                                <div class="p-3.5 rounded-2xl border-2 transition {{ $editingStepId === $st->id ? 'border-indigo-600 bg-indigo-50/70' : 'border-slate-200 bg-slate-50' }}">
                                    <div class="flex items-start justify-between gap-2">
                                        <div class="flex items-center gap-2 min-w-0">
                                            <span style="background-color: #0f172a; color: #ffffff;" class="w-6 h-6 rounded-lg font-mono text-[11px] font-black flex items-center justify-center shrink-0">
                                                {{ $st->step_number }}
                                            </span>
                                            <span class="text-xs font-extrabold text-slate-900 truncate">{{ $st->title }}</span>
                                        </div>

                                        <div class="flex items-center gap-1 shrink-0">
                                            <button type="button"
                                                    wire:click="editStep({{ $st->id }})"
                                                    wire:loading.attr="disabled"
                                                    wire:target="editStep({{ $st->id }})"
                                                    style="background-color: #d97706; color: #ffffff;"
                                                    class="px-2.5 py-1 text-[10px] font-extrabold rounded-lg transition active:scale-95 cursor-pointer disabled:opacity-50">
                                                <span wire:loading.remove wire:target="editStep({{ $st->id }})">Edit</span>
                                                <span wire:loading wire:target="editStep({{ $st->id }})">...</span>
                                            </button>

                                            <button type="button"
                                                    wire:click="deleteStep({{ $st->id }})"
                                                    wire:confirm="Hapus langkah #{{ $st->step_number }} ({{ $st->title }})?"
                                                    wire:loading.attr="disabled"
                                                    wire:target="deleteStep({{ $st->id }})"
                                                    style="background-color: #e11d48; color: #ffffff;"
                                                    class="px-2.5 py-1 text-[10px] font-extrabold rounded-lg transition active:scale-95 cursor-pointer disabled:opacity-50">
                                                <span wire:loading.remove wire:target="deleteStep({{ $st->id }})">Hapus</span>
                                                <span wire:loading wire:target="deleteStep({{ $st->id }})">...</span>
                                            </button>
                                        </div>
                                    </div>
                                    <p class="text-[11px] text-slate-600 line-clamp-2 mt-2 font-mono">{{ $st->markdown_content }}</p>
                                </div>
                            @empty
                                <div class="p-6 rounded-2xl border-2 border-dashed border-slate-300 text-center text-xs font-semibold text-slate-500">
                                    Belum ada langkah panduan. Silakan isi form di samping.
                                </div>
                            @endforelse
                        </div>
                    </div>

                    <div style="min-height: 0; overflow-y: auto;"
                         class="lg:col-span-7 bg-slate-50 p-5 rounded-2xl border-2 border-slate-200 space-y-3.5">
                        <div class="flex items-center justify-between border-b border-slate-200 pb-2.5">
                            <h4 class="text-xs font-black uppercase tracking-wider text-slate-900">
                                {{ $editingStepId ? 'Edit Langkah #' . $step_number : 'Tambah Langkah Baru' }}
                            </h4>
                            <span class="text-[10px] font-mono font-bold text-slate-600 bg-white px-2.5 py-0.5 rounded-md border border-slate-300">
                                Format: Markdown
                            </span>
                        </div>

                        <form wire:submit="saveStep" class="space-y-3">
                            <div class="grid grid-cols-1 sm:grid-cols-4 gap-3">
                                <div>
                                    <label class="block text-xs font-extrabold text-slate-900 mb-1">Urutan Step <span class="text-rose-600">*</span></label>
                                    <input wire:model="step_number"
                                           type="number"
                                           min="1"
                                           class="w-full py-2 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-mono font-extrabold text-slate-900 focus:border-indigo-700 focus:outline-none" />
                                    @error('step_number') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>

                                <div class="sm:col-span-3">
                                    <label class="block text-xs font-extrabold text-slate-900 mb-1">Judul Langkah <span class="text-rose-600">*</span></label>
                                    <input wire:model="title"
                                           type="text"
                                           placeholder="Contoh: Identifikasi Lapisan Endometrium & Miometrium"
                                           class="w-full py-2 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
                                    @error('title') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                                </div>
                            </div>

                            <div>
                                <label class="block text-xs font-extrabold text-slate-900 mb-1">Konten Panduan (Markdown) <span class="text-rose-600">*</span></label>
                                <textarea wire:model="markdown_content"
                                          rows="9"
                                          placeholder="### Tujuan Langkah&#10;1. Arahkan pointer VR ke bagian fundus uteri.&#10;2. Amati vaskularisasi arteri spiralis..."
                                          class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-mono font-medium text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none"></textarea>
                                @error('markdown_content') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
                            </div>

                            <div class="flex items-center justify-end gap-2 pt-2">
                                @if($editingStepId)
                                    <button type="button"
                                            wire:click="resetStepForm"
                                            wire:loading.attr="disabled"
                                            wire:target="resetStepForm,saveStep"
                                            style="background-color: #ffffff; color: #0f172a;"
                                            class="px-4 py-2 border-2 border-slate-300 text-xs font-extrabold rounded-xl hover:bg-slate-100 transition active:scale-95 cursor-pointer disabled:opacity-50">
                                        Batal Edit
                                    </button>
                                @endif

                                <button type="submit"
                                        wire:loading.attr="disabled"
                                        wire:target="saveStep"
                                        style="background-color: #059669; color: #ffffff;"
                                        class="inline-flex items-center gap-1.5 px-5 py-2 hover:opacity-95 border border-emerald-800 text-xs font-extrabold rounded-xl shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-60 disabled:cursor-wait">
                                    <svg wire:loading.remove wire:target="saveStep" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    <svg wire:loading wire:target="saveStep" class="w-3.5 h-3.5 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                    </svg>
                                    <span wire:loading.remove wire:target="saveStep">{{ $editingStepId ? 'Perbarui Step' : 'Simpan Step Baru' }}</span>
                                    <span wire:loading wire:target="saveStep">Menyimpan...</span>
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>