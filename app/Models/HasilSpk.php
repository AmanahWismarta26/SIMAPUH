<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HasilSpk extends Model
{
    protected $table = 'hasil_spk';

protected $fillable = [
    'kelas_id',
    'mapel_id', 
    'periode_id',
    'metode',
    'parameter_json',
    'status',        
    'finalized_by',
    'finalized_at',
    'dokumen_path'
];
    

    // Relasi ke Kelas
    public function kelas(): BelongsTo
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    // Relasi ke Mapel
    public function mapel(): BelongsTo
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }

    // Relasi ke Periode
    public function periode(): BelongsTo
    {
        return $this->belongsTo(Periode::class, 'periode_id');
    }

    

    // Relasi ke Detail SPK
public function details()
{
    return $this->hasMany(HasilSpkDetail::class)->orderBy('ranking', 'asc');
}

    // Relasi ke User yang finalize
    public function finalizedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'finalized_by');
    }
}
