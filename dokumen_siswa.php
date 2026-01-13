<?php
session_start();
include 'php/config.php';

// Cek jika pengguna tidak login, redirect ke halaman login
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: php/login.php');
    exit;
}

// Ambil data siswa untuk dropdown di modal
$siswa_result = $conn->query("SELECT id, nis, nama FROM siswa ORDER BY nama ASC");

// Ambil data dokumen dengan join ke tabel siswa
$search = isset($_GET['search']) ? $_GET['search'] : '';
$query = "SELECT ds.id, s.nis, s.nama AS nama_siswa, ds.nama_dokumen, ds.nama_file, ds.tgl_upload 
          FROM dokumen_siswa ds 
          JOIN siswa s ON ds.id_siswa = s.id";
$params = [];
$types = '';

if ($search) {
    $query .= " WHERE s.nis LIKE ? OR s.nama LIKE ? OR ds.nama_dokumen LIKE ?";
    $search_param = "%" . $search . "%";
    $params = [$search_param, $search_param, $search_param];
    $types = 'sss';
}
$query .= " ORDER BY ds.tgl_upload DESC";

$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$dokumen_result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dokumen Siswa - SIDAS</title>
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
                <li class="active"><a href="dokumen_siswa.php"><i class="fas fa-file-alt"></i> Dokumen Siswa</a></li>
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
                    <a href="dokumen_siswa.php" class="active">Dokumen</a>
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
                        <h3>Manajemen Dokumen Siswa</h3>
                    </div>
                    <div class="card-body">
                        <div class="toolbar">
                            <form action="dokumen_siswa.php" method="GET" class="search-form-table">
                                <input type="text" name="search" placeholder="Cari NIS, Nama, atau Dokumen..."
                                    value="<?php echo htmlspecialchars($search); ?>">
                                <button type="submit"><i class="fas fa-search"></i></button>
                            </form>
                            <button class="btn btn-primary" id="btn-upload-document">
                                <i class="fas fa-upload"></i> Unggah Dokumen
                            </button>
                        </div>

                        <div class="table-responsive">
                            <table class="data-table">
                                <thead>
                                    <tr>
                                        <th>NIS</th>
                                        <th>Nama Siswa</th>
                                        <th>Nama Dokumen</th>
                                        <th>Tanggal Upload</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody id="document-table-body">
                                    <?php if ($dokumen_result->num_rows > 0) : ?>
                                    <?php while ($row = $dokumen_result->fetch_assoc()) : ?>
                                    <tr data-id="<?php echo $row['id']; ?>">
                                        <td><?php echo htmlspecialchars($row['nis']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_siswa']); ?></td>
                                        <td><?php echo htmlspecialchars($row['nama_dokumen']); ?></td>
                                        <td><?php echo date('d M Y, H:i', strtotime($row['tgl_upload'])); ?></td>
                                        <td class="action-buttons">
                                            <a href="assets/uploads/<?php echo htmlspecialchars($row['nama_file']); ?>"
                                                target="_blank" class="btn-action btn-view" title="Lihat Dokumen"><i
                                                    class="fas fa-eye"></i></a>
                                            <button class="btn-action btn-delete" title="Hapus Dokumen"><i
                                                    class="fas fa-trash"></i></button>
                                        </td>
                                    </tr>
                                    <?php endwhile; ?>
                                    <?php else : ?>
                                    <tr>
                                        <td colspan="5" style="text-align: center;">Tidak ada dokumen.</td>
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

    <!-- Modal for Upload Document -->
    <div id="upload-modal" class="modal">
        <div class="modal-content">
            <span class="close-button">&times;</span>
            <h2 id="modal-title">Unggah Dokumen</h2>
            <form id="upload-form" enctype="multipart/form-data">
                <div class="form-group">
                    <label for="student_id">Pilih Siswa</label>
                    <select id="student_id" name="student_id" required>
                        <option value="">-- Pilih Siswa --</option>
                        <?php
                        // Reset pointer dan loop lagi untuk modal
                        $siswa_result->data_seek(0);
                        if ($siswa_result->num_rows > 0) {
                            while ($siswa = $siswa_result->fetch_assoc()) {
                                echo "<option value='{$siswa['id']}'>{$siswa['nis']} - {$siswa['nama']}</option>";
                            }
                        }
                        ?>
                    </select>
                </div>
                <div class="form-group">
                    <label for="nama_dokumen">Nama Dokumen</label>
                    <input type="text" id="nama_dokumen" name="nama_dokumen" required
                        placeholder="Contoh: Ijazah SMP, Kartu Keluarga">
                </div>
                <div class="form-group">
                    <label for="file_dokumen">Pilih File (PDF, JPG, PNG)</label>
                    <input type="file" id="file_dokumen" name="file_dokumen" accept=".pdf,.jpg,.jpeg,.png" required>
                </div>
                <div class="form-buttons">
                    <button type="submit" class="btn btn-primary">Unggah</button>
                    <button type="button" class="btn btn-secondary" id="cancel-upload-btn">Batal</button>
                </div>
            </form>
        </div>
    </div>

    <script src="assets/js/dokumen_siswa.js"></script>
</body>

</html>