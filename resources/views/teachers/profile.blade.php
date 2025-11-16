<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard Guru </title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"
        integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        :root {
            --primary-color: #cfdeee;
            --secondary-color: #228bfc;
            --accent-color: #ffc107;
        }

        body {
            background-color: #f8f9fa;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }


        .sidebar {
            width: 250px;
            background-color: var(--secondary-color);
            color: white;
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.2);
        }

        .sidebar .nav-link {
            color: #e9ecef;
            padding: 12px 15px;
            transition: background-color 0.3s;
        }

        .sidebar .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.15);
            color: white;
        }

        .sidebar .nav-link.active {
            background-color: var(--primary-color);
            color: white;
            font-weight: bold;
            border-radius: 5px;
        }

        .main-content {
            margin-left: 250px;/ padding-top: 20px;
        }

        .stat-card {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border-left: 5px solid;
            border-radius: 8px;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.15);
        }

        .border-primary {
            border-left-color: var(--primary-color) !important;
        }

        .border-warning {
            border-left-color: var(--accent-color) !important;
        }
    </style>
</head>

<body>

    <div class="sidebar d-flex flex-column p-3">
        <h3 class="text-white text-center mb-4 border-bottom pb-2">
            <i class="bi bi-mortarboard me-2"></i> Guru Portal
        </h3>
        <ul class="nav nav-pills flex-column mb-auto" id="teacherTabs" role="tablist">
            <li class="nav-item">
                <a class="nav-link active" id="dashboard-tab" data-bs-toggle="tab" data-bs-target="#dashboard"
                    type="button" role="tab" aria-controls="dashboard" aria-selected="true">
                    <i class="bi bi-speedometer2 me-2"></i> Dashboard
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="profile-tab" data-bs-toggle="tab" data-bs-target="#profile" type="button"
                    role="tab" aria-controls="profile" aria-selected="false">
                    <i class="bi bi-person-fill me-2"></i> Profil Saya
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" id="manajemen-tab" data-bs-toggle="tab" data-bs-target="#manajemen" type="button"
                    role="tab" aria-controls="manajemen" aria-selected="false">
                    <i class="bi bi-book-fill me-2"></i> Manajemen Kelas
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link" href="#siswa">
                    <i class="bi bi-people-fill me-2"></i> Daftar Siswa
                </a>
            </li>
        </ul>
        <div class="mt-auto border-top pt-3">
            <button class="btn btn-outline-light w-100">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </button>
        </div>
    </div>

    <div class="main-content container-fluid">

        <header class="d-flex justify-content-between align-items-center bg-white p-3 shadow-sm rounded mb-4">
            <h4 class="mb-0 text-muted">Selamat datang, Guru</h4>
            <span class="badge bg-secondary">Role: Guru</span>
        </header>

        <div class="tab-content" id="teacherTabsContent">

            <div class="tab-pane fade show active" id="dashboard" role="tabpanel" aria-labelledby="dashboard-tab">

                <h2 class="mb-4 text-secondary-color">Ringkasan Utama</h2>

                <div class="row g-4 mb-5">

                    <div class="col-md-4">
                        <div class="card stat-card bg-white p-4 h-100 border-primary shadow-sm">
                            <h6 class="card-subtitle text-muted mb-2">Total Kursus Aktif</h6>
                            <h1 class="card-title text-primary display-4">05</h1>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card bg-white p-4 h-100 border-success shadow-sm">
                            <h6 class="card-subtitle text-muted mb-2">Total Siswa</h6>
                            <h1 class="card-title text-success display-4">70</h1>
                        </div>
                    </div>

                    <div class="col-md-4">
                        <div class="card stat-card bg-white p-4 h-100 border-warning shadow-sm">
                            <h6 class="card-subtitle text-muted mb-2">Tugas Menunggu Nilai</h6>
                            <h1 class="card-title text-warning display-4">15</h1>
                        </div>
                    </div>
                </div>

                <div class="card shadow-lg">
                    <div class="card-header bg-white">
                        <h5 class="mb-0 text-secondary-color">Aktivitas & Notifikasi</h5>
                    </div>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Siswa **Rara** mengirimkan Tugas
                            <span class="badge bg-danger">Nilai Segera</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Kelas **Calistung A** dijadwalkan ulang besok.
                            <span class="badge bg-info">Info</span>
                        </li>
                        <li class="list-group-item d-flex justify-content-between align-items-center">
                            Siswa **Salsa** mengirim komentar
                            <span class="badge bg-success">Rating</span>
                        </li>
                    </ul>
                </div>
            </div>

            <div class="tab-pane fade" id="profile" role="tabpanel" aria-labelledby="profile-tab">

                <h2 class="mb-4 text-secondary-color">Detail Profil Saya</h2>

                <div class="card shadow-lg p-4">
                    <div class="row g-4">
                        <div class="col-md-4 text-center">
                            <img src="https://png.pngtree.com/png-clipart/20230520/ourlarge/pngtree-indonesian-scout-day-png-image_7102300.png"
                                alt="Foto Profil" class="rounded-circle border border-primary border-4 mb-3"
                                style="width: 150px; height: 150px; object-fit: cover;">
                            <h4 class="text-secondary-color">Rudi Hartono</h4>
                            <p class="text-muted">Pendidikan Guru PAUD</p>
                            <button class="btn btn-sm btn-outline-primary mt-2">Ubah Foto</button>
                        </div>

                        <div class="col-md-8 border-start ps-4">
                            <h5 class="mb-3 text-primary">Informasi Akun</h5>
                            <dl class="row">
                                <dt class="col-sm-3 text-muted">Nama Lengkap</dt>
                                <dd class="col-sm-9 fw-bold">Rudi Hartono, S.Pd., M.Mat.</dd>

                                <dt class="col-sm-3 text-muted">Email</dt>
                                <dd class="col-sm-9">rudi.hartono@gmail.com</dd>

                                <dt class="col-sm-3 text-muted">Nomor HP</dt>
                                <dd class="col-sm-9">0812-xxxx-xxxx</dd>

                                <dt class="col-sm-3 text-muted">Biografi Singkat</dt>
                                <dd class="col-sm-9">Pengajar berpengalaman 10 tahun, fokus pada pemahaman konsep dan
                                    persiapan UTBK. Lulusan Universitas Indonesia.</dd>
                            </dl>

                            <h5 class="mt-4 mb-3 text-primary">Keahlian</h5>
                            <div class="d-flex flex-wrap gap-2">
                                <span class="badge bg-success p-2">Matematika Dasar</span>
                                <span class="badge bg-success p-2">Kalkulus</span>
                                <span class="badge bg-success p-2">Statistika</span>
                            </div>

                            <button class="btn btn-warning mt-4"><i class="bi bi-pencil me-2"></i> Edit Detail
                                Profil</button>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="tab-pane fade show active" id="manajemen" role="tabpanel" aria-labelledby="manajemen-tab">
    <h2 class="mb-4 text-secondary-color fw-bold">Manajemen Kelas</h2>

    <!-- Form Tambah Kelas -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">Tambah Kelas Baru</h5>
        </div>
        <div class="card-body">
            <form id="formTambahKelas" class="row g-3">
                <div class="col-md-4">
                    <label for="kelasName" class="form-label">Nama Kelas</label>
                    <input type="text" class="form-control" id="kelasName" placeholder="Contoh: Matematika 10A" required>
                </div>
                <div class="col-md-4">
                    <label for="kelasTanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" id="kelasTanggal" required>
                </div>
                <div class="col-md-4">
                    <label for="kelasWaktu" class="form-label">Waktu</label>
                    <input type="time" class="form-control" id="kelasWaktu" required>
                </div>
                <div class="col-12 text-end mt-3">
                    <button type="submit" class="btn btn-primary px-4">Tambah Kelas</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Daftar Kelas -->
    <div class="card shadow-sm">
        <div class="card-header bg-secondary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Daftar Kelas</h5>
        </div>
        <div class="card-body p-0">
            <table class="table table-striped mb-0 align-middle">
                <thead class="table-light">
                    <tr>
                        <th style="width: 35%;">Nama Kelas</th>
                        <th style="width: 25%;">Tanggal</th>
                        <th style="width: 20%;">Waktu</th>
                        <th class="text-center" style="width: 20%;">Aksi</th>
                    </tr>
                </thead>
                <tbody id="kelasList">
                    <!-- Data kelas dimuat di sini -->
                </tbody>
            </table>
        </div>
    </div>
