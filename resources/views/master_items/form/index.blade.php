@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="form-group mb-2">
                <a href="{{url('master-items')}}" class="btn btn-secondary">Kembali ke Daftar Item</a>
            </div>
            <div class="card">

                @if($method == 'new')
                <div class="card-header">Buat Master Item Baru</div>
                @else
                <div class="card-header">Edit Master Item</div>
                @endif

                <div class="card-body">
                    @include('master_items.form.form')
                </div>

                <div class="form-group mt-3">
                    <label>Pilih Kategori Barang</label>
                    <select name="categories[]" class="form-control" multiple>
                        @foreach($all_categories as $cat)
                            <option value="{{ $cat->id }}" 
                                @if(isset($item->categories) && $item->categories->contains($cat->id)) selected @endif>
                                {{ $cat->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <small class="text-secondary">Gunakan Ctrl + Klik untuk memilih banyak kategori.</small>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
@section('js')
@endsection