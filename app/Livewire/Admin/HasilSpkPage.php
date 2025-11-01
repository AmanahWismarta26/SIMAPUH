<?php

namespace App\Livewire\Admin;

use App\Models\{HasilSpk, HasilSpkDetail, Kelas, Mapel, Santri, RekapNilai, Periode};
use Livewire\Component;
use Livewire\WithPagination;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class HasilSpkPage extends Component
{
    use WithPagination;

    // Filters
    public $selectedKelas = '';
    public $selectedMapel = '';
    public $selectedPeriode = '';
    public $selectedStatus = '';

    // Modals
    public $showDetailModal = false;
    public $showConfirmFinalizationModal = false;
    public $selectedHasilSpk = null;

    // Data
    public $kelasList = [];
    public $mapelList = [];
    public $periodeList = [];
    public $hasilSpkDetails = [];

    protected $paginationTheme = 'bootstrap';

    public function mount()
    {
        $this->loadFilterData();
    }

    public function loadFilterData()
    {
        $this->kelasList = Kelas::orderBy('nama_kelas')->get();
        $this->mapelList = Mapel::orderBy('nama')->get();
        
        // Load periode dari model Periode jika ada
        if (class_exists('App\Models\Periode')) {
            $this->periodeList = Periode::orderByDesc('tahun')
                ->orderByDesc('nama')
                ->get()
                ->map(function($periode) {
                    return [
                        'value' => $periode->id,
                        'label' => $periode->nama . ' - ' . $periode->tahun
                    ];
                });
        }

        // Fallback: jika tidak ada model Periode, ambil dari hasil_spk
        if (empty($this->periodeList)) {
            $this->periodeList = HasilSpk::select(
                DB::raw('YEAR(created_at) as year'),
                DB::raw('MONTH(created_at) as month')
            )
            ->distinct()
            ->orderByDesc('year')
            ->orderByDesc('month')
            ->get()
            ->map(function($item) {
                return [
                    'value' => $item->year . '-' . str_pad($item->month, 2, '0', STR_PAD_LEFT),
                    'label' => Carbon::createFromDate($item->year, $item->month)->format('F Y')
                ];
            });
        }
    }

    // ===== FILTER UPDATES =====
    public function updatedSelectedKelas() { $this->resetPage(); }
    public function updatedSelectedMapel() { $this->resetPage(); }
    public function updatedSelectedPeriode() { $this->resetPage(); }
    public function updatedSelectedStatus() { $this->resetPage(); }

    public function resetFilters()
    {
        $this->selectedKelas = '';
        $this->selectedMapel = '';
        $this->selectedPeriode = '';
        $this->selectedStatus = '';
        $this->resetPage();
    }

    // ===== DETAIL MODAL =====
    public function showDetail($hasilSpkId)
    {
        $this->selectedHasilSpk = HasilSpk::with([
            'kelas',
            'mapel',
            'periode',
            'details' => function($query) {
                $query->orderBy('ranking', 'asc');
            },
            'details.santri'
        ])->findOrFail($hasilSpkId);

        // PERBAIKAN: Ambil SEMUA detail dengan informasi lengkap seperti di RekapNilai
        $this->hasilSpkDetails = $this->selectedHasilSpk->details()
            ->orderBy('ranking')
            ->with('santri')
            ->get()
            ->map(function($detail) {
                return [
                    'ranking' => (int) $detail->ranking,
                    'santri_id' => $detail->santri_id,
                    'nama' => $detail->santri->nama,
                    'nisn' => $detail->santri->nisn ?? $detail->santri->nis ?? '-',
                    'skor_spk' => (float) $detail->skor,
                    // KONSISTEN: Status seperti di RekapNilai
                    'status' => $detail->ranking <= 10 ? 
                        'Kandidat Terbaik SPK ke-' . $detail->ranking : 
                        'Cukup',
                    'is_top_candidate' => $detail->ranking <= 10
                ];
            });

        $this->showDetailModal = true;
    }

    public function closeDetailModal()
    {
        $this->showDetailModal = false;
        $this->selectedHasilSpk = null;
        $this->hasilSpkDetails = [];
    }

    // ===== FINALIZATION =====
    public function confirmFinalization($hasilSpkId)
    {
        $this->selectedHasilSpk = HasilSpk::with(['kelas', 'mapel', 'periode'])->findOrFail($hasilSpkId);
        
        // Validasi tambahan
        if (!$this->selectedHasilSpk->periode_id) {
            session()->flash('error', 'Periode tidak terdefinisi untuk hasil SPK ini!');
            return;
        }
        
        if ($this->selectedHasilSpk->status !== 'DRAFT') {
            session()->flash('error', 'Hanya hasil dengan status DRAFT yang bisa difinalisasi!');
            return;
        }

        $this->showConfirmFinalizationModal = true;
    }

    public function finalizeResult()
    {
        try {
            DB::beginTransaction();
            
            \Log::info('=== MULAI FINALISASI ===');
            \Log::info('HasilSpk ID: ' . $this->selectedHasilSpk->id);

            // Pastikan selectedHasilSpk tidak null
            if (!$this->selectedHasilSpk) {
                throw new \Exception('Hasil SPK tidak ditemukan');
            }

            // Update status hasil SPK
            $this->selectedHasilSpk->update([
                'status' => 'FINALIZED',
                'finalized_by' => auth()->id() ?? null,
                'finalized_at' => now()
            ]);

            // PERBAIKAN: Ambil SEMUA santri dengan hasil SPK (tidak hanya top 10)
            // Ini konsisten dengan getHasilSpk() di RekapNilaiPage
            $allSantriSpk = $this->selectedHasilSpk->details()
                ->orderBy('ranking', 'asc')
                ->with('santri')
                ->get();

            \Log::info('Jumlah santri SPK yang akan disimpan: ' . $allSantriSpk->count());

            // Simpan ke rekap nilai - SEMUA santri dengan hasil SPK
            foreach ($allSantriSpk as $detail) {
                $dataToSave = [
                    'santri_id' => $detail->santri_id,
                    'kelas_id' => $this->selectedHasilSpk->kelas_id,
                    'mapel_id' => $this->selectedHasilSpk->mapel_id,
                    'periode_id' => $this->selectedHasilSpk->periode_id,
                ];
                
                $dataToUpdate = [
                    // KONSISTEN: Format skor seperti di RekapNilai (skor asli tanpa dikali 100)
                    'total_nilai' => $detail->skor,
                    'rata_rata' => $detail->skor,
                    'ranking' => $detail->ranking,
                    'skor_spk' => $detail->skor, // Tambah field skor_spk
                    'status' => 'FINALIZED',
                    'finalized_at' => now(), // Tambah timestamp finalisasi
                    'updated_at' => now()
                ];
                
                \Log::info('Menyimpan data:', array_merge($dataToSave, $dataToUpdate));
                
                $result = RekapNilai::updateOrCreate($dataToSave, $dataToUpdate);
                \Log::info('Hasil simpan:', ['wasRecentlyCreated' => $result->wasRecentlyCreated]);
            }

            DB::commit();
            \Log::info('=== FINALISASI BERHASIL ===');

            // Tutup modal dan reset state
            $this->showConfirmFinalizationModal = false;
            $this->selectedHasilSpk = null;
            
            // Refresh data
            $this->dispatch('refreshComponent');
            
            // KONSISTEN: Dispatch event untuk refresh komponen lain
            $this->dispatch('spk-finalized', [
                'periode_id' => $this->selectedHasilSpk->periode_id ?? null,
                'kelas_id' => $this->selectedHasilSpk->kelas_id,
                'mapel_id' => $this->selectedHasilSpk->mapel_id
            ]);

            // Dispatch ke RekapNilaiPage jika ada di halaman yang sama
            $this->dispatch('refreshRekapNilai')->to('admin.rekap-nilai-page');
            
            session()->flash('success', 'Hasil SPK berhasil difinalisasi! Data telah disinkronkan dengan Rekap Nilai.');

        } catch (\Exception $e) {
            DB::rollBack();
            \Log::error('Error finalisasi: ' . $e->getMessage());
            \Log::error('Stack trace: ' . $e->getTraceAsString());
            session()->flash('error', 'Gagal memfinalisasi hasil: ' . $e->getMessage());
        }
    }

    public function cancelFinalization()
    {
        $this->showConfirmFinalizationModal = false;
        $this->selectedHasilSpk = null;
    }

    // ===== PDF GENERATION =====
    public function generatePdf($hasilSpkId)
    {
        $hasil = HasilSpk::with(['kelas', 'mapel', 'periode', 'details.santri'])->findOrFail($hasilSpkId);

        try {
            // ✅ Ambil data dari parameter_json yang sudah ada
            $parameterData = json_decode($hasil->parameter_json, true) ?? [];
            
            $kriteria = $parameterData['kriteria'] ?? [];
            $nilaiAwal = $parameterData['nilai_awal'] ?? [];
            $normalisasi = $parameterData['normalisasi'] ?? [];
            $weightedScore = $parameterData['weighted_score'] ?? [];

            // ✅ Pastikan directory exists
            if (!Storage::disk('public')->exists('hasil_spk')) {
                Storage::disk('public')->makeDirectory('hasil_spk');
            }

            // PERBAIKAN: Format data detail konsisten dengan sistem
            $detailsForPdf = $hasil->details()
                ->with('santri')
                ->orderBy('ranking')
                ->get()
                ->map(function($detail) {
                    return [
                        'ranking' => $detail->ranking,
                        'santri' => $detail->santri,
                        'skor' => $detail->skor,
                        // KONSISTEN: Format skor 3 desimal seperti di RekapNilai export
                        'skor_formatted' => number_format($detail->skor, 3),
                        'status' => $detail->ranking <= 10 ? 
                            'Kandidat Terbaik SPK ke-' . $detail->ranking : 
                            'Cukup'
                    ];
                });

            $pdf = Pdf::loadView('pdf.hasil-spk', [
                'hasil' => $hasil,
                'hasilSpkDetails' => $detailsForPdf,
                'kriteria' => $kriteria,
                'periode' => $hasil->periode->nama ?? $hasil->created_at->format('F Y'),
                'kelas' => $hasil->kelas->nama_kelas ?? '-',
                'mapel' => $hasil->mapel->nama ?? '-',
                'tanggal_cetak' => now()->format('d F Y H:i:s'),
                'nilai_awal' => $nilaiAwal,
                'normalisasi' => $normalisasi,
                'weighted_score' => $weightedScore,
                // Tambahan info untuk konsistensi
                'total_santri' => $detailsForPdf->count(),
                'top_candidates' => $detailsForPdf->where('ranking', '<=', 10)->count(),
            ]);

            $filename = 'hasil_spk_lengkap_' . $hasil->id . '_' . now()->format('YmdHis') . '.pdf';
            $filepath = 'hasil_spk/' . $filename;

            Storage::disk('public')->put($filepath, $pdf->output());

            $hasil->update([
                'dokumen_path' => $filepath
            ]);

            session()->flash('success', 'PDF berhasil dibuat dengan data yang konsisten!');

        } catch (\Exception $e) {
            session()->flash('error', 'Gagal membuat PDF: ' . $e->getMessage());
        }
    }

    // ===== DELETE RESULT =====
    public function deleteResult($hasilSpkId)
    {
        try {
            DB::transaction(function() use ($hasilSpkId) {
                // Temukan hasil SPK
                $hasilSpk = HasilSpk::findOrFail($hasilSpkId);
                
                // PERBAIKAN: Hapus data terkait dari rekap_nilai jika sudah difinalisasi
                if ($hasilSpk->status === 'FINALIZED') {
                    RekapNilai::where('kelas_id', $hasilSpk->kelas_id)
                        ->where('mapel_id', $hasilSpk->mapel_id)
                        ->where('periode_id', $hasilSpk->periode_id)
                        ->whereNotNull('skor_spk') // Hanya hapus yang ada skor SPK
                        ->delete();
                }
                
                // Hapus detail terlebih dahulu
                HasilSpkDetail::where('hasil_spk_id', $hasilSpkId)->delete();
                
                // Hapus file PDF jika ada
                if ($hasilSpk->dokumen_path && Storage::disk('public')->exists($hasilSpk->dokumen_path)) {
                    Storage::disk('public')->delete($hasilSpk->dokumen_path);
                }
                
                // Hapus hasil SPK
                $hasilSpk->delete();
            });
            
            // Dispatch event untuk refresh komponen lain
            $this->dispatch('spk-deleted');
            $this->dispatch('refreshRekapNilai')->to('admin.rekap-nilai-page');
            
            session()->flash('success', 'Hasil SPK berhasil dihapus dan data telah disinkronkan.');
            
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal menghapus hasil SPK: ' . $e->getMessage());
        }
    }

    // ===== RENDER =====
    public function render()
    {
        $hasilSpkQuery = HasilSpk::with(['kelas', 'mapel', 'periode'])
            ->withCount('details') // Tambah count untuk konsistensi
            ->when($this->selectedKelas, fn($q) => $q->where('kelas_id', $this->selectedKelas))
            ->when($this->selectedMapel, fn($q) => $q->where('mapel_id', $this->selectedMapel))
            ->when($this->selectedPeriode, function($q) {
                try {
                    if (is_numeric($this->selectedPeriode)) {
                        $q->where('periode_id', $this->selectedPeriode);
                    } else {
                        // ✅ Add validation
                        if (strpos($this->selectedPeriode, '-') !== false) {
                            [$year, $month] = explode('-', $this->selectedPeriode, 2);
                            if (is_numeric($year) && is_numeric($month)) {
                                $q->whereYear('created_at', $year)->whereMonth('created_at', $month);
                            }
                        }
                    }
                } catch (\Exception $e) {
                    // Log error but continue query
                }
            })
            ->when($this->selectedStatus, fn($q) => $q->where('status', $this->selectedStatus))
            ->orderByDesc('created_at');

        $hasilSpkList = $hasilSpkQuery->paginate(10);

        // PERBAIKAN: Tambah informasi tambahan untuk setiap hasil
        $hasilSpkList->getCollection()->transform(function ($hasil) {
            // Hitung statistik top candidates
            $topCandidatesCount = $hasil->details()->where('ranking', '<=', 10)->count();
            $hasil->top_candidates_count = $topCandidatesCount;
            
            // Format periode yang konsisten
            $hasil->periode_display = $hasil->periode ? 
                $hasil->periode->nama . ' - ' . $hasil->periode->tahun : 
                $hasil->created_at->format('F Y');
                
            return $hasil;
        });

        return view('livewire.admin.hasil-spk-page', compact('hasilSpkList'))
            ->layout('layouts.admin', ['title' => 'Hasil SAW']);
    }
}