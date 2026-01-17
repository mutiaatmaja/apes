@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Kategori</div>

                <div class="card-body">
                    <a href="/home" class="btn btn-info">Batal</a>
                   <hr />
                   <form action="/kategori/{{ $datayangdiedit->id }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="form-group my-2">
                        <label for="nama_kategori">Nama Kategori:</label>
                        <input type="text" value="{{old('nama_kategori', $datayangdiedit->nama_kategori)}}" class="form-control" id="nama_kategori" name="nama_kategori">
                        @error('nama_kategori')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                   </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
