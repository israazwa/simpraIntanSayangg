<div class="min-h-screen bg-slate-50/60 py-8 px-4 sm:px-6 lg:px-10 font-sans text-slate-800 antialiased">
    <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>

    <div class="max-w-7xl mx-auto space-y-8">
        
        <div class="relative overflow-hidden bg-gradient-to-br from-slate-900 via-indigo-950 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl shadow-slate-900/10">
            <div class="relative z-10 flex flex-col lg:flex-row lg:items-center justify-between gap-6">
                <div class="space-y-2 max-w-xl">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold bg-indigo-500/20 text-indigo-200 border border-indigo-400/30 backdrop-blur-md">
                            <span class="w-2 h-2 rounded-full {{ $activeClass ? 'bg-emerald-400 animate-pulse' : 'bg-amber-400' }}"></span>
                            {{ $activeClass ? $activeClass->name . ' (' . $activeClass->class_code . ')' : 'Belum Memilih Kelas' }}
                        </span>
                    </div>
                    <h1 class="text-2xl sm:text-3xl font-extrabold tracking-tight">Selamat Datang, {{ auth()->user()->name ?? 'Admin' }}</h1>
                    <p class="text-xs sm:text-sm text-slate-300 leading-relaxed">
                        Ringkasan aktivitas, pemindaian QR nilai praktik, dan progres pembelajaran mahasiswa.
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-3">
                    <a href="{{ route('admin.select-class') }}" wire:navigate class="px-4 py-2.5 bg-white/10 hover:bg-white/20 text-white font-semibold text-xs rounded-xl border border-white/10 transition-all backdrop-blur-md flex items-center gap-2">
                        <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/></svg>
                        <span>Ganti Kelas</span>
                    </a>

                    @if($activeClass)
                        <a href="{{ route('admin.materi-pembelajaran') }}" wire:navigate class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-500 text-white font-semibold text-xs rounded-xl shadow-lg shadow-indigo-600/30 transition-all flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            <span>Kelola Materi</span>
                        </a>
                    @endif
                </div>
            </div>
        </div>

        @if(!$activeClass)
            <div class="bg-white p-8 rounded-3xl border border-slate-200/80 shadow-sm text-center space-y-4">
                <div class="w-12 h-12 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center mx-auto border border-amber-100">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 1 1-18 0 9 9 0 0 1 18 0zm-9 3.75h.008v.008H12v-.008z"/></svg>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900">Kelas Aktif Belum Ditentukan</h3>
                    <p class="text-xs text-slate-500 max-w-sm mx-auto mt-1">Pilih kelas terlebih dahulu untuk menampilkan data rekapitulasi pembelajaran.</p>
                </div>
                <a href="{{ route('admin.select-class') }}" wire:navigate class="inline-flex items-center gap-2 px-5 py-2.5 bg-indigo-600 text-white font-semibold text-xs rounded-xl hover:bg-indigo-700 transition shadow-md shadow-indigo-600/20">
                    Pilih Kelas Aktif
                </a>
            </div>
        @else

            <livewire:admin.components.qrscandashboard />

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
                
                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:border-slate-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Mahasiswa</span>
                        <div class="w-9 h-9 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 002.625.372 9.337 9.337 0 004.121-.952 4.125 4.125 0 00-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 018.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0111.964-3.07M12 6.375a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zm8.25 2.25a2.625 2.625 0 11-5.25 0 2.625 2.625 0 015.25 0z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-2xl font-extrabold text-slate-900">{{ number_format($totalStudents) }}</div>
                        <p class="text-[11px] text-slate-500 mt-0.5">Peserta terdaftar di kelas</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:border-slate-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Rata-Rata Progress</span>
                        <div class="w-9 h-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 13.125C3 12.504 3.504 12 4.125 12h2.25c.621 0 1.125.504 1.125 1.125v6.75C7.5 20.496 6.996 21 6.375 21h-2.25A1.125 1.125 0 0 1 3 19.875v-6.75ZM9.75 8.625c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125v11.25c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V8.625ZM16.5 4.125c0-.621.504-1.125 1.125-1.125h2.25C20.496 3 21 3.504 21 4.125v15.75c0 .621-.504 1.125-1.125 1.125h-2.25a1.125 1.125 0 0 1-1.125-1.125V4.125Z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-2xl font-extrabold text-slate-900">{{ $avgProgress }}%</div>
                        <div class="w-full bg-slate-100 rounded-full h-1.5 mt-2 overflow-hidden">
                            <div class="bg-emerald-500 h-1.5 rounded-full transition-all duration-500" style="width: {{ $avgProgress }}%"></div>
                        </div>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:border-slate-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Modul Pembelajaran</span>
                        <div class="w-9 h-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.042A8.967 8.967 0 006 3.75c-1.052 0-2.062.18-3 .512v14.25A8.987 8.987 0 016 18c2.305 0 4.408.867 6 2.292m0-14.25a8.966 8.966 0 016-2.292c1.052 0 2.062.18 3 .512v14.25A8.987 8.987 0 0018 18c-2.305 0-4.408.867-6 2.292m0-14.25v14.25"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-2xl font-extrabold text-slate-900">{{ $totalItems }} <span class="text-xs font-normal text-slate-500">Item</span></div>
                        <p class="text-[11px] text-slate-500 mt-0.5">{{ $totalMaterials }} Materi &bull; {{ $totalQuizzes }} Kuis</p>
                    </div>
                </div>

                <div class="bg-white p-5 rounded-3xl border border-slate-200/80 shadow-sm hover:border-slate-300 transition">
                    <div class="flex items-center justify-between">
                        <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Lulus 100% Modul</span>
                        <div class="w-9 h-9 rounded-xl bg-violet-50 text-violet-600 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                        </div>
                    </div>
                    <div class="mt-3">
                        <div class="text-2xl font-extrabold text-slate-900">{{ $passed100Count }} <span class="text-xs font-normal text-slate-500">Mahasiswa</span></div>
                        <p class="text-[11px] text-slate-500 mt-0.5">Telah menuntaskan seluruh materi</p>
                    </div>
                </div>

            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                
                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                            <h3 class="text-sm font-bold text-slate-900">Top Mahasiswa</h3>
                        </div>
                        <a href="{{ route('admin.daftar-mahasiswa') }}" wire:navigate class="text-xs font-semibold text-indigo-600 hover:text-indigo-700 transition">Lihat Detail →</a>
                    </div>

                    <div class="space-y-3">
                        @forelse($topStudents as $mhs)
                            @php
                                $done = $mhs->materialProgresses->count();
                                $pct = $totalItems > 0 ? round(($done / $totalItems) * 100) : 0;
                            @endphp
                            <div class="flex items-center justify-between p-3.5 rounded-2xl bg-slate-50/70 border border-slate-100 hover:border-slate-200 transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-indigo-100/80 text-indigo-700 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($mhs->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ $mhs->name }}</p>
                                        <p class="text-[11px] font-mono text-slate-400 truncate">{{ $mhs->nim ?: $mhs->email }}</p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-block text-xs font-extrabold text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-md border border-emerald-200/60">{{ $pct }}%</span>
                                    <p class="text-[10px] text-slate-400 mt-1">{{ $done }}/{{ $totalItems }} Selesai</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic text-center py-6">Belum ada aktivitas mahasiswa.</p>
                        @endforelse
                    </div>
                </div>

                <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 space-y-4">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <div class="flex items-center gap-2">
                            <span class="w-2.5 h-2.5 rounded-full bg-rose-500"></span>
                            <h3 class="text-sm font-bold text-slate-900">Perlu Perhatian (&lt; 40%)</h3>
                        </div>
                        <span class="text-xs font-semibold text-rose-600 bg-rose-50 px-2.5 py-0.5 rounded-full border border-rose-100">{{ $needsAttentionCount }} Mahasiswa</span>
                    </div>

                    <div class="space-y-3">
                        @forelse($attentionStudents as $mhs)
                            @php
                                $done = $mhs->materialProgresses->count();
                                $pct = $totalItems > 0 ? round(($done / $totalItems) * 100) : 0;
                            @endphp
                            <div class="flex items-center justify-between p-3.5 rounded-2xl bg-rose-50/30 border border-rose-100/80 hover:border-rose-200 transition">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-xl bg-rose-100/80 text-rose-700 font-bold text-xs flex items-center justify-center shrink-0">
                                        {{ strtoupper(substr($mhs->name, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-xs font-bold text-slate-900 truncate">{{ $mhs->name }}</p>
                                        <p class="text-[11px] font-mono text-rose-600/80 truncate">{{ $mhs->nim ?: $mhs->email }}</p>
                                    </div>
                                </div>
                                <div class="text-right shrink-0">
                                    <span class="inline-block text-xs font-extrabold text-rose-700 bg-rose-50 px-2.5 py-0.5 rounded-md border border-rose-200/60">{{ $pct }}%</span>
                                    <p class="text-[10px] text-slate-400 mt-1">{{ $done }}/{{ $totalItems }} Selesai</p>
                                </div>
                            </div>
                        @empty
                            <p class="text-xs text-slate-400 italic text-center py-6">Seluruh mahasiswa memiliki progress belajar yang baik ✨</p>
                        @endforelse
                    </div>
                </div>

            </div>

        @endif

    </div>
</div>