@extends('layouts.app')

@section('title', 'Manajemen Aset')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Manajemen Aset</h4>
    <div>
        <a href="{{ route('assets.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Aset
        </a>
        <a href="{{ route('data-aset.index') }}" class="btn btn-outline-primary">
            <i class="fas fa-eye me-2"></i>Lihat Data Aset
        </a>
    </div>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>Kode</th>
                        <th>Nama Asset</th>
                        <th>Kategori</th>
                        <th>Status</th>
                        <th>Lokasi</th>
                        <th width="150">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($assets as $asset)
                    <tr>
                        <td><strong>{{ $asset->kode_asset }}</strong></td>
                        <td>
                            <div class="d-flex align-items-center">
                                @if($asset->foto)
                                <img src="{{ asset('storage/' . $asset->foto) }}" alt="{{ $asset->nama_asset }}" 
                                     class="rounded me-2" width="35" height="35" style="object-fit: cover;">
                                @endif
                                <span>{{ $asset->nama_asset }}</span>
                            </div>
                        </td>
                        <td>{{ $asset->kategori }}</td>
                        <td>
                            <span class="badge bg-{{ $asset->status_badge }}">
                                {{ ucfirst($asset->status) }}
                            </span>
                        </td>
                        <td>{{ $asset->lokasi ?? '-' }}</td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                <a href="{{ route('assets.show', $asset) }}" class="btn btn-info">
                                    <i class="fas fa-eye"></i>
                                </a>
                                <a href="{{ route('assets.edit', $asset) }}" class="btn btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <form action="{{ route('assets.destroy', $asset) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" 
                                            onclick="return confirm('Apakah Anda yakin ingin menghapus aset ini?')">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4">
                            <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
                            <p class="text-muted">Belum ada data aset</p>
                            <a href="{{ route('assets.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus me-2"></i>Tambah Aset Pertama
                            </a>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        
        @if($assets->hasPages())
        <div class="d-flex justify-content-center mt-4">
            {{ $assets->links() }}
        </div>
        @endif
    </div>
</div>
@endsection