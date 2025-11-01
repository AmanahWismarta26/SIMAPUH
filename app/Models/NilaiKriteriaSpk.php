<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiKriteriaSpk extends Model
{
    protected $table = 'nilai_kriteria_spk';

    protected $fillable = [
        'santri_id', 'kriteria_spk_id', 'periode_id', 'kelas_id', 'mapel_id', 'nilai',
    ];
}
