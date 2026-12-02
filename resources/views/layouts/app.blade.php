<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? 'SIMPRA - Portal Mahasiswa' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles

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
</head>
<body class="bg-[#F8FAFC] font-sans antialiased overflow-hidden h-full">
    
    <div x-data="{ 
            sidebarOpen: window.innerWidth >= 1024,
            isGlobalLoading: false 
         }" 
         x-init="
            window.addEventListener('resize', () => { if (window.innerWidth < 1024) sidebarOpen = false; });

            const setupHooks = () => {
                if (window.Livewire) {
                    Livewire.hook('commit', ({ component, commit, respond, succeed, fail }) => {
                        const calls = commit.calls || [];
                        const isPolling = calls.some(call => call.method === 'calculateCooldown' || call.method === '$refresh');
                        
                        const componentName = component?.name || '';
                        const isAiComponent = componentName === 'siswa.ai-bubble' || componentName.startsWith('siswa.components.ai.');

                        if (!isPolling && !isAiComponent) {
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
         class="h-screen w-full pb-28 lg:pb-8 flex overflow-hidden relative">

        <div x-show="isGlobalLoading" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             class="fixed inset-0 z-[99999] bg-slate-900/30 backdrop-blur-xs flex items-center justify-center p-4"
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
        
        <livewire:siswa.components.aside />

        <div x-show="sidebarOpen" 
             x-transition:enter="transition ease-out duration-200"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition ease-in duration-150"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="sidebarOpen = false" 
             class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs z-40 lg:hidden" 
             x-cloak>
        </div>

        <div class="flex-1 h-screen w-full flex flex-col min-w-0 overflow-hidden transition-all duration-300 ease-in-out">
            
            @include('livewire.siswa.components.header', [
                'title' => $title ?? 'Dashboard Mahasiswa',
                'description' => $description ?? 'Ringkasan progres belajar, rekomendasi latihan, dan status simulator.'
            ])

            <main class="flex-1 overflow-y-auto p-4 sm:p-6 lg:p-8 space-y-6 pb-20 lg:pb-8">
                {{ $slot }}
                <div class="px-4 sm:px-6 lg:px-8">
                    @include('livewire.layout.footer')
                </div>
            </main>
        </div>
        
    </div>

    @livewireScripts
</body>
</html>