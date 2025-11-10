@extends('layouts.app')

@section('title', 'Manajemen Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Manajemen Peminjaman</h4>
    @if(in_array(Auth::user()->role, ['pegawai', 'masyarakat']))
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
        <i class="fas fa-plus me-2"></i>Ajukan Peminjaman
    </a>
    @endif
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Aset</th>
                        <th>Tanggal Pinjam</th>
                        <th>Tanggal Kembali</th>
                        <th>Status</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($peminjaman as $item)
                    <tr>
                        <td>{{ $item->kode_peminjaman }}</td>
                        <td>{{ $item->asset->nama_asset }}</td>
                        <td>{{ $item->tanggal_peminjaman->format('d/m/Y') }}</td>
                        <td>{{ $item->tanggal_pengembalian->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $item->status_badge }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('peminjaman.show', $item) }}" class="btn btn-sm btn-info">
                                <i class="fas fa-eye"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection