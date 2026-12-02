<div class="min-h-screen bg-[#FAF9FC] py-8 px-4 sm:px-6 lg:px-10 font-sans text-slate-800 antialiased">
    <div class="max-w-7xl mx-auto space-y-8">
        
        <div class="relative overflow-hidden bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-[0_4px_25px_-5px_rgba(0,0,0,0.03)] flex flex-col md:flex-row md:items-center justify-between gap-6">
            <div class="space-y-2 z-10">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-md text-[11px] font-bold bg-violet-50 text-violet-700 border border-violet-100/80">
                    Manajemen Materi
                </span>
                <h1 class="text-2xl sm:text-3xl font-black text-slate-900 tracking-tight">Materi & Alur Pembelajaran</h1>
                <p class="text-xs sm:text-sm text-slate-500 max-w-xl">Atur berkas PDF, Kuis, Pre-Test, dan Post-Test serta urutkan tampilan alur belajarnya untuk siswa.</p>
            </div>
        </div>

        @if(!$activeClassId)
            <div class="bg-amber-50 border border-amber-200 p-8 rounded-3xl text-center space-y-3">
                <p class="text-sm font-bold text-amber-800">Anda belum memilih kelas aktif!</p>
                <a href="{{ route('admin.select-class') }}" wire:navigate class="inline-block px-5 py-2.5 bg-amber-600 text-white font-bold text-xs rounded-xl hover:bg-amber-700 transition">Pilih Kelas Sekarang</a>
            </div>
        @else
            <livewire:admin.components.materi.material-layout-manager />
            <livewire:admin.components.materi.question-bank-modal />

            <livewire:admin.components.materi.material-form-modal />

            <livewire:admin.components.materi.quiz-form-modal />

            <!-- KOMPONEN FAB MELAYANG -->
            <livewire:admin.components.fab-menu :activeClassId="$activeClassId" />
        @endif

    </div>
</div>