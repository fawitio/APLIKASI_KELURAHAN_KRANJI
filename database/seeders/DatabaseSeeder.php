<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Asset;
use App\Models\Peminjaman;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Create default admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create sample users for different roles
        User::create([
            'name' => 'Sekretaris',
            'email' => 'sekretaris@example.com',
            'password' => Hash::make('password'),
            'role' => 'sekretaris',
        ]);

        User::create([
            'name' => 'Bendahara',
            'email' => 'bendahara@example.com',
            'password' => Hash::make('password'),
            'role' => 'bendahara',
        ]);

        User::create([
            'name' => 'Pegawai Contoh',
            'email' => 'pegawai@example.com',
            'password' => Hash::make('password'),
            'role' => 'pegawai',
        ]);

        // Create assets
        $assets = [
            [
                'kode_asset' => 'AST001',
                'nama' => 'Laptop Dell XPS',
                'deskripsi' => 'Laptop untuk kerja dan presentasi',
                'kategori' => 'Elektronik',
                'status' => 'tersedia',
                'lokasi' => 'Ruang IT',
            ],
            [
                'kode_asset' => 'AST002',
                'nama' => 'Proyektor Epson',
                'deskripsi' => 'Proyektor full HD untuk presentasi',
                'kategori' => 'Elektronik',
                'status' => 'dipinjam',
                'lokasi' => 'Ruang Meeting',
            ],
            [
                'kode_asset' => 'AST003',
                'nama' => 'Kamera DSLR Canon',
                'deskripsi' => 'Kamera untuk dokumentasi kegiatan',
                'kategori' => 'Elektronik',
                'status' => 'tersedia',
                'lokasi' => 'Ruang Multimedia',
            ]
        ];

        foreach ($assets as $asset) {
            Asset::create($asset);
        }

        // Create sample peminjaman
        Peminjaman::create([
            'user_id' => 4, // pegawai
            'asset_id' => 2, // proyektor
            'tanggal_peminjaman' => now()->subDays(2),
            'tanggal_pengembalian' => now()->addDays(5),
            'status' => 'disetujui',
            'keterangan' => 'Untuk presentasi meeting',
        ]);
    }
}