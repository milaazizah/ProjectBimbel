@extends('layouts.teachers.app')
@section('content')
<div class="hero mb-3">
    <h2>Materi Mengajar</h2>
    <p>Kelola dokumen pembelajaran Anda di sini.</p>
</div>

<a href="{{ route('materi.create') }}" class="btn btn-success mb-3">
    <i class="bi bi-plus-circle"></i> Tambah Materi Baru
</a>
@if (session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
@endif

<table class="table table-bordered">
    <thead class="table-success">
        <tr>
            <th>No</th>
            <th>Judul</th>
            <th>File</th>
            <th>Aksi</th>
        </tr>
    </thead>

    <tbody>
        @foreach ($materi as $m)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $m->judul }}</td>
            <td><a href="{{ asset('storage/'.$m->file) }}" target="_blank">Lihat File</a></td>
            <td>
                <a href="{{ route('materi.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>

                <form action="{{ route('materi.destroy', $m->id) }}" method="POST" class="d-inline">
                    @csrf @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus materi?')">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
