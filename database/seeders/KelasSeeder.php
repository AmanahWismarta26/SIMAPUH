<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kelas;
use App\Models\Tingkatan;
use App\Models\Periode;

class KelasSeeder extends Seeder
{
    public function run(): void
    {
        $tingkatan = Tingkatan::first();
        $periode = Periode::where('is_active', true)->first();

        if (!$tingkatan || !$periode) {
            echo "Periode atau Tingkatan belum tersedia.\n";
            return;
        }

        $kelasList = ['7A'];

        foreach ($kelasList as $kelas) {
            Kelas::create([
                'nama_kelas' => $kelas,
                'tingkatan_id' => $tingkatan->id,
                'periode_id' => $periode->id,
            ]);
        }
    }
}