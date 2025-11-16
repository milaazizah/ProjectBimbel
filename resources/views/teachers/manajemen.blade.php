<div class="tab-pane fade" id="manajemen" role="tabpanel" aria-labelledby="manajemen-tab">
    <h2 class="mb-4 text-secondary-color">Manajemen Kelas</h2>

    <!-- Form untuk Menambah Kelas -->
    <div class="card mb-4">
        <div class="card-header">
            <h5>Tambah Kelas Baru</h5>
        </div>
        <div class="card-body">
            <form id="formTambahKelas">
                <div class="mb-3">
                    <label for="kelasName" class="form-label">Nama Kelas</label>
                    <input type="text" class="form-control" id="kelasName" placeholder="Nama Kelas" required>
                </div>
                <div class="mb-3">
                    <label for="kelasTanggal" class="form-label">Tanggal</label>
                    <input type="date" class="form-control" id="kelasTanggal" required>
                </div>
                <div class="mb-3">
                    <label for="kelasJam" class="form-label">Jam</label>
                    <input type="time" class="form-control" id="kelasJam" required>
                </div>
                <button type="submit" class="btn btn-primary">Tambah Kelas</button>
            </form>
        </div>
    </div>

    <!-- Daftar Kelas -->
    <h4>Daftar Kelas</h4>
    <ul id="kelasList" class="list-group">
        <!-- Daftar kelas akan dimuat di sini -->
    </ul>
</div>

<script>
    // Fungsi untuk memuat data kelas dari localStorage
    function loadClasses() {
        const kelasData = JSON.parse(localStorage.getItem('kelas')) || [];
        const kelasList = document.getElementById('kelasList');
        kelasList.innerHTML = ''; // Kosongkan daftar

        if (kelasData.length === 0) {
            kelasList.innerHTML = '<li class="list-group-item text-muted">Belum ada kelas.</li>';
            return;
        }

        kelasData.forEach((kelas, index) => {
            const listItem = document.createElement('li');
            listItem.classList.add('list-group-item', 'd-flex', 'justify-content-between', 'align-items-center', 'flex-wrap');

            listItem.innerHTML = `
                <div>
                    <strong>${kelas.nama}</strong><br>
                    <small>${kelas.tanggal} — ${kelas.jam}</small>
                </div>
                <div>
                    <button class="btn btn-sm btn-warning me-2" onclick="editClass(${index})">Edit</button>
                    <button class="btn btn-sm btn-danger" onclick="deleteClass(${index})">Delete</button>
                </div>
            `;
            kelasList.appendChild(listItem);
        });
    }

    // Menambah kelas baru
    document.getElementById('formTambahKelas').addEventListener('submit', function (event) {
        event.preventDefault();

        const nama = document.getElementById('kelasName').value.trim();
        const tanggal = document.getElementById('kelasTanggal').value;
        const jam = document.getElementById('kelasJam').value;

        if (nama && tanggal && jam) {
            const kelasData = JSON.parse(localStorage.getItem('kelas')) || [];
            kelasData.push({ nama, tanggal, jam });
            localStorage.setItem('kelas', JSON.stringify(kelasData));

            // Reset form
            this.reset();
            loadClasses();
        }
    });

    // Mengedit kelas
    function editClass(index) {
        const kelasData = JSON.parse(localStorage.getItem('kelas')) || [];
        const kelas = kelasData[index];

        const newNama = prompt("Edit Nama Kelas:", kelas.nama) || kelas.nama;
        const newTanggal = prompt("Edit Tanggal (YYYY-MM-DD):", kelas.tanggal) || kelas.tanggal;
        const newJam = prompt("Edit Jam (HH:MM):", kelas.jam) || kelas.jam;

        kelasData[index] = { nama: newNama, tanggal: newTanggal, jam: newJam };
        localStorage.setItem('kelas', JSON.stringify(kelasData));
        loadClasses();
    }

    // Menghapus kelas
    function deleteClass(index) {
        if (!confirm("Yakin ingin menghapus kelas ini?")) return;

        const kelasData = JSON.parse(localStorage.getItem('kelas')) || [];
        kelasData.splice(index, 1);
        localStorage.setItem('kelas', JSON.stringify(kelasData));
        loadClasses();
    }

    // Load kelas saat halaman dimuat
    loadClasses();
</script>
