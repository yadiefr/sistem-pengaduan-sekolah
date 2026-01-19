<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireSiswa();

$nis = $_SESSION['nis'];

// Statistik siswa
$total_aspirasi = $conn->query("SELECT COUNT(*) as total FROM aspirasi WHERE nis='$nis'")->fetch_assoc()['total'];
$menunggu = $conn->query("SELECT COUNT(*) as total FROM aspirasi WHERE nis='$nis' AND status='Menunggu'")->fetch_assoc()['total'];
$proses = $conn->query("SELECT COUNT(*) as total FROM aspirasi WHERE nis='$nis' AND status='Proses'")->fetch_assoc()['total'];
$selesai = $conn->query("SELECT COUNT(*) as total FROM aspirasi WHERE nis='$nis' AND status='Selesai'")->fetch_assoc()['total'];

// Aspirasi terbaru
$aspirasi_list = $conn->query("SELECT a.*, k.ket_kategori 
                               FROM aspirasi a 
                               JOIN kategori k ON a.id_kategori = k.id_kategori 
                               WHERE a.nis = '$nis' 
                               ORDER BY a.tanggal_lapor DESC 
                               LIMIT 5");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Siswa - Sistem Pengaduan Sekolah</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="input_aspirasi.php">Input Aspirasi</a></li>
                <li><a href="histori.php">Histori Aspirasi</a></li>
                <li><a href="../process/logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>
        
        <main class="content">
            <h1>Dashboard Siswa</h1>
            
            <?php
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            ?>
            
            <!-- Statistik -->
            <div class="stats-container">
                <div class="stat-card">
                    <h3>Total Aspirasi</h3>
                    <p class="stat-number"><?php echo $total_aspirasi; ?></p>
                </div>
                <div class="stat-card stat-warning">
                    <h3>Menunggu</h3>
                    <p class="stat-number"><?php echo $menunggu; ?></p>
                </div>
                <div class="stat-card stat-info">
                    <h3>Proses</h3>
                    <p class="stat-number"><?php echo $proses; ?></p>
                </div>
                <div class="stat-card stat-success">
                    <h3>Selesai</h3>
                    <p class="stat-number"><?php echo $selesai; ?></p>
                </div>
            </div>
            
            <!-- Aspirasi Terbaru -->
            <div class="table-container">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                    <h3>Aspirasi Terbaru</h3>
                    <a href="input_aspirasi.php" class="btn btn-primary">+ Input Aspirasi Baru</a>
                </div>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Progres</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if ($aspirasi_list->num_rows > 0):
                            while($asp = $aspirasi_list->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo date('d/m/Y', strtotime($asp['tanggal_lapor'])); ?></td>
                            <td><?php echo $asp['ket_kategori']; ?></td>
                            <td><?php echo $asp['lokasi']; ?></td>
                            <td>
                                <span class="badge badge-<?php 
                                    echo $asp['status'] == 'Menunggu' ? 'warning' : 
                                        ($asp['status'] == 'Proses' ? 'info' : 'success'); 
                                ?>">
                                    <?php echo $asp['status']; ?>
                                </span>
                            </td>
                            <td>
                                <?php 
                                if ($asp['progres']) {
                                    echo substr($asp['progres'], 0, 40) . '...';
                                } else {
                                    echo '<em>Belum ada progres</em>';
                                }
                                ?>
                            </td>
                            <td>
                                <a href="detail_aspirasi.php?id=<?php echo $asp['id_aspirasi']; ?>" 
                                   class="btn btn-sm btn-primary">Detail</a>
                                <?php if ($asp['status'] == 'Menunggu'): ?>
                                <a href="edit_aspirasi.php?id=<?php echo $asp['id_aspirasi']; ?>" 
                                   class="btn btn-sm btn-secondary">Edit</a>
                                <?php else: ?>
                                <span class="btn btn-sm btn-secondary btn-disabled" 
                                      style="cursor: not-allowed; opacity: 0.5;" 
                                      data-tooltip-line1="Tidak dapat diedit" 
                                      data-tooltip-line2="Status: <?php echo $asp['status']; ?>">Edit</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="7" style="text-align: center;">Belum ada aspirasi. <a href="input_aspirasi.php">Input aspirasi baru</a></td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
