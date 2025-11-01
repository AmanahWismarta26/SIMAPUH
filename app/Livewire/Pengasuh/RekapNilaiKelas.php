<?php

namespace App\Livewire\Pengasuh;

use Livewire\Component;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Periode;
use App\Models\Santri;
use App\Models\NilaiSantri;
use App\Models\AspekPenilaian;
use App\Models\RekapNilai;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Illuminate\Support\Facades\Response;

class RekapNilaiKelas extends Component
{
    public $kelasId;
    public $mapelId;
    public $periodeId;
    
    public $kelasList = [];
    public $mapelList = [];
    public $periodeList = [];
    
    public $rekapList = [];
    public $aspeks = [];
    public $hasilSpkList = [];

    public function mount()
    {
        $this->kelasList = Kelas::all();
        $this->mapelList = Mapel::all();
        $this->periodeList = Periode::all();

        // Set default values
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

        $kelas = Kelas::find($this->kelasId);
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

        // Load hasil SPK terlebih dahulu
        $this->hasilSpkList = $this->getHasilSpk();
        $this->rekapList = $this->getRekapDataFixed();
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

        $kelas = Kelas::find($this->kelasId);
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
        
        $santriDenganSpk = collect($this->hasilSpkList);
        
        if ($santriDenganSpk->isNotEmpty()) {
            // Santri dengan hasil SPK tampil pertama sesuai ranking
            $santriSpkSorted = $santriDenganSpk->sortBy('ranking');
            foreach ($santriSpkSorted as $spkData) {
                $santriData = collect($allSantriSorted)->firstWhere('santri.id', $spkData['santri_id']);
                if ($santriData) {
                    $finalResult[] = $this->buildSantriData($santriData, $spkData['ranking'], $aspeks, $nilaiKe10, true);
                }
            }
            
            // Santri tanpa SPK
            $santriNonSpk = $allSantriSorted->reject(fn($item) => 
                $santriDenganSpk->contains('santri_id', $item['santri']->id)
            );
        } else {
            $santriNonSpk = $allSantriSorted;
        }
        
        // Tambahkan santri non-SPK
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
        $nilaiPerAspek = $santriData['nilai_per_aspek'];
        $hasNilai = $santriData['has_nilai'];
        
        $spkResult = collect($this->hasilSpkList)->firstWhere('santri_id', $santri->id);
        $isSpkResult = !is_null($spkResult);

        // Tentukan status
        if (!$hasNilai) {
            $status = 'Tidak memilih mapel ini';
        } elseif ($isSpkResult && $spkResult['ranking'] <= 10) {
            $status = 'Kandidat Terbaik SPK ke-' . $spkResult['ranking'];
        } elseif (empty($this->hasilSpkList)) {
            $status = 'Belum ada hasil SPK';
        } else {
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
            'skor_spk' => $isSpkResult ? $spkResult['skor_spk'] : null,
            'rata_rata' => $santriData['rata_rata_asli'],
        ];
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

        return $hasilSpk->details()
            ->orderBy('ranking')
            ->with('santri')
            ->get()
            ->map(fn($detail) => [
                'santri_id' => $detail->santri_id,
                'nama' => $detail->santri->nama,
                'ranking' => (int) $detail->ranking,
                'skor_spk' => (float) $detail->skor,
                'status' => $detail->ranking <= 10 ? 'Kandidat Terbaik SPK' : 'Cukup',
            ])->toArray();
    }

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

        $columns = ['No', 'Nama Santri'];
        foreach ($aspeks as $aspek) {
            $columns[] = $aspek->nama_aspek;
        }
        $columns[] = 'Skor SPK';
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

                foreach ($aspeks as $aspek) {
                    $nilai = $nilaiAspek[$aspek->id] ?? '';
                    $dataRow[] = $nilai !== '' ? (int)$nilai : '-';
                }

                $dataRow[] = $skorSpk ? number_format($skorSpk, 3) : '-';
                $dataRow[] = $status;

                fputcsv($handle, $dataRow);
            }

            fclose($handle);
        }, 200, $headers);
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

    public function lihatRekap()
    {
        $this->loadData();
    }

    public function getStatusClass($status): string
    {
        if (str_contains($status, 'Kandidat Terbaik')) return 'status-success';
        if (str_contains($status, 'Hitung SPK')) return 'status-warning';
        if ($status === 'Cukup') return 'status-info';
        return 'status-muted';
    }

    public function render()
    {
        return view('livewire.pengasuh.rekap-nilai-kelas')
            ->layout('layouts.pengasuh', [
                'title' => 'Rekap Nilai Kelas',
            ]);
    }
}