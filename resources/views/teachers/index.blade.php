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


        {{-- ====================== SECTION: JADWAL ====================== --}}
        <div id="jadwal" class="section">
            <div class="hero">
                <h2>Jadwal Mengajar</h2>
                <p>Atur dan lihat jadwal mengajar Anda setiap hari.</p>
            </div>
        </div>


        {{-- ====================== SECTION: INPUT NILAI ====================== --}}
        <div id="nilai" class="section">
            <div class="hero">
                <h2>Input Nilai Siswa</h2>
                <p>Masukkan nilai untuk setiap kelas dan mata pelajaran.</p>
            </div>
        </div>


        {{-- ====================== SECTION: MATERI ====================== --}}
        <div id="materi" class="section">
            <div class="hero">
                <h2>Kelola Materi Ajar</h2>
                <p>Upload modul, video, atau dokumen pembelajaran lainnya.</p>
            </div>
        </div>


        {{-- ====================== SECTION: PROFIL ====================== --}}
        <div id="profile" class="section">
            <div class="hero text-center">
                <h2>Profil Guru</h2>
                <p>Update informasi akun dan detail profil Anda.</p>
            </div>
        </div>
@endsection