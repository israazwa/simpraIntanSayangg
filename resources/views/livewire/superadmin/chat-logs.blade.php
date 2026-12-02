<div>
    @if(!$isVerified)
        <livewire:superadmin.components.chat-logs.otp-security-gate wire:key="chat-logs-otp-gate" />
    @else
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 space-y-6">
            <div class="bg-simpra-card p-6 rounded-3xl border border-simpra-line shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                <div>
                    <span class="text-[10px] font-black uppercase tracking-wider text-indigo-700">Evaluasi Model & Tren Materi</span>
                    <h1 class="text-xl font-black text-simpra-navy tracking-tight">Riwayat Percakapan AI & Analitik Pembelajaran</h1>
                    <p class="text-xs text-slate-500 mt-1">Pantau topik diskusi mahasiswa, pertanyaan di luar konteks, serta latensi respons model AI.</p>
                </div>

                <div class="flex flex-wrap items-center gap-2 shrink-0">
                    <button type="button"
                            wire:click="lockPage"
                            title="Kunci Kembali Halaman"
                            class="inline-flex items-center gap-1.5 px-3.5 py-2.5 rounded-xl border-2 border-slate-300 bg-white hover:bg-slate-50 text-xs font-extrabold text-slate-700 transition active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4 text-slate-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z"/>
                        </svg>
                        <span>Kunci</span>
                    </button>

                    <button type="button"
                            wire:click="openExportModal"
                            wire:loading.attr="disabled"
                            wire:target="openExportModal"
                            style="background-color: #059669; color: #ffffff;"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold shadow-xs hover:opacity-95 transition active:scale-95 cursor-pointer disabled:opacity-60">
                        <svg wire:loading.remove wire:target="openExportModal" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                        </svg>
                        <svg wire:loading wire:target="openExportModal" class="w-4 h-4 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Export Percakapan & Statistik</span>
                    </button>
                </div>
            </div>

            <livewire:superadmin.components.chat-logs.chat-stats-overview :days="$dateRange" />

            <div class="bg-simpra-card p-5 rounded-3xl border border-simpra-line shadow-xs">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3 items-end">
                    <div class="lg:col-span-4">
                        <label class="block text-[11px] font-extrabold text-slate-700 mb-1">Cari Mahasiswa / Kata Kunci</label>
                        <input type="text"
                               wire:model.live.debounce.350ms="search"
                               placeholder="Nama mahasiswa, NIM, atau isi pertanyaan..."
                               class="w-full py-2 px-3.5 bg-white border-2 border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-600 focus:outline-none" />
                    </div>

                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-extrabold text-slate-700 mb-1">Kategori Topik Materi</label>
                        <select wire:model.live="topicFilter"
                                class="w-full py-2 px-3 bg-white border-2 border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-600 focus:outline-none cursor-pointer">
                            <option value="all">Semua Topik Materi</option>
                            <option value="Retensio Plasenta">Retensio Plasenta</option>
                            <option value="Manual Plasenta">Manual Plasenta</option>
                            <option value="Anatomi Plasenta">Anatomi Plasenta</option>
                            <option value="Anatomi Uterus">Anatomi Uterus</option>
                            <option value="Anatomi Pelvis">Anatomi Pelvis</option>
                            <option value="Latihan Kasus & Kuis">Latihan Kasus & Kuis</option>
                            <option value="Diskusi Umum Materi">Diskusi Umum Materi</option>
                        </select>
                    </div>

                    <div class="lg:col-span-3">
                        <label class="block text-[11px] font-extrabold text-slate-700 mb-1">Filter Konteks & Status AI</label>
                        <select wire:model.live="scopeFilter"
                                class="w-full py-2 px-3 bg-white border-2 border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-600 focus:outline-none cursor-pointer">
                            <option value="all">Semua Percakapan</option>
                            <option value="out_of_scope">Pertanyaan Di Luar Konteks (OOS)</option>
                            <option value="error">Respons AI Error / Timeout</option>
                            <option value="quick_prompt">Menggunakan Quick Prompt</option>
                        </select>
                    </div>

                    <div class="lg:col-span-2 flex items-center gap-2">
                        <div class="flex-1">
                            <label class="block text-[11px] font-extrabold text-slate-700 mb-1">Rentang</label>
                            <select wire:model.live="dateRange"
                                    class="w-full py-2 px-2.5 bg-white border-2 border-slate-200 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-600 focus:outline-none cursor-pointer">
                                <option value="7">7 Hari</option>
                                <option value="30">30 Hari</option>
                                <option value="90">90 Hari</option>
                                <option value="all">Semua</option>
                            </select>
                        </div>

                        @if($search !== '' || $topicFilter !== 'all' || $scopeFilter !== 'all' || $dateRange !== '30')
                            <button type="button"
                                    wire:click="resetFilters"
                                    title="Reset Filter"
                                    class="mt-5 px-3 py-2 rounded-xl border-2 border-slate-200 bg-white hover:bg-slate-50 text-xs font-extrabold text-slate-700 cursor-pointer">
                                Reset
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            <livewire:superadmin.components.chat-logs.chat-session-table
                :search="$search"
                :topic="$topicFilter"
                :scope="$scopeFilter"
                :days="$dateRange" />

            <livewire:superadmin.components.chat-logs.chat-detail-modal />
            <livewire:superadmin.components.chat-logs.export-chat-logs-modal />
        </div>
    @endif
</div>