</div>

<footer class="mt-5 p-3 text-center text-muted border-top">
    &copy; 2024 Bimbel
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

<script>
    // Memuat daftar kelas dari localStorage
    function loadClasses() {
        const kelasData = JSON.parse(localStorage.getItem('kelas')) || [];
        const kelasList = document.getElementById('kelasList');
        kelasList.innerHTML = '';

        if (kelasData.length === 0) {
            kelasList.innerHTML = `
                <tr><td colspan="4" class="text-center text-muted py-3">Belum ada kelas yang terdaftar.</td></tr>
            `;
            return;
        }

        kelasData.forEach((kelas, index) => {
            const row = document.createElement('tr');
            row.innerHTML = `
                <td>${kelas.nama}</td>
                <td>${kelas.tanggal}</td>
                <td>${kelas.waktu}</td>
                <td class="text-center">
                    <button class="btn btn-sm btn-warning me-2" onclick="editClass(${index})">
                        <i class="bi bi-pencil"></i> Edit
                    </button>
                    <button class="btn btn-sm btn-danger" onclick="deleteClass(${index})">
                        <i class="bi bi-trash"></i> Hapus
                    </button>
                </td>
            `;
            kelasList.appendChild(row);
        });
    }

    // Tambah kelas baru
    document.getElementById('formTambahKelas').addEventListener('submit', function(event) {
        event.preventDefault();
        const nama = document.getElementById('kelasName').value.trim();
        const tanggal = document.getElementById('kelasTanggal').value;
        const waktu = document.getElementById('kelasWaktu').value;

        if (nama && tanggal && waktu) {
            const kelasData = JSON.parse(localStorage.getItem('kelas')) || [];
            kelasData.push({ nama, tanggal, waktu });
            localStorage.setItem('kelas', JSON.stringify(kelasData));
            this.reset();
            loadClasses();
        }
    });

    // Edit kelas
    function editClass(index) {
        const kelasData = JSON.parse(localStorage.getItem('kelas')) || [];
        const kelas = kelasData[index];

        const newNama = prompt("Edit Nama Kelas:", kelas.nama) || kelas.nama;
        const newTanggal = prompt("Edit Tanggal (YYYY-MM-DD):", kelas.tanggal) || kelas.tanggal;
        const newWaktu = prompt("Edit Waktu (HH:MM):", kelas.waktu) || kelas.waktu;

        kelasData[index] = { nama: newNama, tanggal: newTanggal, waktu: newWaktu };
        localStorage.setItem('kelas', JSON.stringify(kelasData));
        loadClasses();
    }

    // Hapus kelas
    function deleteClass(index) {
        if (!confirm("Yakin ingin menghapus kelas ini?")) return;
        const kelasData = JSON.parse(localStorage.getItem('kelas')) || [];
        kelasData.splice(index, 1);
        localStorage.setItem('kelas', JSON.stringify(kelasData));
        loadClasses();
    }

    // Load saat pertama kali
    loadClasses();
</script>

<!-- Optional: Bootstrap Icons (untuk ikon edit & hapus) -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">


</body>

</html>
