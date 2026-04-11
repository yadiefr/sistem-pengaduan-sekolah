<?php
// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Fungsi untuk cek login admin
function isAdminLoggedIn() {
    return isset($_SESSION['role']) && $_SESSION['role'] == 'admin' &&
           (isset($_SESSION['admin_id']) || isset($_SESSION['username']));
}

// Fungsi untuk cek login siswa
function isSiswaLoggedIn() {
    return isset($_SESSION['nis']) && isset($_SESSION['role']) && $_SESSION['role'] == 'siswa';
}

// Fungsi untuk redirect jika belum login
function requireAdmin() {
    if (!isAdminLoggedIn()) {
        header("Location: ../login.php?role=admin");
        exit();
    }
}

function requireSiswa() {
    if (!isSiswaLoggedIn()) {
        header("Location: ../login.php?role=siswa");
        exit();
    }
}
?>
