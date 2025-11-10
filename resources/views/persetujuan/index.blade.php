@extends('layouts.app')

@section('title', 'Persetujuan Peminjaman')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h4>Persetujuan Peminjaman</h4>
</div>

<div class="card shadow">
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        <th>Kode</th>
                        <th>Peminjam</th>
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
                        <td>{{ $item->user->name }}</td>
                        <td>{{ $item->asset->nama_asset }}</td>
                        <td>{{ $item->tanggal_peminjaman->format('d/m/Y') }}</td>
                        <td>{{ $item->tanggal_pengembalian->format('d/m/Y') }}</td>
                        <td>
                            <span class="badge bg-{{ $item->status_badge }}">
                                {{ ucfirst($item->status) }}
                            </span>
                        </td>
                        <td>
                            <div class="btn-group btn-group-sm">
                                @if($item->status == 'menunggu')
                                <form action="{{ route('persetujuan.approve', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-success" title="Setujui">
                                        <i class="fas fa-check"></i>
                                    </button>
                                </form>
                                <button type="button" class="btn btn-danger" data-bs-toggle="modal" 
                                        data-bs-target="#rejectModal{{ $item->id }}" title="Tolak">
                                    <i class="fas fa-times"></i>
                                </button>
                                @endif
                                
                                @if($item->status == 'disetujui')
                                <form action="{{ route('persetujuan.complete', $item) }}" method="POST" class="d-inline">
                                    @csrf
                                    <button type="submit" class="btn btn-info" title="Selesaikan">
                                        <i class="fas fa-check-double"></i>
                                    </button>
                                </form>
                                @endif
                                
                                <a href="{{ route('peminjaman.show', $item) }}" class="btn btn-secondary" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </a>
                            </div>

                            <!-- Modal untuk penolakan -->
                            <div class="modal fade" id="rejectModal{{ $item->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <div class="modal-content">
                                        <form action="{{ route('persetujuan.reject', $item) }}" method="POST">
                                            @csrf
                                            <div class="modal-header">
                                                <h5 class="modal-title">Tolak Peminjaman</h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <div class="mb-3">
                                                    <label for="catatan" class="form-label">Alasan Penolakan *</label>
                                                    <textarea class="form-control" id="catatan" name="catatan" rows="3" required></textarea>
                                                </div>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                                <button type="submit" class="btn btn-danger">Tolak Peminjaman</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">Tidak ada data peminjaman</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection