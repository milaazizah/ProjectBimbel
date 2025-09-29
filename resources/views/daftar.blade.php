<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1" />
  <title>Formulir Pendaftaran Siswa</title>
  <style>
    /* Reset dasar */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      background: #f5f7fa;
      margin: 0;
      padding: 20px;
      color: #333;
    }

    /* Container utama supaya konten terpusat dan lebar sama */
    .container {
      max-width: 480px;
      margin: 0 auto;
      padding: 0 15px;
    }

    h1 {
      font-weight: 700;
      font-size: 1.6rem;
      margin-bottom: 8px;
      color: #2c3e50;
      text-align: center;
    }

    p.subtitle {
      font-size: 1rem;
      margin-bottom: 30px;
      color: #555;
      text-align: center;
    }

    form {
      background: white;
      padding: 25px 30px;
      border-radius: 12px;
      box-shadow: 0 6px 18px rgb(0 0 0 / 0.1);
    }

    label {
      display: block;
      font-weight: 600;
      margin-top: 15px;
      margin-bottom: 6px;
      color: #34495e;
    }

    input[type="text"],
    input[type="number"],
    textarea {
      width: 100%;
      padding: 10px 14px;
      border: 1.8px solid #ccc;
      border-radius: 8px;
      font-size: 14px;
      transition: border-color 0.3s ease;
      resize: vertical;
    }

    input[type="text"]:focus,
    input[type="number"]:focus,
    textarea:focus {
      border-color: #2c7be5;
      outline: none;
      box-shadow: 0 0 5px rgba(44, 123, 229, 0.5);
    }

    textarea {
      min-height: 80px;
      font-family: inherit;
    }

    /* Tombol utama */
    .btn-primary {
      background-color: #2c7be5;
      color: white;
      border: none;
      padding: 14px 0;
      border-radius: 50px;
      font-weight: 700;
      font-size: 16px;
      cursor: pointer;
      width: 48%;
      transition: background-color 0.3s ease;
    }

    .btn-primary:hover {
      background-color: #1a68d1;
    }

    /* Tombol sekunder */
    .btn-outline {
      border: 2px solid #2c7be5;
      color: #2c7be5;
      background-color: transparent;
      padding: 14px 0;
      border-radius: 50px;
      font-weight: 700;
      font-size: 16px;
      cursor: pointer;
      width: 48%;
      text-align: center;
      text-decoration: none;
      display: inline-block;
      transition: background-color 0.3s ease, color 0.3s ease;
    }

    .btn-outline:hover {
      background-color: #e9f2ff;
      color: #1a68d1;
    }

    /* Container tombol agar berdampingan */
    .button-group {
      margin-top: 30px;
      display: flex;
      justify-content: space-between;
      gap: 4%;
    }

    /* Informasi bawah */
    .info-text {
      text-align: center;
      margin-top: 15px;
      font-size: 13px;
      color: #666;
    }
  </style>
</head>
<body>

  <div class="container">
    <h1>Formulir Pendaftaran Siswa</h1>
    <p class="subtitle">Rumah Belajar Femi - Bimbel Calistung</p>

    <form action="/submit" method="post">
      <label for="nama">Nama Lengkap</label>
      <input type="text" id="nama" name="nama" placeholder="Contoh: Andi Putra" required />

      <label for="wali">Nama Wali</label>
      <input type="text" id="wali" name="wali" placeholder="Contoh: Budi Santoso" required />

      <label for="nohp">No Handphone</label>
      <input type="text" id="nohp" name="nohp" placeholder="Contoh: 081234567890" required />

      <label for="usia">Usia</label>
      <input type="number" id="usia" name="usia" placeholder="Contoh" min="1" max="18" required />

      <label for="alamat">Alamat Lengkap</label>
      <textarea id="alamat" name="alamat" placeholder="Contoh: Jl. Melati No. 10, Pekanbaru" required></textarea>

      <div class="button-group">
        <button type="submit" class="btn-primary">Kirim Pendaftaran</button>
        <a href="/home" class="btn-outline">← Kembali ke Beranda</a>
      </div>
    </form>

    <p class="info-text">Pastikan data yang Anda masukkan sudah benar. Admin akan memproses pendaftaran Anda dalam waktu 1x24 jam.</p>
  </div>

</body>
</html>
