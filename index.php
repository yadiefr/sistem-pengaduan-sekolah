<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Pengaduan Sekolah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Sistem Pengaduan Sekolah</h1>
            <p style="text-align: center; margin-bottom: 30px; color: #666;">
                Aplikasi untuk menyampaikan aspirasi dan pengaduan di lingkungan sekolah
            </p>
            
            <h3 style="text-align: center; margin-bottom: 20px; color: #333;">Pilih Role Login</h3>
            
            <div class="role-buttons">
                <a href="login.php?role=admin" class="role-card">
                    <h3>Admin</h3>
                </a>
                <a href="login.php?role=siswa" class="role-card">
                    <h3>Siswa</h3>
                </a>
            </div>
            
            <div style="text-align: center; margin-top: 20px;">
                <a href="daftar.php" class="btn btn-secondary" style="width: 100%;">
                    Daftar Akun Siswa Baru
                </a>
            </div>
        </div>
    </div>
</body>
</html>
