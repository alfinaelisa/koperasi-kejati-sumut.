<?php
include 'koneksi.php';
include 'header.php';

// Proses Simpan Data Baru
if (isset($_POST['simpan'])) {
    $tanggal          = mysqli_real_escape_string($koneksi, $_POST['tanggal']);
    $nama_pejabat     = mysqli_real_escape_string($koneksi, $_POST['nama_pejabat']);
    $jabatan_kantor   = mysqli_real_escape_string($koneksi, $_POST['jabatan_kantor']);
    $isi_anjuran      = mysqli_real_escape_string($koneksi, $_POST['isi_anjuran']);
    $isi_tanggapan    = mysqli_real_escape_string($koneksi, $_POST['isi_tanggapan']);

    $query = "INSERT INTO anjuran_pejabat (tanggal, nama_pejabat, jabatan_kantor, isi_anjuran, isi_tanggapan) VALUES ('$tanggal', '$nama_pejabat', '$jabatan_kantor', '$isi_anjuran', '$isi_tanggapan')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data anjuran pejabat berhasil disimpan.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'anjuran_pejabat.php';
                });
            });
        </script>";
    }
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM anjuran_pejabat WHERE id = $id";
    $result_hapus = mysqli_query($koneksi, $query_hapus);

    if ($result_hapus) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Data anjuran pejabat berhasil dihapus.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'anjuran_pejabat.php';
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
                <i class="bi bi-journal-bookmark-fill me-2 text-success"></i> Anjuran Pejabat Koperasi
            </h3>
            <p class="text-muted small m-0">Kelola dan pantau catatan anjuran dari pejabat serta tanggapan pengurus koperasi.</p>
        </div>
        <button class="btn btn-success btn-sm fw-semibold shadow-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Anjuran Baru
        </button>
    </div>

    <!-- Tabel Data Sesuai Format Buku Fisik -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-dark text-center align-middle">
                    <tr>
                        <th width="4%" class="py-3">No</th>
                        <th width="10%" class="py-3">Tanggal</th>
                        <th width="16%" class="py-3">Nama Pejabat</th>
                        <th width="16%" class="py-3">Jabatan & Kantor</th>
                        <th width="20%" class="py-3">Isi Anjuran</th>
                        <th width="8%" class="py-3">TTD Pejabat</th>
                        <th width="17%" class="py-3">Tanggapan Pengurus</th>
                        <th width="8%" class="py-3">TTD Pengurus</th>
                        <th width="5%" class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT * FROM anjuran_pejabat ORDER BY id DESC";
                    $query_tabel = mysqli_query($koneksi, $sql);

                    if ($query_tabel && mysqli_num_rows($query_tabel) > 0) {
                        while ($row = mysqli_fetch_assoc($query_tabel)) {
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-secondary"><?php echo $no++; ?></td>
                                <td class="text-center"><?php echo date('d-m-Y', strtotime($row['tanggal'])); ?></td>
                                <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama_pejabat']); ?></td>
                                <td><?php echo htmlspecialchars($row['jabatan_kantor']); ?></td>
                                <td style="white-space: pre-line; line-height: 1.4;"><?php echo htmlspecialchars($row['isi_anjuran']); ?></td>
                                <td class="text-center"><span class="badge bg-light text-muted border px-2 py-1 fst-italic">Paraf</span></td>
                                <td style="white-space: pre-line; line-height: 1.4;"><?php echo !empty($row['isi_tanggapan']) ? htmlspecialchars($row['isi_tanggapan']) : '<span class="text-danger small fst-italic">Belum ditanggapi</span>'; ?></td>
                                <td class="text-center"><span class="badge bg-light text-muted border px-2 py-1 fst-italic">Paraf</span></td>
                                <td class="text-center">
                                    <a href="anjuran_pejabat.php?hapus=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm border-0 btn-hapus p-1 shadow-sm" title="Hapus Data">
                                        <i class="bi bi-trash fs-6"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="9" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                Belum ada data anjuran pejabat. Silakan klik tombol <b>"+ Tambah Anjuran Baru"</b> untuk mengisi.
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
                    <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-journal-plus me-2"></i> Tambah Anjuran Pejabat Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Pejabat</label>
                        <input type="text" name="nama_pejabat" class="form-control" placeholder="Masukkan nama lengkap pejabat..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Jabatan dan Kantor</label>
                        <input type="text" name="jabatan_kantor" class="form-control" placeholder="Contoh: Kepala Kejaksaan Tinggi / Asisten..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Isi Anjuran</label>
                        <textarea name="isi_anjuran" class="form-control" rows="3" placeholder="Tuliskan isi anjuran atau arahan dari pejabat..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggapan Pengurus (Opsional)</label>
                        <textarea name="isi_tanggapan" class="form-control" rows="2" placeholder="Tuliskan tanggapan atau tindak lanjut pengurus..."></textarea>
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
                    text: "Data anjuran pejabat ini akan dihapus permanen!",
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