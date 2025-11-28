-- DATA INVESTIGATION QUERIES
-- Run these in phpMyAdmin or MySQL Workbench

-- 1. CHECKOUT RECORDS ANALYSIS
SELECT 
    id,
    reservation_id,
    checkout_date,
    total_bill,
    created_at,
    updated_at
FROM checkouts 
ORDER BY total_bill ASC;

-- 2. CHECKOUT vs RESERVATION RELATIONSHIP
SELECT 
    c.id as checkout_id,
    c.total_bill,
    r.id as reservation_id,
    r.total_price as reservation_total,
    r.status as reservation_status,
    r.check_in_date,
    r.check_out_date
FROM checkouts c
LEFT JOIN reservasis r ON c.reservation_id = r.id
ORDER BY c.total_bill ASC;

-- 3. IDENTIFY ZERO BILL RECORDS
SELECT 
    c.*,
    r.total_price,
    r.status,
    DATEDIFF(r.check_out_date, r.check_in_date) as nights
FROM checkouts c
LEFT JOIN reservasis r ON c.reservation_id = r.id
WHERE c.total_bill = 0.00;

-- 4. TODAY'S REVENUE VERIFICATION
SELECT 
    DATE(checkout_date) as date,
    COUNT(*) as checkout_count,
    SUM(total_bill) as daily_revenue
FROM checkouts 
WHERE DATE(checkout_date) = CURDATE()
GROUP BY DATE(checkout_date);

-- 5. ROOM OCCUPANCY CHECK
SELECT 
    status,
    COUNT(*) as room_count,
    (COUNT(*) * 100.0 / (SELECT COUNT(*) FROM rooms)) as percentage
FROM rooms 
GROUP BY status;