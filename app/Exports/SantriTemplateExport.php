<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class SantriTemplateExport implements FromArray, WithHeadings, WithTitle
{
    /**
     * Data isi awal (contoh satu baris)
     */
    public function array(): array
    {
        return [
            ['Contoh Nama', '1234567890', 'Putra/Putri']
        ];
    }

    /**
     * Header kolom
     */
    public function headings(): array
    {
        return ['nama', 'nisn', 'gender'];
    }

    /**
     * Nama sheet
     */
    public function title(): string
    {
        return 'Template Santri';
    }
}
