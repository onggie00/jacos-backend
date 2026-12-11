-- ============================================================================
-- FASE 1 migrasi 03 — kolom deteksi internal siswa_sd/kb/tk + backfill
-- is_internal, internal_source (auto|manual), internal_override_by
-- Aturan auto-detect (F0#5): lulusan KB/TK JACOS — KB→TK & KB/TK→SD.
-- Backfill HANYA mengisi kolom baru; tidak menyentuh transaksi/kwitansi.
-- ============================================================================
SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'siswa_sd' AND COLUMN_NAME = 'is_internal');
SET @sql := IF(@c = 0,
 'ALTER TABLE `siswa_sd` ADD COLUMN `is_internal` TINYINT(1) NOT NULL DEFAULT 0, ADD COLUMN `internal_source` VARCHAR(20) NULL DEFAULT NULL COMMENT ''auto|manual'', ADD COLUMN `internal_override_by` VARCHAR(150) NULL DEFAULT NULL',
 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'siswa_tk' AND COLUMN_NAME = 'is_internal');
SET @sql := IF(@c = 0,
 'ALTER TABLE `siswa_tk` ADD COLUMN `is_internal` TINYINT(1) NOT NULL DEFAULT 0, ADD COLUMN `internal_source` VARCHAR(20) NULL DEFAULT NULL COMMENT ''auto|manual'', ADD COLUMN `internal_override_by` VARCHAR(150) NULL DEFAULT NULL',
 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

SET @c := (SELECT COUNT(*) FROM INFORMATION_SCHEMA.COLUMNS
  WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'siswa_kb' AND COLUMN_NAME = 'is_internal');
SET @sql := IF(@c = 0,
 'ALTER TABLE `siswa_kb` ADD COLUMN `is_internal` TINYINT(1) NOT NULL DEFAULT 0, ADD COLUMN `internal_source` VARCHAR(20) NULL DEFAULT NULL COMMENT ''auto|manual'', ADD COLUMN `internal_override_by` VARCHAR(150) NULL DEFAULT NULL',
 'SELECT 1');
PREPARE s FROM @sql; EXECUTE s; DEALLOCATE PREPARE s;

-- ---- Backfill idempotent: siswa yang TIDAK ditandai & belum di-override ----
-- 1) siswa_tk internal = pernah sekolah KB JACOS (nama_lengkap sama di siswa_kb)
UPDATE siswa_tk t
JOIN siswa_kb k ON k.nama_lengkap = t.nama_lengkap
SET t.is_internal = 1, t.internal_source = 'auto'
WHERE t.internal_override_by IS NULL AND NOT (t.is_internal = 1 AND t.internal_source = 'auto');

-- 2) siswa_sd internal = pernah sekolah KB atau TK JACOS
UPDATE siswa_sd s
LEFT JOIN siswa_tk t ON t.nama_lengkap = s.nama_lengkap
LEFT JOIN siswa_kb k ON k.nama_lengkap = s.nama_lengkap
SET s.is_internal = 1, s.internal_source = 'auto'
WHERE (t.id_siswa_tk IS NOT NULL OR k.id_siswa_kb IS NOT NULL)
  AND s.internal_override_by IS NULL
  AND NOT (s.is_internal = 1 AND s.internal_source = 'auto');

-- Verifikasi jumlah per tabel
SELECT 'siswa_tk' t, COUNT(*) total, SUM(is_internal) internal FROM siswa_tk
UNION ALL SELECT 'siswa_sd', COUNT(*), SUM(is_internal) FROM siswa_sd;

-- ============ ROLLBACK (jalankan manual bila perlu) ============
-- ALTER TABLE `siswa_sd` DROP COLUMN `is_internal`, DROP COLUMN `internal_source`, DROP COLUMN `internal_override_by`;
-- ALTER TABLE `siswa_tk` DROP COLUMN `is_internal`, DROP COLUMN `internal_source`, DROP COLUMN `internal_override_by`;
-- ALTER TABLE `siswa_kb` DROP COLUMN `is_internal`, DROP COLUMN `internal_source`, DROP COLUMN `internal_override_by`;
