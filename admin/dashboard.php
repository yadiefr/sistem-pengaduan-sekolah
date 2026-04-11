<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

// Statistik
$total_aspirasi = $conn->query("SELECT COUNT(*) as total FROM aspirasi")->fetch_assoc()['total'];
$menunggu = $conn->query("SELECT COUNT(*) as total FROM aspirasi WHERE status='Menunggu'")->fetch_assoc()['total'];
$proses = $conn->query("SELECT COUNT(*) as total FROM aspirasi WHERE status='Proses'")->fetch_assoc()['total'];
$selesai = $conn->query("SELECT COUNT(*) as total FROM aspirasi WHERE status='Selesai'")->fetch_assoc()['total'];

// Filter
$filter_type = isset($_GET['filter']) ? $_GET['filter'] : 'all';
$filter_value = isset($_GET['value']) ? $_GET['value'] : '';

// Cek kompatibilitas struktur tabel siswa.
$check_nama_column = $conn->query("SHOW COLUMNS FROM siswa LIKE 'nama'");
$has_nama_column = $check_nama_column && $check_nama_column->num_rows > 0;

// Cek kompatibilitas struktur tabel aspirasi.
$has_asp_nis = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'nis'")->num_rows > 0);
$has_asp_tanggal_lapor = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'tanggal_lapor'")->num_rows > 0);
$has_asp_id_kategori = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'id_kategori'")->num_rows > 0);
$has_asp_lokasi = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'lokasi'")->num_rows > 0);
$has_asp_keterangan = ($conn->query("SHOW COLUMNS FROM aspirasi LIKE 'keterangan'")->num_rows > 0);

$nama_select = "'-' AS nama_siswa";
$kelas_select = "'-' AS kelas";
$nis_select = $has_asp_nis ? "a.nis" : "'-' AS nis";
$tanggal_select = $has_asp_tanggal_lapor ? "a.tanggal_lapor" : "NULL AS tanggal_lapor";
$lokasi_select = $has_asp_lokasi ? "a.lokasi" : "'-' AS lokasi";
$keterangan_select = $has_asp_keterangan ? "a.keterangan" : "'-' AS keterangan";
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

// Query dasar
$query = "SELECT a.id_aspirasi, a.status, {$tanggal_select}, {$nis_select}, {$nama_select}, {$kelas_select}, {$kategori_select}, {$lokasi_select}, {$keterangan_select}
          FROM aspirasi a{$join_siswa}{$join_kategori}";

// Tambahkan filter
if ($filter_type == 'tanggal' && !empty($filter_value) && $has_asp_tanggal_lapor) {
    $query .= " WHERE DATE(a.tanggal_lapor) = '$filter_value'";
} elseif ($filter_type == 'bulan' && !empty($filter_value) && $has_asp_tanggal_lapor) {
    $query .= " WHERE DATE_FORMAT(a.tanggal_lapor, '%Y-%m') = '$filter_value'";
} elseif ($filter_type == 'siswa' && !empty($filter_value) && $has_asp_nis) {
    $query .= " WHERE a.nis = '$filter_value'";
}

$query .= $has_asp_tanggal_lapor ? " ORDER BY a.tanggal_lapor DESC" : " ORDER BY a.id_aspirasi DESC";
$aspirasi_list = $conn->query($query);

// List siswa untuk filter
$siswa_filter_query = $has_nama_column
    ? "SELECT nis, nama FROM siswa ORDER BY nama"
    : "SELECT nis, CAST(nis AS CHAR) AS nama FROM siswa ORDER BY nis";
