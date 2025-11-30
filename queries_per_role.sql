-- =====================================================
-- QUERIES PER ROLE - AUGUSTA HOTELS
-- Query berbeda untuk setiap role sesuai hak akses
-- =====================================================

-- =====================================================
-- ROLE 1: PELANGGAN (Customer)
-- Hanya bisa lihat data MILIK SENDIRI
-- =====================================================

-- Query 1: Lihat Reservasi Saya (ID Pelanggan = 1)
SELECT 
    r.kode_booking,
    k.no_kamar,
    k.nama_kamar,
    r.tgl_checkin,
    r.tgl_checkout,
    r.jumlah_tamu,
    r.total_harga,
    r.status,
    r.created_at
FROM reservasis r
INNER JOIN kamars k ON r.id_kamar = k.id
WHERE r.id_pelanggan = 1  -- ID pelanggan yang login
ORDER BY r.created_at DESC;

-- Query 2: Riwayat Pembayaran Saya
SELECT 
    pb.id,
    r.kode_booking,
    pb.metode_pembayaran,
    pb.jumlah_bayar,
    pb.status,
    pb.tgl_pembayaran
FROM pembayarans pb
INNER JOIN reservasis r ON pb.id_reservasi = r.id
WHERE r.id_pelanggan = 1  -- ID pelanggan yang login
ORDER BY pb.tgl_pembayaran DESC;

-- Query 3: Total Pengeluaran Saya
SELECT 
    COUNT(*) as total_booking,
    SUM(total_harga) as total_spending,
    AVG(total_harga) as rata_rata_spending
FROM reservasis
WHERE id_pelanggan = 1  -- ID pelanggan yang login
    AND status IN ('paid', 'confirmed', 'completed');

-- Query 4: Permintaan Khusus Saya
SELECT 
    pk.id,
    pk.deskripsi,
    pk.status,
    u.name as ditangani_oleh,
    pk.created_at
FROM permintaan_khususes pk
LEFT JOIN users u ON pk.id_resepsionis = u.id
WHERE pk.id_pelanggan = 1  -- ID pelanggan yang login
ORDER BY pk.created_at DESC;

-- =====================================================
-- ROLE 2: RESEPSIONIS (Receptionist)
-- Bisa lihat & kelola check-in, check-out, reservasi
-- =====================================================

-- Query 1: Check-in Hari Ini
SELECT 
    r.id,
    r.kode_booking,
    p.nama as pelanggan,
    p.no_telp,
    k.no_kamar,
    r.tgl_checkin,
    r.jumlah_tamu,
    r.status
FROM reservasis r
INNER JOIN pelanggans p ON r.id_pelanggan = p.id
INNER JOIN kamars k ON r.id_kamar = k.id
WHERE DATE(r.tgl_checkin) = CURDATE()
    AND r.status IN ('confirmed', 'paid')
ORDER BY r.tgl_checkin;

-- Query 2: Check-out Hari Ini
SELECT 
    r.id,
    r.kode_booking,
    p.nama as pelanggan,
    p.no_telp,
    k.no_kamar,
    r.tgl_checkout,
    r.total_harga,
    r.status
FROM reservasis r
INNER JOIN pelanggans p ON r.id_pelanggan = p.id
INNER JOIN kamars k ON r.id_kamar = k.id
WHERE DATE(r.tgl_checkout) = CURDATE()
    AND r.status = 'checked_in'
ORDER BY r.tgl_checkout;

-- Query 3: Kamar Tersedia untuk Walk-in
SELECT 
    k.id,
    k.no_kamar,
    k.nama_kamar,
    tk.nama_tipe,
    k.harga,
    k.kapasitas,
    k.status
FROM kamars k
LEFT JOIN tipe_kamars tk ON k.tipe_kamar_id = tk.id
WHERE k.status = 'tersedia'
ORDER BY k.no_kamar;

-- Query 4: Permintaan Khusus yang Harus Ditangani
SELECT 
    pk.id,
    p.nama as pelanggan,
    p.no_telp,
    pk.deskripsi,
    pk.status,
    pk.created_at
