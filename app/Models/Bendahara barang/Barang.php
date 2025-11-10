<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'jenis', 
        'jumlah_tersedia',
        'jumlah_total'
    ];

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class);
    }
}