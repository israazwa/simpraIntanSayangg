<div class="min-h-screen bg-[#FAF9FC] py-8 px-4 sm:px-6 lg:px-10 font-sans text-slate-800 antialiased">
    <div class="max-w-7xl mx-auto space-y-6">
        
        @php
            $activeClass = \App\Models\Classes::find(session('active_class_id'));
        @endphp

        <!-- HEADER HALAMAN -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white rounded-3xl p-6 border border-slate-100 shadow-sm">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[11px] font-bold bg-violet-50 text-violet-700 border border-violet-100/80 mb-2">
                    Kelas: {{ $activeClass ? $activeClass->name . ' (' . $activeClass->class_code . ')' : 'Belum Memilih Kelas' }}
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Daftar Mahasiswa Kelas</h1>
                <p class="text-xs sm:text-sm text-slate-500">Menampilkan seluruh mahasiswa dan progress belajarnya pada kelas pembelajaran aktif.</p>
            </div>

            @if($activeClass)
                <div class="flex items-center gap-2">
                    <!-- TOMBOL EXPORT DENGAN EVENT DISPATCH -->
                    <button type="button" 
                            x-data
                            x-on:click="$dispatch('openExportModal')"
                            class="px-4 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        Unduh Laporan
                    </button>

                    <!-- TOMBOL TAMBAH MAHASISWA -->
                    <button type="button" 
                            x-data
                            x-on:click="$dispatch('openMahasiswaModal')"
                            class="px-4 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                        </svg>
                        Tambah Mahasiswa
                    </button>
                </div>
            @endif
        </div>

        <!-- SUB-KOMPONEN TABEL -->
        <livewire:admin.daftar-mahasiswa.components.mahasiswa-table />

        <!-- SUB-KOMPONEN MODAL EDIT/TAMBAH -->
        <livewire:admin.daftar-mahasiswa.components.mahasiswa-form-modal />

        <!-- SUB-KOMPONEN MODAL KONFIRMASI HAPUS -->
        <livewire:admin.daftar-mahasiswa.components.delete-confirm-modal />

        <!-- SUB-KOMPONEN MODAL EXPORT LAPORAN -->
        <livewire:admin.daftar-mahasiswa.components.export-mahasiswa-modal />

    </div>
</div>