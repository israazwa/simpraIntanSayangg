<div class="p-6 sm:p-8 space-y-6 max-w-7xl mx-auto font-sans">
    
    @if(!$isVerified)
        <livewire:superadmin.components.ai-config-otp-gate />
    @else
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
            <div>
                <div class="flex items-center gap-2">
                    <h1 class="text-xl font-extrabold text-[#1E1B4B] tracking-tight">Pengaturan AI Platform</h1>
                </div>
                <p class="text-xs text-slate-500 mt-1">Kelola penyedia API AI, kunci akses, serta instruksi sistem agar respons AI tidak keluar konteks.</p>
            </div>

            <div class="flex flex-col items-end gap-2.5 shrink-0">
                <div class="flex items-center gap-2">
                    <button type="button" 
                            wire:click="$dispatch('open-ai-tester')" 
                            class="px-4 py-2.5 bg-violet-50 hover:bg-violet-100/80 text-[#5B21B6] border border-[#D9CEEE] font-bold text-xs rounded-2xl transition cursor-pointer flex items-center justify-center gap-2 shadow-2xs">
                        <svg class="w-4 h-4 text-[#7C3AED]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z"/></svg>
                        <span>Uji Coba Chatbot</span>
                    </button>

                    <button type="button" 
                            wire:click="openModal" 
                            class="px-5 py-2.5 bg-[#7C3AED] hover:bg-[#6D28D9] text-white font-extrabold text-xs rounded-2xl shadow-xs transition cursor-pointer flex items-center justify-center gap-2 border border-[#6D28D9]">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                        <span>Tambah Model AI</span>
                    </button>
                </div>

                <button type="button" 
                        wire:click="lockSession" 
                        wire:confirm="Yakin ingin menutup dan mengunci kembali sesi Pengaturan AI?"
                        class="text-rose-600 hover:text-rose-700 bg-rose-50/60 hover:bg-rose-100/80 border border-rose-200/70 px-3.5 py-1.5 rounded-xl font-bold text-[11px] transition cursor-pointer flex items-center gap-1.5 self-end">
                    <svg class="w-3.5 h-3.5 text-rose-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                    <span>Kunci Sesi AI</span>
                </button>
            </div>
        </div>

        @if (session()->has('message'))
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
                <svg class="w-4 h-4 text-emerald-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
                <span>{{ session('message') }}</span>
            </div>
        @endif

        @if (session()->has('error'))
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs font-semibold flex items-center gap-2">
                <svg class="w-4 h-4 text-rose-600 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                <span>{{ session('error') }}</span>
            </div>
        @endif

        <div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 border-b border-slate-200/80 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                            <th class="px-6 py-4">Status</th>
                            <th class="px-6 py-4">Nama Konfigurasi</th>
                            <th class="px-6 py-4">Provider</th>
                            <th class="px-6 py-4">Model</th>
                            <th class="px-6 py-4">Parameters JSON</th>
                            <th class="px-6 py-4 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                        @forelse($configs as $config)
                            <tr class="hover:bg-slate-50/50 transition">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @if($config->status === 'active')
                                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-xl text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-500 animate-pulse"></span>
                                            ACTIVE
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-3 py-1 rounded-xl text-[10px] font-bold bg-slate-100 text-slate-500 border border-slate-200">
                                            STANDBY
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 font-bold text-slate-900 whitespace-nowrap">{{ $config->name }}</td>
                                <td class="px-6 py-4 uppercase font-mono text-[11px] text-violet-700 whitespace-nowrap">{{ $config->provider }}</td>
                                <td class="px-6 py-4 font-mono text-slate-600 whitespace-nowrap">{{ $config->model_name }}</td>
                                <td class="px-6 py-4 max-w-xs truncate text-slate-500 font-mono text-[11px]">
                                    {{ json_encode($config->parameters) }}
                                </td>
                                <td class="px-6 py-4 text-right whitespace-nowrap space-x-1">
                                    @if($config->status !== 'active')
                                        <button type="button" 
                                                wire:click="setActive({{ $config->id }})" 
                                                class="px-3 py-1.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-[11px] rounded-xl transition cursor-pointer">
                                            Aktifkan
                                        </button>
                                    @endif
                                    <button type="button" 
                                            wire:click="edit({{ $config->id }})" 
                                            class="px-3 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-[11px] rounded-xl transition cursor-pointer">
                                        Edit
                                    </button>
                                    @if($config->status !== 'active')
                                        <button type="button" 
                                                wire:click="delete({{ $config->id }})" 
                                                wire:confirm="Yakin ingin menghapus konfigurasi AI ini?"
                                                class="px-3 py-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 font-bold text-[11px] rounded-xl transition cursor-pointer">
                                            Hapus
                                        </button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-12 text-center text-slate-400 font-semibold text-xs">
                                    Belum ada konfigurasi AI. Klik tombol "Tambah Model AI" di atas.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-slate-100">
                {{ $configs->links() }}
            </div>
        </div>

        <livewire:superadmin.components.ai-config-modal />
        <livewire:superadmin.components.ai-config-tester />
    @endif
</div>