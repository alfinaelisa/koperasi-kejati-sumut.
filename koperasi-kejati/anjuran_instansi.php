<?php
include 'koneksi.php';

// PROSES SIMPAN DATA BARU
if (isset($_POST['tambah_data'])) {
    $kode           = mysqli_real_escape_string($koneksi, trim($_POST['kode'] ?? ''));
    $keterangan     = mysqli_real_escape_string($koneksi, trim($_POST['keterangan'] ?? ''));
    $tanggal_status = mysqli_real_escape_string($koneksi, trim($_POST['tanggal_status'] ?? ''));

    $query = "INSERT INTO anjuran_instansi (kode, keterangan, tanggal_status) VALUES ('$kode', '$keterangan', '$tanggal_status')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='anjuran_instansi.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan data: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

// PROSES HAPUS DATA
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM anjuran_instansi WHERE id = $id_hapus";

    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Data berhasil dihapus!'); window.location='anjuran_instansi.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data: " . addslashes(mysqli_error($koneksi)) . "');</script>";
    }
}

include 'header.php';
?>

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h3 class="fw-bold text-dark m-0">
                <i class="bi bi-file-earmark-text me-2 text-success"></i> Data Anjuran Instansi Lain
            </h3>
            <p class="text-muted small m-0">Kelola dan input data terbaru untuk modul ini.</p>
        </div>
        <!-- Tombol Panggil Modal -->
        <button type="button" id="btnBukaTambahModal" class="btn btn-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="bi bi-plus-lg me-1"></i> Tambah Data Baru
        </button>
    </div>

    <!-- Tabel Data -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-nowrap">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">NO</th>
                        <th width="25%">KODE / IDENTITAS</th>
                        <th width="40%">KETERANGAN / NAMA DATA</th>
                        <th width="20%">TANGGAL / STATUS</th>
                        <th width="10%">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM anjuran_instansi ORDER BY id DESC");
                    if ($data && mysqli_num_rows($data) > 0) {
                        while ($row = mysqli_fetch_assoc($data)) {
                            $id_data    = intval($row['id']);
                            $kode       = htmlspecialchars((string)($row['kode'] ?? '-'));
                            $keterangan = htmlspecialchars((string)($row['keterangan'] ?? '-'));
                            $tgl        = htmlspecialchars((string)($row['tanggal_status'] ?? '-'));
                            
                            echo "<tr>
                                <td>{$no}</td>
                                <td>{$kode}</td>
                                <td>{$keterangan}</td>
                                <td>{$tgl}</td>
                                <td>
                                    <a href='#' class='btn btn-warning btn-sm' title='Edit Data'><i class='bi bi-pencil-square'></i></a>
                                    <a href='anjuran_instansi.php?hapus={$id_data}' class='btn btn-danger btn-sm btn-hapus-anjuran' data-kode='{$kode}' title='Hapus Data'><i class='bi bi-trash'></i></a>
                                </td>
                            </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted py-4'>
                            <i class='bi bi-inbox fs-2 d-block mb-2'></i>
                            Belum ada data pada menu ini. Silakan klik tombol \"+ Tambah Data Baru\" untuk mengisi.
                        </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL FORM TAMBAH DATA BARU -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" action="anjuran_instansi.php" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="tambahModalLabel">Tambah Data Anjuran Instansi</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode / Identitas</label>
                    <input type="text" name="kode" class="form-control" placeholder="Masukkan kode atau nomor..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan / Nama Data</label>
                    <textarea name="keterangan" class="form-control" rows="3" placeholder="Masukkan keterangan..." required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal / Status</label>
                    <input type="date" name="tanggal_status" class="form-control" value="<?php echo date('Y-m-d'); ?>" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="tambah_data" class="btn btn-success">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    var btnBuka = document.getElementById('btnBukaTambahModal');
    var modalEl = document.getElementById('tambahModal');

    if (btnBuka && modalEl) {
        if (modalEl.parentNode !== document.body) {
            document.body.appendChild(modalEl);
        }
        btnBuka.addEventListener('click', function(e) {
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
                    var inst = window.bootstrap.Modal.getInstance(modalEl);
                    if (inst) inst.hide();
                }
                modalEl.classList.remove('show');
                modalEl.style.display = 'none';
                modalEl.setAttribute('aria-hidden', 'true');
                document.body.classList.remove('modal-open');
                document.querySelectorAll('.modal-backdrop').forEach(function(bd) { bd.remove(); });
            });
        });
    }

    document.querySelectorAll('.btn-hapus-anjuran').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            var urlHapus = this.getAttribute('href');
            var kodeData = this.getAttribute('data-kode') || 'data ini';

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Apakah Anda yakin?',
                    text: 'Data "' + kodeData + '" akan dihapus permanen!',
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#6c757d',
                    confirmButtonText: 'Ya, Hapus!',
                    cancelButtonText: 'Batal'
                }).then(function(result) {
                    if (result.isConfirmed) {
                        window.location.href = urlHapus;
                    }
                });
            } else if (confirm('Yakin ingin menghapus data "' + kodeData + '"?')) {
                window.location.href = urlHapus;
            }
        });
    });
});
</script>

<?php include 'footer.php'; ?>