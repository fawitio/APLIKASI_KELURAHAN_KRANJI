<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class Asset extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_asset', 'nama_asset', 'deskripsi', 'kategori', 'foto', 
        'status', 'lokasi', 'spesifikasi'
    ];

    // ... method lainnya ...

    /**
     * Handle file upload
     */
    public function uploadFoto($foto)
    {
        if ($foto) {
            // Hapus foto lama jika ada
            if ($this->foto) {
                Storage::delete($this->foto);
            }
            
            // Simpan foto baru
            return $foto->store('assets', 'public');
        }
        
        return $this->foto;
    }

    /**
     * Delete foto
     */
    public function deleteFoto()
    {
        if ($this->foto) {
            Storage::delete($this->foto);
            $this->foto = null;
            $this->save();
        }
    }
}