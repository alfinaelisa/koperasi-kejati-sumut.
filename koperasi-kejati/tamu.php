<?php
include 'koneksi.php';
include 'header.php';

// Helper untuk memisahkan informasi "Bertemu Dengan" dari kolom keperluan
function parse_tamu_keperluan($raw_keperluan) {
    $bertemu = '-';
    $isi_keperluan = $raw_keperluan ?? '';

    if (preg_match('/^\[Bertemu:\s*(.*?)\]\s*(.*)$/s', $isi_keperluan, $match)) {
        $bertemu = trim($match[1]) !== '' ? trim($match[1]) : '-';
        $isi_keperluan = trim($match[2]);
    }

    return [
        'bertemu_dengan' => $bertemu,
        'keperluan'      => $isi_keperluan
    ];
}

// Proses Simpan Data Baru
if (isset($_POST['simpan'])) {
    $nama_tamu      = mysqli_real_escape_string($koneksi, trim($_POST['nama_tamu'] ?? ''));
    $instansi       = mysqli_real_escape_string($koneksi, trim($_POST['instansi'] ?? ''));
    $bertemu_raw    = trim($_POST['bertemu_dengan'] ?? '');
    $keperluan_raw  = trim($_POST['keperluan'] ?? '');
    $tanggal_input  = date('Y-m-d H:i:s');

    $keperluan_gabungan = $bertemu_raw !== ''
        ? "[Bertemu: " . $bertemu_raw . "] " . $keperluan_raw
        : $keperluan_raw;
    $keperluan_sql = mysqli_real_escape_string($koneksi, $keperluan_gabungan);

    $query = "INSERT INTO buku_tamu (nama_tamu, instansi, keperluan, tanggal) 
              VALUES ('$nama_tamu', '$instansi', '$keperluan_sql', '$tanggal_input')";
    $result = mysqli_query($koneksi, $query);

    if ($result) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: 'Data buku tamu berhasil disimpan.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'tamu.php';
                });
            });
        </script>";
    } else {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Gagal menyimpan data: " . addslashes(mysqli_error($koneksi)) . "'
                });
            });
        </script>";
    }
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM buku_tamu WHERE id = $id";
    $result_hapus = mysqli_query($koneksi, $query_hapus);

    if ($result_hapus) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Data tamu berhasil dihapus.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'tamu.php';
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
                <i class="bi bi-journal-bookmark me-2 text-success"></i> Buku Tamu Koperasi
            </h3>
            <p class="text-muted small m-0">Kelola data kunjungan tamu ke Koperasi Kejati Sumut.</p>
        </div>
        <button type="button" class="btn btn-success btn-sm fw-semibold shadow-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Tamu Baru
        </button>
    </div>

    <!-- Tabel Data Sesuai Format Buku Fisik -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-dark text-center align-middle">
                    <tr>
                        <th width="5%" class="py-3">No</th>
                        <th width="15%" class="py-3">Tanggal / Waktu</th>
                        <th width="18%" class="py-3">Nama Tamu</th>
                        <th width="18%" class="py-3">Instansi / Alamat</th>
                        <th width="15%" class="py-3">Bertemu Dengan</th>
                        <th width="20%" class="py-3">Keperluan / Urusan</th>
                        <th width="10%" class="py-3">Tanda Tangan</th>
                        <th width="5%" class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT * FROM buku_tamu ORDER BY id DESC";
                    $query_tabel = mysqli_query($koneksi, $sql);

                    if ($query_tabel && mysqli_num_rows($query_tabel) > 0) {
                        while ($row = mysqli_fetch_assoc($query_tabel)) {
                            $parsed = parse_tamu_keperluan($row['keperluan'] ?? '');
                            $tgl_raw = $row['tanggal'] ?? '';
                            $tgl_tampil = !empty($tgl_raw) ? date('d-m-Y H:i', strtotime($tgl_raw)) . ' WIB' : '-';
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-secondary"><?php echo $no++; ?></td>
                                <td class="text-center"><?php echo htmlspecialchars($tgl_tampil); ?></td>
                                <td class="fw-semibold text-dark"><?php echo htmlspecialchars($row['nama_tamu'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($row['instansi'] ?? ''); ?></td>
                                <td><?php echo htmlspecialchars($parsed['bertemu_dengan']); ?></td>
                                <td style="white-space: pre-line; line-height: 1.4;"><?php echo htmlspecialchars($parsed['keperluan']); ?></td>
                                <td class="text-center"><span class="badge bg-light text-muted border px-2 py-1 fst-italic">Paraf</span></td>
                                <td class="text-center">
                                    <a href="tamu.php?hapus=<?php echo intval($row['id']); ?>" class="btn btn-outline-danger btn-sm border-0 btn-hapus p-1 shadow-sm" title="Hapus Data">
                                        <i class="bi bi-trash fs-6"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="8" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                Belum ada data buku tamu. Silakan klik tombol <b>"+ Tambah Tamu Baru"</b> untuk mengisi.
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
                    <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-journal-plus me-2"></i> Tambah Data Buku Tamu</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Tamu</label>
                        <input type="text" name="nama_tamu" class="form-control" placeholder="Masukkan nama lengkap tamu..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Instansi / Alamat</label>
                        <input type="text" name="instansi" class="form-control" placeholder="Contoh: PT Telkom / Kejaksaan Tinggi..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Bertemu Dengan</label>
                        <input type="text" name="bertemu_dengan" class="form-control" placeholder="Nama pengurus atau pejabat yang dituju..." required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keperluan / Urusan</label>
                        <textarea name="keperluan" class="form-control" rows="3" placeholder="Tuliskan tujuan atau keperluan kunjungan..." required></textarea>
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
                    text: "Data kunjungan tamu ini akan dihapus permanen!",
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