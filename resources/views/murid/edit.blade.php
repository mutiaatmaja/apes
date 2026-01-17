@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Edit Murid</div>

                <div class="card-body">
                    <a href="/home" class="btn btn-info">Batal</a>
                   <hr />
                   <form action="/murid/{{ $datayangdiedit->id }}" method="POST">
                    @csrf
                    @method('PUT')
                     <div class="form-group my-2">
                        <label for="nisn">NISN:</label>
                        <input type="text" value="{{old('nisn', $datayangdiedit->nisn)}}" class="form-control" id="nisn" name="nisn">
                        @error('nisn')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group my-2">
                        <label for="nama_murid">Nama Murid:</label>
                        <input type="text" value="{{old('nama_murid', $datayangdiedit->nama_murid)}}" class="form-control" id="nama_murid" name="nama_murid">
                        @error('nama_murid')
                            <div class="text-danger">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-group my-2">
                        <label for="kelas">Kelas:</label>
                        <select class="form-control" id="kelas" name="kelas">
                            <option value="">-- Pilih Kelas --</option>
                            <option value="X" {{ old('kelas', $datayangdiedit->kelas) == 'X' ? 'selected' : '' }}>X</option>
                            <option value="XI" {{ old('kelas', $datayangdiedit->kelas) == 'XI' ? 'selected' : '' }}>XI</option>
                            <option value="XII" {{ old('kelas', $datayangdiedit->kelas) == 'XII' ? 'selected' : '' }}>XII</option>
                        </select>
                        @error('kelas')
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
