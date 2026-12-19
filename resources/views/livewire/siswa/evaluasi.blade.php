<div class="sm:p-8 space-y-6 max-w-7xl mx-auto font-sans relative">
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-4">
            <livewire:siswa.components.evaluasi-skor-akhir />
        </div>
        <div class="lg:col-span-8">
            <livewire:siswa.components.evaluasi-umpan-balik />
        </div>
    </div>

    <!-- Grid Baris Tengah: Trend Performa & Kekuatan/Perbaikan -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
        <div class="lg:col-span-7">
            <livewire:siswa.components.evaluasi-trend-performa />
        </div>
        <div class="lg:col-span-5">
            <livewire:siswa.components.evaluasi-kekuatan-perbaikan />
        </div>
    </div>

    <!-- Baris Bawah: Rekomendasi Latihan Berikutnya -->
    {{-- <div>
        <livewire:siswa.components.evaluasi-rekomendasi />
    </div> --}}
</div>