<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Siswa | EduBimbel</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css">

    <style>
        /* Variabel Warna Utama Siswa */
        :root {
            --primary-color: #d1e3fa;
            --secondary-color: #228bfc;
            --accent-color: #ffc107;
        }
        body {
            background-color: #e9ecef; /* Lighter Background */
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Styling Sidebar */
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

        /* Styling Kartu Kursus */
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
<body>

    <div class="d-flex">

        <div class="sidebar d-flex flex-column p-3">
            <h3 class="text-white text-center mb-4 border-bottom pb-2">
                <i class="bi bi-mortarboard me-2"></i> EduBimbel
            </h3>
            <ul class="nav nav-pills flex-column mb-auto">
                <li class="nav-item">
                    <a class="nav-link active" href="#">
                        <i class="bi bi-house-door-fill me-2"></i> Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-clipboard-check-fill me-2"></i> Tugas & Kuis
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-calendar-event-fill me-2"></i> Jadwal Kelas
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="#">
                        <i class="bi bi-person-circle me-2"></i> Profil
                    </a>
                </li>
            </ul>
            <div class="mt-auto border-top pt-3">
                <button class="btn btn-outline-light w-100 disabled">
                    <i class="bi bi-box-arrow-right me-2"></i> Logout (Mockup)
                </button>
            </div>
        </div>

        <div class="flex-grow-1 p-4">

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
                            <p class="card-text text-muted">Guru: Mr. Alex Johnson</p>

                            <div class="progress mb-2" style="height: 10px;">
                                <div class="progress-bar bg-danger" role="progressbar" style="width: 10%;" aria-valuenow="10" aria-valuemin="0" aria-valuemax="100"></div>
                            </div>
                            <p class="small mb-2">Progres: 10% Selesai</p>

                            <a href="#" class="btn btn-sm btn-outline-primary">Mulai Sekarang</a>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="mt-5 p-3 text-center text-muted border-top">
                &copy; 2024 Bimbel
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>

</body>
</html>
