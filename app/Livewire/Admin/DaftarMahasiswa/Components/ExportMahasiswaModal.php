<?php

namespace App\Livewire\Admin\DaftarMahasiswa\Components;

use App\Mail\ExportMahasiswaMail;
use App\Models\Classes;
use App\Models\Material;
use App\Models\Quiz;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Livewire\Attributes\On;
use Livewire\Component;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportMahasiswaModal extends Component
{
    public bool $isOpen = false;
    public string $format = 'excel';
    public bool $includeProgress = true;

    #[On('openExportModal')]
    public function openModal(): void
    {
        $this->isOpen = true;
    }

    public function closeModal(): void
    {
        $this->isOpen = false;
    }

    public function export()
    {
        $activeClassId = session('active_class_id');
        $currentUser = Auth::user();

        if (!$activeClassId) {
            $this->dispatch('toast-notification', ['type' => 'danger', 'message' => 'Pilih kelas aktif terlebih dahulu!']);
            return;
        }

        $activeClass = Classes::with('dosen:id,name,nidn')->find($activeClassId);
        if (!$activeClass) {
            $this->dispatch('toast-notification', ['type' => 'danger', 'message' => 'Data kelas tidak ditemukan!']);
            return;
        }

        $materialIds = Material::where('class_id', $activeClassId)->pluck('id');
        $quizzes = Quiz::where('class_id', $activeClassId)
            ->where('is_active', true)
            ->orderBy('id', 'asc')
            ->get(['id', 'title']);

        $totalMaterials = $materialIds->count();
        $totalQuizzes = $quizzes->count();
        $totalItems = $totalMaterials + $totalQuizzes;

        $mahasiswaRows = DB::table('users')
            ->join('class_user', function ($join) use ($activeClassId) {
                $join->on('users.id', '=', 'class_user.user_id')
                    ->where('class_user.class_id', '=', $activeClassId);
            })
            ->where('users.role', 'mahasiswa')
            ->select([
                'users.id',
                'users.nim',
                'users.name',
                'users.email',
                'users.created_at as account_created_at',
                'class_user.joined_at',
                'class_user.is_active',
            ])
            ->orderBy('users.name', 'asc')
            ->get();

        $studentIds = $mahasiswaRows->pluck('id')->all();

        $completedMaterialCounts = [];
        if (!empty($studentIds) && $materialIds->isNotEmpty()) {
            $completedMaterialCounts = DB::table('material_progresses')
                ->whereIn('user_id', $studentIds)
                ->whereIn('material_id', $materialIds)
                ->where('is_completed', true)
                ->selectRaw('user_id, COUNT(DISTINCT material_id) as total')
                ->groupBy('user_id')
                ->pluck('total', 'user_id')
                ->all();
        }

        $quizScoresByUser = [];
        if (!empty($studentIds) && $quizzes->isNotEmpty()) {
            $quizIds = $quizzes->pluck('id')->all();
            $attemptRows = DB::table('quiz_attempts')
                ->whereIn('user_id', $studentIds)
                ->whereIn('quiz_id', $quizIds)
                ->selectRaw('user_id, quiz_id, MAX(score) as best_score')
                ->groupBy('user_id', 'quiz_id')
                ->get();

            foreach ($attemptRows as $row) {
                $quizScoresByUser[$row->user_id][$row->quiz_id] = (float) $row->best_score;
            }
        }

        $dosenScanScores = $this->fetchHighestDosenScanScores($studentIds, (int) $activeClassId);

        $enrichedMahasiswa = $mahasiswaRows->map(function ($mhs) use ($quizzes, $completedMaterialCounts, $quizScoresByUser, $dosenScanScores, $totalItems) {
            $userQuizzes = $quizScoresByUser[$mhs->id] ?? [];
            $completedQuizCount = count($userQuizzes);
            $completedMatCount = (int) ($completedMaterialCounts[$mhs->id] ?? 0);
            $completedTotal = $completedMatCount + $completedQuizCount;

            $quizValues = [];
            foreach ($quizzes as $q) {
                $quizValues[$q->id] = array_key_exists($q->id, $userQuizzes)
                    ? round($userQuizzes[$q->id], 2)
                    : null;
            }

            $validQuizScores = array_filter($quizValues, fn($v) => $v !== null);
            $avgQuiz = count($validQuizScores) > 0
                ? round(array_sum($validQuizScores) / count($validQuizScores), 2)
                : null;

            $scanScore = array_key_exists($mhs->id, $dosenScanScores)
                ? round((float) $dosenScanScores[$mhs->id], 2)
                : null;

            return (object) [
                'id' => $mhs->id,
                'nim' => $mhs->nim ?: '-',
                'name' => $mhs->name,
                'email' => $mhs->email,
                'created_at' => $mhs->joined_at
                    ? Carbon::parse($mhs->joined_at)->format('d-m-Y H:i')
                    : ($mhs->account_created_at ? Carbon::parse($mhs->account_created_at)->format('d-m-Y H:i') : '-'),
                'joined_date_short' => $mhs->joined_at
                    ? Carbon::parse($mhs->joined_at)->format('d/m/Y')
                    : ($mhs->account_created_at ? Carbon::parse($mhs->account_created_at)->format('d/m/Y') : '-'),
                'status' => $mhs->is_active ? 'Aktif' : 'Non-Aktif',
                'completed_count' => $completedTotal,
                'total_items' => $totalItems,
                'percentage' => $totalItems > 0 ? round(($completedTotal / $totalItems) * 100, 1) : 0,
                'percentage_ratio' => $totalItems > 0 ? ($completedTotal / $totalItems) : 0,
                'quiz_scores' => $quizValues,
                'avg_quiz' => $avgQuiz,
                'dosen_scan_score' => $scanScore,
            ];
        });

        $safeClassName = preg_replace('/[^A-Za-z0-9_\-]/', '_', $activeClass->name);
        $fileName = 'Daftar_Mahasiswa_' . $safeClassName . '_' . date('Ymd_His');

        try {
            if ($this->format === 'pdf') {
                return $this->processPdfExport($activeClass, $enrichedMahasiswa, $quizzes, $totalItems, $fileName, $currentUser);
            }

            return $this->processSpreadsheetExport($activeClass, $enrichedMahasiswa, $quizzes, $totalItems, $fileName, $this->format, $currentUser);
        } catch (\Exception $e) {
            $this->dispatch('toast-notification', [
                'type' => 'danger',
                'message' => 'Gagal memproses ekspor: ' . $e->getMessage()
            ]);
        }
    }

    private function fetchHighestDosenScanScores(array $studentIds, int $classId): array
    {
        if (empty($studentIds)) {
            return [];
        }

        $candidateTables = [
            ['table' => 'practicum_assessments', 'user_col' => 'user_id', 'score_col' => 'total_score'],
            ['table' => 'practicum_assessments', 'user_col' => 'mahasiswa_id', 'score_col' => 'score'],
            ['table' => 'scan_assessments', 'user_col' => 'user_id', 'score_col' => 'score'],
            ['table' => 'dosen_assessments', 'user_col' => 'mahasiswa_id', 'score_col' => 'nilai'],
        ];

        foreach ($candidateTables as $cfg) {
            if (Schema::hasTable($cfg['table']) && Schema::hasColumn($cfg['table'], $cfg['user_col'])) {
                $scoreColumn = Schema::hasColumn($cfg['table'], $cfg['score_col'])
                    ? $cfg['score_col']
                    : (Schema::hasColumn($cfg['table'], 'score') ? 'score' : (Schema::hasColumn($cfg['table'], 'nilai') ? 'nilai' : null));

                if (!$scoreColumn) {
                    continue;
                }

                $query = DB::table($cfg['table'])
                    ->whereIn($cfg['user_col'], $studentIds)
                    ->whereNotNull($scoreColumn);

                if (Schema::hasColumn($cfg['table'], 'class_id')) {
                    $query->where('class_id', $classId);
                }

                return $query
                    ->selectRaw("{$cfg['user_col']} as uid, MAX({$scoreColumn}) as max_score")
                    ->groupBy($cfg['user_col'])
                    ->pluck('max_score', 'uid')
                    ->all();
            }
        }

        return [];
    }

    private function processSpreadsheetExport($activeClass, $mahasiswaList, $quizzes, $totalItems, $fileName, $format, $currentUser)
    {
        $spreadsheet = new Spreadsheet();

        $sheetDash = $spreadsheet->getActiveSheet();
        $sheetDash->setTitle('Dashboard & Rekap');

        $primaryColor = '1E1B4B';
        $accentColor = '4F46E5';

        $sheetDash->setCellValue('B2', 'REKAPITULASI LAPORAN MAHASISWA, QUIZ & PENILAIAN PRAKTIKUM');
        $sheetDash->getStyle('B2')->getFont()->setName('Segoe UI')->setSize(14)->setBold(true)->setColor(new Color($primaryColor));
        $sheetDash->setCellValue('B3', 'Kelas: ' . $activeClass->name . ' (' . $activeClass->class_code . ') | Tanggal Cetak: ' . date('d F Y H:i'));

        $sheetDash->setCellValue('B5', 'Total Mahasiswa');
        $sheetDash->setCellValue('C5', $mahasiswaList->count());
        $sheetDash->setCellValue('B6', 'Total Item Pembelajaran');
        $sheetDash->setCellValue('C6', $totalItems);
        $sheetDash->setCellValue('B7', 'Jumlah Quiz Aktif');
        $sheetDash->setCellValue('C7', $quizzes->count());
        $sheetDash->getStyle('B5:B7')->getFont()->setBold(true);

        $sheetData = $spreadsheet->createSheet();
        $sheetData->setTitle('Data_Mahasiswa');

        $headers = [
            'No',
            'NIM',
            'Nama Lengkap',
            'Email',
            'Tanggal Bergabung',
            'Status di Kelas',
            'Progress Selesai',
            'Persentase Progress',
        ];

        foreach ($quizzes as $quiz) {
            $headers[] = 'Quiz: ' . $quiz->title;
        }

        $headers[] = 'Rata-Rata Quiz';
        $headers[] = 'Nilai Penilaian Dosen (Tertinggi)';

        foreach ($headers as $i => $text) {
            $colLetter = Coordinate::stringFromColumnIndex($i + 1);
            $sheetData->setCellValue($colLetter . '5', $text);
            $sheetData->getStyle($colLetter . '5')->getFont()->setBold(true)->setColor(new Color('FFFFFF'));
            $sheetData->getStyle($colLetter . '5')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($primaryColor);
            $sheetData->getStyle($colLetter . '5')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER)->setVertical(Alignment::VERTICAL_CENTER);
        }

        $row = 6;
        foreach ($mahasiswaList as $index => $mhs) {
            $colIdx = 1;
            $sheetData->setCellValue(Coordinate::stringFromColumnIndex($colIdx++) . $row, $index + 1);
            $sheetData->setCellValue(Coordinate::stringFromColumnIndex($colIdx++) . $row, $mhs->nim);
            $sheetData->setCellValue(Coordinate::stringFromColumnIndex($colIdx++) . $row, $mhs->name);
            $sheetData->setCellValue(Coordinate::stringFromColumnIndex($colIdx++) . $row, $mhs->email);
            $sheetData->setCellValue(Coordinate::stringFromColumnIndex($colIdx++) . $row, $mhs->created_at);
            $sheetData->setCellValue(Coordinate::stringFromColumnIndex($colIdx++) . $row, $mhs->status);
            $sheetData->setCellValue(Coordinate::stringFromColumnIndex($colIdx++) . $row, $mhs->completed_count . ' / ' . $mhs->total_items);

            $pctCol = Coordinate::stringFromColumnIndex($colIdx++);
            $sheetData->setCellValue($pctCol . $row, $mhs->percentage_ratio);
            $sheetData->getStyle($pctCol . $row)->getNumberFormat()->setFormatCode('0.0%');

            foreach ($quizzes as $quiz) {
                $score = $mhs->quiz_scores[$quiz->id] ?? null;
                $qCol = Coordinate::stringFromColumnIndex($colIdx++);
                $sheetData->setCellValue($qCol . $row, $score !== null ? $score : '-');
            }

            $avgCol = Coordinate::stringFromColumnIndex($colIdx++);
            $sheetData->setCellValue($avgCol . $row, $mhs->avg_quiz !== null ? $mhs->avg_quiz : '-');

            $scanCol = Coordinate::stringFromColumnIndex($colIdx++);
            $sheetData->setCellValue($scanCol . $row, $mhs->dosen_scan_score !== null ? $mhs->dosen_scan_score : '-');
            $sheetData->getStyle($scanCol . $row)->getFont()->setBold(true);

            $row++;
        }

        $totalCols = count($headers);
        $lastColLetter = Coordinate::stringFromColumnIndex($totalCols);
        $lastRow = max(5, $row - 1);

        $sheetData->getStyle("A5:{$lastColLetter}{$lastRow}")
            ->getBorders()
            ->getAllBorders()
            ->setBorderStyle(Border::BORDER_THIN)
            ->getColor()
            ->setARGB('CBD5E1');

        for ($c = 1; $c <= $totalCols; $c++) {
            $sheetData->getColumnDimension(Coordinate::stringFromColumnIndex($c))->setAutoSize(true);
        }

        $spreadsheet->setActiveSheetIndex(1);

        if ($format === 'csv') {
            $writer = new Csv($spreadsheet);
            $fullFileName = $fileName . '.csv';
            $mimeType = 'text/csv';
        } else {
            $writer = new Xlsx($spreadsheet);
            $fullFileName = $fileName . '.xlsx';
            $mimeType = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
        }

        $tempPath = sys_get_temp_dir() . '/' . $fullFileName;
        $writer->save($tempPath);

        if ($currentUser && $currentUser->email) {
            try {
                Mail::to($currentUser->email)->send(
                    new ExportMahasiswaMail($currentUser->name, $activeClass->name, $tempPath, $fullFileName, $mimeType)
                );
            } catch (\Exception $e) {
            }
        }

        $this->closeModal();

        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => 'Berkas berhasil diunduh dan salinan telah dikirim ke email Anda!'
        ]);

        return response()->download($tempPath, $fullFileName, [
            'Content-Type' => $mimeType,
        ])->deleteFileAfterSend(true);
    }

    private function processPdfExport($activeClass, $mahasiswaList, $quizzes, $totalItems, $fileName, $currentUser)
    {
        $pdf = Pdf::loadView('exports.pdf-daftar-mahasiswa', [
            'activeClass' => $activeClass,
            'mahasiswaList' => $mahasiswaList,
            'quizzes' => $quizzes,
            'totalItems' => $totalItems,
        ])->setPaper('a4', 'landscape');

        $fullFileName = $fileName . '.pdf';
        $tempPath = sys_get_temp_dir() . '/' . $fullFileName;
        $pdf->save($tempPath);

        if ($currentUser && $currentUser->email) {
            try {
                Mail::to($currentUser->email)->send(
                    new ExportMahasiswaMail($currentUser->name, $activeClass->name, $tempPath, $fullFileName, 'application/pdf')
                );
            } catch (\Exception $e) {
            }
        }

        $this->closeModal();

        $this->dispatch('toast-notification', [
            'type' => 'success',
            'message' => 'Berkas PDF berhasil diunduh dan salinan telah dikirim ke email Anda!'
        ]);

        return response()->download($tempPath, $fullFileName, [
            'Content-Type' => 'application/pdf',
        ])->deleteFileAfterSend(true);
    }

    public function render()
    {
        return view('livewire.admin.daftar-mahasiswa.components.export-mahasiswa-modal');
    }
}