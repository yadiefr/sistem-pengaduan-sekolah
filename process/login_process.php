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
                $_SESSION['admin_id'] = $admin['id'];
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
        
        $stmt = $conn->prepare("SELECT * FROM siswa WHERE nis = ?");
        $stmt->bind_param("i", $nis);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $siswa = $result->fetch_assoc();
            
            if (password_verify($password, $siswa['password'])) {
                $_SESSION['nis'] = $siswa['nis'];
                $_SESSION['nama'] = $siswa['nama'];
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
exit();
?>
