@extends('layouts.app')

@section('title', 'Daftar Products')

@section('content')
@include('includes.navbar')
<div class="card shadow pt-4">
    @if (session()->has('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
        <h5 class="mb-0">Daftar Barang</h5>
        <a href="{{ route('barang.create') }}" class="btn btn-light btn-sm">
            Tambah Barang
        </a>
    </div>
    <div class="card-body">
        <form action="{{ route('barang.index') }}" method="GET" class="mb-4">
            <div class="row g-3">
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th>Nama Barang</th>
                        <th>Harga Barang</th>
                        <th width="15%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($barangs as $barang)
                    <tr>
                        <td>{{ $loop->iteration}}</td>
                        <td>{{ $barang->nama_barang }}</td>
                        <td>{{ $barang->harga_barang }}</td>
                        <td>
                            <a href="{{ route('barang.edit', $barang->kode_barang) }}" class="btn btn-sm btn-warning">
                                Edit
                            </a>
                            <form action="{{ route('barang.destroy', $barang->kode_barang) }}" method="POST"
                                class="d-inline" onsubmit="return confirm('Yakin ingin menghapus barang ini?')">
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
                        <td colspan="8" class="text-center py-4">
                            <div class="text-muted">
                                Belum ada data barang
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
