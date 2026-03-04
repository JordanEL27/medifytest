@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <div class="card mb-4">
        <div class="card-header bg-primary text-white d-flex justify-content-between">
            <h4 class="mb-0">Kategori: {{ $category->nama_kategori }}</h4>
            <a href="{{ url('/categories') }}" class="btn btn-light btn-sm">Kembali ke Daftar</a>
        </div>
        <div class="card-body">
            <p><strong>Kode Kategori:</strong> {{ $category->kode }}</p>
            <p><strong>Total Barang:</strong> {{ $category->items->count() }} Item</p>
        </div>
    </div>

    <div class="card">
        <div class="card-header bg-light">
            <h5 class="mb-0">Daftar Barang dalam Kategori Ini</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-hover mb-0">
                <thead class="thead-dark">
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Kode Barang</th>
                        <th>Nama Barang</th>
                        <th>Harga Beli</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($category->items as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>
                            @if($item->foto)
                                <img src="{{ asset('storage/' . $item->foto) }}" width="50" class="img-thumbnail">
                            @else
                                <span class="text-muted small">No Image</span>
                            @endif
                        </td>
                        <td>{{ $item->kode }}</td>
                        <td>{{ $item->nama }}</td>
                        <td>Rp {{ number_format($item->harga_beli, 0, ',', '.') }}</td>
                        <td>
                            <a href="{{ url('master-items/view/'.$item->kode) }}" class="btn btn-info btn-sm">
                                Lihat Detail
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            Belum ada barang yang terdaftar di kategori ini.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="col-md-4 d-flex align-items-end">
                <button type="submit" class="btn btn-primary mr-2">Filter</button>
                
                <a href="{{ url('/categories/export-pdf?' . http_build_query(request()->all())) }}" class="btn btn-danger mr-2">
                    <i class="fa fa-file-pdf"></i> Cetak PDF
                </a>
                
                <a href="{{ url('/categories') }}" class="btn btn-outline-secondary">Reset</a>
            </div>

        </div>
    </div>
</div>
@endsection