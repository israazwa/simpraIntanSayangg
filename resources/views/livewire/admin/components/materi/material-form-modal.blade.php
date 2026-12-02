<div>
    <!-- CONTAINER MODAL DENGAN ALPINE JS -->
    <div x-data="{ 
            open: @entangle('isOpen'),
            mediaType: @entangle('media_type'),
            rawContent: @entangle('content'),
            pdfDataUrl: null,
            isDragging: false,

            handlePdfSelect(event) {
                const file = event.target ? event.target.files[0] : event;
                if (file && file.type === 'application/pdf') {
                    const reader = new FileReader();
                    reader.onload = (e) => { this.pdfDataUrl = e.target.result; };
                    reader.readAsDataURL(file);
                }
            },

            parseMarkdown(str) {
                if (!str) return '<i class=\'text-slate-400\'>Belum ada teks materi yang ditulis.</i>';

                // 1. PARSER TABEL MARKDOWN
                const tableRegex = /((?:\|[^\n]+\|\r?\n?)+)/g;

                let html = str.replace(tableRegex, (match) => {
                    const rows = match.trim().split(/\r?\n/);
                    if (rows.length < 2) return match;

                    let tableHtml = '<div class=\'overflow-x-auto my-3\'><table class=\'w-full text-xs text-left text-slate-700 border-collapse border border-slate-200 rounded-xl overflow-hidden\'>';
                    let isHeader = true;

                    rows.forEach((row) => {
                        let trimmedRow = row.trim();
                        if (/^\|(?:\s*:?-+:?\s*\|)+$/.test(trimmedRow)) return;

                        const cells = trimmedRow
                            .split('|')
                            .slice(1, -1)
                            .map(cell => cell.trim().replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;'));

                        if (cells.length === 0) return;

                        if (isHeader) {
                            tableHtml += '<thead class=\'bg-slate-100 text-slate-900 font-bold border-b border-slate-200\'><tr>';
                            cells.forEach(cell => {
                                tableHtml += `<th class=\'px-3 py-2 border-r border-slate-200 last:border-r-0\'>${cell}</th>`;
                            });
                            tableHtml += '</tr></thead><tbody>';
                            isHeader = false;
                        } else {
                            tableHtml += '<tr class=\'border-b border-slate-100 hover:bg-slate-50/80\'>';
                            cells.forEach(cell => {
                                tableHtml += `<td class=\'px-3 py-2 border-r border-slate-100 last:border-r-0\'>${cell}</td>`;
                            });
                            tableHtml += '</tr>';
                        }
                    });

                    tableHtml += '</tbody></table></div>';
                    return tableHtml;
                });

                // 2. PARSER ELEMEN BARIS MARKDOWN
                let lines = html.split('\n');
                let inTable = false;
                
                html = lines.map(line => {
                    if (line.includes('<div class=\'overflow-x-auto')) inTable = true;
                    
                    let processedLine = line;
                    if (!inTable) {
                        processedLine = line
                            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
                            .replace(/^### (.*$)/gim, '<h3 class=\'text-sm font-extrabold text-slate-900 my-1\'>$1</h3>')
                            .replace(/^## (.*$)/gim, '<h2 class=\'text-base font-black text-slate-900 my-1.5\'>$1</h2>')
                            .replace(/^# (.*$)/gim, '<h1 class=\'text-lg font-black text-slate-900 my-2\'>$1</h1>')
                            .replace(/\*\*(.*?)\*\*/g, '<strong>$1</strong>')
                            .replace(/\*(.*?)\*/g, '<em>$1</em>')
                            .replace(/^> (.*$)/gim, '<blockquote class=\'border-l-2 border-violet-500 pl-2 italic text-slate-600 bg-slate-100/60 my-1 py-0.5\'>$1</blockquote>')
                            .replace(/^\- (.*$)/gim, '<li class=\'ml-4 list-disc\'>$1</li>');
                    }

                    if (line.includes('</table></div>')) inTable = false;
                    
                    return processedLine;
                }).join('<br>');

                // 3. CODE BLOCK MARKDOWN
                html = html.replace(/```([\s\S]*?)```/g, '<pre class=\'bg-slate-900 text-slate-100 p-2 rounded-lg font-mono text-[11px] overflow-x-auto my-1\'><code>$1</code></pre>');

                return html;
            }
        }" 
        x-effect="if(!open) pdfDataUrl = null;"
        x-show="open" 
        x-cloak
        class="fixed inset-0 z-50 overflow-y-auto">
        
        <!-- BACKDROP OVERLAY -->
        <div class="fixed inset-0 bg-slate-900/40 backdrop-blur-xs" x-on:click="$wire.closeModal()"></div>

        <div class="min-h-screen px-4 flex items-center justify-center py-6">
            <div class="bg-white w-full max-w-5xl p-6 rounded-3xl border border-slate-100 shadow-2xl relative z-10 space-y-4">
                
                <!-- HEADER MODAL -->
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <h3 class="text-base font-extrabold text-slate-900">
                            {{ $materialId ? 'Edit Modul Materi' : 'Tambah Modul Materi Baru' }}
                        </h3>
                        <p class="text-xs text-slate-400">Isi formulir di sebelah kiri untuk melihat preview tampilan modul di sebelah kanan.</p>
                    </div>
                    <button type="button" x-on:click="$wire.closeModal()" wire:loading.attr="disabled" class="text-slate-400 hover:text-slate-700 cursor-pointer disabled:opacity-50">✕</button>
                </div>

                <!-- FORM BUNGKUS DUA KOLOM -->
                <form wire:submit.prevent="save" class="space-y-4">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
                        
                        <!-- SISI KIRI: INPUT FORMULIR (6 KOLOM) -->
                        <div class="lg:col-span-6 space-y-4 pr-1 max-h-[68vh] overflow-y-auto">
                            
                            <!-- JUDUL MATERI -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Judul Materi <span class="text-rose-500">*</span></label>
                                <input wire:model.live.debounce.150ms="title" type="text" placeholder="Masukkan judul materi..." class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none" required />
                                @error('title') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- DESKRIPSI SINGKAT -->
                            <div>
                                <label class="block text-xs font-bold text-slate-800 mb-1">Deskripsi Ringkasan</label>
                                <textarea wire:model.live.debounce.150ms="description" rows="2" placeholder="Gambaran umum modul ini..." class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-xl text-xs text-slate-900 focus:bg-white focus:outline-none"></textarea>
                                @error('description') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                            </div>

                            <!-- PILIHAN TIPE MEDIA UTAMA (SLIDING PILL VERSI TEMA SENADA & KONTRAS) -->
                            <div class="space-y-1.5 pt-2 border-t border-slate-100">
                                <label class="block text-xs font-bold text-slate-800">Media Utama Modul</label>
                                
                                <div class="relative flex bg-violet-950/80 p-1.5 rounded-2xl select-none border border-violet-900/60 shadow-inner">
                                    <!-- SLIDING PILL WHITE TERANG TERHADAP BACKGROUND UNGU TUA -->
                                    <div class="absolute top-1.5 bottom-1.5 w-[calc(25%-6px)] bg-white rounded-xl shadow-md shadow-violet-950/40 transition-transform duration-300 ease-out"
                                         :class="{
                                             'translate-x-0': mediaType === 'pdf',
                                             'translate-x-full': mediaType === 'image',
                                             'translate-x-[200%]': mediaType === 'youtube',
                                             'translate-x-[300%]': mediaType === 'none'
                                         }"></div>

                                    <button type="button" 
                                            wire:click="$set('media_type', 'pdf')" 
                                            :class="mediaType === 'pdf' ? 'text-violet-950 font-black' : 'text-violet-200/80 hover:text-white font-bold'"
                                            class="relative z-10 w-1/4 py-2 text-xs rounded-xl transition-colors duration-200 cursor-pointer text-center">
                                        PDF
                                    </button>

                                    <button type="button" 
                                            wire:click="$set('media_type', 'image')" 
                                            :class="mediaType === 'image' ? 'text-violet-950 font-black' : 'text-violet-200/80 hover:text-white font-bold'"
                                            class="relative z-10 w-1/4 py-2 text-xs rounded-xl transition-colors duration-200 cursor-pointer text-center">
                                        Gambar
                                    </button>

                                    <button type="button" 
                                            wire:click="$set('media_type', 'youtube')" 
                                            :class="mediaType === 'youtube' ? 'text-violet-950 font-black' : 'text-violet-200/80 hover:text-white font-bold'"
                                            class="relative z-10 w-1/4 py-2 text-xs rounded-xl transition-colors duration-200 cursor-pointer text-center">
                                        YouTube
                                    </button>

                                    <button type="button" 
                                            wire:click="$set('media_type', 'none')" 
                                            :class="mediaType === 'none' ? 'text-violet-950 font-black' : 'text-violet-200/80 hover:text-white font-bold'"
                                            class="relative z-10 w-1/4 py-2 text-xs rounded-xl transition-colors duration-200 cursor-pointer text-center">
                                        Hanya Teks
                                    </button>
                                </div>
                            </div>

                            <!-- DROPZONE UNTUK PDF -->
                            @if($media_type === 'pdf')
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Berkas PDF <span class="text-rose-500">*</span></label>
                                    
                                    <div x-data="{
                                            dropFile(e) {
                                                isDragging = false;
                                                const file = e.dataTransfer.files[0];
                                                if (file && file.type === 'application/pdf') {
                                                    $wire.upload('mediaFile', file);
                                                    handlePdfSelect(file);
                                                }
                                            }
                                        }"
                                        @dragover.prevent="isDragging = true"
                                        @dragleave.prevent="isDragging = false"
                                        @drop.prevent="dropFile($event)"
                                        @click="$refs.pdfInput.click()"
                                        :class="isDragging ? 'border-violet-500 bg-violet-50/80 scale-[1.01]' : 'border-slate-300 bg-slate-50/50 hover:bg-slate-100/70 hover:border-slate-400'"
                                        class="border-2 border-dashed rounded-2xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2 group">
                                        
                                        <input x-ref="pdfInput" 
                                            wire:model="mediaFile" 
                                            @change="handlePdfSelect($event)" 
                                            type="file" 
                                            accept="application/pdf" 
                                            class="hidden" />

                                        <div class="w-10 h-10 rounded-xl bg-violet-100 text-violet-600 flex items-center justify-center group-hover:scale-110 transition shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/></svg>
                                        </div>

                                        <div class="space-y-0.5">
                                            <p class="text-xs font-bold text-slate-700">Tarik & Lepas file PDF ke sini, atau <span class="text-violet-600 underline">Cari Berkas</span></p>
                                            <p class="text-[10px] text-slate-400">Format dokumen PDF (Maksimal 20MB)</p>
                                        </div>
                                    </div>

                                    @if($existingFilePath && !$mediaFile)
                                        <p class="text-[10px] text-emerald-600 font-bold mt-1">✓ File PDF tersimpan sebelumnya.</p>
                                    @endif
                                    @error('mediaFile') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <!-- DROPZONE UNTUK GAMBAR -->
                            @if($media_type === 'image')
                                <div class="space-y-1">
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Unggah Gambar (JPG/PNG/WebP) <span class="text-rose-500">*</span></label>

                                    <div x-data="{
                                            dropFile(e) {
                                                isDragging = false;
                                                const file = e.dataTransfer.files[0];
                                                if (file && file.type.startsWith('image/')) {
                                                    $wire.upload('mediaFile', file);
                                                }
                                            }
                                        }"
                                        @dragover.prevent="isDragging = true"
                                        @dragleave.prevent="isDragging = false"
                                        @drop.prevent="dropFile($event)"
                                        @click="$refs.imageInput.click()"
                                        :class="isDragging ? 'border-violet-500 bg-violet-50/80 scale-[1.01]' : 'border-slate-300 bg-slate-50/50 hover:bg-slate-100/70 hover:border-slate-400'"
                                        class="border-2 border-dashed rounded-2xl p-4 text-center cursor-pointer transition-all flex flex-col items-center justify-center gap-2 group">
                                        
                                        <input x-ref="imageInput" 
                                            wire:model="mediaFile" 
                                            type="file" 
                                            accept="image/*" 
                                            class="hidden" />

                                        <div class="w-10 h-10 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center group-hover:scale-110 transition shrink-0">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            </svg>
                                        </div>

                                        <div class="space-y-0.5">
                                            <p class="text-xs font-bold text-slate-700">Tarik & Lepas berkas gambar ke sini, atau <span class="text-emerald-600 underline">Cari Gambar</span></p>
                                            <p class="text-[10px] text-slate-400">Mendukung format PNG, JPG, JPEG, WebP</p>
                                        </div>
                                    </div>

                                    @if($existingFilePath && !$mediaFile)
                                        <p class="text-[10px] text-emerald-600 font-bold mt-1">✓ Gambar tersimpan sebelumnya.</p>
                                    @endif
                                    @error('mediaFile') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <!-- INPUT YOUTUBE LINK -->
                            @if($media_type === 'youtube')
                                <div class="p-3 bg-slate-50 border border-slate-200 rounded-xl space-y-1">
                                    <label class="block text-xs font-bold text-slate-800 mb-1">Link Video YouTube <span class="text-rose-500">*</span></label>
                                    <input wire:model.live.debounce.200ms="youtube_url" type="url" placeholder="https://www.youtube.com/watch?v=..." class="w-full py-2 px-3 bg-white border border-slate-200 rounded-xl text-xs text-slate-900 focus:outline-none" />
                                    @error('youtube_url') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                                </div>
                            @endif

                            <!-- EDITOR TEKS KONTEN MARKDOWN -->
                            <div x-data="{
                                insertMarkdown(syntaxBefore, syntaxAfter = '') {
                                    let el = $refs.editor;
                                    let start = el.selectionStart;
                                    let end = el.selectionEnd;
                                    let textVal = el.value;
                                    let selected = textVal.substring(start, end);
                                    let replacement = syntaxBefore + (selected || 'teks') + syntaxAfter;
                                    el.value = textVal.substring(0, start) + replacement + textVal.substring(end);
                                    el.dispatchEvent(new Event('input'));
                                    el.focus();
                                }
                            }" class="space-y-1 pt-2 border-t border-slate-100">
                                
                                <div class="flex items-center justify-between">
                                    <label class="block text-xs font-bold text-slate-800">Teks Konten (Markdown)</label>
                                    <span class="text-[10px] text-slate-400 font-semibold">Toolbar Format</span>
                                </div>

                                <div class="flex items-center gap-1 p-1.5 bg-slate-100 rounded-t-xl border border-slate-200 text-xs font-bold text-slate-600 overflow-x-auto">
                                    <button type="button" x-on:click="insertMarkdown('**', '**')" class="px-2 py-1 rounded hover:bg-white hover:text-slate-900 cursor-pointer" title="Tebal"><b>B</b></button>
                                    <button type="button" x-on:click="insertMarkdown('*', '*')" class="px-2 py-1 rounded hover:bg-white hover:text-slate-900 cursor-pointer" title="Miring"><i>I</i></button>
                                    <button type="button" x-on:click="insertMarkdown('### ')" class="px-2 py-1 rounded hover:bg-white hover:text-slate-900 cursor-pointer" title="Sub-Judul">H3</button>
                                    <button type="button" x-on:click="insertMarkdown('- ')" class="px-2 py-1 rounded hover:bg-white hover:text-slate-900 cursor-pointer" title="List Point">• List</button>
                                    <button type="button" x-on:click="insertMarkdown('```\n', '\n```')" class="px-2 py-1 rounded hover:bg-white hover:text-slate-900 cursor-pointer" title="Blok Kode">&lt;/&gt;</button>
                                    <button type="button" x-on:click="insertMarkdown('> ')" class="px-2 py-1 rounded hover:bg-white hover:text-slate-900 cursor-pointer" title="Kutipan">“”</button>
                                </div>

                                <textarea x-ref="editor" wire:model.live.debounce.150ms="content" rows="6" placeholder="Tuliskan isi materi pembelajaran di sini menggunakan sintaks Markdown..." class="w-full py-2 px-3 bg-slate-50 border border-slate-200 rounded-b-xl text-xs text-slate-900 font-mono focus:bg-white focus:outline-none"></textarea>
                                @error('content') <span class="text-[10px] text-rose-500 font-bold block mt-1">{{ $message }}</span> @enderror
                            </div>

                        </div>

                        <!-- SISI KANAN: REAL-TIME PREVIEW TAMPILAN SISWA (6 KOLOM) -->
                        <div class="lg:col-span-6 bg-slate-50/70 p-4 rounded-2xl border border-slate-200/80 space-y-4 max-h-[68vh] overflow-y-auto">
                            
                            <div class="flex items-center justify-between border-b border-slate-200/80 pb-2">
                                <span class="text-xs font-black text-slate-800 uppercase tracking-wider">Preview Tampilan Siswa</span>
                                <span class="px-2 py-0.5 rounded-md text-[10px] font-bold bg-violet-100 text-violet-700">Live Preview</span>
                            </div>

                            <!-- PREVIEW TITEL & DESKRIPSI -->
                            <div class="space-y-1">
                                <h4 class="text-sm font-black text-slate-900">{{ $title ?: 'Judul Modul Materi' }}</h4>
                                <p class="text-xs text-slate-500">{{ $description ?: 'Deskripsi atau ringkasan materi akan muncul di sini...' }}</p>
                            </div>

                            <!-- PREVIEW MEDIA UTAMA -->
                            <div class="space-y-1 pt-2 border-t border-slate-200/60">
                                <span class="text-[11px] font-bold text-slate-600 block">Preview Media:</span>

                                <!-- 1. YOUTUBE PREVIEW -->
                                @if($media_type === 'youtube')
                                    <div>
                                        @if($this->youtube_embed_url)
                                            <div class="aspect-video w-full rounded-xl overflow-hidden border border-slate-200 shadow-xs">
                                                <iframe src="{{ $this->youtube_embed_url }}" class="w-full h-full" frameborder="0" allowfullscreen></iframe>
                                            </div>
                                        @else
                                            <div class="p-6 text-center border border-dashed border-slate-300 rounded-xl bg-white text-slate-400 text-xs">
                                                Masukkan URL YouTube yang valid di sebelah kiri untuk melihat video preview.
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <!-- 2. GAMBAR PREVIEW -->
                                @if($media_type === 'image')
                                    <div>
                                        @if($mediaFile)
                                            <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-950/5 shadow-xs p-2 flex items-center justify-center max-h-64">
                                                <img src="{{ $mediaFile->temporaryUrl() }}" class="max-h-60 w-auto max-w-full object-contain rounded-lg" />
                                            </div>
                                        @elseif($existingFilePath)
                                            <div class="rounded-xl overflow-hidden border border-slate-200 bg-slate-950/5 shadow-xs p-2 flex items-center justify-center max-h-64">
                                                <img src="{{ str_starts_with($existingFilePath, 'http') ? $existingFilePath : asset('storage/' . ltrim($existingFilePath, '/')) }}" 
                                                    class="max-h-60 w-auto max-w-full object-contain rounded-lg" 
                                                    onerror="this.onerror=null; this.src='https://placehold.co/600x400?text=Gambar+Tidak+Ditemukan';" />
                                            </div>
                                        @else
                                            <div class="p-6 text-center border border-dashed border-slate-300 rounded-xl bg-white text-slate-400 text-xs">
                                                Pilih atau unggah gambar untuk melihat preview.
                                            </div>
                                        @endif
                                    </div>
                                @endif

                                <!-- 3. PREVIEW DOKUMEN PDF -->
                                @if($media_type === 'pdf')
                                    <div>
                                        <div class="w-full h-96 rounded-2xl overflow-hidden border border-slate-200 bg-slate-100 shadow-xs flex items-center justify-center relative">
                                            
                                            <!-- A. JIKA ADA FILE BARU DIUNGGAH -->
                                            <template x-if="pdfDataUrl">
                                                <iframe :src="pdfDataUrl" class="w-full h-full border-none block" frameborder="0"></iframe>
                                            </template>

                                            <!-- B. JIKA EDIT FILE LAMA DARI DATABASE -->
                                            <template x-if="!pdfDataUrl && '{{ $existingFilePath }}'">
                                                <iframe src="{{ str_starts_with($existingFilePath, 'http') ? $existingFilePath : asset('storage/' . ltrim($existingFilePath, '/')) }}" class="w-full h-full border-none block" frameborder="0"></iframe>
                                            </template>

                                            <!-- C. JIKA BELUM ADA PDF TERPILIH -->
                                            <div x-show="!pdfDataUrl && !'{{ $existingFilePath }}'" class="text-center p-6 text-slate-400 text-xs space-y-1">
                                                <svg class="w-10 h-10 text-slate-300 mx-auto mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                                <p class="font-bold text-slate-600">Belum ada file PDF yang dipilih</p>
                                                <p class="text-[11px]">Unggah berkas PDF di sebelah kiri untuk melihat tampilan dokumen.</p>
                                            </div>

                                        </div>
                                    </div>
                                @endif

                                <!-- 4. TANPA MEDIA -->
                                @if($media_type === 'none')
                                    <div>
                                        <div class="p-3 bg-white rounded-xl border border-slate-200 text-xs text-slate-400 text-center">
                                            Modul ini diset tanpa media (Hanya Teks Markdown).
                                        </div>
                                    </div>
                                @endif
                            </div>

                            <!-- PREVIEW TEKS MARKDOWN TER-RENDER -->
                            <div class="space-y-1 pt-3 border-t border-slate-200/60">
                                <span class="text-[11px] font-bold text-slate-600 block">Preview Isi Teks (Markdown):</span>
                                <div class="p-4 bg-white rounded-2xl border border-slate-200 text-xs text-slate-800 leading-relaxed prose max-w-none"
                                    x-html="parseMarkdown(rawContent)">
                                </div>
                            </div>

                        </div>

                    </div>

                    <!-- FOOTER TOMBOL SUBMIT DENGAN LOADING STATE -->
                    <div class="flex justify-end gap-2 border-t border-slate-100 pt-3">
                        <button type="button" x-on:click="$wire.closeModal()" class="px-4 py-2 bg-slate-100 text-slate-700 font-bold text-xs rounded-xl hover:bg-slate-200 cursor-pointer">Batal</button>
                        
                        <button type="submit" 
                                wire:loading.attr="disabled" 
                                wire:target="save"
                                class="px-5 py-2.5 bg-indigo-600 hover:bg-indigo-700 text-white font-bold text-xs rounded-xl shadow-md cursor-pointer disabled:opacity-75 disabled:cursor-wait flex items-center gap-2">
                            
                            <svg wire:loading wire:target="save" class="animate-spin w-4 h-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>

                            <span wire:loading.remove wire:target="save">
                                {{ $materialId ? 'Simpan Perubahan' : 'Tambah Modul Materi' }}
                            </span>
                            <span wire:loading wire:target="save">
                                {{ $materialId ? 'Menyimpan...' : 'Menambahkan...' }}
                            </span>
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</div>