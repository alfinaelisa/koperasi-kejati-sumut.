<?php
include 'koneksi.php';

// Tangkap menu/modul yang sedang di-ekspor
$modul = isset($_GET['modul']) ? $_GET['modul'] : 'data_koperasi';
$filename = "Laporan_" . ucfirst($modul) . "_" . date('Y-m-d') . ".xls";

// Header untuk memberi tahu browser bahwa ini adalah file Excel
header("Content-type: application/vnd-ms-excel");
header("Content-Disposition: attachment; filename=$filename");

echo "<h3 style='text-align: center;'>LAPORAN KOPERASI KEJAKSAAN TINGGI SUMATERA UTARA</h3>";
echo "<h4 style='text-align: center;'>Modul: " . strtoupper($modul) . "</h4>";
echo "<hr>";

// Ambil data dari database
if ($modul == 'karyawan') {
    $query = mysqli_query($koneksi, "SELECT * FROM karyawan ORDER BY no_urut ASC");
    echo "<table border='1'>
            <tr style='background-color: #003822; color: white;'>
                <th>NO URUT</th>
                <th>NAMA</th>
                <th>TEMPAT TANGGAL LAHIR</th>
                <th>JENIS KELAMIN</th>
                <th>ALAMAT</th>
                <th>TANGGAL MASUK</th>
                <th>JABATAN</th>
                <th>KETERANGAN</th>
                <th>TANGGAL BERHENTI</th>
                <th>SEBAB BERHENTI</th>
            </tr>";
    while ($row = mysqli_fetch_assoc($query)) {
        echo "<tr>
                <td>{$row['no_urut']}</td>
                <td>{$row['nama']}</td>
                <td>{$row['tempat_tanggal_lahir']}</td>
                <td>{$row['jenis_kelamin']}</td>
                <td>{$row['alamat']}</td>
                <td>{$row['tanggal_masuk']}</td>
                <td>{$row['jabatan']}</td>
                <td>{$row['keterangan']}</td>
                <td>{$row['tanggal_berhenti']}</td>
                <td>{$row['sebab_berhenti']}</td>
              </tr>";
    }
    echo "</table>";
} else {
    $query = mysqli_query($koneksi, "SELECT * FROM data_koperasi WHERE menu_kategori = '$modul' ORDER BY id DESC");
    echo "<table border='1'>
            <tr style='background-color: #003822; color: white;'>
                <th>NO</th>
                <th>KODE / IDENTITAS</th>
                <th>KETERANGAN / NAMA DATA</th>
                <th>TANGGAL</th>
            </tr>";
    $no = 1;
    while ($row = mysqli_fetch_assoc($query)) {
        echo "<tr>
                <td>" . $no++ . "</td>
                <td>{$row['kode_identitas']}</td>
                <td>{$row['keterangan']}</td>
                <td>{$row['tanggal']}</td>
              </tr>";
    }
    echo "</table>";
}
?>