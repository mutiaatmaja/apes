@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">Kelola Murid</div>

                <div class="card-body">
                    @if (session('catatan'))
                        <div class="alert alert-success" role="alert">
                            {{ session('catatan') }}
                        </div>
                    @endif
                    <a href="/home" class="btn btn-info">Batal</a>
                   <a href="/murid/create" class="btn btn-primary">+ Tambah Murid</a>
                   <hr />
                   Semua Murid:
                   <table class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>NISN</th>
                            <th>Nama Murid</th>
                            <th>Kelas</th>
                            <th>Aksi</th>
                        </tr>
                        @foreach($semuaMurid as $murid)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td>{{ $murid->nisn }}</td>
                            <td>{{ $murid->nama_murid }}</td>
                            <td>{{ $murid->kelas }}</td>
                            <td>
                                
                                <a href="/murid/{{ $murid->id }}/edit" class="btn btn-warning">Edit</a>
                                <form action="/murid/{{$murid->id}}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Yakin ingin menghapus murid ini?')">Hapus</button>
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
