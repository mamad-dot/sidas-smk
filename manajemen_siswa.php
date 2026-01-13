<?php
session_start();
include 'php/config.php';

// Cek jika pengguna tidak login, redirect ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: php/login.php');
    exit;
}

// Ambil semua data siswa
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT * FROM siswa";
if ($search) {
    $query .= " WHERE nis LIKE ? OR nama LIKE ?";
}
$stmt = $conn->prepare($query);
if ($search) {
    $search_param = "%" . $search . "%";
    $stmt->bind_param("ss", $search_param, $search_param);
}
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Siswa - SIDAS</title>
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
                <li class="active"><a href="manajemen_siswa.php"><i class="fas fa-users-cog"></i> Manajemen Siswa</a>
                </li>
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
                    <a href="index.php">Beranda</a>
                    <a href="manajemen_siswa.php" class="active">Data Siswa</a>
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
                        <h3>Manajemen Data Siswa</h3>
                    </div>
                    <div class="card-body">
                        <div class="toolbar">
                            <form action="manajemen_siswa.php" method="GET" class="search-form-table">
                                <input type="text" name="search" placeholder="Cari NIS atau Nama..."
                                    value="<?php echo htmlspecialchars($search); ?>">
                                <button type="submit"><i class="fas fa-search"></i></button>
                            </form>
                            <button class="btn btn-primary" id="btn-add-student">
                                <i class="fas fa-plus"></i> Tambah Siswa
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>NIS</th>
                                        <th>Nama</th>
                                        <th>Kelas</th>
                                        <th>Tanggal Lahir</th>
                                        <th>Alamat</th>
                                        <th>Status</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="student-table-body">
                                    <?php if ($result->num_rows > 0) : ?>
                                    <?php while ($row = $result->fetch_assoc()) : ?>
                                    <tr data-id="<?php echo $row['id']; ?>">
                                        <td><?php echo htmlspecialchars($row['nis']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                        <td><?php echo htmlspecialchars($row['kelas']); ?></td>
                                        <td><?php echo date('d-m-Y', strtotime($row['tanggal_lahir'])); ?></td>
                                        <td><?php echo htmlspecialchars($row['alamat']); ?></td>
                                        <td><span
                                                class="status <?php echo strtolower(htmlspecialchars($row['status'])); ?>"><?php echo htmlspecialchars($row['status']); ?></span>
                                        </td>
                                        <td class="action-buttons">
                                            <button class="btn-action btn-edit"><i class="fas fa-edit"></i></button>
                                            <button class="btn-action btn-delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php else : ?>
                                    <tr>
                                        <td colspan="7" style="text-align: center;">Tidak ada data siswa.</td>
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

    <!-- Modal for Add/Edit Student -->
    <div id="student-modal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2 id="modal-title">Tambah Siswa</h2>
            <form id="student-form">
                <input type="hidden" id="student-id" name="id">
                <div class="form-group">
                    <label for="nis">NIS</label>
                    <input type="text" id="nis" name="nis" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                <div class="form-group">
                    <label for="kelas">Kelas</label>
                    <input type="text" id="kelas" name="kelas" required>
                </div>
                <div class="form-group">
                    <label for="tanggal_lahir">Tanggal Lahir</label>
                    <input type="date" id="tanggal_lahir" name="tanggal_lahir" required>
                </div>
                <div class="form-group">
                    <label for="alamat">Alamat</label>
                    <textarea id="alamat" name="alamat" rows="3" required></textarea>
                </div>
                <div class="form-group">
                    <label for="status">Status</label>
                    <select id="status" name="status" required>
                        <option value="Aktif">Aktif</option>
                        <option value="Lulus">Lulus</option>
                        <option value="Pindah">Pindah</option>
                        <option value="Drop Out">Drop Out</option>
                    </select>
                </div>
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" id="cancel-btn">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/manajemen_siswa.js"></script>
</body>

</html>