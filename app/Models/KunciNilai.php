<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KunciNilai extends Model
{
    protected $fillable = ['kelas_id', 'mapel_id', 'periode_id', 'is_locked'];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}
