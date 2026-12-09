<?php
// 1. Panggil menu atas (header)
include 'header.php';

// Helper aman untuk menghitung baris tabel/query tanpa bikin error jika tabel belum ada
function hitungBarisAman($koneksi, $sql) {$res = @mysqli_query($koneksi,$sql);
    if (!$res) {
        return 0;
    }
    $row = mysqli_fetch_assoc($res);
    if ($row && isset($row['total'])) {
        return (int)$row['total'];
    }
    return mysqli_num_rows($res);
}

// 2. Ambil data jumlah dari database secara otomatis
$jml_anggota = hitungBarisAman($koneksi, "SELECT COUNT(*) AS total FROM anggota");
if ($jml_anggota === 0) {
    $jml_anggota = hitungBarisAman($koneksi,
        "SELECT COUNT(*) AS total FROM data_koperasi WHERE LOWER(TRIM(menu_kategori)) IN ('anggota', 'daftar_anggota', 'daftar anggota')"
    );
}

$jml_karyawan = hitungBarisAman($koneksi, "SELECT COUNT(*) AS total FROM karyawan");
if ($jml_karyawan === 0) {
    $jml_karyawan = hitungBarisAman($koneksi,
        "SELECT COUNT(*) AS total FROM data_koperasi WHERE LOWER(TRIM(menu_kategori)) IN ('karyawan', 'manager_karyawan', 'manager & karyawan')"
    );
}

$jml_surat = hitungBarisAman($koneksi,
    "SELECT COUNT(*) AS total FROM data_koperasi WHERE LOWER(TRIM(menu_kategori)) IN ('surat', 'agenda_surat', 'surat_masuk', 'surat_keluar')"
);
if ($jml_surat === 0) {
    $jml_surat = hitungBarisAman($koneksi, "SELECT COUNT(*) AS total FROM surat");
}
?>

