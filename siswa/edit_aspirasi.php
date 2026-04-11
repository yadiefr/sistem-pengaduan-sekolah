<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireSiswa();

$nis = $_SESSION['nis'];
$id = $_GET['id'];

// Ambil data aspirasi (hanya yang status Menunggu dan milik siswa ini)
$aspirasi = $conn->query("SELECT a.*, k.ket_kategori 
                          FROM aspirasi a 
                          JOIN kategori k ON a.id_kategori = k.id_kategori 
                          WHERE a.id_aspirasi = $id AND a.nis = '$nis' AND a.status = 'Menunggu'")->fetch_assoc();

if (!$aspirasi) {
    $_SESSION['error'] = "Aspirasi tidak ditemukan atau tidak dapat diedit!";
    header("Location: histori.php");
    exit();
}

// Ambil kategori
$kategori_list = $conn->query("SELECT Id_kategori AS id_kategori, ket_kategori FROM kategori ORDER BY ket_kategori");

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_kategori = $_POST['id_kategori'];
    $lokasi = $_POST['lokasi'];
    $keterangan = $_POST['keterangan'];
    
    $stmt = $conn->prepare("UPDATE aspirasi SET id_kategori=?, lokasi=?, keterangan=? WHERE id_aspirasi=? AND nis=?");
    $stmt->bind_param("issii", $id_kategori, $lokasi, $keterangan, $id, $nis);
    
    if ($stmt->execute()) {
        $_SESSION['success'] = "Aspirasi berhasil diupdate!";
        header("Location: histori.php");
        exit();
    } else {
        $error = "Gagal mengupdate aspirasi!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Aspirasi - Sistem Pengaduan Sekolah</title>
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
                <li><a href="histori.php" class="active">Histori Aspirasi</a></li>
                <li><a href="../process/logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>
        
        <main class="content">
            <h1>Edit Aspirasi</h1>
            
            <?php if (isset($error)): ?>
                <div class="alert alert-error"><?php echo $error; ?></div>
            <?php endif; ?>
            
            <div class="info-box" style="margin-bottom: 20px;">
                <p><strong>Catatan:</strong> Anda hanya dapat mengedit aspirasi yang masih berstatus "Menunggu"</p>
            </div>
            
            <div class="form-container">
                <form method="POST" action="">
                    <div class="form-group">
                        <label for="id_kategori">Kategori Pengaduan: <span class="required">*</span></label>
                        <select name="id_kategori" id="id_kategori" required>
                            <option value="">-- Pilih Kategori --</option>
                            <?php while($kat = $kategori_list->fetch_assoc()): ?>
                                <option value="<?php echo $kat['id_kategori']; ?>" 
                                        <?php echo $kat['id_kategori'] == $aspirasi['id_kategori'] ? 'selected' : ''; ?>>
                                    <?php echo $kat['ket_kategori']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                    </div>
                    
                    <div class="form-group">
                        <label for="lokasi">Lokasi: <span class="required">*</span></label>
                        <input type="text" name="lokasi" id="lokasi" 
                               value="<?php echo htmlspecialchars($aspirasi['lokasi']); ?>"
                               placeholder="Contoh: Ruang Kelas XII RPL 1" required>
                    </div>
                    
                    <div class="form-group">
                        <label for="keterangan">Keterangan/Detail Pengaduan: <span class="required">*</span></label>
                        <textarea name="keterangan" id="keterangan" rows="6" 
                                  placeholder="Jelaskan detail pengaduan Anda..." required><?php echo htmlspecialchars($aspirasi['keterangan']); ?></textarea>
                    </div>
                    
                    <div class="form-actions">
                        <button type="submit" class="btn btn-primary">Update Aspirasi</button>
                        <a href="histori.php" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </main>
    </div>
</body>
</html>
