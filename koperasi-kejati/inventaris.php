<?php
include 'koneksi.php';

if (isset($_POST['simpan_inventaris'])) {
    $nama_barang       = mysqli_real_escape_string($koneksi, trim($_POST['nama_barang'] ?? ''));
    $tanggal_beli      = mysqli_real_escape_string($koneksi, trim($_POST['tanggal'] ?? date('Y-m-d')));
    $jumlah            = intval($_POST['jumlah'] ?? 0);
    $harga_satuan      = floatval(preg_replace('/[^0-9.]/', '', $_POST['harga_satuan'] ?? '0'));
    $taksiran_teknis   = mysqli_real_escape_string($koneksi, trim($_POST['taksiran_teknis'] ?? ''));
    $taksiran_ekonomis = mysqli_real_escape_string($koneksi, trim($_POST['taksiran_ekonomis'] ?? ''));
    $keadaan_persen    = mysqli_real_escape_string($koneksi, trim($_POST['keadaan_persen'] ?? '100%'));
    $keterangan_input  = trim($_POST['keterangan'] ?? '');

    $tahun_perolehan = intval(date('Y'));
    if (preg_match('/\b(19\d{2}|20\d{2}|21\d{2})\b/', $tanggal_beli, $m)) {
        $tahun_perolehan = intval($m[1]);
    }

    $kondisi_ringkas = $keadaan_persen;
    if ($taksiran_teknis !== '' || $taksiran_ekonomis !== '') {
        $kondisi_ringkas .= " | T:" . $taksiran_teknis . " / E:" . $taksiran_ekonomis;
    }
    $kondisi_ringkas = mysqli_real_escape_string($koneksi, substr($kondisi_ringkas, 0, 50));

    $meta_parts = array();
    if ($tanggal_beli !== '') {
        $meta_parts[] = "tgl=" . $tanggal_beli;
    }
    if ($harga_satuan > 0) {
        $meta_parts[] = "hrg=" . $harga_satuan;
    }
    if ($taksiran_teknis !== '') {
        $meta_parts[] = "tek=" . $taksiran_teknis;
    }
    if ($taksiran_ekonomis !== '') {
        $meta_parts[] = "eko=" . $taksiran_ekonomis;
    }
    if ($keadaan_persen !== '') {
        $meta_parts[] = "kdn=" . $keadaan_persen;
    }
    if ($keterangan_input !== '') {
        $meta_parts[] = "ket=" . str_replace(array('[', ']', '|'), '', $keterangan_input);
    }

    $nama_simpan = $nama_barang;
    if (!empty($meta_parts)) {
        $nama_simpan .= " [INV:" . implode("|", $meta_parts) . "]";
    }
    $nama_simpan = mysqli_real_escape_string($koneksi, substr($nama_simpan, 0, 150));

    $sql_insert = "INSERT INTO inventaris (nama_barang, jumlah, kondisi, tahun_perolehan)
                   VALUES ('$nama_simpan', $jumlah, '$kondisi_ringkas', $tahun_perolehan)";

    if (mysqli_query($koneksi, $sql_insert)) {
        echo "<script>alert('Data inventaris berhasil ditambahkan!'); window.location='inventaris.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menyimpan data: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $q_hapus = mysqli_query($koneksi, "DELETE FROM inventaris WHERE id = $id_hapus");

    if ($q_hapus) {
        echo "<script>alert('Data inventaris berhasil dihapus!'); window.location='inventaris.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

include 'header.php';
?>

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-2">
        <div>
            <h3 class="fw-bold text-dark m-0">
                <i class="bi bi-box-seam me-2 text-success"></i> Buku Inventaris Koperasi
            </h3>
            <p class="text-muted small m-0">Kelola dan pantau daftar aset serta inventaris barang milik Koperasi Kejati Sumut.</p>
        </div>
        <div>
            <button type="button" id="btnBukaModalBarang" class="btn btn-success fw-semibold px-3 py-2 rounded-2" data-bs-toggle="modal" data-bs-target="#tambahBarangModal">
                + Tambah Barang Baru
            </button>
        </div>
    </div>

    <div class="card border-0 shadow-sm p-3 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-bordered align-middle text-center mb-0" style="border-color: #d8cfc2;">
                <thead>
                    <tr style="background-color: #efe8dc; color: #1f2937;">
                        <th rowspan="2" class="align-middle" style="min-width: 55px;">No</th>
                        <th rowspan="2" class="align-middle" style="min-width: 170px;">Nama Barang</th>
                        <th rowspan="2" class="align-middle" style="min-width: 120px;">Tanggal</th>
                        <th colspan="3">Pembelian</th>
                        <th colspan="2">Taksiran Umur</th>
                        <th rowspan="2" class="align-middle" style="min-width: 110px;">Keadaan (%)</th>
                        <th rowspan="2" class="align-middle" style="min-width: 150px;">Keterangan</th>
                        <th rowspan="2" class="align-middle" style="min-width: 95px;">Aksi</th>
                    </tr>
                    <tr style="background-color: #f6f1e7; color: #1f2937;">
                        <th style="min-width: 85px;">Jumlah</th>
                        <th style="min-width: 130px;">Harga Satuan</th>
                        <th style="min-width: 140px;">Jumlah (Rp.)</th>
                        <th style="min-width: 95px;">Teknis</th>
                        <th style="min-width: 105px;">Ekonomis</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM inventaris ORDER BY id DESC");
                    if ($data && mysqli_num_rows($data) > 0) {
                        while ($row = mysqli_fetch_assoc($data)) {
                            $id_row      = intval($row['id']);
                            $raw_nama    = isset($row['nama_barang']) ? $row['nama_barang'] : '';
                            $jumlah_unit = intval(isset($row['jumlah']) ? $row['jumlah'] : 0);
                            $kondisi_db  = isset($row['kondisi']) ? $row['kondisi'] : '';
                            $tahun_db    = isset($row['tahun_perolehan']) ? $row['tahun_perolehan'] : '';

                            $nama_bersih = $raw_nama;
                            $tgl_tampil  = $tahun_db;
                            $hrg_satuan  = 0;
                            $tek_tampil  = '-';
                            $eko_tampil  = '-';
                            $kdn_tampil  = $kondisi_db !== '' ? explode(' | ', $kondisi_db)[0] : '-';
                            $ket_tampil  = '-';

                            if (preg_match('/^(.*?)\s*\[INV:(.*?)\]$/', $raw_nama, $match)) {
                                $nama_bersih = trim($match[1]);
                                foreach (explode('|', $match[2]) as $pair) {
                                    $parts = explode('=', $pair, 2);
                                    if (count($parts) === 2) {
                                        $k = $parts[0];
                                        $v = $parts[1];
                                        if ($k === 'tgl' && $v !== '') {
                                            $tgl_tampil = $v;
                                        }
                                        if ($k === 'hrg') {
                                            $hrg_satuan = floatval($v);
                                        }
                                        if ($k === 'tek' && $v !== '') {
                                            $tek_tampil = $v;
                                        }
                                        if ($k === 'eko' && $v !== '') {
                                            $eko_tampil = $v;
                                        }
                                        if ($k === 'kdn' && $v !== '') {
                                            $kdn_tampil = $v;
                                        }
                                        if ($k === 'ket' && $v !== '') {
                                            $ket_tampil = $v;
                                        }
                                    }
                                }
                            }

                            $total_rp_tampil = $jumlah_unit * $hrg_satuan;
                            $hrg_fmt = $hrg_satuan > 0 ? number_format($hrg_satuan, 0, ',', '.') : '-';
                            $total_fmt = $total_rp_tampil > 0 ? number_format($total_rp_tampil, 0, ',', '.') : '-';
                            $nama_confirm = htmlspecialchars($nama_bersih, ENT_QUOTES);

                            echo "<tr>
                                <td>" . $no++ . "</td>
                                <td class='text-start'>" . htmlspecialchars($nama_bersih) . "</td>
                                <td>" . htmlspecialchars($tgl_tampil) . "</td>
                                <td>" . $jumlah_unit . "</td>
                                <td class='text-end'>" . $hrg_fmt . "</td>
                                <td class='text-end'>" . $total_fmt . "</td>
                                <td>" . htmlspecialchars($tek_tampil) . "</td>
                                <td>" . htmlspecialchars($eko_tampil) . "</td>
                                <td>" . htmlspecialchars($kdn_tampil) . "</td>
                                <td class='text-start'>" . htmlspecialchars($ket_tampil) . "</td>
                                <td>
                                    <a href='inventaris.php?hapus={$id_row}' class='btn btn-danger btn-sm'
                                       onclick=\"return confirm('Yakin ingin menghapus barang {$nama_confirm}?');\">
                                        Hapus
                                    </a>
                                </td>
                            </tr>";
                        }
                    } else {
                        echo "<tr style='background-color: #ececec;'>
                            <td colspan='11' class='py-5 text-muted'>
                                <div class='mb-2'><i class='bi bi-inboxes fs-2'></i></div>
                                Belum ada data inventaris. Silakan klik tombol \"+ Tambah Barang Baru\" untuk mengisi.
                            </td>
                        </tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="modal fade" id="tambahBarangModal" tabindex="-1" aria-labelledby="tambahBarangModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <form method="POST" action="inventaris.php" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="tambahBarangModalLabel">Tambah Barang Baru - Buku Inventaris</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Barang</label>
                        <input type="text" name="nama_barang" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal</label>
                        <input type="date" name="tanggal" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Jumlah</label>
                        <input type="number" name="jumlah" class="form-control" min="1" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Harga Satuan (Rp.)</label>
                        <input type="number" name="harga_satuan" class="form-control" min="0" step="any" placeholder="Contoh: 1500000">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Keadaan (%)</label>
                        <input type="text" name="keadaan_persen" class="form-control" placeholder="Contoh: 100%" value="100%" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Taksiran Umur - Teknis</label>
                        <input type="text" name="taksiran_teknis" class="form-control" placeholder="Contoh: 5 Tahun">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Taksiran Umur - Ekonomis</label>
                        <input type="text" name="taksiran_ekonomis" class="form-control" placeholder="Contoh: 4 Tahun">
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Keterangan</label>
                        <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Ruang kantor / operasional">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="simpan_inventaris" class="btn btn-success">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    var btnTambah = document.getElementById('btnBukaModalBarang');
    var modalEl = document.getElementById('tambahBarangModal');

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

<?php include 'footer.php'; ?>