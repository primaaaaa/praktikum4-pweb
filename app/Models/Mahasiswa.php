<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
// PASTIKAN pakai Model dari package MongoDB, jangan yang Illuminate\Database\Eloquent\Model
use MongoDB\Laravel\Eloquent\Model; 

class Mahasiswa extends Model
{
    use HasFactory;

    // Definisikan koneksi dan collection secara eksplisit
    protected $connection = 'mongodb';
    protected $collection = 'mahasiswas';

    // Beritahu Laravel bahwa Primary Key-nya adalah _id dan berbentuk string
    // protected $primaryKey = '_id';
    // protected $keyType = 'string';

    protected $fillable = [
        'nim',
        'nama',
        'jenis_kelamin',
        'usia'
    ];
}