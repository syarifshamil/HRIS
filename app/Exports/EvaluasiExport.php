<?php

namespace App\Exports;

use App\Models\EvaluasiKinerja;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class EvaluasiExport implements FromView, ShouldAutoSize, WithEvents
{
    protected $evaluasi;
    protected $filterBulan;
    
    public function __construct($evaluasi, $filterBulan = null)
    {
        $this->evaluasi = $evaluasi;
        $this->filterBulan = $filterBulan ? Carbon::parse($filterBulan)->format('F-Y') : null;
    }

    public function view(): View
    {
        return view('evaluasi-kinerja.excel', [
            'evaluasi' => $this->evaluasi,
            'filterBulan' => $this->filterBulan,
        ]);
    }

    public function registerEvents(): array
    {
        $jmlData = $this->evaluasi->count() + 3;
        return [
            AfterSheet::class    => function (AfterSheet $event) use ($jmlData) {
                $cellRange = 'A3:I3';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(10)->setBold(true);

                $event->sheet->getDelegate()->getStyle($cellRange)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->setStartColor(new \PhpOffice\PhpSpreadsheet\Style\Color('ADFF2F'));

                $event->sheet->getStyle('A3:I' . $jmlData)->applyFromArray([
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
