-- =====================================================
-- DATABASE SCHEMA FOR DRAWDB
-- Augusta Hotels Booking System
-- =====================================================

-- Table: users
CREATE TABLE users (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('pelanggan', 'resepsionis', 'admin', 'owner') DEFAULT 'pelanggan',
    no_telepon VARCHAR(20),
    foto VARCHAR(255),
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: pelanggans
CREATE TABLE pelanggans (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    no_telp VARCHAR(20),
    alamat TEXT,
    user_id BIGINT,
    foto_profil VARCHAR(255),
    tanggal_lahir DATE,
    jenis_kelamin ENUM('L', 'P'),
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE SET NULL
);

-- Table: hotels
CREATE TABLE hotels (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama_hotel VARCHAR(255) NOT NULL,
    alamat TEXT,
    deskripsi TEXT,
    foto VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: tipe_kamars
CREATE TABLE tipe_kamars (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama_tipe VARCHAR(100) NOT NULL,
    deskripsi TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: fasilitas
CREATE TABLE fasilitas (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    nama_fasilitas VARCHAR(100) NOT NULL,
    icon VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);

-- Table: tipe_kamar_fasilitas (Many-to-Many)
CREATE TABLE tipe_kamar_fasilitas (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    tipe_kamar_id BIGINT NOT NULL,
    fasilitas_id BIGINT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (tipe_kamar_id) REFERENCES tipe_kamars(id) ON DELETE CASCADE,
    FOREIGN KEY (fasilitas_id) REFERENCES fasilitas(id) ON DELETE CASCADE
);

-- Table: kamars
CREATE TABLE kamars (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_hotel BIGINT NOT NULL,
    tipe_kamar_id BIGINT,
    no_kamar VARCHAR(50) UNIQUE NOT NULL,
    nama_kamar VARCHAR(255),
    harga DECIMAL(10,2) NOT NULL,
    status ENUM('tersedia', 'dipesan', 'terisi', 'maintenance') DEFAULT 'tersedia',
    deskripsi TEXT,
    kapasitas INT DEFAULT 2,
    ukuran INT DEFAULT 32,
    gambar VARCHAR(255),
    lantai INT,
    view VARCHAR(100),
    smoking BOOLEAN DEFAULT FALSE,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_hotel) REFERENCES hotels(id) ON DELETE CASCADE,
    FOREIGN KEY (tipe_kamar_id) REFERENCES tipe_kamars(id) ON DELETE SET NULL
);

-- Table: reservasis
CREATE TABLE reservasis (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    kode_booking VARCHAR(50) UNIQUE NOT NULL,
    id_pelanggan BIGINT NOT NULL,
    id_kamar BIGINT NOT NULL,
    tgl_reservasi TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    tgl_checkin DATE NOT NULL,
    tgl_checkout DATE NOT NULL,
    jumlah_tamu INT NOT NULL,
    jumlah_dewasa INT DEFAULT 2,
    jumlah_anak INT DEFAULT 0,
    subtotal DECIMAL(10,2),
    pajak DECIMAL(10,2),
    biaya_admin DECIMAL(10,2),
    total_harga DECIMAL(10,2) NOT NULL,
    dp_dibayar DECIMAL(10,2) DEFAULT 0,
    status ENUM('unpaid', 'pending', 'paid', 'confirmed', 'checked_in', 'checked_out', 'completed', 'cancelled', 'batal') DEFAULT 'unpaid',
    metode_pembayaran VARCHAR(50),
    nama_pemesan VARCHAR(255),
    email_pemesan VARCHAR(255),
    no_telepon_pemesan VARCHAR(20),
    no_ktp VARCHAR(32),
    permintaan_khusus TEXT,
    catatan_tambahan TEXT,
    bukti_pembayaran VARCHAR(255),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggans(id) ON DELETE CASCADE,
    FOREIGN KEY (id_kamar) REFERENCES kamars(id) ON DELETE CASCADE
);

-- Table: pembayarans
CREATE TABLE pembayarans (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_reservasi BIGINT NOT NULL,
    metode_pembayaran VARCHAR(50) NOT NULL,
    jumlah DECIMAL(10,2) NOT NULL,
    jumlah_bayar DECIMAL(10,2) NOT NULL,
    status ENUM('pending', 'success', 'failed', 'cancelled') DEFAULT 'pending',
    tgl_pembayaran TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    bukti_pembayaran VARCHAR(255),
    nama_pengirim VARCHAR(255),
    bank_pengirim VARCHAR(100),
    nomor_rekening VARCHAR(50),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_reservasi) REFERENCES reservasis(id) ON DELETE CASCADE
);

-- Table: checkins
CREATE TABLE checkins (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_reservasi BIGINT NOT NULL,
    tgl_checkin TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    catatan TEXT,
    status ENUM('pending', 'completed', 'cancelled') DEFAULT 'completed',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_reservasi) REFERENCES reservasis(id) ON DELETE CASCADE
);

-- Table: checkouts
CREATE TABLE checkouts (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_reservasi BIGINT NOT NULL,
    tgl_checkout TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    biaya_tambahan DECIMAL(10,2) DEFAULT 0,
    catatan TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_reservasi) REFERENCES reservasis(id) ON DELETE CASCADE
);

-- Table: permintaan_khususes
CREATE TABLE permintaan_khususes (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    id_pelanggan BIGINT NOT NULL,
    id_resepsionis BIGINT,
    deskripsi TEXT NOT NULL,
    status ENUM('pending', 'diproses', 'selesai', 'ditolak') DEFAULT 'pending',
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (id_pelanggan) REFERENCES pelanggans(id) ON DELETE CASCADE,
    FOREIGN KEY (id_resepsionis) REFERENCES users(id) ON DELETE SET NULL
);

-- Table: guests
CREATE TABLE guests (
    id BIGINT PRIMARY KEY AUTO_INCREMENT,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255),
    phone VARCHAR(20),
    id_number VARCHAR(50),
    address TEXT,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
);
