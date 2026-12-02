<div class="space-y-6">

    <!-- Grid Kartu Statistik Atas -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-6">
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D9E2F2] shadow-sm flex items-center justify-between">
            <div>
                <h3 class="text-xs font-bold text-[#1E1B4B]">Progress Belajar</h3>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#8B5CF6] mt-1">{{ $progressPercentage }}%</h2>
                <p class="text-xs text-[#6B7280] mt-1">{{ $completedModules }} / {{ $totalModules }} modul selesai</p>
            </div>
            <div class="w-14 h-12 rounded-xl bg-[#F3E8FF] text-[#8B5CF6] flex items-center justify-center shrink-0">
                <svg class="w-8 h-8" viewBox="0 0 120 90" fill="none">
                    <path d="M59 22C52 13 44 9 34 9H16C9 9 5 14 5 21V60C5 67 9 71 16 71H35C45 71 52 75 59 82V22Z" fill="#E5DBFC" stroke="#B99AEF" stroke-width="5"/>
                    <path d="M61 22C68 13 76 9 86 9H104C111 9 115 14 115 21V60C115 67 111 71 104 71H85C75 71 68 75 61 82V22Z" fill="#E5DBFC" stroke="#B99AEF" stroke-width="5"/>
                </svg>
            </div>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D9E2F2] shadow-sm flex items-center justify-between">
            <div>
                <h3 class="text-xs font-bold text-[#1E1B4B]">Skor Evaluasi Terakhir</h3>
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#3B5BDB] mt-1">
                    {{ $lastScore !== null ? $lastScore . '/100' : '-' }}
                </h2>
                <p class="text-xs text-[#6B7280] font-medium mt-1">{{ $lastScorePredicate }}</p>
            </div>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D9E2F2] shadow-sm flex items-center justify-between sm:col-span-2 lg:col-span-1">
            <div>
                <h3 class="text-xs font-bold text-[#1E1B4B]">Aktivitas terakhir</h3>
                <h2 class="text-sm font-bold text-[#EC4899] mt-1 leading-snug">{{ $lastActivityTitle }}</h2>
                <p class="text-xs text-[#6B7280] mt-1">{{ $lastActivityDate }}</p>
            </div>
        </div>
    </div>

    <!-- Rekomendasi & Tren -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D9E2F2] shadow-sm space-y-4">
            <h2 class="text-base font-bold text-[#1E1B4B]">Rekomendasi Selanjutnya</h2>
            <div class="flex flex-col sm:flex-row items-center gap-4 p-4 bg-[#F8F5FF] rounded-2xl border border-[#D9E2F2]">
                <div class="w-20 h-16  rounded-2xl flex items-center justify-center shrink-0">
                    <img src="{{ asset('logo.png') }}" alt="logo"  class="w-12 h-12">
                </div>
                <div class="space-y-3 flex-1">
                    <p class="text-xs text-[#6B7280] leading-relaxed">
                        {{ $recommendationText }}
                    </p>
                    <div class="flex items-center gap-2">
                        <a href="{{ $recommendedUrl ?? route('siswa.materi') }}" wire:navigate class="px-4 py-2 bg-[#3B5BDB] hover:bg-[#304FC9] text-white font-bold text-xs rounded-xl transition cursor-pointer">
                            Mulai Belajar
                        </a>
                        <button type="button" wire:click="toggleDetailModal" class="px-4 py-2 bg-white border border-[#D9E2F2] text-[#8B5CF6] font-bold text-xs rounded-xl hover:bg-gray-50 transition cursor-pointer">
                            Detail
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white p-5 sm:p-6 rounded-2xl border border-[#D9E2F2] shadow-sm space-y-4">
            <div class="flex items-center justify-between">
                <h2 class="text-base font-bold text-[#1E1B4B]">Tren Perkembangan 4 Sesi Terakhir</h2>
                <span class="text-[11px] font-semibold text-[#8B5CF6] bg-[#F3E8FF] px-2.5 py-0.5 rounded-full">Skor (0-100)</span>
            </div>

            @if(count($chartScores) > 0)
                <div class="h-32 p-3 bg-[#F8F5FF] rounded-xl border border-[#D9E2F2] flex items-end justify-around gap-3">
                    @foreach($chartScores as $idx => $score)
                        <div class="flex-1 flex flex-col items-center gap-1.5 h-full justify-end group">
                            <span class="text-[11px] font-extrabold text-[#1E1B4B]">{{ $score }}</span>
                            <div class="w-full max-w-[42px] bg-[#8B5CF6] group-hover:bg-[#3B5BDB] rounded-t-lg transition-all duration-300"
                                 style="height: {{ max(10, $score) }}%;"></div>
                            <span class="text-[10px] text-[#6B7280] font-medium truncate max-w-[70px]">{{ $chartLabels[$idx] }}</span>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="h-32 flex items-center justify-center bg-[#F8F5FF] rounded-xl border border-[#D9E2F2]">
                    <p class="text-xs font-bold text-[#8B5CF6]">Belum ada riwayat sesi evaluasi</p>
                </div>
            @endif
        </div>
    </div>

    <!-- Menu Cepat -->
    <div class="space-y-3">
        <h2 class="text-base font-bold text-[#1E1B4B]">Menu Cepat</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
            <a href="{{ route('siswa.materi') }}" wire:navigate class="group bg-white p-5 rounded-2xl border border-[#D9E2F2] hover:border-[#8B5CF6] shadow-sm transition flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-[#F3E8FF] text-[#8B5CF6] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M5 4h12a2 2 0 012 2v14H7a2 2 0 01-2-2V4z"/><path d="M8 8h8M8 12h8M8 16h5"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-[#1E1B4B] group-hover:text-[#8B5CF6]">Materi</h3>
                    <p class="text-[10px] text-[#6B7280]">Buka halaman</p>
                    <span class="text-xs font-bold text-[#3B5BDB] mt-1 inline-block">Lihat &rarr;</span>
                </div>
            </a>

            <a href="{{ url('/siswa/vr-learning') }}" wire:navigate class="group bg-white p-5 rounded-2xl border border-[#D9E2F2] hover:border-[#3B5BDB] shadow-sm transition flex items-center gap-4">
                <div class="w-10 h-10 rounded-xl bg-[#E0EAFF] text-[#3B5BDB] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M4 7h16a2 2 0 0 1 2 2v6a2 2 0 0 1-2 2h-4l-2-3h-4l-2 3H4a2 2 0 0 1-2-2V9a2 2 0 0 1 2-2z"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-[#1E1B4B] group-hover:text-[#3B5BDB]">VR Learning</h3>
                    <p class="text-[10px] text-[#6B7280]">Buka halaman</p>
                    <span class="text-xs font-bold text-[#3B5BDB] mt-1 inline-block">Lihat &rarr;</span>
                </div>
            </a>

            <a href="{{ url('/siswa/evaluasi') }}" wire:navigate class="group bg-white p-5 rounded-2xl border border-[#D9E2F2] hover:border-[#22C55E] shadow-sm transition flex items-center gap-4 sm:col-span-2 lg:col-span-1">
                <div class="w-10 h-10 rounded-xl bg-[#DCFCE7] text-[#22C55E] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><rect x="4" y="3" width="16" height="18" rx="2"/><path d="M8 3v18M12 3v18M16 3v18"/></svg>
                </div>
                <div>
                    <h3 class="text-xs font-bold text-[#1E1B4B] group-hover:text-[#22C55E]">Hasil & Progress</h3>
                    <p class="text-[10px] text-[#6B7280]">Buka halaman</p>
                    <span class="text-xs font-bold text-[#3B5BDB] mt-1 inline-block">Lihat &rarr;</span>
                </div>
            </a>
        </div>
    </div>

    <!-- Modal Detail Rekomendasi -->
    @if($showDetailModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center bg-slate-900/40 backdrop-blur-xs p-4">
            <div class="bg-white rounded-2xl border border-[#D9E2F2] max-w-md w-full p-6 space-y-4 shadow-xl">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <h3 class="text-sm font-extrabold text-[#1E1B4B]">Detail Rekomendasi Belajar</h3>
                    <button type="button" wire:click="toggleDetailModal" class="text-slate-400 hover:text-slate-700 cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
                <p class="text-xs text-[#6B7280] leading-relaxed">
                    {{ $recommendationText }}
                </p>
                <div class="p-3 bg-[#F8F5FF] rounded-xl border border-[#D9E2F2] text-xs space-y-1">
                    <div class="flex justify-between">
                        <span class="text-[#6B7280]">Modul Selesai:</span>
                        <span class="font-bold text-[#1E1B4B]">{{ $completedModules }} dari {{ $totalModules }}</span>
                    </div>
                    <div class="flex justify-between">
                        <span class="text-[#6B7280]">Skor Terakhir:</span>
                        <span class="font-bold text-[#3B5BDB]">{{ $lastScore !== null ? $lastScore . '/100' : 'Belum ada' }}</span>
                    </div>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" wire:click="toggleDetailModal" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                        Tutup
                    </button>
                </div>
            </div>
        </div>
    @endif

</div>