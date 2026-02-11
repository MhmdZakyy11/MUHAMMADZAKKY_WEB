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
    <div class="card shadow pt-4">
    <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0"> Daftar Pelanggan</h5>
            <a href="{{ route('pelanggan.create') }}" class="btn btn-light btn-sm">
                Tambah Pelanggan
            </a>
        </div>
        <div class="card-body">
            <form action="{{ route('pelanggan.index') }}" method="GET" class="mb-4">
                <div class="row g-3">
                </div>
            </form>

            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-dark text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="5%">Faktur</th>
                            <th>Nama pelanggan</th>
                            <th>Alamat</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($pelanggans as $pelanggan)
                        <tr>
                            <td>{{ $loop->iteration}}</td>
                            <td>{{ $pelanggan->no_pelanggan}}</td>
                            <td>{{ $pelanggan->nama_pelanggan }}</td>
                            <td>{{ $pelanggan->alamat }}</td>
                            <td>
                                <a href="{{ route('pelanggan.edit', $pelanggan->no_pelanggan) }}"
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>
                                <form action="{{ route('pelanggan.destroy', $pelanggan->no_pelanggan) }}" method="POST"
                                    class="d-inline" onsubmit="return confirm('Yakin ingin menghapus pelanggan ini?')">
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
                                    Belum ada data Pelanggan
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
