<div x-data="{ open: @entangle('isOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
    <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" x-on:click="open = false"></div>
    <div class="min-h-screen px-4 flex items-center justify-center">
        <div class="bg-white w-full max-w-md p-6 rounded-2xl border border-slate-100 shadow-xl relative z-10 space-y-4">
            
            <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                <h3 class="text-base font-extrabold text-slate-900">
                    @if($type === 'pretest')
                        {{ $quizId ? 'Edit Pre-Test' : 'Buat Pre-Test' }}
                    @elseif($type === 'posttest')
                        {{ $quizId ? 'Edit Post-Test' : 'Buat Post-Test' }}
                    @else
                        {{ $quizId ? 'Edit Kuis Pembelajaran' : 'Buat Kuis Pembelajaran' }}
                    @endif
                </h3>
                <button type="button" x-on:click="open = false" class="text-slate-400 hover:text-slate-800">✕</button>
            </div>

            <form wire:submit="save" class="space-y-3">
                @error('type') 
                    <div class="p-2.5 bg-rose-50 border border-rose-200 rounded-xl text-xs font-bold text-rose-600">{{ $message }}</div> 
                @enderror

                <!-- INPUT JUDUL: READONLY JIKA PRETEST/POSTTEST, EDITABLE JIKA KUIS -->
                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Judul Evaluasi <span class="text-rose-500">*</span></label>
                    <input wire:model="title" 
                           type="text" 
                           placeholder="Contoh: Kuis Pertemuan 1 - Pemrograman Basic" 
                           @if(in_array($type, ['pretest', 'posttest'])) readonly @endif
                           class="w-full py-2 px-3 border border-slate-200 rounded-xl text-xs text-slate-900 font-bold @if(in_array($type, ['pretest', 'posttest'])) bg-slate-100 cursor-not-allowed @else bg-slate-50 focus:bg-white @endif" 
                           required />
                    @error('title') <span class="text-[10px] text-rose-500 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">Durasi (Menit)</label>
                        <input wire:model="duration_minutes" type="number" min="1" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900" />
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-800 mb-1">KKM (Kelulusan)</label>
                        <input wire:model="passing_score" type="number" min="0" max="100" class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900" />
                    </div>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-800 mb-1">Deskripsi / Petunjuk Pengerjaan</label>
                    <textarea wire:model="description" rows="3" placeholder="Tulis petunjuk untuk mahasiswa..." class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900"></textarea>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-slate-100">
                    <button type="button" x-on:click="open = false" class="px-4 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-200">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 bg-violet-600 hover:bg-violet-700 text-white font-bold text-xs rounded-xl">Simpan Evaluasi</button>
                </div>
            </form>

        </div>
    </div>
</div>