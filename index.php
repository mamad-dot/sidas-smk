<?php
session_start();
include 'php/config.php';

// Cek jika pengguna tidak login, redirect ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: php/login.php');
    exit;
}

// Ambil data statistik dari database
$total_siswa_query = $conn->query("SELECT COUNT(*) AS total FROM siswa");
$total_siswa = $total_siswa_query ? $total_siswa_query->fetch_assoc()['total'] : '0';

$siswa_aktif_query = $conn->query("SELECT COUNT(*) AS total FROM siswa WHERE status='Aktif'");
$siswa_aktif = $siswa_aktif_query ? $siswa_aktif_query->fetch_assoc()['total'] : '0';

$siswa_lulus_query = $conn->query("SELECT COUNT(*) AS total FROM siswa WHERE status='Lulus'");
$siswa_lulus = $siswa_lulus_query ? $siswa_lulus_query->fetch_assoc()['total'] : '0';

$siswa_pindah_query = $conn->query("SELECT COUNT(*) AS total FROM siswa WHERE status='Pindah'");
$siswa_pindah = $siswa_pindah_query ? $siswa_pindah_query->fetch_assoc()['total'] : '0';


// Ambil data siswa terbaru
$result_siswa = $conn->query("SELECT nis, nama, kelas, status FROM siswa ORDER BY id DESC LIMIT 4");

// Ambil data riwayat terbaru
$result_riwayat = $conn->query("SELECT deskripsi FROM riwayat ORDER BY tanggal DESC LIMIT 3");

