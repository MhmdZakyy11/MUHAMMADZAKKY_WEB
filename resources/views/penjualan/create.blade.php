@extends('layouts.app')
@section('content')
@include('includes.navbar')
<div class="container">
    <div class="row">
        <div class="d-flex justify-content-center">
            <div class="col-8">
                <div class="card">
                    <div class="card-header">Tambah Penjualan</div>
                    <div class="card-body">
                        <form action="{{ route('penjualan.store') }}" method="POST">
                            @csrf

                            <div class="form-group mb-3">
                                <label>No Faktur</label>
                                <input type="number" name="faktur" class="form-control" value="{{ old('faktur') }}" required>
                            </div>

                            <div class="form-group mb-3">
                                <label>Pelanggan</label>
                                <select name="no_pelanggan" class="form-select" required>
                                    <option value="">-- Pilih Pelanggan --</option>
                                    @foreach($pelanggans as $p)
                                        <option value="{{ $p->no_pelanggan }}" @selected(old('no_pelanggan') == $p->no_pelanggan)>
                                            {{ $p->no_pelanggan }} - {{ $p->nama_pelanggan }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="form-group mb-3">
                                <label>Tanggal Penjualan</label>
                                <input type="date" name="tanggal_penjualan" class="form-control" value="{{ old('tanggal_penjualan', date('Y-m-d')) }}" required>
                            </div>

                            <div class="form-group">
                                <button type="submit" class="btn btn-primary mt-3">Simpan</button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
