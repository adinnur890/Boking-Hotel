-- =====================================================
-- DATA INVESTIGATION QUERIES - AUGUSTA HOTELS
-- Sistem Booking Hotel dengan 4 Role
-- Run these in phpMyAdmin or MySQL Workbench
-- =====================================================

-- =====================================================
-- 1. USER & ROLE ANALYSIS (4 ROLE)
-- =====================================================
SELECT 
    role,
    COUNT(*) as total_users,
    CONCAT(ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM users)), 2), '%') as percentage
FROM users 
GROUP BY role
ORDER BY total_users DESC;

-- Detail per role
SELECT 
    id,
    name,
    email,
    role,
    created_at
FROM users 
ORDER BY role, created_at DESC;

-- =====================================================
-- 2. PELANGGAN (CUSTOMER) ANALYSIS
-- =====================================================
-- Total pelanggan dan reservasi mereka
SELECT 
    p.id,
    p.nama,
    p.email,
    p.no_telp,
    COUNT(r.id) as total_reservasi,
    SUM(r.total_harga) as total_spending
FROM pelanggans p
LEFT JOIN reservasis r ON p.id = r.id_pelanggan
GROUP BY p.id
ORDER BY total_spending DESC;

-- Pelanggan aktif (punya reservasi)
SELECT 
    p.nama,
    p.email,
    COUNT(r.id) as active_bookings
FROM pelanggans p
INNER JOIN reservasis r ON p.id = r.id_pelanggan
WHERE r.status IN ('unpaid', 'pending', 'confirmed', 'checked_in')
GROUP BY p.id;

-- =====================================================
-- 3. RESERVASI ANALYSIS (All Roles Can View)
-- =====================================================
-- Reservasi dengan info pelanggan dan kamar
SELECT 
    r.id,
    r.kode_booking,
    p.nama as pelanggan,
    k.no_kamar,
    k.nama_kamar,
    r.tgl_checkin,
    r.tgl_checkout,
    r.total_harga,
    r.status,
    r.created_at
FROM reservasis r
LEFT JOIN pelanggans p ON r.id_pelanggan = p.id
LEFT JOIN kamars k ON r.id_kamar = k.id
ORDER BY r.created_at DESC
LIMIT 20;

-- Status reservasi breakdown
SELECT 
    status,
    COUNT(*) as total,
    SUM(total_harga) as revenue
FROM reservasis
GROUP BY status
ORDER BY total DESC;

-- =====================================================
-- 4. CHECKOUT RECORDS (Resepsionis & Owner)
-- =====================================================
SELECT 
    co.id,
    co.id_reservasi,
    r.kode_booking,
    p.nama as pelanggan,
    co.tgl_checkout,
    co.biaya_tambahan,
    r.total_harga,
    co.created_at
FROM checkouts co
LEFT JOIN reservasis r ON co.id_reservasi = r.id
LEFT JOIN pelanggans p ON r.id_pelanggan = p.id
ORDER BY co.tgl_checkout DESC;

-- =====================================================
-- 5. REVENUE ANALYSIS (Owner)
-- =====================================================
-- Revenue hari ini
SELECT 
    DATE(created_at) as tanggal,
    COUNT(*) as total_transaksi,
    SUM(total_harga) as revenue_harian
FROM reservasis 
WHERE DATE(created_at) = CURDATE()
    AND status IN ('paid', 'confirmed', 'checked_in', 'completed')
GROUP BY DATE(created_at);

-- Revenue bulan ini
SELECT 
    YEAR(created_at) as tahun,
    MONTH(created_at) as bulan,
    COUNT(*) as total_transaksi,
    SUM(total_harga) as revenue_bulanan
FROM reservasis 
WHERE YEAR(created_at) = YEAR(CURDATE())
    AND MONTH(created_at) = MONTH(CURDATE())
    AND status IN ('paid', 'confirmed', 'checked_in', 'completed')
GROUP BY YEAR(created_at), MONTH(created_at);

-- Revenue per tipe kamar
SELECT 
    tk.nama_tipe,
    COUNT(r.id) as total_booking,
    SUM(r.total_harga) as total_revenue
