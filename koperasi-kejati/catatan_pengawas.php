<?php
include 'koneksi.php';
include 'header.php';

// Proses Simpan Data Baru
if (isset($_POST['simpan'])) {
    $tanggal          = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $nama_pengawas    = mysqli_real_escape_string($koneksi, $_POST['nama_pengawas']);
    $catatan          = mysqli_real_escape_string($koneksi, $_POST['catatan']);
    $tanggapan        = mysqli_real_escape_string($koneksi, $_POST['tanggapan']);

    $query = "INSERT INTO catatan_pengawas (tanggal, nama_pengawas, catatan, tanggapan) VALUES ('$tanggal', '$nama_pengawas', '$catatan', '$tanggapan')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Catatan pengawas berhasil disimpan.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'catatan_pengawas.php';
                });
            });
        </script>";
    }
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM catatan_pengawas WHERE id = $id";
    $result_hapus = mysqli_query($koneksi, $query_hapus);

    if ($result_hapus) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Data catatan berhasil dihapus.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'catatan_pengawas.php';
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
                <i class="bi bi-journal-check me-2 text-success"></i> Buku Catatan Pengawas
            </h3>
            <p class="text-muted small m-0">Kelola dan pantau catatan, saran, atau pertanyaan dari pengawas koperasi.</p>
        </div>
        <button class="btn btn-success btn-sm fw-semibold shadow-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Catatan Baru
        </button>
    </div>

    <!-- Tabel Data Sesuai Format Buku Fisik + Tombol Aksi -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-dark text-center">
                    <tr>
                        <th width="5%">No</th>
                        <th width="11%">Tanggal</th>
                        <th width="15%">Nama Pengawas</th>
                        <th width="24%">Catatan / Saran / Pertanyaan</th>
                        <th width="10%">TTD Pengawas</th>
                        <th width="10%">TTD Pengurus</th>
                        <th width="17%">Tanggapan</th>
                        <th width="8%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT * FROM catatan_pengawas ORDER BY id DESC";
                    $query_tabel = mysqli_query($koneksi, $sql);

                    if ($query_tabel && mysqli_num_rows($query_tabel) > 0) {
                        while ($row = mysqli_fetch_assoc($query_tabel)) {
                            ?>
                            <tr>
                                <td class="text-center"><?php echo $no++; ?></td>
                                <td class="text-center"><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama_pengawas']); ?></td>
                                <td style="white-space: pre-line;"><?php echo htmlspecialchars($row['catatan']); ?></td>
                                <td class="text-center text-muted fst-italic"><small class="badge bg-light text-secondary border">Paraf</small></td>
                                <td class="text-center text-muted fst-italic"><small class="badge bg-light text-secondary border">Paraf</small></td>
                                <td style="white-space: pre-line;"><?php echo !empty($row['tanggapan']) ? htmlspecialchars($row['tanggapan']) : '<span class="text-danger small fst-italic">Belum ditanggapi</span>'; ?></td>
                                <td class="text-center">
                                    <a href="catatan_pengawas.php?hapus=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm border-0 btn-hapus" title="Hapus Data">
                                        <i class="bi bi-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                Belum ada data catatan pengawas yang tercatat. Silakan klik tombol <b>"+ Tambah Catatan Baru"</b>.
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
                    <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-journal-plus me-2"></i> Tambah Catatan Pengawas Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Pengawas</label>
                        <input type="text" name="nama_pengawas" class="form-control" placeholder="Masukkan nama lengkap pengawas..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan / Saran / Pertanyaan</label>
                        <textarea name="catatan" class="form-control" rows="3" placeholder="Tuliskan catatan, saran, atau pertanyaan pengawas di sini..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggapan (Pengurus)</label>
                        <textarea name="tanggapan" class="form-control" rows="2" placeholder="Tanggapan atau tindak lanjut dari pengurus (opsional)..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-success btn-sm px-4 fw-semibold">Simpan Data</button>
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
                    text: "Data catatan pengawas ini akan dihapus permanen!",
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