@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">Tambah Pelanggan</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('pelanggan.update', $pelanggan->no_pelanggan) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class=" mb-3">
                    <label for="nama_pelanggan" class="form-label">Nama pelanggan <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_pelanggan') is-invalid @enderror" id="nama_pelanggan" name="nama_pelanggan"
                        value="{{ old('nama_pelanggan', $pelanggan->nama_pelanggan) }}" placeholder="Masukkan nama pelanggan" required>
                    @error('nama_pelanggan')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
            </div>

<div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <textarea name="alamat" id="alamat" rows="3"
                          class="form-control @error('alamat') is-invalid @enderror">{{ old('alamat', $pelanggan->alamat)}}</textarea>
                @error('alamat')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                     Simpan
                </button>
                <a href="{{ route('pelanggan.index') }}" class="btn btn-secondary">
                     Batal
                </a>
            </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
