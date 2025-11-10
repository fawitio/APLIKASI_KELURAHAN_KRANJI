@extends('layouts.app')

@section('content')
<!-- Welcome Banner -->
<div class="bg-gradient-to-r from-blue-500 to-purple-600 rounded-2xl p-6 text-white mb-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between">
        <div>
            <h1 class="text-2xl md:text-3xl font-bold mb-2">Selamat Datang, {{ $user->name }}! 👋</h1>
            <p class="text-blue-100">Berikut adalah ringkasan aktivitas sistem peminjaman aset.</p>
        </div>
        <div class="mt-4 md:mt-0">
            <div class="bg-white/20 backdrop-blur-sm rounded-xl p-4 text-center">
                <i class="fas fa-calendar-alt text-2xl mb-2"></i>
                <p class="text-sm">{{ now()->translatedFormat('d F Y') }}</p>
            </div>
        </div>
    </div>
</div>

<!-- Statistics Grid -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <!-- Total Peminjaman -->
    <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Peminjaman</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalPeminjaman }}</h3>
            </div>
            <div class="bg-blue-100 p-3 rounded-xl">
                <i class="fas fa-clipboard-list text-2xl text-blue-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-gray-600">
            <i class="fas fa-trending-up text-green-500 mr-1"></i>
            <span>Semua waktu</span>
        </div>
    </div>

    <!-- Peminjaman Aktif -->
    <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Peminjaman Aktif</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $peminjamanAktif }}</h3>
            </div>
            <div class="bg-green-100 p-3 rounded-xl">
                <i class="fas fa-check-circle text-2xl text-green-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-gray-600">
            <i class="fas fa-clock text-orange-500 mr-1"></i>
            <span>Sedang berjalan</span>
        </div>
    </div>

    <!-- Menunggu Persetujuan -->
    <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Menunggu Persetujuan</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $menungguPersetujuan }}</p>
            </div>
            <div class="bg-yellow-100 p-3 rounded-xl">
                <i class="fas fa-clock text-2xl text-yellow-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-gray-600">
            <i class="fas fa-exclamation-circle text-yellow-500 mr-1"></i>
            <span>Perlu tindakan</span>
        </div>
    </div>

    <!-- Total Aset -->
    <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Aset</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalAssets }}</h3>
            </div>
            <div class="bg-purple-100 p-3 rounded-xl">
                <i class="fas fa-boxes text-2xl text-purple-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-gray-600">
            <i class="fas fa-database text-purple-500 mr-1"></i>
            <span>Terdaftar di sistem</span>
        </div>
    </div>
</div>

<!-- Additional Stats for Admin -->
@if($user->role === 'admin')
<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
    <!-- Total Users -->
    <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Total Pengguna</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $totalUsers }}</h3>
            </div>
            <div class="bg-indigo-100 p-3 rounded-xl">
                <i class="fas fa-users text-2xl text-indigo-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-gray-600">
            <i class="fas fa-user-plus text-indigo-500 mr-1"></i>
            <span>Pengguna terdaftar</span>
        </div>
    </div>

    <!-- Assets Rusak -->
    <div class="stat-card bg-white rounded-xl shadow-sm border border-gray-200 p-6">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm font-medium text-gray-600">Aset Rusak</p>
                <h3 class="text-3xl font-bold text-gray-800 mt-2">{{ $assetsRusak }}</h3>
            </div>
            <div class="bg-red-100 p-3 rounded-xl">
                <i class="fas fa-exclamation-triangle text-2xl text-red-600"></i>
            </div>
        </div>
        <div class="mt-4 flex items-center text-sm text-gray-600">
            <i class="fas fa-tools text-red-500 mr-1"></i>
            <span>Perlu perbaikan</span>
        </div>
    </div>
</div>
@endif

<!-- Quick Actions -->
<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6 mb-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
        <i class="fas fa-bolt text-yellow-500 mr-2"></i>
        Akses Cepat
    </h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <a href="#" class="flex flex-col items-center p-4 border-2 border-dashed border-blue-200 rounded-xl hover:border-blue-300 hover:bg-blue-50 transition duration-200 group">
            <i class="fas fa-plus-circle text-blue-500 text-2xl mb-2 group-hover:scale-110 transition duration-200"></i>
            <span class="font-medium text-blue-700 text-sm text-center">Ajukan Peminjaman Baru</span>
        </a>
        
        <a href="#" class="flex flex-col items-center p-4 border-2 border-dashed border-green-200 rounded-xl hover:border-green-300 hover:bg-green-50 transition duration-200 group">
            <i class="fas fa-box text-green-500 text-2xl mb-2 group-hover:scale-110 transition duration-200"></i>
            <span class="font-medium text-green-700 text-sm text-center">Lihat Data Aset</span>
        </a>
        
        <a href="#" class="flex flex-col items-center p-4 border-2 border-dashed border-purple-200 rounded-xl hover:border-purple-300 hover:bg-purple-50 transition duration-200 group">
            <i class="fas fa-history text-purple-500 text-2xl mb-2 group-hover:scale-110 transition duration-200"></i>
            <span class="font-medium text-purple-700 text-sm text-center">Riwayat Peminjaman</span>
        </a>
        
        <a href="#" class="flex flex-col items-center p-4 border-2 border-dashed border-orange-200 rounded-xl hover:border-orange-300 hover:bg-orange-50 transition duration-200 group">
            <i class="fas fa-chart-bar text-orange-500 text-2xl mb-2 group-hover:scale-110 transition duration-200"></i>
            <span class="font-medium text-orange-700 text-sm text-center">Lihat Laporan</span>
        </a>
    </div>
