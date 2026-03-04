@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('master-items')}}" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>
            <div class="card">
                <div class="card-header">Master Item</div>

                <div class="card-body">
                    <table>
                        <tr>
                            <th>Nama</th>
                            <td>:</td>
                            <td>{{$data->nama}}</td>
                        </tr>
                        <tr>
                            <th>Harga Beli</th>
                            <td>:</td>
                            <td>{{$data->harga_beli}}</td>
                        </tr>
                        <tr>
                            <th>Laba</th>
                            <td>:</td>
                            <td>{{$data->laba}}</td>
                        </tr>
                        <tr>
                            <th>Harga Jual</th>
                            <td>:</td>
                            <td>{{$data->harga_beli + $data->harga_beli * $data->laba / 100 }}</td>
                        </tr>
                        <tr>
                            <th>Supplier</th>
                            <td>:</td>
                            <td>{{$data->supplier}}</td>
                        </tr>
                        <tr>
                            <th>Jenis</th>
                            <td>:</td>
                            <td>{{$data->jenis}}</td>
                        </tr>
                    </table>
                    <div class="row">
                        <div class="col-md-4">
                            <label>Foto Produk</label>
                                <div class="mt-2">
                                    @if($data->foto)
                                        <img src="{{ asset('storage/' . $data->foto) }}" alt="Foto {{ $data->nama }}" class="img-fluid img-thumbnail" style="max-width: 300px;">
                                    @else
                                        <img src="{{ asset('images/no-image.png') }}" alt="No Image" class="img-fluid img-thumbnail" style="max-width: 300px;">
                                        <p class="text-muted mt-1">Tidak ada foto tersedia.</p>
                                    @endif
                                </div>
                        </div>
                        <div class="col-md-8">
                                <h3>{{ $data->nama }}</h3>
                                <p>Kode: {{ $data->kode }}</p>
                        </div>
                    </div>
                    <a class="btn btn-info" href="{{url('master-items/form/edit')}}/{{$data->id}}">Edit</a>
                    <a class="btn btn-danger" href="{{url('master-items/delete')}}/{{$data->id}}" onclick="return confirm('Are you sure you want to delete this item?');">Delete</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection