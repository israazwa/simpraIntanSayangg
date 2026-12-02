<?php

namespace App\Livewire\Superadmin\Users\Feature;

use App\Mail\SuperadminDbExportOtpMail;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Symfony\Component\HttpFoundation\StreamedResponse;

class UserExportToolbar extends Component
{
    public string $exportRole = '';
    public bool $isPrintModalOpen = false;
    public bool $isDbModalOpen = false;
    public string $dbConfirmInput = '';
    public bool $otpSent = false;
    public array $notifiedEmails = [];
    public ?int $otpExpiresAtTimestamp = null;

    private function getOtpCacheKey(): string
    {
        return 'superadmin_db_export_otp_' . Auth::id();
    }

    public function getFilteredUsersProperty()
    {
        return User::query()
            ->with(['university', 'enrolledClasses'])
            ->when($this->exportRole !== '', function ($q) {
                $q->where('role', $this->exportRole);
            })
            ->orderBy('role', 'asc')
            ->orderBy('name', 'asc')
            ->get();
    }

    public function exportUsersExcel(): StreamedResponse
    {
        Gate::authorize('access-superadmin');

        $users = $this->filteredUsers;
        $roleLabel = $this->exportRole !== '' ? strtoupper($this->exportRole) : 'SEMUA-ROLE';
        $filename = 'Data-Users-SIMPRA-' . $roleLabel . '-' . now()->format('Ymd-His') . '.xls';

        return response()->streamDownload(function () use ($users, $roleLabel) {
            echo "\xEF\xBB\xBF";
            echo '<html xmlns:x="urn:schemas-microsoft-com:office:excel">';
            echo '<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8" /></head>';
            echo '<body>';
            echo '<table border="1" cellspacing="0" cellpadding="6">';
            echo '<thead>';
            echo '<tr><th colspan="8" style="background-color:#1E1B4B;color:#FFFFFF;font-size:14px;font-weight:bold;text-align:left;">LAPORAN DATA PENGGUNA SIMPRA (' . htmlspecialchars($roleLabel) . ') - ' . now()->format('d M Y H:i') . '</th></tr>';
            echo '<tr style="background-color:#EDE9FE;color:#1E1B4B;font-weight:bold;">
                    <th>No</th>
                    <th>Nama Lengkap</th>
                    <th>Email</th>
                    <th>NIDN / NIM</th>
                    <th>Peran (Role)</th>
                    <th>Perguruan Tinggi</th>
                    <th>Terdaftar di Kelas</th>
                    <th>Tanggal Daftar</th>
                  </tr>';
            echo '</thead><tbody>';

            foreach ($users as $index => $u) {
                $kelasList = ($u->enrolledClasses && $u->enrolledClasses->isNotEmpty())
                    ? $u->enrolledClasses->pluck('name')->implode(', ')
                    : '-';
                $univName = $u->university->name ?? '-';
                $createdAt = $u->created_at ? $u->created_at->format('d-m-Y H:i') : '-';

                echo '<tr>';
                echo '<td>' . ($index + 1) . '</td>';
                echo '<td>' . htmlspecialchars((string) $u->name) . '</td>';
                echo '<td>' . htmlspecialchars((string) $u->email) . '</td>';
                echo '<td style="mso-number-format:\@;">' . htmlspecialchars((string) ($u->nidn ?? '-')) . '</td>';
                echo '<td>' . htmlspecialchars(strtoupper((string) $u->role)) . '</td>';
                echo '<td>' . htmlspecialchars((string) $univName) . '</td>';
                echo '<td>' . htmlspecialchars((string) $kelasList) . '</td>';
                echo '<td>' . htmlspecialchars($createdAt) . '</td>';
                echo '</tr>';
            }

            echo '</tbody></table>';
            echo '</body></html>';
        }, $filename, [
            'Content-Type' => 'application/vnd.ms-excel; charset=utf-8',
            'Cache-Control' => 'max-age=0',
        ]);
    }

    public function openPrintPreview(): void
    {
        Gate::authorize('access-superadmin');
        $this->isPrintModalOpen = true;
    }

    public function openDbExportModal(): void
    {
        Gate::authorize('access-superadmin');

        $this->resetValidation('dbConfirmInput');
        $this->dbConfirmInput = '';
        $this->isDbModalOpen = true;

        $existingOtp = Cache::get($this->getOtpCacheKey());
        if ($existingOtp && isset($existingOtp['expires_at']) && now()->timestamp < $existingOtp['expires_at']) {
            $this->otpSent = true;
            $this->notifiedEmails = $existingOtp['emails'] ?? [];
            $this->otpExpiresAtTimestamp = $existingOtp['expires_at'];
        } else {
            $this->sendDbExportOtp();
        }
    }

    public function closeDbExportModal(): void
    {
        $this->resetValidation('dbConfirmInput');
        $this->dbConfirmInput = '';
        $this->isDbModalOpen = false;
    }

