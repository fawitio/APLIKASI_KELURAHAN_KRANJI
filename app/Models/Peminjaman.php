<?php

namespace App\Models;


use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    use HasFactory;

    protected $table = 'peminjaman';

    protected $fillable = [
        'user_id',
        'asset_id', 
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'status',
        'keterangan'
    ];

    protected $dates = [
        'tanggal_peminjaman',
        'tanggal_pengembalian',
        'created_at',
        'updated_at'
    ];

    // Relationship dengan user
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relationship dengan asset
    public function asset()
    {
        return $this->belongsTo(Asset::class);
    }

    // Scopes
    public function scopeDisetujui($query)
    {
        return $query->where('status', 'disetujui');
    }

    public function scopeMenunggu($query)
    {
        return $query->where('status', 'menunggu');
    }
}