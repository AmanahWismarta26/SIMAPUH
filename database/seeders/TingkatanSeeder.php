<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Tingkatan;
use App\Models\Jenjang;

class TingkatanSeeder extends Seeder
{
    public function run(): void
    {
        // Ambil jenjang berdasarkan nama
        $mts = Jenjang::where('nama', 'MTs')->first();
        $ma = Jenjang::where('nama', 'MA')->first();

        // Pastikan jenjang ditemukan
        if ($mts) {
            Tingkatan::firstOrCreate(
                ['nama' => 'Putra', 'jenjang_id' => $mts->id]
            );
            Tingkatan::firstOrCreate(
                ['nama' => 'Putri', 'jenjang_id' => $mts->id]
            );
        }

        if ($ma) {
            Tingkatan::firstOrCreate(
                ['nama' => 'Putra', 'jenjang_id' => $ma->id]
            );
            Tingkatan::firstOrCreate(
                ['nama' => 'Putri', 'jenjang_id' => $ma->id]
            );
        }
    }
}
