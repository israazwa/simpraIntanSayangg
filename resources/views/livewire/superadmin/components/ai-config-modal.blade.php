<div>
    @if($showModal)
        <div class="fixed inset-0 z-50 overflow-y-auto">
            <div class="fixed inset-0 bg-slate-950/60 backdrop-blur-xs transition-opacity" wire:click="closeModal"></div>

            <div class="min-h-screen px-4 flex items-center justify-center relative z-10 py-10">
                <div class="bg-white w-full max-w-2xl p-6 sm:p-8 rounded-3xl border border-slate-200 shadow-2xl space-y-6">
                    <div class="flex items-center justify-between border-b border-slate-100 pb-4">
                        <h3 class="text-base font-extrabold text-slate-900">
                            {{ $isEdit ? 'Edit Konfigurasi AI' : 'Tambah Konfigurasi AI Baru' }}
                        </h3>
                        <button type="button" wire:click="closeModal" class="text-slate-400 hover:text-slate-600 transition cursor-pointer">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                        </button>
                    </div>

                    <form wire:submit.prevent="save" class="space-y-4">
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-700">Nama Konfigurasi</label>
                                <input type="text" wire:model="name" placeholder="Misal: Gemini Pro Utama" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-violet-600 focus:outline-none transition">
                                @error('name') <span class="text-[10px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-700">Provider API</label>
                                <select wire:model="provider" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-violet-600 focus:outline-none transition">
                                    <option value="gemini">Google Gemini</option>
                                    <option value="openai">OpenAI (ChatGPT)</option>
                                    <option value="anthropic">Anthropic Claude</option>
                                    <option value="ollama">Ollama / Local LLM</option>
                                    <option value="custom_api">Custom API Endpoint</option>
                                </select>
                                @error('provider') <span class="text-[10px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-700">Model Name</label>
                                <input type="text" wire:model="model_name" placeholder="Misal: gemini-1.5-pro / gpt-4o" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-violet-600 focus:outline-none transition font-mono">
                                @error('model_name') <span class="text-[10px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-700">Status Keaktifan</label>
                                <select wire:model="status" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-violet-600 focus:outline-none transition font-semibold">
                                    <option value="standby">Standby</option>
                                    <option value="active">Active (Aktifkan)</option>
                                </select>
                                @error('status') <span class="text-[10px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">API Key</label>
                            <input type="password" wire:model="api_key" placeholder="Kosongkan jika tidak ingin mengubah API Key" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-violet-600 focus:outline-none transition font-mono">
                            @error('api_key') <span class="text-[10px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                        </div>

                        <div class="space-y-1">
                            <label class="block text-xs font-bold text-slate-700">Custom API Endpoint (Opsional)</label>
                            <input type="url" wire:model="api_endpoint" placeholder="https://api.openai.com/v1 atau Local Host" class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-violet-600 focus:outline-none transition font-mono">
                            @error('api_endpoint') <span class="text-[10px] text-rose-500 font-semibold">{{ $message }}</span> @enderror
                        </div>

                        <div class="pt-2 border-t border-slate-100 space-y-4">
                            <span class="text-xs font-extrabold text-violet-700 block uppercase tracking-wider">Parameter Konfigurasi (JSON Anti Out-of-Topic)</span>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-700">System Instruction / Prompt Guard</label>
                                <textarea wire:model="system_instruction" rows="3" placeholder="Instruksi spesifik agar AI hanya menjawab seputar SIMPRA & Anatomi Biomedis..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-violet-600 focus:outline-none transition leading-relaxed"></textarea>
                            </div>

                            <div class="grid grid-cols-3 gap-3">
                                <div class="space-y-1">
                                    <label class="block text-[11px] font-bold text-slate-700">Temperature</label>
                                    <input type="number" step="0.1" wire:model="temperature" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-center font-mono">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-[11px] font-bold text-slate-700">Top P</label>
                                    <input type="number" step="0.1" wire:model="top_p" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-center font-mono">
                                </div>
                                <div class="space-y-1">
                                    <label class="block text-[11px] font-bold text-slate-700">Max Tokens</label>
                                    <input type="number" wire:model="max_tokens" class="w-full px-3 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs text-center font-mono">
                                </div>
                            </div>

                            <div class="space-y-1">
                                <label class="block text-xs font-bold text-slate-700">Fallback Message (Pesan Penolakan Out-of-Topic)</label>
                                <input type="text" wire:model="fallback_message" placeholder="Maaf, saya hanya menjawab materi SIMPRA..." class="w-full px-3.5 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs focus:bg-white focus:border-violet-600 focus:outline-none transition">
                            </div>
                        </div>

                        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-100">
                            <button type="button" wire:click="closeModal" class="px-5 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 font-bold text-xs rounded-xl transition cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" class="px-5 py-2.5 bg-violet-600 hover:bg-violet-700 text-white font-bold text-xs rounded-xl shadow-xs transition cursor-pointer">
                                Simpan Konfigurasi
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endif
</div>