<style>
    .kpi-card {
        position: relative;
        overflow: hidden;
        border: 1px solid #E5DFCF !important;
        border-radius: 16px !important;
        background: linear-gradient(180deg, #FFFFFF 0%, #FCFBF7 100%) !important;
        transition: transform 0.22s ease, box-shadow 0.22s ease, border-color 0.22s ease;
    }

    .kpi-card::before {
        content: "";
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #145B3A 0%, #C9A227 100%);
        opacity: 0.85;
    }

    .kpi-card:hover {
        transform: translateY(-3px);
        border-color: rgba(201, 162, 39, 0.55) !important;
        box-shadow: 0 12px 26px rgba(15, 63, 43, 0.09) !important;
    }

    .kpi-icon {
        width: 54px;
        height: 54px;
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .kpi-sub {
        font-size: 0.75rem;
        color: #778078;
    }

    .chart-shell {
        border: 1px solid #E5DFCF !important;
        border-radius: 16px !important;
        background: #FFFFFF !important;
    }

    .status-pill {
        font-size: 0.75rem;
        padding: 6px 12px;
        border-radius: 999px;
        background: #F3EFE2;
        color: #5B665F;
        border: 1px solid #E3DEC9;
        font-weight: 600;
        user-select: none;
        cursor: default;
    }

    .btn-chart-toggle {
        font-size: 0.78rem;
        padding: 6px 14px;
        border-radius: 999px;
        background: #F4F8F6;
        color: #0F3F2B;
        border: 1px solid rgba(20, 91, 58, 0.28);
        font-weight: 600;
        cursor: pointer;
        transition: all 0.18s ease;
    }

    .btn-chart-toggle:hover {
        background: #145B3A;
        color: #FFFFFF;
        border-color: #145B3A;
    }
</style>

<!-- Judul Halaman -->
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
    <div>
        <h3 class="fw-bold text-dark m-0">
            <i class="bi bi-speedometer2 text-success me-2"></i>Dashboard Beranda Utama
        </h3>
        <p class="text-muted small m-0 mt-1">Ringkasan data operasional dan statistik Koperasi Pemasaran Kejati Sumut.</p>
    </div>
    <span class="status-pill" title="Status sistem berjalan">
        <i class="bi bi-check-circle-fill text-success me-1"></i>Sistem Aktif
    </span>
</div>

<!-- 3 Kotak Angka Ringkasan di Atas -->
<div class="row g-4 mb-4">
    <!-- Kotak Anggota -->
    <div class="col-md-4">
        <div class="card kpi-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fw-semibold small d-block" style="letter-spacing: 0.04em;">TOTAL ANGGOTA</span>
                    <h2 class="fw-bold text-dark mt-1 mb-1"><?php echo (int)$jml_anggota; ?></h2>
                    <span class="kpi-sub"><i class="bi bi-dot text-success"></i>Data anggota terdaftar</span>
                </div>
                <div class="kpi-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-people-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Kotak Karyawan -->
    <div class="col-md-4">
        <div class="card kpi-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fw-semibold small d-block" style="letter-spacing: 0.04em;">TOTAL KARYAWAN</span>
                    <h2 class="fw-bold text-dark mt-1 mb-1"><?php echo (int)$jml_karyawan; ?></h2>
                    <span class="kpi-sub"><i class="bi bi-dot text-warning"></i>Staf & pengelola aktif</span>
                </div>
                <div class="kpi-icon bg-warning bg-opacity-15 text-warning">
                    <i class="bi bi-person-badge-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Kotak Surat -->
    <div class="col-md-4">
        <div class="card kpi-card p-3">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <span class="text-muted fw-semibold small d-block" style="letter-spacing: 0.04em;">ARSIP SURAT</span>
                    <h2 class="fw-bold text-dark mt-1 mb-1"><?php echo (int)$jml_surat; ?></h2>
                    <span class="kpi-sub"><i class="bi bi-dot text-primary"></i>Dokumen & arsip terdata</span>
                </div>
                <div class="kpi-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-envelope-fill fs-4"></i>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Kotak Grafik Statistik di Bawah -->
<div class="row">
    <div class="col-12">
        <div class="card chart-shell p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                <div>
                    <h5 class="fw-bold text-dark m-0">
                        <i class="bi bi-bar-chart-fill text-success me-2"></i>Statistik Grafik Koperasi
                    </h5>
                    <small class="text-muted" id="modeGrafikText">Mode saat ini: Grafik Batang — klik tombol untuk ubah ke Grafik Garis</small>
                </div>
                <button type="button" class="btn-chart-toggle" id="btnToggleGrafik">
                    <i class="bi bi-graph-up me-1"></i>Ubah ke Grafik Garis
                </button>
            </div>
            <hr class="text-muted opacity-25 mt-1 mb-3">
            <div style="position: relative; height: 310px; width: 100%;">
                <canvas id="grafikKoperasi"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Skrip Pembuat Grafik -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const canvasEl = document.getElementById('grafikKoperasi');
        const btnToggle = document.getElementById('btnToggleGrafik');
        const modeText = document.getElementById('modeGrafikText');
        if (!canvasEl || typeof Chart === 'undefined') return;

        const ctx = canvasEl.getContext('2d');
        const labelsData = ['Anggota', 'Karyawan', 'Pengurus', 'Pengawas', 'Simpanan', 'Inventaris', 'Surat'];
        const valuesData = [
            <?php echo (int)$jml_anggota; ?>,
            <?php echo (int)$jml_karyawan; ?>, 5, 3, 12, 8, <?php echo (int)$jml_surat; ?>
        ];

        let currentType = 'bar';
        let chartInstance = null;

        function buildConfig(type) {
            const isLine = type === 'line';
            const gradientBar = ctx.createLinearGradient(0, 0, 0, 310);
            gradientBar.addColorStop(0, '#1B6B46');
            gradientBar.addColorStop(1, '#0A3523');

            const gradientArea = ctx.createLinearGradient(0, 0, 0, 310);
            gradientArea.addColorStop(0, 'rgba(20, 91, 58, 0.25)');
            gradientArea.addColorStop(1, 'rgba(20, 91, 58, 0.01)');

            return {
                type: type,
                data: {
                    labels: labelsData,
                    datasets: [{
                        label: 'Jumlah Data',
                        data: valuesData,
                        backgroundColor: isLine ? gradientArea : gradientBar,
                        hoverBackgroundColor: '#C9A227',
                        borderColor: isLine ? '#145B3A' : '#0F3F2B',
                        borderWidth: isLine ? 3 : 1,
                        fill: isLine,
                        tension: 0.35,
                        pointRadius: isLine ? 5 : 0,
                        pointHoverRadius: isLine ? 7 : 0,
                        pointBackgroundColor: '#C9A227',
                        pointBorderColor: '#0F3F2B',
                        pointBorderWidth: 2,
                        borderRadius: isLine ? 0 : {
                            topLeft: 8,
                            topRight: 8,
                            bottomLeft: 0,
                            bottomRight: 0
                        },
                        borderSkipped: isLine ? false : 'bottom',
                        maxBarThickness: 54
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    animation: {
                        duration: 500
                    },
                    plugins: {
                        legend: { display: false },
                        tooltip: {
                            backgroundColor: '#0F3F2B',
                            titleColor: '#F7D87C',
                            bodyColor: '#FFFFFF',
                            borderColor: 'rgba(201, 162, 39, 0.45)',
                            borderWidth: 1,
                            padding: 12,
                            cornerRadius: 10,
                            displayColors: false,
                            callbacks: {
                                label: function(context) {
                                    return 'Jumlah Data: ' + context.parsed.y;
                                }
                            }
                        }
                    },
                    scales: {
                        x: {
                            grid: { display: false },
                            ticks: {
                                color: '#26332B',
                                font: {
                                    family: "'Plus Jakarta Sans', 'Segoe UI', sans-serif",
                                    weight: '600',
                                    size: 12
                                }
                            }
                        },
                        y: {
                            beginAtZero: true,
                            ticks: {
                                stepSize: 2,
                                color: '#6E7872',
                                font: {
                                    family: "'Plus Jakarta Sans', 'Segoe UI', sans-serif",
                                    size: 12
                                }
                            },
                            grid: {
                                color: 'rgba(110, 120, 114, 0.14)',
                                borderDash: [4, 4]
                            }
                        }
                    }
                }
            };
        }

        function renderChart(type) {
            if (chartInstance) {
                chartInstance.destroy();
            }
            chartInstance = new Chart(ctx, buildConfig(type));
        }

        renderChart(currentType);

        if (btnToggle) {
            btnToggle.addEventListener('click', function() {
                currentType = currentType === 'bar' ? 'line' : 'bar';
                renderChart(currentType);

                if (currentType === 'line') {
                    btnToggle.innerHTML = '<i class="bi bi-bar-chart-fill me-1"></i>Ubah ke Grafik Batang';
                    if (modeText) modeText.textContent = 'Mode saat ini: Grafik Garis — klik tombol untuk ubah ke Grafik Batang';
                } else {
                    btnToggle.innerHTML = '<i class="bi bi-graph-up me-1"></i>Ubah ke Grafik Garis';
                    if (modeText) modeText.textContent = 'Mode saat ini: Grafik Batang — klik tombol untuk ubah ke Grafik Garis';
                }
            });
        }
    });
</script>

<?