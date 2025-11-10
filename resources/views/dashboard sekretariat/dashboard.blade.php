@extends('layouts.app')

@section('title', 'Dashboard Sekretariat')

@section('content')
<!-- Header Dashboard -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard Sekretariat</h2>
    <p class="text-gray-600">Monitoring laporan peminjaman aset dan inventaris</p>
</div>

<!-- Statistik Ringkasan -->
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500">Total Peminjaman</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['total_peminjaman'] }}</h3>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-file-alt text-blue-500 text-xl"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-2">Semua waktu</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-yellow-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500">Menunggu Persetujuan</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['menunggu_persetujuan'] }}</h3>
            </div>
            <div class="bg-yellow-100 p-3 rounded-full">
                <i class="fas fa-clock text-yellow-500 text-xl"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-2">Perlu ditinjau</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500">Disetujui</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['disetujui'] }}</h3>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-2">Peminjaman aktif</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-red-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500">Ditolak</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['ditolak'] }}</h3>
            </div>
            <div class="bg-red-100 p-3 rounded-full">
                <i class="fas fa-times-circle text-red-500 text-xl"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-2">Tidak disetujui</p>
    </div>
</div>

<!-- Notifikasi -->
@if($stats['menunggu_persetujuan'] > 0)
<div class="bg-yellow-50 border-l-4 border-yellow-500 p-4 mb-6 rounded">
    <div class="flex">
        <div class="flex-shrink-0">
            <i class="fas fa-exclamation-circle text-yellow-500"></i>
        </div>
        <div class="ml-3">
            <p class="text-yellow-700">
                <span class="font-medium">Perhatian!</span> Anda memiliki {{ $stats['menunggu_persetujuan'] }} laporan peminjaman yang perlu ditinjau.
            </p>
        </div>
    </div>
</div>
@endif

<!-- Laporan Masuk -->
<div class="bg-white p-6 rounded-lg shadow-md mb-8">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Laporan Masuk - Menunggu Persetujuan</h3>
        <span class="bg-yellow-100 text-yellow-800 text-sm font-medium px-3 py-1 rounded-full">
            {{ $laporan_masuk->count() }} laporan
        </span>
    </div>

    @if($laporan_masuk->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Jumlah</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($laporan_masuk as $peminjaman)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">#{{ $peminjaman->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        <div class="text-sm font-medium text-gray-900">{{ $peminjaman->pegawai->name }}</div>
                        <div class="text-sm text-gray-500">{{ $peminjaman->pegawai->jabatan }}</div>
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $peminjaman->barang->nama }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $peminjaman->jumlah }} unit
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $peminjaman->created_at->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        <form action="{{ route('sekretariat.approve', $peminjaman->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-900 mr-3 bg-green-50 px-3 py-1 rounded transition">
                                <i class="fas fa-check mr-1"></i> Setujui
                            </button>
                        </form>
                        <form action="{{ route('sekretariat.reject', $peminjaman->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-900 bg-red-50 px-3 py-1 rounded transition">
                                <i class="fas fa-times mr-1"></i> Tolak
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-8">
        <i class="fas fa-check-circle text-green-500 text-4xl mb-4"></i>
        <p class="text-gray-500 text-lg">Tidak ada laporan yang menunggu persetujuan</p>
        <p class="text-gray-400 text-sm">Semua laporan peminjaman telah diproses</p>
    </div>
    @endif
</div>

<!-- Riwayat Peminjaman Terbaru -->
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Riwayat Peminjaman Terbaru</h3>
        <span class="bg-gray-100 text-gray-800 text-sm font-medium px-3 py-1 rounded-full">
            {{ $riwayat_peminjaman->count() }} item
        </span>
    </div>

    @if($riwayat_peminjaman->count() > 0)
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @foreach($riwayat_peminjaman as $peminjaman)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">#{{ $peminjaman->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $peminjaman->pegawai->name }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $peminjaman->barang->nama }} ({{ $peminjaman->jumlah }} unit)
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($peminjaman->status == 'disetujui')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Disetujui
                            </span>
                        @elseif($peminjaman->status == 'ditolak')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-red-100 text-red-800">
                                Ditolak
                            </span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Menunggu
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $peminjaman->created_at->format('d M Y') }}
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @else
    <div class="text-center py-8">
        <i class="fas fa-history text-gray-400 text-4xl mb-4"></i>
        <p class="text-gray-500">Belum ada riwayat peminjaman</p>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    // Notifikasi sukses
    @if(session('success'))
        alert('{{ session('success') }}');
    @endif
</script>
@endsection