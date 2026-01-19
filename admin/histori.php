<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

$histori = $conn->query("SELECT a.*, s.nama, s.kelas, k.ket_kategori 
                         FROM aspirasi a 
                         JOIN siswa s ON a.nis = s.nis 
                         JOIN kategori k ON a.id_kategori = k.id_kategori 
                         WHERE a.status = 'Selesai'
                         ORDER BY a.tanggal_selesai DESC");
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
                <h2>Admin Panel</h2>
                <p>Selamat datang, <?php echo $_SESSION['username']; ?></p>
            </div>
            <ul class="nav-menu">
                <li><a href="dashboard.php">Dashboard</a></li>
                <li><a href="list_aspirasi.php">List Aspirasi</a></li>
                <li><a href="histori.php" class="active">Histori Aspirasi</a></li>
                <li><a href="kelola_kategori.php">Kelola Kategori</a></li>
                <li><a href="../process/logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>
        
        <main class="content">
            <h1>Histori Aspirasi (Selesai)</h1>
            
            <div class="table-container">
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal Lapor</th>
                            <th>Tanggal Selesai</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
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
                            <td><?php echo date('d/m/Y', strtotime($asp['tanggal_lapor'])); ?></td>
                            <td><?php echo date('d/m/Y', strtotime($asp['tanggal_selesai'])); ?></td>
                            <td><?php echo $asp['nis']; ?></td>
                            <td><?php echo $asp['nama']; ?></td>
                            <td><?php echo $asp['ket_kategori']; ?></td>
                            <td><?php echo $asp['lokasi']; ?></td>
                            <td><?php echo substr($asp['feedback'], 0, 50); ?>...</td>
                            <td>
                                <a href="detail_aspirasi.php?id=<?php echo $asp['id_aspirasi']; ?>" 
                                   class="btn btn-sm btn-primary">Detail</a>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="9" style="text-align: center;">Belum ada aspirasi yang selesai</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
