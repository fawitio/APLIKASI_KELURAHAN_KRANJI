@extends('layouts.app')

@section('title', 'Data Aset')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Data Aset Inventaris</h4>
    <div>
        @if(in_array(Auth::user()->role, ['bendahara', 'admin']))
        <a href="{{ route('assets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Aset
        </a>
        <a href="{{ route('assets.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-cog me-2"></i>Kelola Aset
        </a>
        @endif
    </div>
</div>

<!-- Filter dan Pencarian -->
<div class="card shadow mb-4">
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="search" class="form-label">Cari Aset</label>
                    <input type="text" class="form-control" id="search" placeholder="Cari nama atau kode aset...">
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="kategori" class="form-label">Kategori</label>
                    <select class="form-select" id="kategori">
                        <option value="">Semua Kategori</option>
                        <option value="Elektronik">Elektronik</option>
                        <option value="Furniture">Furniture</option>
                        <option value="Kendaraan">Kendaraan</option>
                        <option value="Alat Tulis">Alat Tulis</option>
                        <option value="Lainnya">Lainnya</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="mb-3">
                    <label for="status" class="form-label">Status</label>
                    <select class="form-select" id="status">
                        <option value="">Semua Status</option>
                        <option value="tersedia">Tersedia</option>
                        <option value="dipinjam">Dipinjam</option>
                        <option value="rusak">Rusak</option>
                        <option value="maintenance">Maintenance</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Statistik Aset -->
<div class="row mb-4">
    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-primary shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                            Total Aset</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $assets->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-boxes fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-success shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                            Tersedia</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $assets->where('status', 'tersedia')->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-check-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-warning shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                            Dipinjam</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $assets->where('status', 'dipinjam')->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-sync fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="col-xl-3 col-md-6 mb-4">
        <div class="card border-left-danger shadow h-100 py-2">
            <div class="card-body">
                <div class="row no-gutters align-items-center">
                    <div class="col mr-2">
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">
                            Rusak</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $assets->where('status', 'rusak')->count() }}</div>
                    </div>
                    <div class="col-auto">
                        <i class="fas fa-times-circle fa-2x text-gray-300"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Data Aset -->
