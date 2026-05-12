-- ===============================
-- GUNAKAN DATABASE
-- ===============================
USE aplikasi_parkir_bertha;

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";

-- ===============================
-- tb_user
-- ===============================
CREATE TABLE IF NOT EXISTS tb_user (
    id_user INT AUTO_INCREMENT PRIMARY KEY,
    nama_lengkap VARCHAR(50),
    username VARCHAR(50),
    password VARCHAR(100),
    role ENUM('admin','petugas','owner'),
    status_aktif TINYINT(1)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_user
(id_user,nama_lengkap,username,password,role,status_aktif)
VALUES
(1,'siti','admin','admin123','admin',1),
(2,'kartika','petugas','123','petugas',1),
(3,'munawarah','owner','123','owner',1);

-- ===============================
-- tb_area_parkir
-- ===============================
CREATE TABLE IF NOT EXISTS tb_area_parkir (
    id_area INT AUTO_INCREMENT PRIMARY KEY,
    nama_area VARCHAR(50),
    kapasitas INT,
    terisi INT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_area_parkir
(id_area,nama_area,kapasitas,terisi)
VALUES
(2,'Pasar Induk',50,1),
(3,'Lapangan A.Yani',100,0);

-- ===============================
-- tb_tarif
-- ===============================
CREATE TABLE IF NOT EXISTS tb_tarif (
    id_tarif INT AUTO_INCREMENT PRIMARY KEY,
    jenis_kendaraan ENUM('motor','mobil','lainnya'),
    tarif_per_jam DECIMAL(10,0)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_tarif
(id_tarif,jenis_kendaraan,tarif_per_jam)
VALUES
(5,'motor',2000),
(6,'mobil',4000),
(7,'lainnya',5000);

-- ===============================
-- tb_kendaraan
-- ===============================
CREATE TABLE IF NOT EXISTS tb_kendaraan (
    id_kendaraan INT AUTO_INCREMENT PRIMARY KEY,
    plat_nomor VARCHAR(15),
    jenis_kendaraan VARCHAR(20),
    warna VARCHAR(20),
    pemilik VARCHAR(100),
    id_user INT,
    FOREIGN KEY (id_user) REFERENCES tb_user(id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_kendaraan
(id_kendaraan,plat_nomor,jenis_kendaraan,warna,pemilik,id_user)
VALUES
(3,'AB 1234 UG','motor','hitam','Tika',NULL),
(4,'KU 1234 UG','mobil','hitam','Bayu',NULL);

-- ===============================
-- tb_log_aktivitas
-- ===============================
CREATE TABLE IF NOT EXISTS tb_log_aktivitas (
    id_log INT AUTO_INCREMENT PRIMARY KEY,
    id_user INT,
    aktivitas VARCHAR(100),
    waktu_aktivitas DATETIME,
    FOREIGN KEY (id_user) REFERENCES tb_user(id_user)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_log_aktivitas
(id_log,id_user,aktivitas,waktu_aktivitas)
VALUES
(55,1,'Login ke sistem','2026-04-08 09:10:55'),
(56,1,'Menambahkan data user baru','2026-04-08 09:14:23'),
(57,1,'Mengubah data user','2026-04-08 09:14:28'),
(58,1,'Mengubah data kendaraan','2026-04-08 09:20:29'),
(59,1,'Mengubah data kendaraan','2026-04-08 09:20:35'),
(60,1,'Mengubah data kendaraan','2026-04-08 09:20:41'),
(61,1,'Menambahkan tarif parkir baru','2026-04-08 09:20:59'),
(62,1,'Menambahkan tarif parkir baru','2026-04-08 09:21:06'),
(63,1,'Menambahkan tarif parkir baru','2026-04-08 09:21:13'),
(64,1,'Mengubah data area parkir','2026-04-08 09:22:27'),
(65,1,'Menambahkan area parkir baru','2026-04-08 09:22:36'),
(66,1,'Mengubah data area parkir','2026-04-08 09:22:42'),
(67,1,'Logout dari sistem','2026-04-08 09:23:06'),
(68,2,'Login ke sistem','2026-04-08 09:23:11');

-- ===============================
-- tb_transaksi
-- ===============================
CREATE TABLE IF NOT EXISTS tb_transaksi (
    id_parkir INT AUTO_INCREMENT PRIMARY KEY,
    id_kendaraan INT,
    waktu_masuk DATETIME,
    waktu_keluar DATETIME,
    id_tarif INT,
    durasi_jam INT,
    biaya_total DECIMAL(10,0),
    status ENUM('masuk','keluar'),
    id_user INT,
    id_area INT,

    FOREIGN KEY (id_kendaraan) REFERENCES tb_kendaraan(id_kendaraan),
    FOREIGN KEY (id_tarif) REFERENCES tb_tarif(id_tarif),
    FOREIGN KEY (id_user) REFERENCES tb_user(id_user),
    FOREIGN KEY (id_area) REFERENCES tb_area_parkir(id_area)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;

INSERT INTO tb_transaksi
(id_parkir,id_kendaraan,waktu_masuk,waktu_keluar,id_tarif,durasi_jam,biaya_total,status,id_user,id_area)
VALUES
(10,3,'2026-04-08 15:23:20',NULL,5,NULL,NULL,'masuk',2,2),
(11,4,'2026-04-08 15:23:53','2026-04-08 15:24:31',6,1,4000,'keluar',2,3);

COMMIT;