FROM permintaan_khususes pk
INNER JOIN pelanggans p ON pk.id_pelanggan = p.id
WHERE pk.status IN ('pending', 'diproses')
ORDER BY pk.created_at;

-- Query 5: Reservasi Hari Ini (Semua)
SELECT 
    r.kode_booking,
    p.nama as pelanggan,
    k.no_kamar,
    r.tgl_checkin,
    r.tgl_checkout,
    r.status
FROM reservasis r
INNER JOIN pelanggans p ON r.id_pelanggan = p.id
INNER JOIN kamars k ON r.id_kamar = k.id
WHERE DATE(r.tgl_checkin) = CURDATE()
    OR DATE(r.tgl_checkout) = CURDATE()
ORDER BY r.tgl_checkin;

-- =====================================================
-- ROLE 3: ADMIN
-- Bisa kelola semua data master (kamar, tipe, fasilitas)
-- =====================================================

-- Query 1: Kelola Semua Kamar
SELECT 
    k.id,
    k.no_kamar,
    k.nama_kamar,
    tk.nama_tipe,
    k.harga,
    k.status,
    k.kapasitas,
    k.lantai
FROM kamars k
LEFT JOIN tipe_kamars tk ON k.tipe_kamar_id = tk.id
ORDER BY k.no_kamar;

-- Query 2: Kamar per Status
SELECT 
    status,
    COUNT(*) as jumlah,
    CONCAT(ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM kamars)), 2), '%') as persentase
FROM kamars
GROUP BY status;

-- Query 3: Tipe Kamar dengan Fasilitas
SELECT 
    tk.id,
    tk.nama_tipe,
    tk.deskripsi,
    COUNT(k.id) as jumlah_kamar,
    GROUP_CONCAT(f.nama_fasilitas SEPARATOR ', ') as fasilitas
FROM tipe_kamars tk
LEFT JOIN kamars k ON tk.id = k.tipe_kamar_id
LEFT JOIN tipe_kamar_fasilitas tkf ON tk.id = tkf.tipe_kamar_id
LEFT JOIN fasilitas f ON tkf.fasilitas_id = f.id
GROUP BY tk.id;

-- Query 4: Semua Permintaan Khusus
SELECT 
    pk.id,
    p.nama as pelanggan,
    pk.deskripsi,
    pk.status,
    u.name as resepsionis,
    pk.created_at,
    pk.updated_at
FROM permintaan_khususes pk
INNER JOIN pelanggans p ON pk.id_pelanggan = p.id
LEFT JOIN users u ON pk.id_resepsionis = u.id
ORDER BY pk.created_at DESC;

-- Query 5: User Management (Semua Staff)
SELECT 
    id,
    name,
    email,
    role,
    no_telepon,
    created_at
FROM users
WHERE role IN ('admin', 'resepsionis', 'owner')
ORDER BY role, name;

-- =====================================================
-- ROLE 4: OWNER
-- Bisa lihat SEMUA laporan & statistik bisnis
-- =====================================================

-- Query 1: Dashboard Summary Lengkap
SELECT 
    (SELECT COUNT(*) FROM reservasis WHERE status IN ('paid', 'confirmed', 'checked_in')) as reservasi_aktif,
    (SELECT SUM(total_harga) FROM reservasis WHERE status IN ('paid', 'confirmed', 'checked_in', 'completed')) as total_revenue,
    (SELECT SUM(total_harga) FROM reservasis WHERE DATE(created_at) = CURDATE() AND status IN ('paid', 'confirmed')) as revenue_hari_ini,
    (SELECT COUNT(*) FROM kamars WHERE status = 'terisi') as kamar_terisi,
    (SELECT COUNT(*) FROM kamars) as total_kamar,
    (SELECT ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM kamars)), 2) FROM kamars WHERE status = 'terisi') as okupansi_persen,
    (SELECT COUNT(*) FROM pelanggans) as total_pelanggan,
    (SELECT COUNT(*) FROM users WHERE role IN ('admin', 'resepsionis')) as total_staff;

