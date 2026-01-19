<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Siswa - Sistem Pengaduan Sekolah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Daftar Akun Siswa</h1>
            <h2>Sistem Pengaduan Sekolah</h2>
            
            <?php
            session_start();
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            ?>
            
            <form method="POST" action="process/register_process.php">
                <div class="form-group">
                    <label for="nis">NIS: <span class="required">*</span></label>
                    <input type="number" name="nis" id="nis" placeholder="Masukkan NIS" required>
                </div>
                
                <div class="form-group">
                    <label for="nama">Nama Lengkap: <span class="required">*</span></label>
                    <input type="text" name="nama" id="nama" placeholder="Masukkan nama lengkap" required>
                </div>
                
                <div class="form-group">
                    <label for="kelas">Kelas: <span class="required">*</span></label>
                    <input type="text" name="kelas" id="kelas" placeholder="Contoh: XII RPL 1" required>
                </div>
                
                <div class="form-group">
                    <label for="password">Password: <span class="required">*</span></label>
                    <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                </div>
                
                <div class="form-group">
                    <label for="password_confirm">Konfirmasi Password: <span class="required">*</span></label>
                    <input type="password" name="password_confirm" id="password_confirm" placeholder="Ulangi password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Daftar</button>
                <a href="login.php" class="btn btn-secondary" style="width: 100%; margin-top: 10px; text-align: center;">
                    Sudah Punya Akun? Login
                </a>
            </form>
        </div>
    </div>
</body>
</html>
