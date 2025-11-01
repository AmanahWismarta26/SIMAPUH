<?php

namespace App\Livewire\Penguji;

use Livewire\Component;
use App\Models\{Santri, Mapel, Kelas, Periode, AspekPenilaian, NilaiSantri};
use Illuminate\Support\Facades\Auth;
use App\Models\{KunciNilai, PengujiMapelKelas, DelegasiPenguji};
use App\Models\RekapNilai;

class InputNilai extends Component
{
    public $kelasId, $mapelId;
    public $periodeId;
    public $santriList = [];
    public $nilai = [];
    public $isLocked = false;
    public $pengujiUtamaId;
    public $pengujiDelegasiId;
    public $aspeks = [];
    
    // Debug info
    public $debugInfo = [];

    public function mount($kelas, $mapel)
    {
        $this->kelasId = $kelas;
        $this->mapelId = $mapel;
        $this->periodeId = Periode::where('is_active', true)->first()?->id;

        // Deteksi apakah user adalah delegasi
        $delegasi = DelegasiPenguji::where([
            'pengganti_id' => Auth::id(),
            'mapel_id' => $this->mapelId,
            'kelas_id' => $this->kelasId,
            'periode_id' => $this->periodeId,
        ])->where('mulai', '<=', now())
          ->where('selesai', '>=', now())
          ->first();

        if ($delegasi) {
            $this->pengujiUtamaId = $delegasi->penguji_id;
            $this->pengujiDelegasiId = Auth::id();
        } else {
            $this->pengujiUtamaId = Auth::id();
            $this->pengujiDelegasiId = null;
        }

        // Cek akses
        $isAuthorized = PengujiMapelKelas::where([
            'user_id' => $this->pengujiUtamaId,
            'kelas_id' => $kelas,
            'mapel_id' => $mapel,
            'periode_id' => $this->periodeId,
        ])->exists();

        if (!$isAuthorized) {
            abort(403, 'Anda tidak memiliki akses untuk kelas & mapel ini.');
        }

        $this->santriList = Santri::where('kelas_id', $kelas)->get();

        $this->isLocked = KunciNilai::where([
            'kelas_id' => $kelas,
            'mapel_id' => $mapel,
            'periode_id' => $this->periodeId,
        ])->value('is_locked') ?? false;

        // Dapatkan aspek penilaian
        $this->loadAspekPenilaian();
        
        // Load nilai yang sudah ada
        $this->loadExistingNilai();
    }

    private function loadAspekPenilaian()
    {
        // Dapatkan informasi kelas
        $kelasData = Kelas::find($this->kelasId);
        $namaKelas = $kelasData ? $kelasData->nama_kelas : null;
        
        // PERBAIKAN: Sesuaikan dengan struktur database yang ada
        // Kolom 'kelas' di database bisa berisi:
        // - Integer: 7, 8, 9, dst
        // - String: "7 A", "7 B", "7 C"
        // - NULL: untuk aspek universal
        
        $this->aspeks = AspekPenilaian::where('mapel_id', $this->mapelId)
            ->where(function($query) use ($namaKelas) {
                // Cari dengan nama kelas lengkap (mis: "7 A")
                if ($namaKelas) {
                    $query->where('kelas', $namaKelas);
                }
                
                // ATAU cari dengan kelas_id sebagai integer
                $query->orWhere('kelas', $this->kelasId);
                
                // ATAU cari dengan string kelas_id
                $query->orWhere('kelas', (string)$this->kelasId);
                
                // ATAU cari dengan pattern matching (untuk "7 A" dsb)
                if ($namaKelas) {
                    // Extract angka dari nama kelas (7 A -> 7)
                    $kelasNumber = preg_replace('/[^0-9]/', '', $namaKelas);
                    if ($kelasNumber) {
                        $query->orWhere('kelas', 'like', $kelasNumber . '%');
                    }
                }
                
                // ATAU ambil aspek universal (kelas = NULL)
                $query->orWhereNull('kelas');
            })
            ->where(function($query) {
                // Filter periode
                $query->where('periode_id', $this->periodeId)
                      ->orWhereNull('periode_id');
            })
            ->orderBy('nama_aspek', 'asc')
            ->get();

        // FALLBACK 1: Jika tidak ada, cari tanpa filter kelas spesifik
        if ($this->aspeks->isEmpty()) {
            $this->aspeks = AspekPenilaian::where('mapel_id', $this->mapelId)
                ->where(function($query) {
                    $query->where('periode_id', $this->periodeId)
                          ->orWhereNull('periode_id');
                })
                ->orderBy('nama_aspek', 'asc')
                ->get();
        }

        // FALLBACK 2: Jika masih kosong, ambil semua aspek untuk mapel ini
        if ($this->aspeks->isEmpty()) {
            $this->aspeks = AspekPenilaian::where('mapel_id', $this->mapelId)
                ->orderBy('nama_aspek', 'asc')
                ->get();
        }

        // Debug Info
        $allAspeksForMapel = AspekPenilaian::where('mapel_id', $this->mapelId)
            ->get(['id', 'nama_aspek', 'kelas', 'periode_id', 'tipe', 'skala_max'])
            ->toArray();

        $this->debugInfo = [
            'mapel_id' => $this->mapelId,
            'kelas_id' => $this->kelasId,
            'nama_kelas' => $namaKelas,
            'periode_id' => $this->periodeId,
            'aspek_found' => $this->aspeks->count(),
            'aspek_list' => $this->aspeks->map(function($a) {
                return [
                    'id' => $a->id,
                    'nama' => $a->nama_aspek,
                    'kelas' => $a->kelas,
                ];
            })->toArray(),
            'all_aspeks_in_db' => $allAspeksForMapel,
            'query_conditions' => [
                'nama_kelas_searched' => $namaKelas,
                'kelas_id_searched' => $this->kelasId,
            ]
        ];

        // Log untuk debugging
        \Log::info('🔍 Aspek Penilaian Debug:', $this->debugInfo);

        // Dispatch notifikasi jika tidak ada aspek
        if ($this->aspeks->isEmpty()) {
            $this->dispatch('notify', [
                'type' => 'warning',
                'message' => '⚠️ Belum ada aspek penilaian untuk mapel ini. Hubungi admin untuk menambahkan aspek penilaian.'
            ]);
        }
    }

