<div class="bg-white p-6 rounded-3xl border border-slate-200/80 shadow-2xs space-y-4 h-full flex flex-col justify-between">
    <div class="space-y-4">
        <h2 class="text-base font-extrabold text-[#1E1B4B]">Kekuatan & Perbaikan</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 items-start">
            <div x-data="{ 
                    expanded: false, 
                    hasOverflow: false,
                    checkOverflow() {
                        this.$nextTick(() => {
                            const box = this.$refs.contentBox;
                            if (!box) return;
                            const isBoxClipped = box.scrollHeight > box.clientHeight + 2;
                            const isTextClamped = Array.from(box.querySelectorAll('.clamp-target'))
                                .some(el => el.scrollHeight > el.clientHeight + 2);
                            this.hasOverflow = isBoxClipped || isTextClamped;
                        });
                    }
                 }"
                 x-init="checkOverflow()"
                 @resize.window="if (!expanded) checkOverflow()"
                 class="bg-[#E6F9F0] p-4 rounded-2xl border border-emerald-100/80 flex flex-col justify-between space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold text-emerald-600">Kekuatan</h3>
                    @if(count($kekuatan) > 0)
                        <span class="text-[10px] font-bold text-emerald-700/70 bg-emerald-100/80 px-2 py-0.5 rounded-full">
                            {{ count($kekuatan) }} Poin
                        </span>
                    @endif
                </div>

                @if(!empty($kekuatan))
                    <div x-ref="contentBox"
                         :style="expanded ? 'max-height: 192px; overflow-y: auto;' : 'max-height: 132px; overflow: hidden;'"
                         class="pr-1 transition-all duration-200">
                        <ul class="space-y-2.5 text-[11px] font-bold text-slate-800">
                            @foreach($kekuatan as $item)
                                <li class="flex items-start gap-1.5 leading-snug">
                                    <span class="text-emerald-600 shrink-0 mt-0.5">✓</span>
                                    <span class="clamp-target" :class="expanded ? '' : 'line-clamp-2'">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div x-show="hasOverflow || expanded" x-cloak class="pt-1.5 border-t border-emerald-200/60">
                        <button type="button"
                                @click="expanded = !expanded"
                                class="text-[11px] font-extrabold text-emerald-700 hover:text-emerald-900 inline-flex items-center gap-1 transition cursor-pointer">
                            <span x-text="expanded ? 'Sembunyikan' : 'Read more'"></span>
                            <svg class="w-3 h-3 transition-transform duration-200"
                                 :class="expanded ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                @else
                    <p class="text-[10px] text-slate-400 italic">Belum ada catatan kekuatan dari dosen.</p>
                @endif
            </div>

            <div x-data="{ 
                    expanded: false, 
                    hasOverflow: false,
                    checkOverflow() {
                        this.$nextTick(() => {
                            const box = this.$refs.contentBox;
                            if (!box) return;
                            const isBoxClipped = box.scrollHeight > box.clientHeight + 2;
                            const isTextClamped = Array.from(box.querySelectorAll('.clamp-target'))
                                .some(el => el.scrollHeight > el.clientHeight + 2);
                            this.hasOverflow = isBoxClipped || isTextClamped;
                        });
                    }
                 }"
                 x-init="checkOverflow()"
                 @resize.window="if (!expanded) checkOverflow()"
                 class="bg-[#FCEBF5] p-4 rounded-2xl border border-pink-100/80 flex flex-col justify-between space-y-3">
                <div class="flex items-center justify-between">
                    <h3 class="text-xs font-extrabold text-[#EC4899]">Perbaikan</h3>
                    @if(count($perbaikan) > 0)
                        <span class="text-[10px] font-bold text-pink-700/70 bg-pink-100/80 px-2 py-0.5 rounded-full">
                            {{ count($perbaikan) }} Poin
                        </span>
                    @endif
                </div>

                @if(!empty($perbaikan))
                    <div x-ref="contentBox"
                         :style="expanded ? 'max-height: 192px; overflow-y: auto;' : 'max-height: 132px; overflow: hidden;'"
                         class="pr-1 transition-all duration-200">
                        <ul class="space-y-2.5 text-[11px] font-bold text-slate-800">
                            @foreach($perbaikan as $item)
                                <li class="flex items-start gap-1.5 leading-snug">
                                    <span class="text-[#EC4899] shrink-0 mt-0.5">Δ</span>
                                    <span class="clamp-target" :class="expanded ? '' : 'line-clamp-2'">{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>

                    <div x-show="hasOverflow || expanded" x-cloak class="pt-1.5 border-t border-pink-200/60">
                        <button type="button"
                                @click="expanded = !expanded"
                                class="text-[11px] font-extrabold text-[#EC4899] hover:text-pink-800 inline-flex items-center gap-1 transition cursor-pointer">
                            <span x-text="expanded ? 'Sembunyikan' : 'Read more'"></span>
                            <svg class="w-3 h-3 transition-transform duration-200"
                                 :class="expanded ? 'rotate-180' : ''"
                                 fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                    </div>
                @else
                    <p class="text-[10px] text-slate-400 italic">Belum ada area perbaikan yang dicatat.</p>
                @endif
            </div>
        </div>
    </div>
</div>