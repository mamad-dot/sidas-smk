<?php
session_start();
require_once 'php/config.php';

// Cek jika pengguna tidak login, redirect ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: php/login.php');
    exit;
}

// Statistik Siswa
$total_siswa = $conn->query("SELECT COUNT(id) as total FROM siswa")->fetch_assoc()['total'];
$siswa_aktif = $conn->query("SELECT COUNT(id) as total FROM siswa WHERE status = 'Aktif'")->fetch_assoc()['total'];
$siswa_lulus = $conn->query("SELECT COUNT(id) as total FROM siswa WHERE status = 'Lulus'")->fetch_assoc()['total'];
$siswa_pindah = $conn->query("SELECT COUNT(id) as total FROM siswa WHERE status IN ('Pindah', 'Drop Out')")->fetch_assoc()['total'];

// Data Siswa per Kelas
$kelas_result = $conn->query("SELECT kelas, COUNT(id) as jumlah FROM siswa GROUP BY kelas ORDER BY kelas ASC");

// Semua data siswa untuk tabel lengkap
$all_students_result = $conn->query("SELECT * FROM siswa ORDER BY kelas, nama ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan - SIDAS</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <div class="wrapper">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <i class="fas fa-book-open"></i>
                <div class="logo-text">
                    <h2>SIDAS-SMK</h2>
                    <p>Sistem Informasi Data Siswa SMK</p>
                </div>
            </div>
            <ul class="sidebar-menu">
                <li><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="manajemen_siswa.php"><i class="fas fa-users-cog"></i> Manajemen Siswa</a></li>
                <li><a href="manajemen_user.php"><i class="fas fa-user-shield"></i> Manajemen User</a></li>
                <li><a href="riwayat_siswa.php"><i class="fas fa-history"></i> Riwayat Siswa</a></li>
                <li><a href="dokumen_siswa.php"><i class="fas fa-file-alt"></i> Dokumen Siswa</a></li>
                <li class="active"><a href="laporan.php"><i class="fas fa-chart-line"></i> Laporan</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navbar -->
            <header class="top-navbar">
                <nav class="main-nav">
                    <a href="index.php">Beranda</a>
                    <a href="manajemen_siswa.php">Data Siswa</a>
                    <a href="dokumen_siswa.php">Dokumen</a>
                    <a href="laporan.php" class="active">Laporan</a>
                </nav>
                <div class="profile-menu">
                    <div class="profile-dropdown">
                        <i class="fas fa-user-circle"></i>
                        <span><?php echo htmlspecialchars($_SESSION['nama']); ?></span>
                        <i class="fas fa-chevron-down"></i>
                        <div class="dropdown-content">
                            <a href="php/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Main Content Section -->
            <section class="content-section">
                <!-- Header Card -->
                <div class="card">
                    <div class="card-body d-flex justify-content-between align-items-center">
                        <div>
                            <h3 style="margin-bottom: 5px;">Pusat Laporan</h3>
                            <p class="text-muted">Gunakan halaman ini untuk melihat rekapitulasi dan mencetak laporan
                                data siswa.</p>
                        </div>
                        <button id="btn-print-report" class="btn btn-primary"><i class="fas fa-print"></i> Cetak
                            Laporan</button>
                    </div>
                </div>

                <!-- Summary Cards -->
                <div class="row">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Ringkasan Data Siswa</h3>
                            </div>
                            <div class="card-body">
                                <ul class="summary-list">
                                    <li><span>Total Siswa</span> <strong><?php echo $total_siswa; ?></strong></li>
                                    <li><span>Siswa Aktif</span> <strong><?php echo $siswa_aktif; ?></strong></li>
                                    <li><span>Siswa Lulus</span> <strong><?php echo $siswa_lulus; ?></strong></li>
                                    <li><span>Siswa Pindah/Keluar</span> <strong><?php echo $siswa_pindah; ?></strong>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h3>Jumlah Siswa per Kelas</h3>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="data-table">
                                        <thead>
                                            <tr>
                                                <th>Kelas</th>
                                                <th>Jumlah Siswa</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if ($kelas_result->num_rows > 0): ?>
                                            <?php while($row = $kelas_result->fetch_assoc()): ?>
                                            <tr>
                                                <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                                <td><?php echo $row['jumlah']; ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                            <?php else: ?>
                                            <tr>
                                                <td colspan="2" class="text-center">Tidak ada data.</td>
                                            </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Full Student List for Printing -->
                <div id="printable-area">
                    <div class="print-header">
                        <h2>Laporan Data Keseluruhan Siswa</h2>
                        <p><strong>SMK Harapan Bangsa</strong></p>
                        <p>Tanggal Cetak: <?php echo date('d F Y'); ?></p>
                    </div>
                    <div class="card">
                        <div class="card-header no-print">
                            <h3>Laporan Lengkap Data Siswa</h3>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="data-table">
                                    <thead>
                                        <tr>
                                            <th>No.</th>
                                            <th>NIS</th>
                                            <th>Nama Lengkap</th>
                                            <th>Kelas</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php $no = 1; ?>
                                        <?php if ($all_students_result->num_rows > 0): ?>
                                        <?php $all_students_result->data_seek(0); // Reset pointer ?>
                                        <?php while($row = $all_students_result->fetch_assoc()): ?>
                                        <tr>
                                            <td><?php echo $no++; ?></td>
                                            <td><?php echo htmlspecialchars($row['nis']); ?></td>
                                            <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                            <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                            <td><span
                                                    class="status <?php echo strtolower(htmlspecialchars($row['status'])); ?>"><?php echo htmlspecialchars($row['status']); ?></span>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
                                        <?php else: ?>
                                        <tr>
                                            <td colspan="5" class="text-center">Tidak ada data siswa.</td>
                                        </tr>
                                        <?php endif; ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <script src="assets/js/script.js"></script>
    <script src="assets/js/laporan.js"></script>
</body>

</html>