<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Tingkatan;

class TingkatanPage extends Component
{
    public $nama, $tingkatan_id, $jenjang_id;

    public function render()
    {
        return view('livewire.admin.tingkatan-page', [
            'tingkatans' => Tingkatan::orderBy('nama')->get(),
        ])->layout('layouts.admin', [
            'title' => 'Manajemen Tingkatan',
        ]);
    }

    public function simpan()
    {
        $this->validate([
            'nama' => 'required|in:Putra,Putri',
            'jenjang_id' => 'required|exists:jenjangs,id',
        ]);

        Tingkatan::updateOrCreate(['id' => $this->tingkatan_id], [
            'nama' => $this->nama,
            'jenjang_id' => $this->jenjang_id,
        ]);

        $this->resetForm();
    }

    public function edit($id)
    {
        $data = Tingkatan::findOrFail($id);
        $this->tingkatan_id = $data->id;
        $this->nama = $data->nama;
        $this->jenjang_id = $data->jenjang_id; // ✅ ini yang sebelumnya belum ada
    }

    public function delete($id)
    {
        Tingkatan::findOrFail($id)->delete();
    }

    public function resetForm()
    {
        $this->reset(['nama', 'tingkatan_id', 'jenjang_id']); // ✅ tambahkan jenjang_id juga
    }
}
