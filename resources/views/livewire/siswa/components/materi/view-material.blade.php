<div class="space-y-6 w-full pb-12 font-sans transition-all duration-300">
    
    <!-- HEADER MODUL -->
    <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-xs space-y-1.5 w-full">
        <div class="flex items-center gap-2">
            <span class="px-2.5 py-0.5 rounded-sm text-[10px] font-bold uppercase tracking-wider bg-indigo-50 text-indigo-700 border border-indigo-100">
                Modul Pembelajaran
            </span>
            {{-- @if($material->media_type !== 'none')
                <span class="px-2.5 py-0.5 rounded-md text-[10px] font-bold uppercase tracking-wider bg-slate-100 text-slate-600 border border-slate-200">
                    Media: {{ strtoupper($material->media_type) }}
                </span>
            @endif --}}
        </div>
        <h1 class="text-lg sm:text-xl font-bold text-slate-900 tracking-tight">{{ $material->title }}</h1>
        @if($material->description)
            <p class="text-xs text-slate-500 leading-relaxed">{{ $material->description }}</p>
        @endif
    </div>

    <div class="grid gap-6 transition-all duration-300 w-full"
         :class="!materiSidebarOpen ? 'grid-cols-1 lg:grid-cols-2 items-start' : 'grid-cols-1 max-w-4xl mx-auto'">
        
        @if($material->media_type !== 'none' && $material->file_path)
            <div class="w-full sticky top-0 z-20 transition-all duration-300">
                <div class="bg-white rounded-2xl border border-slate-200 shadow-md overflow-hidden transition-all duration-300 w-full"
                     :class="!materiSidebarOpen ? 'p-0' : 'p-2.5 sm:p-3.5'">
                    
                    <div class="flex items-center justify-between p-3 border-b border-slate-100"
                         :class="!materiSidebarOpen ? 'px-4 pt-3' : ''">
                        <span class="text-[11px] sm:text-xs font-bold text-slate-700 uppercase tracking-wider">
                            Dokumen / Media Utama:
                        </span>
                        
                        @if($material->media_type === 'pdf')
                            @php
                                $pdfRawUrl = str_starts_with($material->file_path, 'http') 
                                    ? $material->file_path 
                                    : asset('storage/' . ltrim($material->file_path, '/'));
                            @endphp
                            <a href="{{ $pdfRawUrl }}" target="_blank" class="inline-flex items-center gap-1.5 text-[11px] font-bold text-indigo-600 hover:text-indigo-800 hover:underline">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                </svg>
                                <span>Buka Layar Penuh</span>
                            </a>
                        @endif
                    </div>

                    <!-- Viewer PDF (Tinggi Compact saat Aside Terbuka agar Markdown Terbaca) -->
                    @if($material->media_type === 'pdf')
                        @php
                            $pdfUrlWithFit = $pdfRawUrl . '#view=FitH';
                        @endphp
                        <div class="w-full bg-slate-100 transition-all duration-300 relative"
                             :class="!materiSidebarOpen ? 'h-[360px] sm:h-[480px] lg:h-[650px] rounded-b-2xl' : 'h-[250px] sm:h-[300px] rounded-xl overflow-hidden border border-slate-200'">
                            <iframe src="{{ $pdfUrlWithFit }}" 
                                    class="w-full h-full border-none block" 
                                    title="Dokumen PDF Modul" 
                                    frameborder="0"></iframe>
                        </div>

                    <!-- Viewer Gambar (Compact Max-Height saat Aside Terbuka) -->
                    @elseif($material->media_type === 'image')
                        <div class="w-full bg-slate-50/50 flex items-center justify-center transition-all duration-300"
                             :class="!materiSidebarOpen ? 'rounded-b-2xl p-2 sm:p-4' : 'rounded-xl overflow-hidden border border-slate-200 p-2'">
                            <img src="{{ str_starts_with($material->file_path, 'http') ? $material->file_path : asset('storage/' . ltrim($material->file_path, '/')) }}" 
                                 alt="{{ $material->title }}" 
                                 class="w-auto block rounded-xl shadow-xs object-contain transition-all duration-300"
                                 :class="!materiSidebarOpen ? 'w-full max-h-[280px] sm:max-h-[450px] lg:max-h-[600px]' : 'max-h-[180px] sm:max-h-[240px]'" />
                        </div>

                    <!-- Viewer Video YouTube (Lebar max-w-md & Tinggi Ringkas saat Aside Terbuka) -->
                    @elseif($material->media_type === 'youtube')
                        @php
                            $youtubeUrl = $material->file_path;
                            preg_match('/(?:youtube\.com\/(?:[^\/]+\/.+\/|(?:v|e(?:mbed)?)\/|.*[?&]v=)|youtu\.be\/)([^"&?\/\s]{11})/', $youtubeUrl, $matches);
                            $embedId = $matches[1] ?? null;
                        @endphp
                        @if($embedId)
                            <div class="w-full transition-all duration-300"
                                 :class="materiSidebarOpen ? 'max-w-lg mx-auto p-1' : ''">
                                <div class="relative w-full aspect-video bg-black shadow-xs overflow-hidden transition-all duration-300"
                                     :class="!materiSidebarOpen ? 'rounded-b-2xl' : 'rounded-xl border border-slate-200 max-h-[220px] sm:max-h-[260px]'">
                                    <iframe src="https://www.youtube.com/embed/{{ $embedId }}" 
                                            class="absolute top-0 left-0 w-full h-full border-none block" 
                                            title="Video Pembelajaran YouTube" 
                                            frameborder="0" 
                                            allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" 
                                            allowfullscreen></iframe>
                                </div>
                            </div>
                        @endif
                    @endif
                </div>
            </div>
        @endif

        <!-- KOLOM KANAN / URAIAN MARKDOWN & TOMBOL LANJUT -->
        <div class="w-full space-y-6 min-w-0">
            @if(!empty($renderedContent))
                <div class="bg-white p-5 sm:p-6 rounded-2xl border border-slate-200 shadow-xs space-y-4 w-full">
                    <span class="text-xs font-bold text-slate-700 uppercase tracking-wider block border-b border-slate-100 pb-2">
                        Uraian Penjelasan Materi
                    </span>

                    <div class="text-xs sm:text-sm text-slate-800 leading-relaxed markdown-body overflow-x-auto w-full">
                        {!! $renderedContent !!}
                    </div>
                </div>
            @endif

            <!-- TOMBOL LANJUT MATERI -->
            <div class="flex justify-end pt-2">
                <button type="button" 
                        wire:click="completeAndNext" 
                        wire:loading.attr="disabled"
                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-6 py-3 {{ $isLastMaterial ? 'bg-emerald-600 hover:bg-emerald-700' : 'bg-indigo-600 hover:bg-indigo-700' }} text-white font-bold text-xs sm:text-sm rounded-xl shadow-sm transition cursor-pointer disabled:opacity-50">
                    <svg wire:loading class="animate-spin w-4 h-4 text-white" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <span wire:loading.remove>
                        {{ $isLastMaterial ? 'Selesai & Kembali ke Dashboard' : 'Selesai & Lanjut ke Materi Berikutnya' }}
                    </span>
                    <span wire:loading>Menyimpan Progres...</span>
                    <svg wire:loading.remove class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        @if($isLastMaterial)
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                        @else
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                        @endif
                    </svg>
                </button>
            </div>
        </div>

    </div>

</div>