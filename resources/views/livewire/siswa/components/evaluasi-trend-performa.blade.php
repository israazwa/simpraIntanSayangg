<div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs space-y-4 h-full flex flex-col justify-between">
    <div class="flex items-center justify-between">
        <h2 class="text-base font-extrabold text-[#1E1B4B]">Trend Performa</h2>
        <div class="flex items-center gap-4 text-[10px] font-bold">
            <span class="flex items-center gap-1.5 text-indigo-600"><span class="w-2.5 h-2.5 rounded-full bg-indigo-600"></span> Kuis Online</span>
            <span class="flex items-center gap-1.5 text-violet-500"><span class="w-2.5 h-2.5 rounded-full bg-violet-500"></span> Praktik Luring</span>
        </div>
    </div>

    <div class="p-5 border border-slate-200/60 rounded-3xl bg-slate-50/30 flex-1 flex items-center justify-center">
        @if($hasData)
            <div class="w-full h-44 relative flex flex-col justify-between py-2">
                <!-- Line Grid Background -->
                <div class="border-b border-slate-200/60 w-full h-0"></div>
                <div class="border-b border-slate-200/60 w-full h-0"></div>
                <div class="border-b border-slate-200/60 w-full h-0"></div>
                <div class="border-b border-slate-200/60 w-full h-0"></div>
                <div class="border-b border-slate-200/60 w-full h-0"></div>

                <!-- Live SVG Line Chart overlay -->
                <svg class="absolute inset-0 w-full h-full overflow-visible" viewBox="0 0 500 150">
                    @if(!empty($quizPath))
                        <path d="{{ $quizPath }}" fill="none" stroke="#4F46E5" stroke-width="3.5" stroke-linecap="round" stroke-linejoin="round"/>
                    @endif
                    
                    @if(!empty($practicalPath))
                        <path d="{{ $practicalPath }}" fill="none" stroke="#8B5CF6" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"/>
                    @endif
                </svg>
            </div>
        @else
            <div class="text-center text-slate-400 text-xs font-semibold">
                Belum ada data riwayat pengerjaan kuis untuk membentuk grafik.
            </div>
        @endif
    </div>
</div>