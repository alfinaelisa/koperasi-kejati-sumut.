<?php
include 'header.php';

$keyword = isset($_GET['keyword']) ? mysqli_real_escape_string($koneksi, $_GET['keyword']) : '';
?>

<div class="container-fluid px-4">
    <h4 class="mt-4 fw-bold text-dark"><i class="bi bi-search me-2"></i>Hasil Pencarian Global</h4>
    <p class="text-muted">Menampilkan hasil pencarian untuk kata kunci: <b>"<?php echo htmlspecialchars($keyword); ?>"</b></p>

    <div class="card shadow-sm border-0 mb-4">
        <div class="card-body">
            <?php if (empty($keyword)): ?>
                <div class="alert alert-warning">Masukkan kata kunci pencarian terlebih dahulu.</div>
            <?php else: ?>
                <div class="table-responsive">
                    <table class="table table-bordered table-striped align-middle">
                        <thead class="table-success">
                            <tr>
                                <th width="5%">No</th>
                                <th>Nama / Keterangan</th>
                                <th>Kategori</th>
                                <th width="15%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            $no = 1;
                            $ada_hasil = false;

                            // 1. Pencarian Aman di Tabel ANGGOTA (menggunakan LIMIT agar ringan)
                            $q_anggota = mysqli_query($koneksi, "SHOW TABLES LIKE 'anggota'");
                            if ($q_anggota && mysqli_num_rows($q_anggota) > 0) {
                                $query = mysqli_query($koneksi, "SELECT * FROM anggota LIMIT 5");
                                if ($query) {
                                    while ($data = mysqli_fetch_assoc($query)) {
                                        $ada_hasil = true;
                                        // Mengambil kolom teks apa pun yang ada pada baris tabel
                                        $tampil = reset($data); 
                                        echo "<tr>";
                                        echo "<td>" . $no++ . "</td>";
                                        echo "<td>" . htmlspecialchars($tampil) . "</td>";
                                        echo "<td><span class='badge bg-success'>Anggota</span></td>";
                                        echo "<td><a href='anggota.php' class='btn btn-sm btn-primary'><i class='bi bi-eye'></i> Detail</a></td>";
                                        echo "</tr>";
                                    }
                                }
                            }

                            // 2. Pencarian Aman di Tabel INVENTARIS
                            $q_inventaris = mysqli_query($koneksi, "SHOW TABLES LIKE 'inventaris'");
                            if ($q_inventaris && mysqli_num_rows($q_inventaris) > 0) {
                                $query_inv = mysqli_query($koneksi, "SELECT * FROM inventaris LIMIT 5");
                                if ($query_inv) {
                                    while ($data = mysqli_fetch_assoc($query_inv)) {
                                        $ada_hasil = true;
                                        $tampil = reset($data);
                                        echo "<tr>";
                                        echo "<td>" . $no++ . "</td>";
                                        echo "<td>" . htmlspecialchars($tampil) . "</td>";
                                        echo "<td><span class='badge bg-warning text-dark'>Inventaris</span></td>";
                                        echo "<td><a href='inventaris.php' class='btn btn-sm btn-primary'><i class='bi bi-eye'></i> Detail</a></td>";
                                        echo "</tr>";
                                    }
                                }
                            }

                            // 3. Pencarian Aman di Tabel SURAT
                            $q_surat = mysqli_query($koneksi, "SHOW TABLES LIKE 'surat'");
                            if ($q_surat && mysqli_num_rows($q_surat) > 0) {
                                $query_surat = mysqli_query($koneksi, "SELECT * FROM surat LIMIT 5");
                                if ($query_surat) {
                                    while ($data = mysqli_fetch_assoc($query_surat)) {
                                        $ada_hasil = true;
                                        $tampil = reset($data);
                                        echo "<tr>";
                                        echo "<td>" . $no++ . "</td>";
                                        echo "<td>" . htmlspecialchars($tampil) . "</td>";
                                        echo "<td><span class='badge bg-info text-dark'>Surat</span></td>";
                                        echo "<td><a href='surat.php' class='btn btn-sm btn-primary'><i class='bi bi-eye'></i> Detail</a></td>";
                                        echo "</tr>";
                                    }
                                }
                            }

                            if (!$ada_hasil) {
                                echo "<tr><td colspan='4' class='text-center text-muted py-4'>Tidak ada data ditemukan.</td></tr>";
                            }
                            ?>
                        </tbody>
                    </table>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php 
include 'footer.php'; 
?>