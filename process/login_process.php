<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $login_type = $_POST['login_type'];
    $password = $_POST['password'];
    
    if ($login_type == 'admin') {
        $username = $_POST['username'];
        
        $stmt = $conn->prepare("SELECT * FROM admin WHERE username = ?");
        $stmt->bind_param("s", $username);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $admin = $result->fetch_assoc();
            
            if (password_verify($password, $admin['password'])) {
                // Kompatibel untuk skema lama (tanpa kolom id) dan skema baru.
                $_SESSION['admin_id'] = isset($admin['id']) ? $admin['id'] : $admin['username'];
                $_SESSION['username'] = $admin['username'];
                $_SESSION['role'] = 'admin';
                
                header("Location: ../admin/dashboard.php");
                exit();
            } else {
                $_SESSION['error'] = "Password salah!";
                header("Location: ../login.php?role=admin");
                exit();
            }
        } else {
            $_SESSION['error'] = "Username tidak ditemukan!";
            header("Location: ../login.php?role=admin");
            exit();
        }
    } 
    else if ($login_type == 'siswa') {
        $nis = $_POST['nis'];

        $has_password_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'password'")->num_rows > 0;
        $has_nama_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'nama'")->num_rows > 0;

        // Auto-fix skema siswa jika kolom belum ada.
        if (!$has_nama_column) {
            $conn->query("ALTER TABLE siswa ADD COLUMN nama VARCHAR(100) NULL AFTER nis");
            $has_nama_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'nama'")->num_rows > 0;
        }

        if (!$has_password_column) {
            $conn->query("ALTER TABLE siswa ADD COLUMN password VARCHAR(255) NULL AFTER kelas");
            $has_password_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'password'")->num_rows > 0;
        }

        if (!$has_password_column) {
            $_SESSION['error'] = "Login siswa belum bisa digunakan karena struktur database belum memiliki kolom password pada tabel siswa.";
            header("Location: ../login.php?role=siswa");
            exit();
        }
        
        $stmt = $conn->prepare("SELECT * FROM siswa WHERE nis = ?");
        $stmt->bind_param("i", $nis);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $siswa = $result->fetch_assoc();
            
            if (password_verify($password, $siswa['password'])) {
                $_SESSION['nis'] = $siswa['nis'];
                $_SESSION['nama'] = $has_nama_column ? $siswa['nama'] : (string) $siswa['nis'];
                $_SESSION['kelas'] = $siswa['kelas'];
                $_SESSION['role'] = 'siswa';
                
                header("Location: ../siswa/dashboard.php");
                exit();
            } else {
                $_SESSION['error'] = "Password salah!";
                header("Location: ../login.php?role=siswa");
                exit();
            }
        } else {
            $_SESSION['error'] = "NIS tidak ditemukan!";
            header("Location: ../login.php?role=siswa");
            exit();
        }
    }
}

header("Location: ../login.php");
exit();
?>
