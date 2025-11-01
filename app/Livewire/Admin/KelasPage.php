<?php

namespace App\Livewire\Admin;

use App\Models\Jenjang;
use App\Models\Kelas;
use App\Models\Periode;
use App\Models\Tingkatan;
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class KelasPage extends Component
{
    use WithPagination;

    public $kelas_id;
    public $nama_kelas;
    public $jenjang_id;
    public $tingkatan_id;
    public $periode_id;
    public $is_active = true;
    public $is_excluded_from_ranking = false;

    public $jenjangs = [];
    public $filteredTingkatans;
    
    // Tambahkan property untuk error handling
    public $showDuplicateError = false;
    public $duplicateErrorMessage = '';

    public function mount()
    {
        $this->jenjangs = Jenjang::all();
        $this->filteredTingkatans = collect(); 
    }

    public function updatedJenjangId($value)
    {
        $this->tingkatan_id = null;
        $this->filteredTingkatans = Tingkatan::where('jenjang_id', $value)->get();
    }

    public function simpan()
    {
        // Validasi dengan rule unique yang mempertimbangkan tingkatan dan periode
        $this->validate([
            'nama_kelas' => [
                'required', 
                'string',
                Rule::unique('kelas')->where(function ($query) {
                    return $query->where('tingkatan_id', $this->tingkatan_id)
                                 ->where('periode_id', $this->periode_id);
                })->ignore($this->kelas_id)
            ],
            'jenjang_id' => 'required|exists:jenjangs,id',
            'tingkatan_id' => 'required|exists:tingkatans,id',
            'periode_id' => 'required|exists:periodes,id',
        ], [
            'nama_kelas.unique' => 'Kelas dengan nama ini sudah ada untuk tingkatan dan periode yang dipilih.',
        ]);

        try {
            Kelas::updateOrCreate(['id' => $this->kelas_id], [
                'nama_kelas' => $this->nama_kelas,
                'tingkatan_id' => $this->tingkatan_id,
                'periode_id' => $this->periode_id,
                'is_active' => $this->is_active,
                'is_excluded_from_ranking' => $this->is_excluded_from_ranking,
            ]);

            session()->flash('success', $this->kelas_id ? 'Kelas diperbarui.' : 'Kelas ditambahkan.');
            $this->resetForm();
            $this->showDuplicateError = false; // Sembunyikan error jika berhasil
            
        } catch (QueryException $e) {
            // Tangani error duplikasi data
            if ($e->errorInfo[1] == 1062) {
                $this->showDuplicateError = true;
                $this->duplicateErrorMessage = "Kelas '{$this->nama_kelas}' sudah ada untuk tingkatan dan periode yang dipilih.";
                
                // Scroll ke atas untuk menampilkan error
                $this->dispatch('scroll-to-top');
            } else {
                // Lempar exception lainnya
                throw $e;
            }
        }
    }

    public function edit($id)
    {
        $kelas = Kelas::with('tingkatan')->findOrFail($id);

        $this->kelas_id = $kelas->id;
        $this->nama_kelas = $kelas->nama_kelas;
        $this->tingkatan_id = $kelas->tingkatan_id;
        $this->periode_id = $kelas->periode_id;
        $this->is_active = $kelas->is_active;
        $this->is_excluded_from_ranking = $kelas->is_excluded_from_ranking;
        $this->jenjang_id = $kelas->tingkatan->jenjang_id ?? null;

        // Load tingkatan berdasarkan jenjang
        $this->filteredTingkatans = Tingkatan::where('jenjang_id', $this->jenjang_id)->get();
        
        // Sembunyikan error ketika mengedit
        $this->showDuplicateError = false;
    }

    public function delete($id)
    {
        try {
            Kelas::findOrFail($id)->delete();
            session()->flash('success', 'Kelas dihapus.');
        } catch (\Exception $e) {
            session()->flash('error', 'Tidak dapat menghapus kelas. Mungkin masih terkait dengan data lain.');
        }
    }

    public function resetForm()
    {
        $this->reset([
            'kelas_id',
            'nama_kelas',
            'jenjang_id',
            'tingkatan_id',
            'periode_id',
            'is_active',
            'is_excluded_from_ranking',
            'showDuplicateError',
            'duplicateErrorMessage',
        ]);

        $this->filteredTingkatans = collect();
    }
    
    // Method untuk menutup alert error
    public function closeError()
    {
        $this->showDuplicateError = false;
    }

    public function render()
    {
        return view('livewire.admin.kelas-page', [
           'dataKelas' => Kelas::with('tingkatan.jenjang', 'periode')
                ->orderByRaw("CAST(SUBSTRING(nama_kelas, 1, LENGTH(nama_kelas)-1) AS UNSIGNED), SUBSTRING(nama_kelas, -1)")
                ->paginate(10),
            'periodes' => Periode::all(),
            'jenjangs' => $this->jenjangs,
           'filteredTingkatans' => $this->filteredTingkatans,
        ])->layout('layouts.admin', ['title' => 'Manajemen Kelas']);
    }
}