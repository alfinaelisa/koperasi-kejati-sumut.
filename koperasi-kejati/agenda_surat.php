<?php
if (!isset($koneksi) && file_exists('koneksi.php')) {
    include 'koneksi.php';
}

// Fitur Unduh Excel Buku Agenda Surat Masuk (Harus sebelum output HTML)
if (isset($_GET['export']) && $_GET['export'] === 'excel_masuk') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Buku_Agenda_Surat_Masuk_" . date('Y-m-d') . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $q_excel_masuk = mysqli_query($koneksi, "SELECT * FROM buku_agenda_masuk ORDER BY id DESC");

    echo '<table border="1">
            <thead>
                <tr style="background-color: #003822; color: white;">
                    <th>No Urut</th>
                    <th>Tanggal Masuk Surat</th>
                    <th>Tanggal, Nomor, Perihal Surat yang Diterima</th>
                    <th>Asal Surat</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>';
    if ($q_excel_masuk && mysqli_num_rows($q_excel_masuk) > 0) {
        while ($row = mysqli_fetch_assoc($q_excel_masuk)) {
            echo '<tr>
                    <td>' . htmlspecialchars((string)($row['no_urut'] ?? '')) . '</td>
                    <td>' . htmlspecialchars((string)($row['tanggal_masuk'] ?? '')) . '</td>
                    <td>' . htmlspecialchars((string)($row['info_surat'] ?? '')) . '</td>
                    <td>' . htmlspecialchars((string)($row['asal_surat'] ?? '')) . '</td>
                    <td>' . htmlspecialchars((string)($row['keterangan'] ?? '')) . '</td>
                  </tr>';
        }
    } else {
        echo '<tr><td colspan="5">Belum ada data surat masuk.</td></tr>';
    }
    echo '</tbody></table>';
    exit;
}

// Fitur Unduh Excel Buku Ekspedisi Surat (Harus sebelum output HTML)
if (isset($_GET['export']) && $_GET['export'] === 'excel_ekspedisi') {
    header("Content-Type: application/vnd.ms-excel");
    header("Content-Disposition: attachment; filename=Buku_Ekspedisi_Surat_" . date('Y-m-d') . ".xls");
    header("Pragma: no-cache");
    header("Expires: 0");

    $q_excel_eks = mysqli_query($koneksi, "SELECT * FROM buku_ekspedisi ORDER BY id DESC");

    echo '<table border="1">
            <thead>
                <tr style="background-color: #003822; color: white;">
                    <th>No Urut</th>
                    <th>Nomor dan Tanggal Surat</th>
                    <th>Ditujukan Kepada</th>
                    <th>Perihal</th>
                    <th>Keterangan</th>
                </tr>
            </thead>
            <tbody>';
    if ($q_excel_eks && mysqli_num_rows($q_excel_eks) > 0) {
        while ($row = mysqli_fetch_assoc($q_excel_eks)) {
            echo '<tr>
                    <td>' . htmlspecialchars((string)($row['no_urut'] ?? '')) . '</td>
                    <td>' . htmlspecialchars((string)($row['nomor_tanggal_surat'] ?? '')) . '</td>
                    <td>' . htmlspecialchars((string)($row['ditujukan_kepada'] ?? '')) . '</td>
                    <td>' . htmlspecialchars((string)($row['perihal'] ?? '')) . '</td>
                    <td>' . htmlspecialchars((string)($row['keterangan'] ?? '')) . '</td>
                  </tr>';
        }
    } else {
        echo '<tr><td colspan="5">Belum ada data ekspedisi.</td></tr>';
    }
    echo '</tbody></table>';
    exit;
}

