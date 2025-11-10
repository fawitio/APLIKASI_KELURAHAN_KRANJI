@extends('layouts.app')

@section('title', 'Edit Aset')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header">
                <h5 class="card-title mb-0">Edit Aset - {{ $asset->nama_asset }}</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('assets.update', $asset) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kode_asset" class="form-label">Kode Asset *</label>
                                <input type="text" class="form-control @error('kode_asset') is-invalid @enderror" 
                                       id="kode_asset" name="kode_asset" value="{{ old('kode_asset', $asset->kode_asset) }}" required>
                                @error('kode_asset')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="kategori" class="form-label">Kategori *</label>
                                <select class="form-select @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                                    <option value="">Pilih Kategori</option>
                                    <option value="Elektronik" {{ old('kategori', $asset->kategori) == 'Elektronik' ? 'selected' : '' }}>Elektronik</option>
                                    <option value="Furniture" {{ old('kategori', $asset->kategori) == 'Furniture' ? 'selected' : '' }}>Furniture</option>
                                    <option value="Kendaraan" {{ old('kategori', $asset->kategori) == 'Kendaraan' ? 'selected' : '' }}>Kendaraan</option>
                                    <option value="Alat Tulis" {{ old('kategori', $asset->kategori) == 'Alat Tulis' ? 'selected' : '' }}>Alat Tulis</option>
                                    <option value="Lainnya" {{ old('kategori', $asset->kategori) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                                @error('kategori')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="nama_asset" class="form-label">Nama Asset *</label>
                        <input type="text" class="form-control @error('nama_asset') is-invalid @enderror" 
                               id="nama_asset" name="nama_asset" value="{{ old('nama_asset', $asset->nama_asset) }}" required>
                        @error('nama_asset')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="deskripsi" class="form-label">Deskripsi</label>
                        <textarea class="form-control @error('deskripsi') is-invalid @enderror" 
                                  id="deskripsi" name="deskripsi" rows="3">{{ old('deskripsi', $asset->deskripsi) }}</textarea>
                        @error('deskripsi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="status" class="form-label">Status *</label>
                                <select class="form-select @error('status') is-invalid @enderror" id="status" name="status" required>
                                    <option value="tersedia" {{ old('status', $asset->status) == 'tersedia' ? 'selected' : '' }}>Tersedia</option>
                                    <option value="dipinjam" {{ old('status', $asset->status) == 'dipinjam' ? 'selected' : '' }}>Dipinjam</option>
                                    <option value="rusak" {{ old('status', $asset->status) == 'rusak' ? 'selected' : '' }}>Rusak</option>
                                    <option value="maintenance" {{ old('status', $asset->status) == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                                </select>
                                @error('status')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="lokasi" class="form-label">Lokasi</label>
                                <input type="text" class="form-control @error('lokasi') is-invalid @enderror" 
                                       id="lokasi" name="lokasi" value="{{ old('lokasi', $asset->lokasi) }}">
                                @error('lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="spesifikasi" class="form-label">Spesifikasi</label>
                        <textarea class="form-control @error('spesifikasi') is-invalid @enderror" 
                                  id="spesifikasi" name="spesifikasi" rows="3">{{ old('spesifikasi', $asset->spesifikasi) }}</textarea>
                        @error('spesifikasi')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="foto" class="form-label">Foto Asset</label>
                        @if($asset->foto)
                        <div class="mb-2">
                            <img src="{{ asset('storage/' . $asset->foto) }}" alt="{{ $asset->nama_asset }}" 
                                 class="img-thumbnail" width="150">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" id="hapus_foto" name="hapus_foto">
                                <label class="form-check-label" for="hapus_foto">
                                    Hapus foto saat ini
                                </label>
                            </div>
                        </div>
                        @endif
                        <input type="file" class="form-control @error('foto') is-invalid @enderror" 
                               id="foto" name="foto" accept="image/*">
                        @error('foto')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        <div class="form-text">Format: JPG, PNG, JPEG. Maksimal 2MB.</div>
                    </div>

                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('assets.index') }}" class="btn btn-secondary me-md-2">Kembali</a>
                        <button type="submit" class="btn btn-primary">Update Aset</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection