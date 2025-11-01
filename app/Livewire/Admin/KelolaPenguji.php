<?php

namespace App\Livewire\Admin;

use App\Models\User;
use App\Models\PengujiMapelKelas;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\Attributes\On;

class KelolaPenguji extends Component
{
    public $name, $email, $password;
    public $edit_id;
    public $delete_id;
    public $showDeleteModal = false;
    public $searchTerm = ''; // ✅ Tambah search

    public function render()
    {
        $pengujis = User::role('penguji');
        
        // ✅ Filter search
        if ($this->searchTerm) {
            $pengujis->where(function($query) {
                $query->where('name', 'like', '%'.$this->searchTerm.'%')
                      ->orWhere('email', 'like', '%'.$this->searchTerm.'%');
            });
        }
        
        return view('livewire.admin.kelola-penguji', [
            'pengujis' => $pengujis->get()
        ])->layout('layouts.admin', ['title' => 'Kelola Akun Penguji']);
    }

   public function simpan()
{
    $this->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email,' . $this->edit_id,
        'password' => $this->edit_id ? 'nullable|min:6' : 'required|min:6',
    ]);

    $data = [
        'name' => $this->name,
        'email' => $this->email,
    ];

    if ($this->password) {
        $data['password'] = Hash::make($this->password);
    }

    $user = User::updateOrCreate(['id' => $this->edit_id], $data);
    
    // ✅ PENTING: Assign role penguji
    if (!$user->hasRole('penguji')) {
        $user->assignRole('penguji');
    }

    $this->resetForm();
    session()->flash('success', $this->edit_id ? 'Akun berhasil diupdate!' : 'Akun berhasil dibuat!');
}
    public function edit($id)
    {
        $user = User::findOrFail($id);
        $this->edit_id = $user->id;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->password = '';
    }

    public function confirmDelete($id)
    {
        $this->delete_id = $id;
        $this->showDeleteModal = true;
    }

    public function cancelDelete()
    {
        $this->reset(['delete_id', 'showDeleteModal']);
    }

    #[On('delete-confirmed')]
    public function delete()
    {
        if ($this->delete_id) {
            // ✅ PENTING: Validasi apakah penguji masih punya assignment
            $hasAssignment = PengujiMapelKelas::where('user_id', $this->delete_id)->exists();
            
            if ($hasAssignment) {
                session()->flash('error', 'Tidak dapat menghapus penguji yang masih memiliki assignment. Hapus assignment terlebih dahulu.');
                $this->reset(['delete_id', 'showDeleteModal']);
                return;
            }
            
            User::findOrFail($this->delete_id)->delete();
            session()->flash('success', 'Akun berhasil dihapus!');
            $this->reset(['delete_id', 'showDeleteModal']);
        }
    }

    public function resetForm()
    {
        $this->reset(['name', 'email', 'password', 'edit_id']);
        $this->resetErrorBag();
    }
}