<div class="space-y-3.5 pt-1">
    <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-200/80 rounded-2xl border border-slate-300/80 shadow-inner">
        <button type="button"
                wire:click="$set('classMode', 'new')"
                wire:loading.attr="disabled"
                wire:target="classMode"
                style="{{ $classMode === 'new' ? 'background-color: #4f46e5; color: #ffffff;' : 'background-color: #ffffff; color: #1e293b;' }}"
                class="py-2 px-3 rounded-xl text-[11px] font-extrabold transition-all duration-200 active:scale-[0.98] cursor-pointer disabled:opacity-60 flex items-center justify-center gap-1.5 {{ $classMode === 'new' ? 'shadow-md ring-1 ring-indigo-800' : 'border border-slate-300 hover:bg-slate-50 shadow-2xs' }}">
            <svg wire:loading wire:target="classMode" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <svg wire:loading.remove wire:target="classMode" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
            </svg>
            <span>Buat Kelas Baru</span>
        </button>

        <button type="button"
                wire:click="$set('classMode', 'existing')"
                wire:loading.attr="disabled"
                wire:target="classMode"
                style="{{ $classMode === 'existing' ? 'background-color: #0f172a; color: #ffffff;' : 'background-color: #ffffff; color: #1e293b;' }}"
                class="py-2 px-3 rounded-xl text-[11px] font-extrabold transition-all duration-200 active:scale-[0.98] cursor-pointer disabled:opacity-60 flex items-center justify-center gap-1.5 {{ $classMode === 'existing' ? 'shadow-md ring-1 ring-slate-950' : 'border border-slate-300 hover:bg-slate-50 shadow-2xs' }}">
            <svg wire:loading wire:target="classMode" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <svg wire:loading.remove wire:target="classMode" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M8 16H6a2 2 0 01-2-2V6a2 2 0 012-2h8a2 2 0 012 2v2m-6 12h8a2 2 0 002-2v-8a2 2 0 00-2-2h-8a2 2 0 00-2 2v8a2 2 0 002 2z"/>
            </svg>
            <span>Salin / Edit Kelas Ada</span>
        </button>
    </div>

    <div>
        <label class="block text-xs font-extrabold text-slate-900 mb-1">Perguruan Tinggi <span class="text-rose-600">*</span></label>
        <select wire:model.live="university_id" class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-700 focus:outline-none">
            <option value="">-- Pilih Perguruan Tinggi --</option>
            @foreach($universities as $univ)
                <option value="{{ $univ->id }}">{{ $univ->name }}</option>
            @endforeach
        </select>
        @error('university_id') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
    </div>

    <div>
        <label class="block text-xs font-extrabold text-slate-900 mb-1">Admin / Dosen Pengampu <span class="text-rose-600">*</span></label>
        <select wire:model="user_id" class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-700 focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" {{ !$university_id ? 'disabled' : '' }}>
            <option value="">-- {{ $university_id ? 'Pilih Dosen' : 'Pilih Perguruan Tinggi Dahulu' }} --</option>
            @foreach($dosens as $dosen)
                <option value="{{ $dosen->id }}">{{ $dosen->name }}</option>
            @endforeach
        </select>
        @error('user_id') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
    </div>

    @if($classMode === 'new')
        <div>
            <label class="block text-xs font-extrabold text-slate-900 mb-1">Nama Kelas / Mata Kuliah <span class="text-rose-600">*</span></label>
            <input wire:model="name" type="text" placeholder="Contoh: Anatomi Plasenta & Uterus - Kelas A" class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
            @error('name') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div>
            <label class="block text-xs font-extrabold text-slate-900 mb-1">Deskripsi Kelas (Opsional)</label>
            <input wire:model="description" type="text" placeholder="Keterangan singkat kelas..." class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
            @error('description') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        <div class="p-3 bg-indigo-50 rounded-xl border border-indigo-200 flex items-center justify-between">
            <div>
                <span class="block text-[11px] font-extrabold text-indigo-950">Kode / Token Kelas</span>
                <span class="text-[10px] font-medium text-indigo-800">Dibuat otomatis oleh sistem saat disimpan</span>
            </div>
            <span style="background-color: #4f46e5; color: #ffffff;" class="px-2.5 py-1 text-[10px] font-black rounded-lg tracking-wider">AUTO-GENERATE</span>
        </div>
    @else
        <div>
            <label class="block text-xs font-extrabold text-slate-900 mb-1">Pilih Kelas (Buat Record Baru untuk Dosen Ini) <span class="text-rose-600">*</span></label>
            <div class="flex items-center gap-2">
                <select wire:model.live="existing_class_id" class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-700 focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" {{ !$university_id ? 'disabled' : '' }}>
                    <option value="">-- {{ $university_id ? 'Pilih Kelas Referensi' : 'Pilih Perguruan Tinggi Dahulu' }} --</option>
                    @foreach($existingClasses as $cls)
                        <option value="{{ $cls->id }}">{{ $cls->name }} ({{ $cls->class_code }})</option>
                    @endforeach
                </select>

                <button type="button"
                        wire:click="startEditClass"
                        wire:loading.attr="disabled"
                        wire:target="startEditClass"
                        @disabled(!$existing_class_id)
                        style="background-color: #d97706; color: #ffffff;"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 hover:opacity-95 border border-amber-800 text-xs font-extrabold rounded-xl shrink-0 shadow-xs transition active:scale-95 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                    <svg wire:loading.remove wire:target="startEditClass" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <svg wire:loading wire:target="startEditClass" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                    </svg>
                    <span>Edit</span>
                </button>
            </div>
            @error('existing_class_id') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        @if($isEditingClass)
            <div class="p-3.5 bg-amber-50 border-2 border-amber-400 rounded-2xl space-y-2.5">
                <label class="block text-xs font-black text-amber-950">Ubah Nama Kelas</label>
                <input wire:model="edit_class_name" type="text" class="w-full py-2 px-3 bg-white border-2 border-amber-400 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-700" />
                @error('edit_class_name') <span class="text-[10px] text-rose-600 font-bold block">{{ $message }}</span> @enderror

                <div class="flex items-center justify-end gap-2">
                    <button type="button"
                            wire:click="cancelEditClass"
                            wire:loading.attr="disabled"
                            wire:target="cancelEditClass,requestSaveClassEdit"
                            style="background-color: #ffffff; color: #0f172a;"
                            class="inline-flex items-center gap-1 px-3.5 py-1.5 border-2 border-slate-300 text-xs font-extrabold rounded-xl hover:bg-slate-100 transition active:scale-95 cursor-pointer disabled:opacity-50">
                        <svg wire:loading wire:target="cancelEditClass" class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Batal</span>
                    </button>

                    <button type="button"
                            wire:click="requestSaveClassEdit"
                            wire:loading.attr="disabled"
                            wire:target="requestSaveClassEdit"
                            style="background-color: #b45309; color: #ffffff;"
                            class="inline-flex items-center gap-1.5 px-4 py-1.5 hover:opacity-95 border border-amber-900 text-xs font-extrabold rounded-xl shadow-xs transition active:scale-95 cursor-pointer disabled:opacity-60">
                        <svg wire:loading wire:target="requestSaveClassEdit" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="requestSaveClassEdit">Simpan Nama Kelas</span>
                        <span wire:loading wire:target="requestSaveClassEdit">Memverifikasi...</span>
                    </button>
                </div>
            </div>
        @endif
    @endif

    <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-200">
        <button type="button"
                x-on:click="$dispatch('wizard-go-step', { step: 2 })"
                style="background-color: #ffffff; color: #0f172a;"
                class="inline-flex items-center gap-1.5 px-4 py-2 border-2 border-slate-300 text-xs font-extrabold rounded-xl hover:bg-slate-100 transition active:scale-95 cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Kembali</span>
        </button>

        <button type="button"
                wire:click="save"
                wire:loading.attr="disabled"
                wire:target="save"
                style="background-color: #059669; color: #ffffff;"
                class="inline-flex items-center gap-1.5 px-5 py-2 hover:opacity-95 border border-emerald-800 text-xs font-extrabold rounded-xl shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-60 disabled:cursor-wait">
            <svg wire:loading.remove wire:target="save" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
            </svg>
            <svg wire:loading wire:target="save" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <span wire:loading.remove wire:target="save">Simpan Kelas Baru</span>
            <span wire:loading wire:target="save">Menyimpan...</span>
        </button>
    </div>
</div>