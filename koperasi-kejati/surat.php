<?php
include 'koneksi.php';

// Ambil daftar kolom yang tersedia pada tabel surat_keluar
$kolom_surat = array();
$q_cols = mysqli_query($koneksi, "SHOW COLUMNS FROM surat_keluar");
if ($q_cols) {
    while ($col = mysqli_fetch_assoc($q_cols)) {
        $kolom_surat[] = $col['Field'];
    }
}

$kol_tgl      = in_array('tanggal', $kolom_surat) ? 'tanggal' : (in_array('tgl_surat', $kolom_surat) ? 'tgl_surat' : '');
$kol_isi      = in_array('isi_ringkas', $kolom_surat) ? 'isi_ringkas' : (in_array('perihal', $kolom_surat) ? 'perihal' : '');
$kol_alamat   = in_array('alamat_tanggal', $kolom_surat) ? 'alamat_tanggal' : (in_array('tujuan', $kolom_surat) ? 'tujuan' : '');
$kol_agenda   = in_array('hubungan_agenda', $kolom_surat) ? 'hubungan_agenda' : (in_array('no_agenda', $kolom_surat) ? 'no_agenda' : '');
$kol_ket      = in_array('keterangan', $kolom_surat) ? 'keterangan' : (in_array('catatan', $kolom_surat) ? 'catatan' : '');

// Filter Tanggal
$tgl_mulai   = isset($_GET['tgl_mulai']) ? mysqli_real_escape_string($koneksi, trim($_GET['tgl_mulai'])) : '';
$tgl_selesai = isset($_GET['tgl_selesai']) ? mysqli_real_escape_string($koneksi, trim($_GET['tgl_selesai'])) : '';
$where = "";
if (!empty($tgl_mulai) && !empty($tgl_selesai) && $kol_tgl !== '') {
    $where = "WHERE `$kol_tgl` BETWEEN '$tgl_mulai' AND '$tgl_selesai'";
}

// Fitur Unduh Excel (Harus ditaruh sebelum output HTML)
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Arsip_Surat_Keluar_" . date('Y-m-d') . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $q_excel = mysqli_query($koneksi, "SELECT * FROM surat_keluar $where ORDER BY id DESC");

    echo '<table border="1">
            <thead>
                <tr style="background-color: #003822; color: white;">
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Isi Ringkas</th>
                    <th>Alamat dan Tanggal Surat</th>
                    <th>Hubungan No. Agenda Berikut</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>';
    $no = 1;
    if ($q_excel) {
        while ($row = mysqli_fetch_assoc($q_excel)) {
            $v_tgl    = $kol_tgl !== '' ? ($row[$kol_tgl] ?? '') : ($row['tanggal'] ?? '');
            $v_isi    = $kol_isi !== '' ? ($row[$kol_isi] ?? '') : ($row['isi_ringkas'] ?? '');
            $v_alamat = $kol_alamat !== '' ? ($row[$kol_alamat] ?? '') : ($row['alamat_tanggal'] ?? '');
            $v_agenda = $kol_agenda !== '' ? ($row[$kol_agenda] ?? '') : ($row['hubungan_agenda'] ?? '');
            $v_ket    = $kol_ket !== '' ? ($row[$kol_ket] ?? '') : ($row['keterangan'] ?? '');

            echo '<tr>
                    <td>' . $no++ . '</td>
                    <td>' . htmlspecialchars((string)$v_tgl) . '</td>
                    <td>' . htmlspecialchars((string)$v_isi) . '</td>
                    <td>' . htmlspecialchars((string)$v_alamat) . '</td>
                    <td>' . htmlspecialchars((string)$v_agenda) . '</td>
                    <td>' . htmlspecialchars((string)$v_ket) . '</td>
                  </tr>';
        }
    }
    echo '</tbody></table>';
    exit;
}

include 'header.php';

