<div x-data="{
        openExportMenu: false,
        printReport() {
            const area = document.getElementById('printable-users-area');
            if (!area) return;

            const printWindow = window.open('', '_blank', 'width=1100,height=800');
            if (!printWindow) {
                alert('Pop-up diblokir browser. Izinkan pop-up untuk mencetak PDF.');
                return;
            }

            printWindow.document.open();
            printWindow.document.write(`
                <!DOCTYPE html>
                <html>
                <head>
                    <meta charset='utf-8'>
                    <title>Laporan Data Users SIMPRA</title>
                    <style>
                        * { box-sizing: border-box; }
                        body { font-family: Arial, Helvetica, sans-serif; color: #0f172a; margin: 20px; font-size: 11px; }
                        .header { display: flex; justify-content: space-between; align-items: flex-end; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 14px; }
                        .header h2 { margin: 0 0 4px 0; font-size: 15px; text-transform: uppercase; }
                        .header p { margin: 0; color: #334155; font-size: 11px; }
                        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
                        th, td { border: 1px solid #64748b; padding: 6px 8px; text-align: left; vertical-align: top; }
                        th { background-color: #e2e8f0; color: #0f172a; font-weight: bold; text-transform: uppercase; font-size: 10px; }
                        tr:nth-child(even) td { background-color: #f8fafc; }
                        @media print {
                            @page { size: A4 landscape; margin: 12mm; }
                        }
                    </style>
                </head>
                <body>
                    ${area.innerHTML}
                </body>
                </html>
            `);
            printWindow.document.close();
            printWindow.focus();
            setTimeout(() => {
                printWindow.print();
            }, 350);
        }
     }"
     class="flex flex-wrap items-center gap-2.5 font-sans">

    <select wire:model.live="exportRole"
            class="px-3.5 py-2 bg-white border-2 border-slate-300 rounded-xl text-xs font-extrabold text-slate-900 shadow-xs focus:border-indigo-700 focus:outline-none cursor-pointer">
        <option value="">Cetak: Semua Role</option>
        <option value="superadmin">Hanya Superadmin</option>
        <option value="dosen">Hanya Dosen</option>
        <option value="siswa">Hanya Mahasiswa</option>
    </select>

    <div class="relative">
        <button type="button"
                @click="openExportMenu = !openExportMenu"
                @click.outside="openExportMenu = false"
                style="background-color: #4f46e5; color: #ffffff;"
                class="inline-flex items-center gap-2 px-4 py-2 hover:opacity-95 text-xs font-extrabold rounded-xl shadow-sm border border-indigo-800 transition cursor-pointer">
            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
            </svg>
            <span>Cetak Users</span>
            <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="openExportMenu ? 'rotate-180' : ''" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M19 9l-7 7-7-7"/>
            </svg>
        </button>

        <div x-show="openExportMenu"
             x-transition
             x-cloak
             class="absolute right-0 mt-2 w-60 bg-white rounded-2xl border-2 border-slate-300 shadow-2xl z-50 overflow-hidden py-1.5">
            <div class="px-3.5 py-1.5 bg-slate-100 border-b border-slate-200">
                <span class="text-[10px] font-black uppercase tracking-wider text-slate-700">Pilih Format Cetak</span>
            </div>

            <button type="button"
                    wire:click="openPrintPreview"
                    wire:loading.attr="disabled"
                    wire:target="openPrintPreview"
                    x-on:click="setTimeout(() => openExportMenu = false, 100)"
                    class="w-full px-4 py-3 text-left text-xs font-extrabold text-slate-900 hover:bg-rose-50 flex items-center justify-between transition cursor-pointer disabled:opacity-50 border-b border-slate-100">
                <span class="flex items-center gap-2.5">
                    <span style="background-color: #e11d48; color: #ffffff;" class="px-2 py-1 rounded-lg font-mono text-[10px] font-black shadow-2xs">PDF</span>
                    <span>Cetak / Simpan PDF</span>
                </span>
                <svg wire:loading wire:target="openPrintPreview" class="w-4 h-4 animate-spin text-rose-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
            </button>

            <button type="button"
                    wire:click="exportUsersExcel"
                    wire:loading.attr="disabled"
                    wire:target="exportUsersExcel"
                    x-on:click="setTimeout(() => openExportMenu = false, 100)"
                    class="w-full px-4 py-3 text-left text-xs font-extrabold text-slate-900 hover:bg-emerald-50 flex items-center justify-between transition cursor-pointer disabled:opacity-50">
                <span class="flex items-center gap-2.5">
                    <span style="background-color: #059669; color: #ffffff;" class="px-2 py-1 rounded-lg font-mono text-[10px] font-black shadow-2xs">XLS</span>
                    <span>Export Excel (.xls)</span>
                </span>
                <svg wire:loading wire:target="exportUsersExcel" class="w-4 h-4 animate-spin text-emerald-600" fill="none" viewBox="0 0 24 24">
                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                </svg>
            </button>
        </div>
    </div>

    <button type="button"
            wire:click="openDbExportModal"
            wire:loading.attr="disabled"
            wire:target="openDbExportModal"
            style="background-color: #0f172a; color: #ffffff;"
            class="inline-flex items-center gap-2 px-4 py-2 hover:opacity-95 text-xs font-extrabold rounded-xl shadow-sm border border-slate-700 transition cursor-pointer disabled:opacity-50">
        <svg wire:loading.remove wire:target="openDbExportModal" class="w-4 h-4 text-amber-400 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
        </svg>
        <svg wire:loading wire:target="openDbExportModal" class="w-4 h-4 animate-spin text-amber-400 shrink-0" fill="none" viewBox="0 0 24 24">
            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
        </svg>
        <span wire:loading.remove wire:target="openDbExportModal">Export DB (.SQL)</span>
        <span wire:loading wire:target="openDbExportModal">Mengirim OTP...</span>
    </button>

    @if($isPrintModalOpen)
        <div class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-5xl rounded-3xl border-2 border-slate-300 shadow-2xl overflow-hidden flex flex-col max-h-[90vh]">
                <div class="px-6 py-4 bg-slate-100 border-b border-slate-300 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-black text-slate-900">Pratinjau Cetak PDF - Daftar Pengguna ({{ $this->filteredUsers->count() }} User)</h3>
                        <p class="text-[11px] font-medium text-slate-600">Klik tombol merah <strong>Cetak / Simpan PDF</strong> di sebelah kanan untuk membuka dialog cetak PDF.</p>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <button type="button"
                                x-on:click="printReport()"
                                style="background-color: #e11d48; color: #ffffff;"
                                class="inline-flex items-center gap-2 px-5 py-2.5 hover:opacity-90 text-xs font-extrabold rounded-xl shadow-md border border-rose-800 transition cursor-pointer">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                            </svg>
                            <span>Cetak / Simpan PDF</span>
                        </button>

                        <button type="button"
                                wire:click="$set('isPrintModalOpen', false)"
                                wire:loading.attr="disabled"
                                wire:target="isPrintModalOpen"
                                style="background-color: #334155; color: #ffffff;"
                                class="inline-flex items-center gap-1.5 px-4 py-2.5 hover:opacity-90 text-xs font-extrabold rounded-xl shadow-sm transition cursor-pointer">
                            <span>Tutup</span>
                        </button>
                    </div>
                </div>

                <div id="printable-users-area" class="p-6 overflow-y-auto bg-white text-slate-900">
                    <div class="header mb-4 border-b-2 border-slate-900 pb-3 flex items-center justify-between">
                        <div>
                            <h2 class="text-base font-black text-slate-900 uppercase">Laporan Data Pengguna Platform SIMPRA</h2>
                            <p class="text-xs text-slate-700">Filter Role: <strong>{{ $exportRole !== '' ? strtoupper($exportRole) : 'SEMUA ROLE' }}</strong> | Total: <strong>{{ $this->filteredUsers->count() }} Pengguna</strong></p>
                        </div>
                        <div class="text-right text-[11px] text-slate-700 font-mono font-bold">
                            Dicetak: {{ now()->format('d M Y, H:i') }} WIB
                        </div>
                    </div>

                    <table class="w-full text-left border-collapse border border-slate-400 text-[11px]">
                        <thead>
                            <tr class="bg-slate-200 text-slate-900 font-extrabold uppercase">
                                <th class="border border-slate-400 px-2.5 py-2 text-center w-10">No</th>
                                <th class="border border-slate-400 px-3 py-2">Nama Lengkap</th>
                                <th class="border border-slate-400 px-3 py-2">Email</th>
                                <th class="border border-slate-400 px-2.5 py-2">Role</th>
                                <th class="border border-slate-400 px-3 py-2">Perguruan Tinggi</th>
                                <th class="border border-slate-400 px-3 py-2">Kelas Terdaftar</th>
                                <th class="border border-slate-400 px-2.5 py-2">Terdaftar</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($this->filteredUsers as $idx => $usr)
                                <tr class="odd:bg-white even:bg-slate-50">
                                    <td class="border border-slate-400 px-2.5 py-1.5 text-center font-bold">{{ $idx + 1 }}</td>
                                    <td class="border border-slate-400 px-3 py-1.5 font-bold text-slate-900">{{ $usr->name }}</td>
                                    <td class="border border-slate-400 px-3 py-1.5 font-mono text-slate-800">{{ $usr->email }}</td>
                                    <td class="border border-slate-400 px-2.5 py-1.5 font-extrabold uppercase text-slate-900">{{ $usr->role }}</td>
                                    <td class="border border-slate-400 px-3 py-1.5 text-slate-800">{{ $usr->university->name ?? '-' }}</td>
                                    <td class="border border-slate-400 px-3 py-1.5 text-slate-800">
                                        {{ ($usr->enrolledClasses && $usr->enrolledClasses->isNotEmpty()) ? $usr->enrolledClasses->pluck('name')->implode(', ') : '-' }}
                                    </td>
                                    <td class="border border-slate-400 px-2.5 py-1.5 font-mono text-slate-800">{{ $usr->created_at?->format('d/m/Y') ?? '-' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @endif

    @if($isDbModalOpen)
        <div x-data="{
                expiresAt: @entangle('otpExpiresAtTimestamp'),
                remaining: 0,
                timer: null,
                updateCountdown() {
                    if (!this.expiresAt) {
                        this.remaining = 0;
                        return;
                    }
                    const diff = Math.floor(this.expiresAt - (Date.now() / 1000));
                    this.remaining = diff > 0 ? diff : 0;
                },
                formatTime() {
                    const m = String(Math.floor(this.remaining / 60)).padStart(2, '0');
                    const s = String(this.remaining % 60).padStart(2, '0');
                    return m + ':' + s;
                },
                init() {
                    this.updateCountdown();
                    this.timer = setInterval(() => this.updateCountdown(), 1000);
                }
             }"
             x-on:destroy="clearInterval(timer)"
             class="fixed inset-0 z-50 overflow-y-auto bg-slate-950/70 backdrop-blur-xs flex items-center justify-center p-4">
            <div class="bg-white w-full max-w-md p-6 rounded-3xl border-2 border-slate-300 shadow-2xl space-y-4">
                <div class="flex items-center justify-between border-b border-slate-200 pb-3">
                    <div class="flex items-center gap-2 text-slate-900 font-black text-sm">
                        <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                        </svg>
                        <span>Verifikasi Email Export Database (.SQL)</span>
                    </div>
                    <button type="button"
                            wire:click="closeDbExportModal"
                            wire:loading.attr="disabled"
                            wire:target="closeDbExportModal"
                            class="text-slate-600 hover:text-slate-900 cursor-pointer disabled:opacity-50">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>

                @if($otpSent)
                    <div class="p-3.5 bg-indigo-50 border border-indigo-200 rounded-2xl text-[11px] text-slate-800 space-y-1.5">
                        <div class="flex items-center justify-between gap-2">
                            <span class="font-extrabold text-indigo-950">Kode OTP Terkirim ke Email Superadmin:</span>
                            <span x-show="remaining > 0"
                                  x-text="formatTime()"
                                  class="px-2 py-0.5 rounded-md bg-indigo-700 text-white font-mono font-black text-[11px]"></span>
                            <span x-show="remaining === 0"
                                  x-cloak
                                  class="px-2 py-0.5 rounded-md bg-rose-600 text-white font-mono font-black text-[10px]">KEDALUWARSA</span>
                        </div>
                        <ul class="list-disc pl-4 font-mono text-[11px] text-slate-700 space-y-0.5">
                            @foreach($notifiedEmails as $mailAddr)
                                <li>{{ $mailAddr }}</li>
                            @endforeach
                        </ul>
                        <p class="text-[10px] text-slate-600 pt-0.5">
                            Kode verifikasi 6 digit berlaku selama <strong>5 menit</strong> sejak dikirim.
                        </p>
                    </div>
                @endif

                <form wire:submit.prevent="exportDatabaseSql" class="space-y-4">
                    <div>
                        <div class="flex items-center justify-between mb-1">
                            <label class="block text-xs font-extrabold text-slate-800">
                                Masukkan Kode Verifikasi (6 Digit):
                            </label>
                            <button type="button"
                                    wire:click="sendDbExportOtp"
                                    wire:loading.attr="disabled"
                                    wire:target="sendDbExportOtp"
                                    class="text-[11px] font-extrabold text-indigo-700 hover:text-indigo-900 underline cursor-pointer disabled:opacity-50 inline-flex items-center gap-1">
                                <svg wire:loading wire:target="sendDbExportOtp" class="w-3 h-3 animate-spin" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                                </svg>
                                <span wire:loading.remove wire:target="sendDbExportOtp">Kirim Ulang Kode</span>
                                <span wire:loading wire:target="sendDbExportOtp">Mengirim...</span>
                            </button>
                        </div>

                        <input type="text"
                               wire:model="dbConfirmInput"
                               inputmode="numeric"
                               maxlength="6"
                               placeholder="000000"
                               class="w-full px-3.5 py-2.5 bg-white border-2 border-slate-300 rounded-xl text-center text-base font-mono font-black tracking-[0.45em] text-slate-900 focus:border-indigo-700 focus:outline-none" />
                        @error('dbConfirmInput')
                            <span class="text-[11px] font-bold text-rose-600 mt-1 block">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="flex items-center justify-end gap-2.5 pt-1">
                        <button type="button"
                                wire:click="closeDbExportModal"
                                wire:loading.attr="disabled"
                                wire:target="closeDbExportModal"
                                class="px-4 py-2 bg-white hover:bg-slate-100 text-slate-900 border-2 border-slate-300 text-xs font-extrabold rounded-xl transition cursor-pointer disabled:opacity-50">
                            Batal
                        </button>

                        <button type="submit"
                                wire:loading.attr="disabled"
                                wire:target="exportDatabaseSql"
                                style="background-color: #0f172a; color: #ffffff;"
                                class="inline-flex items-center gap-2 px-4 py-2 hover:opacity-90 text-xs font-extrabold rounded-xl shadow-sm transition cursor-pointer disabled:opacity-50">
                            <svg wire:loading wire:target="exportDatabaseSql" class="w-3.5 h-3.5 animate-spin text-amber-400" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v3a5 5 0 00-5 5H4z"></path>
                            </svg>
                            <span wire:loading.remove wire:target="exportDatabaseSql">Verifikasi & Unduh (.SQL)</span>
                            <span wire:loading wire:target="exportDatabaseSql">Memverifikasi...</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>