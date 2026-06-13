<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'nik',
        'nomor',
        'alamat',
        'ttl',
        'umur',
        'tujuan_negara',
        'tanggal_daftar',
        'kk',
        'ktp',
        'akte',
        'kartu_nikah',
        'ijazah',
        'surat_kesehatan',
        'bpjs',
        'surat_ijin_keluarga'
    ];
}
