<div class="min-h-screen bg-simpra-bg py-8 px-4 sm:px-6 lg:px-8 font-sans text-simpra-navy"
     x-data="{ 
         toast: { show: false, type: 'success', message: '' },
         showToast(type, msg) {
             this.toast.type = type;
             this.toast.message = msg;
             this.toast.show = true;
             setTimeout(() => { this.toast.show = false; }, 4000);
         }
     }"
     x-on:toast-notification.window="showToast($event.detail[0].type, $event.detail[0].message)">

    <!-- TOAST NOTIFICATION -->
    <div x-show="toast.show"
         x-transition
         class="fixed bottom-5 right-5 z-50 flex items-center px-4 py-3 rounded-xl shadow-lg text-white font-semibold text-xs border border-white/20"
         :class="toast.type === 'success' ? 'bg-simpra-success' : 'bg-simpra-danger'"
         x-cloak>
        <span x-text="toast.message"></span>
    </div>

    <div class="max-w-7xl mx-auto space-y-8">

        <!-- HEADER SECTION -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 bg-simpra-card p-6 rounded-2xl border border-simpra-line shadow-xs">
            <div>
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold border bg-simpra-badge text-simpra-purple-dark border-simpra-purple-dark/10">
                    Panel Superadmin
                </span>
                <h1 class="text-2xl font-extrabold text-simpra-navy tracking-tight mt-1">Pusat Kontrol & Analytics SIMPRA</h1>
            </div>

            <!-- PERIODE FILTER & ACTIONS -->
            <div class="flex flex-wrap items-center gap-3">

                <a href="{{ route('superadmin.dashboard.export-users') }}" 
                   class="px-4 py-2.5 bg-white hover:bg-simpra-bg text-simpra-navy border border-simpra-border font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                    Ekspor CSV
                </a>

                <button x-data x-on:click="$dispatch('open-create-user-modal')" class="px-4 py-2.5 bg-simpra-purple hover:bg-simpra-purple-dark text-white font-bold text-xs rounded-xl shadow-xs transition">
                    + Tambah User
                </button>
            </div>
        </div>

<!-- 1. KARTU STATISTIK -->
        <livewire:superadmin.components.stats-overview />

        <!-- 2. GRAFIK ANALYTICS (DIPANGGIL KEMBALI) -->
        <livewire:superadmin.components.analytics-chart />

        <!-- 3. TABEL USER -->
        <livewire:superadmin.components.user-table />

    </div>

    <!-- 4. MODAL CREATION (SUB-COMPONENT) -->
    <livewire:superadmin.components.create-user-modal />

</div>