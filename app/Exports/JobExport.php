<?php

namespace App\Exports;

use App\Models\Job;
use Carbon\Carbon;
use Illuminate\Contracts\View\View;
use Maatwebsite\Excel\Concerns\FromView;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class JobExport implements FromView, ShouldAutoSize, WithEvents
{
    protected $job;
    protected $startDate;
    protected $endDate;
    public function __construct($job, $startDate = null, $endDate = null)
    {
        $this->job = $job;
        $this->startDate = $startDate ? $startDate->format('d F Y') : null;
        $this->endDate = $endDate ? $endDate->format('d F Y') : null;
    }

    public function view(): View
    {
        return view('job.excel', [
            'job' => $this->job,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
        ]);
    }

    public function registerEvents(): array
    {
        $jmlData = $this->job->count() + 3;
        return [
            AfterSheet::class    => function (AfterSheet $event) use ($jmlData) {
                $cellRange = 'A3:J3';
                $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(10)->setBold(true);

                $event->sheet->getDelegate()->getStyle($cellRange)->getFill()
                    ->setFillType(Fill::FILL_SOLID)
                    ->setStartColor(new \PhpOffice\PhpSpreadsheet\Style\Color('ADFF2F'));

                $event->sheet->getStyle('A3:J' . $jmlData)->applyFromArray([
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
