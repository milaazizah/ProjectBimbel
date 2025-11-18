@extends('layouts.teachers.app')

@section('content')
{{-- ====================== SECTION: DASHBOARD ====================== --}}
        <div id="home" class="section active-section">
            <div class="hero text-center">
                <h1>Selamat Datang, Guru</h1>
                <p class="lead">Kelola jadwal, nilai siswa, dan materi dengan lebih efisien.</p>
            </div>

            {{-- CARD MENU --}}
            <div class="row text-center mt-4">
                <div class="col-md-4 mb-3">
                    <div class="card card-custom p-3">
                        <i class="bi bi-clipboard-data fs-1 text-success mb-2"></i>
                        <h5>Nilai Siswa</h5>
                        <p>Input, edit, dan lihat nilai siswa.</p>
                    </div>
                </div>

                <div class="col-md-4 mb-3">
                    <div class="card card-custom p-3">
                        <i class="bi bi-people fs-1 text-success mb-2"></i>
                        <h5>Kelas Binaan</h5>
                        <p>Pantau siswa dan data kelas.</p>
                    </div>
                </div>

        <div class="col-md-4 mb-3">
            <a href="{{ route('materi.index') }}" class="text-decoration-none text-dark">
                <div class="card card-custom p-3 clickable-card">
                    <i class="bi bi-book fs-1 text-success mb-2"></i>
                    <h5>Materi Mengajar</h5>
                    <p>Upload dan kelola materi pembelajaran.</p>
                </div>
            </a>

        </div>

@endsection