FROM reservasis r
INNER JOIN kamars k ON r.id_kamar = k.id
LEFT JOIN tipe_kamars tk ON k.tipe_kamar_id = tk.id
WHERE r.status IN ('paid', 'confirmed', 'checked_in', 'completed')
GROUP BY tk.id
ORDER BY total_revenue DESC;

-- =====================================================
-- 6. ROOM OCCUPANCY (Admin & Owner)
-- =====================================================
-- Status kamar saat ini
SELECT 
    status,
    COUNT(*) as jumlah_kamar,
    CONCAT(ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM kamars)), 2), '%') as persentase
FROM kamars 
GROUP BY status;

-- Okupansi per tipe kamar
SELECT 
    tk.nama_tipe,
    COUNT(k.id) as total_kamar,
    SUM(CASE WHEN k.status = 'terisi' THEN 1 ELSE 0 END) as kamar_terisi,
    CONCAT(ROUND((SUM(CASE WHEN k.status = 'terisi' THEN 1 ELSE 0 END) * 100.0 / COUNT(k.id)), 2), '%') as tingkat_okupansi
FROM kamars k
LEFT JOIN tipe_kamars tk ON k.tipe_kamar_id = tk.id
GROUP BY tk.id;

-- =====================================================
-- 7. CHECK-IN TODAY (Resepsionis)
-- =====================================================
SELECT 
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

-- =====================================================
-- 8. CHECK-OUT TODAY (Resepsionis)
-- =====================================================
SELECT 
    r.kode_booking,
    p.nama as pelanggan,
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

-- =====================================================
-- 9. PERMINTAAN KHUSUS (Admin & Resepsionis)
-- =====================================================
SELECT 
    pk.id,
    p.nama as pelanggan,
    pk.deskripsi,
    pk.status,
    u.name as resepsionis,
    pk.created_at
FROM permintaan_khususes pk
LEFT JOIN pelanggans p ON pk.id_pelanggan = p.id
LEFT JOIN users u ON pk.id_resepsionis = u.id
ORDER BY pk.created_at DESC;

-- Permintaan pending
SELECT 
    pk.id,
    p.nama as pelanggan,
    pk.deskripsi,
    pk.status
FROM permintaan_khususes pk
INNER JOIN pelanggans p ON pk.id_pelanggan = p.id
WHERE pk.status = 'pending'
ORDER BY pk.created_at;

-- =====================================================
-- 10. PEMBAYARAN ANALYSIS (Owner & Admin)
-- =====================================================
SELECT 
    pb.id,
    r.kode_booking,
    pb.metode_pembayaran,
    pb.jumlah_bayar,
    pb.status,
    pb.tgl_pembayaran
FROM pembayarans pb
INNER JOIN reservasis r ON pb.id_reservasi = r.id
ORDER BY pb.tgl_pembayaran DESC;

-- Pembayaran per metode
SELECT 
    metode_pembayaran,
    COUNT(*) as total_transaksi,
    SUM(jumlah_bayar) as total_amount
FROM pembayarans
WHERE status = 'success'
GROUP BY metode_pembayaran;

-- =====================================================
-- 11. STAFF ACTIVITY (Owner)
-- =====================================================
-- Total staff per role
SELECT 
    role,
    COUNT(*) as total_staff
FROM users
WHERE role IN ('admin', 'resepsionis')
GROUP BY role;

-- =====================================================
-- 12. DASHBOARD SUMMARY (All Roles)
-- =====================================================
-- Summary untuk Owner Dashboard
SELECT 
    (SELECT COUNT(*) FROM reservasis WHERE status IN ('paid', 'confirmed', 'checked_in')) as total_reservasi_aktif,
    (SELECT SUM(total_harga) FROM reservasis WHERE status IN ('paid', 'confirmed', 'checked_in', 'completed')) as total_revenue,
    (SELECT COUNT(*) FROM kamars WHERE status = 'terisi') as kamar_terisi,
    (SELECT COUNT(*) FROM kamars) as total_kamar,
    (SELECT ROUND((COUNT(*) * 100.0 / (SELECT COUNT(*) FROM kamars)), 2) FROM kamars WHERE status = 'terisi') as okupansi_persen;