    public function sendDbExportOtp(): void
    {
        Gate::authorize('access-superadmin');

        $this->resetValidation('dbConfirmInput');

        $superadminEmails = User::query()
            ->where('role', 'superadmin')
            ->whereNotNull('email')
            ->pluck('email')
            ->filter()
            ->unique()
            ->values()
            ->all();

        if (empty($superadminEmails)) {
            $this->addError('dbConfirmInput', 'Tidak ditemukan email superadmin yang terdaftar untuk menerima kode verifikasi.');
            return;
        }

        $otpCode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $expiresAt = now()->addMinutes(5);
        $requester = Auth::user();

        try {
            foreach ($superadminEmails as $email) {
                Mail::to($email)->send(new SuperadminDbExportOtpMail(
                    otpCode: $otpCode,
                    requesterName: (string) ($requester->name ?? 'Superadmin'),
                    requesterEmail: (string) ($requester->email ?? '-'),
                    expiresAtFormatted: $expiresAt->format('H:i:s')
                ));
            }
        } catch (\Throwable $e) {
            $this->otpSent = false;
            $this->addError('dbConfirmInput', 'Gagal mengirim email kode verifikasi. Periksa konfigurasi SMTP server.');
            return;
        }

        Cache::put($this->getOtpCacheKey(), [
            'hash' => Hash::make($otpCode),
            'expires_at' => $expiresAt->timestamp,
            'emails' => $superadminEmails,
        ], $expiresAt);

        $this->otpSent = true;
        $this->notifiedEmails = $superadminEmails;
        $this->otpExpiresAtTimestamp = $expiresAt->timestamp;
        $this->dbConfirmInput = '';
    }

    public function exportDatabaseSql(): ?StreamedResponse
    {
        Gate::authorize('access-superadmin');

        $inputCode = preg_replace('/\s+/', '', trim($this->dbConfirmInput));

        if ($inputCode === '') {
            $this->addError('dbConfirmInput', 'Masukkan 6 digit kode verifikasi yang dikirim ke email Superadmin.');
            return null;
        }

        $cachedOtp = Cache::get($this->getOtpCacheKey());

        if (!$cachedOtp || !isset($cachedOtp['expires_at']) || now()->timestamp >= $cachedOtp['expires_at']) {
            Cache::forget($this->getOtpCacheKey());
            $this->otpSent = false;
            $this->otpExpiresAtTimestamp = null;
            $this->addError('dbConfirmInput', 'Kode verifikasi telah kedaluwarsa (batas 5 menit). Klik "Kirim Ulang Kode" untuk mendapatkan kode baru.');
            return null;
        }

        if (!Hash::check($inputCode, $cachedOtp['hash'])) {
            $this->addError('dbConfirmInput', 'Kode verifikasi tidak sesuai. Periksa kembali email Superadmin.');
            return null;
        }

        Cache::forget($this->getOtpCacheKey());
        $this->resetValidation('dbConfirmInput');
        $this->dbConfirmInput = '';
        $this->otpSent = false;
        $this->otpExpiresAtTimestamp = null;
        $this->isDbModalOpen = false;

        $dbName = DB::connection()->getDatabaseName();
        $filename = 'Backup-DB-' . $dbName . '-' . now()->format('Ymd-His') . '.sql';

        return response()->streamDownload(function () use ($dbName) {
            $pdo = DB::connection()->getPdo();

            echo "-- ==========================================================\n";
            echo "-- SIMPRA DATABASE BACKUP (PURE PHP PDO STREAM)\n";
            echo "-- Database : `{$dbName}`\n";
            echo "-- Waktu    : " . now()->toDateTimeString() . "\n";
            echo "-- ==========================================================\n\n";
            echo "SET NAMES utf8mb4;\n";
            echo "SET FOREIGN_KEY_CHECKS = 0;\n\n";

            $tablesStmt = $pdo->query('SHOW FULL TABLES WHERE Table_type = "BASE TABLE"');
            $tables = $tablesStmt->fetchAll(\PDO::FETCH_COLUMN);

            foreach ($tables as $table) {
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $table)) {
                    continue;
                }

                echo "-- ----------------------------------------------------------\n";
                echo "-- Struktur tabel `{$table}`\n";
                echo "-- ----------------------------------------------------------\n";
                echo "DROP TABLE IF EXISTS `{$table}`;\n";

                $createStmt = $pdo->query("SHOW CREATE TABLE `{$table}`")->fetch(\PDO::FETCH_ASSOC);
                $createSql = $createStmt['Create Table'] ?? array_values($createStmt)[1] ?? '';
                echo $createSql . ";\n\n";

                $dataStmt = $pdo->query("SELECT * FROM `{$table}`");
                $rowCount = 0;

                while ($row = $dataStmt->fetch(\PDO::FETCH_ASSOC)) {
                    if ($rowCount === 0) {
                        echo "-- Data untuk tabel `{$table}`\n";
                    }

                    $columns = array_map(fn($col) => "`{$col}`", array_keys($row));
                    $values = array_map(function ($val) use ($pdo) {
                        if ($val === null) {
                            return 'NULL';
                        }
                        if (is_int($val) || is_float($val)) {
                            return (string) $val;
                        }
                        return $pdo->quote((string) $val);
                    }, array_values($row));

                    echo "INSERT INTO `{$table}` (" . implode(', ', $columns) . ") VALUES (" . implode(', ', $values) . ");\n";
                    $rowCount++;

                    if ($rowCount % 250 === 0) {
                        flush();
                    }
                }

                if ($rowCount > 0) {
                    echo "\n";
                }
            }

            echo "SET FOREIGN_KEY_CHECKS = 1;\n";
        }, $filename, [
            'Content-Type' => 'application/sql; charset=utf-8',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    public function render()
    {
        return view('livewire.superadmin.users.feature.user-export-toolbar');
    }
}