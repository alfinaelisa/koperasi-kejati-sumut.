<?php
include 'header.php';

$q = isset($_GET['q']) ? trim($_GET['q']) : '';
$q_safe = mysqli_real_escape_string($koneksi, $q);

// Pemetaan nama tabel ke label & halaman tujuan yang mudah dibaca
$meta_tabel = [
    'data_koperasi'    => ['label' => 'Data Koperasi', 'link' => 'anggota.php'],
    'karyawan'         => ['label' => 'Manager & Karyawan', 'link' => 'karyawan.php'],
    'pengurus'         => ['label' => 'Daftar Pengurus', 'link' => 'pengurus.php'],
    'pengawas'         => ['label' => 'Daftar Pengawas', 'link' => 'pengawas.php'],
    'simpanan'         => ['label' => 'Simpanan Anggota', 'link' => 'simpanan.php'],
    'inventaris'       => ['label' => 'Inventaris Koperasi', 'link' => 'inventaris.php'],
    'surat'            => ['label' => 'Surat Keluar / Masuk', 'link' => 'surat.php'],
    'tamu'             => ['label' => 'Buku Tamu', 'link' => 'tamu.php'],
    'rapat_anggota'    => ['label' => 'Rapat Anggota', 'link' => 'rapat_anggota.php'],
    'rapat_pengurus'   => ['label' => 'Rapat Pengurus', 'link' => 'rapat_pengurus.php'],
    'rapat_pengawas'   => ['label' => 'Rapat Pengawas', 'link' => 'rapat_pengawas.php'],
    'kejadian'         => ['label' => 'Kejadian Penting', 'link' => 'kejadian.php'],
    'catatan_pengawas' => ['label' => 'Pertanyaan Pengawas', 'link' => 'catatan_pengawas.php'],
    'saran'            => ['label' => 'Saran Anggota', 'link' => 'saran.php'],
    'agenda_surat'     => ['label' => 'Agenda & Ekspedisi Surat', 'link' => 'agenda_surat.php'],
    'anjuran_pejabat'  => ['label' => 'Anjuran Pejabat', 'link' => 'anjuran_pejabat.php'],
    'anjuran_instansi' => ['label' => 'Anjuran Instansi Lain', 'link' => 'anjuran_instansi.php'],
];

$hasil_per_tabel = [];
$total_ditemukan = 0;

if ($q !== '') {
    $res_tables = mysqli_query($koneksi, "SHOW TABLES");
    if ($res_tables) {
        while ($row_t = mysqli_fetch_array($res_tables)) {
            $nama_tabel = $row_t[0];
            $tabel_esc = mysqli_real_escape_string($koneksi, $nama_tabel);

            $res_cols = mysqli_query($koneksi, "SHOW COLUMNS FROM `$tabel_esc`");
            if (!$res_cols) continue;

            $where_parts = [];
            while ($col = mysqli_fetch_assoc($res_cols)) {
                $field = $col['Field'];
                $where_parts[] = "`$field` LIKE '%$q_safe%'";
            }

            if (empty($where_parts)) continue;

            $sql_search = "SELECT * FROM `$tabel_esc` WHERE " . implode(" OR ", $where_parts) . " LIMIT 30";
            $res_data = mysqli_query($koneksi, $sql_search);

            if ($res_data && mysqli_num_rows($res_data) > 0) {
                $rows = [];
                while ($r = mysqli_fetch_assoc($res_data)) {
                    $rows[] = $r;
                }
                $hasil_per_tabel[$nama_tabel] = $rows;
                $total_ditemukan += count($rows);
            }
        }
    }
}
?>

<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold text-dark m-0">
            <i class="bi bi-search text-success me-2"></i>Hasil Pencarian Data Global
        </h3>
        <p class="text-muted small m-0 mt-1">
            <?php if ($q !== ''): ?>
                Menampilkan hasil untuk kata kunci: <strong class="text-dark">"<?php echo htmlspecialchars($q); ?>"</strong>
                (<strong><?php echo (int)$total_ditemukan; ?></strong> data ditemukan)
            <?php else: ?>
                Masukkan kata kunci pada kolom pencarian di atas untuk mencari ke seluruh data koperasi.
            <?php endif; ?>
        </p>
    </div>
    <a href="index.php" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
    </a>
</div>

<?php if ($q === ''): ?>
    <div class="card p-4 text-center">
        <p class="text-muted m-0">Ketik nama anggota, karyawan, nomor surat, atau kata kunci apa pun di kolom <strong>Cari data global...</strong> lalu tekan <strong>Enter</strong>.</p>
    </div>
<?php elseif ($total_ditemukan === 0): ?>
    <div class="card p-4 text-center">
        <i class="bi bi-inbox fs-2 text-muted d-block mb-2"></i>
        <h6 class="fw-bold text-dark">Tidak ada data yang cocok</h6>
        <p class="text-muted small m-0">Coba gunakan kata kunci lain untuk "<strong><?php echo htmlspecialchars($q); ?></strong>".</p>
    </div>
<?php else: ?>
    <?php foreach ($hasil_per_tabel as $tabel => $rows): ?>
        <?php
        $label_modul = isset($meta_tabel[$tabel]) ? $meta_tabel[$tabel]['label'] : ucwords(str_replace('_', ' ', $tabel));
        $link_modul = isset($meta_tabel[$tabel]) ? $meta_tabel[$tabel]['link'] : null;
        $headers = array_keys($rows[0]);
        ?>
        <div class="card p-4 mb-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h5 class="fw-bold m-0">
                        <i class="bi bi-table text-success me-2"></i><?php echo htmlspecialchars($label_modul); ?>
                        <span class="badge bg-success ms-2"><?php echo count($rows); ?></span>
                    </h5>
                    <small class="text-muted">Sumber tabel: <code><?php echo htmlspecialchars($tabel); ?></code></small>
                </div>
                <?php if ($link_modul): ?>
                    <a href="<?php echo htmlspecialchars($link_modul) . '?q=' . urlencode($q); ?>" class="btn btn-sm btn-success">
                        Buka Modul <i class="bi bi-arrow-right ms-1"></i>
                    </a>
                <?php endif; ?>
            </div>

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-sm mb-0">
                    <thead>
                        <tr>
                            <?php foreach ($headers as $h): ?>
                                <th><?php echo htmlspecialchars(str_replace('_', ' ', $h)); ?></th>
                            <?php endforeach; ?>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($rows as $r): ?>
                            <tr>
                                <?php foreach ($headers as $h): ?>
                                    <td><?php echo htmlspecialchars((string)$r[$h]); ?></td>
                                <?php endforeach; ?>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    <?php endforeach; ?>
<?php endif; ?>

<?php
include 'footer.php';
?>