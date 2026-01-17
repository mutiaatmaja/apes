@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Kelola Kategori</div>

                <div class="card-body">
                    @if (session('catatan'))
                        <div class="alert alert-success" role="alert">
                            {{ session('catatan') }}
                        </div>
                    @endif
                    <a href="/home" class="btn btn-info">Batal</a>
                   <a href="/kategori/create" class="btn btn-primary">+ Tambah Kategori</a>
                   <hr />
                   Semua Kategori:
                   <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Aksi</th>
                        </tr>
                        @foreach($semuaKategori as $kategori)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $kategori->nama_kategori }}</td>
                            <td>
                                
                                <a href="/kategori/{{ $kategori->id }}/edit" class="btn btn-warning">Edit</a>
                                <form action="/kategori/{{$kategori->id}}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </thead>
                   </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
