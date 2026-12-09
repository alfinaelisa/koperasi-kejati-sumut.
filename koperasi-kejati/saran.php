<?php
include 'koneksi.php';

// Fitur Unduh Excel (Harus ditaruh sebelum output HTML)
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Buku_Saran_Anggota_" . date('Y-m-d') . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $q_excel = mysqli_query($koneksi, "SELECT * FROM saran_anggota ORDER BY id DESC");
    
    echo '<table border="1">
            <thead>
                <tr style="background-color: #003822; color: white;">
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Nama Anggota</th>
                    <th>Alamat</th>
                    <th>Pekerjaan</th>
                    <th>Saran - Saran</th>
                    <th>Tanggapan Pengurus</th>
                </tr>
            </thead>
            <tbody>';
    $no = 1;
    while ($row = mysqli_fetch_assoc($q_excel)) {
        echo '<tr>
                <td>' . $no++ . '</td>
                <td>' . $row['tanggal'] . '</td>
                <td>' . $row['nama_anggota'] . '</td>
                <td>' . $row['alamat'] . '</td>
                <td>' . $row['pekerjaan'] . '</td>
                <td>' . $row['saran'] . '</td>
                <td>' . $row['tanggapan'] . '</td>
              </tr>';
    }
    echo '</tbody></table>';
    exit;
}

include 'header.php';

// Proses Simpan Data Baru
if (isset($_POST['simpan'])) {
    $tanggal          = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $nama_anggota     = mysqli_real_escape_string($koneksi, $_POST['nama_anggota']);
    $alamat           = mysqli_real_escape_string($koneksi, $_POST['alamat']);
    $pekerjaan        = mysqli_real_escape_string($koneksi, $_POST['pekerjaan']);
    $saran            = mysqli_real_escape_string($koneksi, $_POST['saran']);
    $tanggapan        = mysqli_real_escape_string($koneksi, $_POST['tanggapan']);

    $query = "INSERT INTO saran_anggota (tanggal, nama_anggota, alamat, pekerjaan, saran, tanggapan) 
              VALUES ('$tanggal', '$nama_anggota', '$alamat', '$pekerjaan', '$saran', '$tanggapan')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Saran anggota berhasil disimpan.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'saran.php';
                });
            });
        </script>";
    }
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM saran_anggota WHERE id = $id";
    $result_hapus = mysqli_query($koneksi, $query_hapus);

    if ($result_hapus) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Data saran anggota berhasil dihapus.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'saran.php';
                });
            });
        </script>";
    }
}
?>

<div class="container-fluid px-0">
    <!-- Header Bagian Atas Halaman -->
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h3 class="fw-bold text-dark m-0">
                <i class="bi bi-chat-square-text-fill me-2 text-success"></i> Buku Saran - Saran Anggota
            </h3>
            <p class="text-muted small m-0">Kelola dan pantau saran dari anggota serta tanggapan pengurus koperasi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="saran.php?export=excel" class="btn btn-outline-success btn-sm fw-semibold shadow-sm px-3 py-2">
                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel
            </a>
            <button class="btn btn-success btn-sm fw-semibold shadow-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg me-1"></i> Tambah Saran Baru
            </button>
        </div>
    </div>

    <!-- Tabel Data Sesuai Format Buku Fisik -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.85rem;">
                <thead class="table-dark text-center align-middle">
                    <tr>
                        <th width="4%" class="py-3">No</th>
                        <th width="10%" class="py-3">Tanggal</th>
                        <th width="15%" class="py-3">Nama Anggota</th>
                        <th width="15%" class="py-3">Alamat</th>
                        <th width="12%" class="py-3">Pekerjaan</th>
                        <th width="20%" class="py-3">Saran - Saran</th>
                        <th width="8%" class="py-3">TTD Anggota</th>
                        <th width="8%" class="py-3">TTD Pengurus</th>
                        <th width="13%" class="py-3">Tanggapan</th>
                        <th width="5%" class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT * FROM saran_anggota ORDER BY id DESC";
                    $query_tabel = mysqli_query($koneksi, $sql);

                    if ($query_tabel && mysqli_num_rows($query_tabel) > 0) {
                        while ($row = mysqli_fetch_assoc($query_tabel)) {
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-secondary"><?php echo $no++; ?></td>
                                <td class="text-center"><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama_anggota']); ?></td>
                                <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                <td><?php echo htmlspecialchars($row['pekerjaan']); ?></td>
                                <td style="white-space: pre-line; line-height: 1.4;"><?php echo htmlspecialchars($row['saran']); ?></td>
                                <td class="text-center"><span class="badge bg-light text-muted border px-2 py-1 fst-italic">Paraf</span></td>
                                <td class="text-center"><span class="badge bg-light text-muted border px-2 py-1 fst-italic">Paraf</span></td>
                                <td style="white-space: pre-line; line-height: 1.4;"><?php echo !empty($row['tanggapan']) ? htmlspecialchars($row['tanggapan']) : '<span class="text-danger small fst-italic">Belum ditanggapi</span>'; ?></td>
                                <td class="text-center">
                                    <a href="saran.php?hapus=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm border-0 btn-hapus p-1 shadow-sm" title="Hapus Data">
                                        <i class="bi bi-trash fs-6"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="10" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                Belum ada data saran anggota. Silakan klik tombol <b>"+ Tambah Saran Baru"</b> untuk mengisi.
                              </td></tr>';
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah Data -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-labelledby="modalTambahLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content border-0 shadow">
            <form action="" method="POST">
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-journal-plus me-2"></i> Tambah Saran Anggota Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nama Anggota</label>
                            <input type="text" name="nama_anggota" class="form-control" placeholder="Masukkan nama lengkap anggota..." required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Pekerjaan</label>
                            <input type="text" name="pekerjaan" class="form-control" placeholder="Contoh: Pegawai Kejaksaan" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat</label>
                        <input type="text" name="alamat" class="form-control" placeholder="Masukkan alamat lengkap..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Saran - Saran</label>
                        <textarea name="saran" class="form-control" rows="3" placeholder="Tuliskan saran atau masukan dari anggota..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggapan Pengurus (Opsional)</label>
                        <textarea name="tanggapan" class="form-control" rows="2" placeholder="Tanggapan atau tindak lanjut dari pengurus..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-success btn-sm px-4 fw-semibold">Simpan Saran</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Skrip Konfirmasi Hapus dengan SweetAlert2 -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const tombolHapus = document.querySelectorAll('.btn-hapus');
        tombolHapus.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const urlHapus = this.getAttribute('href');
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data saran anggota ini akan dihapus permanen!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed) {
                        window.location.href = urlHapus;
                    }
                });
            });
        });
    });
</script>

<?php 
if (file_exists('footer.php')) {
    include 'footer.php';
}
?>