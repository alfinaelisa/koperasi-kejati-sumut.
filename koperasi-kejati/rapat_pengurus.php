<?php
include 'koneksi.php';
include 'header.php';

// Proses Simpan Data Baru
if (isset($_POST['simpan'])) {
    $undangan         = mysqli_real_escape_string($koneksi, $_POST['undangan']);
    $acara_rapat      = mysqli_real_escape_string($koneksi, $_POST['acara_rapat']);
    $keputusan_rapat  = mysqli_real_escape_string($koneksi, $_POST['keputusan_rapat']);

    $query = "INSERT INTO rapat_pengurus (undangan, acara_rapat, keputusan_rapat) VALUES ('$undangan', '$acara_rapat', '$keputusan_rapat')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data notulen rapat pengurus berhasil disimpan.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'rapat_pengurus.php';
                });
            });
        </script>";
    }
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM rapat_pengurus WHERE id = $id";
    $result_hapus = mysqli_query($koneksi, $query_hapus);

    if ($result_hapus) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Data notulen rapat berhasil dihapus.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'rapat_pengurus.php';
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
                <i class="bi bi-journal-text me-2 text-success"></i> Notulen Rapat Pengurus
            </h3>
            <p class="text-muted small m-0">Kelola dan input data acara serta keputusan rapat pengurus koperasi di sini.</p>
        </div>
        <button class="btn btn-success btn-sm fw-semibold shadow-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Data Baru
        </button>
    </div>

    <!-- Tabel Data yang Disempurnakan Kerapiannya -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.95rem;">
                <thead class="table-dark text-center align-middle">
                    <tr>
                        <th width="5%" class="py-3">No</th>
                        <th width="26%" class="py-3">Undangan yang Hadir</th>
                        <th width="26%" class="py-3">Acara Rapat</th>
                        <th width="26%" class="py-3">Keputusan Rapat</th>
                        <th width="10%" class="py-3">Tanda Tangan</th>
                        <th width="7%" class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT * FROM rapat_pengurus ORDER BY id DESC";
                    $query_tabel = mysqli_query($koneksi, $sql);

                    if ($query_tabel && mysqli_num_rows($query_tabel) > 0) {
                        while ($row = mysqli_fetch_assoc($query_tabel)) {
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-secondary"><?php echo $no++; ?></td>
                                <td class="p-3" style="white-space: pre-line; line-height: 1.5;"><?php echo htmlspecialchars($row['undangan']); ?></td>
                                <td class="p-3 fw-semibold text-dark" style="white-space: pre-line; line-height: 1.5;"><?php echo htmlspecialchars($row['acara_rapat']); ?></td>
                                <td class="p-3" style="white-space: pre-line; line-height: 1.5;"><?php echo htmlspecialchars($row['keputusan_rapat']); ?></td>
                                <td class="text-center">
                                    <span class="badge bg-light text-muted border px-2 py-1 fst-italic">Paraf</span>
                                </td>
                                <td class="text-center">
                                    <a href="rapat_pengurus.php?hapus=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm border-0 btn-hapus p-1 shadow-sm" title="Hapus Data">
                                        <i class="bi bi-trash fs-6"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                Belum ada data pada menu ini. Silakan klik tombol <b>"+ Tambah Data Baru"</b> untuk mengisi.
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
                    <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-journal-plus me-2"></i> Tambah Notulen Rapat Pengurus Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Undangan yang Hadir</label>
                        <textarea name="undangan" class="form-control" rows="3" placeholder="Tuliskan daftar nama atau pihak yang diundang/hadir..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Acara Rapat</label>
                        <textarea name="acara_rapat" class="form-control" rows="3" placeholder="Tuliskan pokok pembahasan atau agenda acara rapat..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keputusan Rapat</label>
                        <textarea name="keputusan_rapat" class="form-control" rows="3" placeholder="Tuliskan hasil atau keputusan dari rapat pengurus..." required></textarea>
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
                    text: "Data notulen rapat ini akan dihapus permanen!",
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