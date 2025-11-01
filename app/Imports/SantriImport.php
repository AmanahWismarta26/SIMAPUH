<?php

namespace App\Imports;

use App\Models\Santri;
use App\Models\Kelas;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class SantriImport implements ToModel, WithHeadingRow
{
    protected $kelas;

    public function __construct(Kelas $kelas)
    {
        $this->kelas = $kelas;
    }

    public function model(array $row)
    {
        return new Santri([
            'nama' => $row['nama'],
            'nisn' => $row['nisn'],
            'gender' => $row['gender'],
            'kelas_id' => $this->kelas->id,
        ]);
    }
}
