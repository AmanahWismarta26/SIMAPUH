<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\{RekapNilai, Kelas, Mapel, Periode, Santri, AspekPenilaian, NilaiSantri};
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class RekapNilaiPage extends Component
{
    public $kelasId, $mapelId, $periodeId;
    public $kelasList = [], $mapelList = [], $periodeList = [];
    public $rekapList = [];
    public $hasilSpkList = [];
    public $aspeks = [];

    /**
     * Export data rekap nilai ke format CSV
     */
    public function exportExcel(): StreamedResponse
{
    $filename = 'rekap_nilai_' . now()->format('Ymd_His') . '.csv';

    $headers = [
        'Content-Type' => 'text/csv; charset=UTF-8',
        'Content-Disposition' => "attachment; filename={$filename}",
        'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
        'Pragma' => 'no-cache',
    ];

    $kelas = Kelas::find($this->kelasId);
    $kelasTingkat = $this->extractClassLevel($kelas->nama_kelas ?? '');

    $aspeks = AspekPenilaian::where('mapel_id', $this->mapelId)
        ->where('kelas', $kelasTingkat)
        ->where('periode_id', $this->periodeId)
        ->get();

    $rekapList = $this->getRekapDataFixed();

    // Update kolom header
    $columns = ['No', 'Nama Santri'];
    foreach ($aspeks as $aspek) {
        $columns[] = $aspek->nama_aspek;
    }
    $columns[] = 'Skor SPK'; // Tambah kolom Skor SPK
    $columns[] = 'Status';

    return Response::stream(function () use ($rekapList, $aspeks, $columns) {
        $handle = fopen('php://output', 'w');
        fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM
        fputcsv($handle, $columns);

        foreach ($rekapList as $index => $row) {
            $nilaiAspek = $row['nilai'] ?? [];
            $status = $row['status'] ?? '';
            $skorSpk = $row['skor_spk'] ?? null;

            $dataRow = [
                $index + 1,
                $row['nama'] ?? '-',
            ];

            // Nilai aspek tanpa koma desimal
            foreach ($aspeks as $aspek) {
                $nilai = $nilaiAspek[$aspek->id] ?? '';
                $dataRow[] = $nilai !== '' ? (int)$nilai : '-'; // Cast ke integer
            }

            // Skor SPK dengan 3 desimal atau '-'
            $dataRow[] = $skorSpk ? number_format($skorSpk, 3) : '-';
            $dataRow[] = $status;

            fputcsv($handle, $dataRow);
        }

        fclose($handle);
    }, 200, $headers);
}

    private function extractClassLevel(string $namaKelas): int
    {
        preg_match('/\d+/', $namaKelas, $matches);
        return (int) ($matches[0] ?? 0);
    }

    public function getRekapDataFixed(): array
    {
        if (!$this->kelasId || !$this->mapelId || !$this->periodeId) {
            return [];
        }

        $kelas = Kelas::with('tingkatan')->find($this->kelasId);
        if (!$kelas) {
            return [];
        }

        $kelasTingkat = $this->extractClassLevel($kelas->nama_kelas ?? '');

        $aspeks = AspekPenilaian::where('mapel_id', $this->mapelId)
            ->where('kelas', $kelasTingkat)
            ->where('periode_id', $this->periodeId)
            ->get();

        $santris = Santri::where('kelas_id', $this->kelasId)->get();
        if ($santris->isEmpty()) {
            return [];
        }

        $rekapNilai = RekapNilai::where('kelas_id', $this->kelasId)
            ->where('mapel_id', $this->mapelId)
            ->where('periode_id', $this->periodeId)
            ->get()
            ->keyBy('santri_id');

        $santriDataList = [];
        foreach ($santris as $santri) {
            $rekap = $rekapNilai[$santri->id] ?? null;
            $nilaiPerAspek = $this->getNilaiPerAspek($santri->id, $aspeks);
            $rataRataAsli = $this->hitungRataRataAsli($nilaiPerAspek);

            $santriDataList[] = [
                'santri' => $santri,
                'rekap' => $rekap,
                'nilai_per_aspek' => $nilaiPerAspek,
                'rata_rata_asli' => $rataRataAsli,
                'is_spk_result' => $rekap && !is_null($rekap->ranking),
                'spk_ranking' => $rekap?->ranking,
                'has_nilai' => $this->hasValidNilai($nilaiPerAspek)
            ];
        }

        $allSantriSorted = collect($santriDataList)->sortByDesc(function($item) {
            if (!$item['has_nilai']) return -999;
            return $item['rata_rata_asli'] ?? 0;
        })->values();

        $santriDenganNilai = $allSantriSorted->where('has_nilai', true);
        $nilaiKe10 = $santriDenganNilai->count() >= 10 ? 
            $santriDenganNilai->get(9)['rata_rata_asli'] : null;

        $santriSpk = collect($santriDataList)->where('is_spk_result', true);

        return $this->buildFinalRanking($santriSpk, $allSantriSorted, $nilaiKe10, $aspeks);
    }

   public function buildFinalRanking($santriSpk, $allSantriSorted, $nilaiKe10, $aspeks): array
{
    $finalResult = [];
    
    // GUNAKAN SUMBER DATA YANG KONSISTEN
    // Ambil santri dengan hasil SPK dari hasilSpkList (bukan dari RekapNilai)
    $santriDenganSpk = collect($this->hasilSpkList);
    
    if ($santriDenganSpk->isNotEmpty()) {
        // Santri dengan hasil SPK (ranking 1-10) tampil pertama sesuai ranking SPK
        $santriSpkSorted = $santriDenganSpk->sortBy('ranking');
        foreach ($santriSpkSorted as $spkData) {
            // Cari data santri lengkap
            $santriData = collect($allSantriSorted)->firstWhere('santri.id', $spkData['santri_id']);
            if ($santriData) {
                $finalResult[] = $this->buildSantriData($santriData, $spkData['ranking'], $aspeks, $nilaiKe10, true);
            }
        }
        
        // Santri tanpa SPK tampil setelahnya berdasarkan rata-rata
        $santriNonSpk = $allSantriSorted->reject(fn($item) => 
            $santriDenganSpk->contains('santri_id', $item['santri']->id)
        );
    } else {
        // Jika belum ada hasil SPK, tampilkan semua berdasarkan rata-rata
        $santriNonSpk = $allSantriSorted;
    }
    
    // Tambahkan santri non-SPK dengan posisi berurutan
    $currentPos = count($finalResult) + 1;
    foreach ($santriNonSpk as $nonSpkData) {
        $finalResult[] = $this->buildSantriData($nonSpkData, $currentPos, $aspeks, $nilaiKe10, false);
        $currentPos++;
    }
    
    return $finalResult;
}
   private function buildSantriData($santriData, $position, $aspeks, $nilaiKe10, $isFromSpkResult = false): array
{
    $santri = $santriData['santri'];
    $rekap = $santriData['rekap'];
    $nilaiPerAspek = $santriData['nilai_per_aspek'];
    $hasNilai = $santriData['has_nilai'];
    
    // KONSISTEN: Hanya gunakan hasilSpkList sebagai sumber SPK
    $spkResult = collect($this->hasilSpkList)->firstWhere('santri_id', $santri->id);
    $isSpkResult = !is_null($spkResult);

    // Logika penentuan status
    if (!$hasNilai) {
        $status = 'Tidak memilih mapel ini';
    } elseif ($isSpkResult && $spkResult['ranking'] <= 10) {
        // Santri masuk top 10 SPK (ranking 1-10)
        $status = 'Kandidat Terbaik SPK ke-' . $spkResult['ranking'];
    } elseif (empty($this->hasilSpkList)) {
        // Belum ada hasil SPK sama sekali
        $status = 'Hitung SPK';
    } else {
        // Santri ada nilai tapi tidak masuk top 10 SPK (atau ranking > 10)
        $status = 'Cukup';
    }

    return [
        'nama' => $santri->nama,
        'nilai' => $nilaiPerAspek,
        'status' => $status,
        'is_spk_result' => $isSpkResult,
        'ranking' => $isSpkResult ? $spkResult['ranking'] : null,
        'position' => $position,
        'santri_id' => $santri->id,
        // PERBAIKAN: Tampilkan skor SPK jika ada data SPK (tidak peduli ranking berapa)
        'skor_spk' => $isSpkResult ? $spkResult['skor_spk'] : null,
        'rata_rata' => $santriData['rata_rata_asli'],
    ];
}
/**
 * Method untuk mendengarkan event refresh dari SPK
 */
protected $listeners = [
    'refreshRekapNilai' => 'handleRefreshFromSpk',
    'spk-completed' => 'handleSpkCompleted'
];

/**
 * Handle refresh yang dipanggil dari komponen SPK
 */
public function handleRefreshFromSpk()
{
    $this->loadData();
    $this->dispatch('notify', [
        'type' => 'success', 
        'message' => 'Data rekap nilai telah diperbarui setelah proses SPK selesai.'
    ]);
}

/**
 * Handle event ketika SPK selesai diproses
 */
public function handleSpkCompleted($data = [])
{
    // Hanya refresh jika parameter sesuai dengan yang sedang aktif
    if (isset($data['periode_id'], $data['kelas_id'], $data['mapel_id'])) {
        if ($data['periode_id'] == $this->periodeId && 
            $data['kelas_id'] == $this->kelasId && 
            $data['mapel_id'] == $this->mapelId) {
            $this->loadData();
        }
    } else {
        // Jika tidak ada data spesifik, refresh saja
        $this->loadData();
    }
}
    private function determineNonSpkStatus($position): string
{
    if (empty($this->hasilSpkList)) {
        return 'Hitung SPK';
    }
    return $position > 10 ? 'Cukup' : 'Hitung SPK';
}


    private function hasValidNilai(array $nilaiPerAspek): bool
    {
        return collect($nilaiPerAspek)->filter(fn($n) => !is_null($n) && $n > 0)->isNotEmpty();
    }

    private function hitungRataRataAsli(array $nilaiPerAspek): ?float
    {
        $nilaiValid = collect($nilaiPerAspek)->filter(fn($n) => !is_null($n) && $n > 0);
        if ($nilaiValid->isEmpty()) return null;

        $aspeks = AspekPenilaian::whereIn('id', array_keys($nilaiPerAspek))->get()->keyBy('id');

        $total = 0;
        $bobotSum = 0;

        foreach ($nilaiPerAspek as $aspekId => $nilai) {
            if (is_null($nilai) || $nilai <= 0) continue;

            $aspek = $aspeks[$aspekId] ?? null;
            if (!$aspek) continue;

            $bobot = $aspek->bobot ?? 1;
            if ($aspek->tipe === 'cost') $nilai = $nilai > 0 ? (1 / $nilai) : 0;
            if ($aspek->skala_max) $nilai = $nilai / $aspek->skala_max * 100;

            $total += $nilai * $bobot;
            $bobotSum += $bobot;
        }

        return $bobotSum > 0 ? $total / $bobotSum : null;
    }

    private function getNilaiPerAspek(int $santriId, Collection $aspeks): array
    {
        $nilaiData = NilaiSantri::where('santri_id', $santriId)
            ->where('mapel_id', $this->mapelId)
            ->where('kelas_id', $this->kelasId)
            ->where('periode_id', $this->periodeId)
            ->whereIn('aspek_penilaian_id', $aspeks->pluck('id'))
            ->get()
            ->keyBy('aspek_penilaian_id');

        $nilaiPerAspek = [];
        foreach ($aspeks as $aspek) {
            $nilaiPerAspek[$aspek->id] = $nilaiData->get($aspek->id)?->nilai ?? null;
        }
        return $nilaiPerAspek;
    }

    private function hasColumn(string $columnName): bool
    {
        return Schema::hasColumn('rekap_nilai', $columnName);
    }

    public function getHasilSpk(): array
{
    $hasilSpk = \App\Models\HasilSpk::with(['details.santri'])
        ->where('kelas_id', $this->kelasId)
        ->where('mapel_id', $this->mapelId) 
        ->where('periode_id', $this->periodeId)
        ->where('metode', 'SAW')
        ->latest()
        ->first();

    if (!$hasilSpk) return [];

    // PERBAIKAN: Ambil SEMUA santri dengan skor (tidak hanya ranking 1-10)
    return $hasilSpk->details()
        ->orderBy('ranking')
        ->with('santri')
        ->get()
        ->map(fn($detail) => [
            'santri_id' => $detail->santri_id,
            'nama' => $detail->santri->nama,
            'ranking' => (int) $detail->ranking,
            'skor_spk' => (float) $detail->skor, // Pastikan ini ada
            'status' => $detail->ranking <= 10 ? 'Kandidat Terbaik SPK' : 'Cukup',
        ])->toArray();
}


    public function finalisasiSpkKeRekap($hasilSpkId)
    {
        try {
            DB::transaction(function() use ($hasilSpkId) {
                $hasilSpk = \App\Models\HasilSpk::with('details.santri')->findOrFail($hasilSpkId);
                foreach ($hasilSpk->details as $detail) {
                    RekapNilai::updateOrCreate(
                        [
                            'santri_id' => $detail->santri_id,
                            'mapel_id' => $this->mapelId,
                            'kelas_id' => $this->kelasId,
                            'periode_id' => $this->periodeId,
                        ],
                        [
                            'ranking' => $detail->ranking,
                            'skor_spk' => $detail->skor,
                            'finalisasi_at' => now(),
                        ]
                    );
                }
                $hasilSpk->update(['status' => 'FINALIZED']);
            });

            $this->loadData();
            session()->flash('message', 'Hasil SPK berhasil difinalisasi ke rekap nilai.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal finalisasi SPK: ' . $e->getMessage());
        }
    }

    public function resetSpk()
    {
        try {
            DB::transaction(function() {
                RekapNilai::where('kelas_id', $this->kelasId)
                    ->where('mapel_id', $this->mapelId)
                    ->where('periode_id', $this->periodeId)
                    ->whereNotNull('ranking')
                    ->update([
                        'ranking' => null,
                        'skor_spk' => null,
                        'finalisasi_at' => null,
                    ]);

                \App\Models\HasilSpk::where('kelas_id', $this->kelasId)
                    ->where('mapel_id', $this->mapelId)
                    ->where('periode_id', $this->periodeId)
                    ->delete();
            });

            $this->loadData();
            session()->flash('message', 'Data SPK berhasil direset.');
        } catch (\Exception $e) {
            session()->flash('error', 'Gagal reset SPK: ' . $e->getMessage());
        }
    }

    public function mount()
    {
        $this->kelasList = Kelas::all();
        $this->mapelList = Mapel::all();
        $this->periodeList = Periode::all();

        $this->kelasId = $this->kelasList->first()?->id;
        $this->mapelId = $this->mapelList->first()?->id;
        $this->periodeId = $this->periodeList->first()?->id;

        $this->loadData();
    }

    public function updatedKelasId()   { $this->loadData(); }
    public function updatedMapelId()   { $this->loadData(); }
    public function updatedPeriodeId() { $this->loadData(); }

   public function loadData()
{
    if (!$this->kelasId || !$this->mapelId || !$this->periodeId) {
        $this->aspeks = collect();
        $this->rekapList = [];
        $this->hasilSpkList = [];
        return;
    }

    $kelas = Kelas::with('tingkatan')->find($this->kelasId);
    if (!$kelas) {
        $this->aspeks = collect();
        $this->rekapList = [];
        $this->hasilSpkList = [];
        return;
    }

    $kelasTingkat = $this->extractClassLevel($kelas->nama_kelas ?? '');

    $this->aspeks = AspekPenilaian::where('mapel_id', $this->mapelId)
        ->where('kelas', $kelasTingkat)
        ->where('periode_id', $this->periodeId)
        ->get();

    // PENTING: Load hasil SPK DULU sebelum rekap
    $this->hasilSpkList = $this->getHasilSpk();
    $this->rekapList = $this->getRekapDataFixed();
}

    public function refresh()
    {
        $this->loadData();
        session()->flash('message', 'Data berhasil diperbarui.');
    }

    public function export()
    {
        return $this->exportExcel();
    }

    public function render()
    {
        return view('livewire.admin.rekap-nilai')
            ->layout('layouts.admin', ['title' => 'Rekap Nilai Santri']);
    }
}
