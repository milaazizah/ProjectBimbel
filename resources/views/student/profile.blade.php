<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Siswa | EduBimbel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        :root {
            --primary-color: #d1e3fa;
            --secondary-color: #228bfc;
            --accent-color: #ffc107;
        }
        body {
            background-color: #e9ecef;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        .sidebar {
            width: 250px;
            background-color: var(--secondary-color);
            color: white;
            min-height: 100vh;
        }
        .sidebar .nav-link {
            color: #adb5bd;
            padding: 12px 15px;
            transition: background-color 0.3s;
        }
        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
        }
        .sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: white;
            font-weight: bold;
            border-radius: 5px;
        }
        .course-card {
            border: none;
            border-top: 5px solid var(--primary-color);
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        .course-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
        }
    </style>
</head>
<!-- Floating WhatsApp Button -->
<a href="https://wa.me/6282287195287"
   class="float-wa"
   target="_blank"
   title="Hubungi kami di WhatsApp">
   <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg"
        alt="WhatsApp"
        class="wa-icon">
</a>
    <style>
        .float-wa {
            position: fixed;
            width: 60px;
            height: 60px;
            bottom: 25px;
            right: 25px;
            background-color: #25D366;
            color: #FFF;
            border-radius: 50%;
            text-align: center;
            box-shadow: 2px 2px 3px #999;
            z-index: 1000;
            display: flex;
            justify-content: center;
            align-items: center;
            transition: all 0.3s;
        }
        .float-wa:hover {
            transform: scale(1.1);
            background-color: #1EBE5D;
        }
        .wa-icon {
            width: 35px;
            height: 35px;
        }
    </style>
<body>

    <div class="d-flex">

        <div class="sidebar d-flex flex-column p-3">
            <h3 class="text-white text-center mb-4 border-bottom pb-2">
                <i class="bi bi-mortarboard me-2"></i> EduBimbel
            </h3>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#" onclick="showSection('dashboard')">
                        <i class="bi bi-house-door-fill me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('tugas')">
                        <i class="bi bi-clipboard-check-fill me-2"></i> Tugas & Kuis
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('jadwal')">
                        <i class="bi bi-calendar-event-fill me-2"></i> Jadwal Kelas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#" onclick="showSection('profil')">
                        <i class="bi bi-person-circle me-2"></i> Profil
                    </a>
                </li>
            </ul>
            <div class="mt-auto border-top pt-3">
                <!-- Tombol Logout Diperbarui -->
                <a href="{{ url('/') }}" class="btn btn-outline-light w-100">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout
                </a>
            </div>
        </div>

        <div class="flex-grow-1 p-4">
            <!-- Bagian Dashboard -->
            <div id="dashboard" class="section">
                <header class="alert alert-primary shadow-sm p-4 rounded-lg mb-4">
                    <h4 class="alert-heading">Selamat Datang, Budi Santoso!</h4>
                    <p class="mb-0">Anda memiliki 3 kursus aktif. Tetap semangat belajar!</p>
                </header>

                <div class="row g-4 mb-5">
                    <div class="col-md-4">
                        <div class="card shadow-sm p-3 border-start border-3 border-success">
                            <small class="text-muted">Progres Keseluruhan</small>
                            <h2 class="text-success fw-bold">65%</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm p-3 border-start border-3 border-warning">
                            <small class="text-muted">Tugas Belum Selesai</small>
                            <h2 class="text-warning fw-bold">04</h2>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm p-3 border-start border-3 border-info">
                            <small class="text-muted">Poin Reward Anda</small>
                            <h2 class="text-info fw-bold">1250</h2>
                        </div>
                    </div>
                </div>

                <h3 class="mb-4 text-secondary">Kursus yang Sedang Berjalan</h3>
                <div class="row g-4">
                    <div class="col-md-6 col-lg-4">
                        <div class="card course-card shadow-sm h-100">
                            <div class="card-body">
                                <h5 class="card-title text-primary-color"><i class="bi bi-calculator me-2"></i> Matematika SMA Kelas XII</h5>
                                <p class="card-text text-muted">Guru: Bapak Rudi Hartono</p>

                                <div class="progress mb-2" style="height: 10px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: 80%;" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p class="small mb-2">Progres: 80% Selesai</p>
                                <a href="#" class="btn btn-sm btn-primary">Lanjutkan Belajar</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="card course-card shadow-sm h-100 border-top-secondary">
                            <div class="card-body">
                                <h5 class="card-title text-primary-color"><i class="bi bi-lightbulb-fill me-2"></i> Fisika Dasar UTBK</h5>
                                <p class="card-text text-muted">Guru: Ibu Dian Permata</p>

                                <div class="progress mb-2" style="height: 10px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: 35%;" aria-valuenow="35" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p class="small mb-2">Progres: 35% Selesai</p>
                                <a href="#" class="btn btn-sm btn-outline-primary">Lanjutkan Belajar</a>
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6 col-lg-4">
                        <div class="card course-card shadow-sm h-100 border-top-danger">
                            <div class="card-body">
                                <h5 class="card-title text-primary-color"><i class="bi bi-globe2 me-2"></i> Bahasa Inggris (TOEFL Prep)</h5>
                                <p class="card-text text-muted">Guru: Mr. Alex Andreas</p>

                                <div class="progress mb-2" style="height: 10px;">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: 10%;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                                </div>
                                <p class="small mb-2">Progres: 10% Selesai</p>
                                <a href="#" class="btn btn-sm btn-outline-primary">Mulai Sekarang</a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Tambahan: Bagian Tugas, Jadwal, Profil -->
            <div id="tugas" class="section" style="display:none;">
                <h3 class="mb-3 text-primary">📘 Daftar Tugas & Kuis</h3>
                <p>Belum ada tugas baru saat ini. Tetap pantau halaman ini untuk pembaruan.</p>
            </div>

            <div id="jadwal" class="section" style="display:none;">
                <h3 class="mb-3 text-primary">📅 Jadwal Kelas</h3>
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Hari</th>
                            <th>Mata Pelajaran</th>
                            <th>Jam</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr><td>Senin</td><td>Matematika</td><td>20.00 - 21.30</td></tr>
                        <tr><td>Rabu</td><td>Fisika</td><td>17.00 - 18.30</td></tr>
                        <tr><td>Jumat</td><td>Bahasa Inggris</td><td>19.00 - 20.30</td></tr>
                    </tbody>
                </table>
            </div>

            <div id="profil" class="section" style="display:none;">
                <h3 class="mb-3 text-primary">👤 Profil Siswa</h3>
                <p><strong>Nama:</strong> Budi Santoso</p>
                <p><strong>Kelas:</strong> XII IPA 2</p>
                <p><strong>Email:</strong> budi123@gmail.com</p>
            </div>

            <footer class="mt-5 p-3 text-center text-muted border-top">
                &copy; 2024 EduBimbel
            </footer>
        </div>
    </div>

    <!-- Tambahan: Script Navigasi -->
    <script>
        function showSection(sectionId) {
            document.querySelectorAll('.section').forEach(sec => sec.style.display = 'none');
            document.getElementById(sectionId).style.display = 'block';
            document.querySelectorAll('.nav-link').forEach(link => link.classList.remove('active'));
            event.target.closest('a').classList.add('active');
        }
    </script>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
