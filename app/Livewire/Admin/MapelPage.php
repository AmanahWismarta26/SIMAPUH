<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\Mapel;
use App\Models\Tingkatan;
use Livewire\WithPagination;

class MapelPage extends Component
{
    use WithPagination;

    public $mapel_id, $nama, $kode;
    public $kelas; // ganti dari tingkatan_id

    public $search = '';

    public function render()
    {
        $mapels = Mapel::query()
            ->where('nama', 'like', '%' . $this->search . '%')
            ->orderBy('nama')
            ->paginate(10);

        return view('livewire.admin.mapel-page', [
            'mapels' => $mapels,
        ])->layout('layouts.admin', [
            'title' => 'Manajemen Mapel',
        ]);
    }
public function simpan()
{
    $this->validate([
        'nama' => 'required|string|max:255',
        'kode' => 'nullable|string|max:20',
        'kelas' => 'required|integer|min:7|max:11',
    ]);

    Mapel::updateOrCreate(['id' => $this->mapel_id], [
        'nama' => $this->nama,
        'kode' => $this->kode,
        'kelas' => $this->kelas,
    ]);

    session()->flash('success', 'Data mapel berhasil disimpan.');
    $this->resetForm();
    $this->resetPage(); 
// $this->dispatch('refreshComponent'); 

}



public function edit($id)
{
    $data = Mapel::findOrFail($id);
    $this->mapel_id = $data->id;
    $this->nama = $data->nama;
    $this->kode = $data->kode;
    $this->kelas = $data->kelas;
}




    public function delete($id)
    {
        Mapel::findOrFail($id)->delete();
        session()->flash('success', 'Data mapel berhasil dihapus.');
    }

    public function resetForm()
    {
        $this->reset(['mapel_id', 'nama', 'kode', 'kelas']);
    }
}
