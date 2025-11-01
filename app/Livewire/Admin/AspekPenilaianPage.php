<?php

namespace App\Livewire\Admin;

use App\Models\AspekPenilaian;
use App\Models\Mapel;
use App\Models\Tingkatan;
use App\Models\Periode;
use Livewire\Component;

class AspekPenilaianPage extends Component
{
    public $mapelId, $kelas;
    public $nama_aspek, $bobot, $periode_id, $aspek_id;
    public $tipe = 'benefit';      // ← TAMBAHKAN INI
    public $skala_max = 100;       // ← TAMBAHKAN INI

    public function mount($mapel, $kelas)
    {
        $this->mapelId = $mapel;
        $this->kelas = $kelas;
    }

    public function render()
    {
        return view('livewire.admin.aspek-penilaian-page', [
            'aspeks' => AspekPenilaian::where('mapel_id', $this->mapelId)
                ->where('kelas', $this->kelas)
                ->get(),
            'periodes' => Periode::all(),
            'mapel' => Mapel::findOrFail($this->mapelId),
            'kelas' => $this->kelas,
        ])->layout('layouts.admin', [
            'title' => 'Kelola Aspek Penilaian',
        ]);
    }

    public function simpan()
{
    $this->validate([
        'nama_aspek' => 'required|string|max:255',
        'bobot'      => 'required|numeric|min:0|max:1',
        'tipe'       => 'required|in:benefit,cost',
        'skala_max'  => 'nullable|integer|min:1',
        'periode_id' => 'nullable|exists:periodes,id',
    ]);

    // Validasi total bobot
    $totalBobot = AspekPenilaian::where('mapel_id', $this->mapelId)
        ->where('kelas', $this->kelas)
        ->where('id', '!=', $this->aspek_id) // Exclude yang sedang di-edit
        ->sum('bobot');

    $newTotal = $totalBobot + $this->bobot;

    if ($newTotal > 1) {
        session()->flash('error', 'Total bobot melebihi 1.00 (100%). Total saat ini: ' . number_format($totalBobot, 2));
        return;
    }

    AspekPenilaian::updateOrCreate(
        ['id' => $this->aspek_id],
        [
            'mapel_id'   => $this->mapelId,
            'kelas'      => $this->kelas,
            'periode_id' => $this->periode_id,
            'nama_aspek' => $this->nama_aspek,
            'bobot'      => $this->bobot,
            'tipe'       => $this->tipe,
            'skala_max'  => $this->skala_max,
        ]
    );

    session()->flash('success', 'Aspek penilaian berhasil disimpan!');
    $this->resetForm();
}

    public function edit($id)
    {
        $aspek = AspekPenilaian::findOrFail($id);
        $this->aspek_id = $aspek->id;
        $this->nama_aspek = $aspek->nama_aspek;
        $this->periode_id = $aspek->periode_id;
        $this->bobot = $aspek->bobot;
        $this->tipe = $aspek->tipe ?? 'benefit';        // ← TAMBAHKAN
        $this->skala_max = $aspek->skala_max ?? 100;    // ← TAMBAHKAN
        
        $this->dispatch('scroll-to-top');
    }

    public function delete($id)
    {
        AspekPenilaian::findOrFail($id)->delete();
        session()->flash('success', 'Aspek penilaian berhasil dihapus!');
    }

    public function resetForm()
    {
        $this->reset(['aspek_id', 'nama_aspek', 'periode_id', 'bobot', 'tipe', 'skala_max']);
        $this->tipe = 'benefit';      // Reset ke default
        $this->skala_max = 100;       // Reset ke default
    }
}