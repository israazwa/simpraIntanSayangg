<div class="min-h-screen bg-simpra-bg py-8 px-4 sm:px-6 lg:px-8 font-sans text-simpra-navy"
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

    <div x-show="toast.show"
         x-transition
         class="fixed bottom-6 right-6 z-50 flex items-center gap-3 px-5 py-3.5 rounded-2xl shadow-2xl text-white font-semibold text-xs border border-white/20"
         :class="toast.type === 'success' ? 'bg-emerald-600' : 'bg-rose-600'"
         x-cloak>
        <span x-text="toast.message"></span>
    </div>

    <div class="max-w-7xl mx-auto space-y-6">
        <div class="bg-simpra-card p-6 rounded-3xl border border-simpra-line shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-extrabold uppercase tracking-wider bg-simpra-badge text-simpra-purple-dark border border-simpra-purple/20">
                    Manajemen Modul WebVR
                </span>
                <h1 class="text-2xl font-black text-simpra-navy mt-1.5">Pengaturan Modul & Langkah VR</h1>
                <p class="text-xs text-simpra-muted mt-0.5">Kelola tautan simulasi WebVR, URL materi pendukung, serta panduan langkah praktikum berbasis Markdown.</p>
            </div>

            <button type="button"
                    x-data="{ clicking: false }"
                    x-on:click="clicking = true; $dispatch('open-vr-module-form'); setTimeout(() => clicking = false, 350)"
                    :disabled="clicking"
                    style="background-color: #4f46e5; color: #ffffff;"
                    class="inline-flex items-center justify-center gap-2 px-5 py-2.5 hover:opacity-95 border border-indigo-800 text-xs font-extrabold rounded-xl shadow-sm transition active:scale-95 cursor-pointer disabled:opacity-60">
                <svg x-show="!clicking" class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M12 4v16m8-8H4"/>
                </svg>
                <svg x-show="clicking" x-cloak class="w-4 h-4 animate-spin shrink-0" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="3"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
                <span x-text="clicking ? 'Membuka Form...' : 'Tambah Modul VR'"></span>
            </button>
        </div>
        <livewire:superadmin.components.vr-setting.module-list />
        <livewire:superadmin.components.vr-setting.vr-preview-panel />
        <livewire:superadmin.components.vr-setting.module-form-modal />
        <livewire:superadmin.components.vr-setting.step-manager-modal />
    </div>
</div>