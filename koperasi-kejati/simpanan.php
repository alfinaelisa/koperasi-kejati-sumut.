<?php
include 'koneksi.php';

// PROSES HAPUS DATA SIMPANAN
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM simpanan WHERE id = $id_hapus";

    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Data simpanan berhasil dihapus!'); window.location='simpanan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');</script>";
    }
}

// PROSES UPDATE / EDIT DATA SIMPANAN
if (isset($_POST['edit_simpanan'])) {
    $id_edit = intval($_POST['id_simpanan']);
    $nama_anggota = mysqli_real_escape_string($koneksi, $_POST['nama_anggota']);
    $simpanan_pokok = floatval($_POST['simpanan_pokok']);
    $simpanan_wajib = floatval($_POST['simpanan_wajib']);
    $simpanan_sukarela = floatval($_POST['simpanan_sukarela']);

    $query_edit = "UPDATE simpanan SET 
        nama_anggota = '$nama_anggota',
        simpanan_pokok = '$simpanan_pokok',
        simpanan_wajib = '$simpanan_wajib',
        simpanan_sukarela = '$simpanan_sukarela'
        WHERE id = $id_edit";

    if (mysqli_query($koneksi, $query_edit)) {
        echo "<script>alert('Data simpanan berhasil diperbarui!'); window.location='simpanan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "');</script>";
    }
}

// PROSES SIMPAN SIMPANAN BARU
if (isset($_POST['tambah_simpanan'])) {
    $nama_anggota = mysqli_real_escape_string($koneksi, $_POST['nama_anggota']);
    $simpanan_pokok = floatval($_POST['simpanan_pokok']);
    $simpanan_wajib = floatval($_POST['simpanan_wajib']);
    $simpanan_sukarela = floatval($_POST['simpanan_sukarela']);

    $query = "INSERT INTO simpanan (nama_anggota, simpanan_pokok, simpanan_wajib, simpanan_sukarela) VALUES ('$nama_anggota', '$simpanan_pokok', '$simpanan_wajib', '$simpanan_sukarela')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data simpanan berhasil ditambahkan!'); window.location='simpanan.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menambahkan data: " . mysqli_error($koneksi) . "');</script>";
    }
}

include 'header.php';
?>

<div class="container-fluid px-4 py-3">
    <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
        <div>
            <h3 class="fw-bold text-dark m-0">
                <i class="bi bi-cash-stack me-2 text-success"></i> Simpanan Anggota
            </h3>
            <p class="text-muted small m-0">Kelola data simpanan pokok, wajib, dan sukarela anggota.</p>
        </div>
        <!-- Tombol Panggil Modal Tambah -->
        <button class="btn btn-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahModal">
            <i class="bi bi-plus-lg me-1"></i> Entri Simpanan Baru
        </button>
    </div>

    <!-- Tabel Data -->
    <div class="card border-0 shadow-sm p-4 bg-white rounded-3">
        <div class="table-responsive">
            <table class="table table-hover align-middle text-nowrap">
                <thead class="table-dark">
                    <tr>
                        <th width="5%">NO</th>
                        <th width="30%">NAMA ANGGOTA</th>
                        <th width="15%">SIMPANAN POKOK</th>
                        <th width="15%">SIMPANAN WAJIB</th>
                        <th width="15%">SIMPANAN SUKARELA</th>
                        <th width="10%">TOTAL</th>
                        <th width="10%">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    $data = mysqli_query($koneksi, "SELECT * FROM simpanan ORDER BY id DESC");
                    if ($data && mysqli_num_rows($data) > 0) {
                        while ($row = mysqli_fetch_assoc($data)) {
                            $id_row = intval($row['id']);
                            $nama_raw = htmlspecialchars($row['nama_anggota'], ENT_QUOTES);
                            $nama = htmlspecialchars($row['nama_anggota']);
                            $pokok_raw = floatval($row['simpanan_pokok']);
                            $wajib_raw = floatval($row['simpanan_wajib']);
                            $sukarela_raw = floatval($row['simpanan_sukarela']);

                            $pokok = number_format($pokok_raw, 0, ',', '.');
                            $wajib = number_format($wajib_raw, 0, ',', '.');
                            $sukarela = number_format($sukarela_raw, 0, ',', '.');
                            $total_nominal = $pokok_raw + $wajib_raw + $sukarela_raw;
                            $total = number_format($total_nominal, 0, ',', '.');
                            
                            echo "<tr>
                                <td>{$no}</td>
                                <td>{$nama}</td>
                                <td>Rp {$pokok}</td>
                                <td>Rp {$wajib}</td>
                                <td>Rp {$sukarela}</td>
                                <td class='fw-bold text-success'>Rp {$total}</td>
                                <td>
                                    <button type='button' class='btn btn-warning btn-sm btn-edit'
                                        data-id='{$id_row}'
                                        data-nama='{$nama_raw}'
                                        data-pokok='{$pokok_raw}'
                                        data-wajib='{$wajib_raw}'
                                        data-sukarela='{$sukarela_raw}'
                                        data-bs-toggle='modal' data-bs-target='#editModal' title='Edit'>
                                        <i class='bi bi-pencil-square'></i>
                                    </button>
                                    <a href='simpanan.php?hapus={$id_row}' class='btn btn-danger btn-sm'
                                        onclick=\"return confirm('Yakin ingin menghapus data simpanan {$nama_raw}?');\" title='Hapus'>
                                        <i class='bi bi-trash'></i>
                                    </a>
                                </td>
                            </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='7' class='text-center text-muted py-4'>
                            <i class='bi bi-inbox fs-2 d-block mb-2'></i>
                            Belum ada data simpanan. Silakan klik tombol \"+ Entri Simpanan Baru\" untuk mengisi.
                        </td></tr>";
                    }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL FORM TAMBAH SIMPANAN BARU -->
<div class="modal fade" id="tambahModal" tabindex="-1" aria-labelledby="tambahModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="tambahModalLabel">Entri Simpanan Anggota Baru</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Anggota</label>
                    <input type="text" name="nama_anggota" class="form-control" placeholder="Masukkan nama lengkap anggota..." required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Simpanan Pokok (Rp)</label>
                    <input type="number" name="simpanan_pokok" class="form-control" value="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Simpanan Wajib (Rp)</label>
                    <input type="number" name="simpanan_wajib" class="form-control" value="0" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Simpanan Sukarela (Rp)</label>
                    <input type="number" name="simpanan_sukarela" class="form-control" value="0" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="tambah_simpanan" class="btn btn-success">Simpan Simpanan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL FORM EDIT SIMPANAN -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="editModalLabel">Edit Simpanan Anggota</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_simpanan" id="edit_id">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Anggota</label>
                    <input type="text" name="nama_anggota" id="edit_nama" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Simpanan Pokok (Rp)</label>
                    <input type="number" name="simpanan_pokok" id="edit_pokok" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Simpanan Wajib (Rp)</label>
                    <input type="number" name="simpanan_wajib" id="edit_wajib" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Simpanan Sukarela (Rp)</label>
                    <input type="number" name="simpanan_sukarela" id="edit_sukarela" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="edit_simpanan" class="btn btn-warning fw-semibold">Update Simpanan</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-edit').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('edit_id').value = this.getAttribute('data-id');
            document.getElementById('edit_nama').value = this.getAttribute('data-nama');
            document.getElementById('edit_pokok').value = this.getAttribute('data-pokok');
            document.getElementById('edit_wajib').value = this.getAttribute('data-wajib');
            document.getElementById('edit_sukarela').value = this.getAttribute('data-sukarela');
        });
    });
});
</script>

<?php include 'footer.php'; ?>