<div class="min-h-screen bg-simpra-bg py-10 px-4 sm:px-6 lg:px-8 font-sans text-simpra-navy"
     x-data="{ 
         toast: { show: false, type: 'success', message: '' },
         showToast(type, msg) {
             this.toast.type = type;
             this.toast.message = msg;
             this.toast.show = true;
             setTimeout(() => { this.toast.show = false; }, 4000);
         }
     }"
     x-on:toast-notification.window="showToast($event.detail[0].type, $event.detail[0].message)">

    @if (session()->has('danger') || session()->has('warning'))
        @php
            $isDanger = session()->has('danger');
            $alertMsg = session('danger') ?? session('warning');
        @endphp
        <div wire:ignore
             x-data="{ 
                show: true,
                progress: 100,
                init() {
                    const duration = 5000;
                    const intervalTime = 50;
                    const step = (intervalTime / duration) * 100;

                    const timer = setInterval(() => {
                        this.progress -= step;
                        if (this.progress <= 0) {
                            this.progress = 0;
                            this.show = false;
                            clearInterval(timer);
                        }
                    }, intervalTime);
                }
             }" 
             x-show="show"
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-95"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-95"
             class="fixed inset-0 z-50 overflow-y-auto">
            
            <div class="fixed inset-0 bg-slate-950/50 backdrop-blur-xs transition-opacity" @click="show = false"></div>

            <div class="min-h-screen px-4 flex items-center justify-center relative z-10 py-6">
                <div class="bg-white w-full max-w-md rounded-3xl border {{ $isDanger ? 'border-rose-100' : 'border-amber-100' }} shadow-2xl overflow-hidden text-center">
                    
                    <div class="p-6 sm:p-8 space-y-4">
                        <div class="w-14 h-14 {{ $isDanger ? 'bg-rose-50 text-rose-600 border-rose-200/70' : 'bg-amber-50 text-amber-600 border-amber-200/70' }} border rounded-2xl flex items-center justify-center mx-auto shadow-xs">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                            </svg>
                        </div>

                        <div class="space-y-1.5">
                            <h3 class="text-base font-extrabold text-slate-900">
                                {{ $isDanger ? 'Akses Kelas Dibatalkan' : 'Peringatan Pemilihan Kelas' }}
                            </h3>
                            <p class="text-xs text-slate-600 leading-relaxed">
                                {{ $alertMsg }}
                            </p>
                        </div>

                        <div class="pt-2">
                            <button type="button" 
                                    @click="show = false" 
                                    class="w-full py-2.5 {{ $isDanger ? 'bg-rose-600 hover:bg-rose-700 shadow-rose-100' : 'bg-amber-500 hover:bg-amber-600 shadow-amber-100' }} text-white font-bold text-xs rounded-xl shadow-md transition cursor-pointer">
                                Mengerti
                            </button>
                        </div>
                    </div>

                    <div class="w-full h-1.5 bg-slate-100">
                        <div class="h-full {{ $isDanger ? 'bg-rose-500' : 'bg-amber-500' }} transition-all duration-75 ease-linear" :style="`width: ${progress}%`"></div>
                    </div>

                </div>
            </div>
        </div>
    @endif

    <div x-show="toast.show" x-transition class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-2xl text-white font-semibold text-xs border border-white/20" :class="toast.type === 'success' ? 'bg-emerald-600' : 'bg-rose-600'" x-cloak>
        <span x-text="toast.message"></span>
    </div>

    <div class="max-w-6xl mx-auto space-y-8">
        
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-6 bg-simpra-card p-8 rounded-3xl border border-simpra-line shadow-sm relative overflow-hidden">
            <div class="space-y-1 z-10">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase bg-simpra-purple/10 text-simpra-purple-dark border border-simpra-purple/20">
                    Ruang Kelola Kelas
                </span>
                <h1 class="text-2xl md:text-3xl font-black text-simpra-navy">Pilih Kelas Pembelajaran</h1>
                <p class="text-xs font-medium text-simpra-muted">Pilih kelas yang ingin Anda kelola atau buat kelas baru untuk memulai pengajaran.</p>
            </div>

            <button x-data x-on:click="$dispatch('open-create-admin-class-modal')" 
                    type="button"
                    class="inline-flex items-center gap-2 px-5 py-3 bg-gradient-to-r from-simpra-purple to-simpra-purple-dark hover:from-simpra-purple-dark hover:to-indigo-800 text-white font-extrabold text-xs rounded-xl shadow-md shadow-simpra-purple/20 transition-all duration-200 active:scale-95 cursor-pointer shrink-0 z-10">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/></svg>
                <span>Buat Kelas Baru</span>
            </button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @forelse($classes as $class)
                <div class="group bg-simpra-card rounded-2xl border border-simpra-line hover:border-simpra-purple/40 shadow-xs hover:shadow-xl transition-all duration-300 flex flex-col justify-between p-6 relative">
                    
                    <div class="space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="px-2.5 py-1 bg-simpra-badge text-simpra-purple-dark text-[10px] font-extrabold rounded-lg border border-simpra-purple-dark/10 font-mono">
                                {{ $class->class_code }}
                            </span>
                            
                            <div class="flex items-center gap-1">
                                <button type="button" 
                                        wire:click="openEditModal({{ $class->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="openEditModal({{ $class->id }})"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-simpra-purple hover:bg-simpra-purple/10 disabled:opacity-50 disabled:cursor-wait transition cursor-pointer" 
                                        title="Edit Nama Kelas">
                                    <svg wire:loading.remove wire:target="openEditModal({{ $class->id }})" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                                    <svg wire:loading wire:target="openEditModal({{ $class->id }})" class="animate-spin w-4 h-4 text-simpra-purple" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </button>

                                <button type="button" 
                                        wire:click="openDeleteModal({{ $class->id }})"
                                        wire:loading.attr="disabled"
                                        wire:target="openDeleteModal({{ $class->id }})"
                                        class="p-1.5 rounded-lg text-slate-400 hover:text-rose-600 hover:bg-rose-50 disabled:opacity-50 disabled:cursor-wait transition cursor-pointer" 
                                        title="Hapus Kelas">
                                    <svg wire:loading.remove wire:target="openDeleteModal({{ $class->id }})" class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                    <svg wire:loading wire:target="openDeleteModal({{ $class->id }})" class="animate-spin w-4 h-4 text-rose-600" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>

                        <div>
                            <h3 class="text-base font-extrabold text-simpra-navy group-hover:text-simpra-purple transition-colors line-clamp-1">{{ $class->name }}</h3>
                            <p class="text-xs text-simpra-muted mt-1 line-clamp-2 leading-relaxed">{{ $class->description ?? 'Tidak ada deskripsi kelas.' }}</p>
                        </div>
                    </div>

                    <div class="pt-5 mt-5 border-t border-simpra-line flex items-center justify-between gap-2">
                        
                        <div class="space-y-1">
                            <div class="text-[11px] font-medium bg-gray-600 px-2 py-1 rounded-md text-slate-100 flex items-center gap-1.5" title="Tanggal Kelas Dibuat">
                                <svg class="w-3.5 h-3.5 text-slate-100 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                                <span>Dibuat {{ $class->created_at ? $class->created_at->format('d M Y') : '-' }}</span>
                            </div>

                            <div class="text-[11px] font-bold text-simpra-navy flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 text-simpra-purple shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                                </svg>
                                <span>{{ $class->students_count }} Mahasiswa</span>
                            </div>
                        </div>

                        <button type="button" 
                                wire:click="selectClass({{ $class->id }})"
                                wire:loading.attr="disabled"
                                wire:target="selectClass({{ $class->id }})"
                                class="inline-flex items-center gap-1.5 px-3.5 py-2 bg-simpra-bg hover:bg-simpra-purple hover:text-white border border-simpra-border text-simpra-navy disabled:opacity-75 disabled:cursor-wait font-extrabold text-xs rounded-xl transition-all duration-200 active:scale-95 cursor-pointer shrink-0">
                            
                            <svg wire:loading wire:target="selectClass({{ $class->id }})" class="animate-spin w-3.5 h-3.5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>

                            <span wire:loading.remove wire:target="selectClass({{ $class->id }})">Masuk</span>
                            <span wire:loading wire:target="selectClass({{ $class->id }})">Memuat...</span>
                            
                            <svg wire:loading.remove wire:target="selectClass({{ $class->id }})" class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M13 7l5 5m0 0l-5 5m5-5H6"/></svg>
                        </button>
                    </div>

                </div>
            @empty
                <div class="col-span-full bg-simpra-card p-12 rounded-3xl border border-simpra-line text-center space-y-3">
                    <div class="w-12 h-12 rounded-full bg-simpra-purple/10 text-simpra-purple flex items-center justify-center mx-auto">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"/></svg>
                    </div>
                    <h4 class="text-base font-bold text-simpra-navy">Belum Ada Kelas yang Dibuat</h4>
                    <p class="text-xs text-simpra-muted max-w-sm mx-auto">Anda belum memiliki kelas aktif. Klik tombol "+ Buat Kelas Baru" di atas untuk membuat kelas pertama Anda.</p>
                </div>
            @endforelse
        </div>

    </div>

    <livewire:admin.components.create-class-modal />

    <div x-data="{ open: @entangle('isEditOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs" x-on:click="open = false"></div>
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="bg-simpra-card w-full max-w-md p-6 rounded-2xl border border-simpra-line shadow-xl relative z-10 space-y-4">
                
                <div class="flex items-center justify-between border-b border-simpra-line pb-3">
                    <h3 class="text-base font-extrabold text-simpra-navy">Edit Data Kelas</h3>
                    <button type="button" x-on:click="open = false" class="text-simpra-muted hover:text-simpra-navy cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <form wire:submit="updateClass" class="space-y-3">
                    <div>
                        <label class="block text-xs font-bold text-simpra-navy mb-1">Nama Kelas <span class="text-red-500">*</span></label>
                        <input wire:model="edit_name" type="text" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" required />
                        @error('edit_name') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-simpra-navy mb-1">Deskripsi Kelas (Opsional)</label>
                        <textarea wire:model="edit_description" rows="3" placeholder="Tuliskan deskripsi singkat mata kuliah/kelas..." class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple"></textarea>
                        @error('edit_description') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t border-simpra-line">
                        <button type="button" x-on:click="open = false" class="px-4 py-2 bg-simpra-bg text-simpra-navy font-bold text-xs rounded-xl hover:bg-simpra-line transition cursor-pointer">Batal</button>
                        
                        <button type="submit" 
                                wire:loading.attr="disabled"
                                wire:target="updateClass"
                                class="px-4 py-2 bg-simpra-purple hover:bg-simpra-purple-dark text-white font-bold text-xs rounded-xl transition cursor-pointer disabled:opacity-75 disabled:cursor-wait flex items-center gap-2">
                            <svg wire:loading wire:target="updateClass" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="updateClass">Simpan Perubahan</span>
                            <span wire:loading wire:target="updateClass">Menyimpan...</span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>

    <div x-data="{ open: @entangle('isDeleteOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
        <div class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs" x-on:click="open = false"></div>
        <div class="min-h-screen px-4 flex items-center justify-center">
            <div class="bg-simpra-card w-full max-w-md p-6 rounded-2xl border border-simpra-line shadow-xl relative z-10 space-y-4"
                 x-data="{ 
                     timer: 12,
                     interval: null,
                     startTimer() {
                         this.timer = 12;
                         clearInterval(this.interval);
                         this.interval = setInterval(() => {
                             if (this.timer > 1) {
                                 this.timer--;
                             } else {
                                 this.timer = 12;
                                 $wire.generateNewVerificationCode();
                             }
                         }, 1000);
                     }
                 }"
                 x-init="$watch('open', value => { if (value) startTimer(); else clearInterval(interval); })"
                 x-on:unmount="clearInterval(interval)">
                
                <div class="flex items-center justify-between border-b border-simpra-line pb-3">
                    <span class="text-rose-600 font-extrabold text-base flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        Konfirmasi Hapus Kelas
                    </span>
                    <button type="button" x-on:click="open = false" class="text-simpra-muted hover:text-simpra-navy cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-3">
                    <p class="text-xs text-simpra-navy leading-relaxed">
                        Anda akan menghapus kelas <span class="font-extrabold text-rose-600">{{ $deletingClassName }}</span> secara permanen.
                    </p>

                    <div class="p-3 bg-rose-50 border border-rose-200 rounded-xl space-y-2">
                        <div class="flex items-center justify-between text-[11px] font-bold text-rose-800">
                            <span>Kode Verifikasi Hapus:</span>
                            <span class="text-[10px] bg-rose-100 text-rose-700 px-2 py-0.5 rounded-md">
                                Refresh dalam: <span x-text="timer">12</span>s
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="px-3.5 py-1.5 bg-rose-200/80 text-rose-900 font-mono font-black tracking-widest text-base rounded-xl border border-rose-300 select-none shadow-xs">
                                {{ $verificationCode }}
                            </div>

                            <input wire:model="userVerificationInput" 
                                   type="text" 
                                   maxlength="4" 
                                   placeholder="Ketik 4 kode..." 
                                   class="w-full py-1.5 px-3 bg-white border border-rose-300 rounded-xl text-xs font-mono font-bold uppercase text-simpra-navy focus:outline-none focus:border-rose-500" />
                        </div>
                        @error('userVerificationInput') 
                            <span class="text-[10px] font-bold text-rose-600 block">{{ $message }}</span> 
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-simpra-line">
                    <button type="button" x-on:click="open = false" class="px-4 py-2 bg-simpra-bg text-simpra-navy font-bold text-xs rounded-xl hover:bg-simpra-line transition cursor-pointer">Batal</button>
                    
                    <button type="button" 
                            wire:click="deleteClass" 
                            wire:loading.attr="disabled"
                            wire:target="deleteClass"
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer disabled:opacity-75 disabled:cursor-wait flex items-center gap-2">
                        <svg wire:loading wire:target="deleteClass" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        <span wire:loading.remove wire:target="deleteClass">Hapus Permanen</span>
                        <span wire:loading wire:target="deleteClass">Menghapus...</span>
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>