// Ambil data dokumen siswa terbaru, gunakan nama_file sebagai gantinya
$result_dokumen = $conn->query("SELECT id, nama_file FROM dokumen_siswa ORDER BY tgl_upload DESC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIDAS - Dashboard</title>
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
                <li class="active"><a href="index.php"><i class="fas fa-home"></i> Dashboard</a></li>
                <li><a href="manajemen_siswa.php"><i class="fas fa-users-cog"></i> Manajemen Siswa</a></li>
                <li><a href="manajemen_user.php"><i class="fas fa-user-shield"></i> Manajemen User</a></li>
                <li><a href="riwayat_siswa.php"><i class="fas fa-history"></i> Riwayat Siswa</a></li>
                <li><a href="dokumen_siswa.php"><i class="fas fa-file-alt"></i> Dokumen Siswa</a></li>
                <li><a href="laporan.php"><i class="fas fa-chart-line"></i> Laporan</a></li>
            </ul>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <!-- Top Navbar -->
            <header class="top-navbar">
                <nav class="main-nav">
                    <a href="index.php" class="active">Beranda</a>
                    <a href="manajemen_siswa.php">Data Siswa</a>
                    <a href="dokumen_siswa.php">Dokumen</a>
                    <a href="laporan.php">Laporan</a>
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

            <!-- Hero Section -->
            <section class="hero-section">
                <div class="hero-text">
                    <h1>Selamat Datang, <?php echo htmlspecialchars($_SESSION['nama']); ?></h1>
                    <p>Kelola Data Siswa SMK dengan Mudah & Efisien.</p>
                    <div class="hero-buttons">
                        <a href="manajemen_siswa.php?action=add" class="btn btn-add"><i class="fas fa-plus"></i> Tambah
                            Siswa</a>
                        <a href="#" class="btn btn-import"><i class="fas fa-file-excel"></i> Import Data Excel</a>
                    </div>
                </div>
                <div class="hero-image">
                    <img src="assets/img/hero-illustration.png" alt="Ilustrasi Manajemen Siswa">
                </div>
            </section>

            <!-- Info Cards -->
            <section class="info-cards">
                <div class="info-card">
                    <div class="card-icon total-siswa"><i class="fas fa-users"></i></div>
                    <div class="card-content">
                        <p>Total Siswa</p>
                        <h3><?php echo number_format($total_siswa, 0, ',', '.'); ?> Siswa</h3>
                    </div>
                </div>
                <div class="info-card">
                    <div class="card-icon siswa-aktif"><i class="fas fa-check-circle"></i></div>
                    <div class="card-content">
                        <p>Siswa Aktif</p>
                        <h3><?php echo number_format($siswa_aktif, 0, ',', '.'); ?> Siswa</h3>
                    </div>
                </div>
                <div class="info-card">
                    <div class="card-icon siswa-lulus"><i class="fas fa-user-graduate"></i></div>
                    <div class="card-content">
                        <p>Siswa Lulus</p>
                        <h3><?php echo number_format($siswa_lulus, 0, ',', '.'); ?> Siswa</h3>
                    </div>
                </div>
                <div class="info-card">
                    <div class="card-icon siswa-pindah"><i class="fas fa-exchange-alt"></i></div>
                    <div class="card-content">
                        <p>Siswa Pindah</p>
                        <h3><?php echo number_format($siswa_pindah, 0, ',', '.'); ?> Siswa</h3>
                    </div>
                </div>
            </section>

            <!-- Main Columns -->
            <section class="main-columns">
                <div class="left-column">
                    <!-- Pencarian Siswa -->
                    <div class="card">
                        <div class="card-header">
                            <h3>Pencarian Siswa</h3>
                        </div>
                        <div class="card-body">
                            <form class="search-form" action="manajemen_siswa.php" method="GET">
                                <label for="search-by">Cari Berdasarkan:</label>
                                <select id="search-by" name="search_by">
                                    <option value="nama">Nama Siswa</option>
                                    <option value="nis">NIS</option>
                                </select>
                                <input type="text" name="search_query" placeholder="Masukkan Nama atau NIS">
                                <button type="submit" class="btn-cari">Cari</button>
                            </form>
                        </div>
                    </div>
                    <!-- Riwayat Siswa -->
                    <div class="card">
                        <div class="card-header">
                            <h3>Riwayat Siswa</h3>
                        </div>
                        <div class="card-body">
                            <ul class="history-list">
                                <?php if ($result_riwayat && $result_riwayat->num_rows > 0): ?>
                                <?php while($row = $result_riwayat->fetch_assoc()): ?>
                                <li><?php echo htmlspecialchars($row['deskripsi']); ?></li>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <li>Belum ada riwayat terbaru.</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <div class="right-column">
                    <!-- Data Terbaru -->
                    <div class="card">
                        <div class="card-header">
                            <h3>Data Terbaru</h3>
                            <a href="manajemen_siswa.php" class="view-all">Lihat Semua <i
                                    class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="card-body">
                            <table class="data-table-simple">
                                <thead>
                                    <tr>
                                        <th>NIS</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result_siswa && $result_siswa->num_rows > 0): ?>
                                    <?php while($row = $result_siswa->fetch_assoc()): ?>
                                    <tr>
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
                                        <td colspan="4" style="text-align: center;">Belum ada data siswa.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                    <!-- Dokumen Siswa -->
                    <div class="card">
                        <div class="card-header">
                            <h3>Dokumen Siswa</h3>
                            <a href="dokumen_siswa.php" class="view-all">Lihat Semua <i
                                    class="fas fa-arrow-right"></i></a>
                        </div>
                        <div class="card-body">
                            <ul class="document-list">
                                <?php if ($result_dokumen && $result_dokumen->num_rows > 0): ?>
                                <?php while($row = $result_dokumen->fetch_assoc()): ?>
                                <li>
                                    <a href="php/actions.php?action=download_dokumen&id=<?php echo $row['id']; ?>">
                                        <span><i class="fas fa-file-alt"></i>
                                            <?php echo htmlspecialchars($row['nama_file']); ?></span>
                                        <i class="fas fa-download"></i>
                                    </a>
                                </li>
                                <?php endwhile; ?>
                                <?php else: ?>
                                <li>Belum ada dokumen.</li>
                                <?php endif; ?>
                            </ul>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>

    <!-- Modal Import Excel -->
    <div id="import-modal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2>Import Data Siswa dari Excel</h2>
            <form id="import-form" enctype="multipart/form-data">
                <p>Pilih file Excel (.xlsx, .xls) untuk diimpor:</p>
                <input type="file" id="import-file" name="import_file" accept=".xlsx, .xls" required>
                <button type="submit" class="btn">Impor</button>
            </form>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="assets/js/script.js"></script>
    <script src="assets/js/import.js"></script>
</body>

</html>