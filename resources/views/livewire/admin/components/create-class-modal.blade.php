<div x-data="{ open: @entangle('isOpen') }" x-show="open" class="fixed inset-0 z-50 overflow-y-auto" x-cloak>
    <div class="fixed inset-0 bg-simpra-navy/40 backdrop-blur-xs" x-on:click="open = false"></div>
    <div class="min-h-screen px-4 flex items-center justify-center">
        <div class="bg-simpra-card w-full max-w-md p-6 rounded-2xl border border-simpra-line shadow-xl relative z-10 space-y-4">
            
            <div class="flex items-center justify-between border-b border-simpra-line pb-3">
                <h3 class="text-base font-extrabold text-simpra-navy">Buat Kelas Baru</h3>
                <button type="button" x-on:click="open = false" class="text-simpra-muted hover:text-simpra-navy cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                </button>
            </div>

            <form wire:submit="save" class="space-y-3">
                <div>
                    <label class="block text-xs font-bold text-simpra-navy mb-1">Nama Kelas <span class="text-red-500">*</span></label>
                    <input wire:model="name" type="text" placeholder="Contoh: Pemrograman Web A" class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple" required />
                    @error('name') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                <div>
                    <label class="block text-xs font-bold text-simpra-navy mb-1">Deskripsi Kelas (Opsional)</label>
                    <textarea wire:model="description" rows="3" placeholder="Tuliskan deskripsi singkat mata kuliah/kelas..." class="w-full py-2 px-3 bg-simpra-bg border border-simpra-border rounded-xl text-xs text-simpra-navy focus:bg-white focus:border-simpra-purple"></textarea>
                    @error('description') <span class="text-[10px] text-red-500 font-semibold">{{ $message }}</span> @enderror
                </div>

                <div class="flex justify-end gap-2 pt-3 border-t border-simpra-line">
                    <button type="button" x-on:click="open = false" class="px-4 py-2 bg-simpra-bg text-simpra-navy font-bold text-xs rounded-xl hover:bg-simpra-line transition cursor-pointer">Batal</button>
                    <button type="submit" wire:loading.attr="disabled" class="px-4 py-2 bg-simpra-purple text-white font-bold text-xs rounded-xl hover:bg-simpra-purple-dark transition cursor-pointer disabled:opacity-50">Simpan Kelas</button>
                </div>
            </form>

        </div>
    </div>
</div>