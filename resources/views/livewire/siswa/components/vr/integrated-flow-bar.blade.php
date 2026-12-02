<div style="border-color: #E2E8F0;"
     class="bg-white rounded-3xl border p-6 sm:p-7 shadow-xs">

    <h2 style="color: #1E1B4B;" class="text-base sm:text-lg font-extrabold tracking-tight mb-5">
        Alur Pembelajaran Terintegrasi
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 items-center">
        @foreach($flows as $index => $flow)
            <div wire:key="flow-item-{{ $flow['code'] }}" class="flex items-center justify-between gap-3">
                <div class="flex items-center gap-3.5 min-w-0">
                    <!-- Lingkaran Kode Tahap (01 - 04) -->
                    <div style="border: 2px solid {{ $flow['color'] }}; color: {{ $flow['color'] }};"
                         class="w-11 h-11 rounded-full flex items-center justify-center text-xs font-extrabold shrink-0 bg-white">
                        {{ $flow['code'] }}
                    </div>

                    <!-- Label & Deskripsi Singkat -->
                    <div class="min-w-0">
                        <h3 style="color: #1E1B4B;" class="text-xs sm:text-sm font-extrabold leading-snug">
                            {{ $flow['title'] }}
                        </h3>
                        <p class="text-[11px] text-slate-500 leading-snug mt-0.5">
                            {{ $flow['subtitle'] }}
                        </p>
                    </div>
                </div>

                <!-- Garis Penghubung Horizontal antar Tahap (Desktop) -->
                @if(!$loop->last)
                    <div style="background-color: #8B5CF6;"
                         class="hidden lg:block h-[1.5px] w-10 xl:w-14 shrink-0 opacity-60"></div>
                @endif
            </div>
        @endforeach
    </div>

</div>