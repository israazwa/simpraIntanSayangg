<?php

namespace App\Livewire\Superadmin\Components\ChatLogs;

use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\On;
use Livewire\Component;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Color;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Csv;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class ExportChatLogsModal extends Component
{
    public bool $isOpen = false;
    public string $format = 'xlsx';
    public string $search = '';
    public string $topic = 'all';
    public string $scope = 'all';
    public string $days = '30';

    #[On('open-chat-export-modal')]
    public function open(string $search = '', string $topic = 'all', string $scope = 'all', string $days = '30'): void
    {
        $this->search = $search;
        $this->topic = $topic;
        $this->scope = $scope;
        $this->days = $days;
        $this->isOpen = true;
    }

    public function close(): void
    {
        $this->isOpen = false;
    }

    public function export()
    {
        $spreadsheet = new Spreadsheet();
        $primaryColor = '1E1B4B';

        $sheetStats = $spreadsheet->getActiveSheet();
        $sheetStats->setTitle('Statistik_Tren_AI');

        $sheetStats->setCellValue('A1', 'LAPORAN STATISTIK & TREN PENGGUNAAN AI SIMPRA');
        $sheetStats->getStyle('A1')->getFont()->setSize(13)->setBold(true)->setColor(new Color($primaryColor));
        $sheetStats->setCellValue('A2', 'Dicetak pada: ' . date('d F Y H:i') . ' WIB');

        $topicQuery = DB::table('ai_chat_messages')
            ->where('role', 'user')
            ->whereNotNull('topic_tag');

        if ($this->days !== 'all' && is_numeric($this->days)) {
            $topicQuery->where('created_at', '>=', now()->subDays((int) $this->days));
        }

        $topicStats = $topicQuery
            ->selectRaw('topic_tag, COUNT(*) as total_pertanyaan, SUM(CASE WHEN is_quick_prompt = 1 THEN 1 ELSE 0 END) as via_quick_prompt')
            ->groupBy('topic_tag')
            ->orderByDesc('total_pertanyaan')
            ->get();

        $statHeaders = ['No', 'Topik Materi', 'Total Pertanyaan', 'Via Quick Prompt', 'Pertanyaan Organik'];
        foreach ($statHeaders as $idx => $h) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $sheetStats->setCellValue($col . '4', $h);
            $sheetStats->getStyle($col . '4')->getFont()->setBold(true)->setColor(new Color('FFFFFF'));
            $sheetStats->getStyle($col . '4')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($primaryColor);
        }

        $r = 5;
        foreach ($topicStats as $i => $item) {
            $organik = (int) $item->total_pertanyaan - (int) $item->via_quick_prompt;
            $sheetStats->setCellValue('A' . $r, $i + 1);
            $sheetStats->setCellValue('B' . $r, $item->topic_tag);
            $sheetStats->setCellValue('C' . $r, (int) $item->total_pertanyaan);
            $sheetStats->setCellValue('D' . $r, (int) $item->via_quick_prompt);
            $sheetStats->setCellValue('E' . $r, $organik);
            $r++;
        }

        foreach (range('A', 'E') as $c) {
            $sheetStats->getColumnDimension($c)->setAutoSize(true);
        }

        $sheetLogs = $spreadsheet->createSheet();
        $sheetLogs->setTitle('Transkrip_Percakapan');

        $logHeaders = [
            'No',
            'ID Sesi',
            'NIM',
            'Nama Mahasiswa',
            'Email',
            'Peran',
            'Topik Materi',
            'Isi Pesan',
            'Provider',
            'Model AI',
            'Quick Prompt',
            'Di Luar Konteks (OOS)',
            'Error',
            'Latensi (ms)',
            'Waktu Kirim',
        ];

        foreach ($logHeaders as $idx => $h) {
            $col = Coordinate::stringFromColumnIndex($idx + 1);
            $sheetLogs->setCellValue($col . '1', $h);
            $sheetLogs->getStyle($col . '1')->getFont()->setBold(true)->setColor(new Color('FFFFFF'));
            $sheetLogs->getStyle($col . '1')->getFill()->setFillType(Fill::FILL_SOLID)->getStartColor()->setARGB($primaryColor);
        }

        $msgQuery = DB::table('ai_chat_messages as m')
            ->join('users as u', 'm.user_id', '=', 'u.id')
            ->select([
                'm.session_id',
                'u.nim',
                'u.name',
                'u.email',
                'm.role',
                'm.topic_tag',
                'm.content',
                'm.provider',
                'm.model_name',
                'm.is_quick_prompt',
                'm.is_out_of_scope',
                'm.is_error',
                'm.response_time_ms',
                'm.created_at',
            ]);

        if ($this->days !== 'all' && is_numeric($this->days)) {
            $msgQuery->where('m.created_at', '>=', now()->subDays((int) $this->days));
        }

        if ($this->topic !== 'all') {
            $msgQuery->where('m.topic_tag', $this->topic);
        }

        if ($this->scope === 'out_of_scope') {
            $msgQuery->where('m.is_out_of_scope', true);
        } elseif ($this->scope === 'error') {
            $msgQuery->where('m.is_error', true);
        } elseif ($this->scope === 'quick_prompt') {
            $msgQuery->where('m.is_quick_prompt', true);
        }

        if (trim($this->search) !== '') {
            $term = '%' . trim($this->search) . '%';
            $msgQuery->where(function ($q) use ($term) {
                $q->where('u.name', 'like', $term)
                    ->orWhere('u.nim', 'like', $term)
                    ->orWhere('m.content', 'like', $term);
            });
        }

        $rowNum = 2;
        $counter = 1;
        $msgQuery->orderBy('m.session_id', 'desc')
            ->orderBy('m.id', 'asc')
            ->chunk(500, function ($rows) use ($sheetLogs, &$rowNum, &$counter) {
                foreach ($rows as $row) {
                    $sheetLogs->setCellValue('A' . $rowNum, $counter++);
                    $sheetLogs->setCellValue('B' . $rowNum, $row->session_id);
                    $sheetLogs->setCellValue('C' . $rowNum, $row->nim ?: '-');
                    $sheetLogs->setCellValue('D' . $rowNum, $row->name);
                    $sheetLogs->setCellValue('E' . $rowNum, $row->email);
                    $sheetLogs->setCellValue('F' . $rowNum, $row->role === 'user' ? 'Mahasiswa' : 'AI Assistant');
                    $sheetLogs->setCellValue('G' . $rowNum, $row->topic_tag ?: '-');
                    $sheetLogs->setCellValue('H' . $rowNum, $row->content);
                    $sheetLogs->setCellValue('I' . $rowNum, $row->provider ?: '-');
                    $sheetLogs->setCellValue('J' . $rowNum, $row->model_name ?: '-');
                    $sheetLogs->setCellValue('K' . $rowNum, $row->is_quick_prompt ? 'Ya' : 'Tidak');
                    $sheetLogs->setCellValue('L' . $rowNum, $row->is_out_of_scope ? 'Ya' : 'Tidak');
                    $sheetLogs->setCellValue('M' . $rowNum, $row->is_error ? 'Ya' : 'Tidak');
                    $sheetLogs->setCellValue('N' . $rowNum, $row->response_time_ms ?? '-');
                    $sheetLogs->setCellValue('O' . $rowNum, $row->created_at ? Carbon::parse($row->created_at)->format('d-m-Y H:i:s') : '-');
                    $rowNum++;
                }
            });

        for ($c = 1; $c <= 15; $c++) {
            if ($c === 8) {
                $sheetLogs->getColumnDimension('H')->setWidth(55);
                continue;
            }
            $sheetLogs->getColumnDimension(Coordinate::stringFromColumnIndex($c))->setAutoSize(true);
        }

        $baseName = 'Chat_Logs_Analitik_AI_' . date('Ymd_His');

        if ($this->format === 'csv') {
            $writer = new Csv($spreadsheet);
            $fileName = $baseName . '.csv';
            $mime = 'text/csv';
        } else {
            $writer = new Xlsx($spreadsheet);
            $fileName = $baseName . '.xlsx';
            $mime = 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet';
        }

        $tempPath = sys_get_temp_dir() . '/' . $fileName;
        $writer->save($tempPath);

        $this->close();

        return response()->download($tempPath, $fileName, [
            'Content-Type' => $mime,
        ])->deleteFileAfterSend(true);
    }

    public function render()
    {
        return view('livewire.superadmin.components.chat-logs.export-chat-logs-modal');
    }
}