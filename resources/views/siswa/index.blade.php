<?php require_once('../app/views/templates/header.php'); ?>

<div class="container mt-5">
    <h2 class="mb-4">Selamat Datang, <?= $_SESSION['user']['nama']; ?> 👧👦</h2>
    <div class="row">
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title">Lihat Nilai dan Kehadiran</h5>
                    <p class="card-text">Lihat rekap nilai dan kehadiranmu di kelas Calistung.</p>
                    <a href="/mila_1tib/mvc/public/siswaController/nilai" class="btn btn-success">Lihat Penilaian</a>
                    <a href="/mila_1tib/mvc/public/siswaController/profil" class="btn btn-warning">Lihat Profil</a>

                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card shadow-sm mb-3">
                <div class="card-body">
                    <h5 class="card-title">Logout</h5>
                    <p class="card-text">Keluar dari akun kamu dengan aman.</p>
                    <a href="/mila_1tib/mvc/public/auth/logout" class="btn btn-danger">Logout</a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php require_once('../app/views/templates/footer.php'); ?>
