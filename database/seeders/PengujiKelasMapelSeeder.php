<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;
use App\Models\Mapel;
use App\Models\Kelas;
use App\Models\Periode;
use Illuminate\Support\Facades\Hash;


class PengujiKelasMapelSeeder extends Seeder
{
    public function run(): void
    {
        // $penguji = User::whereHas('roles', function ($q) {
        //     $q->where('name', 'penguji');
        // })->first();
        $penguji = User::where('email', 'penguji@example.com')->first();


        $mapel = Mapel::first();
        $kelas = Kelas::first();
        $periode = Periode::first();

        if ($penguji && $mapel && $kelas && $periode) {
           DB::table('penguji_mapel_kelas')->insert([
    'user_id'    => $penguji->id,
    'mapel_id'   => $mapel->id,
    'kelas_id'   => $kelas->id,
    'periode_id' => $periode->id,
    'created_at' => now(),
    'updated_at' => now(),
]);

        }
    }
}
