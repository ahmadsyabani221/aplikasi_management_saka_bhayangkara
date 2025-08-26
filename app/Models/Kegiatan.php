<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'nama_kegiatan',
        'deskripsi',
        'tanggal',
    ];

    public function izinKegiatan()
    {
        return $this->hasMany(IzinKegiatan::class);
    }

    public function absensiKegiatan()
    {
        return $this->hasMany(AbsensiKegiatan::class);
    }
}

