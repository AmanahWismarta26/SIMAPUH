<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\{KunciNilai, Kelas, Mapel, Periode};

class KunciNilaiPage extends Component
{
    public $periodeId;
    public $data = [];
    public $periodes = [];

    public function mount()
    {
        // Ambil periode terakhir secara default
        $this->periodeId = Periode::latest('id')->first()?->id;
        $this->periodes = Periode::orderBy('nama')->get();

        $this->loadData();
    }

    public function updatedPeriodeId()
    {
        $this->loadData();
    }

    public function toggle($kelasId, $mapelId)
    {
        $row = KunciNilai::firstOrNew([
            'kelas_id' => $kelasId,
            'mapel_id' => $mapelId,
            'periode_id' => $this->periodeId,
        ]);

        $row->is_locked = !$row->is_locked;
        $row->save();

        session()->flash('message', 'Status berhasil diperbarui.');
        $this->loadData();
    }

    public function loadData()
    {
        // Kalau belum ada periode, kosongkan data
        if (!$this->periodeId) {
            $this->data = [];
            return;
        }

        $kelasList = Kelas::orderBy('nama_kelas')->get();
        $mapelList = Mapel::orderBy('nama')->get();

        $result = [];

        foreach ($kelasList as $kelas) {
            foreach ($mapelList as $mapel) {
                $locked = KunciNilai::where('kelas_id', $kelas->id)
                    ->where('mapel_id', $mapel->id)
                    ->where('periode_id', $this->periodeId)
                    ->value('is_locked') ?? false;

                $result[] = [
                    'kelas_id' => $kelas->id,
                    'mapel_id' => $mapel->id,
                    'kelas' => $kelas->nama_kelas,
                    'mapel' => $mapel->nama,
                    'is_locked' => $locked,
                ];
            }
        }

        $this->data = $result;
    }

    public function render()
    {
        return view('livewire.admin.kunci-nilai', [
            'list' => $this->data,
        ])->layout('layouts.admin', [
            'title' => 'Kunci Nilai',
        ]);
    }
}
