{{-- ============================================================= --}}
    {{-- ====================== SIDEBAR / NAVIGASI ===================== --}}
    {{-- ============================================================= --}}
    <div class="sidebar">
        <h2><i class="bi bi-person-badge"></i> Guru</h2>

        <a href="{{ route('teachers.dashboard') }}"><i class="bi bi-speedometer2"></i> Dashboard</a>
        <a href="{{ route('teachers.jadwal') }}"><i class="bi bi-calendar-week"></i> Jadwal Mengajar</a>
        <a href="{{ route('teachers.nilai') }}"><i class="bi bi-journal-check"></i> Input Nilai</a>
        <a href="{{ route('materi.index') }}"><i class="bi bi-book"></i> Kelola Materi</a>
        <a href="{{ route('teachers.profile') }}"><i class="bi bi-person-lines-fill"></i> Profil Guru</a>


    </div>