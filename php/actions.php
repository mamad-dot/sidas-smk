<?php
require_once 'config.php';
require_once '../vendor/autoload.php'; // Pastikan path ini benar

use PhpOffice\PhpSpreadsheet\IOFactory;

// Helper function to log history
function log_history($conn, $nis, $nama, $aksi, $detail = '') {
    $stmt = $conn->prepare("INSERT INTO riwayat (nis_siswa, nama_siswa, aksi, detail) VALUES (?, ?, ?, ?)");
    if ($stmt) {
        $stmt->bind_param("ssss", $nis, $nama, $aksi, $detail);
        $stmt->execute();
        $stmt->close();
    }
}

$action = $_POST['action'] ?? $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Aksi tidak valid.'];

switch ($action) {
    case 'add_student':
        header('Content-Type: application/json');
        $nis = $_POST['nis'] ?? '';
        $nama = $_POST['nama'] ?? '';
        $kelas = $_POST['kelas'] ?? '';
        $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $status = $_POST['status'] ?? 'Aktif';

        if (!empty($nis) && !empty($nama) && !empty($kelas) && !empty($tanggal_lahir) && !empty($alamat)) {
            $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, kelas, tanggal_lahir, alamat, status) VALUES (?, ?, ?, ?, ?, ?)");
            $stmt->bind_param("ssssss", $nis, $nama, $kelas, $tanggal_lahir, $alamat, $status);
            if ($stmt->execute()) {
                $response = ['success' => true, 'message' => 'Siswa berhasil ditambahkan.'];
                log_history($conn, $nis, $nama, 'Tambah Siswa');
            } else {
                $response['message'] = 'Gagal menambahkan siswa: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $response['message'] = 'Semua field wajib diisi.';
        }
        break;

    case 'get_student':
        header('Content-Type: application/json');
        $id = $_POST['id'] ?? 0;
        if ($id > 0) {
            $stmt = $conn->prepare("SELECT * FROM siswa WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($student = $result->fetch_assoc()) {
                $response = ['success' => true, 'data' => $student];
            } else {
                $response['message'] = 'Siswa tidak ditemukan.';
            }
            $stmt->close();
        } else {
            $response['message'] = 'ID Siswa tidak valid.';
        }
        break;

    case 'update_student':
        header('Content-Type: application/json');
        $id = $_POST['id'] ?? 0;
        $nis = $_POST['nis'] ?? '';
        $nama = $_POST['nama'] ?? '';
        $kelas = $_POST['kelas'] ?? '';
        $tanggal_lahir = $_POST['tanggal_lahir'] ?? '';
        $alamat = $_POST['alamat'] ?? '';
        $status = $_POST['status'] ?? '';

        if ($id > 0 && !empty($nis) && !empty($nama) && !empty($kelas) && !empty($tanggal_lahir) && !empty($alamat)) {
            $stmt = $conn->prepare("UPDATE siswa SET nis = ?, nama = ?, kelas = ?, tanggal_lahir = ?, alamat = ?, status = ? WHERE id = ?");
            $stmt->bind_param("ssssssi", $nis, $nama, $kelas, $tanggal_lahir, $alamat, $status, $id);
            if ($stmt->execute()) {
                $response = ['success' => true, 'message' => 'Data siswa berhasil diperbarui.'];
                log_history($conn, $nis, $nama, 'Update Siswa');
            } else {
                $response['message'] = 'Gagal memperbarui data siswa: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $response['message'] = 'Data tidak lengkap atau ID tidak valid.';
        }
        break;

    case 'delete_student':
        header('Content-Type: application/json');
        $id = $_POST['id'] ?? 0;
        if ($id > 0) {
            $stmt_get = $conn->prepare("SELECT nis, nama FROM siswa WHERE id = ?");
            $stmt_get->bind_param("i", $id);
            $stmt_get->execute();
            $student = $stmt_get->get_result()->fetch_assoc();
            $stmt_get->close();

            if ($student) {
                $stmt_del = $conn->prepare("DELETE FROM siswa WHERE id = ?");
                $stmt_del->bind_param("i", $id);
                if ($stmt_del->execute()) {
                    $response = ['success' => true, 'message' => 'Siswa berhasil dihapus.'];
                    log_history($conn, $student['nis'], $student['nama'], 'Hapus Siswa');
                } else {
                    $response['message'] = 'Gagal menghapus siswa.';
                }
                $stmt_del->close();
            } else {
                $response['message'] = 'Siswa tidak ditemukan untuk dihapus.';
            }
        } else {
            $response['message'] = 'ID Siswa tidak valid.';
        }
        break;

    case 'get_documents':
        header('Content-Type: application/json');
        $student_id = $_POST['student_id'] ?? 0;
        if ($student_id > 0) {
            $stmt = $conn->prepare("SELECT * FROM dokumen_siswa WHERE id_siswa = ? ORDER BY tgl_upload DESC");
            $stmt->bind_param("i", $student_id);
            $stmt->execute();
            $result = $stmt->get_result();
            $documents = $result->fetch_all(MYSQLI_ASSOC);
            $response = ['success' => true, 'data' => $documents];
            $stmt->close();
        } else {
            $response['message'] = 'ID Siswa tidak valid.';
        }
        break;

    case 'upload_document':
        header('Content-Type: application/json');
        $student_id = $_POST['student_id'] ?? 0;
        $nama_dokumen = $_POST['nama_dokumen'] ?? '';
        $file = $_FILES['file_dokumen'] ?? null;

        if ($student_id > 0 && !empty($nama_dokumen) && $file && $file['error'] == 0) {
            $upload_dir = '../assets/uploads/';
            $file_name = time() . '_' . basename($file['name']);
            $target_file = $upload_dir . $file_name;
            $file_type = $file['type'];
            $file_size = $file['size'];

            $allowed_types = ['image/jpeg', 'image/png', 'application/pdf'];
            if (!in_array($file_type, $allowed_types)) {
                $response['message'] = 'Tipe file tidak diizinkan. Hanya PDF, JPG, dan PNG.';
                break;
            }

            if (move_uploaded_file($file['tmp_name'], $target_file)) {
                $stmt = $conn->prepare("INSERT INTO dokumen_siswa (id_siswa, nama_dokumen, nama_file, tipe_file, ukuran_file) VALUES (?, ?, ?, ?, ?)");
                $stmt->bind_param("isssi", $student_id, $nama_dokumen, $file_name, $file_type, $file_size);
                if ($stmt->execute()) {
                    $response = ['success' => true, 'message' => 'Dokumen berhasil diunggah.'];
                    $siswa_stmt = $conn->prepare("SELECT nis, nama FROM siswa WHERE id = ?");
                    $siswa_stmt->bind_param("i", $student_id);
                    $siswa_stmt->execute();
                    $siswa = $siswa_stmt->get_result()->fetch_assoc();
                    log_history($conn, $siswa['nis'], $siswa['nama'], 'Unggah Dokumen', "Nama Dokumen: $nama_dokumen");
                    $siswa_stmt->close();
                } else {
                    $response['message'] = 'Gagal menyimpan data dokumen ke database.';
                    unlink($target_file);
                }
                $stmt->close();
            } else {
                $response['message'] = 'Gagal memindahkan file yang diunggah.';
            }
        } else {
            $response['message'] = 'Data tidak lengkap atau terjadi kesalahan saat unggah.';
        }
        break;

    case 'delete_document':
        header('Content-Type: application/json');
        $doc_id = $_POST['id'] ?? 0;
        if ($doc_id > 0) {
            $stmt_get = $conn->prepare("SELECT id_siswa, nama_file, nama_dokumen FROM dokumen_siswa WHERE id = ?");
            $stmt_get->bind_param("i", $doc_id);
            $stmt_get->execute();
            $doc = $stmt_get->get_result()->fetch_assoc();
            $stmt_get->close();

            if ($doc) {
                $stmt_del = $conn->prepare("DELETE FROM dokumen_siswa WHERE id = ?");
                $stmt_del->bind_param("i", $doc_id);
                if ($stmt_del->execute()) {
                    $file_path = '../assets/uploads/' . $doc['nama_file'];
                    if (file_exists($file_path)) {
                        unlink($file_path);
                    }
                    $response = ['success' => true, 'message' => 'Dokumen berhasil dihapus.'];
                    $siswa_stmt = $conn->prepare("SELECT nis, nama FROM siswa WHERE id = ?");
                    $siswa_stmt->bind_param("i", $doc['id_siswa']);
                    $siswa_stmt->execute();
                    $siswa = $siswa_stmt->get_result()->fetch_assoc();
                    log_history($conn, $siswa['nis'], $siswa['nama'], 'Hapus Dokumen', "Nama Dokumen: " . $doc['nama_dokumen']);
                    $siswa_stmt->close();
                } else {
                    $response['message'] = 'Gagal menghapus dokumen dari database.';
                }
                $stmt_del->close();
            } else {
                $response['message'] = 'Dokumen tidak ditemukan.';
            }
        }
        break;

    case 'download_dokumen':
        $doc_id = $_GET['id'] ?? 0;
        if ($doc_id > 0) {
            $stmt = $conn->prepare("SELECT id_siswa, nama_dokumen, nama_file, tipe_file FROM dokumen_siswa WHERE id = ?");
            $stmt->bind_param("i", $doc_id);
            $stmt->execute();
            $result = $stmt->get_result();
            
            if ($doc = $result->fetch_assoc()) {
                $file_path = '../assets/uploads/' . $doc['nama_file'];
                
                if (file_exists($file_path)) {
                    header('Content-Description: File Transfer');
                    header('Content-Type: ' . $doc['tipe_file']);
                    header('Content-Disposition: attachment; filename="' . basename($doc['nama_file']) . '"');
                    header('Expires: 0');
                    header('Cache-Control: must-revalidate');
                    header('Pragma: public');
                    header('Content-Length: ' . filesize($file_path));
                    
                    ob_clean();
                    flush();
                    
                    readfile($file_path);
                    
                    $siswa_stmt = $conn->prepare("SELECT nis, nama FROM siswa WHERE id = ?");
                    $siswa_stmt->bind_param("i", $doc['id_siswa']);
                    $siswa_stmt->execute();
                    $siswa = $siswa_stmt->get_result()->fetch_assoc();
                    if ($siswa) {
                        log_history($conn, $siswa['nis'], $siswa['nama'], 'Unduh Dokumen', "Nama Dokumen: " . $doc['nama_dokumen']);
                    }
                    $siswa_stmt->close();
                    
                    $stmt->close();
                    $conn->close();
                    exit;
                } else {
                    header("HTTP/1.0 404 Not Found");
                    die('Error: File tidak ditemukan di server.');
                }
            } else {
                header("HTTP/1.0 404 Not Found");
                die('Error: Dokumen tidak ditemukan di database.');
            }
            $stmt->close();
        } else {
            header("HTTP/1.0 400 Bad Request");
            die('Error: ID Dokumen tidak valid.');
        }
        break;

    case 'import_excel':
        header('Content-Type: application/json');
        if (isset($_FILES['import_file']) && $_FILES['import_file']['error'] == 0) {
            $file = $_FILES['import_file']['tmp_name'];
            
            try {
                $spreadsheet = IOFactory::load($file);
                $sheet = $spreadsheet->getActiveSheet();
                $highestRow = $sheet->getHighestRow();

                $conn->begin_transaction();
                
                $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, kelas, tanggal_lahir, alamat, status) VALUES (?, ?, ?, ?, ?, ?)");

                for ($row = 2; $row <= $highestRow; $row++) {
                    $nis = $sheet->getCell('A' . $row)->getValue();
                    $nama = $sheet->getCell('B' . $row)->getValue();
                    $kelas = $sheet->getCell('C' . $row)->getValue();
                    $tanggal_lahir_excel = $sheet->getCell('D' . $row)->getValue();
                    $tanggal_lahir = \PhpOffice\PhpSpreadsheet\Shared\Date::excelToDateTimeObject($tanggal_lahir_excel)->format('Y-m-d');
                    $alamat = $sheet->getCell('E' . $row)->getValue();
                    $status = $sheet->getCell('F' . $row)->getValue() ?? 'Aktif';

                    if (!empty($nis) && !empty($nama)) {
                        $stmt->bind_param("ssssss", $nis, $nama, $kelas, $tanggal_lahir, $alamat, $status);
                        $stmt->execute();
                        log_history($conn, $nis, $nama, 'Import Siswa');
                    }
                }
                
                $stmt->close();
                $conn->commit();
                
                $response = ['success' => true, 'message' => 'Data siswa berhasil diimpor.'];

            } catch (Exception $e) {
                $conn->rollback();
                $response['message'] = 'Gagal memproses file Excel: ' . $e->getMessage();
            }
        } else {
            $response['message'] = 'Tidak ada file yang diunggah atau terjadi kesalahan.';
        }
        break;

    case 'add_user':
        header('Content-Type: application/json');
        $nama = $_POST['nama'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if (!empty($nama) && !empty($username) && !empty($password) && !empty($role)) {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $conn->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
            $stmt->bind_param("ssss", $nama, $username, $hashed_password, $role);
            if ($stmt->execute()) {
                $response = ['success' => true, 'message' => 'User berhasil ditambahkan.'];
            } else {
                $response['message'] = 'Gagal menambahkan user: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $response['message'] = 'Semua field wajib diisi.';
        }
        break;

    case 'get_user':
        header('Content-Type: application/json');
        $id = $_POST['id'] ?? 0;
        if ($id > 0) {
            $stmt = $conn->prepare("SELECT id, nama, username, role FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            $stmt->execute();
            $result = $stmt->get_result();
            if ($user = $result->fetch_assoc()) {
                $response = ['success' => true, 'data' => $user];
            } else {
                $response['message'] = 'User tidak ditemukan.';
            }
            $stmt->close();
        } else {
            $response['message'] = 'ID User tidak valid.';
        }
        break;

    case 'update_user':
        header('Content-Type: application/json');
        $id = $_POST['id'] ?? 0;
        $nama = $_POST['nama'] ?? '';
        $username = $_POST['username'] ?? '';
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';

        if ($id > 0 && !empty($nama) && !empty($username) && !empty($role)) {
            if (!empty($password)) {
                $hashed_password = password_hash($password, PASSWORD_DEFAULT);
                $stmt = $conn->prepare("UPDATE users SET nama = ?, username = ?, password = ?, role = ? WHERE id = ?");
                $stmt->bind_param("ssssi", $nama, $username, $hashed_password, $role, $id);
            } else {
                $stmt = $conn->prepare("UPDATE users SET nama = ?, username = ?, role = ? WHERE id = ?");
                $stmt->bind_param("sssi", $nama, $username, $role, $id);
            }

            if ($stmt->execute()) {
                $response = ['success' => true, 'message' => 'Data user berhasil diperbarui.'];
            } else {
                $response['message'] = 'Gagal memperbarui data user: ' . $stmt->error;
            }
            $stmt->close();
        } else {
            $response['message'] = 'Data tidak lengkap atau ID tidak valid.';
        }
        break;

    case 'delete_user':
        header('Content-Type: application/json');
        $id = $_POST['id'] ?? 0;
        if ($id > 0) {
            $stmt = $conn->prepare("DELETE FROM users WHERE id = ?");
            $stmt->bind_param("i", $id);
            if ($stmt->execute()) {
                $response = ['success' => true, 'message' => 'User berhasil dihapus.'];
            } else {
                $response['message'] = 'Gagal menghapus user.';
            }
            $stmt->close();
        } else {
            $response['message'] = 'ID User tidak valid.';
        }
        break;
    
    default:
        header('Content-Type: application/json');
        break;
}

$conn->close();
echo json_encode($response);
?>