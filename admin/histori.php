<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

// Kompatibilitas untuk database yang belum memiliki kolom nama di tabel siswa.
$check_nama_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'nama'");
$has_nama_column = $check_nama_column && $check_nama_column->num_rows > 0;

// Kompatibilitas untuk database yang struktur tabel aspirasi belum sinkron.
$has_asp_nis = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'nis'")->num_rows > 0);
$has_asp_tanggal_lapor = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'tanggal_lapor'")->num_rows > 0);
$has_asp_tanggal_selesai = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'tanggal_selesai'")->num_rows > 0);
$has_asp_id_kategori = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'id_kategori'")->num_rows > 0);
$has_asp_lokasi = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'lokasi'")->num_rows > 0);
$has_asp_feedback = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'feedback'")->num_rows > 0);
$has_asp_status = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'status'")->num_rows > 0);

$nama_select = "'-' AS nama_siswa";
$nis_select = $has_asp_nis ? "a.nis" : "'-' AS nis";
$tanggal_lapor_select = $has_asp_tanggal_lapor ? "a.tanggal_lapor" : "NULL AS tanggal_lapor";
$tanggal_selesai_select = $has_asp_tanggal_selesai ? "a.tanggal_selesai" : "NULL AS tanggal_selesai";
$lokasi_select = $has_asp_lokasi ? "a.lokasi" : "'-' AS lokasi";
$feedback_select = $has_asp_feedback ? "a.feedback" : "'' AS feedback";
$kategori_select = "'-' AS ket_kategori";

$join_siswa = "";
if ($has_asp_nis) {
    $join_siswa = " LEFT JOIN siswa s ON a.nis = s.nis";
    $nama_select = $has_nama_column ? "COALESCE(s.nama, CAST(a.nis AS CHAR)) AS nama_siswa" : "CAST(a.nis AS CHAR) AS nama_siswa";
}

$join_kategori = "";
if ($has_asp_id_kategori) {
    $join_kategori = " LEFT JOIN kategori k ON a.id_kategori = k.id_kategori";
    $kategori_select = "COALESCE(k.ket_kategori, '-') AS ket_kategori";
}

$where_status = $has_asp_status ? " WHERE a.status = 'Selesai'" : "";
$order_sql = $has_asp_tanggal_selesai ? " ORDER BY a.tanggal_selesai DESC" : " ORDER BY a.id_aspirasi DESC";

$histori_sql = "SELECT a.id_aspirasi, a.status, {$tanggal_lapor_select}, {$tanggal_selesai_select}, {$nis_select}, {$nama_select}, {$kategori_select}, {$lokasi_select}, {$feedback_select}
               FROM aspirasi a{$join_siswa}{$join_kategori}{$where_status}{$order_sql}";

$histori = $conn->query($histori_sql);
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
                            <td><?php echo !empty($asp['tanggal_lapor']) ? date('d/m/Y', strtotime($asp['tanggal_lapor'])) : '-'; ?></td>
                            <td><?php echo !empty($asp['tanggal_selesai']) ? date('d/m/Y', strtotime($asp['tanggal_selesai'])) : '-'; ?></td>
                            <td><?php echo $asp['nis']; ?></td>
                            <td><?php echo $asp['nama_siswa']; ?></td>
                            <td><?php echo $asp['ket_kategori']; ?></td>
                            <td><?php echo $asp['lokasi']; ?></td>
                            <td><?php echo !empty($asp['feedback']) ? substr($asp['feedback'], 0, 50) . '...' : '-'; ?></td>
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