</div>

<!-- Recent Activity & Stats -->
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Recent Activity -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-history text-blue-500 mr-2"></i>
                Aktivitas Terbaru
            </h3>
        </div>
        <div class="p-6">
            @if($recentPeminjaman && $recentPeminjaman->count() > 0)
                <div class="space-y-4">
                    @foreach($recentPeminjaman as $peminjaman)
                    <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition duration-200">
                        <div class="flex items-center space-x-4">
                            <div class="bg-white p-2 rounded-lg shadow-sm">
                                <i class="fas fa-box text-blue-500"></i>
                            </div>
                            <div>
                                <p class="font-medium text-gray-800 text-sm">
                                    {{ $peminjaman->asset->nama ?? 'Aset' }}
                                </p>
                                <p class="text-xs text-gray-600">
                                    {{ $peminjaman->user->name ?? 'Pengguna' }} • 
                                    {{ $peminjaman->tanggal_peminjaman ? \Carbon\Carbon::parse($peminjaman->tanggal_peminjaman)->format('d M') : '' }}
                                </p>
                            </div>
                        </div>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold 
                            @if($peminjaman->status == 'disetujui') bg-green-100 text-green-800
                            @elseif($peminjaman->status == 'menunggu') bg-yellow-100 text-yellow-800
                            @elseif($peminjaman->status == 'ditolak') bg-red-100 text-red-800
                            @else bg-gray-100 text-gray-800 @endif">
                            {{ ucfirst($peminjaman->status) }}
                        </span>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <i class="fas fa-inbox text-4xl text-gray-300 mb-3"></i>
                    <p class="text-gray-500 text-sm">Belum ada aktivitas peminjaman</p>
                    <a href="#" class="text-blue-600 hover:text-blue-700 font-medium mt-2 inline-block text-sm">
                        Ajukan peminjaman pertama →
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- System Status -->
    <div class="bg-white rounded-xl shadow-sm border border-gray-200">
        <div class="px-6 py-4 border-b border-gray-200">
            <h3 class="text-lg font-semibold text-gray-800 flex items-center">
                <i class="fas fa-chart-pie text-green-500 mr-2"></i>
                Status Sistem
            </h3>
        </div>
        <div class="p-6">
            <div class="space-y-4">
                <!-- Aset Tersedia -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-green-400 rounded-full"></div>
                        <span class="text-sm font-medium text-gray-700">Aset Tersedia</span>
                    </div>
                    <span class="text-lg font-bold text-gray-800">{{ $totalAssets - $assetsRusak - $peminjamanAktif }}</span>
                </div>
                
                <!-- Aset Dipinjam -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-blue-400 rounded-full"></div>
                        <span class="text-sm font-medium text-gray-700">Aset Dipinjam</span>
                    </div>
                    <span class="text-lg font-bold text-gray-800">{{ $peminjamanAktif }}</span>
                </div>
                
                <!-- Aset Rusak -->
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-3">
                        <div class="w-3 h-3 bg-red-400 rounded-full"></div>
                        <span class="text-sm font-medium text-gray-700">Aset Rusak</span>
                    </div>
                    <span class="text-lg font-bold text-gray-800">{{ $assetsRusak }}</span>
                </div>
                
                <!-- Persentase Ketersediaan -->
                <div class="pt-4 border-t border-gray-200">
                    <div class="flex justify-between text-sm text-gray-600 mb-2">
                        <span>Tingkat Ketersediaan</span>
                        <span>{{ $totalAssets > 0 ? round((($totalAssets - $assetsRusak - $peminjamanAktif) / $totalAssets) * 100, 1) : 0 }}%</span>
                    </div>
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" 
                             style="width: {{ $totalAssets > 0 ? (($totalAssets - $assetsRusak - $peminjamanAktif) / $totalAssets) * 100 : 0 }}%">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection