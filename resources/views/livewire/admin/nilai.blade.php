<div x-data="{ isGlobalLoading: false }" 
     x-init="
        const setupHooks = () => {
            if (window.Livewire) {
                Livewire.hook('commit', ({ commit, respond, succeed, fail }) => {
                    const calls = commit.calls || [];
                    const isPolling = calls.some(call => call.method === '$refresh');

                    if (!isPolling) {
                        isGlobalLoading = true;
                    }

                    respond(() => isGlobalLoading = false);
                    succeed(() => isGlobalLoading = false);
                    fail(() => isGlobalLoading = false);
                });
            }
        };

        if (window.Livewire) {
            setupHooks();
        } else {
            document.addEventListener('livewire:initialized', setupHooks, { once: true });
        }

        document.addEventListener('livewire:navigating', () => isGlobalLoading = true);
        document.addEventListener('livewire:navigated', () => isGlobalLoading = false);
     "
     class="p-6 sm:p-8 space-y-6 max-w-7xl mx-auto font-sans">

    <style>
        @keyframes smooth-hg-flip {
            0%, 75% { transform: rotate(0deg); }
            92%, 100% { transform: rotate(180deg); }
        }
        @keyframes smooth-sand-drain {
            0% { clip-path: inset(0% 0% 0% 0%); }
            72%, 100% { clip-path: inset(100% 0% 0% 0%); }
        }
        @keyframes smooth-sand-fill {
            0% { clip-path: inset(100% 0% 0% 0%); }
            72%, 100% { clip-path: inset(0% 0% 0% 0%); }
        }
        @keyframes smooth-stream {
            0% { opacity: 0; transform: scaleY(0); }
            8%, 70% { opacity: 1; transform: scaleY(1); }
            75%, 100% { opacity: 0; transform: scaleY(0); }
        }

        .animate-hg-flip {
            animation: smooth-hg-flip 2.4s cubic-bezier(0.65, 0, 0.35, 1) infinite;
            transform-origin: center center;
            transform-box: fill-box;
        }
        .animate-sand-top {
            animation: smooth-sand-drain 2.4s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            transform-origin: center bottom;
            transform-box: fill-box;
        }
        .animate-sand-bottom {
            animation: smooth-sand-fill 2.4s cubic-bezier(0.4, 0, 0.2, 1) infinite;
            transform-origin: center bottom;
            transform-box: fill-box;
        }
        .animate-stream {
            animation: smooth-stream 2.4s linear infinite;
            transform-origin: center top;
            transform-box: fill-box;
        }
    </style>

    <template x-teleport="body">
        <div x-show="isGlobalLoading" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 top-0 left-0 w-screen h-screen z-[99999] bg-slate-900/30 backdrop-blur-xs flex items-center justify-center p-4"
             style="display: none;" 
             x-cloak>
            
            <div class="bg-white/95 p-6 sm:p-7 rounded-3xl border border-slate-100 shadow-2xl flex flex-col items-center justify-center gap-3.5 min-w-[200px]">
                <div class="w-12 h-12 flex items-center justify-center">
                    <div class="w-full h-full animate-hg-flip flex items-center justify-center">
                        <svg class="w-full h-full" viewBox="0 0 24 24" fill="none">
                            <defs>
                                <linearGradient id="simpraSand" x1="0%" y1="0%" x2="100%" y2="100%">
                                    <stop offset="0%" stop-color="#818CF8"/>
                                    <stop offset="100%" stop-color="#4F46E5"/>
                                </linearGradient>
                            </defs>

                            <path d="M6 3H18M6 21H18" stroke="#4F46E5" stroke-width="2" stroke-linecap="round" />
                            <path d="M6.5 3V6.2C6.5 7.6 7.2 8.9 8.4 9.7L10.6 11.1C11.5 11.7 11.5 12.3 10.6 12.9L8.4 14.3C7.2 15.1 6.5 16.4 6.5 17.8V21" stroke="#6366F1" stroke-width="1.8" stroke-linecap="round" />
                            <path d="M17.5 3V6.2C17.5 7.6 16.8 8.9 15.6 9.7L13.4 11.1C12.5 11.7 12.5 12.3 13.4 12.9L15.6 14.3C16.8 15.1 17.5 16.4 17.5 17.8V21" stroke="#6366F1" stroke-width="1.8" stroke-linecap="round" />

                            <path class="animate-sand-top" d="M7.5 4H16.5V6C16.5 7.1 15.9 8.1 15 8.7L12.5 10.3C12.2 10.5 11.8 10.5 11.5 10.3L9 8.7C8.1 8.1 7.5 7.1 7.5 6V4Z" fill="url(#simpraSand)" />
                            <line class="animate-stream" x1="12" y1="10.5" x2="12" y2="17.5" stroke="#6366F1" stroke-width="1.8" stroke-linecap="round" stroke-dasharray="2 2" />
                            <path class="animate-sand-bottom" d="M11.5 13.7L9 15.3C8.1 15.9 7.5 16.9 7.5 18V20H16.5V18C16.5 16.9 15.9 15.9 15 15.3L12.5 13.7C12.2 13.5 11.8 13.5 11.5 13.7Z" fill="url(#simpraSand)" />
                        </svg>
                    </div>
                </div>

                <div class="text-center space-y-0.5">
                    <span class="text-xs font-bold text-slate-800 tracking-wide block">Memuat data...</span>
                    <span class="text-[10px] font-semibold text-slate-400 block">Mohon tunggu sebentar</span>
                </div>
            </div>
        </div>
    </template>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs">
        <div>
            <h1 class="text-xl font-extrabold text-[#1E1B4B] tracking-tight">Rekapitulasi Nilai & Evaluasi</h1>
            <p class="text-xs text-slate-500 mt-1">Pantau hasil kuis, statistik pengerjaan, dan analisis jawaban pengguna secara real-time.</p>
        </div>

        @if($activeTab !== 'overview')
            <button type="button" 
                    wire:click="backToOverview" 
                    class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-2xl transition cursor-pointer flex items-center justify-center gap-2 shrink-0">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                <span>Kembali ke Ringkasan</span>
            </button>
        @endif
    </div>

    @if($activeTab === 'overview')
        <livewire:admin.components.nilai.overview />
        <livewire:admin.components.nilai.daftar-quiz />
    @elseif($activeTab === 'quiz-detail' && $selectedQuizId)
        <livewire:admin.components.nilai.detail-quiz :quiz-id="$selectedQuizId" />
    @elseif($activeTab === 'jawaban-detail' && $selectedAttemptId)
        <livewire:admin.components.nilai.detail-jawaban :attempt-id="$selectedAttemptId" />
    @endif
</div>