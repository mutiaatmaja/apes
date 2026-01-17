@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Kelola Aspirasi</div>

                <div class="card-body">
                    @if (session('catatan'))
                        <div class="alert alert-success" role="alert">
                            {{ session('catatan') }}
                        </div>
                    @endif
                    <a href="/home" class="btn btn-info">Batal</a>
                   
                   <hr />
                   <form action="/aspirasi" method="POST">
                    @csrf
                    <div class="form-group my-2">
                        <label for="nin">NISN:</label>
                        <input type="text" value="{{old('nisn')}}" class="form-control" id="nisn" name="nisn">
                        @error('nisn')
                            <div class="text-danger">{{ $message }}</div>   
                        @enderror
                    </div>
                    <div class="form-group my-2">
                        <label for="kategori_id">Kategori Aspirasi:</label>
                        <select class="form-control" id="kategori_id" name="kategori_id">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($semuaKategori as $kategori)
                                <option value="{{ $kategori->id }}" {{ old('kategori_id') == $kategori->id ? 'selected' : '' }}>{{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group my-2">
                        <label for="isi_aspirasi">isi Aspirasi:</label>
                        <textarea class="form-control" id="isi_aspirasi" name="isi_aspirasi">
                            {{ old('isi_aspirasi') }}
                        </textarea>
                        @error('isi_aspirasi')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group my-2">
                        <label for="lokasi">Lokasi:</label>
                        <textarea class="form-control" id="lokasi" name="lokasi">
                            {{ old('lokasi') }}
                        </textarea>
                        @error('lokasi')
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
