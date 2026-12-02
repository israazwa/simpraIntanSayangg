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