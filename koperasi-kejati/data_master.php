<?php
// Ambil nama file yang sedang dibuka (contoh: anggota.php -> anggota)
$current_page = basename($_SERVER['PHP_SELF'], ".php");

// Konfigurasi Judul & Ikon untuk ke-17 Menu
$menu_config = [
    'index'             => ['title' => 'Dashboard Utama', 'icon' => 'bi-speedometer2'],
    'anggota'           => ['title' => 'Daftar Anggota Koperasi', 'icon' => 'bi-folder'],
    'pengurus'          => ['title' => 'Daftar Pengurus Koperasi', 'icon' => 'bi-person-badge'],
    'pengawas'          => ['title' => 'Daftar Pengawas Koperasi', 'icon' => 'bi-eye'],
    'karyawan'          => ['title' => 'Manager & Karyawan', 'icon' => 'bi-people'],
    'simpanan'          => ['title' => 'Simpanan Anggota', 'icon' => 'bi-cash-stack'],
    'inventaris'        => ['title' => 'Inventaris Koperasi', 'icon' => 'bi-box-seam'],
    'surat'             => ['title' => 'Surat Keluar / Masuk', 'icon' => 'bi-envelope'],
    'tamu'              => ['title' => 'Buku Tamu', 'icon' => 'bi-journal-bookmark'],
    'rapat_anggota'     => ['title' => 'Notulen Rapat Anggota', 'icon' => 'bi-file-earmark-text'],
    'rapat_pengurus'    => ['title' => 'Notulen Rapat Pengurus', 'icon' => 'bi-file-earmark-text'],
    'rapat_pengawas'    => ['title' => 'Notulen Rapat Pengawas', 'icon' => 'bi-file-earmark-text'],
    'catatan_pengawas'  => ['title' => 'Catatan Tanya Pengawas', 'icon' => 'bi-journal-text'],
    'anjuran_pejabat'   => ['title' => 'Anjuran Pejabat', 'icon' => 'bi-clipboard-check'],
    'anjuran_instansi'  => ['title' => 'Anjuran Instansi Lain', 'icon' => 'bi-building'],
    'kejadian'          => ['title' => 'Kejadian Penting', 'icon' => 'bi-exclamation-triangle'],
    'saran'             => ['title' => 'Saran Anggota', 'icon' => 'bi-chat-left-dots']
];

// Ambil judul sesuai halaman yang diklik, default ke Koperasi jika tidak terdaftar
$page_info = isset($menu_config[$current_page]) ? $menu_config[$current_page] : ['title' => 'Manajemen Data', 'icon' => 'bi-table'];
?>
<?php
// Panggil header / layout utama website Anda agar tampilannya muncul
include 'header.php'; // atau include 'layout.php'; tergantung struktur template Anda
?>

<div class="container-fluid px-4 mt-4">
    <div class="card shadow-sm border-0 p-4 bg-white">
        <h3 class="fw-bold text-dark mb-2">
            <i class="bi bi-journal-bookmark me-2 text-success"></i> <?php echo $page_info['title']; ?>
        </h3>
        <p class="text-muted">Kelola data master dan catatan buku tamu koperasi di sini.</p>
        <hr>
        
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Tanggal</th>
                        <th>Nama Tamu</th>
                        <th>Asal Instansi</th>
                        <th>Keperluan</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td colspan="5" class="text-center text-muted py-4">Belum ada data yang tercatat.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php 
// Panggil footer jika ada
if (file_exists('footer.php')) {
    include 'footer.php';
}
?>