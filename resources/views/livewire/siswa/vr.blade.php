<div style="background-color: #F8F5FF; min-height: 100vh;" class="w-full py-6 px-4 sm:px-6 lg:px-8 font-sans">
    <div class="max-w-7xl mx-auto space-y-6">

        @if($availableModules->count() > 1)
            <div class="bg-white rounded-2xl border border-slate-200 px-5 py-3.5 shadow-xs flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                <span style="color: #1E1B4B;" class="text-xs font-extrabold">Pilih Modul Praktikum VR</span>
                <select wire:model.live="selectedModuleId"
                        style="border-color: #CBD5E1; color: #1E1B4B;"
                        class="py-2 px-3.5 bg-white border rounded-xl text-xs font-bold focus:outline-none focus:border-violet-600 cursor-pointer">
                    @foreach($availableModules as $mod)
                        <option value="{{ $mod->id }}">{{ $mod->title }}</option>
                    @endforeach
                </select>
            </div>
        @endif

        @if(!empty($vrModule))
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                <div class="lg:col-span-8 flex flex-col">
                    <livewire:siswa.components.vr.vr-viewer-card
                        :vr-url="$vrUrl"
                        :step="$vrModule"
                        :is-started="$isVrStarted"
                        wire:key="vr-viewer-{{ $selectedModuleId }}-{{ $isVrStarted ? '1' : '0' }}" />
                </div>

                <div class="lg:col-span-4 flex flex-col">
                    <livewire:siswa.components.vr.module-step-list
                        :steps="$steps"
                        wire:key="vr-module-step-list-{{ $selectedModuleId }}" />
                </div>
            </div>
        @else
            <div style="border-color: #E2E8F0;" class="bg-white rounded-3xl border p-10 text-center shadow-xs">
                <h2 style="color: #1E1B4B;" class="text-base font-extrabold">Belum Ada Modul VR Aktif</h2>
                <p class="text-xs text-slate-500 mt-1">Silakan hubungi dosen atau administrator untuk mengaktifkan modul praktikum WebVR.</p>
            </div>
        @endif

        <div>
            <livewire:siswa.components.vr.integrated-flow-bar
                :flows="$integratedFlows"
                wire:key="vr-flow-bar" />
        </div>

    </div>
</div>