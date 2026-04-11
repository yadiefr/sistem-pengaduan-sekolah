<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

$id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

// Kompatibilitas untuk database yang belum memiliki kolom nama di tabel siswa.
$check_nama_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'nama'");
$has_nama_column = $check_nama_column && $check_nama_column->num_rows > 0;
$nama_select = $has_nama_column ? "s.nama AS nama_siswa" : "CAST(s.nis AS CHAR) AS nama_siswa";

$aspirasi = $conn->query("SELECT a.*, {$nama_select}, s.kelas, s.nis, k.ket_kategori 
                          FROM aspirasi a 
                          JOIN siswa s ON a.nis = s.nis 
                          JOIN kategori k ON a.id_kategori = k.id_kategori 
                          WHERE a.id_aspirasi = $id")->fetch_assoc();

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $status = $_POST['status'];
    $feedback = $_POST['feedback'];
    $progres = $_POST['progres'];
    
    if ($status == 'Selesai') {
        $tanggal_selesai = date('Y-m-d H:i:s');
        $stmt = $conn->prepare("UPDATE aspirasi SET status=?, feedback=?, progres=?, tanggal_selesai=? WHERE id_aspirasi=?");
        $stmt->bind_param("ssssi", $status, $feedback, $progres, $tanggal_selesai, $id);
    } else {
        // Status Menunggu atau Proses, set tanggal_selesai menjadi NULL
        $stmt = $conn->prepare("UPDATE aspirasi SET status=?, feedback=?, progres=?, tanggal_selesai=NULL WHERE id_aspirasi=?");
        $stmt->bind_param("sssi", $status, $feedback, $progres, $id);
    }
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Data berhasil diupdate!";
        header("Location: list_aspirasi.php");
        exit();
    }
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
                <h2>Admin Panel</h2>
                <p>Selamat datang, <?php echo $_SESSION['username']; ?></p>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="list_aspirasi.php" class="active">List Aspirasi</a></li>
                <li><a href="histori.php">Histori Aspirasi</a></li>
                <li><a href="kelola_kategori.php">Kelola Kategori</a></li>
                <li><a href="../process/logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>
        
        <main class="content">
            <h1>Detail Aspirasi</h1>
            
            <?php
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            ?>
            
            <div class="detail-container">
                <div class="detail-section">
                    <h3>Informasi Pelapor</h3>
                    <table class="detail-table">
                        <tr>
                            <td><strong>NIS</strong></td>
                            <td><?php echo $aspirasi['nis']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Nama</strong></td>
                            <td><?php echo $aspirasi['nama_siswa']; ?></td>
                        </tr>
                        <tr>
                            <td><strong>Kelas</strong></td>
                            <td><?php echo $aspirasi['kelas']; ?></td>
                        </tr>
                    </table>
                </div>
                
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
                        <tr>
                            <td><strong>Status</strong></td>
                            <td>
                                <span class="badge badge-<?php 
                                    echo $aspirasi['status'] == 'Menunggu' ? 'warning' : 
                                        ($aspirasi['status'] == 'Proses' ? 'info' : 'success'); 
                                ?>">
                                    <?php echo $aspirasi['status']; ?>
                                </span>
                            </td>
                        </tr>
                        <?php if ($aspirasi['tanggal_selesai']): ?>
                        <tr>
                            <td><strong>Tanggal Selesai</strong></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($aspirasi['tanggal_selesai'])); ?></td>
                        </tr>
                        <?php endif; ?>
                    </table>
                </div>
                
                <div class="detail-section">
                    <h3>Update Status & Feedback</h3>
                    <form method="POST" action="">
                        <div class="form-group">
                            <label for="status">Status Penyelesaian:</label>
                            <select name="status" id="status" required>
                                <option value="Menunggu" <?php echo $aspirasi['status'] == 'Menunggu' ? 'selected' : ''; ?>>Menunggu</option>
                                <option value="Proses" <?php echo $aspirasi['status'] == 'Proses' ? 'selected' : ''; ?>>Proses</option>
                                <option value="Selesai" <?php echo $aspirasi['status'] == 'Selesai' ? 'selected' : ''; ?>>Selesai</option>
                            </select>
                        </div>
                        
                        <div class="form-group">
                            <label for="progres">Progres Perbaikan:</label>
                            <textarea name="progres" id="progres" rows="4" placeholder="Masukkan progres perbaikan..."><?php echo $aspirasi['progres']; ?></textarea>
                        </div>
                        
                        <div class="form-group">
                            <label for="feedback">Umpan Balik:</label>
                            <textarea name="feedback" id="feedback" rows="4" placeholder="Masukkan umpan balik..."><?php echo $aspirasi['feedback']; ?></textarea>
                        </div>
                        
                        <div class="form-actions">
                            <button type="submit" class="btn btn-primary">Update</button>
                            <a href="list_aspirasi.php" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
