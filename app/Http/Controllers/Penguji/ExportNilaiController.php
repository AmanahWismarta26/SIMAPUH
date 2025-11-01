<?php

namespace App\Http\Controllers\Penguji;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Models\{Santri, Mapel, Kelas, Periode, AspekPenilaian, NilaiSantri};
// use PDF;

class ExportNilaiController extends Controller
{
     public function rekap($kelas, $mapel)
    {
        $kelas = Kelas::findOrFail($kelas);
        $mapel = Mapel::findOrFail($mapel);
        $periode = Periode::where('is_aktif', true)->first();

        // Ambil santri kelas ini
        $santris = Santri::where('kelas_id', $kelas->id)->get();

        // Ambil semua aspek
        $aspeks = AspekPenilaian::where('mapel_id', $mapel->id)
                    ->where('tingkatan_id', $kelas->tingkatan_id)
                    ->where('periode_id', $periode?->id)
                    ->get();

        // Ambil semua nilai santri per aspek
        $nilaiSantris = NilaiSantri::whereIn('santri_id', $santris->pluck('id'))
                        ->where('mapel_id', $mapel->id)
                        ->where('periode_id', $periode?->id)
                        ->get()
                        ->groupBy('santri_id');

        $pdf = Pdf::loadView('pdf.rekap-nilai', compact('kelas', 'mapel', 'periode', 'santris', 'aspeks', 'nilaiSantris'))
            ->setPaper('A4', 'landscape');

        return $pdf->stream("rekap-nilai-{$kelas->nama}-{$mapel->nama}.pdf");
    }

    public function detail($santriId, $mapelId)
    {
        $santri = Santri::findOrFail($santriId);
        $mapel = Mapel::findOrFail($mapelId);
        $periode = Periode::latest('id')->first();
        $aspeks = AspekPenilaian::all();

        $nilai = NilaiSantri::where('santri_id', $santriId)
            ->where('mapel_id', $mapelId)
            ->where('periode_id', $periode->id)
            ->get()
            ->keyBy('aspek_penilaian_id');

        $pdf = Pdf::loadView('exports.nilai-per-santri', compact('santri', 'mapel', 'periode', 'aspeks', 'nilai'));
        return $pdf->download("Nilai_{$santri->nama}_{$mapel->nama}.pdf");
    }
}
