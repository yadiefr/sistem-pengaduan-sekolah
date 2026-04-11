-- Database: pengaduan_sekolah
CREATE DATABASE IF NOT EXISTS pengaduan_sekolah;
USE pengaduan_sekolah;

-- Tabel Admin
CREATE TABLE IF NOT EXISTS admin (
    username VARCHAR(50) PRIMARY KEY,
    password VARCHAR(255) NOT NULL
);

-- Tabel Siswa
CREATE TABLE IF NOT EXISTS siswa (
    nis INT(10) PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    kelas VARCHAR(10) NOT NULL,
    password VARCHAR(255) NOT NULL
);

-- Tabel Kategori
CREATE TABLE IF NOT EXISTS kategori (
    Id_kategori INT(5) AUTO_INCREMENT PRIMARY KEY,
    ket_kategori VARCHAR(30) NOT NULL
);

-- Tabel Aspirasi
CREATE TABLE IF NOT EXISTS aspirasi (
    id_aspirasi INT(5) AUTO_INCREMENT PRIMARY KEY,
    status ENUM('Menunggu', 'Proses', 'Selesai') DEFAULT 'Menunggu',
    id_kategori INT(5) NOT NULL,
    feedback INT(5),
    FOREIGN KEY (id_kategori) REFERENCES kategori(Id_kategori) ON DELETE CASCADE
);

-- Tabel Input_Aspirasi
CREATE TABLE IF NOT EXISTS input_aspirasi (
    id_pelaporan INT(5) AUTO_INCREMENT PRIMARY KEY,
    nis INT(10) NOT NULL,
    id_kategori INT(5) NOT NULL,
    lokasi VARCHAR(50) NOT NULL,
    ket VARCHAR(50) NOT NULL,
    FOREIGN KEY (nis) REFERENCES siswa(nis) ON DELETE CASCADE,
    FOREIGN KEY (id_kategori) REFERENCES kategori(Id_kategori) ON DELETE CASCADE
);

-- Insert data default admin
INSERT INTO admin (username, password) VALUES 
('admin', '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'); -- password: password

-- Insert data kategori
INSERT INTO kategori (ket_kategori) VALUES 
('Fasilitas Kelas'),
('Kebersihan'),
('Keamanan'),
('Kantin'),
('Toilet'),
('Perpustakaan'),
('Lapangan Olahraga'),
('Lainnya');
