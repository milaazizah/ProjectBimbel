@extends('layouts.teachers.app')

@section('content')

<div class="hero mb-4">
    <h2>Edit Materi</h2>
</div>

<form action="{{ route('materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Judul</label>
        <input type="text" value="{{ $materi->judul }}" name="judul" class="form-control" required>
    </div>

    <div class="mb-3">
        <label>Deskripsi</label>
        <textarea name="deskripsi" class="form-control">{{ $materi->deskripsi }}</textarea>
    </div>

    <div class="mb-3">
        <label>File Materi</label>
        <input type="file" name="file" class="form-control">
        
        @if($materi->file)  <!-- Memeriksa apakah ada file sebelumnya -->
            <small class="form-text text-muted">
                File sebelumnya: <a href="{{ asset('storage/materi/'.$materi->file) }}" target="_blank">{{ $materi->file }}</a>
            </small>
        @endif
    </div>

    <button class="btn btn-primary">Perbarui</button>
</form>

@endsection
