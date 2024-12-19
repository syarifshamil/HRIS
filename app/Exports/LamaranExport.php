<?php

namespace App\Exports;

use App\Models\Lamaran;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class LamaranExport implements FromView, ShouldAutoSize, WithEvents
{
    protected $lamaran;
    protected $startDate;
    protected $endDate;
    public function __construct($lamaran, $startDate = null, $endDate = null)
    {
        $this->lamaran = $lamaran;
        $this->startDate = $startDate ? $startDate->format('d F Y') : null;
        $this->endDate = $endDate ? $endDate->format('d F Y') : null;
    }

    public function view(): View
    {
        return view('lamaran.excel', [
            'lamaran' => $this->lamaran,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ]);
    }

    public function registerEvents(): array
    {
        $jmlData = $this->lamaran->count() + 3;
        return [
            AfterSheet::class    => function (AfterSheet $event) use ($jmlData) {
                $cellRange = 'A3:H3';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(10)->setBold(true);

                $event->sheet->getDelegate()->getStyle($cellRange)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->setStartColor(new \PhpOffice\PhpSpreadsheet\Style\Color('ADFF2F'));

                $event->sheet->getStyle('A3:H' . $jmlData)->applyFromArray([
                    'borders' => [
                        'allBorders' => [
                            'borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN,
                            'color' => ['argb' => '000000'],
                        ],
                    ],
                ]);
            },
        ];
    }
}
