<?php
session_start();
require_once 'config.php';

$error = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'] ?? '';
    $password = $_POST['password'] ?? '';

    if (!empty($username) && !empty($password)) {
        $stmt = $conn->prepare("SELECT id, nama, username, password, role FROM users WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();
            // Verifikasi password
            if (password_verify($password, $user['password'])) {
                // Password benar, mulai session
                $_SESSION['loggedin'] = true;
                $_SESSION['id'] = $user['id'];
                $_SESSION['nama'] = $user['nama'];
                $_SESSION['username'] = $user['username'];
                $_SESSION['role'] = $user['role'];

                header('Location: ../index.php');
                exit;
            } else {
                // Password salah
                $error = 'Username atau password salah.';
            }
        } else {
            // Cek jika tabel user kosong, buat user admin default
            $user_count_result = $conn->query("SELECT COUNT(id) as total FROM users");
            $user_count = $user_count_result->fetch_assoc()['total'];

            if ($user_count == 0) {
                // Tabel kosong, buat admin default
                $default_username = 'admin';
                $default_password = 'password';
                $hashed_password = password_hash($default_password, PASSWORD_DEFAULT);
                $default_nama = 'Administrator';
                $default_role = 'Admin';

                $insert_stmt = $conn->prepare("INSERT INTO users (nama, username, password, role) VALUES (?, ?, ?, ?)");
                $insert_stmt->bind_param('ssss', $default_nama, $default_username, $hashed_password, $default_role);
                $insert_stmt->execute();
                $insert_stmt->close();

                $error = "Pengguna admin default telah dibuat. Silakan login dengan:<br>Username: <strong>admin</strong><br>Password: <strong>password</strong>";
            } else {
                // Username tidak ditemukan
                $error = 'Username atau password salah.';
            }
        }
        $stmt->close();
    } else {
        $error = 'Silakan masukkan username dan password.';
    }
    $conn->close();
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIDAS</title>
    <link rel="stylesheet" href="../assets/css/style.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
    body {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-color: #f0f2f5;
        font-family: 'Poppins', sans-serif;
    }

    .login-container {
        padding: 40px;
        background-color: #fff;
        border-radius: 10px;
        box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
        text-align: center;
        width: 100%;
        max-width: 400px;
    }

    .login-container h2 {
        margin-bottom: 20px;
        color: #333;
    }

    .login-container .form-group {
        margin-bottom: 20px;
        text-align: left;
    }

    .login-container label {
        display: block;
        margin-bottom: 5px;
        font-weight: 500;
        color: #555;
    }

    .login-container input[type="text"],
    .login-container input[type="password"] {
        width: 100%;
        padding: 10px;
        border: 1px solid #ddd;
        border-radius: 5px;
        box-sizing: border-box;
    }

    .login-container .btn {
        width: 100%;
        padding: 12px;
        background-color: #007bff;
        color: #fff;
        border-radius: 5px;
        text-decoration: none;
        font-weight: 500;
        transition: background-color 0.3s;
        border: none;
        cursor: pointer;
    }

    .login-container .btn:hover {
        background-color: #0056b3;
    }

    .error-message {
        color: #dc3545;
        margin-bottom: 15px;
        font-size: 14px;
    }
    </style>
</head>

<body>
    <div class="login-container">
        <h2>Login SIDAS</h2>
        <?php if (!empty($error)) : ?>
        <p class="error-message"><?php echo $error; ?></p>
        <?php endif; ?>
        <form action="login.php" method="post">
            <div class="form-group">
                <label for="username">Username</label>
                <input type="text" name="username" id="username" required>
            </div>
            <div class="form-group">
                <label for="password">Password</label>
                <input type="password" name="password" id="password" required>
            </div>
            <button type="submit" class="btn">Login</button>
        </form>
    </div>
</body>

</html>