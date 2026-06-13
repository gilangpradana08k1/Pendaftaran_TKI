<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mails extends Model
{
    use HasFactory;
    protected $table = 'mails'; // Nama tabel di database
    protected $fillable = ['nama', 'email', 'subjek', 'lampiran', 'pesan'];
}