// Proses Hapus Data Surat Masuk
if (isset($_GET['hapus_masuk'])) {
    $id_masuk = intval($_GET['hapus_masuk']);
    $q_del_masuk = mysqli_query($koneksi, "DELETE FROM buku_agenda_masuk WHERE id = $id_masuk");
    if ($q_del_masuk) {
        echo "<script>alert('Data Surat Masuk berhasil dihapus!'); window.location='agenda_surat.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data surat masuk: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

// Proses Hapus Data Ekspedisi
if (isset($_GET['hapus_ekspedisi'])) {
    $id_eks = intval($_GET['hapus_ekspedisi']);
    $q_del_eks = mysqli_query($koneksi, "DELETE FROM buku_ekspedisi WHERE id = $id_eks");
    if ($q_del_eks) {
        echo "<script>alert('Data Ekspedisi berhasil dihapus!'); window.location='agenda_surat.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data ekspedisi: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

include 'header.php';

if (!isset($koneksi) && file_exists('koneksi.php')) {
    include 'koneksi.php';
}

// Proses Tambah Surat Masuk
if (isset($_POST['tambah_masuk'])) {
    $no_urut    = mysqli_real_escape_string($koneksi, trim($_POST['no_urut'] ?? ''));
    $tgl_masuk  = mysqli_real_escape_string($koneksi, trim($_POST['tanggal_masuk'] ?? ''));
    $info_surat = mysqli_real_escape_string($koneksi, trim($_POST['info_surat'] ?? ''));
    $asal_surat = mysqli_real_escape_string($koneksi, trim($_POST['asal_surat'] ?? ''));
    $keterangan = mysqli_real_escape_string($koneksi, trim($_POST['keterangan'] ?? ''));

    $q_add_masuk = mysqli_query($koneksi, "INSERT INTO buku_agenda_masuk (no_urut, tanggal_masuk, info_surat, asal_surat, keterangan) VALUES ('$no_urut', '$tgl_masuk', '$info_surat', '$asal_surat', '$keterangan')");
    if ($q_add_masuk) {
        echo "<script>alert('Data Surat Masuk berhasil ditambahkan!'); window.location='agenda_surat.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambah data surat masuk: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

// Proses Tambah Ekspedisi
if (isset($_POST['tambah_ekspedisi'])) {
    $no_urut       = mysqli_real_escape_string($koneksi, trim($_POST['no_urut_eks'] ?? ''));
    $no_tgl_surat  = mysqli_real_escape_string($koneksi, trim($_POST['nomor_tanggal_surat'] ?? ''));
    $ditujukan     = mysqli_real_escape_string($koneksi, trim($_POST['ditujukan_kepada'] ?? ''));
    $perihal       = mysqli_real_escape_string($koneksi, trim($_POST['perihal'] ?? ''));
    $keterangan    = mysqli_real_escape_string($koneksi, trim($_POST['keterangan_eks'] ?? ''));

    $q_add_eks = mysqli_query($koneksi, "INSERT INTO buku_ekspedisi (no_urut, nomor_tanggal_surat, ditujukan_kepada, perihal, keterangan) VALUES ('$no_urut', '$no_tgl_surat', '$ditujukan', '$perihal', '$keterangan')");
    if ($q_add_eks) {
        echo "<script>alert('Data Ekspedisi berhasil ditambahkan!'); window.location='agenda_surat.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambah data ekspedisi: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}
?>

<style>
.popup-agenda-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.55);
    z-index: 99999;
    overflow-y: auto;
    padding: 30px 15px;
}
.popup-agenda-overlay.aktif {
    display: block;
}
.popup-agenda-box {
    max-width: 560px;
    margin: 20px auto;
    background: #fff;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.35);
}
</style>

<div class="container-fluid px-4 py-3">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
        <div>
            <h3 class="fw-bold m-0" style="color: var(--green-dark);">Agenda & Ekspedisi Surat</h3>
            <p class="text-muted m-0">Kelola Buku Agenda Surat Masuk dan Buku Ekspedisi Surat Koperasi Kejati Sumut</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <a href="agenda_surat.php?export=excel_masuk" class="btn btn-outline-success btn-sm fw-semibold">
                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel Masuk
            </a>
            <a href="agenda_surat.php?export=excel_ekspedisi" class="btn btn-outline-warning btn-sm fw-semibold text-dark">
                <i class="bi bi-file-earmark-excel me-1"></i> Unduh Excel Ekspedisi
            </a>
            <button type="button" class="btn btn-success btn-sm" onclick="bukaPopupAgenda('popupMasuk')">
                <i class="bi bi-plus-circle me-1"></i> Tambah Surat Masuk
            </button>
            <button type="button" class="btn btn-warning btn-sm" onclick="bukaPopupAgenda('popupEkspedisi')">
                <i class="bi bi-plus-circle me-1"></i> Tambah Ekspedisi
            </button>
        </div>
    </div>

    <!-- TABEL 1: AGENDA SURAT MASUK -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="fw-bold m-0" style="color: var(--green-dark);"><i class="bi bi-journal-text me-2"></i> Buku Agenda Surat Masuk</h5>
            <a href="agenda_surat.php?export=excel_masuk" class="btn btn-outline-success btn-sm">
                <i class="bi bi-download me-1"></i> Export Excel Masuk
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">NO URUT</th>
                            <th width="15%">TANGGAL MASUK SURAT</th>
                            <th width="30%">TANGGAL, NOMOR, PERIHAL SURAT YANG DITERIMA</th>
                            <th width="20%">ASAL SURAT</th>
                            <th width="18%">KETERANGAN</th>
                            <th class="text-center" width="12%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query = mysqli_query($koneksi, "SELECT * FROM buku_agenda_masuk ORDER BY id DESC");
                        if ($query && mysqli_num_rows($query) > 0) {
                            while ($row = mysqli_fetch_assoc($query)) {
                                $id_row      = intval($row['id']);
                                $no_tampil   = htmlspecialchars((string)($row['no_urut'] ?? '-'));
                                $tgl_tampil  = htmlspecialchars((string)($row['tanggal_masuk'] ?? '-'));
                                $info_tampil = htmlspecialchars((string)($row['info_surat'] ?? '-'));
                                $asal_tampil = htmlspecialchars((string)($row['asal_surat'] ?? '-'));
                                $ket_tampil  = htmlspecialchars((string)($row['keterangan'] ?? '-'));

                                echo "<tr>
                                    <td class='text-center'>{$no_tampil}</td>
                                    <td>{$tgl_tampil}</td>
                                    <td>{$info_tampil}</td>
                                    <td>{$asal_tampil}</td>
                                    <td>{$ket_tampil}</td>
                                    <td class='text-center'>
                                        <a href='agenda_surat.php?hapus_masuk={$id_row}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus data surat masuk no. {$no_tampil}?');\">
                                            <i class='bi bi-trash'></i> Hapus
                                        </a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada data surat masuk.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TABEL 2: BUKU EKSPEDISI SURAT -->
    <div class="card shadow-sm">
        <div class="card-header bg-white py-3 d-flex justify-content-between align-items-center flex-wrap gap-2">
            <h5 class="fw-bold m-0" style="color: var(--green-dark);"><i class="bi bi-send-check me-2"></i> Buku Ekspedisi Surat</h5>
            <a href="agenda_surat.php?export=excel_ekspedisi" class="btn btn-outline-warning btn-sm text-dark">
                <i class="bi bi-download me-1"></i> Export Excel Ekspedisi
            </a>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-striped align-middle">
                    <thead>
                        <tr>
                            <th class="text-center" width="5%">NO URUT</th>
                            <th width="20%">NOMOR DAN TANGGAL SURAT</th>
                            <th width="23%">DITUJUKAN KEPADA</th>
                            <th width="25%">PERIHAL</th>
                            <th width="15%">KETERANGAN</th>
                            <th class="text-center" width="12%">AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $query_eks = mysqli_query($koneksi, "SELECT * FROM buku_ekspedisi ORDER BY id DESC");
                        if ($query_eks && mysqli_num_rows($query_eks) > 0) {
                            while ($row = mysqli_fetch_assoc($query_eks)) {
                                $id_eks_row  = intval($row['id']);
                                $no_eks      = htmlspecialchars((string)($row['no_urut'] ?? '-'));
                                $no_tgl_eks  = htmlspecialchars((string)($row['nomor_tanggal_surat'] ?? '-'));
                                $tujuan_eks  = htmlspecialchars((string)($row['ditujukan_kepada'] ?? '-'));
                                $perihal_eks = htmlspecialchars((string)($row['perihal'] ?? '-'));
                                $ket_eks     = htmlspecialchars((string)($row['keterangan'] ?? '-'));

                                echo "<tr>
                                    <td class='text-center'>{$no_eks}</td>
                                    <td>{$no_tgl_eks}</td>
                                    <td>{$tujuan_eks}</td>
                                    <td>{$perihal_eks}</td>
                                    <td>{$ket_eks}</td>
                                    <td class='text-center'>
                                        <a href='agenda_surat.php?hapus_ekspedisi={$id_eks_row}' class='btn btn-danger btn-sm' onclick=\"return confirm('Yakin ingin menghapus data ekspedisi no. {$no_eks}?');\">
                                            <i class='bi bi-trash'></i> Hapus
                                        </a>
                                    </td>
                                </tr>";
                            }
                        } else {
                            echo "<tr><td colspan='6' class='text-center text-muted'>Belum ada data ekspedisi.</td></tr>";
                        }
                        ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- POPUP TAMBAH SURAT MASUK -->
<div id="popupMasuk" class="popup-agenda-overlay" onclick="if(event.target===this) tutupPopupAgenda('popupMasuk');">
    <div class="popup-agenda-box">
        <form method="POST" action="agenda_surat.php">
            <div class="bg-success text-white p-3 d-flex justify-content-between align-items-center">
                <h5 class="m-0 fw-bold">Tambah Buku Agenda Surat Masuk</h5>
                <button type="button" class="btn btn-sm btn-light" onclick="tutupPopupAgenda('popupMasuk');">X</button>
            </div>
            <div class="p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">No Urut</label>
                    <input type="number" name="no_urut" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal Masuk Surat</label>
                    <input type="date" name="tanggal_masuk" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal, Nomor, Perihal Surat</label>
                    <textarea name="info_surat" class="form-control" rows="3" placeholder="Contoh: 12 Nov 2026 / No. 01 / Permohonan..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Asal Surat</label>
                    <input type="text" name="asal_surat" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan" class="form-control">
                </div>
            </div>
            <div class="bg-light p-3 d-flex justify-content-end gap-2 border-top">
                <button type="button" class="btn btn-secondary btn-sm" onclick="tutupPopupAgenda('popupMasuk');">Batal</button>
                <button type="submit" name="tambah_masuk" class="btn btn-success btn-sm px-3">Simpan</button>
            </div>
        </form>
    </div>
</div>

<!-- POPUP TAMBAH EKSPEDISI -->
<div id="popupEkspedisi" class="popup-agenda-overlay" onclick="if(event.target===this) tutupPopupAgenda('popupEkspedisi');">
    <div class="popup-agenda-box">
        <form method="POST" action="agenda_surat.php">
            <div class="bg-warning text-dark p-3 d-flex justify-content-between align-items-center">
                <h5 class="m-0 fw-bold">Tambah Buku Ekspedisi Surat</h5>
                <button type="button" class="btn btn-sm btn-dark" onclick="tutupPopupAgenda('popupEkspedisi');">X</button>
            </div>
            <div class="p-4">
                <div class="mb-3">
                    <label class="form-label fw-semibold">No Urut</label>
                    <input type="number" name="no_urut_eks" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nomor dan Tanggal Surat</label>
                    <input type="text" name="nomor_tanggal_surat" class="form-control" placeholder="No. ... / Tanggal ..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Ditujukan Kepada</label>
                    <input type="text" name="ditujukan_kepada" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Perihal</label>
                    <textarea name="perihal" class="form-control" rows="2" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan</label>
                    <input type="text" name="keterangan_eks" class="form-control">
                </div>
            </div>
            <div class="bg-light p-3 d-flex justify-content-end gap-2 border-top">
                <button type="button" class="btn btn-secondary btn-sm" onclick="tutupPopupAgenda('popupEkspedisi');">Batal</button>
                <button type="submit" name="tambah_ekspedisi" class="btn btn-warning btn-sm px-3">Simpan</button>
            </div>
        </form>
    </div>
</div>

<script>
function bukaPopupAgenda(idPopup) {
    var el = document.getElementById(idPopup);
    if (el) {
        if (el.parentNode !== document.body) {
            document.body.appendChild(el);
        }
        el.classList.add('aktif');
        el.style.display = 'block';
    }
}

function tutupPopupAgenda(idPopup) {
    var el = document.getElementById(idPopup);
    if (el) {
        el.classList.remove('aktif');
        el.style.display = 'none';
    }
}
</script>

<?php include 'footer.php'; ?>