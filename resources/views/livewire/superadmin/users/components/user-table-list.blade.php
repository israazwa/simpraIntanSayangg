<div class="bg-white rounded-3xl border border-slate-200/80 shadow-2xs overflow-hidden space-y-4 font-sans">
    <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <h2 class="text-base font-extrabold text-[#1E1B4B]">Daftar Pengguna Terdaftar</h2>
            <p class="text-xs text-slate-500 mt-0.5">Seluruh pengguna terdaftar di platform beserta role dan partisipasi kelas.</p>
        </div>

        <div class="flex items-center gap-2">
            <select wire:model.live="filterRole" class="px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs font-semibold text-slate-800 focus:outline-none">
                <option value="">Semua Role</option>
                <option value="superadmin">Superadmin</option>
                <option value="dosen">Dosen</option>
                <option value="siswa">Mahasiswa</option>
            </select>

            <div class="relative w-full sm:w-56">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Cari nama / email..." class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-800 placeholder-slate-400 focus:bg-white focus:border-violet-600 focus:outline-none transition font-medium">
                <svg class="w-4 h-4 text-slate-400 absolute left-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/></svg>
            </div>
        </div>
    </div>

    @if (session()->has('success_table'))
        <div class="mx-6 p-3.5 rounded-2xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/></svg>
            <span>{{ session('success_table') }}</span>
        </div>
    @endif

    @if (session()->has('error_table'))
        <div class="mx-6 p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-700 text-xs font-semibold flex items-center gap-2">
            <svg class="w-4 h-4 text-rose-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
            <span>{{ session('error_table') }}</span>
        </div>
    @endif

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse">
            <thead>
                <tr class="bg-slate-50/80 border-b border-slate-200/80 text-[10px] font-extrabold text-slate-400 uppercase tracking-wider">
                    <th class="px-6 py-4">Pengguna</th>
                    <th class="px-6 py-4">Peran (Role)</th>
                    <th class="px-6 py-4">Terdaftar di Kelas</th>
                    <th class="px-6 py-4">Terdaftar Sejak</th>
                    <th class="px-6 py-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-xs font-medium text-slate-700">
                @forelse($users as $u)
                    <tr class="hover:bg-slate-50/50 transition">
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="flex items-center gap-3">
                                <img src="{{ !empty($u->avatar) && file_exists(public_path('storage/' . $u->avatar)) ? asset('storage/' . $u->avatar) : asset('default.png') }}" 
                                     alt="{{ $u->name }}" 
                                     class="w-9 h-9 rounded-xl object-cover shrink-0 border border-slate-200 shadow-2xs">
                                
                                <div>
                                    <span class="font-bold text-slate-900 block">{{ $u->name }}</span>
                                    <span class="text-[10px] text-slate-400 font-mono">{{ $u->email }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($u->role === 'superadmin')
                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-violet-100 text-violet-800 border border-violet-200 uppercase">SUPERADMIN</span>
                            @elseif($u->role === 'dosen')
                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-blue-50 text-blue-700 border border-blue-200 uppercase">DOSEN</span>
                            @else
                                <span class="px-2.5 py-1 rounded-xl text-[10px] font-extrabold bg-emerald-50 text-emerald-700 border border-emerald-200 uppercase">MAHASISWA</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            @if($u->enrolledClasses && $u->enrolledClasses->isNotEmpty())
                                <div class="flex flex-wrap gap-1">
                                    @foreach($u->enrolledClasses as $c)
                                        <span class="px-2 py-0.5 rounded-md bg-slate-100 text-slate-700 text-[10px] font-semibold border border-slate-200">
                                            {{ $c->name }}
                                        </span>
                                    @endforeach
                                </div>
                            @else
                                <span class="text-slate-400 text-[11px] italic">Tidak terdaftar di kelas manapun</span>
                            @endif
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap text-slate-500 font-mono text-[11px]">
                            {{ $u->created_at?->format('d M Y') ?? '-' }}
                        </td>
                        <td class="px-6 py-4 text-right whitespace-nowrap">
                            @if($u->id !== auth()->id())
                                <button type="button" 
                                        wire:click="deleteUserRoot({{ $u->id }})" 
                                        wire:loading.attr="disabled"
                                        wire:confirm="PERINGATAN! Menghapus user ini akan menghapus seluruh data kuis, nilai praktik, dan keanggotaan kelas secara permanen. Lanjutkan?"
                                        class="px-3 py-1.5 bg-rose-50 hover:bg-rose-600 hover:text-white text-rose-600 disabled:opacity-50 font-bold text-[11px] rounded-xl transition cursor-pointer inline-flex items-center gap-1.5">
                                    <span wire:loading.remove wire:target="deleteUserRoot({{ $u->id }})">Tendang</span>
                                    <span wire:loading wire:target="deleteUserRoot({{ $u->id }})" class="flex items-center gap-1">
                                        <svg class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                                        <span>Menghapus...</span>
                                    </span>
                                </button>
                            @else
                                <span class="text-[10px] font-bold text-slate-400 italic">Akun Anda</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-6 py-12 text-center text-slate-400 font-semibold text-xs">
                            Tidak ada data pengguna yang ditemukan.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-4 border-t border-slate-100">
        {{ $users->links() }}
    </div>
</div>