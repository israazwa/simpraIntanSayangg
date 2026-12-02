<div>
    <div class="min-h-screen bg-simpra-bg py-8 px-4 sm:px-6 lg:px-8 font-sans text-simpra-navy"
        x-data="{ 
            wizardOpen: false,
            openingWizard: false,
            activeStep: 1,
            toast: { show: false, type: 'success', message: '' },
            showToast(type, msg) {
                this.toast.type = type;
                this.toast.message = msg;
                this.toast.show = true;
                setTimeout(() => { this.toast.show = false; }, 4000);
            },
            openWizard(step = 1) {
                this.openingWizard = true;
                setTimeout(() => {
                    this.activeStep = step;
                    this.wizardOpen = true;
                    this.openingWizard = false;
                }, 120);
            }
        }"
        x-on:toast-notification.window="showToast($event.detail[0].type, $event.detail[0].message)"
        x-on:wizard-go-step.window="activeStep = $event.detail.step"
        x-on:close-wizard-modal.window="wizardOpen = false"
        x-on:keydown.escape.window="if (wizardOpen) wizardOpen = false">

        <!-- Toast Notification -->
        <div x-show="toast.show"
            x-transition:enter="transition ease-out duration-300 transform"
            x-transition:enter-start="opacity-0 translate-y-2 scale-95"
            x-transition:enter-end="opacity-100 translate-y-0 scale-100"
            x-transition:leave="transition ease-in duration-200 transform"
            x-transition:leave-start="opacity-100 translate-y-0 scale-100"
            x-transition:leave-end="opacity-0 translate-y-2 scale-95"
            class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-2xl backdrop-blur-md text-white font-semibold text-xs border border-white/20"
            :class="toast.type === 'success' ? 'bg-emerald-600/90 shadow-emerald-900/20' : 'bg-rose-600/90 shadow-rose-900/20'"
            x-cloak>
            <svg x-show="toast.type === 'success'" class="w-4 h-4 shrink-0 text-emerald-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/></svg>
            <svg x-show="toast.type !== 'success'" class="w-4 h-4 shrink-0 text-rose-200" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            <span x-text="toast.message" class="tracking-wide"></span>
        </div>

        <div class="max-w-7xl mx-auto space-y-8">

            <!-- Header Banner -->
            <div class="relative overflow-hidden bg-simpra-card p-6 md:p-8 rounded-3xl border border-simpra-line shadow-sm">
                <div class="absolute -right-12 -top-12 w-48 h-48 bg-simpra-purple/10 rounded-full blur-3xl pointer-events-none"></div>
                
                <div class="relative flex flex-col md:flex-row md:items-center justify-between gap-6 z-10">
                    <div class="space-y-1.5">
                        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-simpra-purple/10 text-simpra-purple-dark border border-simpra-purple/20">
                            <span class="w-1.5 h-1.5 rounded-full bg-simpra-purple animate-pulse"></span>
                            Manajemen Pengajar
                        </span>
                        <h1 class="text-2xl md:text-3xl font-black text-simpra-navy tracking-tight">Kelola Admin & Dosen</h1>
                        <p class="text-xs font-medium text-simpra-muted max-w-lg leading-relaxed">Pantau daftar dosen per universitas serta alokasi kelas yang diampu secara real-time.</p>
                    </div>

                    <div class="flex flex-wrap items-center gap-3">
                        <button x-on:click="openWizard(1)" 
                                :disabled="openingWizard"
                                type="button"
                                class="inline-flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-simpra-purple to-simpra-purple-dark hover:from-simpra-purple-dark hover:to-indigo-800 disabled:opacity-70 text-white font-extrabold text-xs rounded-xl shadow-md shadow-simpra-purple/20 hover:shadow-lg hover:shadow-simpra-purple/30 transition-all duration-200 active:scale-95 cursor-pointer">
                            <svg x-show="!openingWizard" class="w-4 h-4 text-white/90" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 4v16m8-8H4"/>
                            </svg>
                            <svg x-show="openingWizard" x-cloak class="w-4 h-4 animate-spin text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span x-text="openingWizard ? 'Membuka...' : 'Tambah Univ / Dosen / Kelas'">Tambah Univ / Dosen / Kelas</span>
                        </button>
                    </div>
                </div>
            </div>

            <livewire:superadmin.components.admin-table />

        </div>

        <!-- MODAL ACCORDION TERPADU -->
        <div x-show="wizardOpen" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
            <div class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs" x-on:click="wizardOpen = false"></div>

            <div class="min-h-screen px-4 py-8 flex items-center justify-center">
                <div class="bg-simpra-card w-full max-w-xl p-6 rounded-3xl border border-simpra-line shadow-2xl relative z-10 space-y-5">

                    <!-- Header Modal -->
                    <div class="flex items-start justify-between gap-4 border-b border-simpra-line pb-4">
                        <div>
                            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-simpra-purple/10 text-simpra-purple-dark">
                                Alur Berurutan
                            </span>
                            <h3 class="text-base sm:text-lg font-black text-simpra-navy mt-1">Atur Kampus, Dosen & Kelas</h3>
                            <p class="text-[11px] text-simpra-muted mt-0.5">Pilih data yang sudah ada atau buat baru pada setiap langkah secara berurutan.</p>
                        </div>

                        <button type="button"
                                x-on:click="wizardOpen = false"
                                class="p-1.5 rounded-xl text-simpra-muted hover:text-simpra-navy hover:bg-simpra-bg transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <!-- Accordion Steps -->
                    <div class="space-y-3">

                        <!-- STEP 1: PERGURUAN TINGGI -->
                        <div class="rounded-2xl border transition-all overflow-hidden"
                             :class="activeStep === 1 ? 'border-simpra-purple bg-white shadow-xs' : 'border-simpra-border bg-simpra-bg/60'">
                            <button type="button"
                                    x-on:click="activeStep = 1"
                                    class="w-full px-4 py-3.5 flex items-center justify-between gap-3 text-left cursor-pointer">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded-full text-xs font-black flex items-center justify-center shrink-0"
                                          :class="activeStep === 1 ? 'bg-simpra-purple text-white' : (activeStep > 1 ? 'bg-emerald-500 text-white' : 'bg-white border border-simpra-border text-simpra-navy')">
                                        <template x-if="activeStep > 1">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="M5 13l4 4L19 7"/></svg>
                                        </template>
                                        <template x-if="activeStep <= 1">
                                            <span>1</span>
                                        </template>
                                    </span>
                                    <div class="min-w-0">
                                        <span class="block text-xs font-extrabold text-simpra-navy">Langkah 1: Perguruan Tinggi</span>
                                        <span class="block text-[11px] text-simpra-muted truncate">Pilih kampus terdaftar atau buat kampus baru</span>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-simpra-muted transition-transform duration-200 shrink-0"
                                     :class="activeStep === 1 ? 'rotate-180 text-simpra-purple' : ''"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="activeStep === 1" class="px-4 pb-4 pt-2 border-t border-simpra-line/70">
                                <livewire:superadmin.components.create-univ-modal />
                            </div>
                        </div>

                        <!-- STEP 2: ADMIN / DOSEN -->
                        <div class="rounded-2xl border transition-all overflow-hidden"
                             :class="activeStep === 2 ? 'border-simpra-purple bg-white shadow-xs' : 'border-simpra-border bg-simpra-bg/60'">
                            <button type="button"
                                    x-on:click="activeStep = 2"
                                    class="w-full px-4 py-3.5 flex items-center justify-between gap-3 text-left cursor-pointer">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded-full text-xs font-black flex items-center justify-center shrink-0"
                                          :class="activeStep === 2 ? 'bg-simpra-purple text-white' : (activeStep > 2 ? 'bg-emerald-500 text-white' : 'bg-white border border-simpra-border text-simpra-navy')">
                                        <template x-if="activeStep > 2">
                                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.8" d="M5 13l4 4L19 7"/></svg>
                                        </template>
                                        <template x-if="activeStep <= 2">
                                            <span>2</span>
                                        </template>
                                    </span>
                                    <div class="min-w-0">
                                        <span class="block text-xs font-extrabold text-simpra-navy">Langkah 2: Admin / Dosen Pengampu</span>
                                        <span class="block text-[11px] text-simpra-muted truncate">Pilih dosen terdaftar atau buat akun dosen baru</span>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-simpra-muted transition-transform duration-200 shrink-0"
                                     :class="activeStep === 2 ? 'rotate-180 text-simpra-purple' : ''"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="activeStep === 2" class="px-4 pb-4 pt-2 border-t border-simpra-line/70">
                                <livewire:superadmin.components.create-admin-modal />
                            </div>
                        </div>

                        <!-- STEP 3: KELAS / MATA KULIAH -->
                        <div class="rounded-2xl border transition-all overflow-hidden"
                             :class="activeStep === 3 ? 'border-simpra-purple bg-white shadow-xs' : 'border-simpra-border bg-simpra-bg/60'">
                            <button type="button"
                                    x-on:click="activeStep = 3"
                                    class="w-full px-4 py-3.5 flex items-center justify-between gap-3 text-left cursor-pointer">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-7 h-7 rounded-full text-xs font-black flex items-center justify-center shrink-0"
                                          :class="activeStep === 3 ? 'bg-simpra-purple text-white' : 'bg-white border border-simpra-border text-simpra-navy'">
                                        3
                                    </span>
                                    <div class="min-w-0">
                                        <span class="block text-xs font-extrabold text-simpra-navy">Langkah 3: Kelas / Mata Kuliah</span>
                                        <span class="block text-[11px] text-simpra-muted truncate">Buat kelas baru atau gabungkan dosen ke kelas yang ada</span>
                                    </div>
                                </div>
                                <svg class="w-4 h-4 text-simpra-muted transition-transform duration-200 shrink-0"
                                     :class="activeStep === 3 ? 'rotate-180 text-simpra-purple' : ''"
                                     fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>

                            <div x-show="activeStep === 3" class="px-4 pb-4 pt-2 border-t border-simpra-line/70">
                                <livewire:superadmin.components.create-kelas-modal />
                            </div>
                        </div>

                    </div>

                    <!-- Footer Modal -->
                    <div class="flex items-center justify-between pt-3 border-t border-simpra-line">
                        <span class="text-[11px] font-semibold text-simpra-muted">
                            Langkah <span x-text="activeStep"></span> dari 3
                        </span>
                        <button type="button"
                                x-on:click="wizardOpen = false"
                                class="px-4 py-2 bg-simpra-bg text-xs font-bold text-simpra-navy rounded-xl hover:bg-simpra-line transition cursor-pointer">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>
        <livewire:superadmin.components.class-management-modal />
        <livewire:superadmin.components.confirm-edit-modal />
    </div>
</div>