<div class="bg-white rounded-md border border-slate-200 shadow-xs overflow-hidden">
    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-900 text-white text-[11px] font-extrabold uppercase tracking-wider">
                    <th class="py-3.5 px-4">Mahasiswa</th>
                    <th class="py-3.5 px-4">Topik Awal & Ringkasan Terakhir</th>
                    <th class="py-3.5 px-4 text-center">Pesan</th>
                    <th class="py-3.5 px-4 text-center">Indikator</th>
                    <th class="py-3.5 px-4">Waktu Terakhir</th>
                    <th class="py-3.5 px-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs">
                @forelse($sessions as $session)
                    <tr wire:key="session-row-{{ $session->id }}" class="hover:bg-slate-50/80 transition">
                        <td class="py-3.5 px-4 align-top">
                            <p class="font-extrabold text-slate-900">{{ $session->user?->name ?? 'User Terhapus' }}</p>
                            <span class="text-[11px] font-mono text-indigo-600">{{ $session->user?->nim ?: ($session->user?->email ?? '-') }}</span>
                        </td>

                        <td class="py-3.5 px-4 align-top max-w-md">
                            <p class="font-extrabold text-slate-800 truncate">{{ $session->title ?: 'Sesi Percakapan' }}</p>
                            <p class="text-[11px] text-slate-500 line-clamp-1 mt-0.5">{{ $session->last_message_preview }}</p>
                        </td>

                        <td class="py-3.5 px-4 align-top text-center">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[11px] font-extrabold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                {{ $session->message_count }} msg
                            </span>
                        </td>

                        <td class="py-3.5 px-4 align-top text-center">
                            <div class="flex flex-wrap items-center justify-center gap-1">
                                @if($session->out_of_scope_count > 0)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-amber-100 text-amber-800">
                                        {{ $session->out_of_scope_count }} OOS
                                    </span>
                                @endif
                                @if($session->error_count > 0)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-rose-100 text-rose-700">
                                        {{ $session->error_count }} Error
                                    </span>
                                @endif
                                @if($session->out_of_scope_count === 0 && $session->error_count === 0)
                                    <span class="px-2 py-0.5 rounded-md text-[10px] font-extrabold bg-emerald-100 text-emerald-800">
                                        Normal
                                    </span>
                                @endif
                            </div>
                        </td>

                        <td class="py-3.5 px-4 align-top text-[11px] text-slate-600 whitespace-nowrap">
                            {{ $session->last_message_at ? $session->last_message_at->format('d M Y, H:i') : '-' }}
                        </td>

                        <td class="py-3.5 px-4 align-top text-right whitespace-nowrap">
                            <div class="inline-flex items-center gap-1.5">
                                <button type="button"
                                        wire:click="inspectSession({{ $session->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="inspectSession({{ $session->id }})"
                                        style="background-color: #4F46E5; color: #ffffff;"
                                        class="px-3 py-1.5 rounded-lg text-[11px] font-extrabold hover:opacity-95 transition active:scale-95 cursor-pointer disabled:opacity-50">
                                    <span wire:loading.remove wire:target="inspectSession({{ $session->id }})">Lihat Transkrip</span>
                                    <span wire:loading wire:target="inspectSession({{ $session->id }})">Membuka...</span>
                                </button>

                                <button type="button"
                                        wire:click="deleteSession({{ $session->id }})"
                                        wire:confirm="Hapus seluruh transkrip sesi percakapan ini?"
                                        wire:loading.attr="disabled"
                                        wire:target="deleteSession({{ $session->id }})"
                                        style="background-color: #E11D48; color: #ffffff;"
                                        class="px-2.5 py-1.5 rounded-lg text-[11px] font-extrabold hover:opacity-95 transition active:scale-95 cursor-pointer disabled:opacity-50">
                                    Hapus
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="py-10 text-center text-xs font-bold text-slate-400">
                            Belum ada riwayat percakapan AI yang sesuai dengan filter.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($sessions->hasPages())
        <div class="px-5 py-3.5 border-t border-slate-100 bg-slate-50/60">
            {{ $sessions->links() }}
        </div>
    @endif
</div>