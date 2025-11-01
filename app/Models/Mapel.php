<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    protected $fillable = ['nama', 'kode', 'kelas'];

   public function nilaiSantris()
{
    return $this->hasMany(NilaiSantri::class);
}

    public function santris()
    {
        return $this->belongsToMany(Santri::class, 'mapel_santri')
                    ->withPivot(['periode_id', 'is_active', 'nilai_lengkap', 'progress_penilaian', 'archived_at'])
                    ->withTimestamps();
    }
public function hasilSpkDetails()
{
    return $this->hasMany(\App\Models\HasilSpkDetail::class, 'mapel_id');
}
public function hasilSpk()
{
    return $this->hasMany(HasilSpk::class, 'mapel_id');
}


}
