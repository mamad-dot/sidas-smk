<?php
session_start();
include 'php/config.php';

// Cek jika pengguna tidak login, redirect ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: php/login.php');
    exit;
}

// Ambil semua data pengguna
$result = $conn->query("SELECT id, username, nama, role FROM users ORDER BY nama ASC");
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen User - SIDAS</title>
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
                <li class="active"><a href="manajemen_user.php"><i class="fas fa-user-shield"></i> Manajemen User</a>
                </li>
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
                        <h3>Manajemen Pengguna</h3>
                    </div>
                    <div class="card-body">
                        <div class="toolbar">
                            <button class="btn btn-primary" id="btn-add-user">
                                <i class="fas fa-plus"></i> Tambah User
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>Username</th>
                                        <th>Nama Lengkap</th>
                                        <th>Role</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="user-table-body">
                                    <?php if ($result && $result->num_rows > 0) : ?>
                                    <?php while ($row = $result->fetch_assoc()) : ?>
                                    <tr data-id="<?php echo $row['id']; ?>">
                                        <td><?php echo htmlspecialchars($row['username']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama']); ?></td>
                                        <td><?php echo htmlspecialchars($row['role']); ?></td>
                                        <td class="action-buttons">
                                            <button class="btn-action btn-edit"><i class="fas fa-edit"></i></button>
                                            <button class="btn-action btn-delete"><i class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php else : ?>
                                    <tr>
                                        <td colspan="4" style="text-align: center;">Tidak ada data pengguna.</td>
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

    <!-- Modal for Add/Edit User -->
    <div id="user-modal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2 id="modal-title">Tambah User</h2>
            <form id="user-form">
                <input type="hidden" id="user-id" name="id">
                <div class="form-group">
                    <label for="username">Username</label>
                    <input type="text" id="username" name="username" required>
                </div>
                <div class="form-group">
                    <label for="nama">Nama Lengkap</label>
                    <input type="text" id="nama" name="nama" required>
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" id="password" name="password">
                    <small>Kosongkan jika tidak ingin mengubah password.</small>
                </div>
                <div class="form-group">
                    <label for="role">Role</label>
                    <select id="role" name="role" required>
                        <option value="Admin">Admin</option>
                        <option value="Staf">Staf</option>
                    </select>
                </div>
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <button type="button" class="btn btn-secondary" id="cancel-btn">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/manajemen_user.js"></script>
</body>

</html>