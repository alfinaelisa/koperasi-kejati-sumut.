<?php
include 'koneksi.php';

// Buat tabel rapat_pengawas otomatis jika belum ada di database
$sql_create_table = "CREATE TABLE IF NOT EXISTS rapat_pengawas (
    id INT(11) NOT NULL AUTO_INCREMENT,
    kode_identitas VARCHAR(100) NOT NULL,
    keterangan TEXT NOT NULL,
    tanggal_status VARCHAR(100) NOT NULL,
    created_at TIMESTAMP NOT NULL DEFAULT CURRENT_TIMESTAMP,
    PRIMARY KEY (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4";
mysqli_query($koneksi, $sql_create_table);

// Proses Simpan Data Baru
if (isset($_POST['simpan_data'])) {
    $kode_identitas = mysqli_real_escape_string($koneksi, trim($_POST['kode_identitas'] ?? ''));
    $keterangan     = mysqli_real_escape_string($koneksi, trim($_POST['keterangan'] ?? ''));
    $tanggal_status = mysqli_real_escape_string($koneksi, trim($_POST['tanggal_status'] ?? ''));

    $sql_insert = "INSERT INTO rapat_pengawas (kode_identitas, keterangan, tanggal_status)
                   VALUES ('$kode_identitas', '$keterangan', '$tanggal_status')";

    if (mysqli_query($koneksi, $sql_insert)) {
        echo "<script>alert('Data notulen rapat pengawas berhasil disimpan!'); window.location='rapat_pengawas.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $q_hapus = mysqli_query($koneksi, "DELETE FROM rapat_pengawas WHERE id = $id_hapus");

    if ($q_hapus) {
        echo "<script>alert('Data notulen rapat pengawas berhasil dihapus!'); window.location='rapat_pengawas.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

include 'header.php'; // Sidebar sudah otomatis terpanggil dari sini
?>

<!-- KONTEN UTAMA RAPAT PENGAWAS -->
<div class="container-fluid px-0">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h3 class="fw-bold text-dark m-0"><i class="bi bi-file-earmark-text me-2 text-success"></i> Notulen Rapat Pengawas</h3>
            <p class="text-muted small m-0">Kelola dan input data terbaru untuk modul Notulen Rapat Pengawas.</p>
        </div>
        <button type="button" id="btnBukaModalRapatPengawas" class="btn btn-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahData">
            <i class="bi bi-plus-lg me-1"></i> Tambah Data Baru
        </button>
    </div>

    <!-- Tabel Data -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-nowrap">
                <thead class="table-dark">
                    <tr>
                        <th>NO</th>
                        <th>KODE / IDENTITAS</th>
                        <th>KETERANGAN / NAMA DATA</th>
                        <th>TANGGAL / STATUS</th>
                        <th>AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM rapat_pengawas ORDER BY id DESC");
                    if ($data && mysqli_num_rows($data) > 0) {
                        while ($row = mysqli_fetch_assoc($data)) {
                            $id_row       = intval($row['id']);
                            $kode_tampil  = htmlspecialchars((string)($row['kode_identitas'] ?? '-'));
                            $ket_tampil   = htmlspecialchars((string)($row['keterangan'] ?? '-'));
                            $tgl_tampil   = htmlspecialchars((string)($row['tanggal_status'] ?? '-'));
                            $kode_confirm = htmlspecialchars((string)($row['kode_identitas'] ?? ''), ENT_QUOTES);

                            echo "<tr>
                                <td>" . $no++ . "</td>
                                <td>{$kode_tampil}</td>
                                <td>{$ket_tampil}</td>
                                <td>{$tgl_tampil}</td>
                                <td>
                                    <a href='rapat_pengawas.php?hapus={$id_row}' class='btn btn-danger btn-sm'
                                       onclick=\"return confirm('Yakin ingin menghapus data {$kode_confirm}?');\">
                                        <i class='bi bi-trash'></i> Hapus
                                    </a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr>
                            <td colspan='5' class='text-center text-muted py-5'>
                                <i class='bi bi-inbox fs-2 d-block mb-2'></i>
                                Belum ada data pada menu ini. Silakan klik tombol \"+ Tambah Data Baru\" untuk mengisi.
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH DATA BARU -->
<div class="modal fade" id="tambahData" tabindex="-1" aria-labelledby="tambahDataLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="rapat_pengawas.php" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="tambahDataLabel">Tambah Data - Notulen Rapat Pengawas</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode / Identitas</label>
                        <input type="text" name="kode_identitas" class="form-control" placeholder="Contoh: RPW-01/2026" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal / Status</label>
                        <input type="text" name="tanggal_status" class="form-control" value="<?php echo date('Y-m-d'); ?> - Selesai" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan / Nama Data</label>
                        <textarea name="keterangan" class="form-control" rows="3" placeholder="Tuliskan ringkasan atau agenda notulen rapat pengawas..." required></textarea>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan_data" class="btn btn-success">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btnTambah = document.getElementById('btnBukaModalRapatPengawas');
    var modalEl = document.getElementById('tambahData');

    if (btnTambah && modalEl) {
        btnTambah.addEventListener('click', function (e) {
            e.preventDefault();
            if (window.bootstrap && window.bootstrap.Modal) {
                var modalInstance = window.bootstrap.Modal.getOrCreateInstance(modalEl);
                modalInstance.show();
            } else {
                modalEl.classList.add('show');
                modalEl.style.display = 'block';
                modalEl.removeAttribute('aria-hidden');
                document.body.classList.add('modal-open');
            }
        });

        modalEl.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function (btnClose) {
            btnClose.addEventListener('click', function () {
                if (window.bootstrap && window.bootstrap.Modal) {
                    var modalInstance = window.bootstrap.Modal.getInstance(modalEl);
                    if (modalInstance) {
                        modalInstance.hide();
                    }
                } else {
                    modalEl.classList.remove('show');
                    modalEl.style.display = 'none';
                    modalEl.setAttribute('aria-hidden', 'true');
                    document.body.classList.remove('modal-open');
                }
            });
        });
    }
});
</script>

<?php 
if (file_exists('footer.php')) {
    include 'footer.php';
}
?>