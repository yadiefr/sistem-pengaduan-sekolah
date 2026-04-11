<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireSiswa();

$nis = $_SESSION['nis'];

// Cek kompatibilitas struktur tabel aspirasi agar tidak fatal jika skema belum sinkron.
$has_asp_nis = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'nis'")->num_rows > 0);
$has_asp_status = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'status'")->num_rows > 0);
$has_asp_tanggal_lapor = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'tanggal_lapor'")->num_rows > 0);
$has_asp_id_kategori = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'id_kategori'")->num_rows > 0);
$has_asp_lokasi = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'lokasi'")->num_rows > 0);
$has_asp_progres = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'progres'")->num_rows > 0);

// Statistik siswa
$total_aspirasi = 0;
$menunggu = 0;
$proses = 0;
$selesai = 0;

if ($has_asp_nis) {
    $stmt_total = $conn->prepare("SELECT COUNT(*) as total FROM aspirasi WHERE nis = ?");
    $stmt_total->bind_param("i", $nis);
    $stmt_total->execute();
    $total_aspirasi = $stmt_total->get_result()->fetch_assoc()['total'];

    if ($has_asp_status) {
        $stmt_status = $conn->prepare("SELECT
                SUM(CASE WHEN status = 'Menunggu' THEN 1 ELSE 0 END) AS menunggu,
                SUM(CASE WHEN status = 'Proses' THEN 1 ELSE 0 END) AS proses,
                SUM(CASE WHEN status = 'Selesai' THEN 1 ELSE 0 END) AS selesai
            FROM aspirasi
            WHERE nis = ?");
        $stmt_status->bind_param("i", $nis);
        $stmt_status->execute();
        $status_data = $stmt_status->get_result()->fetch_assoc();
        $menunggu = (int) ($status_data['menunggu'] ?? 0);
        $proses = (int) ($status_data['proses'] ?? 0);
        $selesai = (int) ($status_data['selesai'] ?? 0);
    }
}

// Aspirasi terbaru
$kategori_select = $has_asp_id_kategori ? "COALESCE(k.ket_kategori, '-') AS ket_kategori" : "'-' AS ket_kategori";
$tanggal_select = $has_asp_tanggal_lapor ? "a.tanggal_lapor" : "NULL AS tanggal_lapor";
$lokasi_select = $has_asp_lokasi ? "a.lokasi" : "'-' AS lokasi";
$progres_select = $has_asp_progres ? "a.progres" : "NULL AS progres";

$join_kategori = $has_asp_id_kategori ? " LEFT JOIN kategori k ON a.id_kategori = k.id_kategori" : "";
$where_nis = $has_asp_nis ? " WHERE a.nis = ?" : " WHERE 1 = 0";
$order_sql = $has_asp_tanggal_lapor ? " ORDER BY a.tanggal_lapor DESC" : " ORDER BY a.id_aspirasi DESC";

$aspirasi_sql = "SELECT a.id_aspirasi, a.status, {$tanggal_select}, {$kategori_select}, {$lokasi_select}, {$progres_select}
                FROM aspirasi a{$join_kategori}{$where_nis}{$order_sql}
                LIMIT 5";

$stmt_aspirasi = $conn->prepare($aspirasi_sql);
if ($has_asp_nis) {
    $stmt_aspirasi->bind_param("i", $nis);
}
$stmt_aspirasi->execute();
$aspirasi_list = $stmt_aspirasi->get_result();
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
                            <td><?php echo !empty($asp['tanggal_lapor']) ? date('d/m/Y', strtotime($asp['tanggal_lapor'])) : '-'; ?></td>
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