<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover" id="assetsTable">
                <thead class="table-light">
                    <tr>
                        <th>Kode Asset</th>
                        <th>Nama Asset</th>
                        <th>Kategori</th>
                        <th>Lokasi</th>
                        <th>Status</th>
                        <th>Spesifikasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                    <tr>
                        <td>
                            <strong>{{ $asset->kode_asset }}</strong>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($asset->foto)
                                <img src="{{ asset('storage/' . $asset->foto) }}" alt="{{ $asset->nama_asset }}" 
                                     class="rounded me-3" width="40" height="40" style="object-fit: cover;">
                                @else
                                <div class="bg-light rounded d-flex align-items-center justify-content-center me-3" 
                                     style="width: 40px; height: 40px;">
                                    <i class="fas fa-box text-muted"></i>
                                </div>
                                @endif
                                <div>
                                    <div class="fw-bold">{{ $asset->nama_asset }}</div>
                                    <small class="text-muted">{{ Str::limit($asset->deskripsi, 50) }}</small>
                                </div>
                            </div>
                        </td>
                        <td>
                            <span class="badge bg-info">{{ $asset->kategori }}</span>
                        </td>
                        <td>{{ $asset->lokasi ?? '-' }}</td>
                        <td>
                            <span class="badge bg-{{ $asset->status_badge }}">
                                {{ ucfirst($asset->status) }}
                            </span>
                        </td>
                        <td>
                            <small class="text-muted">{{ Str::limit($asset->spesifikasi, 70) ?: '-' }}</small>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-info" data-bs-toggle="modal" 
                                        data-bs-target="#detailModal{{ $asset->id }}">
                                    <i class="fas fa-eye"></i>
                                </button>
                                @if(in_array(Auth::user()->role, ['bendahara', 'admin']))
                                <a href="{{ route('assets.edit', $asset) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                @endif
                                @if($asset->status == 'tersedia' && in_array(Auth::user()->role, ['pegawai', 'masyarakat']))
                                <a href="{{ route('peminjaman.create') }}?asset_id={{ $asset->id }}" 
                                   class="btn btn-success">
                                    <i class="fas fa-handshake"></i>
                                </a>
                                @endif
                            </div>

                            <!-- Modal Detail -->
                            <div class="modal fade" id="detailModal{{ $asset->id }}" tabindex="-1">
                                <div class="modal-dialog modal-lg">
                                    <div class="modal-content">
                                        <div class="modal-header">
                                            <h5 class="modal-title">Detail Aset</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="row">
                                                @if($asset->foto)
                                                <div class="col-md-4 text-center">
                                                    <img src="{{ asset('storage/' . $asset->foto) }}" 
                                                         alt="{{ $asset->nama_asset }}" 
                                                         class="img-fluid rounded mb-3">
                                                </div>
                                                @endif
                                                <div class="{{ $asset->foto ? 'col-md-8' : 'col-md-12' }}">
                                                    <table class="table table-borderless">
                                                        <tr>
                                                            <th width="30%">Kode Asset</th>
                                                            <td>{{ $asset->kode_asset }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Nama Asset</th>
                                                            <td>{{ $asset->nama_asset }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Kategori</th>
                                                            <td>{{ $asset->kategori }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Status</th>
                                                            <td>
                                                                <span class="badge bg-{{ $asset->status_badge }}">
                                                                    {{ ucfirst($asset->status) }}
                                                                </span>
                                                            </td>
                                                        </tr>
                                                        <tr>
                                                            <th>Lokasi</th>
                                                            <td>{{ $asset->lokasi ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Deskripsi</th>
                                                            <td>{{ $asset->deskripsi ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Spesifikasi</th>
                                                            <td>{{ $asset->spesifikasi ?? '-' }}</td>
                                                        </tr>
                                                        <tr>
                                                            <th>Tanggal Ditambahkan</th>
                                                            <td>{{ $asset->created_at->format('d/m/Y H:i') }}</td>
                                                        </tr>
                                                    </table>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                            @if($asset->status == 'tersedia' && in_array(Auth::user()->role, ['pegawai', 'masyarakat']))
                                            <a href="{{ route('peminjaman.create') }}?asset_id={{ $asset->id }}" 
                                               class="btn btn-primary">
                                                <i class="fas fa-handshake me-2"></i>Ajukan Peminjaman
                                            </a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Tidak ada data aset</p>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- JavaScript untuk Filter -->
@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search');
    const kategoriSelect = document.getElementById('kategori');
    const statusSelect = document.getElementById('status');
    const table = document.getElementById('assetsTable');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    function filterTable() {
        const searchValue = searchInput.value.toLowerCase();
        const kategoriValue = kategoriSelect.value;
        const statusValue = statusSelect.value;

        for (let row of rows) {
            const cells = row.getElementsByTagName('td');
            if (cells.length === 0) continue;

            const namaAsset = cells[1].textContent.toLowerCase();
            const kodeAsset = cells[0].textContent.toLowerCase();
            const kategori = cells[2].textContent;
            const status = cells[4].textContent.toLowerCase();

            const matchesSearch = namaAsset.includes(searchValue) || kodeAsset.includes(searchValue);
            const matchesKategori = !kategoriValue || kategori === kategoriValue;
            const matchesStatus = !statusValue || status.includes(statusValue.toLowerCase());

            row.style.display = matchesSearch && matchesKategori && matchesStatus ? '' : 'none';
        }
    }

    searchInput.addEventListener('input', filterTable);
    kategoriSelect.addEventListener('change', filterTable);
    statusSelect.addEventListener('change', filterTable);
});
</script>
@endpush
@endsection