    private function loadExistingNilai()
    {
        foreach ($this->aspeks as $aspek) {
            foreach ($this->santriList as $santri) {
                $existingNilai = NilaiSantri::where([
                    'santri_id' => $santri->id,
                    'mapel_id' => $this->mapelId,
                    'kelas_id' => $this->kelasId,
                    'periode_id' => $this->periodeId,
                    'aspek_penilaian_id' => $aspek->id,
                ])->value('nilai');
                
                $this->nilai[$santri->id][$aspek->id] = $existingNilai;
            }
        }
    }

    public function simpan()
    {
        if ($this->isLocked) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Nilai sudah dikunci, tidak dapat diubah.'
            ]);
            return;
        }

        // Cek apakah ada aspek penilaian
        if ($this->aspeks->isEmpty()) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Tidak dapat menyimpan. Belum ada aspek penilaian untuk mapel ini.'
            ]);
            return;
        }

        // Validasi input dinamis per aspek
        foreach ($this->nilai as $santriId => $aspeks) {
            foreach ($aspeks as $aspekId => $nilai) {
                if ($nilai === null || $nilai === '') continue;

                $aspek = $this->aspeks->firstWhere('id', $aspekId);
                $namaAspek = $aspek?->nama_aspek ?? 'Aspek';
                $tipeAspek = $aspek?->tipe ?? 'benefit';
                $skalaMax = $aspek?->skala_max ?? 100;

                // Validasi numerik
                if (!is_numeric($nilai)) {
                    $santri = $this->santriList->firstWhere('id', $santriId);
                    $this->dispatch('notify', [
                        'type' => 'error',
                        'message' => "Nilai untuk {$santri->nama} ({$namaAspek}) harus berupa angka."
                    ]);
                    return;
                }

                // Validasi range sesuai kriteria
                if ($tipeAspek === 'cost') {
                    if ($nilai < 0) {
                        $santri = $this->santriList->firstWhere('id', $santriId);
                        $this->dispatch('notify', [
                            'type' => 'error',
                            'message' => "Nilai {$namaAspek} untuk {$santri->nama} tidak boleh kurang dari 0."
                        ]);
                        return;
                    }
                } else {
                    if ($nilai < 0 || ($skalaMax && $nilai > $skalaMax)) {
                        $santri = $this->santriList->firstWhere('id', $santriId);
                        $maxText = $skalaMax ? $skalaMax : '∞';
                        $this->dispatch('notify', [
                            'type' => 'error',
                            'message' => "Nilai {$namaAspek} untuk {$santri->nama} harus berada di antara 0 dan {$maxText}."
                        ]);
                        return;
                    }
                }
            }
        }

        // Simpan nilai
        foreach ($this->nilai as $santriId => $aspeks) {
            foreach ($aspeks as $aspekId => $nilai) {
                if ($nilai === null || $nilai === '') continue;

                NilaiSantri::updateOrCreate(
                    [
                        'santri_id' => $santriId,
                        'mapel_id' => $this->mapelId,
                        'kelas_id' => $this->kelasId,
                        'periode_id' => $this->periodeId,
                        'aspek_penilaian_id' => $aspekId,
                    ],
                    [
                        'nilai' => $nilai,
                        'penguji_utama_id' => $this->pengujiUtamaId,
                        'penguji_delegasi_id' => $this->pengujiDelegasiId,
                    ]
                );
            }
        }

        // Update rekap nilai
        $this->updateRekapNilai();

        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Nilai berhasil disimpan!'
        ]);
    }

    private function updateRekapNilai()
    {
        foreach ($this->santriList as $santri) {
            $nilaiList = NilaiSantri::where('santri_id', $santri->id)
                ->where('mapel_id', $this->mapelId)
                ->where('kelas_id', $this->kelasId)
                ->where('periode_id', $this->periodeId)
                ->pluck('nilai');

            $jumlahAspek = $this->aspeks->count();
            $jumlahTerisi = $nilaiList->count();
            $rataRata = $jumlahTerisi > 0 ? round($nilaiList->avg(), 2) : 0;
            $lengkap = $jumlahTerisi === $jumlahAspek;
            $tidakPilihMapel = $jumlahTerisi === 0;

            RekapNilai::updateOrCreate(
                [
                    'santri_id' => $santri->id,
                    'mapel_id' => $this->mapelId,
                    'kelas_id' => $this->kelasId,
                    'periode_id' => $this->periodeId,
                ],
                [
                    'rata_rata' => $rataRata,
                    'nilai_lengkap' => $lengkap,
                    'aspek_terisi' => $jumlahTerisi,
                    'aspek_total' => $jumlahAspek,
                    'status' => $tidakPilihMapel ? 'Santri tidak memilih mapel ini' : null,
                ]
            );
        }
    }

    // Method untuk menampilkan debug info di view
    public function toggleDebug()
    {
        session()->put('show_debug', !session('show_debug', false));
    }

    public function render()
    {
        return view('livewire.penguji.input-nilai', [
            'aspeks' => $this->aspeks,
            'showDebug' => session('show_debug', false),
            'debugInfo' => $this->debugInfo,
        ])->layout('layouts.penguji');
    }
}