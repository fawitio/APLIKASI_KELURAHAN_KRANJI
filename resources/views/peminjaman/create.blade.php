@extends('layouts.app')

@section('title', 'Ajukan Peminjaman')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="card-title mb-0">Form Pengajuan Peminjaman</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="asset_id" class="form-label">Pilih Aset *</label>
                        <select class="form-select @error('asset_id') is-invalid @enderror" id="asset_id" name="asset_id" required>
                            <option value="">-- Pilih Aset --</option>
                            @foreach($assets as $asset)
                            <option value="{{ $asset->id }}" {{ old('asset_id') == $asset->id ? 'selected' : '' }}>
                                {{ $asset->nama_asset }} ({{ $asset->kode_asset }})
                            </option>
                            @endforeach
                        </select>
                        @error('asset_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_peminjaman" class="form-label">Tanggal Pinjam *</label>
                                <input type="date" class="form-control @error('tanggal_peminjaman') is-invalid @enderror" 
                                       id="tanggal_peminjaman" name="tanggal_peminjaman" 
                                       value="{{ old('tanggal_peminjaman') }}" required>
                                @error('tanggal_peminjaman')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="tanggal_pengembalian" class="form-label">Tanggal Kembali *</label>
                                <input type="date" class="form-control @error('tanggal_pengembalian') is-invalid @enderror" 
                                       id="tanggal_pengembalian" name="tanggal_pengembalian" 
                                       value="{{ old('tanggal_pengembalian') }}" required>
                                @error('tanggal_pengembalian')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="keperluan" class="form-label">Keperluan Peminjaman *</label>
                        <textarea class="form-control @error('keperluan') is-invalid @enderror" 
                                  id="keperluan" name="keperluan" rows="3" required>{{ old('keperluan') }}</textarea>
                        @error('keperluan')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="dokumen_pendukung" class="form-label">Dokumen Pendukung (Opsional)</label>
                        <input type="file" class="form-control @error('dokumen_pendukung') is-invalid @enderror" 
                               id="dokumen_pendukung" name="dokumen_pendukung">
                        @error('dokumen_pendukung')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Upload dokumen pendukung jika diperlukan (max: 2MB)</div>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Ajukan Peminjaman</button>
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection