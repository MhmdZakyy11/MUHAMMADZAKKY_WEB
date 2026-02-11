@extends('layouts.app')
@section('content')
    @include('includes.navbar')
    <div class="container">
        <div class="row">
            <div class="d-flex justify-content-center">
                <div class="col-8">
                    <div class="card">
                        <div class="card-header">Edit Penjualan</div>
                        <div class="card-body">
                            <form action="{{ route('penjualan.update', $penjualan->faktur) }}" method="POST">
                                @csrf
                                @method('PUT')

                                <div class="form-group mb-3">
                                    <label for="faktur">No Faktur</label>
                                    <input type="number" name="faktur" class="form-control" value="{{ $penjualan->faktur }}" readonly>
                                </div>

                                <div class="form-group mb-3">
                                    <label for="no_pelanggan">Pelanggan</label>
                                    <select name="no_pelanggan" class="form-select @error('no_pelanggan') is-invalid @enderror" required>
                                        <option value="">-- Pilih Pelanggan --</option>
                                        @foreach($pelanggans as $p)
                                            <option value="{{ $p->no_pelanggan }}" @selected($p->no_pelanggan == $penjualan->no_pelanggan)>
                                                {{ $p->no_pelanggan }} - {{ $p->nama_pelanggan }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('no_pelanggan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mb-3">
                                    <label for="tanggal_penjualan">Tanggal Penjualan</label>
                                    <input type="date" name="tanggal_penjualan" class="form-control @error('tanggal_penjualan') is-invalid @enderror" value="{{ $penjualan->tanggal_penjualan }}" required>
                                    @error('tanggal_penjualan')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="form-group mt-3">
                                    <button type="submit" class="btn btn-primary">Update</button>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
