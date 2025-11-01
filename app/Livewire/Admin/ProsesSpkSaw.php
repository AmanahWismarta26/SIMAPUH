<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\{Santri, HasilSpk, RekapNilai, AspekPenilaian, NilaiSantri};
use Illuminate\Support\Facades\DB;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class ProsesSpkSaw extends Component
{
    public $periodeId, $kelasId, $mapelId;
 public $kelasNama;
 
    public $kriteria = [];
    public $alternatif = [];
    public $nilaiAlternatif = [];
    public $isEditing = false;
    public $showForm = false;
public $form = [
    'nama_aspek' => '',
    'bobot' => '',
    'tipe' => 'benefit',
    'skala_max' => ''
];
    
    public $hasilDraft = null;
    public $hasilFinal = null;

    public $dataLengkapSaw = [];
    public $editId = null;
public $nama_aspek, $bobot, $tipe = 'benefit', $skala_max;

protected $rules = [
    'nama_aspek' => 'required|string|max:100',
    'bobot' => 'required|numeric|min:0|max:1',
    'tipe' => 'required|in:benefit,cost',
    'skala_max' => 'nullable|integer|min:1',
];

    public function mount($periode = null, $kelas = null, $mapel = null)
    {
        $this->periodeId = $periode ?? request('periode');
        $this->kelasId   = $kelas ?? request('kelas');
        $this->mapelId   = $mapel ?? request('mapel');

        if (!$this->periodeId || !$this->kelasId || !$this->mapelId) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Parameter periode, kelas, dan mapel wajib diisi.'
            ]);
            return;
        }

        $this->kelasNama = DB::table('kelas')
        ->where('id', $this->kelasId)
        ->value('nama_kelas');
        $this->loadKriteria();
        $this->normalizeKriteria();
        $this->loadAlternatif();
        $this->initNilaiAlternatif();
        $this->loadHasilSpk();
    }
    
    /**
     * Load kriteria langsung dari tabel aspek_penilaians
     */
   private function loadKriteria()
{
    // Ambil data kelas dari database
    $kelasData = DB::table('kelas')->where('id', $this->kelasId)->first();
    
    if (!$kelasData) {
        $this->dispatch('notify', [
            'type' => 'error',
            'message' => 'Data kelas tidak ditemukan!'
        ]);
        return;
    }

    $this->kelasNama = $kelasData->nama_kelas;

    // Extract angka kelas saja (7 A → 7, 8 B → 8)
    $kelasAngka = preg_replace('/[^0-9]/', '', $this->kelasNama);

    // Query dengan multiple kemungkinan format
    $aspeks = AspekPenilaian::where('mapel_id', $this->mapelId)
        ->where(function($query) use ($kelasAngka) {
            $query->where('kelas', $this->kelasNama)      // Coba "7 A"
                  ->orWhere('kelas', $kelasAngka)         // Coba "7"
                  ->orWhere('kelas', $this->kelasId);     // Coba ID kelas
        })
        ->where(function ($query) {
            $query->where('periode_id', $this->periodeId)
                  ->orWhereNull('periode_id');
        })
        ->get();

    if ($aspeks->isEmpty()) {
        $this->dispatch('notify', [
            'type' => 'warning',
            'message' => 'Belum ada aspek penilaian untuk mapel dan kelas ini. Silakan tambahkan di menu Aspek Penilaian.'
        ]);
    }

    $this->kriteria = $aspeks->map(function ($a) {
        return (object) [
            'id'         => $a->id,
            'nama_aspek' => $a->nama_aspek,
            'bobot'      => floatval($a->bobot ?? 0),
            'tipe'       => $a->tipe ?? 'benefit',
            'skala_max'  => $a->skala_max,
        ];
    })->toArray();
}
    /**
     * Load alternatif = semua santri dengan nilai
     */
    private function loadAlternatif()
    {
        $santris = Santri::where('kelas_id', $this->kelasId)->get();
        if ($santris->isEmpty()) {
            $this->alternatif = [];
            return;
        }

        $this->alternatif = $santris->map(function ($santri) {
            return [
                'id'         => $santri->id,
                'nama'       => $santri->nama,
                'nisn'       => $santri->nisn,
                'nilai'      => [],
                'skor'       => 0,
                'normalisasi'=> [],
                'terbobot'   => [],
                'ranking'    => 0,
            ];
        })->values()->toArray();
    }
    
    /**
     * Inisialisasi nilai alternatif berdasarkan NilaiSantri
     */
    public function initNilaiAlternatif()
    {
        $this->nilaiAlternatif = [];

        foreach ($this->alternatif as $alt) {
            foreach ($this->kriteria as $krit) {
                $nilaiDb = NilaiSantri::where('santri_id', $alt['id'])
                    ->where('mapel_id', $this->mapelId)
                    ->where('kelas_id', $this->kelasId)
                    ->where('periode_id', $this->periodeId)
                    ->where('aspek_penilaian_id', $krit->id)
                    ->value('nilai');

                $this->nilaiAlternatif[$alt['id']][$krit->id] = $nilaiDb ?? 0;
            }
        }
    }

    private function loadHasilSpk()
    {
        try {
            $this->hasilDraft = HasilSpk::with('details.santri')
                ->where('kelas_id', $this->kelasId)
                ->where('mapel_id', $this->mapelId)
                ->where('periode_id', $this->periodeId)
                ->where('status', '=', 'DRAFT')
                ->latest()
                ->first();

            $this->hasilFinal = HasilSpk::with('details.santri')
                ->where('kelas_id', $this->kelasId)
                ->where('mapel_id', $this->mapelId)
                ->where('periode_id', $this->periodeId)
                ->where('status', '=', 'FINALIZED')
                ->latest()
                ->first();

        } catch (\Exception $e) {
            Log::error('Error loading hasil SPK: ' . $e->getMessage());
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Gagal memuat data hasil SPK: ' . $e->getMessage()
            ]);
        }
    }

    private function normalizeKriteria(): void
    {
        $this->kriteria = collect($this->kriteria)
            ->map(fn($k) => is_object($k) ? $k : (object) $k)
            ->values()
            ->all();
    }

   public function hitungSaw()
{
    $this->normalizeKriteria();
    $this->initNilaiAlternatif();

    if (empty($this->alternatif)) {
        $this->dispatch('notify', [
            'type' => 'error',
            'message' => 'Tidak ada data alternatif untuk dihitung.'
        ]);
        return;
    }

    $nilaiAwal = $this->prepareNilaiAwal();
    $normalisasiData = $this->hitungNormalisasi($nilaiAwal);
    $weightedScoreData = $this->hitungWeightedScore($normalisasiData);
    
    $this->updateAlternatifWithResults($normalisasiData, $weightedScoreData);
    $this->hitungSkorDanRanking();
    $this->simpanHasilSaw($nilaiAwal, $normalisasiData, $weightedScoreData);

    // Emit event untuk memberitahu komponen lain bahwa SPK telah selesai
    $this->dispatch('spk-completed', [
        'periode_id' => $this->periodeId,
        'kelas_id' => $this->kelasId, 
        'mapel_id' => $this->mapelId
    ]);

    // Dispatch ke browser untuk refresh komponen rekap nilai jika ada di halaman yang sama
    $this->dispatch('refreshRekapNilai')->to('admin.rekap-nilai-page');

    $this->dispatch('notify', [
        'type' => 'success',
        'message' => 'Perhitungan SAW berhasil disimpan! Data rekap nilai akan diperbarui otomatis.'
    ]);

    // Redirect ke halaman rekap nilai dengan parameter yang sama
    return redirect()->route('admin.rekap-nilai', [
        'periode' => $this->periodeId,
        'kelas' => $this->kelasId,
        'mapel' => $this->mapelId
    ]);
}

    private function prepareNilaiAwal(): array
    {
        $nilaiAwal = [];
        foreach ($this->alternatif as $alt) {
            foreach ($this->kriteria as $kriteria) {
                $nilaiAwal[$alt['id']][$kriteria->id] = floatval($this->nilaiAlternatif[$alt['id']][$kriteria->id] ?? 0);
            }
        }
        return $nilaiAwal;
    }

    private function hitungNormalisasi(array $nilaiAwal): array
    {
        $normalisasiData = [];
        
        foreach ($this->kriteria as $kriteria) {
            $nilaiKriteria = array_map(fn($alt) => $nilaiAwal[$alt['id']][$kriteria->id] ?? 0, $this->alternatif);

            $maxNilai = max($nilaiKriteria);
            $minNilai = min($nilaiKriteria);

            foreach ($this->alternatif as $alt) {
                $nilai = $nilaiAwal[$alt['id']][$kriteria->id] ?? 0;
                
                if ($kriteria->tipe === 'benefit') {
                    $normalisasi = $maxNilai > 0 ? $nilai / $maxNilai : 0;
                } else {
                    $normalisasi = $nilai > 0 ? $minNilai / $nilai : 0;
                }
                $normalisasiData[$alt['id']][$kriteria->id] = $normalisasi;
            }
        }
        return $normalisasiData;
    }

    private function hitungWeightedScore(array $normalisasiData): array
    {
        $weightedScoreData = [];
        foreach ($this->alternatif as $alt) {
            foreach ($this->kriteria as $kriteria) {
                $weightedScoreData[$alt['id']][$kriteria->id] =
                    ($normalisasiData[$alt['id']][$kriteria->id] ?? 0) * $kriteria->bobot;
            }
        }
        return $weightedScoreData;
    }

    private function updateAlternatifWithResults(array $normalisasiData, array $weightedScoreData): void
    {
        foreach ($this->alternatif as $index => $alt) {
            foreach ($this->kriteria as $kriteria) {
                $this->alternatif[$index]['normalisasi'][$kriteria->id] = $normalisasiData[$alt['id']][$kriteria->id] ?? 0;
                $this->alternatif[$index]['terbobot'][$kriteria->id] = $weightedScoreData[$alt['id']][$kriteria->id] ?? 0;
            }
        }
    }

    private function hitungSkorDanRanking(): void
    {
        foreach ($this->alternatif as $index => $alt) {
            $skorTotal = array_sum($alt['terbobot']);
            $this->alternatif[$index]['skor'] = $skorTotal;
        }

        usort($this->alternatif, fn($a, $b) => $b['skor'] <=> $a['skor']);
        foreach ($this->alternatif as $i => $alt) {
            $this->alternatif[$i]['ranking'] = $i + 1;
        }
    }

    private function simpanHasilSaw(array $nilaiAwal, array $normalisasiData, array $weightedScoreData): void
    {
        $this->dataLengkapSaw = [
            'kriteria' => collect($this->kriteria)->map(fn($k) => [
                'id' => $k->id,
                'nama_aspek' => $k->nama_aspek,
                'bobot' => $k->bobot,
                'tipe' => $k->tipe
            ])->toArray(),
            'nilai_awal' => $nilaiAwal,
            'normalisasi' => $normalisasiData,
            'weighted_score' => $weightedScoreData,
            'metadata' => [
                'total_kriteria' => count($this->kriteria),
                'total_alternatif' => count($this->alternatif),
                'tanggal_proses' => now()->format('Y-m-d H:i:s')
            ]
        ];

        DB::transaction(function () {
            $existing = HasilSpk::where('kelas_id', $this->kelasId)
                ->where('mapel_id', $this->mapelId)
                ->where('periode_id', $this->periodeId)
                ->where('metode', 'SAW')
                ->first();

            if ($existing) {
                $existing->details()->delete();
                $existing->delete();
            }

            $hasil = HasilSpk::create([
                'kelas_id'       => $this->kelasId,
                'mapel_id'       => $this->mapelId,
                'periode_id'     => $this->periodeId,
                'metode'         => 'SAW',
                'parameter_json' => json_encode($this->dataLengkapSaw),
                'status'         => 'DRAFT',
            ]);

            foreach ($this->alternatif as $alt) {
                $hasil->details()->create([
                    'santri_id' => $alt['id'],
                    'skor'      => $alt['skor'],
                    'ranking'   => $alt['ranking'],
                ]);
            }

            $this->hasilDraft = $hasil->load(['details.santri']);
        });
    }

    // === FUNGSI CRUD ===
