<?php

namespace App\Exports;

use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\FromCollection;

class SantriExport implements FromCollection
{
    protected $kelas;

    public function __construct(Kelas $kelas)
    {
        $this->kelas = $kelas;
    }

    public function collection()
    {
        return $this->kelas->santris()->select('nama', 'nisn', 'gender')->get();
    }
}
