<div class="grid grid-cols-1 md:grid-cols-4 gap-5">
    <!-- Hero Card -->
    <div class="bg-gradient-to-br from-simpra-navy to-[#2E2868] text-white p-6 rounded-2xl shadow-md border border-simpra-navy relative overflow-hidden">
        <span class="text-xs font-semibold text-simpra-badge tracking-wider uppercase">Total Pengguna</span>
        <div class="mt-4 text-4xl font-extrabold">{{ $summary['total_users'] }}</div>
        <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-simpra-line">
            <span>Pengguna Baru:</span>
            <span class="font-extrabold bg-simpra-purple/40 px-2 py-0.5 rounded-md">+{{ $summary['new_users'] }}</span>
        </div>
    </div>

    <!-- Kelas Card -->
    <div class="bg-simpra-card p-6 rounded-2xl border border-simpra-line shadow-xs">
        <span class="text-xs font-bold text-simpra-muted">Total Kelas</span>
        <h3 class="text-2xl font-extrabold text-simpra-navy mt-4">{{ $summary['total_classes'] }}</h3>
        <p class="text-[11px] text-simpra-muted mt-1">Kelas Aktif</p>
    </div>

    <!-- Kuis Card -->
    <div class="bg-simpra-card p-6 rounded-2xl border border-simpra-line shadow-xs">
        <span class="text-xs font-bold text-simpra-muted">Kuis Aktif</span>
        <h3 class="text-2xl font-extrabold text-simpra-navy mt-4">{{ $summary['active_quizzes'] }}</h3>
        <p class="text-[11px] text-simpra-muted mt-1">Siap Dikerjakan</p>
    </div>

    <!-- System Status -->
    <div class="bg-simpra-card p-6 rounded-2xl border border-simpra-line shadow-xs">
        <span class="text-xs font-bold text-simpra-muted">Status Sistem</span>
        <h3 class="text-2xl font-extrabold text-emerald-600 mt-4">Normal</h3>
        <p class="text-[11px] text-simpra-muted mt-1">Semua Layanan Aktif</p>
    </div>
</div>