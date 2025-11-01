<?php

namespace App\Livewire\Pengasuh;

use Livewire\Component;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Santri;
use App\Models\NilaiSantri;
use App\Models\AspekPenilaian;

class RekapNilaiSantri extends Component
{
    public $kelasId;
    public $mapelId;
    public $rekapList = [];
    public $aspeks = [];
    public $kelasList = [];
    public $mapelList = [];

    public function mount()
    {
        $this->kelasList = Kelas::all();
        $this->mapelList = Mapel::all();
        $this->aspeks = AspekPenilaian::all();
    }

    public function render()
    {
        $this->generateRekap();
        return view('livewire.pengasuh.rekap-nilai-santri')
            ->layout('layouts.pengasuh', ['title' => 'Rekap Nilai Santri']);
    }

    public function generateRekap()
    {
        if (!$this->kelasId || !$this->mapelId) {
            $this->rekapList = [];
            return;
        }

        $santris = Santri::where('kelas_id', $this->kelasId)->get();
        $nilaiAll = NilaiSantri::where('kelas_id', $this->kelasId)
                    ->where('mapel_id', $this->mapelId)
                    ->get();

        $rekapList = [];

        foreach ($santris as $santri) {
            $nilaiPerAspek = [];

            foreach ($this->aspeks as $aspek) {
                $nilai = $nilaiAll->where('santri_id', $santri->id)
                                  ->where('aspek_penilaian_id', $aspek->id)
                                  ->first()?->nilai;
                $nilaiPerAspek[$aspek->id] = $nilai;
            }

            $rata = collect($nilaiPerAspek)->filter()->avg();

            $rekapList[] = [
                'nama' => $santri->nama,
                'nilai' => $nilaiPerAspek,
                'rata_rata' => $rata, // simpan float, formatting di Blade
            ];
        }

        // Urutkan berdasarkan rata-rata terbesar → terkecil
        $this->rekapList = collect($rekapList)
            ->sortByDesc('rata_rata')
            ->values()
            ->toArray();
    }

    public function lihatRekap()
    {
        $this->generateRekap();
    }
}
