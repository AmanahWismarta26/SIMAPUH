<?php
// app/Models/AspekPenilaian.php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AspekPenilaian extends Model
{
    use HasFactory;

    protected $table = 'aspek_penilaians';

    protected $fillable = [
        'mapel_id',
        'kelas', 
        'periode_id',
        'nama_aspek',
        'tipe',        // 'benefit' atau 'cost'
        'skala_max',   // batas maksimal nilai
        'bobot'
    ];

    protected $casts = [
        'bobot' => 'decimal:3',
        'skala_max' => 'integer'
    ];

    /* ==========================
     *   Relasi
     * ========================== */
    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function nilaiSantri()
    {
        return $this->hasMany(NilaiSantri::class);
    }

    /* ==========================
     *   Scope & Helper
     * ========================== */

    // Ambil hanya kriteria utama SPK
    public function scopeKriteriaSPK($query)
    {
        return $query->whereIn('nama_aspek', [
            'Target Hafalan', 
            'Pelanggaran', 
            'Kelancaran Ujian'
        ]);
    }

    // Bobot default (fallback jika kolom bobot null)
    public function getBobotDefault()
    {
        return $this->bobot ?? match ($this->nama_aspek) {
            'Target Hafalan'    => 0.50,
            'Pelanggaran'       => 0.25,
            'Kelancaran Ujian'  => 0.25,
            default             => 0.33, // jika ada aspek baru
        };
    }

    // Validasi nilai berdasarkan skala_max dan tipe
    public function validateNilai($nilai)
    {
        if (!is_numeric($nilai)) {
            return "Nilai harus berupa angka";
        }

        // Benefit → 0 sampai skala_max (jika ada)
        if ($this->tipe === 'benefit') {
            if ($nilai < 0 || ($this->skala_max && $nilai > $this->skala_max)) {
                return "{$this->nama_aspek} harus antara 0-" . ($this->skala_max ?? '∞');
            }
        }

        // Cost → minimal 0, tidak ada batas maksimal
        if ($this->tipe === 'cost' && $nilai < 0) {
            return "{$this->nama_aspek} tidak boleh negatif";
        }

        return null; // valid
    }

    // Ambil tipe kriteria (fallback ke nama jika field kosong)
    public function getTipeKriteria()
    {
        return $this->tipe ?? ($this->nama_aspek === 'Pelanggaran' ? 'cost' : 'benefit');
    }
}
