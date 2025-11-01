<?php

namespace App\Livewire\Penguji;

use Livewire\Component;
use App\Models\{Santri, Mapel, Kelas, Periode, AspekPenilaian, NilaiSantri};

class RekapNilai extends Component
{
   public $kelasId, $mapelId, $periodeId;
public $kelasList = [], $mapelList = [], $periodeList = [];
public $santriList = [];

public function mount($kelas = null, $mapel = null)
{
    $this->kelasList = \App\Models\Kelas::all();
    $this->mapelList = \App\Models\Mapel::all();
    $this->periodeList = \App\Models\Periode::all();

    $this->kelasId = $kelas ?? $this->kelasList->first()?->id;
    $this->mapelId = $mapel ?? $this->mapelList->first()?->id;
    $this->periodeId = $this->periodeList->first()?->id;

    $this->loadSantri();
}

public function updatedKelasId() { $this->loadSantri(); }
public function updatedMapelId() { $this->loadSantri(); }
public function updatedPeriodeId() { $this->loadSantri(); }

public function loadSantri()
{
    $this->santriList = \App\Models\Santri::where('kelas_id', $this->kelasId)->get();
}


    public function render()
    {
        $aspeks = AspekPenilaian::all();
        $nilai = NilaiSantri::where('kelas_id', $this->kelasId)
            ->where('mapel_id', $this->mapelId)
            ->where('periode_id', $this->periodeId)
            ->get()
            ->groupBy(['santri_id', 'aspek_penilaian_id']);

        return view('livewire.penguji.rekap-nilai', [
            'aspeks' => $aspeks,
            'nilai' => $nilai,
            'periodeId' => $this->periodeId,
        ])->layout('layouts.penguji');
    }
}

