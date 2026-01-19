<?php
session_start();
require_once '../config/database.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $action = $_POST['action'];
    
    if ($action == 'add') {
        // Tambah kategori baru
        $ket_kategori = trim($_POST['ket_kategori']);
        
        if (empty($ket_kategori)) {
            $_SESSION['error'] = "Nama kategori tidak boleh kosong!";
            header("Location: ../admin/kelola_kategori.php");
            exit();
        }
        
        // Cek duplikat
        $check = $conn->query("SELECT * FROM kategori WHERE ket_kategori = '$ket_kategori'");
        if ($check->num_rows > 0) {
            $_SESSION['error'] = "Kategori sudah ada!";
            header("Location: ../admin/kelola_kategori.php");
            exit();
        }
        
        $stmt = $conn->prepare("INSERT INTO kategori (ket_kategori) VALUES (?)");
        $stmt->bind_param("s", $ket_kategori);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Kategori berhasil ditambahkan!";
        } else {
            $_SESSION['error'] = "Gagal menambahkan kategori!";
        }
        
    } elseif ($action == 'edit') {
        // Edit kategori
        $id_kategori = $_POST['id_kategori'];
        $ket_kategori = trim($_POST['ket_kategori']);
        
        if (empty($ket_kategori)) {
            $_SESSION['error'] = "Nama kategori tidak boleh kosong!";
            header("Location: ../admin/kelola_kategori.php");
            exit();
        }
        
        // Cek duplikat (kecuali kategori yang sedang diedit)
        $check = $conn->query("SELECT * FROM kategori WHERE ket_kategori = '$ket_kategori' AND id_kategori != $id_kategori");
        if ($check->num_rows > 0) {
            $_SESSION['error'] = "Kategori sudah ada!";
            header("Location: ../admin/kelola_kategori.php");
            exit();
        }
        
        $stmt = $conn->prepare("UPDATE kategori SET ket_kategori = ? WHERE id_kategori = ?");
        $stmt->bind_param("si", $ket_kategori, $id_kategori);
        
        if ($stmt->execute()) {
            $_SESSION['success'] = "Kategori berhasil diupdate!";
        } else {
            $_SESSION['error'] = "Gagal mengupdate kategori!";
        }
    }
}

header("Location: ../admin/kelola_kategori.php");
exit();
?>
