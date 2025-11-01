<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Periode;
use Livewire\WithPagination;

class PeriodePage extends Component
{
    use WithPagination;

    public $nama, $tahun, $is_active = false, $periode_id;

    public function render()
{
    return view('livewire.admin.periode-page', [
        'periodes' => \App\Models\Periode::orderByDesc('tahun')->paginate(10),
    ])->layout('layouts.admin', [
        'title' => 'Manajemen Periode',
    ]);
}


    public function simpan()
    {
$this->validate([
    'nama' => 'required|string|max:255',
    'tahun' => 'required|string|regex:/^\d{4}\/\d{4}$/',
]);

$parts = explode('/', $this->tahun);
if (count($parts) === 2 && ((int)$parts[1] !== ((int)$parts[0] + 1))) {
    throw \Illuminate\Validation\ValidationException::withMessages([
        'tahun' => 'Format tahun harus berurutan, contoh: 2025/2026',
    ]);
}



        if ($this->is_active) {
            Periode::where('is_active', true)->update(['is_active' => false]);
        }

        Periode::updateOrCreate(['id' => $this->periode_id], [
            'nama' => $this->nama,
            'tahun' => $this->tahun,
            'is_active' => $this->is_active,
        ]);

        $this->resetForm();
    }

    public function edit($id)
    {
        $data = Periode::findOrFail($id);
        $this->periode_id = $data->id;
        $this->nama = $data->nama;
        $this->tahun = $data->tahun;
        $this->is_active = $data->is_active;
    }

    public function delete($id)
    {
        Periode::findOrFail($id)->delete();
    }

    public function resetForm()
    {
        $this->reset(['periode_id','nama','tahun','is_active']);
    }
}

