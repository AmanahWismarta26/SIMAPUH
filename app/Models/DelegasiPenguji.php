<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DelegasiPenguji extends Model
{
    use HasFactory;
    protected $table = 'delegasi_penguji';

    protected $fillable = [
        'penguji_id',
        'pengganti_id',
        'mapel_id',
        'kelas_id',
        'periode_id',
        'mulai',
        'selesai',
        'keterangan',
    ];

    public function pengujiUtama()
    {
        return $this->belongsTo(User::class, 'penguji_id');
    }

    public function pengganti()
    {
        return $this->belongsTo(User::class, 'pengganti_id');
    }

    public function mapel()
    {
        return $this->belongsTo(Mapel::class);
    }

    public function kelas()
    {
        return $this->belongsTo(Kelas::class);
    }

    public function periode()
    {
        return $this->belongsTo(Periode::class);
    }
}

