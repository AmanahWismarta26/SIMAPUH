<?php

namespace App\Livewire\Penguji;

use Livewire\Component;
use App\Models\PengujiMapelKelas;
use Illuminate\Support\Facades\Auth;
use App\Models\Periode;

class InputNilaiPage extends Component
{
    public $edit_id;

    public function render()
    {
        $periodeId = Periode::latest('id')->first()?->id;

        $daftar = PengujiMapelKelas::with(['kelas', 'mapel'])
            ->where('user_id', Auth::id())
            ->where('periode_id', $periodeId)
            ->get();

        return view('livewire.penguji.input-nilai-page', [
            'daftar' => $daftar,
            'edit_id' => $this->edit_id,  // kirim edit_id ke view
        ])->layout('layouts.penguji');
    }
}
