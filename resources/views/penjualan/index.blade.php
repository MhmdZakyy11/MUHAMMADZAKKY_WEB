@extends('layouts.app')

@section('title', 'Daftar Penjualan')

@section('content')
@include('includes.navbar')

<div class="card shadow pt-4">

    @if (session()->has('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Penjualan</h5>
        <a href="{{ route('penjualan.create') }}" class="btn btn-light btn-sm">
            Tambah Penjualan
        </a>
    </div>

    <div class="card-body">

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Faktur</th>
                        <th>Pelanggan</th>
                        <th>Tanggal Penjualan</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($penjualans as $penjualan)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $penjualan->faktur }}</td>
                            <td>{{ $penjualan->pelanggan->nama_pelanggan }}</td>
                            <td>{{ $penjualan->tanggal_penjualan }}</td>
                            <td>
                                <a href="{{ route('penjualan.edit', $penjualan->faktur) }}"
                                   class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <form action="{{ route('penjualan.destroy', $penjualan->faktur) }}"
                                      method="POST"
                                      class="d-inline"
                                      onsubmit="return confirm('Yakin ingin menghapus data penjualan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-4">
                                <div class="text-muted">
                                    Belum ada data penjualan
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection
