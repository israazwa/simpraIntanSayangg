<div class="bg-simpra-card p-6 rounded-2xl border border-simpra-line shadow-xs space-y-4">
    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
        <h2 class="text-lg font-extrabold text-simpra-navy">Daftar Pengguna Sistem</h2>
        <div class="flex items-center gap-3">
            <input wire:model.live.debounce.300ms="search" type="text" placeholder="Cari nama/email..." class="py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white" />
            
            <!-- FILTER ROLE DIPERBAIKI (ADMIN = DOSEN) -->
            <select wire:model.live="roleFilter" class="py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs font-semibold text-simpra-navy">
                <option value="">Semua Role</option>
                <option value="mahasiswa">Mahasiswa</option>
                <option value="dosen_admin">Dosen / Admin</option>
                <option value="superadmin">Superadmin</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse text-xs">
            <thead>
                <tr class="border-b border-simpra-line text-simpra-muted uppercase font-bold bg-simpra-bg">
                    <th class="py-3 px-4 cursor-pointer" wire:click="sortBy('name')">Nama</th>
                    <th class="py-3 px-4 cursor-pointer" wire:click="sortBy('email')">Email</th>
                    <th class="py-3 px-4 cursor-pointer" wire:click="sortBy('role')">Role</th>
                    <th class="py-3 px-4 cursor-pointer" wire:click="sortBy('created_at')">Terdaftar</th>
                    <th class="py-3 px-4 text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-simpra-line">
                @forelse($users as $user)
                    <tr class="hover:bg-simpra-bg/50 transition">
                        <td class="py-3.5 px-4 font-bold text-simpra-navy">{{ $user->name }}</td>
                        <td class="py-3.5 px-4 text-simpra-muted">{{ $user->email }}</td>
                        <td class="py-3.5 px-4">
                            <!-- BADGE ROLE DISESUAIKAN -->
                            @if(in_array($user->role, ['dosen', 'admin']))
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-indigo-50 text-indigo-700 border border-indigo-200">
                                    Dosen / Admin
                                </span>
                            @elseif($user->role === 'superadmin')
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-purple-50 text-purple-700 border border-purple-200">
                                    Superadmin
                                </span>
                            @else
                                <span class="px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                    Mahasiswa
                                </span>
                            @endif
                        </td>
                        <td class="py-3.5 px-4 text-simpra-muted">
                            {{ $user->created_at?->format('d M Y') ?? '-' }}
                        </td>
                        <td class="py-3.5 px-4 text-right">
                            @if($user->id !== auth()->id())
                                <button type="button"
                                        wire:click="confirmDeleteUser({{ $user->id }})"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-xl text-xs font-bold text-rose-600 bg-rose-50 hover:bg-rose-600 hover:text-white border border-rose-200 transition-all duration-200 active:scale-95 shadow-xs cursor-pointer"
                                        title="Hapus Pengguna">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    <span>Hapus</span>
                                </button>
                            @else
                                <span class="text-xs text-simpra-muted italic">Akun Anda</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="py-8 text-center text-simpra-muted">Tidak ada data ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div>{{ $users->links() }}</div>

    <!-- MODAL DELETE USER (KODE VERIFIKASI REFRESH 12 DETIK) -->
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
                    <div class="flex items-center gap-2 text-rose-600 font-extrabold text-base">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/></svg>
                        <span>Hapus Pengguna</span>
                    </div>
                    <button type="button" x-on:click="open = false" class="text-simpra-muted hover:text-simpra-navy cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                <div class="space-y-3">
                    <p class="text-xs text-simpra-navy leading-relaxed">
                        Anda akan menghapus akun <span class="font-extrabold text-rose-600">{{ $deletingUserName }}</span> dari sistem. Tindakan ini tidak dapat dibatalkan.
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
                            wire:click="deleteUser" 
                            wire:loading.attr="disabled"
                            class="px-4 py-2 bg-rose-600 hover:bg-rose-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer disabled:opacity-50">
                        Hapus Permanen
                    </button>
                </div>

            </div>
        </div>
    </div>
</div>