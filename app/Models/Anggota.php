<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    protected $table = 'anggota';

    protected $fillable = [
        'user_id',
        'nama',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'golongan_darah',
        'jabatan',
        'agama',
        'golongan',
        'alamat',
        'no_hp',
        'asal_sekolah',
        'ranting',
        'riwayat_penyakit',
        'no_anggota',
        'angkatan',
        'status_keaktifan',
    ];

    /**
     * Relasi ke user (setiap anggota dimiliki oleh satu user)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
