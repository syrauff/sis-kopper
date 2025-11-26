<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Disposisi extends Model
{
    use HasFactory;

    protected $guarded = ['id'];

    protected $casts = [
        'diteruskan_kepada' => 'array',
        'instruksi' => 'array',
    ];

    public function suratMasuk()
    {
        return $this->belongsTo(SuratMasuk::class);
    }
}
