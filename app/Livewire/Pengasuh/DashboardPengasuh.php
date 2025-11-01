<?php

namespace App\Livewire\Pengasuh;

use Livewire\Component;
use App\Models\Santri;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\NilaiSantri;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DashboardPengasuh extends Component
{
    public $totalSantri;
    public $totalKelas;
    public $totalMapel;
    public $rataRataNilai;

    public $nilaiPerKelas = [];
    public $nilaiPerMapel = [];
    public $topSantri = [];
    public $bottomSantri = [];
    public $nilaiDistribusi = [];

    public function mount()
    {
        $this->loadDashboardData();
    }

    public function loadDashboardData()
    {
        // === 1️⃣ KPI Utama ===
        $this->totalSantri = Santri::count();
        $this->totalKelas  = Kelas::count();
        $this->totalMapel  = Mapel::count();
        // FIXED: Ganti nilai_santri -> nilai_santris
        $this->rataRataNilai = round(DB::table('nilai_santris')->avg('nilai') ?? 0, 2);

        Log::info('Dashboard KPI:', [
            'total_santri' => $this->totalSantri,
            'total_kelas' => $this->totalKelas,
            'total_mapel' => $this->totalMapel,
            'rata_nilai' => $this->rataRataNilai
        ]);

        // === 2️⃣ Top 5 Kelas Berdasarkan Nilai ===
        $this->nilaiPerKelas = $this->getNilaiPerKelas();
        Log::info('Nilai Per Kelas:', $this->nilaiPerKelas);

        // === 3️⃣ Rata-rata Nilai per Mapel ===
        $this->nilaiPerMapel = $this->getNilaiPerMapel();
        Log::info('Nilai Per Mapel:', $this->nilaiPerMapel);

        // === 4️⃣ Top & Bottom 5 Santri ===
        $this->hitungTopBottomSantri();
        Log::info('Top Santri:', $this->topSantri);
        Log::info('Bottom Santri:', $this->bottomSantri);

        // === 5️⃣ Distribusi Nilai Santri ===
        $this->nilaiDistribusi = $this->hitungDistribusiNilai();
        Log::info('Distribusi Nilai:', $this->nilaiDistribusi);
    }

    private function getNilaiPerKelas()
    {
        try {
            // FIXED: Ganti nilai_santri -> nilai_santris
            $result = DB::table('kelas')
                ->select(
                    'kelas.id',
                    'kelas.nama_kelas as nama',
                    DB::raw('COALESCE(AVG(nilai_santris.nilai), 0) as rata_rata')
                )
                ->leftJoin('santris', 'kelas.id', '=', 'santris.kelas_id')
                ->leftJoin('nilai_santris', 'santris.id', '=', 'nilai_santris.santri_id')
                ->groupBy('kelas.id', 'kelas.nama_kelas')
                ->orderByDesc('rata_rata')
                ->limit(5)
                ->get()
                ->map(function ($kelas) {
                    return [
                        'nama' => $kelas->nama,
                        'nilai' => round($kelas->rata_rata, 2)
                    ];
                })
                ->toArray();

            Log::info("Nilai per kelas loaded successfully", ['count' => count($result)]);
            return $result;

        } catch (\Exception $e) {
            Log::error("Error loading nilai per kelas: " . $e->getMessage());
            Log::error("Stack trace: " . $e->getTraceAsString());
            return [];
        }
    }

    private function getNilaiPerMapel()
    {
        try {
            // FIXED: Ganti nilai_santri -> nilai_santris
            return DB::table('mapels')
                ->select(
                    'mapels.id',
                    'mapels.nama_mapel as nama',
                    DB::raw('COALESCE(AVG(nilai_santris.nilai), 0) as rata_rata')
                )
                ->leftJoin('nilai_santris', 'mapels.id', '=', 'nilai_santris.mapel_id')
                ->groupBy('mapels.id', 'mapels.nama_mapel')
                ->orderByDesc('rata_rata')
                ->limit(5)
                ->get()
                ->map(function ($mapel) {
                    return [
                        'nama' => $mapel->nama,
                        'nilai' => round($mapel->rata_rata, 2)
                    ];
                })
                ->toArray();
        } catch (\Exception $e) {
            Log::error('Error loading nilai per mapel: ' . $e->getMessage());
            return [];
        }
    }

    private function hitungTopBottomSantri()
    {
        try {
            // FIXED: Ganti nilai_santri -> nilai_santris
            $santriWithNilai = DB::table('santris')
                ->select(
                    'santris.id',
                    'santris.nama',
                    DB::raw('COALESCE(AVG(nilai_santris.nilai), 0) as rata_rata')
                )
                ->leftJoin('nilai_santris', 'santris.id', '=', 'nilai_santris.santri_id')
                ->groupBy('santris.id', 'santris.nama')
                ->having('rata_rata', '>', 0)
                ->orderByDesc('rata_rata')
                ->get();

            // Top 5 Santri
            $this->topSantri = $santriWithNilai->take(5)
                ->map(function ($santri) {
                    return [
                        'nama' => $santri->nama,
                        'nilai' => round($santri->rata_rata, 2)
                    ];
                })
                ->toArray();

            // Bottom 5 Santri
            $this->bottomSantri = $santriWithNilai
                ->reverse()
                ->take(5)
                ->reverse()
                ->map(function ($santri) {
                    return [
                        'nama' => $santri->nama,
                        'nilai' => round($santri->rata_rata, 2)
                    ];
                })
                ->values()
                ->toArray();

        } catch (\Exception $e) {
            Log::error("Error loading top/bottom santri: " . $e->getMessage());
            $this->topSantri = [];
            $this->bottomSantri = [];
        }
    }

    private function hitungDistribusiNilai()
    {
        try {
            // FIXED: Ganti nilai_santri -> nilai_santris
            $distribusi = DB::table('nilai_santris')
                ->selectRaw('
                    SUM(CASE WHEN nilai BETWEEN 0 AND 59 THEN 1 ELSE 0 END) as range_0_59,
                    SUM(CASE WHEN nilai BETWEEN 60 AND 69 THEN 1 ELSE 0 END) as range_60_69,
                    SUM(CASE WHEN nilai BETWEEN 70 AND 79 THEN 1 ELSE 0 END) as range_70_79,
                    SUM(CASE WHEN nilai BETWEEN 80 AND 89 THEN 1 ELSE 0 END) as range_80_89,
                    SUM(CASE WHEN nilai BETWEEN 90 AND 100 THEN 1 ELSE 0 END) as range_90_100
                ')
                ->first();

            return [
                ['range' => '0-59', 'count' => $distribusi->range_0_59 ?? 0],
                ['range' => '60-69', 'count' => $distribusi->range_60_69 ?? 0],
                ['range' => '70-79', 'count' => $distribusi->range_70_79 ?? 0],
                ['range' => '80-89', 'count' => $distribusi->range_80_89 ?? 0],
                ['range' => '90-100', 'count' => $distribusi->range_90_100 ?? 0],
            ];
        } catch (\Exception $e) {
            Log::error('Error loading distribusi nilai: ' . $e->getMessage());
            return [
                ['range' => '0-59', 'count' => 0],
                ['range' => '60-69', 'count' => 0],
                ['range' => '70-79', 'count' => 0],
                ['range' => '80-89', 'count' => 0],
                ['range' => '90-100', 'count' => 0],
            ];
        }
    }

    public function render()
    {
        return view('livewire.pengasuh.dashboard-pengasuh')
            ->layout('layouts.pengasuh', ['title' => 'Dashboard Pengasuh']);
    }
}