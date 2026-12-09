<?php
include 'koneksi.php';

// Fitur Unduh Excel (Harus ditaruh sebelum output HTML)
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Daftar_Manager_Karyawan_" . date('Y-m-d') . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $q_excel = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY id DESC");

    echo '<table border="1">
            <thead>
                <tr style="background-color: #003822; color: white;">
                    <th>No</th>
                    <th>Nama Manager / Karyawan</th>
                    <th>Tempat & Tanggal Lahir / Umur</th>
                    <th>Jenis Kelamin</th>
                    <th>Alamat</th>
                    <th>Tanggal Masuk</th>
                    <th>Jabatan</th>
                    <th>Keterangan</th>
                    <th>Tanggal Berhenti</th>
                    <th>Sebab Berhenti</th>
                </tr>
            </thead>
            <tbody>';

    $no = 1;
    while ($row = mysqli_fetch_assoc($q_excel)) {
        echo '<tr>
                <td>' . $no++ . '</td>
                <td>' . htmlspecialchars($row['nama_karyawan'] ?? '') . '</td>
                <td>' . htmlspecialchars($row['ttl_umur'] ?? '') . '</td>
                <td>' . htmlspecialchars($row['jenis_kelamin'] ?? '') . '</td>
                <td>' . htmlspecialchars($row['alamat'] ?? '') . '</td>
                <td>' . htmlspecialchars($row['tanggal_masuk'] ?? '') . '</td>
                <td>' . htmlspecialchars($row['jabatan'] ?? '') . '</td>
                <td>' . htmlspecialchars($row['keterangan'] ?? '') . '</td>
                <td>' . htmlspecialchars($row['tanggal_berhenti'] ?? '') . '</td>
                <td>' . htmlspecialchars($row['sebab_berhenti'] ?? '') . '</td>
              </tr>';
    }

    echo '</tbody></table>';
    exit;
}

