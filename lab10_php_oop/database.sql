CREATE DATABASE IF NOT EXISTS latihan_oop;
USE latihan_oop;
CREATE TABLE IF NOT EXISTS artikel (id INT AUTO_INCREMENT PRIMARY KEY, judul VARCHAR(200) NOT NULL, isi TEXT NOT NULL);
CREATE TABLE IF NOT EXISTS users (id INT AUTO_INCREMENT PRIMARY KEY, nama VARCHAR(100) NOT NULL, email VARCHAR(150) NOT NULL UNIQUE, password_hash VARCHAR(255) NOT NULL);
-- untuk tabel lama yang belum punya role (MariaDB/XAMPP)
ALTER TABLE users ADD COLUMN IF NOT EXISTS role ENUM('admin','user') NOT NULL DEFAULT 'user';
INSERT INTO users (nama,email,password_hash,role) VALUES
('Admin','admin@demo.com','$2y$10$.gm28O7tV6eyhgJy.MPw9e.towrjjQ01/qB0LxCD8isCbWFWhg4mi','admin'),
('User','user@demo.com','$2y$10$kG1sKPyWOnWrAn57pzIkcORII19lpMTSonj4VvnRxVT6g4AhG29nm','user')
ON DUPLICATE KEY UPDATE password_hash=VALUES(password_hash), role=VALUES(role);
