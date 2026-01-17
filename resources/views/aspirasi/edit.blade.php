@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Edit Aspirasi</div>

                <div class="card-body">
                    @if (session('catatan'))
                        <div class="alert alert-success" role="alert">
                            {{ session('catatan') }}
                        </div>
                    @endif
                    <a href="/home" class="btn btn-info">Batal</a>
                   
                   <hr />
                   <form action="/aspirasi/{{ $datayangdiedit->id }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="form-group my-2">
                        <label for="nin">NISN:</label>
                        <input type="text" value="{{old('nisn', $datayangdiedit->murid->nisn)}}" class="form-control" id="nisn" name="nisn">
                        @error('nisn')
                            <div class="text-danger">{{ $message }}</div>   
                        @enderror
                    </div>
                    <div class="form-group my-2">
                        <label for="kategori_id">Kategori Aspirasi:</label>
                        <select class="form-control" id="kategori_id" name="kategori_id">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach($semuaKategori as $kategori)
                                <option value="{{ $kategori->id }}" 
                                    {{ old('kategori_id', $datayangdiedit->kategori_id) == $kategori->id ? 'selected' : '' }}>
                                    {{ $kategori->nama_kategori }}</option>
                            @endforeach
                        </select>
                        @error('kategori_id')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group my-2">
                        <label for="isi_aspirasi">isi Aspirasi:</label>
                        <textarea class="form-control" id="isi_aspirasi" name="isi_aspirasi">
                            {{ old('isi_aspirasi', $datayangdiedit->isi_aspirasi) }}
                        </textarea>
                        @error('isi_aspirasi')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group my-2">
                        <label for="lokasi">Lokasi:</label>
                        <textarea class="form-control" id="lokasi" name="lokasi">
                            {{ old('lokasi', $datayangdiedit->lokasi) }}
                        </textarea>
                        @error('lokasi')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="form-group my-2">
                        <label for="status">Status Aspirasi:</label>
                        <select class="form-control" id="status" name="status">
                            <option value="">-- Pilih Status --</option>
                           <option value="Menunggu" {{ old('status', $datayangdiedit->status) == 'Menunggu' ? 'selected' : '' }}>Menunggu</option>
                           <option value="Proses" {{ old('status', $datayangdiedit->status) == 'Proses' ? 'selected' : '' }}>Diproses</option>
                           <option value="Selesai" {{ old('status', $datayangdiedit->status) == 'Selesai' ? 'selected' : '' }}>Selesai</option>
                        </select>
                        @error('status')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group my-2">
                        <label for="feedback">Feedback:</label>
                        <textarea class="form-control" id="feedback" name="feedback">
                            {{ old('feedback', $datayangdiedit->feedback) }}
                        </textarea>
                        @error('feedback')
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
