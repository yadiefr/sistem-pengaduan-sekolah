<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireSiswa();

$kategori_list = $conn->query("SELECT * FROM kategori ORDER BY ket_kategori");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $nis = $_SESSION['nis'];
    $id_kategori = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $keterangan = $_POST['keterangan'];
    
    $stmt = $conn->prepare("INSERT INTO aspirasi (nis, id_kategori, lokasi, keterangan) VALUES (?, ?, ?, ?)");
    $stmt->bind_param("iiss", $nis, $id_kategori, $lokasi, $keterangan);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Aspirasi berhasil diinput!";
        header("Location: dashboard.php");
        exit();
    } else {
        $error = "Gagal menginput aspirasi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Input Aspirasi - Sistem Pengaduan Sekolah</title>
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
                <li><a href="input_aspirasi.php" class="active">Input Aspirasi</a></li>
                <li><a href="histori.php">Histori Aspirasi</a></li>
                <li><a href="../process/logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>
        
        <main class="content">
            <h1>Input Aspirasi Baru</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="id_kategori">Kategori Pengaduan: <span class="required">*</span></label>
                        <select name="id_kategori" id="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while($kat = $kategori_list->fetch_assoc()): ?>
                                <option value="<?php echo $kat['id_kategori']; ?>">
                                    <?php echo $kat['ket_kategori']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="lokasi">Lokasi: <span class="required">*</span></label>
                        <input type="text" name="lokasi" id="lokasi" 
                               placeholder="Contoh: Ruang Kelas XII RPL 1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="keterangan">Keterangan/Detail Pengaduan: <span class="required">*</span></label>
                        <textarea name="keterangan" id="keterangan" rows="6" 
                                  placeholder="Jelaskan detail pengaduan Anda..." required></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Submit Aspirasi</button>
                        <a href="dashboard.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
            
            <div class="info-box">
                <h3>Informasi:</h3>
                <ul>
                    <li>Pastikan Anda mengisi semua kolom dengan lengkap dan jelas</li>
                    <li>Aspirasi akan ditinjau oleh admin</li>
                    <li>Anda dapat melihat status dan progres di menu Dashboard atau Histori</li>
                </ul>
            </div>
        </main>
    </div>
</body>
</html>
