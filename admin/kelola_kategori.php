<?php
require_once '../config/database.php';
require_once '../config/session.php';
requireAdmin();

// Handle delete
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $id = $_GET['id'];
    
    // Cek apakah kategori sedang digunakan
    $check = $conn->query("SELECT COUNT(*) as total FROM aspirasi WHERE id_kategori = $id")->fetch_assoc();
    
    if ($check['total'] > 0) {
        $_SESSION['error'] = "Kategori tidak dapat dihapus karena masih digunakan pada aspirasi!";
    } else {
        $conn->query("DELETE FROM kategori WHERE id_kategori = $id");
        $_SESSION['success'] = "Kategori berhasil dihapus!";
    }
    header("Location: kelola_kategori.php");
    exit();
}

// Ambil data kategori
$kategori_list = $conn->query("SELECT k.Id_kategori AS id_kategori, k.ket_kategori, COUNT(a.id_aspirasi) as total_aspirasi 
                               FROM kategori k 
                               LEFT JOIN aspirasi a ON k.id_kategori = a.id_kategori 
                               GROUP BY k.Id_kategori, k.ket_kategori 
                               ORDER BY k.Id_kategori ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Kategori - Sistem Pengaduan Sekolah</title>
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
                <li><a href="histori.php">Histori Aspirasi</a></li>
                <li><a href="kelola_kategori.php" class="active">Kelola Kategori</a></li>
                <li><a href="../process/logout.php" class="logout">Logout</a></li>
            </ul>
        </nav>
        
        <main class="content">
            <h1>Kelola Kategori Pengaduan</h1>
            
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
            
            <!-- Form Tambah Kategori -->
            <div class="form-container">
                <h3>Tambah Kategori Baru</h3>
                <form method="POST" action="../process/kategori_process.php">
                    <input type="hidden" name="action" value="add">
                    <div class="form-group">
                        <label for="ket_kategori">Nama Kategori: <span class="required">*</span></label>
                        <input type="text" name="ket_kategori" id="ket_kategori" 
                               placeholder="Contoh: Fasilitas Kelas" required>
                    </div>
                    <button type="submit" class="btn btn-primary">Tambah Kategori</button>
                </form>
            </div>
            
            <!-- Tabel Kategori -->
            <div class="table-container">
                <h3>Daftar Kategori</h3>
                <table>
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>ID</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Aspirasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $no = 1;
                        if ($kategori_list->num_rows > 0):
                            while($kat = $kategori_list->fetch_assoc()): 
                        ?>
                        <tr>
                            <td><?php echo $no++; ?></td>
                            <td><?php echo $kat['id_kategori']; ?></td>
                            <td><?php echo $kat['ket_kategori']; ?></td>
                            <td><?php echo $kat['total_aspirasi']; ?></td>
                            <td>
                                <button onclick="editKategori(<?php echo $kat['id_kategori']; ?>, '<?php echo addslashes($kat['ket_kategori']); ?>')" 
                                        class="btn btn-sm btn-primary">Edit</button>
                                <a href="kelola_kategori.php?action=delete&id=<?php echo $kat['id_kategori']; ?>" 
                                   class="btn btn-sm btn-secondary"
                                   onclick="return confirm('Yakin ingin menghapus kategori ini?')">Hapus</a>
                            </td>
                        </tr>
                        <?php 
                            endwhile;
                        else:
                        ?>
                        <tr>
                            <td colspan="5" style="text-align: center;">Tidak ada kategori</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </main>
    </div>
    
    <!-- Modal Edit Kategori -->
    <div id="editModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.5); z-index: 1000;">
        <div style="background: white; width: 500px; margin: 100px auto; padding: 30px; border-radius: 10px;">
            <h3>Edit Kategori</h3>
            <form method="POST" action="../process/kategori_process.php">
                <input type="hidden" name="action" value="edit">
                <input type="hidden" name="id_kategori" id="edit_id">
                <div class="form-group">
                    <label for="edit_ket_kategori">Nama Kategori: <span class="required">*</span></label>
                    <input type="text" name="ket_kategori" id="edit_ket_kategori" required>
                </div>
                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">Update</button>
                    <button type="button" onclick="closeModal()" class="btn btn-secondary">Batal</button>
                </div>
            </form>
        </div>
    </div>
    
    <script>
        function editKategori(id, nama) {
            document.getElementById('edit_id').value = id;
            document.getElementById('edit_ket_kategori').value = nama;
            document.getElementById('editModal').style.display = 'block';
        }
        
        function closeModal() {
            document.getElementById('editModal').style.display = 'none';
        }
        
        // Close modal when clicking outside
        window.onclick = function(event) {
            var modal = document.getElementById('editModal');
            if (event.target == modal) {
                closeModal();
            }
        }
    </script>
</body>
</html>
