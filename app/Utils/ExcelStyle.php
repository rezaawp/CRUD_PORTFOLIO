<?php

namespace App\Utils;

use Maatwebsite\Excel\Events\{
    AfterSheet,
    AfterChunk,
    AfterImport,
    BeforeExport,
    BeforeImport,
    BeforeSheet,
    BeforeWriting,
    ImportFailed
};

class ExcelStyle
{
    public static function myStyle($endColName)
    {
        return function (AfterSheet $event) use ($endColName) {
            $cellRange = "A1:" . $endColName . "1"; // All headers
            $event->sheet->getDelegate()->mergeCells($cellRange);
            $event->sheet->getDelegate()->insertNewRowBefore(2);

            // https://laraveldaily.com/post/laravel-excel-export-formatting-and-styling-cells
            // $event->sheet->getDelegate()->getStyle($cellRange)->getFont()->setSize(14);

            // https://www.itsolutionstuff.com/post/laravel-maatwebsite-excel-text-align-center-exampleexample.html

            // buat lagi menggunakan yang namanya resource laravel
            $event->sheet->getDelegate()->getStyle($cellRange)
                ->getAlignment()
                ->setHorizontal('center');

            // $event->sheet->getDelegate()->getStyle('A')
            //     ->getAlignment()
            //     ->setHorizontal('center');


            $event->sheet->getDelegate()->getStyle('A1')->getFont()->setBold(true);
            $event->sheet->getDelegate()->getStyle('A3:' . $endColName . $event->sheet->getDelegate()->getHighestRow())
                ->getBorders()->getAllBorders()->setBorderStyle('hair');
        };
    }
}
