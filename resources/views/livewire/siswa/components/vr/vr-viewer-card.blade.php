<div style="border-color: #E2E8F0;"
     x-data="{
        isFullscreen: false,
        isLaunching: false,
        triggerLaunch() {
            if (this.isLaunching) return;
            this.isLaunching = true;
            this.$wire.launchVr();
        },
        toggleFullscreen() {
            const container = this.$refs.vrStage;
            if (!document.fullscreenElement) {
                container?.requestFullscreen?.().catch(() => {});
            } else {
                document.exitFullscreen?.();
            }
        }
     }"
     @fullscreenchange.window="isFullscreen = !!document.fullscreenElement"
     @vr-launched.window="isLaunching = false"
     class="bg-white rounded-3xl border p-6 sm:p-7 shadow-xs flex flex-col justify-between h-full">

    <!-- Header Judul Modul -->
    <div class="mb-5">
        <h1 style="color: #1E1B4B;" class="text-xl sm:text-2xl font-extrabold tracking-tight">
             {{ $step['title'] ?? 'Anatomi Plasenta & Uterus' }}
        </h1>
        <p class="text-xs sm:text-sm text-slate-500 mt-1.5 max-w-xl leading-relaxed">
            {{ $step['description'] ?? 'Jelajahi struktur anatomi, lokasi plasenta, dan alur penanganan sebelum masuk ke latihan simulator fisik.' }}
        </p>
    </div>

    <div x-ref="vrStage"
         style="background-color: #EAE2FF; min-height: 330px;"
         class="relative w-full flex-1 rounded-2xl overflow-hidden flex items-center justify-center transition-all">

        <div class="absolute top-3.5 right-3.5 z-20 flex items-center gap-2">
            @if($isStarted)
                <button type="button"
                        @click="toggleFullscreen()"
                        title="Layar Penuh VR"
                        class="px-3 py-1 rounded-full bg-white/90 hover:bg-white active:scale-95 text-slate-700 text-[11px] font-bold shadow-xs transition-all duration-150 cursor-pointer flex items-center gap-1">
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/>
                    </svg>
                    <span x-text="isFullscreen ? 'Keluar Fullscreen' : 'Fullscreen'"></span>
                </button>
            @endif

            <span style="background-color: #3B5BDB;"
                  class="px-3.5 py-1 rounded-full text-white text-[11px] font-extrabold tracking-wide shadow-xs">
                3D VR
            </span>
        </div>

        @if($isStarted)
            <div x-data="{ loaded: false }" class="relative w-full h-full min-h-[330px]">
                <div x-show="!loaded"
                     style="background-color: #EAE2FF;"
                     class="absolute inset-0 z-10 flex flex-col items-center justify-center gap-2.5 text-center p-4">
                    <div style="border-color: #3B5BDB; border-top-color: transparent;"
                         class="w-8 h-8 rounded-full border-3 animate-spin"></div>
                    <span style="color: #5B21B6;" class="text-xs font-bold">Memuat Lingkungan 3D VR...</span>
                </div>

                <iframe src="{{ $vrUrl }}"
                        @load="loaded = true"
                        title="SIMPRA 3D VR Viewer"
                        allow="xr-spatial-tracking; fullscreen; accelerometer; gyroscope; magnetometer; vr"
                        allowfullscreen
                        loading="eager"
                        style="border: 0; width: 100%; height: 100%; min-height: 330px;"
                        class="block w-full h-full"></iframe>
            </div>
        @else
            <div @click="triggerLaunch()"
                 :class="isLaunching ? 'scale-95 opacity-80' : 'hover:scale-[1.01] active:scale-95'"
                 class="w-full h-full flex flex-col items-center justify-center gap-2.5 p-6 text-center cursor-pointer group select-none transition-all duration-200">
                <div class="w-12 h-12 rounded-2xl flex items-center justify-center transition-transform duration-200 group-hover:scale-110">
                    <svg :class="isLaunching ? 'animate-pulse' : ''"
                         style="color: #B4A2F8;"
                         class="w-10 h-10"
                         viewBox="0 0 24 24"
                         fill="none"
                         stroke="currentColor"
                         stroke-width="1.8"
                         stroke-linecap="round"
                         stroke-linejoin="round">
                        <rect x="2" y="7" width="20" height="10" rx="3" />
                        <circle cx="8" cy="12" r="1.5" />
                        <circle cx="16" cy="12" r="1.5" />
                        <path d="M10 17c.6-1 1.3-1.5 2-1.5s1.4.5 2 1.5" />
                    </svg>
                </div>
                <span style="color: #9F8CEB;"
                      class="text-xs sm:text-sm font-bold tracking-wide"
                      x-text="isLaunching ? 'Menyiapkan Ruang VR...' : 'Area Tampilan VR'">
                </span>
            </div>
        @endif
    </div>

    <div class="mt-5 flex flex-wrap items-center gap-3">
        <button type="button"
                @click="triggerLaunch()"
                :disabled="isLaunching"
                :class="isLaunching ? 'ring-4 ring-indigo-300/60 scale-95 opacity-90' : 'hover:opacity-95 hover:-translate-y-0.5 active:scale-95'"
                style="background-color: #3B5BDB;"
                class="inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-xl text-white text-xs sm:text-sm font-bold transition-all duration-200 cursor-pointer shadow-xs disabled:cursor-wait">

            <!-- Spinner animasi saat tombol diklik -->
            <svg x-show="isLaunching"
                 x-cloak
                 class="w-4 h-4 animate-spin text-white shrink-0"
                 fill="none"
                 viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>

            <span x-text="isLaunching ? 'Memuat VR...' : ({{ $isStarted ? 'true' : 'false' }} ? 'Muat Ulang VR' : 'Mulai di VR')">
                {{ $isStarted ? 'Muat Ulang VR' : 'Mulai di VR' }}
            </span>
        </button>

        @if(!empty($step['materi_url']))
            <a href="{{ $step['materi_url'] }}"
               wire:navigate
               style="border-color: #CBD5E1; color: #334155;"
               class="px-5 py-2.5 rounded-xl bg-white border text-xs sm:text-sm font-bold hover:bg-slate-50 active:scale-95 transition-all duration-150">
                Lihat Materi
            </a>
        @endif

        @if($isStarted)
            <a href="{{ $vrUrl }}"
               target="_blank"
               rel="noopener noreferrer"
               class="ml-auto text-xs font-bold text-indigo-600 hover:underline flex items-center gap-1">
                <span>Buka Tab Penuh</span>
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                </svg>
            </a>
        @endif
    </div>
</div>