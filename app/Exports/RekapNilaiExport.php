<?php

namespace App\Exports;

use App\Models\{RekapNilai, Kelas, AspekPenilaian, Santri, NilaiSantri};
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class RekapNilaiExport implements FromCollection, WithHeadings
{
    protected $kelasId, $mapelId, $periodeId, $aspeks;

    public function __construct($kelasId, $mapelId, $periodeId)
    {
        $this->kelasId = $kelasId;
        $this->mapelId = $mapelId;
        $this->periodeId = $periodeId;

        $kelas = Kelas::with('tingkatan')->find($kelasId);
        $kelasTingkat = $kelas?->tingkatan?->tingkat ?? null;

        $this->aspeks = AspekPenilaian::where('mapel_id', $mapelId)
            ->where('kelas', $kelasTingkat)
            ->where('periode_id', $periodeId)
            ->get();
    }

    public function collection()
    {
        $santris = Santri::where('kelas_id', $this->kelasId)->get();
        $rekapList = RekapNilai::where('kelas_id', $this->kelasId)
            ->where('mapel_id', $this->mapelId)
            ->where('periode_id', $this->periodeId)
            ->get()
            ->keyBy('santri_id');

        $sortedRekap = $rekapList->sortByDesc('rata_rata')->values();
        $nilaiKe10 = $sortedRekap->get(9)?->rata_rata;

        $ranking = 1;
        $rows = [];

        foreach ($santris as $santri) {
            $nilaiPerAspek = [];

            foreach ($this->aspeks as $aspek) {
                $nilai = NilaiSantri::where('santri_id', $santri->id)
                    ->where('mapel_id', $this->mapelId)
                    ->where('kelas_id', $this->kelasId)
                    ->where('periode_id', $this->periodeId)
                    ->where('aspek_penilaian_id', $aspek->id)
                    ->first();

                $nilaiPerAspek[$aspek->nama_aspek] = $nilai?->nilai;
            }

            $nilaiValid = collect($nilaiPerAspek)->filter(fn($n) => !is_null($n) && $n != 0);
            $aspekTerisi = $nilaiValid->count();

            $rataRata = $rekapList[$santri->id]->rata_rata ?? null;

            if ($rataRata === null) {
                $status = 'Santri tidak memilih mapel ini';
            } elseif ($aspekTerisi < count($this->aspeks)) {
                $status = 'Pending';
            } elseif ($ranking <= 10) {
                $status = 'Terbaik';
            } elseif ($ranking > 10 && $ranking <= 15 && $rataRata == $nilaiKe10) {
                $status = 'Kandidat SPK';
            } else {
                $status = 'Lengkap';
            }

            $row = [
                'Nama Santri' => $santri->nama,
            ];

            foreach ($this->aspeks as $aspek) {
                $nilai = $nilaiPerAspek[$aspek->nama_aspek];
                $row[$aspek->nama_aspek] = is_numeric($nilai) ? number_format($nilai, 2) : '-';
            }

            $row['Rata-rata'] = $rataRata !== null ? number_format($rataRata, 2) : '-';
            $row['Status'] = $status;

            $rows[] = $row;

            if ($rataRata !== null) {
                $ranking++;
            }
        }

        return collect($rows);
    }

    public function headings(): array
    {
        $headings = ['Nama Santri'];
        foreach ($this->aspeks as $aspek) {
            $headings[] = $aspek->nama_aspek;
        }
        $headings[] = 'Rata-rata';
        $headings[] = 'Status';

        return $headings;
    }
}
