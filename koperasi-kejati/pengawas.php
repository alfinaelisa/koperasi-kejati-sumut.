<?php
include 'koneksi.php';

// PROSES HAPUS DATA PENGAWAS
if (isset($_GET['hapus'])) {
    $id_hapus = intval($_GET['hapus']);
    $query_hapus = "DELETE FROM pengawas WHERE id = $id_hapus";

    if (mysqli_query($koneksi, $query_hapus)) {
        echo "<script>alert('Data pengawas berhasil dihapus!'); window.location='pengawas.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal menghapus data: " . mysqli_error($koneksi) . "');</script>";
    }
}

// PROSES UPDATE / EDIT DATA PENGAWAS
if (isset($_POST['edit_data'])) {
    $id_edit = intval($_POST['id_data']);
    $kode = mysqli_real_escape_string($koneksi, $_POST['kode']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $tanggal_status = mysqli_real_escape_string($koneksi, $_POST['tanggal_status']);

    $query_edit = "UPDATE pengawas SET 
        kode = '$kode',
        keterangan = '$keterangan',
        tanggal_status = '$tanggal_status'
        WHERE id = $id_edit";

    if (mysqli_query($koneksi, $query_edit)) {
        echo "<script>alert('Data pengawas berhasil diperbarui!'); window.location='pengawas.php';</script>";
        exit;
    } else {
        echo "<script>alert('Gagal memperbarui data: " . mysqli_error($koneksi) . "');</script>";
    }
}

// PROSES SIMPAN DATA BARU
if (isset($_POST['tambah_data'])) {
    $kode = mysqli_real_escape_string($koneksi, $_POST['kode']);
    $keterangan = mysqli_real_escape_string($koneksi, $_POST['keterangan']);
    $tanggal_status = mysqli_real_escape_string($koneksi, $_POST['tanggal_status']);

    $query = "INSERT INTO pengawas (kode, keterangan, tanggal_status) VALUES ('$kode', '$keterangan', '$tanggal_status')";
    
    if (mysqli_query($koneksi, $query)) {
        echo "<script>alert('Data berhasil ditambahkan!'); window.location='pengawas.php';</script>";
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
                <i class="bi bi-eye me-2 text-success"></i> Daftar Pengawas Koperasi
            </h3>
            <p class="text-muted small m-0">Kelola dan input data terbaru untuk modul Daftar Pengawas Koperasi.</p>
        </div>
        <!-- Tombol Panggil Modal Tambah -->
        <button class="btn btn-success btn-sm fw-semibold" data-bs-toggle="modal" data-bs-target="#tambahModal">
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
                    $data = mysqli_query($koneksi, "SELECT * FROM pengawas ORDER BY id DESC");
                    if ($data && mysqli_num_rows($data) > 0) {
                        while ($row = mysqli_fetch_assoc($data)) {
                            $id_row = intval($row['id']);
                            $kode_raw = htmlspecialchars($row['kode'], ENT_QUOTES);
                            $ket_raw = htmlspecialchars($row['keterangan'], ENT_QUOTES);
                            $tgl_raw = htmlspecialchars($row['tanggal_status'], ENT_QUOTES);

                            $kode = htmlspecialchars($row['kode']);
                            $keterangan = htmlspecialchars($row['keterangan']);
                            $tgl = htmlspecialchars($row['tanggal_status']);
                            
                            echo "<tr>
                                <td>{$no}</td>
                                <td>{$kode}</td>
                                <td>{$keterangan}</td>
                                <td>{$tgl}</td>
                                <td>
                                    <button type='button' class='btn btn-warning btn-sm btn-edit'
                                        data-id='{$id_row}'
                                        data-kode='{$kode_raw}'
                                        data-keterangan='{$ket_raw}'
                                        data-tanggal='{$tgl_raw}'
                                        data-bs-toggle='modal' data-bs-target='#editModal' title='Edit'>
                                        <i class='bi bi-pencil-square'></i>
                                    </button>
                                    <a href='pengawas.php?hapus={$id_row}' class='btn btn-danger btn-sm'
                                        onclick=\"return confirm('Yakin ingin menghapus data {$kode_raw}?');\" title='Hapus'>
                                        <i class='bi bi-trash'></i>
                                    </a>
                                </td>
                            </tr>";
                            $no++;
                        }
                    } else {
                        echo "<tr><td colspan='5' class='text-center text-muted py-4'>
                            <i class='bi bi-inbox fs-2 d-block mb-2'></i>
                            Belum ada data. Silakan klik tombol \"+ Tambah Data Baru\" untuk mengisi.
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
        <form method="POST" class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title fw-bold" id="tambahModalLabel">Tambah Data Pengawas</h5>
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
                    <input type="date" name="tanggal_status" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="tambah_data" class="btn btn-success">Simpan Data</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL FORM EDIT DATA -->
<div class="modal fade" id="editModal" tabindex="-1" aria-labelledby="editModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header bg-warning text-dark">
                <h5 class="modal-title fw-bold" id="editModalLabel">Edit Data Pengawas</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="id_data" id="edit_id">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode / Identitas</label>
                    <input type="text" name="kode" id="edit_kode" class="form-control" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan / Nama Data</label>
                    <textarea name="keterangan" id="edit_keterangan" class="form-control" rows="3" required></textarea>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal / Status</label>
                    <input type="date" name="tanggal_status" id="edit_tanggal" class="form-control" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" name="edit_data" class="btn btn-warning fw-semibold">Update Data</button>
            </div>
        </form>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    document.querySelectorAll('.btn-edit').forEach(function (button) {
        button.addEventListener('click', function () {
            document.getElementById('edit_id').value = this.getAttribute('data-id');
            document.getElementById('edit_kode').value = this.getAttribute('data-kode');
            document.getElementById('edit_keterangan').value = this.getAttribute('data-keterangan');
            document.getElementById('edit_tanggal').value = this.getAttribute('data-tanggal');
        });
    });
});
</script>

<?php include 'footer.php'; ?>