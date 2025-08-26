<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Surat extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_surat',
        'judul',
        'isi',
        'tanggal_surat',
        'tujuan',
        'perihal',
        'ditandatangani_oleh',
        'file_pdf',
        'created_by',
    ];
}

