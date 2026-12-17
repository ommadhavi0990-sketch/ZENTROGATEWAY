-- ZENTRO: purane records ka time IST mein laane ke liye (OPTIONAL, sirf EK baar chalao)
-- ---------------------------------------------------------------------------
-- Naye PHP files upload karne ke baad:
--   * orders.created_at / expires_at (TIMESTAMP)  -> apne aap sahi dikhenge, kuch nahi karna.
--   * orders.payment_time (text) aur orders.verification_at (DATETIME) ke PURANE
--     rows server ki purani timezone mein save hain -> neeche wala SQL unhe IST karta hai.
--
-- STEP 0: pehle database ka BACKUP export karo (phpMyAdmin > Export).
-- STEP 1: time-check.php kholo (naye code ke baad). Phir phpMyAdmin mein ye chalao:
--         SELECT @@global.time_zone, @@system_time_zone, NOW(), UTC_TIMESTAMP();
--         Agar @@system_time_zone = UTC / +00:00 hai -> purani timezone UTC thi (neeche wala SQL sahi hai).
--         Agar kuch aur aaye -> mujhe batao, offset badalna padega.
-- STEP 2: CUTOVER ko us IST time se badlo jab tumne naye files upload kiye the
--         (format 'YYYY-MM-DD HH:MM:SS'). Us se PEHLE ke orders hi shift honge.
-- STEP 3: poora block ek hi baar run karo. Dobara run MAT karna (time double shift hoga).

SET time_zone = '+05:30';
SET @CUTOVER = '2026-10-17 12:00:00';   -- <== yahan apna deploy time (IST) daalo
SET @SHIFT_MIN = 330;                   -- UTC -> IST = +330 minute

START TRANSACTION;

UPDATE orders
SET payment_time = DATE_FORMAT(
        DATE_ADD(STR_TO_DATE(payment_time, '%d-%m-%Y %H:%i:%s'), INTERVAL @SHIFT_MIN MINUTE),
        '%d-%m-%Y %H:%i:%s')
WHERE payment_time IS NOT NULL
  AND STR_TO_DATE(payment_time, '%d-%m-%Y %H:%i:%s') IS NOT NULL
  AND created_at < @CUTOVER;

UPDATE orders
SET verification_at = DATE_ADD(verification_at, INTERVAL @SHIFT_MIN MINUTE)
WHERE verification_at IS NOT NULL
  AND created_at < @CUTOVER;

-- Check karo sab theek dikh raha hai, phir:
-- COMMIT;
-- Galat lage to:
-- ROLLBACK;
SELECT order_id, created_at, payment_time, verification_at FROM orders ORDER BY id DESC LIMIT 10;
