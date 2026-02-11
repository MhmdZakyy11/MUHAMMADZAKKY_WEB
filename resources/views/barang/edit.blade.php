@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-warning text-white">
                <h5 class="mb-0">Edit Barang</h5>
            </div>
            <div class="card-body">
                <form action="{{ route('barang.update', $barang->kode_barang) }}" method="POST"">
                    @csrf
                    @method('PUT')
                    
                    <div class=" mb-3">
                    <label for="nama_barang" class="form-label">Nama Barang <span class="text-danger">*</span></label>
                    <input type="text" class="form-control @error('nama_barang') is-invalid @enderror" id="nama_barang"
                        name="nama_barang" value="{{ old('nama_barang', $barang->nama_barang) }}"
                        placeholder="Masukkan nama product" required>
                    @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
            </div>

            <div class="mb-3">
                <label for="harga_barang" class="form-label">Harga <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text">Rp</span>
                    <input type="number" class="form-control @error('harga_barang') is-invalid @enderror"
                        id="harga_barang" name="harga_barang" value="{{ old('harga_barang',$barang->harga_barang) }}"
                        placeholder="0" min="0" required>
                    @error('harga_barang')
                    <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-primary">
                    Simpan
                </button>
                <a href="{{ route('barang.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </div>
            </form>
        </div>
    </div>
</div>
</div>
@endsection