public function saveAspek()
{
    $this->validate();

    AspekPenilaian::updateOrCreate(
        ['id' => $this->editId],
        [
            'periode_id' => $this->periodeId,
            'mapel_id'   => $this->mapelId,
            'kelas'      => $this->kelasNama,
            'nama_aspek' => $this->nama_aspek,
            'bobot'      => $this->bobot,
            'tipe'       => $this->tipe,
            'skala_max'  => $this->skala_max ?: null,  // ← UBAH INI: convert empty string ke NULL
        ]
    );

    $this->showForm = false;
    $this->resetFormFields();
    $this->loadKriteria();
    
    $this->dispatch('notify', [
        'type' => 'success',
        'message' => 'Aspek penilaian berhasil disimpan!'
    ]);
}

private function resetFormFields()
{
    $this->editId = null;
    $this->nama_aspek = '';
    $this->bobot = '';
    $this->tipe = 'benefit';
    $this->skala_max = '';
}

public function editAspek($id)
{
    $aspek = AspekPenilaian::find($id);
    if ($aspek) {
        $this->editId = $aspek->id;
        $this->nama_aspek = $aspek->nama_aspek;
        $this->bobot = $aspek->bobot;
        $this->tipe = $aspek->tipe;
        $this->skala_max = $aspek->skala_max;
        $this->showForm = true; // Tambahkan ini
    }
}

public function deleteAspek($id)
{
    AspekPenilaian::find($id)?->delete();
    $this->loadKriteria();
    session()->flash('success', 'Aspek penilaian berhasil dihapus.');
}

public function resetForm()
{
    $this->editId = null;
    $this->nama_aspek = '';
    $this->bobot = '';
    $this->tipe = 'benefit';
    $this->skala_max = '';
    $this->showForm = true;
}

    public function render()
    {
        return view('livewire.admin.proses-spk-saw', [
            'kriteria'        => $this->kriteria,
            'alternatif'      => $this->alternatif,
            'nilaiAlternatif' => $this->nilaiAlternatif,
            'hasilDraft'      => $this->hasilDraft,
            'hasilFinal'      => $this->hasilFinal,
        ])->layout('layouts.admin', ['title' => 'Proses SPK - SAW']);
    }
}
