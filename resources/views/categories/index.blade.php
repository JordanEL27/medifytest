@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Daftar Kategori</h3>
        <a href="{{ url('/categories/new') }}" class="btn btn-primary btn-sm">Tambah Kategori</a>
    </div>

<div class="card mb-4">
        <div class="card-body">
            <form action="{{ url('/categories') }}" method="GET">
                <div class="row">
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Kode Kategori</label>
                            <input type="text" name="kode" class="form-control" placeholder="Contoh: KTG01" value="{{ request('kode') }}">
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="form-group">
                            <label>Nama Kategori</label>
                            <input type="text" name="nama" class="form-control" placeholder="Cari nama..." value="{{ request('nama') }}">
                        </div>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">
                            <i class="fa fa-search"></i> Filter
                        </button>
                        <a href="{{ url('/categories') }}" class="btn btn-danger">
                            <i class="fa fa-sync"></i> Reset
                        </a>
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary mr-2">Filter</button>
                        
                        <a href="{{ url('/categories/export-pdf?' . http_build_query(request()->all())) }}" class="btn btn-danger mr-2">
                            <i class="fa fa-file-pdf"></i> Cetak PDF
                        </a>
                        
                        <a href="{{ url('/categories') }}" class="btn btn-outline-secondary">Reset</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="bg-light">
                    <tr>
                        <th>ID</th>
                        <th>Kode</th>
                        <th>Nama Kategori</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($categories as $cat)
                    <tr>
                        <td>{{ $cat->id }}</td>
                        <td><span class="badge badge-dark" style="background: #333; color: #fff; padding: 5px 10px;">{{ $cat->kode }}</span></td>
                        <td>{{ $cat->nama_kategori }}</td> <td class="text-center">
                            <a href="{{ url('/categories/'.$cat->id) }}" class="btn btn-info btn-sm">View Items</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-4 text-muted">Data kategori tidak ditemukan.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection