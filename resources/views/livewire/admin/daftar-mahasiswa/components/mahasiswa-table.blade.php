<div>
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 space-y-4">
        
        @if(!$activeClass)
            <div class="p-6 text-center bg-amber-50 rounded-2xl border border-amber-200 text-amber-800 space-y-2">
                <p class="font-black text-sm">Pilih Kelas Terlebih Dahulu!</p>
                <p class="text-xs text-amber-700">Silakan pilih/klik kelas aktif terlebih dahulu untuk melihat daftar mahasiswa di dalam kelas tersebut.</p>
            </div>
        @else
            <!-- PENCARIAN & PAGE OPTION -->
            <div class="flex flex-col sm:flex-row justify-between gap-4 items-center">
                <div class="w-full sm:w-72">
                    <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama, NIM, atau email..." class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none">
                </div>

                <div class="flex items-center gap-2">
                    <span class="text-xs text-slate-500 font-bold">Tampilkan:</span>
                    <select wire:model.live="perPage" class="py-1.5 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-700 focus:outline-none">
                        <option value="5">5</option>
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            <!-- TABEL MAHASISWA -->
            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left text-slate-700 border-collapse">
                    <thead class="bg-slate-50 text-slate-900 font-bold uppercase tracking-wider border-b border-slate-200">
                        <tr>
                            <th class="px-4 py-3">No</th>
                            <th class="px-4 py-3">NIM</th>
                            <th class="px-4 py-3">Nama Lengkap</th>
                            <th class="px-4 py-3">Email</th>
                            <th class="px-4 py-3">Progress Pembelajaran</th>
                            <th class="px-4 py-3 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse($mahasiswa as $index => $item)
                            @php
                                $completedCount = $item->materialProgresses->count();
                                $percentage = $totalItems > 0 ? round(($completedCount / $totalItems) * 100) : 0;
                                $isAllDone = ($totalItems > 0 && $completedCount >= $totalItems);
                            @endphp
                            <tr class="hover:bg-slate-50/80 transition">
                                <td class="px-4 py-3 font-medium">{{ $mahasiswa->firstItem() + $index }}</td>
                                <td class="px-4 py-3 font-mono font-bold text-violet-600">{{ $item->nim ?: '-' }}</td>
                                <td class="px-4 py-3 font-bold text-slate-900">{{ $item->name }}</td>
                                <td class="px-4 py-3 text-slate-500">{{ $item->email }}</td>
                                
                                <!-- KOLOM PROGRESS PEMBELAJARAN (MATERI + QUIZ) -->
                                <td class="px-4 py-3">
                                    <div class="space-y-1.5 min-w-[140px]">
                                        <div class="flex items-center justify-between gap-2">
                                            <span class="text-[10px] font-bold {{ $isAllDone ? 'text-emerald-600' : 'text-slate-600' }}">
                                                {{ $completedCount }}/{{ $totalItems }} Selesai
                                            </span>
                                            <span class="px-1.5 py-0.5 rounded text-[10px] font-extrabold {{ $isAllDone ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-700' }}">
                                                {{ $percentage }}%
                                            </span>
                                        </div>
                                        <div class="w-full h-2 bg-slate-100 rounded-full overflow-hidden">
                                            <div class="h-full rounded-full transition-all duration-300 {{ $isAllDone ? 'bg-emerald-500' : 'bg-indigo-600' }}" style="width: {{ $percentage }}%"></div>
                                        </div>
                                    </div>
                                </td>

                                <td class="px-4 py-3 text-center space-x-2">
                                    <button wire:click="editMahasiswa({{ $item->id }})" class="px-2.5 py-1.5 bg-amber-50 text-amber-600 hover:bg-amber-100 rounded-lg font-bold transition cursor-pointer">
                                        Edit
                                    </button>
                                    <button wire:click="confirmDelete({{ $item->id }})" class="px-2.5 py-1.5 bg-rose-50 text-rose-600 hover:bg-rose-100 rounded-lg font-bold transition cursor-pointer">
                                        Keluarkan
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-slate-400 italic">
                                    Belum ada mahasiswa yang terdaftar di kelas <strong class="text-slate-700">{{ $activeClass->name }}</strong>.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="pt-2">
                {{ $mahasiswa->links() }}
            </div>
        @endif

    </div>
</div>