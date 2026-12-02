<div>
    @if($isOpen)
        <div class="fixed inset-0 z-50 bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-md rounded-3xl border-2 border-slate-300 shadow-2xl overflow-hidden">
                <div class="px-6 py-4 bg-slate-100 border-b border-slate-300 flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-black uppercase tracking-wider text-emerald-700">Unduh Laporan</span>
                        <h3 class="text-base font-black text-slate-900">Export Transkrip & Statistik AI</h3>
                    </div>
                    <button type="button"
                            wire:click="close"
                            class="px-3 py-1.5 rounded-xl bg-slate-700 text-white text-xs font-extrabold cursor-pointer">
                        Tutup
                    </button>
                </div>

                <div class="p-6 space-y-4">
                    <p class="text-xs text-slate-600 leading-relaxed">
                        Berkas ekspor berisi 2 lembar kerja: <strong>Statistik_Tren_AI</strong> (rekap topik materi) dan <strong>Transkrip_Percakapan</strong> sesuai filter aktif saat ini.
                    </p>

                    <div>
                        <label class="block text-xs font-extrabold text-slate-900 mb-1.5">Format Berkas</label>
                        <div class="grid grid-cols-2 gap-3">
                            <button type="button"
                                    wire:click="$set('format', 'xlsx')"
                                    class="p-3 rounded-xl border-2 text-left transition cursor-pointer {{ $format === 'xlsx' ? 'border-emerald-600 bg-emerald-50/70' : 'border-slate-200 bg-white' }}">
                                <span class="block text-xs font-black text-slate-900">Excel (.xlsx)</span>
                                <span class="block text-[10px] text-slate-500 mt-0.5">2 Sheet (Statistik + Log)</span>
                            </button>

                            <button type="button"
                                    wire:click="$set('format', 'csv')"
                                    class="p-3 rounded-xl border-2 text-left transition cursor-pointer {{ $format === 'csv' ? 'border-emerald-600 bg-emerald-50/70' : 'border-slate-200 bg-white' }}">
                                <span class="block text-xs font-black text-slate-900">CSV (.csv)</span>
                                <span class="block text-[10px] text-slate-500 mt-0.5">Format tabular ringan</span>
                            </button>
                        </div>
                    </div>

                    <div class="flex items-center justify-end gap-2 pt-2">
                        <button type="button"
                                wire:click="close"
                                class="px-4 py-2 rounded-xl border-2 border-slate-300 text-xs font-extrabold text-slate-700 hover:bg-slate-50 cursor-pointer">
                            Batal
                        </button>

                        <button type="button"
                                wire:click="export"
                                wire:loading.attr="disabled"
                                wire:target="export"
                                style="background-color: #059669; color: #ffffff;"
                                class="inline-flex items-center gap-1.5 px-5 py-2 rounded-xl text-xs font-extrabold shadow-xs hover:opacity-95 transition active:scale-95 cursor-pointer disabled:opacity-60">
                            <svg wire:loading wire:target="export" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="export">Unduh Sekarang</span>
                            <span wire:loading wire:target="export">Menyiapkan Berkas...</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>