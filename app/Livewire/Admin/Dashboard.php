<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\{Santri, Kelas, Mapel, User, Periode, NilaiSantri};
use App\Models\KunciNilai;

class Dashboard extends Component
{
    public $jumlahSantri;
    public $jumlahKelas;
    public $jumlahMapel;
    public $jumlahPenguji;
    public $periodeAktif;
    public $jumlahTerkunci;
    public $jumlahBelumTerkunci;

    public function mount()
{
    $this->jumlahSantri = Santri::count();
    $this->jumlahKelas = Kelas::count();
    $this->jumlahMapel = Mapel::count();
    $this->jumlahPenguji = User::role('penguji')->count();
    $this->periodeAktif = Periode::where('is_active', true)->first();

    if ($this->periodeAktif) {
        $this->jumlahTerkunci = KunciNilai::where('periode_id', $this->periodeAktif->id)
                                ->where('is_locked', true)
                                ->count();

        $this->jumlahBelumTerkunci = KunciNilai::where('periode_id', $this->periodeAktif->id)
                                    ->where('is_locked', false)
                                    ->count();
    } else {
        $this->jumlahTerkunci = 0;
        $this->jumlahBelumTerkunci = 0;
    }
}


public function render()
{
    // Perbarui data saat render agar selalu up to date
    if ($this->periodeAktif) {
        $this->jumlahTerkunci = KunciNilai::where('periode_id', $this->periodeAktif->id)
                                ->where('is_locked', true)
                                ->count();

        $this->jumlahBelumTerkunci = KunciNilai::where('periode_id', $this->periodeAktif->id)
                                    ->where('is_locked', false)
                                    ->count();
    } else {
        $this->jumlahTerkunci = 0;
        $this->jumlahBelumTerkunci = 0;
    }

    return view('livewire.admin.dashboard')
        ->layout('layouts.admin', [
            'title' => 'Dashboard Admin',
        ]);
}

}
