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
    if (empty($nis) || empty($nama) || empty($kelas) || empty($password)) {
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
    
    // Insert ke database
    $stmt = $conn->prepare("INSERT INTO siswa (nis, nama, kelas, password) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("isss", $nis, $nama, $kelas, $password_hash);
    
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
