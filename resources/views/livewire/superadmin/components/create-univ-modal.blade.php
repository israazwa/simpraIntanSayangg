<div class="space-y-3.5 pt-1">
    <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-200/90 rounded-2xl border border-slate-300 shadow-inner">
        <button type="button"
                wire:click="$set('univMode', 'existing')"
                wire:loading.attr="disabled"
                wire:target="univMode"
                style="{{ $univMode === 'existing' ? 'background-color: #4f46e5; color: #ffffff;' : 'background-color: #ffffff; color: #1e293b;' }}"
                class="py-2 px-3 rounded-xl text-[11px] font-extrabold transition-all duration-200 active:scale-[0.98] cursor-pointer disabled:opacity-60 flex items-center justify-center gap-1.5 {{ $univMode === 'existing' ? 'shadow-md ring-1 ring-indigo-800' : 'border border-slate-300 hover:bg-slate-50 shadow-2xs' }}">
            <svg wire:loading wire:target="univMode" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <svg wire:loading.remove wire:target="univMode" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
            <span>Pilih / Edit Univ Terdaftar</span>
        </button>

        <button type="button"
                wire:click="$set('univMode', 'new')"
                wire:loading.attr="disabled"
                wire:target="univMode"
                style="{{ $univMode === 'new' ? 'background-color: #4f46e5; color: #ffffff;' : 'background-color: #ffffff; color: #1e293b;' }}"
                class="py-2 px-3 rounded-xl text-[11px] font-extrabold transition-all duration-200 active:scale-[0.98] cursor-pointer disabled:opacity-60 flex items-center justify-center gap-1.5 {{ $univMode === 'new' ? 'shadow-md ring-1 ring-indigo-800' : 'border border-slate-300 hover:bg-slate-50 shadow-2xs' }}">
            <svg wire:loading wire:target="univMode" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <svg wire:loading.remove wire:target="univMode" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Buat Univ Baru</span>
        </button>
    </div>

    @if($univMode === 'existing')
        <div>
            <label class="block text-xs font-extrabold text-slate-900 mb-1">Perguruan Tinggi <span class="text-rose-600">*</span></label>
            <div class="flex items-center gap-2">
                <select wire:model.live="selected_university_id" class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-700 focus:outline-none">
                    <option value="">-- Pilih Perguruan Tinggi --</option>
                    @foreach($universities as $univ)
                        <option value="{{ $univ->id }}">{{ $univ->name }}</option>
                    @endforeach
                </select>

                <button type="button"
                        wire:click="startEditUniv"
                        wire:loading.attr="disabled"
                        wire:target="startEditUniv"
                        @disabled(!$selected_university_id)
                        style="background-color: #d97706; color: #ffffff;"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 hover:opacity-95 border border-amber-800 text-xs font-extrabold rounded-xl shrink-0 shadow-xs transition active:scale-95 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                    <svg wire:loading.remove wire:target="startEditUniv" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <svg wire:loading wire:target="startEditUniv" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                    </svg>
                    <span>Edit</span>
                </button>
            </div>
            @error('selected_university_id') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        @if($isEditingUniv)
            <div class="p-3.5 bg-amber-50 border-2 border-amber-400 rounded-2xl space-y-2.5">
                <label class="block text-xs font-black text-amber-950">Ubah Nama Perguruan Tinggi</label>
                <input wire:model="edit_univ_name" type="text" class="w-full py-2 px-3 bg-white border-2 border-amber-400 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-700" />
                @error('edit_univ_name') <span class="text-[10px] text-rose-600 font-bold block">{{ $message }}</span> @enderror

                <div class="flex items-center justify-end gap-2">
                    <button type="button"
                            wire:click="cancelEditUniv"
                            wire:loading.attr="disabled"
                            wire:target="cancelEditUniv,requestSaveUnivEdit"
                            style="background-color: #ffffff; color: #0f172a;"
                            class="inline-flex items-center gap-1 px-3.5 py-1.5 border-2 border-slate-300 text-xs font-extrabold rounded-xl hover:bg-slate-100 transition active:scale-95 cursor-pointer disabled:opacity-50">
                        <svg wire:loading wire:target="cancelEditUniv" class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Batal</span>
                    </button>

                    <button type="button"
                            wire:click="requestSaveUnivEdit"
                            wire:loading.attr="disabled"
                            wire:target="requestSaveUnivEdit"
                            style="background-color: #b45309; color: #ffffff;"
                            class="inline-flex items-center gap-1.5 px-4 py-1.5 hover:opacity-95 border border-amber-900 text-xs font-extrabold rounded-xl shadow-xs transition active:scale-95 cursor-pointer disabled:opacity-60">
                        <svg wire:loading wire:target="requestSaveUnivEdit" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="requestSaveUnivEdit">Simpan Nama Univ</span>
                        <span wire:loading wire:target="requestSaveUnivEdit">Memverifikasi...</span>
                    </button>
                </div>
            </div>
        @endif
    @else
        <div>
            <label class="block text-xs font-extrabold text-slate-900 mb-1">Nama Universitas / Kampus Baru <span class="text-rose-600">*</span></label>
            <input wire:model="name" type="text" placeholder="Contoh: Universitas Dian Nuswantoro" class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
            @error('name') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>
    @endif

    <div class="flex justify-end pt-2 border-t border-slate-200">
        <button type="button"
                wire:click="proceed"
                wire:loading.attr="disabled"
                wire:target="proceed"
                style="background-color: #4f46e5; color: #ffffff;"
                class="inline-flex items-center gap-1.5 px-5 py-2 hover:opacity-95 border border-indigo-800 text-xs font-extrabold rounded-xl shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-60 disabled:cursor-wait">
            <svg wire:loading wire:target="proceed" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <span wire:loading.remove wire:target="proceed">
                {{ $univMode === 'new' ? 'Simpan & Lanjut' : 'Lanjut ke Dosen' }}
            </span>
            <span wire:loading wire:target="proceed">Memproses...</span>
            <svg wire:loading.remove wire:target="proceed" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</div>