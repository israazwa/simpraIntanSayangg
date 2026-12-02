<div class="bg-simpra-card p-6 rounded-3xl border border-simpra-line shadow-xs space-y-5">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3 border-b border-simpra-line pb-4">
        <div>
            <span class="text-[10px] font-black uppercase tracking-wider text-indigo-700">Live Preview Tampilan Mahasiswa</span>
            <h2 class="text-base font-extrabold text-simpra-navy">Pratinjau Modul VR & Tahapan Eksplorasi</h2>
        </div>

        <div class="flex items-center gap-2">
            <select wire:model.live="selectedModuleId"
                    class="py-2 px-3.5 bg-white border-2 border-slate-300 rounded-xl text-xs font-extrabold text-slate-900 focus:border-indigo-700 focus:outline-none cursor-pointer">
                @forelse($modules as $m)
                    <option value="{{ $m->id }}">{{ $m->title }} ({{ $m->is_active ? 'Aktif' : 'Draft' }})</option>
                @empty
                    <option value="">Belum ada modul VR</option>
                @endforelse
            </select>
        </div>
    </div>

    @if($activeModule)
        <div wire:key="vr-preview-{{ $activeModule->id }}-{{ md5(json_encode($preparedSteps)) }}"
             x-data="{
                 vrStarted: false,
                 iframeLoading: false,
                 startVr() {
                     this.vrStarted = true;
                     this.iframeLoading = true;
                 },
                 stopVr() {
                     this.vrStarted = false;
                     this.iframeLoading = false;
                 },
                 enterFullscreen() {
                     const el = this.$refs.vrContainer;
                     if (!el) return;
                     if (el.requestFullscreen) {
                         el.requestFullscreen();
                     } else if (el.webkitRequestFullscreen) {
                         el.webkitRequestFullscreen();
                     }
                 }
             }"
             class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">

            <div class="lg:col-span-8 bg-white p-6 rounded-3xl border border-slate-200 shadow-xs flex flex-col justify-between space-y-5">
                <div class="space-y-1.5">
                    <h3 style="color: #1E1B4B;" class="text-lg sm:text-xl font-black">
                        {{ $activeModule->title }}
                    </h3>
                    <p class="text-xs text-slate-500 leading-relaxed">
                        {{ $activeModule->description ?: 'Jelajahi struktur anatomi secara interaktif melalui simulasi WebVR sebelum masuk ke latihan.' }}
                    </p>
                </div>

                <div x-ref="vrContainer"
                     style="background-color: #EDE9FE; height: 400px;"
                     class="relative w-full rounded-2xl overflow-hidden border border-violet-200/80">

                    <div x-show="!vrStarted"
                         class="w-full h-full p-6 flex flex-col items-center justify-center text-center relative">
                        <span style="background-color: #2563EB; color: #ffffff; position: absolute; top: 16px; right: 16px;"
                              class="px-3 py-1 rounded-full text-[11px] font-extrabold tracking-wide shadow-xs">
                            3D VR
                        </span>

                        <div class="flex flex-col items-center gap-2.5">
                            <svg style="color: #8B5CF6;" class="w-11 h-11" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h14a2 2 0 012 2v6a2 2 0 01-2 2h-4.382a1 1 0 01-.894-.553l-1.448-2.894a.309.309 0 00-.552 0l-1.448 2.894A1 1 0 019.382 17H5a2 2 0 01-2-2V9z"/>
                                <circle cx="8" cy="12" r="1.5"/>
                                <circle cx="16" cy="12" r="1.5"/>
                            </svg>
                            <span style="color: #7C3AED;" class="text-xs font-extrabold">Area Tampilan VR</span>
                            <span class="text-[10px] font-mono text-violet-700/80 break-all max-w-md">{{ $activeModule->vr_url }}</span>
                        </div>
                    </div>

                    <div x-show="vrStarted"
                         x-cloak
                         class="relative w-full h-full bg-slate-950">
                        <div x-show="iframeLoading"
                             style="position: absolute; inset: 0; z-index: 20;"
                             class="flex flex-col items-center justify-center gap-2.5 bg-slate-900/95 text-white">
                            <svg class="w-7 h-7 animate-spin text-violet-400" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span class="text-xs font-bold tracking-wide text-violet-200">Memuat Simulasi WebVR...</span>
                        </div>

                        <template x-if="vrStarted">
                            <iframe src="{{ $activeModule->vr_url }}"
                                    x-on:load="iframeLoading = false"
                                    allow="xr-spatial-tracking; gyroscope; accelerometer; fullscreen"
                                    allowfullscreen
                                    style="width: 100%; height: 100%; display: block; border: 0;"></iframe>
                        </template>

                        <div style="position: absolute; top: 12px; right: 12px; z-index: 30;"
                             class="flex items-center gap-1.5">
                            <button type="button"
                                    @click="enterFullscreen()"
                                    title="Layar Penuh"
                                    style="background-color: rgba(15, 23, 42, 0.88); color: #ffffff;"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold border border-white/25 hover:bg-slate-800 shadow-md transition active:scale-95 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M4 8V4h4M20 8V4h-4M4 16v4h4M20 16v4h-4"/>
                                </svg>
                                <span>Fullscreen</span>
                            </button>

                            <button type="button"
                                    @click="stopVr()"
                                    title="Tutup Simulasi VR"
                                    style="background-color: #e11d48; color: #ffffff;"
                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-lg text-[11px] font-bold border border-rose-800 hover:opacity-95 shadow-md transition active:scale-95 cursor-pointer">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                                </svg>
                                <span>Tutup VR</span>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-1">
                    <button type="button"
                            x-show="!vrStarted"
                            @click="startVr()"
                            style="background-color: #2563EB; color: #ffffff;"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold hover:opacity-95 shadow-xs transition active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 5.653c0-.856.917-1.398 1.667-.986l11.54 6.348a1.125 1.125 0 010 1.971l-11.54 6.347a1.125 1.125 0 01-1.667-.985V5.653z"/>
                        </svg>
                        <span>Mulai di VR</span>
                    </button>

                    <button type="button"
                            x-show="vrStarted"
                            x-cloak
                            @click="stopVr()"
                            style="background-color: #334155; color: #ffffff;"
                            class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl text-xs font-extrabold hover:opacity-95 shadow-xs transition active:scale-95 cursor-pointer">
                        <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M5.25 7.5A2.25 2.25 0 017.5 5.25h9a2.25 2.25 0 012.25 2.25v9a2.25 2.25 0 01-2.25 2.25h-9a2.25 2.25 0 01-2.25-2.25v-9z"/>
                        </svg>
                        <span>Hentikan Simulasi</span>
                    </button>

                    @if($activeModule->materi_url)
                        <a href="{{ $activeModule->materi_url }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           x-data="{ openingMateri: false }"
                           @click="openingMateri = true; setTimeout(() => openingMateri = false, 600)"
                           style="border-color: #CBD5E1; color: #1E1B4B; background-color: #ffffff;"
                           class="inline-flex items-center gap-2 px-5 py-2.5 rounded-xl border text-xs font-extrabold hover:bg-slate-50 transition active:scale-95 cursor-pointer">
                            <svg x-show="openingMateri" x-cloak class="w-3.5 h-3.5 animate-spin text-indigo-700" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span x-text="openingMateri ? 'Membuka...' : 'Lihat Materi'"></span>
                        </a>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-4">
                @if(count($preparedSteps) > 0)
                    <div wire:ignore
                         style="border-color: #E2E8F0; min-height: 480px; height: 100%;"
                         x-data="{
                            steps: @js($preparedSteps),
                            activeStep: {{ $preparedSteps[0]['number'] ?? 1 }},
                            showDetail: false,

                            get currentStep() {
                                return this.steps.find(s => s.number === this.activeStep) || this.steps[0] || {};
                            },

                            openStep(num) {
                                this.activeStep = num;
                                this.showDetail = true;

                                this.$nextTick(() => {
                                    if (this.$refs.scrollArea) {
                                        this.$refs.scrollArea.scrollTop = 0;
                                    }
                                });
                            },

                            goBack() {
                                this.showDetail = false;
                            }
                         }"
                         class="relative bg-white rounded-3xl border shadow-xs overflow-hidden">

                        <div x-show="!showDetail"
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="-translate-x-full opacity-0"
                             x-transition:enter-end="translate-x-0 opacity-100"
                             x-transition:leave="transition ease-in duration-300"
                             x-transition:leave-start="translate-x-0 opacity-100"
                             x-transition:leave-end="-translate-x-full opacity-0"
                             style="overflow-y: auto; overflow-x: hidden;"
                             class="absolute inset-0 w-full h-full p-5 sm:p-6 flex flex-col bg-white">

                            <div class="my-auto flex flex-col gap-3">
                                <template x-for="item in steps" :key="item.number">
                                    <button type="button"
                                            @click="openStep(item.number)"
                                            :style="item.number === activeStep
                                                ? 'border: 1.5px solid #8B5CF6; background-color: #FAF7FF;'
                                                : 'border: 1px solid #E2E8F0; background-color: #FFFFFF;'"
                                            class="group w-full text-left px-4 py-3.5 rounded-2xl flex items-center gap-3.5 hover:border-violet-400 transition-colors cursor-pointer shrink-0">

                                        <div style="background-color: #EDE9FE; color: #7C3AED;"
                                             class="w-8 h-8 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0"
                                             x-text="item.number">
                                        </div>

                                        <div class="min-w-0 flex-1">
                                            <p style="color: #1E1B4B;"
                                               class="text-xs sm:text-sm font-extrabold truncate"
                                               x-text="item.title"></p>
                                            <span style="color: #8B5CF6;" class="text-[11px] font-bold block mt-0.5">
                                                Baca
                                            </span>
                                        </div>

                                        <svg class="w-4 h-4 text-slate-400 group-hover:text-violet-600 group-hover:translate-x-0.5 transition-all shrink-0"
                                             fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                        </svg>
                                    </button>
                                </template>
                            </div>
                        </div>

                        <div x-show="showDetail"
                             x-cloak
                             x-transition:enter="transition ease-out duration-300"
                             x-transition:enter-start="translate-x-full opacity-0"
                             x-transition:enter-end="translate-x-0 opacity-100"
                             x-transition:leave="transition ease-in duration-300"
                             x-transition:leave-start="translate-x-0 opacity-100"
                             x-transition:leave-end="translate-x-full opacity-0"
                             class="absolute inset-0 w-full h-full bg-white flex flex-col">

                            <div style="border-bottom: 1px solid #E2E8F0; background-color: #FAF7FF;"
                                 class="px-5 py-3.5 flex items-center gap-3 shrink-0">
                                <button type="button"
                                        @click="goBack()"
                                        title="Kembali ke daftar"
                                        style="border-color: #D9E2F2; color: #1E1B4B;"
                                        class="w-8 h-8 rounded-xl bg-white border hover:bg-violet-50 hover:text-violet-700 flex items-center justify-center transition cursor-pointer shrink-0 shadow-2xs">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                                    </svg>
                                </button>

                                <div class="min-w-0 flex-1">
                                    <span style="color: #8B5CF6;" class="text-[10px] font-extrabold uppercase tracking-wider block">
                                        Tahap <span x-text="currentStep.number"></span> dari <span x-text="steps.length"></span>
                                    </span>
                                    <h3 style="color: #1E1B4B;"
                                        class="text-xs sm:text-sm font-extrabold truncate"
                                        x-text="currentStep.title"></h3>
                                </div>
                            </div>

                            <div x-ref="scrollArea"
                                 style="flex: 1 1 0%; min-height: 0; overflow-y: auto; overflow-x: hidden;"
                                 class="p-5 text-xs leading-relaxed text-slate-600 vr-markdown-body"
                                 x-html="currentStep.rendered_html">
                            </div>

                            <div style="border-top: 1px solid #E2E8F0;"
                                 class="px-5 py-3 bg-slate-50/70 flex items-center justify-between shrink-0">
                                <button type="button"
                                        @click="goBack()"
                                        class="text-[11px] font-bold text-slate-500 hover:text-slate-800 transition cursor-pointer">
                                    &larr; Kembali
                                </button>

                                <template x-if="activeStep < steps.length">
                                    <button type="button"
                                            @click="openStep(activeStep + 1)"
                                            style="background-color: #3B5BDB;"
                                            class="px-3.5 py-1.5 rounded-xl text-white text-[11px] font-bold hover:opacity-95 transition cursor-pointer">
                                        Berikutnya &rarr;
                                    </button>
                                </template>

                                <template x-if="activeStep >= steps.length">
                                    <button type="button"
                                            @click="goBack()"
                                            style="background-color: #3B5BDB;"
                                            class="px-3.5 py-1.5 rounded-xl text-white text-[11px] font-bold hover:opacity-95 transition cursor-pointer">
                                        Selesai Baca
                                    </button>
                                </template>
                            </div>
                        </div>
                    </div>
                @else
                    <div style="border-color: #E2E8F0; min-height: 480px;"
                         class="bg-white rounded-3xl border p-6 flex flex-col items-center justify-center text-center space-y-3 h-full">
                        <p class="text-xs font-extrabold text-slate-700">Belum ada tahapan eksplorasi untuk modul ini.</p>
                        <button type="button"
                                x-data="{ opening: false }"
                                x-on:click="opening = true; $dispatch('open-vr-step-manager', { moduleId: {{ $activeModule->id }} }); setTimeout(() => opening = false, 350)"
                                :disabled="opening"
                                style="background-color: #4f46e5; color: #ffffff;"
                                class="inline-flex items-center gap-1.5 px-4 py-2 rounded-xl text-xs font-extrabold shadow-xs transition active:scale-95 cursor-pointer disabled:opacity-60">
                            <svg x-show="opening" x-cloak class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span>+ Tambah Steps Sekarang</span>
                        </button>
                    </div>
                @endif
            </div>
        </div>
    @else
        <div class="p-8 rounded-2xl border-2 border-dashed border-slate-300 text-center text-xs font-bold text-slate-500">
            Belum ada modul VR untuk ditampilkan. Silakan klik "Tambah Modul VR" di atas.
        </div>
    @endif

    <style>
        .vr-markdown-body h1,
        .vr-markdown-body h2,
        .vr-markdown-body h3,
        .vr-markdown-body h4 {
            font-weight: 800;
            color: #1E1B4B;
            font-size: 0.85rem;
            margin-top: 0.25rem;
            margin-bottom: 0.5rem;
        }
        .vr-markdown-body p {
            margin-bottom: 0.6rem;
            color: #475569;
        }
        .vr-markdown-body strong,
        .vr-markdown-body b {
            font-weight: 700;
            color: #1E1B4B;
        }
        .vr-markdown-body ul {
            list-style-type: disc;
            padding-left: 1.2rem;
            margin-bottom: 0.65rem;
        }
        .vr-markdown-body ol {
            list-style-type: decimal;
            padding-left: 1.2rem;
            margin-bottom: 0.65rem;
        }
        .vr-markdown-body li {
            margin-bottom: 0.35rem;
            color: #475569;
        }
        .vr-markdown-body li > ul,
        .vr-markdown-body li > ol {
            margin-top: 0.25rem;
            margin-bottom: 0.25rem;
        }
        .vr-markdown-body blockquote {
            border-left: 3px solid #8B5CF6;
            padding-left: 0.7rem;
            color: #475569;
            background-color: #F8F5FF;
            padding-top: 0.35rem;
            padding-bottom: 0.35rem;
            border-radius: 0 0.5rem 0.5rem 0;
            margin-bottom: 0.6rem;
        }
        .vr-markdown-body code {
            background-color: #F3E8FF;
            color: #6D28D9;
            padding: 0.1rem 0.3rem;
            border-radius: 0.3rem;
            font-size: 0.7rem;
        }
    </style>
</div>