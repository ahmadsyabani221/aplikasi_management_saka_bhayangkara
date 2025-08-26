<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class PengajuanSurat extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'judul',
        'keperluan',
        'tanggal_pengajuan',
        'status',
        'catatan',
        'file_surat',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
