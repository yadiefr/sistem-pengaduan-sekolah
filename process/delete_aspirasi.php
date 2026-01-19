<?php
session_start();
require_once '../config/database.php';
require_once '../config/session.php';

// Cek apakah admin yang mengakses
if (!isAdminLoggedIn()) {
    header("Location: ../login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Hapus aspirasi
    $stmt = $conn->prepare("DELETE FROM aspirasi WHERE id_aspirasi = ?");
    $stmt->bind_param("i", $id);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Aspirasi berhasil dihapus!";
    } else {
        $_SESSION['error'] = "Gagal menghapus aspirasi!";
    }
} else {
    $_SESSION['error'] = "ID aspirasi tidak valid!";
}

// Redirect kembali ke halaman sebelumnya atau list aspirasi
$redirect = isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : '../admin/list_aspirasi.php';
header("Location: $redirect");
exit();
?>
