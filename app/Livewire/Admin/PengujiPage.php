<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\PengujiMapelKelas;
use App\Models\User;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Periode;

class PengujiPage extends Component
{
    public $user_id, $mapel_id, $kelas_id, $periode_id;
    public $edit_id;
    public $user_name;
    public $showDeleteModal = false;
    public $deleteId = null;
    public $searchResults = [];
    public $isEditing = false;
    public $searchTerm = '';

    public function render()
    {
        $pengampu = PengujiMapelKelas::with(['user','mapel','kelas','periode']);
        
        if ($this->searchTerm) {
            $pengampu->whereHas('user', function($query) {
                $query->where('name', 'like', '%'.$this->searchTerm.'%')
                      ->orWhere('email', 'like', '%'.$this->searchTerm.'%');
            })
            ->orWhereHas('mapel', function($query) {
                $query->where('nama', 'like', '%'.$this->searchTerm.'%');
            })
            ->orWhereHas('kelas', function($query) {
                $query->where('nama_kelas', 'like', '%'.$this->searchTerm.'%');
            });
        }

        return view('livewire.admin.penguji-page', [
            'pengampu' => $pengampu->get(),
            'mapels' => Mapel::all(),
            'kelass' => Kelas::all(),
            'periodes' => Periode::all(),
        ])->layout('layouts.admin', [
            'title' => 'Assignment Penguji'
        ]);
    }

    public function updatedUserName($value)
    {
        if (strlen($value) > 1) {
            // ✅ PERBAIKAN: Pastikan hanya ambil user dengan role 'penguji'
            $this->searchResults = User::role('penguji')
                ->where(function($query) use ($value) {
                    $query->where('name', 'like', '%'.$value.'%')
                          ->orWhere('email', 'like', '%'.$value.'%');
                })
                ->limit(5)
                ->get(['id', 'name', 'email'])
                ->toArray();
        } else {
            $this->searchResults = [];
        }
        
        if (!$this->isEditing || $this->user_name !== $value) {
            $this->user_id = null;
        }
    }

    public function selectUser($userId, $userName)
    {
        $this->user_id = $userId;
        $this->user_name = $userName;
        $this->searchResults = [];
        $this->resetErrorBag('user_name');
    }

    public function simpan()
    {
        $this->validate([
            'user_name' => 'required|string|max:255',
            'mapel_id' => 'required|exists:mapels,id',
            'kelas_id' => 'required|exists:kelas,id',
            'periode_id' => 'required|exists:periodes,id',
        ]);

        // Pastikan user_id ada
        if (!$this->user_id) {
            $this->addError('user_name', 'Pilih penguji dari hasil pencarian');
            return;
        }

        // Cek duplikasi
        $exists = PengujiMapelKelas::where([
            'user_id' => $this->user_id,
            'mapel_id' => $this->mapel_id,
            'kelas_id' => $this->kelas_id,
            'periode_id' => $this->periode_id,
        ])
        ->when($this->edit_id, fn($q) => $q->where('id', '!=', $this->edit_id))
        ->exists();

        if ($exists) {
            session()->flash('error', 'Assignment penguji dengan kombinasi yang sama sudah ada.');
            return;
        }

        // Simpan data
        PengujiMapelKelas::updateOrCreate(
            ['id' => $this->edit_id],
            [
                'user_id' => $this->user_id,
                'mapel_id' => $this->mapel_id,
                'kelas_id' => $this->kelas_id,
                'periode_id' => $this->periode_id,
            ]
        );

        $this->resetForm();
        session()->flash('success', $this->edit_id ? 'Assignment berhasil diupdate.' : 'Assignment berhasil disimpan.');
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            PengujiMapelKelas::findOrFail($this->deleteId)->delete();
            $this->showDeleteModal = false;
            $this->deleteId = null;
            session()->flash('success', 'Assignment berhasil dihapus.');
        }
    }

    public function edit($id)
    {
        $item = PengujiMapelKelas::with('user')->findOrFail($id);
        
        $this->edit_id = $item->id;
        $this->user_id = $item->user_id;
        $this->mapel_id = $item->mapel_id;
        $this->kelas_id = $item->kelas_id;
        $this->periode_id = $item->periode_id;
        $this->user_name = $item->user->name;
        $this->isEditing = true;
        $this->searchResults = [];
        $this->resetErrorBag();
    }

    public function resetForm()
    {
        $this->reset([
            'edit_id', 'user_id', 'mapel_id', 'kelas_id', 'periode_id',
            'user_name', 'searchResults', 'isEditing'
        ]);
        $this->resetErrorBag();
    }

    public function cancelEdit()
    {
        $this->resetForm();
    }
}