-- Query 2: Revenue Bulanan (12 Bulan Terakhir)
SELECT 
    DATE_FORMAT(created_at, '%Y-%m') as bulan,
    COUNT(*) as total_booking,
    SUM(total_harga) as revenue
FROM reservasis
WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL 12 MONTH)
    AND status IN ('paid', 'confirmed', 'checked_in', 'completed')
GROUP BY DATE_FORMAT(created_at, '%Y-%m')
ORDER BY bulan DESC;

-- Query 3: Revenue per Tipe Kamar
SELECT 
    COALESCE(tk.nama_tipe, 'Standard') as tipe_kamar,
    COUNT(r.id) as total_booking,
    SUM(r.total_harga) as total_revenue,
    AVG(r.total_harga) as rata_rata_revenue
FROM reservasis r
INNER JOIN kamars k ON r.id_kamar = k.id
LEFT JOIN tipe_kamars tk ON k.tipe_kamar_id = tk.id
WHERE r.status IN ('paid', 'confirmed', 'checked_in', 'completed')
GROUP BY tk.id
ORDER BY total_revenue DESC;

-- Query 4: Top 10 Pelanggan (Highest Spending)
SELECT 
    p.id,
    p.nama,
    p.email,
    COUNT(r.id) as total_booking,
    SUM(r.total_harga) as total_spending
FROM pelanggans p
INNER JOIN reservasis r ON p.id = r.id_pelanggan
WHERE r.status IN ('paid', 'confirmed', 'completed')
GROUP BY p.id
ORDER BY total_spending DESC
LIMIT 10;

-- Query 5: Okupansi Harian (7 Hari Terakhir)
SELECT 
    DATE(tgl_checkin) as tanggal,
    COUNT(*) as kamar_terisi,
    (SELECT COUNT(*) FROM kamars) as total_kamar,
    ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM kamars)), 2) as okupansi_persen
FROM reservasis
WHERE tgl_checkin >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)
    AND status IN ('checked_in', 'completed')
GROUP BY DATE(tgl_checkin)
ORDER BY tanggal DESC;

-- Query 6: Pembayaran per Metode
SELECT 
    metode_pembayaran,
    COUNT(*) as total_transaksi,
    SUM(jumlah_bayar) as total_amount,
    ROUND(AVG(jumlah_bayar), 2) as rata_rata
FROM pembayarans
WHERE status = 'success'
GROUP BY metode_pembayaran
ORDER BY total_amount DESC;

-- Query 7: Performance Staff (Resepsionis)
SELECT 
    u.id,
    u.name as resepsionis,
    COUNT(pk.id) as permintaan_ditangani,
    SUM(CASE WHEN pk.status = 'selesai' THEN 1 ELSE 0 END) as selesai,
    SUM(CASE WHEN pk.status = 'pending' THEN 1 ELSE 0 END) as pending
FROM users u
LEFT JOIN permintaan_khususes pk ON u.id = pk.id_resepsionis
WHERE u.role = 'resepsionis'
GROUP BY u.id
ORDER BY permintaan_ditangani DESC;

-- Query 8: Kamar Paling Laris
SELECT 
    k.no_kamar,
    k.nama_kamar,
    tk.nama_tipe,
    COUNT(r.id) as total_booking,
    SUM(r.total_harga) as total_revenue
FROM kamars k
INNER JOIN reservasis r ON k.id = r.id_kamar
LEFT JOIN tipe_kamars tk ON k.tipe_kamar_id = tk.id
WHERE r.status IN ('paid', 'confirmed', 'completed')
GROUP BY k.id
ORDER BY total_booking DESC
LIMIT 10;

-- =====================================================
-- QUERY PERBANDINGAN AKSES PER ROLE
-- =====================================================

-- PELANGGAN: Hanya data SENDIRI (WHERE id_pelanggan = ?)
-- RESEPSIONIS: Data operasional (check-in/out, reservasi hari ini)
-- ADMIN: Data master (kamar, tipe, fasilitas, permintaan)
-- OWNER: SEMUA data + laporan lengkap (revenue, okupansi, staff)
