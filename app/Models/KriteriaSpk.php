<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KriteriaSpk extends Model
{
    protected $table = 'kriteria_spk';

    protected $fillable = [
        'nama_aspek', 'bobot', 'tipe', 'periode_id', 'kelas_id', 'mapel_id',
    ];
}
