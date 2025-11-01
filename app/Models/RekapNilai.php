<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;

class RekapNilai extends Model
{
    protected $table = 'rekap_nilai';
    
    protected $fillable = [
        'santri_id', 
        'mapel_id', 
        'kelas_id', 
        'periode_id',
        'rata_rata', 
        'nilai_lengkap', 
        'aspek_terisi', 
        'aspek_total', 
        'nilai_aspek',
        // Tambahan kolom SPK
        'original_rata_rata',
        'ranking',
        'skor_spk',
        'finalisasi_at'
    ];

    protected $casts = [
        'nilai_aspek' => 'array',
        'rata_rata' => 'decimal:2',
        'original_rata_rata' => 'decimal:2',
        'skor_spk' => 'decimal:6',
        'nilai_lengkap' => 'boolean',
        'aspek_terisi' => 'integer',
        'aspek_total' => 'integer',
        'ranking' => 'integer',
        'finalisasi_at' => 'datetime',
    ];

    // Relationships
    public function santri()
    {
        return $this->belongsTo(Santri::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    // Scopes untuk query yang sering digunakan
    public function scopeForFilter($query, $kelasId, $mapelId, $periodeId)
    {
        return $query->where('kelas_id', $kelasId)
                    ->where('mapel_id', $mapelId)
                    ->where('periode_id', $periodeId);
    }

    public function scopeHasSpkResult($query)
    {
        return $query->whereNotNull('ranking');
    }

    public function scopeTopRanking($query, $limit = 10)
    {
        return $query->whereNotNull('ranking')
                    ->where('ranking', '<=', $limit)
                    ->orderBy('ranking');
    }

protected function status(): Attribute
{
    return Attribute::make(
        get: function () {
            if (!$this->nilai_lengkap) {
                return $this->aspek_terisi == 0 ? 'Tidak Memilih Mapel' : 'Pending';
            }
            
            if ($this->ranking) {
                return 'SPK Ranking ' . $this->ranking;
            }
            
            // Status untuk santri yang sudah lengkap nilainya
            return 'Terbaik'; // atau logika lain sesuai kebutuhan
        }
    );
}

    // Accessor untuk cek apakah hasil SPK
    protected function isSpkResult(): Attribute
    {
        return Attribute::make(
            get: fn () => !is_null($this->ranking)
        );
    }

    // Method untuk update data SPK
    public function updateSpkData(int $ranking, float $skorSpk, ?float $originalRataRata = null): void
{
    $this->update([
        'ranking' => $ranking,
        'skor_spk' => $skorSpk,
        'original_rata_rata' => $originalRataRata ?? $this->rata_rata,
        'finalisasi_at' => now(),
        // PENTING: JANGAN update rata_rata agar urutan tetap sama
        // 'rata_rata' => $skorSpk,  // <-- INI YANG MENYEBABKAN MASALAH
    ]);
}


    // Method untuk reset data SPK
   public function resetSpkData(): void
{
    $originalRataRata = $this->original_rata_rata;
    
    $this->update([
        'ranking' => null,
        'skor_spk' => null,
        'original_rata_rata' => null,
        'finalisasi_at' => null,
    ]);
    
    // Kembalikan nilai rata_rata asli jika ada
    if ($originalRataRata !== null) {
        $this->update(['rata_rata' => $originalRataRata]);
    }
}
    // Method untuk get nilai asli (sebelum SPK)
    public function getNilaiAsli(): float
    {
        return $this->original_rata_rata ?? $this->rata_rata;
    }


}