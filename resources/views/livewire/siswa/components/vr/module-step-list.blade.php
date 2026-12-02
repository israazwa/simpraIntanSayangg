<div wire:ignore
     style="border-color: #E2E8F0; min-height: 430px; max-height: 520px;"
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
     class="relative bg-white rounded-3xl border shadow-xs overflow-hidden h-full">

    <div x-show="!showDetail"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="-translate-x-full opacity-0"
         x-transition:enter-end="translate-x-0 opacity-100"
         x-transition:leave="transition ease-in duration-300"
         x-transition:leave-start="translate-x-0 opacity-100"
         x-transition:leave-end="-translate-x-full opacity-0"
         style="overflow-y: auto; overflow-x: hidden;"
         class="absolute inset-0 w-full h-full p-5 sm:p-6 flex flex-col bg-white">

        <template x-if="steps.length > 0">
            <div class="my-auto flex flex-col gap-3.5">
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
        </template>

        <template x-if="steps.length === 0">
            <div class="my-auto text-center p-4">
                <p style="color: #1E1B4B;" class="text-xs font-extrabold">Belum Ada Tahapan Eksplorasi</p>
                <p class="text-[11px] text-slate-500 mt-1">Panduan langkah untuk modul ini belum ditambahkan.</p>
            </div>
        </template>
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