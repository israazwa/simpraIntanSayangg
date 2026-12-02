<div>
    <!-- CONTAINER MODAL UNGGULAN -->
    <div x-data="{ open: $wire.entangle('isOpen') }"
        x-show="open" 
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto">
        
        <!-- BACKDROP -->
        <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity" x-on:click="$wire.closeModal()"></div>

        <div class="min-h-screen px-4 flex items-center justify-center py-6">
            <div class="bg-white w-full max-w-md p-6 rounded-3xl border border-slate-100 shadow-2xl relative z-10 space-y-5">
                
                <!-- HEADER MODAL -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-9 h-9 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-sm font-black text-slate-900">Unduh Data Mahasiswa</h3>
                            <p class="text-[11px] text-slate-400">Pilih format dokumen laporan yang diinginkan</p>
                        </div>
                    </div>
                    <button type="button" x-on:click="$wire.closeModal()" class="w-8 h-8 rounded-xl bg-slate-50 hover:bg-slate-100 text-slate-400 hover:text-slate-700 flex items-center justify-center transition cursor-pointer">✕</button>
                </div>

                <!-- PILIHAN FORMAT EXPORT (CARD RADIOS) -->
                <div class="space-y-3">
                    <label class="block text-xs font-bold text-slate-800">Pilih Format Berkas <span class="text-rose-500">*</span></label>
                    
                    <div class="grid grid-cols-3 gap-2.5">
                        <!-- EXCEL OPTION -->
                        <button type="button" 
                                wire:click="$set('format', 'excel')"
                                class="p-3 border rounded-2xl flex flex-col items-center gap-1.5 transition cursor-pointer text-center {{ $format === 'excel' ? 'border-emerald-500 bg-emerald-50/60 text-emerald-800 font-bold shadow-xs' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                            <div class="w-8 h-8 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zM6 20V4h7v5h5v11H6z"/></svg>
                            </div>
                            <span class="text-xs">Excel (.xlsx)</span>
                        </button>

                        <!-- CSV OPTION -->
                        <button type="button" 
                                wire:click="$set('format', 'csv')"
                                class="p-3 border rounded-2xl flex flex-col items-center gap-1.5 transition cursor-pointer text-center {{ $format === 'csv' ? 'border-blue-500 bg-blue-50/60 text-blue-800 font-bold shadow-xs' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                            <div class="w-8 h-8 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zM6 20V4h7v5h5v11H6z"/></svg>
                            </div>
                            <span class="text-xs">CSV (.csv)</span>
                        </button>

                        <!-- PDF OPTION -->
                        <button type="button" 
                                wire:click="$set('format', 'pdf')"
                                class="p-3 border rounded-2xl flex flex-col items-center gap-1.5 transition cursor-pointer text-center {{ $format === 'pdf' ? 'border-rose-500 bg-rose-50/60 text-rose-800 font-bold shadow-xs' : 'border-slate-200 text-slate-600 hover:bg-slate-50' }}">
                            <div class="w-8 h-8 rounded-xl bg-rose-100 text-rose-600 flex items-center justify-center">
                                <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8l-6-6zM6 20V4h7v5h5v11H6z"/></svg>
                            </div>
                            <span class="text-xs">PDF Document</span>
                        </button>
                    </div>

                    <div class="p-3 bg-slate-50 rounded-xl border border-slate-200 text-[11px] text-slate-500 space-y-1">
                        <p class="font-bold text-slate-700">📌 Informasi Berkas:</p>
                        <p>Dokumen mencakup NIM, Nama Lengkap, Email, Waktu Pertama Gabung, Status Keaktifan, serta Rincian Persentase Progress Belajar Mahasiswa.</p>
                    </div>
                </div>

                <!-- FOOTER BUTTONS -->
                <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                    <button type="button" x-on:click="$wire.closeModal()" class="px-4 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-200 cursor-pointer">Batal</button>
                    <button type="button" wire:click="export" wire:loading.attr="disabled" class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-md transition cursor-pointer flex items-center gap-1.5">
                        <svg wire:loading class="animate-spin h-3.5 w-3.5 text-white" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        <span>Unduh Berkas</span>
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>