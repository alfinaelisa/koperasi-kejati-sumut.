<?php
include 'koneksi.php';
include 'header.php';

// Proses Simpan Data Baru
if (isset($_POST['simpan'])) {
    $nama_lengkap      = mysqli_real_escape_string($koneksi, $_POST['nama_lengkap']);
    $umur              = intval($_POST['umur']);
    $jenis_kelamin     = mysqli_real_escape_string($koneksi, $_POST['jenis_kelamin']);
    $mata_pencaharian  = mysqli_real_escape_string($koneksi, $_POST['mata_pencaharian']);
    $tempat_tinggal    = mysqli_real_escape_string($koneksi, $_POST['tempat_tinggal']);
    $no_anggota        = mysqli_real_escape_string($koneksi, $_POST['no_anggota']);
    $pekerjaan_lain    = mysqli_real_escape_string($koneksi, $_POST['pekerjaan_lain']);
    $tgl_diangkat      = mysqli_real_escape_string($koneksi, $_POST['tgl_diangkat']);
    $tgl_berhenti      = !empty($_POST['tgl_berhenti']) ? "'" . mysqli_real_escape_string($koneksi, $_POST['tgl_berhenti']) . "'" : "NULL";
    $sebab_berhenti    = mysqli_real_escape_string($koneksi, $_POST['sebab_berhenti']);

    $query = "INSERT INTO pengurus (nama_lengkap, umur, jenis_kelamin, mata_pencaharian, tempat_tinggal, no_anggota, pekerjaan_lain, tgl_diangkat, tgl_berhenti, sebab_berhenti) 
              VALUES ('$nama_lengkap', '$umur', '$jenis_kelamin', '$mata_pencaharian', '$tempat_tinggal', '$no_anggota', '$pekerjaan_lain', '$tgl_diangkat', $tgl_berhenti, '$sebab_berhenti')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data pengurus koperasi berhasil disimpan.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'pengurus.php';
                });
            });
        </script>";
    }
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM pengurus WHERE id = $id";
    $result_hapus = mysqli_query($koneksi, $query_hapus);

    if ($result_hapus) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Data pengurus berhasil dihapus.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'pengurus.php';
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
                <i class="bi bi-people-fill me-2 text-success"></i> Daftar Pengurus Koperasi
            </h3>
            <p class="text-muted small m-0">Kelola data kepengurusan Koperasi Kejati Sumut sesuai buku resmi.</p>
        </div>
        <button class="btn btn-success btn-sm fw-semibold shadow-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Pengurus Baru
        </button>
    </div>

    <!-- Tabel Data Sesuai Format Buku Fisik -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0 text-nowrap" style="font-size: 0.8rem;">
                <thead class="table-dark text-center align-middle">
                    <tr>
                        <th rowspan="2" class="py-3">No</th>
                        <th rowspan="2" class="py-3">Nama Lengkap</th>
                        <th colspan="2" class="py-2">Umur & Jk</th>
                        <th rowspan="2" class="py-3">Mata Pencaharian</th>
                        <th rowspan="2" class="py-3">Tempat Tinggal</th>
                        <th rowspan="2" class="py-3">No. Anggota</th>
                        <th rowspan="2" class="py-3">Pekerjaan Lain</th>
                        <th rowspan="2" class="py-3">Tanggal Diangkat</th>
                        <th rowspan="2" class="py-3">Cap Jari</th>
                        <th rowspan="2" class="py-3">TTD Pengurus</th>
                        <th rowspan="2" class="py-3">Tgl Berhenti</th>
                        <th rowspan="2" class="py-3">Sebab Berhenti</th>
                        <th rowspan="2" class="py-3">TTD Ketua & Tgl</th>
                        <th rowspan="2" class="py-3">Aksi</th>
                    </tr>
                    <tr>
                        <th>Umur</th>
                        <th>L/P</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT * FROM pengurus ORDER BY id DESC";
                    $query_tabel = mysqli_query($koneksi, $sql);

                    if ($query_tabel && mysqli_num_rows($query_tabel) > 0) {
                        while ($row = mysqli_fetch_assoc($query_tabel)) {
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-secondary"><?php echo $no++; ?></td>
                                <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama_lengkap']); ?></td>
                                <td class="text-center"><?php echo $row['umur']; ?> Thn</td>
                                <td class="text-center"><?php echo htmlspecialchars($row['jenis_kelamin']); ?></td>
                                <td><?php echo htmlspecialchars($row['mata_pencaharian']); ?></td>
                                <td><?php echo htmlspecialchars($row['tempat_tinggal']); ?></td>
                                <td class="text-center"><?php echo htmlspecialchars($row['no_anggota']); ?></td>
                                <td><?php echo !empty($row['pekerjaan_lain']) ? htmlspecialchars($row['pekerjaan_lain']) : '-'; ?></td>
                                <td class="text-center"><?php echo date('d-m-Y', strtotime($row['tgl_diangkat'])); ?></td>
                                <td class="text-center"><span class="badge bg-light text-muted border px-2 py-1 fst-italic">Cap Jari</span></td>
                                <td class="text-center"><span class="badge bg-light text-muted border px-2 py-1 fst-italic">Paraf</span></td>
                                <td class="text-center"><?php echo !empty($row['tgl_berhenti']) ? date('d-m-Y', strtotime($row['tgl_berhenti'])) : '<span class="text-success fst-italic">Aktif</span>'; ?></td>
                                <td><?php echo !empty($row['sebab_berhenti']) ? htmlspecialchars($row['sebab_berhenti']) : '-'; ?></td>
                                <td class="text-center"><span class="badge bg-light text-muted border px-2 py-1 fst-italic">TTD Ketua</span></td>
                                <td class="text-center">
                                    <a href="pengurus.php?hapus=<?php echo $row['id']; ?>" class="btn btn-outline-danger btn-sm border-0 btn-hapus p-1 shadow-sm" title="Hapus Data">
                                        <i class="bi bi-trash fs-6"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="15" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                Belum ada data pengurus. Silakan klik tombol <b>"+ Tambah Pengurus Baru"</b> untuk mengisi.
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
                    <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-person-plus-fill me-2"></i> Tambah Data Pengurus Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="nama_lengkap" class="form-control" placeholder="Masukkan nama lengkap pengurus..." required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Umur (Tahun)</label>
                            <input type="number" name="umur" class="form-control" placeholder="Contoh: 40" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Jenis Kelamin</label>
                            <select name="jenis_kelamin" class="form-select" required>
                                <option value="" disabled selected>Pilih Jenis Kelamin</option>
                                <option value="L">Laki-laki (L)</option>
                                <option value="P">Perempuan (P)</option>
                            </select>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Mata Pencaharian</label>
                            <input type="text" name="mata_pencaharian" class="form-control" placeholder="Contoh: Pegawai Kejaksaan" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Nomor Anggota Koperasi</label>
                            <input type="text" name="no_anggota" class="form-control" placeholder="Contoh: KSP-001" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tempat Tinggal / Alamat</label>
                        <input type="text" name="tempat_tinggal" class="form-control" placeholder="Masukkan alamat lengkap..." required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Pekerjaan Lain (Opsional)</label>
                            <input type="text" name="pekerjaan_lain" class="form-control" placeholder="Pekerjaan sampingan jika ada...">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Diangkat Rapat</label>
                            <input type="date" name="tgl_diangkat" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Tanggal Berhenti (Opsional)</label>
                            <input type="date" name="tgl_berhenti" class="form-control">
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label fw-semibold">Sebab Berhenti (Opsional)</label>
                            <input type="text" name="sebab_berhenti" class="form-control" placeholder="Diisi jika sudah berhenti...">
                        </div>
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
                    text: "Data pengurus koperasi ini akan dihapus permanen!",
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