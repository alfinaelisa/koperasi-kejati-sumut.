<?php
include 'koneksi.php';

// Deteksi nama tabel kejadian yang tersedia ('kejadian' atau 'kejadian_penting')
$tabel_kejadian = 'kejadian';
$cek_t1 = mysqli_query($koneksi, "SHOW TABLES LIKE 'kejadian'");
if (!$cek_t1 || mysqli_num_rows($cek_t1) === 0) {
    $cek_t2 = mysqli_query($koneksi, "SHOW TABLES LIKE 'kejadian_penting'");
    if ($cek_t2 && mysqli_num_rows($cek_t2) > 0) {
        $tabel_kejadian = 'kejadian_penting';
    }
}

// Ambil daftar kolom yang benar-benar ada pada tabel
$kolom_tabel = array();
$q_cols = mysqli_query($koneksi, "SHOW COLUMNS FROM `$tabel_kejadian`");
if ($q_cols) {
    while ($col = mysqli_fetch_assoc($q_cols)) {
        $kolom_tabel[] = $col['Field'];
    }
}

// Helper untuk memisahkan 'Penyelesaian' bila kolom penyelesaian tidak ada di tabel
function pecah_penyelesaian_dan_keterangan($raw_ket, $punya_kolom_penyelesaian, $nilai_penyelesaian_kolom = '') {
    if ($punya_kolom_penyelesaian) {
        return array(
            'penyelesaian' => (string)$nilai_penyelesaian_kolom,
            'keterangan'   => (string)$raw_ket
        );
    }

    $penyelesaian = '-';
    $keterangan = (string)$raw_ket;

    if (preg_match('/^\[Penyelesaian:\s*(.*?)\]\s*(.*)$/s', $keterangan, $m)) {
        $penyelesaian = trim($m[1]) !== '' ? trim($m[1]) : '-';
        $keterangan = trim($m[2]);
    }

    return array(
        'penyelesaian' => $penyelesaian,
        'keterangan'   => $keterangan
    );
}

// Fitur Unduh Excel (Harus ditaruh sebelum output HTML)
if (isset($_GET['export']) && $_GET['export'] == 'excel') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Buku_Catatan_Kejadian_Penting_" . date('Y-m-d') . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $punya_kol_selesai = in_array('penyelesaian', $kolom_tabel);
    $q_excel = mysqli_query($koneksi, "SELECT * FROM `$tabel_kejadian` ORDER BY id DESC");

    echo '<table border="1">
            <thead>
                <tr style="background-color: #003822; color: white;">
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Uraian Kejadian</th>
                    <th>Penyelesaian</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>';
    $no = 1;
    if ($q_excel) {
        while ($row = mysqli_fetch_assoc($q_excel)) {
            $tgl_val    = $row['tanggal'] ?? ($row['tgl_kejadian'] ?? '');
            $uraian_val = $row['uraian_kejadian'] ?? ($row['uraian'] ?? ($row['kejadian'] ?? ''));
            $ket_raw    = $row['keterangan'] ?? ($row['catatan'] ?? '');
            $sel_raw    = $punya_kol_selesai ? ($row['penyelesaian'] ?? '') : '';
            $parsed     = pecah_penyelesaian_dan_keterangan($ket_raw, $punya_kol_selesai, $sel_raw);

            echo '<tr>
                    <td>' . $no++ . '</td>
                    <td>' . htmlspecialchars((string)$tgl_val) . '</td>
                    <td>' . htmlspecialchars((string)$uraian_val) . '</td>
                    <td>' . htmlspecialchars((string)$parsed['penyelesaian']) . '</td>
                    <td>' . htmlspecialchars((string)$parsed['keterangan']) . '</td>
                  </tr>';
        }
    }
    echo '</tbody></table>';
    exit;
}

include 'header.php';

