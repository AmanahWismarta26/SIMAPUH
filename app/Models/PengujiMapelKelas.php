<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PengujiMapelKelas extends Model
{
    use HasFactory;

    protected $table = 'penguji_mapel_kelas';

    protected $fillable = [
        'user_id',
        'mapel_id',
        'kelas_id',
        'periode_id',
    ];

    public function user() {
        return $this->belongsTo(User::class);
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
}
