<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Tingkatan extends Model
{
    protected $fillable = ['nama', 'jenjang_id', 'kelas'];

    public function santri()
    {
        return $this->hasMany(Santri::class);
    }

    public function jenjang()
    {
        return $this->belongsTo(Jenjang::class);
    }

    public function kelas()
{
    return $this->hasMany(Kelas::class);
}

}