// Proses Simpan Data Baru
if (isset($_POST['simpan'])) {
    $tanggal_in    = mysqli_real_escape_string($koneksi, trim($_POST['tanggal'] ?? date('Y-m-d')));
    $isi_in        = mysqli_real_escape_string($koneksi, trim($_POST['isi_ringkas'] ?? ''));
    $alamat_in     = mysqli_real_escape_string($koneksi, trim($_POST['alamat_tanggal'] ?? ''));
    $agenda_in     = mysqli_real_escape_string($koneksi, trim($_POST['hubungan_agenda'] ?? ''));
    $keterangan_in = mysqli_real_escape_string($koneksi, trim($_POST['keterangan'] ?? ''));

    $insert_cols = array();
    $insert_vals = array();

    if ($kol_tgl !== '') {
        $insert_cols[] = "`$kol_tgl`";
        $insert_vals[] = "'$tanggal_in'";
    }
    if ($kol_isi !== '') {
        $insert_cols[] = "`$kol_isi`";
        $insert_vals[] = "'$isi_in'";
    }
    if ($kol_alamat !== '') {
        $insert_cols[] = "`$kol_alamat`";
        $insert_vals[] = "'$alamat_in'";
    }
    if ($kol_agenda !== '') {
        $insert_cols[] = "`$kol_agenda`";
        $insert_vals[] = "'$agenda_in'";
    }
    if ($kol_ket !== '') {
        $insert_cols[] = "`$kol_ket`";
        $insert_vals[] = "'$keterangan_in'";
    }

    if (!empty($insert_cols)) {
        $query = "INSERT INTO surat_keluar (" . implode(", ", $insert_cols) . ") VALUES (" . implode(", ", $insert_vals) . ")";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Arsip surat keluar berhasil disimpan.',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = 'surat.php';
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
}

// Proses Hapus Data
if (isset($_GET['hapus'])) {
    $id = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM surat_keluar WHERE id = $id";
    $result_hapus = mysqli_query($koneksi, $query_hapus);

    if ($result_hapus) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Arsip surat berhasil dihapus.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'surat.php';
                });
            });
        </script>";
    } else {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal!',
                    text: 'Gagal menghapus data: " . addslashes(mysqli_error($koneksi)) . "'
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
                <i class="bi bi-envelope-paper-fill me-2 text-success"></i> Arsip Surat - Surat Keluar
            </h3>
            <p class="text-muted small m-0">Kelola dan filter arsip surat keluar berdasarkan rentang tanggal.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="surat.php?export=excel&tgl_mulai=<?php echo urlencode($tgl_mulai); ?>&tgl_selesai=<?php echo urlencode($tgl_selesai); ?>" class="btn btn-outline-success btn-sm fw-semibold shadow-sm px-3 py-2">
                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel
            </a>
            <button type="button" id="btnBukaModalSurat" class="btn btn-success btn-sm fw-semibold shadow-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg me-1"></i> Tambah Surat Baru
            </button>
        </div>
    </div>

    <!-- Filter Rentang Tanggal -->
    <div class="card border-0 shadow-sm p-3 bg-white rounded-3 mb-4">
        <form method="GET" action="" class="row g-3 align-items-end">
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Dari Tanggal</label>
                <input type="date" name="tgl_mulai" class="form-control form-control-sm" value="<?php echo htmlspecialchars($tgl_mulai); ?>" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-semibold small">Sampai Tanggal</label>
                <input type="date" name="tgl_selesai" class="form-control form-control-sm" value="<?php echo htmlspecialchars($tgl_selesai); ?>" required>
            </div>
            <div class="col-md-4 d-flex gap-2">
                <button type="submit" class="btn btn-success btn-sm fw-semibold w-100"><i class="bi bi-filter me-1"></i> Filter Data</button>
                <a href="surat.php" class="btn btn-outline-secondary btn-sm" title="Reset Filter"><i class="bi bi-arrow-clockwise"></i></a>
            </div>
        </form>
    </div>

    <!-- Tabel Data Sesuai Format Buku Fisik -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-dark text-center align-middle">
                    <tr>
                        <th width="5%" class="py-3">No</th>
                        <th width="12%" class="py-3">Tanggal</th>
                        <th width="28%" class="py-3">Isi Ringkas</th>
                        <th width="20%" class="py-3">Alamat dan Tanggal Surat</th>
                        <th width="15%" class="py-3">Hubungan No. Agenda</th>
                        <th width="15%" class="py-3">Keterangan</th>
                        <th width="8%" class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $sql = "SELECT * FROM surat_keluar $where ORDER BY id DESC";
                    $query_tabel = mysqli_query($koneksi, $sql);

                    if ($query_tabel && mysqli_num_rows($query_tabel) > 0) {
                        while ($row = mysqli_fetch_assoc($query_tabel)) {
                            $id_row   = intval($row['id']);
                            $v_tgl    = $kol_tgl !== '' ? ($row[$kol_tgl] ?? '') : ($row['tanggal'] ?? '');
                            $v_isi    = $kol_isi !== '' ? ($row[$kol_isi] ?? '') : ($row['isi_ringkas'] ?? '');
                            $v_alamat = $kol_alamat !== '' ? ($row[$kol_alamat] ?? '') : ($row['alamat_tanggal'] ?? '');
                            $v_agenda = $kol_agenda !== '' ? ($row[$kol_agenda] ?? '') : ($row['hubungan_agenda'] ?? '');
                            $v_ket    = $kol_ket !== '' ? ($row[$kol_ket] ?? '') : ($row['keterangan'] ?? '');

                            $tgl_tampil = !empty($v_tgl) ? date('d-m-Y', strtotime((string)$v_tgl)) : '-';
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-secondary"><?php echo $no++; ?></td>
                                <td class="text-center"><?php echo htmlspecialchars($tgl_tampil); ?></td>
                                <td style="white-space: pre-line; line-height: 1.4;"><?php echo htmlspecialchars((string)$v_isi); ?></td>
                                <td><?php echo htmlspecialchars((string)$v_alamat); ?></td>
                                <td class="text-center"><?php echo htmlspecialchars((string)$v_agenda); ?></td>
                                <td><?php echo trim((string)$v_ket) !== '' ? htmlspecialchars((string)$v_ket) : '-'; ?></td>
                                <td class="text-center">
                                    <a href="surat.php?hapus=<?php echo $id_row; ?>" class="btn btn-outline-danger btn-sm border-0 btn-hapus p-1 shadow-sm" title="Hapus Data">
                                        <i class="bi bi-trash fs-6"></i> Hapus
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="7" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                Tidak ada data arsip surat pada rentang tanggal tersebut. Silakan klik tombol <b>"+ Tambah Surat Baru"</b>.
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
                    <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-envelope-plus-fill me-2"></i> Tambah Arsip Surat Keluar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Surat</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Isi Ringkas / Perihal</label>
                        <textarea name="isi_ringkas" class="form-control" rows="3" placeholder="Tuliskan ringkasan isi surat..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Alamat dan Tanggal Surat</label>
                        <input type="text" name="alamat_tanggal" class="form-control" placeholder="Contoh: PT Sejahtera, Medan / 12-11-2026" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Hubungan dengan Nomor Agenda Berikut</label>
                        <input type="text" name="hubungan_agenda" class="form-control" placeholder="Nomor agenda terkait (jika ada)...">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <textarea name="keterangan" class="form-control" rows="2" placeholder="Catatan tambahan (opsional)..."></textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" name="simpan" class="btn btn-success btn-sm px-4 fw-semibold">Simpan Surat</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Skrip Konfirmasi Hapus dengan SweetAlert2 & Fallback Modal -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnTambah = document.getElementById('btnBukaModalSurat');
        const modalEl = document.getElementById('modalTambah');
        if (btnTambah && modalEl) {
            btnTambah.addEventListener('click', function(e) {
                e.preventDefault();
                if (window.bootstrap && window.bootstrap.Modal) {
                    window.bootstrap.Modal.getOrCreateInstance(modalEl).show();
                } else {
                    modalEl.classList.add('show');
                    modalEl.style.display = 'block';
                    modalEl.removeAttribute('aria-hidden');
                    document.body.classList.add('modal-open');
                }
            });
            modalEl.querySelectorAll('[data-bs-dismiss="modal"]').forEach(function(btnClose) {
                btnClose.addEventListener('click', function() {
                    if (window.bootstrap && window.bootstrap.Modal) {
                        const inst = window.bootstrap.Modal.getInstance(modalEl);
                        if (inst) inst.hide();
                    } else {
                        modalEl.classList.remove('show');
                        modalEl.style.display = 'none';
                        modalEl.setAttribute('aria-hidden', 'true');
                        document.body.classList.remove('modal-open');
                    }
                });
            });
        }

        const tombolHapus = document.querySelectorAll('.btn-hapus');
        tombolHapus.forEach(btn => {
            btn.addEventListener('click', function(e) {
                e.preventDefault();
                const urlHapus = this.getAttribute('href');
                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        title: 'Apakah Anda yakin?',
                        text: "Data arsip surat ini akan dihapus permanen!",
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
                } else if (confirm('Apakah Anda yakin ingin menghapus data arsip surat ini?')) {
                    window.location.href = urlHapus;
                }
            });
        });
    });
</script>

<?php 
if (file_exists('footer.php')) {
    include 'footer.php';
}
?>