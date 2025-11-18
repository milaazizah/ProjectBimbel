@extends('layouts.teachers.app')

@section('content')

<div class="hero mb-4">
    <h2>Tambah Materi</h2>
</div>

<form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>File Materi</label>
        <input type="file" name="file" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi (opsional)</label>
        <textarea name="deskripsi" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>
</form>

@endsection
