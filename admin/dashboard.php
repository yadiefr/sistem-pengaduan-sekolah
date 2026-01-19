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

// Query dasar
$query = "SELECT a.*, s.nama, s.kelas, k.ket_kategori 
          FROM aspirasi a 
          JOIN siswa s ON a.nis = s.nis 
          JOIN kategori k ON a.id_kategori = k.id_kategori";

// Tambahkan filter
if ($filter_type == 'tanggal' && !empty($filter_value)) {
    $query .= " WHERE DATE(a.tanggal_lapor) = '$filter_value'";
} elseif ($filter_type == 'bulan' && !empty($filter_value)) {
    $query .= " WHERE DATE_FORMAT(a.tanggal_lapor, '%Y-%m') = '$filter_value'";
} elseif ($filter_type == 'siswa' && !empty($filter_value)) {
    $query .= " WHERE a.nis = '$filter_value'";
}

$query .= " ORDER BY a.tanggal_lapor DESC";
$aspirasi_list = $conn->query($query);

// List siswa untuk filter
$siswa_list = $conn->query("SELECT nis, nama FROM siswa ORDER BY nama");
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
                            <td><?php echo date('d/m/Y H:i', strtotime($asp['tanggal_lapor'])); ?></td>
                            <td><?php echo $asp['nis']; ?></td>
                            <td><?php echo $asp['nama']; ?></td>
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
