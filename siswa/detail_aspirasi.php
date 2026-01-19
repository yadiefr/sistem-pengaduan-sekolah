<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireSiswa();

$nis = $_SESSION['nis'];
$id = $_GET['id'];

$aspirasi = $conn->query("SELECT a.*, k.ket_kategori 
                          FROM aspirasi a 
                          JOIN kategori k ON a.id_kategori = k.id_kategori 
                          WHERE a.id_aspirasi = $id AND a.nis = '$nis'")->fetch_assoc();

if (!$aspirasi) {
    header("Location: dashboard.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detail Aspirasi - Sistem Pengaduan Sekolah</title>
    <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>
    <div class="container">
        <nav class="sidebar">
            <div class="sidebar-header">
                <h2>Portal Siswa</h2>
                <p><?php echo $_SESSION['nama']; ?></p>
                <p class="small"><?php echo $_SESSION['kelas']; ?> - NIS: <?php echo $_SESSION['nis']; ?></p>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="input_aspirasi.php">Input Aspirasi</a></li>
                <li><a href="histori.php">Histori Aspirasi</a></li>
                <li><a href="../process/logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>
        
        <main class="content">
            <h1>Detail Aspirasi</h1>
            
            <div class="detail-container">
                <div class="detail-section">
                    <h3>Informasi Aspirasi</h3>
                    <table class="detail-table">
                        <tr>
                            <td><strong>ID Aspirasi</strong></td>
                            <td><?php echo $aspirasi['id_aspirasi']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Lapor</strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($aspirasi['tanggal_lapor'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Kategori</strong></td>
                            <td><?php echo $aspirasi['ket_kategori']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Lokasi</strong></td>
                            <td><?php echo $aspirasi['lokasi']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Keterangan</strong></td>
                            <td><?php echo $aspirasi['keterangan']; ?></td>
                        </tr>
                    </table>
                </div>
                
                <div class="detail-section">
                    <h3>Status Penyelesaian</h3>
                    <div class="status-box">
                        <span class="badge badge-large badge-<?php 
                            echo $aspirasi['status'] == 'Menunggu' ? 'warning' : 
                                ($aspirasi['status'] == 'Proses' ? 'info' : 'success'); 
                        ?>">
                            <?php echo $aspirasi['status']; ?>
                        </span>
                        <?php if ($aspirasi['tanggal_selesai']): ?>
                            <p class="status-date">Diselesaikan pada: <?php echo date('d/m/Y H:i', strtotime($aspirasi['tanggal_selesai'])); ?></p>
                        <?php endif; ?>
                    </div>
                </div>
                
                <?php if ($aspirasi['progres']): ?>
                <div class="detail-section">
                    <h3>Progres Perbaikan</h3>
                    <div class="content-box">
                        <p><?php echo nl2br($aspirasi['progres']); ?></p>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if ($aspirasi['feedback']): ?>
                <div class="detail-section">
                    <h3>Umpan Balik</h3>
                    <div class="content-box feedback-box">
                        <p><?php echo nl2br($aspirasi['feedback']); ?></p>
                    </div>
                </div>
                <?php endif; ?>
                
                <?php if (!$aspirasi['progres'] && !$aspirasi['feedback']): ?>
                <div class="info-box">
                    <p><em>Belum ada progres atau umpan balik dari admin. Silakan cek kembali nanti.</em></p>
                </div>
                <?php endif; ?>
                
                <div class="form-actions">
                    <a href="dashboard.php" class="btn btn-primary">Kembali ke Dashboard</a>
                    <a href="histori.php" class="btn btn-secondary">Lihat Histori</a>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