// Proses Simpan Data Baru (Tambah Karyawan)
if (isset($_POST['simpan_karyawan'])) {
    $nama_karyawan    = mysqli_real_escape_string($koneksi, $_POST['nama_karyawan']);
    $ttl_umur         = mysqli_real_escape_string($koneksi, $_POST['ttl_umur']);
    $jenis_kelamin    = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $alamat           = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $tanggal_masuk    = !empty($_POST['tgl_masuk']) ? "'" . mysqli_real_escape_string($koneksi, $_POST['tgl_masuk']) . "'" : "NULL";
    $jabatan          = mysqli_real_escape_string($koneksi, $_POST['jabatan']);
    $keterangan       = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $tanggal_berhenti = !empty($_POST['tgl_berhenti']) ? "'" . mysqli_real_escape_string($koneksi, $_POST['tgl_berhenti']) . "'" : "NULL";
    $sebab_berhenti   = mysqli_real_escape_string($koneksi, $_POST['sebab_berhenti']);

    $sql_insert = "INSERT INTO karyawan (
        nama, posisi, status, tempat_tanggal_lahir,
        jenis_kelamin, alamat, tanggal_masuk, jabatan,
        keterangan, tanggal_berhenti, sebab_berhenti,
        nama_karyawan, ttl_umur
    ) VALUES (
        '$nama_karyawan', '$jabatan', 'Aktif', '$ttl_umur',
        '$jenis_kelamin', '$alamat', $tanggal_masuk, '$jabatan',
        '$keterangan', $tanggal_berhenti, '$sebab_berhenti',
        '$nama_karyawan', '$ttl_umur'
    )";

    if (mysqli_query($koneksi, $sql_insert)) {
        echo "<script>alert('Data manager / karyawan berhasil ditambahkan!'); window.location='karyawan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

// Proses Hapus Data Karyawan
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $q_hapus = mysqli_query($koneksi, "DELETE FROM karyawan WHERE id = $id_hapus");

    if ($q_hapus) {
        echo "<script>alert('Data manager / karyawan berhasil dihapus!'); window.location='karyawan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

include 'header.php';
?>

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h3 class="fw-bold text-dark m-0">
                <i class="bi bi-people me-2 text-success"></i> Manager & Karyawan
            </h3>
            <p class="text-muted small m-0">Kelola data manager dan karyawan koperasi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="karyawan.php?export=excel" class="btn btn-outline-success btn-sm fw-semibold">
                <i class="bi bi-file-earmark-excel me-1"></i> Export Excel
            </a>
            <button type="button" class="btn btn-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahKaryawanModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Karyawan Baru
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-nowrap">
                <thead class="table-dark">
                    <tr>
                        <th>NO</th>
                        <th>NAMA MANAGER / KARYAWAN</th>
                        <th>TTL / UMUR</th>
                        <th>JENIS KELAMIN</th>
                        <th>ALAMAT</th>
                        <th>TGL MASUK</th>
                        <th>JABATAN</th>
                        <th>KETERANGAN</th>
                        <th>TGL BERHENTI</th>
                        <th>SEBAB BERHENTI</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY id DESC");
                    if ($data && mysqli_num_rows($data) > 0) {
                        while ($row = mysqli_fetch_assoc($data)) {
                            $id_row   = intval($row['id']);
                            $nama_raw = htmlspecialchars($row['nama_karyawan'] ?? '', ENT_QUOTES);

                            echo "<tr>
                                <td>" . $no++ . "</td>
                                <td>" . htmlspecialchars($row['nama_karyawan'] ?? '') . "</td>
                                <td>" . htmlspecialchars($row['ttl_umur'] ?? '') . "</td>
                                <td>" . htmlspecialchars($row['jenis_kelamin'] ?? '') . "</td>
                                <td>" . htmlspecialchars($row['alamat'] ?? '') . "</td>
                                <td>" . htmlspecialchars($row['tanggal_masuk'] ?? '') . "</td>
                                <td>" . htmlspecialchars($row['jabatan'] ?? '') . "</td>
                                <td>" . htmlspecialchars($row['keterangan'] ?? '') . "</td>
                                <td>" . htmlspecialchars($row['tanggal_berhenti'] ?? '') . "</td>
                                <td>" . htmlspecialchars($row['sebab_berhenti'] ?? '') . "</td>
                                <td>
                                    <a href='karyawan.php?hapus={$id_row}' class='btn btn-danger btn-sm'
                                       onclick=\"return confirm('Yakin ingin menghapus data {$nama_raw}?');\" title='Hapus'>
                                        <i class='bi bi-trash'></i> Hapus
                                    </a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr><td colspan='11' class='text-center text-muted py-4'>
                            Belum ada data. Silakan klik tombol \"+ Tambah Karyawan Baru\" untuk mengisi.
                        </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH KARYAWAN BARU -->
<div class="modal fade" id="tambahKaryawanModal" tabindex="-1" aria-labelledby="tambahKaryawanModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="karyawan.php" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="tambahKaryawanModalLabel">Tambah Manager / Karyawan Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Manager / Karyawan</label>
                        <input type="text" name="nama_karyawan" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tempat & Tanggal Lahir / Umur</label>
                        <input type="text" name="ttl_umur" class="form-control" placeholder="Contoh: Medan, 12-05-1995 / 31 Thn" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="Laki-laki">Laki-laki</option>
                            <option value="Perempuan">Perempuan</option>
                        </select>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Masuk</label>
                        <input type="date" name="tgl_masuk" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Jabatan</label>
                        <input type="text" name="jabatan" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Berhenti (Opsional)</label>
                        <input type="date" name="tgl_berhenti" class="form-control">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat</label>
                        <textarea name="alamat" class="form-control" rows="2" required></textarea>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Sebab Berhenti</label>
                        <input type="text" name="sebab_berhenti" class="form-control">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan_karyawan" class="btn btn-success">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<?php include 'footer.php'; ?>