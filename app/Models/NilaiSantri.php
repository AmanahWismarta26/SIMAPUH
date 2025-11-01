<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiSantri extends Model
{
    protected $table = 'nilai_santris'; // ← INI WAJIB

    protected $fillable = [
        'santri_id',
        'mapel_id',
        'kelas_id',
        'periode_id',
        'aspek_penilaian_id',
        'nilai',
        'penguji_utama_id',
        'penguji_delegasi_id',
    ];

    public function santri() {
        return $this->belongsTo(Santri::class);
    }

    public function mapel() {
        return $this->belongsTo(Mapel::class);
    }

    public function kelas() {
        return $this->belongsTo(Kelas::class);
    }

    public function periode() {
        return $this->belongsTo(Periode::class);
    }

    public function aspekPenilaian() {
        return $this->belongsTo(AspekPenilaian::class);
    }

    public function pengujiUtama() {
        return $this->belongsTo(User::class, 'penguji_utama_id');
    }

    public function pengujiDelegasi() {
        return $this->belongsTo(User::class, 'penguji_delegasi_id');
    }
}
