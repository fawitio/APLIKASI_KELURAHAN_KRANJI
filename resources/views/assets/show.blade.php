@extends('layouts.app')

@section('title', 'Detail Aset - ' . $asset->nama_asset)

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header d-flex justify-content-between align-items-center">
                <h5 class="card-title mb-0">Detail Aset</h5>
                <div>
                    <a href="{{ route('assets.edit', $asset) }}" class="btn btn-warning btn-sm">
                        <i class="fas fa-edit me-1"></i>Edit
                    </a>
                    <a href="{{ route('assets.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-arrow-left me-1"></i>Kembali
                    </a>
                </div>
            </div>
            <div class="card-body">
                <div class="row">
                    @if($asset->foto)
                    <div class="col-md-4 text-center mb-4">
                        <img src="{{ asset('storage/' . $asset->foto) }}" 
                             alt="{{ $asset->nama_asset }}" 
                             class="img-fluid rounded shadow">
                    </div>
                    @endif
                    <div class="{{ $asset->foto ? 'col-md-8' : 'col-md-12' }}">
                        <table class="table table-bordered">
                            <tr>
                                <th width="30%" class="bg-light">Kode Asset</th>
                                <td>{{ $asset->kode_asset }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Nama Asset</th>
                                <td>{{ $asset->nama_asset }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Kategori</th>
                                <td>
                                    <span class="badge bg-info">{{ $asset->kategori }}</span>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Status</th>
                                <td>
                                    <span class="badge bg-{{ $asset->status_badge }}">
                                        {{ ucfirst($asset->status) }}
                                    </span>
                                </td>
                            </tr>
                            <tr>
                                <th class="bg-light">Lokasi</th>
                                <td>{{ $asset->lokasi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Deskripsi</th>
                                <td>{{ $asset->deskripsi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Spesifikasi</th>
                                <td>{{ $asset->spesifikasi ?? '-' }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Tanggal Ditambahkan</th>
                                <td>{{ $asset->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                            <tr>
                                <th class="bg-light">Terakhir Diupdate</th>
                                <td>{{ $asset->updated_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        </table>
                    </div>
                </div>

                @if($asset->peminjaman->count() > 0)
                <div class="mt-4">
                    <h6>Riwayat Peminjaman</h6>
                    <div class="table-responsive">
                        <table class="table table-sm table-bordered">
                            <thead>
                                <tr>
                                    <th>Kode Peminjaman</th>
                                    <th>Peminjam</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($asset->peminjaman->take(5) as $peminjaman)
                                <tr>
                                    <td>{{ $peminjaman->kode_peminjaman }}</td>
                                    <td>{{ $peminjaman->user->name }}</td>
                                    <td>{{ $peminjaman->tanggal_peminjaman->format('d/m/Y') }}</td>
                                    <td>
                                        <span class="badge bg-{{ $peminjaman->status_badge }}">
                                            {{ ucfirst($peminjaman->status) }}
                                        </span>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection