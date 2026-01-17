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
                   <a href="/aspirasi/create" class="btn btn-primary">+ Tambah Aspirasi</a>
                   <hr />
                   Semua Aspirasi:
                   <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NISN</th>
                            <th>Nama Murid</th>
                            <th>Kelas</th>
                            <th>Kategori</th>
                            <th>Isi Aspirasi</th>
                            <th>Tanggal</th>
                            <th>Status</th>
                            <th>Feedback</th>
                            @auth
                            <th>Aksi</th>
                            @endauth
                        </tr>
                        @foreach($semuaAspirasi as $aspirasi)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $aspirasi->murid->nisn }}</td>
                            <td>{{ $aspirasi->murid->nama_murid }}</td>
                            <td>{{ $aspirasi->murid->kelas }}</td>
                            <td>{{ $aspirasi->kategori->nama_kategori }}</td>
                            <td>{{ $aspirasi->isi_aspirasi }}</td>
                            <td>{{ $aspirasi->created_at }}</td>
                            <td>{{ $aspirasi->status }}</td>
                            <td>{{ $aspirasi->feedback }}</td>
                            @auth
                            <td>
                                
                                <a href="/aspirasi/{{ $aspirasi->id }}/edit" class="btn btn-warning">Edit</a>
                                <form action="/aspirasi/{{$aspirasi->id}}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus aspirasi ini?')">Hapus</button>
                                </form>
                            </td>
                            @endauth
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
