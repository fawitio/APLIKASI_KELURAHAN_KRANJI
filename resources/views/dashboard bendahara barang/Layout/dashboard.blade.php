@extends('layouts.app')

@section('title', 'Dashboard Bendahara Barang')

@section('content')
<!-- Header Dashboard -->
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Dashboard Bendahara Barang</h2>
    <p class="text-gray-600">Kelola aset dan inventaris Kelurahan Duta Kranji</p>
</div>

<!-- Statistik Ringkasan -->
<div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500">Peminjaman Aktif</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['peminjaman_aktif'] }}</h3>
            </div>
            <div class="bg-blue-100 p-3 rounded-full">
                <i class="fas fa-boxes text-blue-500 text-xl"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-2">+2 dari bulan lalu</p>
    </div>

    <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
        <div class="flex justify-between items-start">
            <div>
                <p class="text-gray-500">Barang Tersedia</p>
                <h3 class="text-3xl font-bold text-gray-800">{{ $stats['barang_tersedia'] }}</h3>
            </div>
            <div class="bg-green-100 p-3 rounded-full">
                <i class="fas fa-check-circle text-green-500 text-xl"></i>
            </div>
        </div>
        <p class="text-sm text-gray-500 mt-2">Total inventaris</p>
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
                <span class="font-medium">Perhatian!</span> Anda memiliki {{ $stats['menunggu_persetujuan'] }} permohonan peminjaman yang perlu disetujui.
            </p>
        </div>
    </div>
</div>
@endif

<!-- Input Jumlah Barang -->
<div class="bg-white p-6 rounded-lg shadow-md mb-8">
    <h3 class="text-lg font-semibold text-gray-800 mb-4">Input Jumlah Barang</h3>
    <form action="{{ route('bendahara.barang.store') }}" method="POST" class="grid grid-cols-1 md:grid-cols-3 gap-4">
        @csrf
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Barang</label>
            <select name="jenis_barang" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" required>
                <option value="">Pilih Jenis Barang</option>
                <option value="komputer">Komputer</option>
                <option value="meja">Meja</option>
                <option value="kursi">Kursi</option>
                <option value="proyektor">Proyektor</option>
                <option value="printer">Printer</option>
            </select>
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah</label>
            <input type="number" name="jumlah" class="w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500" placeholder="0" required min="1">
        </div>
        <div class="flex items-end">
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md transition">
                <i class="fas fa-plus mr-2"></i>Tambah Barang
            </button>
        </div>
    </form>
</div>

<!-- Riwayat Peminjaman -->
<div class="bg-white p-6 rounded-lg shadow-md">
    <div class="flex justify-between items-center mb-4">
        <h3 class="text-lg font-semibold text-gray-800">Riwayat Peminjaman</h3>
        <a href="{{ route('bendahara.riwayat') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
            Lihat Semua <i class="fas fa-arrow-right ml-1"></i>
        </a>
    </div>
    
    <div class="overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Peminjam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Barang</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Tanggal Pinjam</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Status</th>
                    <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($riwayat_peminjaman as $peminjaman)
                <tr>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">#{{ $peminjaman->id }}</td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                        {{ $peminjaman->pegawai->nama }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $peminjaman->barang->nama }} ({{ $peminjaman->jumlah }} unit)
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                        {{ $peminjaman->tanggal_pinjam->format('d M Y') }}
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap">
                        @if($peminjaman->status == 'disetujui')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800">
                                Disetujui
                            </span>
                        @elseif($peminjaman->status == 'dipinjam')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-blue-100 text-blue-800">
                                Dipinjam
                            </span>
                        @elseif($peminjaman->status == 'selesai')
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-gray-100 text-gray-800">
                                Selesai
                            </span>
                        @else
                            <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full bg-yellow-100 text-yellow-800">
                                Menunggu
                            </span>
                        @endif
                    </td>
                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                        @if($peminjaman->status == 'menunggu')
                        <form action="{{ route('bendahara.peminjaman.approve', $peminjaman->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-green-600 hover:text-green-900 mr-3">
                                <i class="fas fa-check"></i> Setujui
                            </button>
                        </form>
                        <form action="{{ route('bendahara.peminjaman.reject', $peminjaman->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-red-600 hover:text-red-900">
                                <i class="fas fa-times"></i> Tolak
                            </button>
                        </form>
                        @elseif($peminjaman->status == 'dipinjam')
                        <form action="{{ route('bendahara.peminjaman.complete', $peminjaman->id) }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-blue-600 hover:text-blue-900">
                                <i class="fas fa-check-double"></i> Selesai
                            </button>
                        </form>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-sm text-gray-500">
                        Tidak ada data peminjaman
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Notifikasi sukses
    @if(session('success'))
        alert('{{ session('success') }}');
    @endif

    // Notifikasi error
    @if(session('error'))
        alert('{{ session('error') }}');
    @endif
</script>
@endsection