<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Sistem Pengaduan Sekolah</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <?php
    session_start();
    
    // Ambil role dari parameter URL
    $role = isset($_GET['role']) ? $_GET['role'] : '';
    $login_type = ($role == 'admin' || $role == 'siswa') ? $role : '';
    
    // Jika tidak ada role, redirect ke index.php
    if (empty($login_type)) {
        header("Location: index.php");
        exit();
    }
    ?>
    
    <div class="login-container">
        <div class="login-box">
            <h1>Sistem Pengaduan Sekolah</h1>
            <h2>
                <?php 
                if ($login_type == 'admin') {
                    echo 'Login sebagai Admin';
                } elseif ($login_type == 'siswa') {
                    echo 'Login sebagai Siswa';
                } else {
                    echo 'Login';
                }
                ?>
            </h2>
            
            <?php
            if (isset($_SESSION['error'])) {
                echo '<div class="alert alert-error">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            if (isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            ?>
            
            <form method="POST" action="process/login_process.php">
                <input type="hidden" name="login_type" value="<?php echo $login_type; ?>">
                
                <?php if ($login_type == 'admin'): ?>
                <div class="form-group">
                    <label for="username">Username:</label>
                    <input type="text" name="username" id="username" placeholder="Masukkan username" required autofocus>
                </div>
                <?php elseif ($login_type == 'siswa'): ?>
                <div class="form-group">
                    <label for="nis">NIS:</label>
                    <input type="text" name="nis" id="nis" placeholder="Masukkan NIS" required autofocus>
                </div>
                <?php else: ?>
                <div class="form-group">
                    <label>Pilih Tipe Login:</label>
                    <select name="login_type" id="login_type" required onchange="changeLoginType()">
                        <option value="">-- Pilih --</option>
                        <option value="admin">Admin</option>
                        <option value="siswa">Siswa</option>
                    </select>
                </div>
                
                <div class="form-group" id="username-group" style="display: none;">
                    <label for="username">Username:</label>
                    <input type="text" name="username" id="username" placeholder="Masukkan username">
                </div>
                
                <div class="form-group" id="nis-group" style="display: none;">
                    <label for="nis">NIS:</label>
                    <input type="text" name="nis" id="nis" placeholder="Masukkan NIS">
                </div>
                <?php endif; ?>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" name="password" id="password" placeholder="Masukkan password" required>
                </div>
                
                <button type="submit" class="btn btn-primary">Login</button>
                <a href="index.php" class="btn btn-secondary" style="width: 100%; margin-top: 10px; text-align: center;">Kembali</a>
            </form>
        </div>
    </div>
    
    <?php if (!$login_type): ?>
    <script>
        function changeLoginType() {
            const loginType = document.getElementById('login_type').value;
            const usernameGroup = document.getElementById('username-group');
            const nisGroup = document.getElementById('nis-group');
            const usernameInput = document.getElementById('username');
            const nisInput = document.getElementById('nis');
            
            if (loginType === 'admin') {
                usernameGroup.style.display = 'block';
                nisGroup.style.display = 'none';
                usernameInput.required = true;
                nisInput.required = false;
                nisInput.value = '';
            } else if (loginType === 'siswa') {
                usernameGroup.style.display = 'none';
                nisGroup.style.display = 'block';
                usernameInput.required = false;
                nisInput.required = true;
                usernameInput.value = '';
            } else {
                usernameGroup.style.display = 'none';
                nisGroup.style.display = 'none';
                usernameInput.required = false;
                nisInput.required = false;
            }
        }
    </script>
    <?php endif; ?>
</body>
</html>
