<?php
session_start();
include 'php/config.php';

// Cek jika pengguna tidak login, redirect ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: php/login.php');
    exit;
}

// Ambil data riwayat dengan filter
$filter_tanggal = isset($_GET['filter_tanggal']) ? $_GET['filter_tanggal'] : '';
$filter_aksi = isset($_GET['filter_aksi']) ? $_GET['filter_aksi'] : '';

// Query dasar dari tabel yang benar: riwayat_siswa
$query = "SELECT * FROM riwayat_siswa WHERE 1";
$params = [];
$types = '';

if ($filter_tanggal) {
    $query .= " AND DATE(waktu_aksi) = ?";
    $params[] = $filter_tanggal;
    $types .= 's';
}
if ($filter_aksi) {
    $query .= " AND aksi = ?";
    $params[] = $filter_aksi;
    $types .= 's';
}
$query .= " ORDER BY waktu_aksi DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

// Ambil semua jenis aksi unik untuk dropdown filter
$aksi_query = "SELECT DISTINCT aksi FROM riwayat_siswa ORDER BY aksi ASC";
$aksi_result = $conn->query($aksi_query);
$aksi_options = $aksi_result->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Aktivitas - SIDAS</title>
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
                <li class="active"><a href="riwayat_siswa.php"><i class="fas fa-history"></i> Riwayat Siswa</a></li>
                <li><a href="dokumen_siswa.php"><i class="fas fa-file-alt"></i> Dokumen Siswa</a></li>
                <li><a href="laporan.php"><i class="fas fa-chart-line"></i> Laporan</a></li>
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

            <!-- Main Content Section -->
            <section class="content-section">
                <div class="card">
                    <div class="card-header">
                        <h3>Riwayat Aktivitas Siswa</h3>
                    </div>
                    <div class="card-body">
                        <div class="toolbar">
                            <form action="riwayat_siswa.php" method="GET" class="filter-form-history">
                                <input type="date" name="filter_tanggal"
                                    value="<?php echo htmlspecialchars($filter_tanggal); ?>">
                                <select name="filter_aksi">
                                    <option value="">Semua Aksi</option>
                                    <?php foreach ($aksi_options as $option) : ?>
                                    <option value="<?php echo htmlspecialchars($option['aksi']); ?>"
                                        <?php if ($filter_aksi == $option['aksi']) echo 'selected'; ?>>
                                        <?php echo htmlspecialchars($option['aksi']); ?>
                                    </option>
                                    <?php endforeach; ?>
                                </select>
                                <button type="submit" class="btn btn-primary">Filter</button>
                            </form>
                        </div>

                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Waktu</th>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Aksi</th>
                                        <th>Detail</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($result->num_rows > 0) : ?>
                                    <?php while ($row = $result->fetch_assoc()) : ?>
                                    <tr>
                                        <td><?php echo date('d M Y, H:i:s', strtotime($row['waktu_aksi'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['nis_siswa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['aksi']); ?></td>
                                        <td><?php echo htmlspecialchars($row['detail']); ?></td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php else : ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center;">Tidak ada riwayat aktivitas yang
                                            cocok dengan filter.</td>
                                    </tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </section>
        </main>
    </div>
    <script src="assets/js/script.js"></script>
</body>

</html>