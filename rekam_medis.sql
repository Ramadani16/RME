CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'dokter') NOT NULL,
    nama_lengkap VARCHAR(100) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (username, password, role, nama_lengkap)
VALUES ('admin', '$2y$10$4/NCR2uyWxgcIZ87D4GUbuDK6stiTKWv4JWVH0htdD3jnxDGHeMR.', 'admin', 'Admin Utama');


CREATE TABLE pasien (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nik VARCHAR(20) UNIQUE NOT NULL,
    nama VARCHAR(100) NOT NULL,
    jenis_kelamin ENUM('L', 'P') NOT NULL,
    tanggal_lahir DATE NOT NULL,
    alamat TEXT,
    no_hp VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE dokter (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100) NOT NULL,
    spesialis VARCHAR(100),
    no_hp VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE obat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_obat VARCHAR(100) NOT NULL,
    keterangan TEXT,
    stok INT DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE ruang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama_ruang VARCHAR(100) NOT NULL,
    kapasitas INT,
    keterangan TEXT
);

CREATE TABLE kartu_kesehatan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pasien_id INT,
    no_kartu VARCHAR(50) NOT NULL UNIQUE,
    jenis_kartu ENUM('BPJS', 'KIS', 'Asuransi Lain', 'Umum') NOT NULL,
    berlaku_hingga DATE,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE
);


CREATE TABLE rekam_medis (
    id INT AUTO_INCREMENT PRIMARY KEY,
    pasien_id INT,
    dokter_id INT,
    tanggal_kunjungan DATE,
    keluhan TEXT,
    diagnosa TEXT,
    tindakan TEXT,
    obat_id INT,
    ruang_id INT,
    FOREIGN KEY (pasien_id) REFERENCES pasien(id) ON DELETE CASCADE,
    FOREIGN KEY (dokter_id) REFERENCES dokter(id),
    FOREIGN KEY (obat_id) REFERENCES obat(id),
    FOREIGN KEY (ruang_id) REFERENCES ruang(id)
);
