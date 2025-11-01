<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Santri extends Model
{
    protected $fillable = ['nama','nisn','gender','kelas_id'];

    public function kelas(){ 
        return $this->belongsTo(Kelas::class); 
    }
    
    public function mapels(){ 
        return $this->belongsToMany(Mapel::class, 'mapel_santri')
                    ->withPivot(['periode_id','is_active','nilai_lengkap','progress_penilaian','archived_at'])
                    ->withTimestamps(); 
    }

    public function nilai()
    {
        return $this->hasMany(NilaiSantri::class);
    }

    public function santris()
    {
        return $this->hasMany(Santri::class);
    }

    public function nilaiSantris()
    {
        return $this->hasMany(NilaiSantri::class);
    }

    // ✅ TAMBAHAN: Relasi untuk SPK
    public function rekapNilai()
    {
        return $this->hasMany(RekapNilai::class, 'santri_id');
    }

    public function hasilSpkDetails()
    {
        return $this->hasMany(HasilSpkDetail::class, 'santri_id');
    }

    // ✅ TAMBAHAN: Accessor untuk NIS (menggunakan NISN yang sudah ada)
    public function getNisAttribute()
    {
        return $this->nisn ?? ('NISN' . str_pad($this->id, 4, '0', STR_PAD_LEFT));
    }
}