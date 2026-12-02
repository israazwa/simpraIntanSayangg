<div class="space-y-3.5 pt-1">
    <div class="grid grid-cols-2 gap-2 p-1.5 bg-slate-200/90 rounded-2xl border border-slate-300 shadow-inner">
        <button type="button"
                wire:click="$set('dosenMode', 'existing')"
                wire:loading.attr="disabled"
                wire:target="dosenMode"
                style="{{ $dosenMode === 'existing' ? 'background-color: #4f46e5; color: #ffffff;' : 'background-color: #ffffff; color: #1e293b;' }}"
                class="py-2 px-3 rounded-xl text-[11px] font-extrabold transition-all duration-200 active:scale-[0.98] cursor-pointer disabled:opacity-60 flex items-center justify-center gap-1.5 {{ $dosenMode === 'existing' ? 'shadow-md ring-1 ring-indigo-800' : 'border border-slate-300 hover:bg-slate-50 shadow-2xs' }}">
            <svg wire:loading wire:target="dosenMode" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <svg wire:loading.remove wire:target="dosenMode" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
            <span>Pilih / Edit Dosen Terdaftar</span>
        </button>

        <button type="button"
                wire:click="$set('dosenMode', 'new')"
                wire:loading.attr="disabled"
                wire:target="dosenMode"
                style="{{ $dosenMode === 'new' ? 'background-color: #4f46e5; color: #ffffff;' : 'background-color: #ffffff; color: #1e293b;' }}"
                class="py-2 px-3 rounded-xl text-[11px] font-extrabold transition-all duration-200 active:scale-[0.98] cursor-pointer disabled:opacity-60 flex items-center justify-center gap-1.5 {{ $dosenMode === 'new' ? 'shadow-md ring-1 ring-indigo-800' : 'border border-slate-300 hover:bg-slate-50 shadow-2xs' }}">
            <svg wire:loading wire:target="dosenMode" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
            </svg>
            <svg wire:loading.remove wire:target="dosenMode" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"/>
            </svg>
            <span>Buat Dosen Baru</span>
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

    @if($dosenMode === 'existing')
        <div>
            <label class="block text-xs font-extrabold text-slate-900 mb-1">Pilih Admin / Dosen Pengampu <span class="text-rose-600">*</span></label>
            <div class="flex items-center gap-2">
                <select wire:model.live="selected_dosen_id" class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-bold text-slate-900 focus:border-indigo-700 focus:outline-none disabled:bg-slate-100 disabled:text-slate-500" {{ !$university_id ? 'disabled' : '' }}>
                    <option value="">-- {{ !$university_id ? 'Pilih Perguruan Tinggi Dahulu' : ($dosens->isEmpty() ? 'Belum ada dosen, klik "Buat Dosen Baru"' : 'Pilih Dosen Pengampu') }} --</option>
                    @foreach($dosens as $dosen)
                        <option value="{{ $dosen->id }}">{{ $dosen->name }} ({{ $dosen->email }})</option>
                    @endforeach
                </select>

                <button type="button"
                        wire:click="startEditDosen"
                        wire:loading.attr="disabled"
                        wire:target="startEditDosen"
                        @disabled(!$selected_dosen_id)
                        style="background-color: #d97706; color: #ffffff;"
                        class="inline-flex items-center gap-1.5 px-3.5 py-2.5 hover:opacity-95 border border-amber-800 text-xs font-extrabold rounded-xl shrink-0 shadow-xs transition active:scale-95 cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed">
                    <svg wire:loading.remove wire:target="startEditDosen" class="w-3.5 h-3.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    <svg wire:loading wire:target="startEditDosen" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                    </svg>
                    <span>Edit</span>
                </button>
            </div>
            @error('selected_dosen_id') <span class="text-[10px] text-rose-600 font-bold mt-1 block">{{ $message }}</span> @enderror
        </div>

        @if($isEditingDosen)
            <div class="p-3.5 bg-amber-50 border-2 border-amber-400 rounded-2xl space-y-2.5">
                <span class="block text-xs font-black text-amber-950">Edit Data Admin / Dosen</span>

                <div>
                    <label class="block text-[11px] font-extrabold text-slate-900 mb-1">Nama Lengkap <span class="text-rose-600">*</span></label>
                    <input wire:model="edit_dosen_name" type="text" class="w-full py-2 px-3 bg-white border-2 border-amber-400 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-700" />
                    @error('edit_dosen_name') <span class="text-[10px] text-rose-600 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5">
                    <div>
                        <label class="block text-[11px] font-extrabold text-slate-900 mb-1">Email <span class="text-rose-600">*</span></label>
                        <input wire:model="edit_dosen_email" type="email" class="w-full py-2 px-3 bg-white border-2 border-amber-400 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-700" />
                        @error('edit_dosen_email') <span class="text-[10px] text-rose-600 font-bold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-[11px] font-extrabold text-slate-900 mb-1">NIDN (Opsional)</label>
                        <input wire:model="edit_dosen_nidn" type="text" class="w-full py-2 px-3 bg-white border-2 border-amber-400 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-700" />
                    </div>
                </div>

                <div>
                    <label class="block text-[11px] font-extrabold text-slate-900 mb-1">Password Baru (Kosongkan jika tidak diubah)</label>
                    <input wire:model="edit_dosen_password" type="password" placeholder="Minimal 8 karakter..." class="w-full py-2 px-3 bg-white border-2 border-amber-400 rounded-xl text-xs font-bold text-slate-900 focus:outline-none focus:border-indigo-700" />
                    @error('edit_dosen_password') <span class="text-[10px] text-rose-600 font-bold">{{ $message }}</span> @enderror
                </div>

                <div class="flex items-center justify-end gap-2 pt-1">
                    <button type="button"
                            wire:click="cancelEditDosen"
                            wire:loading.attr="disabled"
                            wire:target="cancelEditDosen,requestSaveDosenEdit"
                            style="background-color: #ffffff; color: #0f172a;"
                            class="inline-flex items-center gap-1 px-3.5 py-1.5 border-2 border-slate-300 text-xs font-extrabold rounded-xl hover:bg-slate-100 transition active:scale-95 cursor-pointer disabled:opacity-50">
                        <svg wire:loading wire:target="cancelEditDosen" class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span>Batal</span>
                    </button>

                    <button type="button"
                            wire:click="requestSaveDosenEdit"
                            wire:loading.attr="disabled"
                            wire:target="requestSaveDosenEdit"
                            style="background-color: #b45309; color: #ffffff;"
                            class="inline-flex items-center gap-1.5 px-4 py-1.5 hover:opacity-95 border border-amber-900 text-xs font-extrabold rounded-xl shadow-xs transition active:scale-95 cursor-pointer disabled:opacity-60">
                        <svg wire:loading wire:target="requestSaveDosenEdit" class="w-3.5 h-3.5 animate-spin" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="requestSaveDosenEdit">Simpan Data Dosen</span>
                        <span wire:loading wire:target="requestSaveDosenEdit">Memverifikasi...</span>
                    </button>
                </div>
            </div>
        @endif
    @else
        <div class="space-y-3">
            <div>
                <label class="block text-xs font-extrabold text-slate-900 mb-1">Nama Lengkap <span class="text-rose-600">*</span></label>
                <input wire:model="name" type="text" placeholder="Masukkan nama dosen/admin..." class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
                @error('name') <span class="text-[10px] text-rose-600 font-bold">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-extrabold text-slate-900 mb-1">Email <span class="text-rose-600">*</span></label>
                    <input wire:model="email" type="email" placeholder="nama@email.com" class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
                    @error('email') <span class="text-[10px] text-rose-600 font-bold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-extrabold text-slate-900 mb-1">NIDN (Opsional)</label>
                    <input wire:model="nidn" type="text" placeholder="Nomor Induk Dosen..." class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
                </div>
            </div>

            <div>
                <label class="block text-xs font-extrabold text-slate-900 mb-1">Password <span class="text-rose-600">*</span></label>
                <input wire:model="password" type="password" placeholder="Minimal 8 karakter" class="w-full py-2.5 px-3 bg-white border-2 border-slate-300 rounded-xl text-xs font-semibold text-slate-900 placeholder-slate-400 focus:border-indigo-700 focus:outline-none" />
                @error('password') <span class="text-[10px] text-rose-600 font-bold">{{ $message }}</span> @enderror
            </div>
        </div>
    @endif

    <div class="flex items-center justify-between gap-2 pt-2 border-t border-slate-200">
        <button type="button"
                x-on:click="$dispatch('wizard-go-step', { step: 1 })"
                style="background-color: #ffffff; color: #0f172a;"
                class="inline-flex items-center gap-1.5 px-4 py-2 border-2 border-slate-300 text-xs font-extrabold rounded-xl hover:bg-slate-100 transition active:scale-95 cursor-pointer">
            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M15 19l-7-7 7-7"/>
            </svg>
            <span>Kembali</span>
        </button>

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
                {{ $dosenMode === 'new' ? 'Simpan & Lanjut' : 'Lanjut ke Kelas' }}
            </span>
            <span wire:loading wire:target="proceed">Memproses...</span>
            <svg wire:loading.remove wire:target="proceed" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M9 5l7 7-7 7"/>
            </svg>
        </button>
    </div>
</div>