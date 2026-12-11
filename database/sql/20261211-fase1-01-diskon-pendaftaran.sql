-- ============================================================================
-- FASE 1 migrasi 01 — kolom diskon reg fee
-- biaya_pendaftaran.diskon_pendaftaran_persen DEFAULT 0
-- TIDAK set SD=50 (menunggu keputusan keuangan #2 & #11).
-- Idempotent: baca INFORMATION_SCHEMA dulu.
-- ============================================================================
SET @kolom_ada := (
  SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE()
    AND TABLE_NAME = 'biaya_pendaftaran'
    AND COLUMN_NAME = 'diskon_pendaftaran_persen'
);

SET @sql := IF(@kolom_ada = 0,
  'ALTER TABLE `biaya_pendaftaran` ADD COLUMN `diskon_pendaftaran_persen` DECIMAL(5,2) NOT NULL DEFAULT 0.00 AFTER `diskon_pelunasan_persen_internal`',
  'SELECT 1');

PREPARE stmt FROM @sql;
EXECUTE stmt;
DEALLOCATE PREPARE stmt;

-- Verifikasi (harus terlihat semua baris, nilai 0)
SELECT id_biaya_pendaftaran, jenjang, diskon_pendaftaran_persen FROM biaya_pendaftaran;

-- ============ ROLLBACK (jalankan manual bila perlu) ============
-- ALTER TABLE `biaya_pendaftaran` DROP COLUMN `diskon_pendaftaran_persen`;
