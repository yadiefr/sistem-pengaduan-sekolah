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
$has_asp_id_kategori = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'id_kategori'")->num_rows > 0);
$has_asp_lokasi = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'lokasi'")->num_rows > 0);

$nama_select = "'-' AS nama_siswa";
$kelas_select = "'-' AS kelas";
$nis_select = $has_asp_nis ? "a.nis" : "'-' AS nis";
$tanggal_select = $has_asp_tanggal_lapor ? "a.tanggal_lapor" : "NULL AS tanggal_lapor";
$lokasi_select = $has_asp_lokasi ? "a.lokasi" : "'-' AS lokasi";
$kategori_select = "'-' AS ket_kategori";

$join_siswa = "";
if ($has_asp_nis) {
    $join_siswa = " LEFT JOIN siswa s ON a.nis = s.nis";
    $nama_select = $has_nama_column ? "COALESCE(s.nama, CAST(a.nis AS CHAR)) AS nama_siswa" : "CAST(a.nis AS CHAR) AS nama_siswa";
    $kelas_select = "COALESCE(s.kelas, '-') AS kelas";
}

$join_kategori = "";
if ($has_asp_id_kategori) {
    $join_kategori = " LEFT JOIN kategori k ON a.id_kategori = k.id_kategori";
    $kategori_select = "COALESCE(k.ket_kategori, '-') AS ket_kategori";
}

$order_sql = $has_asp_tanggal_lapor ? " ORDER BY a.tanggal_lapor DESC" : " ORDER BY a.id_aspirasi DESC";

$aspirasi_sql = "SELECT a.id_aspirasi, a.status, {$tanggal_select}, {$nis_select}, {$nama_select}, {$kelas_select}, {$kategori_select}, {$lokasi_select}
                FROM aspirasi a{$join_siswa}{$join_kategori}{$order_sql}";

$aspirasi_list = $conn->query($aspirasi_sql);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>List Aspirasi - Sistem Pengaduan Sekolah</title>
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
            <h1>Semua Aspirasi</h1>
            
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
                            <th>ID</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Nama</th>
                            <th>Kelas</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        while($asp = $aspirasi_list->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $asp['id_aspirasi']; ?></td>
                            <td><?php echo !empty($asp['tanggal_lapor']) ? date('d/m/Y', strtotime($asp['tanggal_lapor'])) : '-'; ?></td>
                            <td><?php echo $asp['nis']; ?></td>
                            <td><?php echo $asp['nama_siswa']; ?></td>
                            <td><?php echo $asp['kelas']; ?></td>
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
                                <a href="detail_aspirasi.php?id=<?php echo $asp['id_aspirasi']; ?>" 
                                   class="btn btn-sm btn-primary">Detail</a>
                                <a href="../process/delete_aspirasi.php?id=<?php echo $asp['id_aspirasi']; ?>" 
                                   class="btn btn-sm btn-secondary"
                                   onclick="return confirm('Yakin ingin menghapus aspirasi ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
</body>
</html>
