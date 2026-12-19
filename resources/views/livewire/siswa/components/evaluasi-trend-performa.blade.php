<div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs space-y-4 h-full flex flex-col justify-between">
    <div class="flex items-center justify-between flex-wrap gap-2">
        <h2 class="text-base font-extrabold text-[#1E1B4B]">Trend Performa</h2>
        <div class="flex items-center gap-4 text-[10px] font-bold">
            <span class="flex items-center gap-1.5 text-indigo-600">
                <span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Kuis Online
            </span>
            <span class="flex items-center gap-1.5 text-violet-500">
                <span class="w-2.5 h-2.5 rounded-full bg-violet-500"></span> Praktik Luring (QR)
            </span>
        </div>
    </div>

    <div class="p-4 border border-slate-200/60 rounded-3xl bg-slate-50/30 flex-1 flex items-center justify-center">
        @if($hasData)
            <div class="w-full h-52 relative">
                <svg class="w-full h-full overflow-visible" viewBox="0 0 500 175">
                    <!-- Grid & Angka Sumbu Y (0 - 100) -->
                    @foreach([100, 75, 50, 25, 0] as $val)
                        @php $gridY = 135 - (($val / 100) * 110); @endphp
                        <line x1="35" y1="{{ $gridY }}" x2="480" y2="{{ $gridY }}" stroke="#E2E8F0" stroke-width="1" stroke-dasharray="{{ $val === 0 ? '0' : '4 4' }}" />
                        <text x="26" y="{{ $gridY + 3.5 }}" text-anchor="end" fill="#94A3B8" font-size="9" font-weight="600">{{ $val }}</text>
                    @endforeach

                    <!-- Garis Kuis Online -->
                    @if(!empty($quizChart['path']))
                        <path d="{{ $quizChart['path'] }}" fill="none" stroke="#4F46E5" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    @endif

                    <!-- Garis Praktik Luring -->
                    @if(!empty($practicalChart['path']))
                        <path d="{{ $practicalChart['path'] }}" fill="none" stroke="#8B5CF6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    @endif

                    <!-- Titik, Angka Nilai & Tanggal Kuis Online -->
                    @foreach($quizChart['points'] as $pt)
                        <g>
                            <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="5" fill="#4F46E5" stroke="#FFFFFF" stroke-width="2" />
                            <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 10 }}" text-anchor="middle" fill="#312E81" font-size="10" font-weight="800">
                                {{ $pt['score'] }}
                            </text>
                            <text x="{{ $pt['x'] }}" y="154" text-anchor="middle" fill="#4F46E5" font-size="9" font-weight="700">
                                {{ $pt['date'] }}
                            </text>
                        </g>
                    @endforeach

                    <!-- Titik, Angka Nilai & Tanggal Praktik Luring (QR) -->
                    @foreach($practicalChart['points'] as $pt)
                        <g>
                            <circle cx="{{ $pt['x'] }}" cy="{{ $pt['y'] }}" r="5" fill="#8B5CF6" stroke="#FFFFFF" stroke-width="2" />
                            <text x="{{ $pt['x'] }}" y="{{ $pt['y'] - 10 }}" text-anchor="middle" fill="#4C1D95" font-size="10" font-weight="800">
                                {{ $pt['score'] }}
                            </text>
                            <text x="{{ $pt['x'] }}" y="167" text-anchor="middle" fill="#8B5CF6" font-size="9" font-weight="700">
                                {{ $pt['date'] }}
                            </text>
                        </g>
                    @endforeach
                </svg>
            </div>
        @else
            <div class="text-center text-slate-400 text-xs font-semibold py-8">
                Belum ada data riwayat pengerjaan kuis atau praktik untuk membentuk grafik.
            </div>
        @endif
    </div>
</div>