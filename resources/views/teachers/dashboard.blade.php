@extends('layouts.teacher')

@section('title', 'Ringkasan')

@section('header_title', 'Ringkasan Dashboard')

@section('content')
    <div class="space-y-6">
        <h2 class="text-2xl font-bold text-gray-800">Selamat Datang di Portal Guru!</h2>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-blue-500">
                <p class="text-sm font-medium text-gray-500">Jumlah Kursus Aktif</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">
                    {{ $totalCourses ?? '5' }}
                </p>
                <a href="{{ route('teacher.courses') }}" class="text-blue-500 hover:text-blue-700 text-sm mt-2 block">Lihat Semua</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-green-500">
                <p class="text-sm font-medium text-gray-500">Total Siswa Terdaftar</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">
                    {{ $totalStudents ?? '120' }}
                </p>
                <a href="{{ route('teacher.students') }}" class="text-green-500 hover:text-green-700 text-sm mt-2 block">Lihat Detail</a>
            </div>

            <div class="bg-white p-6 rounded-lg shadow-md border-l-4 border-yellow-500">
                <p class="text-sm font-medium text-gray-500">Tugas Menunggu Penilaian</p>
                <p class="text-3xl font-bold text-gray-900 mt-1">
                    {{ $pendingAssignments ?? '15' }}
                </p>
                <a href="#" class="text-yellow-500 hover:text-yellow-700 text-sm mt-2 block">Nilai Sekarang</a>
            </div>

        </div>

        <div class="bg-white p-6 rounded-lg shadow-md">
            <h3 class="text-xl font-semibold mb-4">Aktivitas & Notifikasi Terbaru</h3>
            <ul class="divide-y divide-gray-200">
                <li class="py-2 text-gray-700">Siswa **Budi** telah mengirimkan tugas untuk kursus **Matematika Dasar**. (5 menit lalu)</li>
                <li class="py-2 text-gray-700">Kursus **Fisika Lanjutan** akan dimulai dalam 1 jam.</li>
                <li class="py-2 text-gray-700">Anda menerima 3 pesan baru di kotak masuk.</li>
            </ul>
        </div>

    </div>
@endsection