// Proses Simpan Data Baru
if (isset($_POST['simpan'])) {
    $tanggal_raw      = trim($_POST['tanggal'] ?? date('Y-m-d'));
    $uraian_raw       = trim($_POST['uraian_kejadian'] ?? '');
    $penyelesaian_raw = trim($_POST['penyelesaian'] ?? '');
    $keterangan_raw   = trim($_POST['keterangan'] ?? '');

    $punya_kol_selesai = in_array('penyelesaian', $kolom_tabel);

    $kol_tanggal = in_array('tanggal', $kolom_tabel) ? 'tanggal' : (in_array('tgl_kejadian', $kolom_tabel) ? 'tgl_kejadian' : '');
    $kol_uraian  = in_array('uraian_kejadian', $kolom_tabel) ? 'uraian_kejadian' : (in_array('uraian', $kolom_tabel) ? 'uraian' : (in_array('kejadian', $kolom_tabel) ? 'kejadian' : ''));
    $kol_ket     = in_array('keterangan', $kolom_tabel) ? 'keterangan' : (in_array('catatan', $kolom_tabel) ? 'catatan' : '');

    $insert_cols = array();
    $insert_vals = array();

    if ($kol_tanggal !== '') {
        $insert_cols[] = "`$kol_tanggal`";
        $insert_vals[] = "'" . mysqli_real_escape_string($koneksi, $tanggal_raw) . "'";
    }

    if ($kol_uraian !== '') {
        $insert_cols[] = "`$kol_uraian`";
        $insert_vals[] = "'" . mysqli_real_escape_string($koneksi, $uraian_raw) . "'";
    }

    if ($punya_kol_selesai) {
        $insert_cols[] = "`penyelesaian`";
        $insert_vals[] = "'" . mysqli_real_escape_string($koneksi, $penyelesaian_raw) . "'";

        if ($kol_ket !== '') {
            $insert_cols[] = "`$kol_ket`";
            $insert_vals[] = "'" . mysqli_real_escape_string($koneksi, $keterangan_raw) . "'";
        }
    } else {
        $ket_gabungan = "[Penyelesaian: " . $penyelesaian_raw . "]" . ($keterangan_raw !== '' ? " " . $keterangan_raw : '');
        if ($kol_ket !== '') {
            $insert_cols[] = "`$kol_ket`";
            $insert_vals[] = "'" . mysqli_real_escape_string($koneksi, $ket_gabungan) . "'";
        } elseif ($kol_uraian !== '') {
            $idx_uraian = array_search("`$kol_uraian`", $insert_cols);
            if ($idx_uraian !== false) {
                $insert_vals[$idx_uraian] = "'" . mysqli_real_escape_string($koneksi, $uraian_raw . " | Penyelesaian: " . $penyelesaian_raw) . "'";
            }
        }
    }

    if (!empty($insert_cols)) {
        $query = "INSERT INTO `$tabel_kejadian` (" . implode(", ", $insert_cols) . ") VALUES (" . implode(", ", $insert_vals) . ")";
        $result = mysqli_query($koneksi, $query);

        if ($result) {
            echo "<script>
                document.addEventListener('DOMContentLoaded', function() {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: 'Catatan kejadian penting berhasil disimpan.',
                        showConfirmButton: false,
                        timer: 1500
                    }).then(() => {
                        window.location.href = 'kejadian.php';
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
    $query_hapus = "DELETE FROM `$tabel_kejadian` WHERE id = $id";
    $result_hapus = mysqli_query($koneksi, $query_hapus);

    if ($result_hapus) {
        echo "<script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'Terhapus!',
                    text: 'Data kejadian berhasil dihapus.',
                    showConfirmButton: false,
                    timer: 1500
                }).then(() => {
                    window.location.href = 'kejadian.php';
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
                <i class="bi bi-exclamation-triangle-fill me-2 text-success"></i> Catatan Kejadian Penting
            </h3>
            <p class="text-muted small m-0">Kelola dan pantau catatan kejadian penting serta penjelasannya di koperasi.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="kejadian.php?export=excel" class="btn btn-outline-success btn-sm fw-semibold shadow-sm px-3 py-2">
                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel
            </a>
            <button type="button" id="btnBukaModalKejadian" class="btn btn-success btn-sm fw-semibold shadow-sm px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambah">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kejadian Baru
            </button>
        </div>
    </div>

    <!-- Tabel Data Sesuai Format Buku Fisik -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-bordered table-hover align-middle mb-0" style="font-size: 0.9rem;">
                <thead class="table-dark text-center align-middle">
                    <tr>
                        <th width="5%" class="py-3">No</th>
                        <th width="12%" class="py-3">Tanggal</th>
                        <th width="33%" class="py-3">Uraian Kejadian</th>
                        <th width="28%" class="py-3">Penyelesaian</th>
                        <th width="17%" class="py-3">Keterangan</th>
                        <th width="5%" class="py-3">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $punya_kol_selesai = in_array('penyelesaian', $kolom_tabel);
                    $sql = "SELECT * FROM `$tabel_kejadian` ORDER BY id DESC";
                    $query_tabel = mysqli_query($koneksi, $sql);

                    if ($query_tabel && mysqli_num_rows($query_tabel) > 0) {
                        while ($row = mysqli_fetch_assoc($query_tabel)) {
                            $tgl_raw    = $row['tanggal'] ?? ($row['tgl_kejadian'] ?? '');
                            $tgl_tampil = !empty($tgl_raw) ? date('d-m-Y', strtotime($tgl_raw)) : '-';
                            $uraian_val = $row['uraian_kejadian'] ?? ($row['uraian'] ?? ($row['kejadian'] ?? '-'));
                            $ket_raw    = $row['keterangan'] ?? ($row['catatan'] ?? '');
                            $sel_raw    = $punya_kol_selesai ? ($row['penyelesaian'] ?? '') : '';
                            $parsed     = pecah_penyelesaian_dan_keterangan($ket_raw, $punya_kol_selesai, $sel_raw);
                            $ket_tampil = $parsed['keterangan'] !== '' ? $parsed['keterangan'] : '-';
                            ?>
                            <tr>
                                <td class="text-center fw-bold text-secondary"><?php echo $no++; ?></td>
                                <td class="text-center"><?php echo htmlspecialchars((string)$tgl_tampil); ?></td>
                                <td style="white-space: pre-line; line-height: 1.4;" class="fw-semibold text-dark"><?php echo htmlspecialchars((string)$uraian_val); ?></td>
                                <td style="white-space: pre-line; line-height: 1.4;"><?php echo htmlspecialchars((string)$parsed['penyelesaian']); ?></td>
                                <td><?php echo htmlspecialchars((string)$ket_tampil); ?></td>
                                <td class="text-center">
                                    <a href="kejadian.php?hapus=<?php echo intval($row['id']); ?>" class="btn btn-outline-danger btn-sm border-0 btn-hapus p-1 shadow-sm" title="Hapus Data">
                                        <i class="bi bi-trash fs-6"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php
                        }
                    } else {
                        echo '<tr><td colspan="6" class="text-center text-muted py-5">
                                <i class="bi bi-inbox fs-2 d-block mb-2 text-secondary"></i>
                                Belum ada data kejadian penting yang tercatat. Silakan klik tombol <b>"+ Tambah Kejadian Baru"</b>.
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
                    <h5 class="modal-title fw-bold" id="modalTambahLabel"><i class="bi bi-journal-plus me-2"></i> Tambah Kejadian Penting Baru</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Tanggal Kejadian</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Uraian Kejadian</label>
                        <textarea name="uraian_kejadian" class="form-control" rows="3" placeholder="Tuliskan uraian atau kronologi kejadian secara lengkap..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Penyelesaian / Tindak Lanjut</label>
                        <textarea name="penyelesaian" class="form-control" rows="3" placeholder="Tuliskan cara penyelesaian atau solusi dari kejadian tersebut..." required></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Keterangan (Opsional)</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Catatan tambahan...">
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

<!-- Skrip Konfirmasi Hapus dengan SweetAlert2 & Fallback Modal -->
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const btnTambah = document.getElementById('btnBukaModalKejadian');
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
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: "Data kejadian penting ini akan dihapus permanen!",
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