$siswa_list = $conn->query($siswa_filter_query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - Sistem Pengaduan Sekolah</title>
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
                <li><a href="dashboard.php" class="active">Dashboard</a></li>
                <li><a href="list_aspirasi.php">List Aspirasi</a></li>
                <li><a href="histori.php">Histori Aspirasi</a></li>
                <li><a href="kelola_kategori.php">Kelola Kategori</a></li>
                <li><a href="../process/logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>
        
        <main class="content">
            <h1>Dashboard Admin</h1>
            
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
            
            <!-- Filter -->
            <div class="filter-section">
                <h3>Filter Aspirasi</h3>
                <form method="GET" action="" class="filter-form">
                    <div class="form-row">
                        <select name="filter" id="filter" onchange="changeFilter()">
                            <option value="all" <?php echo $filter_type == 'all' ? 'selected' : ''; ?>>Semua</option>
                            <option value="tanggal" <?php echo $filter_type == 'tanggal' ? 'selected' : ''; ?>>Per Tanggal</option>
                            <option value="bulan" <?php echo $filter_type == 'bulan' ? 'selected' : ''; ?>>Per Bulan</option>
                            <option value="siswa" <?php echo $filter_type == 'siswa' ? 'selected' : ''; ?>>Per Siswa</option>
                        </select>
                        
                        <input type="date" name="value" id="filter-tanggal" 
                               value="<?php echo $filter_value; ?>"
                               style="display: <?php echo $filter_type == 'tanggal' ? 'block' : 'none'; ?>;">
                        
                        <input type="month" name="value" id="filter-bulan" 
                               value="<?php echo $filter_value; ?>"
                               style="display: <?php echo $filter_type == 'bulan' ? 'block' : 'none'; ?>;">
                        
                        <select name="value" id="filter-siswa" 
                                style="display: <?php echo $filter_type == 'siswa' ? 'block' : 'none'; ?>;">
                            <option value="">-- Pilih Siswa --</option>
                            <?php while($siswa = $siswa_list->fetch_assoc()): ?>
                                <option value="<?php echo $siswa['nis']; ?>" 
                                        <?php echo $filter_value == $siswa['nis'] ? 'selected' : ''; ?>>
                                    <?php echo $siswa['nama']; ?>
                                </option>
                            <?php endwhile; ?>
                        </select>
                        
                        <button type="submit" class="btn btn-primary">Filter</button>
                        <?php if($filter_type != 'all'): ?>
                            <a href="dashboard.php" class="btn btn-secondary">Reset</a>
                        <?php endif; ?>
                    </div>
                </form>
            </div>
            
            <!-- Tabel Aspirasi -->
            <div class="table-container">
                <h3>Daftar Aspirasi</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>NIS</th>
                            <th>Nama Siswa</th>
                            <th>Kelas</th>
                            <th>Kategori</th>
                            <th>Lokasi</th>
                            <th>Keterangan</th>
                            <th>Status</th>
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
                            <td><?php echo !empty($asp['tanggal_lapor']) ? date('d/m/Y H:i', strtotime($asp['tanggal_lapor'])) : '-'; ?></td>
                            <td><?php echo $asp['nis']; ?></td>
                            <td><?php echo $asp['nama_siswa']; ?></td>
                            <td><?php echo $asp['kelas']; ?></td>
                            <td><?php echo $asp['ket_kategori']; ?></td>
                            <td><?php echo $asp['lokasi']; ?></td>
                            <td><?php echo $asp['keterangan']; ?></td>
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
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="10" style="text-align: center;">Tidak ada data</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <script>
        function changeFilter() {
            const filter = document.getElementById('filter').value;
            document.getElementById('filter-tanggal').style.display = filter === 'tanggal' ? 'block' : 'none';
            document.getElementById('filter-bulan').style.display = filter === 'bulan' ? 'block' : 'none';
            document.getElementById('filter-siswa').style.display = filter === 'siswa' ? 'block' : 'none';
            
            // Set required attribute
            document.getElementById('filter-tanggal').required = filter === 'tanggal';
            document.getElementById('filter-bulan').required = filter === 'bulan';
            document.getElementById('filter-siswa').required = filter === 'siswa';
        }
    </script>
</body>
</html>
