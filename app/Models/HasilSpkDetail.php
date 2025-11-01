<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HasilSpkDetail extends Model
{
    use HasFactory;

    protected $table = 'hasil_spk_detail';

protected $fillable = [
    'hasil_spk_id',
    'santri_id', 
    'skor', 
    'ranking'
];

    protected $casts = [
        'skor' => 'decimal:4',
        'ranking' => 'integer',
    ];

    public function hasilSpk(): BelongsTo
    {
        return $this->belongsTo(HasilSpk::class);
    }

    public function santri(): BelongsTo
    {
        return $this->belongsTo(Santri::class);
    }

     public function mapel()
    {
        return $this->belongsTo(Mapel::class, 'mapel_id');
    }
}
