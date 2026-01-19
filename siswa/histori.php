<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireSiswa();

$nis = $_SESSION['nis'];

$histori = $conn->query("SELECT a.*, k.ket_kategori 
                         FROM aspirasi a 
                         JOIN kategori k ON a.id_kategori = k.id_kategori 
                         WHERE a.nis = '$nis' 
                         ORDER BY a.tanggal_lapor DESC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Histori Aspirasi - Sistem Pengaduan Sekolah</title>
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
            <h1>Histori Aspirasi Saya</h1>
            
            <?php
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            ?>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Lapor</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Status</th>
                            <th>Progres</th>
                            <th>Feedback</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if ($histori->num_rows > 0):
                            while($asp = $histori->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo date('d/m/Y H:i', strtotime($asp['tanggal_lapor'])); ?></td>
                            <td><?php echo $asp['ket_kategori']; ?></td>
                            <td><?php echo $asp['lokasi']; ?></td>
                            <td><?php echo substr($asp['keterangan'], 0, 30); ?>...</td>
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
                                    echo '<span class="badge badge-info">Ada</span>';
                                } else {
                                    echo '<span class="badge badge-secondary">Belum</span>';
                                }
                                ?>
                            </td>
                            <td>
                                <?php 
                                if ($asp['feedback']) {
                                    echo '<span class="badge badge-success">Ada</span>';
                                } else {
                                    echo '<span class="badge badge-secondary">Belum</span>';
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
                            <td colspan="9" style="text-align: center;">
                                Belum ada histori aspirasi. <a href="input_aspirasi.php">Input aspirasi baru</a>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
