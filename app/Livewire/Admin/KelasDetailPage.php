<?php
namespace App\Livewire\Admin;

use App\Models\Kelas;
use Livewire\Component;
use Livewire\WithPagination;

class KelasDetailPage extends Component
{
    use WithPagination;

    public Kelas $kelas;

    // Delete
    public $confirmingDelete = false;
    public $selectedSantriId;

    // Edit
    public $editSantriId;
    public $editNama;
    public $editNisn;
    public $editGender;
    public $isEditing = false;

    // Tambah
    public $showAddForm = false;
    public $newNama;
    public $newNisn;
    public $newGender;

    // Search & Filter
    public $search = '';
    public $genderFilter = '';
    public $sortField = 'nama';
    public $sortDirection = 'asc';

    protected $listeners = ['refresh' => '$refresh'];

    public function mount(Kelas $kelas)
    {
        $this->kelas = $kelas;
    }


     /* ==============================
     * Tambah Santri
     * ============================== */
    public function openAddForm()
    {
        logger('openAddForm method dipanggil');
        
        $this->reset(['newNama', 'newNisn', 'newGender']);
        $this->showAddForm = true;
    }

    public function cancelAdd()
    {
        $this->showAddForm = false;
        $this->reset(['newNama', 'newNisn', 'newGender']);
    }

    public function addSantri()
    {
        $this->validate([
            'newNama'   => 'required|string|max:255',
            'newNisn'   => 'required|string|max:20|unique:santris,nisn',
            'newGender' => 'required|in:L,P',
        ]);

        $this->kelas->santris()->create([
            'nama'   => $this->newNama,
            'nisn'   => $this->newNisn,
            'gender' => $this->newGender,
        ]);

        session()->flash('success', 'Santri berhasil ditambahkan.');

        $this->cancelAdd();
        $this->dispatch('refresh');
    }

    /* ==============================
     * Search / Filter
     * ============================== */
    public function updated($property)
    {
        if (in_array($property, ['search', 'genderFilter'])) {
            $this->resetPage();
        }
    }

    public function resetFilters()
    {
        $this->reset(['search', 'genderFilter']);
        $this->sortField = 'nama';
        $this->sortDirection = 'asc';
        $this->resetPage();
    }

    /* ==============================
     * Edit
     * ============================== */
    public function edit($santriId)
    {
        $santri = $this->kelas->santris()->find($santriId);

        if (!$santri) {
            session()->flash('error', 'Santri tidak ditemukan.');
            return;
        }

        $this->editSantriId = $santri->id;
        $this->editNama     = $santri->nama;
        $this->editNisn     = $santri->nisn;
        $this->editGender   = $santri->gender;
        $this->isEditing    = true;
    }

    public function update()
    {
        $this->validate([
            'editNama'   => 'required|string|max:255',
            'editNisn'   => 'required|string|max:20',
            'editGender' => 'required|in:L,P',
        ]);

        $santri = $this->kelas->santris()->find($this->editSantriId);

        if (!$santri) {
            session()->flash('error', 'Santri tidak ditemukan.');
            return;
        }

        $santri->update([
            'nama'   => $this->editNama,
            'nisn'   => $this->editNisn,
            'gender' => $this->editGender,
        ]);

        session()->flash('success', 'Data santri berhasil diperbarui.');

        $this->isEditing = false;
        $this->reset(['editSantriId', 'editNama', 'editNisn', 'editGender']);
        $this->dispatch('refresh');
    }

    public function cancelEdit()
    {
        $this->isEditing = false;
        $this->reset(['editSantriId', 'editNama', 'editNisn', 'editGender']);
    }

    /* ==============================
     * Delete
     * ============================== */
    public function confirmDelete($santriId)
    {
        $this->selectedSantriId = $santriId;
        $this->confirmingDelete = true;
    }

    public function delete()
    {
        $santri = $this->kelas->santris()->find($this->selectedSantriId);

        if ($santri) {
            $santri->delete();
            session()->flash('success', 'Santri berhasil dihapus.');
        } else {
            session()->flash('error', 'Santri tidak ditemukan.');
        }

        $this->confirmingDelete = false;
        $this->selectedSantriId = null;
        $this->dispatch('refresh');
        $this->resetPage();
    }

    /* ==============================
     * Sorting
     * ============================== */
    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
        }

        $this->sortField = $field;
    }

    /* ==============================
     * Render
     * ============================== */
    public function render()
    {
        $query = $this->kelas->santris();

        if ($this->search) {
            $query->where(function ($q) {
                $q->where('nama', 'like', '%' . $this->search . '%')
                  ->orWhere('nisn', 'like', '%' . $this->search . '%');
            });
        }

        if ($this->genderFilter) {
            $query->where('gender', $this->genderFilter);
        }

        $query->orderBy($this->sortField, $this->sortDirection);

        $santris = $query->paginate(10);

        return view('livewire.admin.kelas-detail-page', [
            'santris' => $santris,
        ])->layout('layouts.admin', [
            'title' => 'Detail Kelas: ' . $this->kelas->nama_kelas,
        ]);
    }
}
