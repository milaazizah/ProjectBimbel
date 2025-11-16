<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SiswaController extends Controller {
    public function __construct(){
        session_start();
        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'siswa') {
            header('Location: /mila_1tib/mvc/public/auth/login');
            exit;
        }
    }

    public function index() {

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'siswa') {
            header('Location: /mila_1tib/mvc/public/auth/login');
            exit;
        }

        $this->view('siswa/index');
    }

    public function nilai() {

        if (!isset($_SESSION['user']) || $_SESSION['user']['role'] !== 'siswa') {
            header('Location: /mila_1tib/mvc/public/auth/login');
            exit;
        }

        $id_siswa = $_SESSION['user']['id_siswa'];
        $model = $this->model('Penilaian');
        $data['penilaian'] = $model->getPenilaianBySiswa($id_siswa);

        $this->view('siswa/nilai', $data);
    }

    public function profil() {
        $id_siswa = $_SESSION['user']['id_siswa'];
        $model = $this->model('Siswa');
        $data['siswa'] = $model->getSiswaById($id_siswa);

        $this->view('siswa/profil', $data);
    }

    public function editProfil() {
        $id_siswa = $_SESSION['user']['id_siswa'];
        $model = $this->model('Siswa');

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $data = [
                'nama' => $_POST['nama'],
                'kelas' => $_POST['kelas'],
                'alamat' => $_POST['alamat'],
            ];

            // Proses upload foto profil
            if (!empty($_FILES['foto']['name'])) {
                $foto = basename($_FILES['foto']['name']);
                $target = dirname(__DIR__, 2) . '/public/uploads/' . $foto;
                move_uploaded_file($_FILES['foto']['tmp_name'], $target);
                $data['foto'] = $foto;
            } else {
                $data['foto'] = $model->getSiswaById($id_siswa)['foto'];
            }

            $model->updateProfil($data, $data['foto'], $id_siswa);
            $_SESSION['pesan'] = "Profil berhasil diperbarui!";
            header('Location: /mila_1tib/mvc/public/siswaController/profil');
            exit;
        }

        $data['siswa'] = $model->getSiswaById($id_siswa);
        $this->view('siswa/edit_profil', $data);
    }
}
