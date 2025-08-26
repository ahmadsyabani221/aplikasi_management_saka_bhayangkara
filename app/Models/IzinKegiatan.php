<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IzinKegiatan extends Model
{
    use HasFactory;

    protected $table = 'izin_kegiatan'; // <- pakai tabel singular

    protected $fillable = [
        'user_id',
        'judul',
        'keterangan',
        'tanggal_mulai',
        'tanggal_selesai',
        'status',
        'catatan',
    ];
}
