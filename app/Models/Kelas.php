<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    protected $table = 'kelas'; // Tambahkan ini, opsional tapi aman

    protected $fillable = [
        'nama_kelas',
        'tingkatan_id',
        'periode_id',
        'is_active',
        'is_excluded_from_ranking',
    ];

    public function santris()
    {
        return $this->hasMany(Santri::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }

    public function nilaiSantris()
    {
        return $this->hasMany(NilaiSantri::class);
    }

    public function tingkatan()
    {
        return $this->belongsTo(Tingkatan::class);
    }


    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }
}
