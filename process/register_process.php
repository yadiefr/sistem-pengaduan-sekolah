<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_POST['nis'];
    $nama = $_POST['nama'];
    $kelas = $_POST['kelas'];
    $password = $_POST['password'];
    $password_confirm = $_POST['password_confirm'];
    
    // Validasi input
    if (empty($nis) || empty($kelas) || empty($password)) {
        $_SESSION['error'] = "Semua field harus diisi!";
        header("Location: ../daftar.php");
        exit();
    }
    
    // Validasi password
    if ($password !== $password_confirm) {
        $_SESSION['error'] = "Password dan konfirmasi password tidak cocok!";
        header("Location: ../daftar.php");
        exit();
    }
    
    if (strlen($password) < 6) {
        $_SESSION['error'] = "Password minimal 6 karakter!";
        header("Location: ../daftar.php");
        exit();
    }
    
    // Cek apakah NIS sudah terdaftar
    $stmt = $conn->prepare("SELECT nis FROM siswa WHERE nis = ?");
    $stmt->bind_param("i", $nis);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $_SESSION['error'] = "NIS sudah terdaftar!";
        header("Location: ../daftar.php");
        exit();
    }
    
    // Hash password
    $password_hash = password_hash($password, PASSWORD_DEFAULT);

    // Cek struktur tabel siswa agar query insert sesuai.
    $has_nama_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'nama'")->num_rows > 0;
    $has_password_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'password'")->num_rows > 0;

    // Auto-fix skema jika kolom belum ada.
    if (!$has_nama_column) {
        $conn->query("ALTER TABLE siswa ADD COLUMN nama VARCHAR(100) NULL AFTER nis");
        $has_nama_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'nama'")->num_rows > 0;
    }

    if (!$has_password_column) {
        $conn->query("ALTER TABLE siswa ADD COLUMN password VARCHAR(255) NULL AFTER kelas");
        $has_password_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'password'")->num_rows > 0;
    }

    // Tanpa kolom password, akun siswa tidak bisa login.
    if (!$has_password_column) {
        $_SESSION['error'] = "Struktur database siswa belum mendukung login (kolom password belum ada). Hubungi admin untuk update database.";
        header("Location: ../daftar.php");
        exit();
    }

    if ($has_nama_column && empty($nama)) {
        $_SESSION['error'] = "Nama lengkap wajib diisi!";
        header("Location: ../daftar.php");
        exit();
    }
    
    // Insert ke database
    if ($has_nama_column) {
        $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, kelas, password) VALUES (?, ?, ?, ?)");
        $stmt->bind_param("isss", $nis, $nama, $kelas, $password_hash);
    } else {
        $stmt = $conn->prepare("INSERT INTO siswa (nis, kelas, password) VALUES (?, ?, ?)");
        $stmt->bind_param("iss", $nis, $kelas, $password_hash);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Pendaftaran berhasil! Silakan login.";
        header("Location: ../login.php");
        exit();
    } else {
        $_SESSION['error'] = "Pendaftaran gagal! Silakan coba lagi.";
        header("Location: ../daftar.php");
        exit();
    }
} else {
    header("Location: ../daftar.php");
    exit();
}
?>
