<?php

namespace App\Livewire\Penguji;

use Livewire\Component;
use App\Models\{Santri, NilaiSantri, AspekPenilaian, Periode, Mapel};

class DetailNilaiSantri extends Component
{
    public $santriId, $mapelId, $periodeId;
    public $santri, $mapel, $periode;
    public $nilai = [];

    public function mount($santriId, $mapelId)
    {
        $this->santriId = $santriId;
        $this->mapelId = $mapelId;
        $this->periodeId = Periode::latest('id')->first()?->id;

        $this->santri = Santri::findOrFail($santriId);
        $this->mapel = Mapel::findOrFail($mapelId);
        $this->periode = Periode::find($this->periodeId);

        $this->loadNilai();
    }

    public function loadNilai()
    {
        $this->nilai = NilaiSantri::where('santri_id', $this->santriId)
            ->where('mapel_id', $this->mapelId)
            ->where('periode_id', $this->periodeId)
            ->get()
            ->keyBy('aspek_penilaian_id');
    }

    public function render()
    {
        return view('livewire.penguji.detail-nilai-santri', [
            'aspeks' => AspekPenilaian::all(),
        ]);
    }
}
