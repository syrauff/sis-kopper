<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class SuratKeluar extends Model
{
    use HasFactory;

    // Tentukan nama tabel
    protected $table = 'surat_keluars';

    
    protected $guarded = ['id'];
}
