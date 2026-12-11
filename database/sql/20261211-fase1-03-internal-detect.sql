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
-- Kunci: nama_lengkap + tgl_lahir sama (fallback: NISN sama bila tgl sumber NULL).
-- 1) siswa_tk internal = pernah sekolah KB JACOS
UPDATE siswa_tk t
JOIN siswa_kb k ON TRIM(k.nama_lengkap) = TRIM(t.nama_lengkap)
 AND ((k.tgl_lahir IS NOT NULL AND t.tgl_lahir IS NOT NULL AND DATE(k.tgl_lahir) = DATE(t.tgl_lahir))
      OR ((k.tgl_lahir IS NULL OR t.tgl_lahir IS NULL) AND k.nisn <> '' AND k.nisn = t.nisn))
SET t.is_internal = 1, t.internal_source = 'auto'
WHERE t.internal_override_by IS NULL AND NOT (t.is_internal = 1 AND t.internal_source = 'auto');

-- 2) siswa_sd internal = pernah sekolah KB atau TK JACOS
UPDATE siswa_sd s
LEFT JOIN siswa_tk t ON TRIM(t.nama_lengkap) = TRIM(s.nama_lengkap)
 AND ((t.tgl_lahir IS NOT NULL AND s.tgl_lahir IS NOT NULL AND DATE(t.tgl_lahir) = DATE(s.tgl_lahir))
      OR ((t.tgl_lahir IS NULL OR s.tgl_lahir IS NULL) AND t.nisn <> '' AND t.nisn = s.nisn))
LEFT JOIN siswa_kb k ON TRIM(k.nama_lengkap) = TRIM(s.nama_lengkap)
 AND ((k.tgl_lahir IS NOT NULL AND s.tgl_lahir IS NOT NULL AND DATE(k.tgl_lahir) = DATE(s.tgl_lahir))
      OR ((k.tgl_lahir IS NULL OR s.tgl_lahir IS NULL) AND k.nisn <> '' AND k.nisn = s.nisn))
SET s.is_internal = 1, s.internal_source = 'auto'
WHERE (t.id_siswa_tk IS NOT NULL OR k.id_siswa_kb IS NOT NULL)
  AND s.internal_override_by IS NULL
  AND NOT (s.is_internal = 1 AND s.internal_source = 'auto');

-- Cek ambigu pra-backfill (nama sama tapi tgl beda) — jalankan SEBELUM UPDATE:
-- SELECT t.id_siswa_tk, t.nama_lengkap, t.tgl_lahir, k.tgl_lahir tgl_kb
-- FROM siswa_tk t JOIN siswa_kb k ON TRIM(k.nama_lengkap)=TRIM(t.nama_lengkap) AND k.tgl_lahir<>t.tgl_lahir;
-- SELECT s.id_siswa_sd, s.nama_lengkap, s.tgl_lahir, k.tgl_lahir tgl_kb, t.tgl_lahir tgl_tk
-- FROM siswa_sd s
-- LEFT JOIN siswa_kb k ON TRIM(k.nama_lengkap)=TRIM(s.nama_lengkap) AND k.tgl_lahir<>s.tgl_lahir
-- LEFT JOIN siswa_tk t ON TRIM(t.nama_lengkap)=TRIM(s.nama_lengkap) AND t.tgl_lahir<>s.tgl_lahir;

-- Verifikasi jumlah per tabel
SELECT 'siswa_tk' t, COUNT(*) total, SUM(is_internal) internal FROM siswa_tk
UNION ALL SELECT 'siswa_sd', COUNT(*), SUM(is_internal) FROM siswa_sd;

-- ============ ROLLBACK (jalankan manual bila perlu) ============
-- ALTER TABLE `siswa_sd` DROP COLUMN `is_internal`, DROP COLUMN `internal_source`, DROP COLUMN `internal_override_by`;
-- ALTER TABLE `siswa_tk` DROP COLUMN `is_internal`, DROP COLUMN `internal_source`, DROP COLUMN `internal_override_by`;
-- ALTER TABLE `siswa_kb` DROP COLUMN `is_internal`, DROP COLUMN `internal_source`, DROP COLUMN `internal_override_by`;
