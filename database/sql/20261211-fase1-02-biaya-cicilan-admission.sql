-- ============================================================================
-- FASE 1 migrasi 02 — tabel biaya_cicilan_admission (+ seed dokumen)
-- Model cicilan admission 3 term per jenjang & tipe (internal/eksternal).
-- Seed HANYA baris yang ada di dokumen "Mekanisme Pembayaran Jacos.docx":
--   SD internal  : 10 / 10 / 16   jt (total 36 jt = 40 x 0.9, basis sesudah diskon internal 10%)
--   SD eksternal : 10 / 10 / 19.6 jt (total 39.6 jt = 44 x 0.9, basis sesudah diskon 10%)
--   P1/P2/K1/K2 eksternal : Term1 5 jt, Term2=Term3 4.75/5.25/7.25/7.75 jt
--   P/K INTERNAL TIDAK DI-SEED (tidak ada di dokumen — menunggu sekolah, poin #12)
-- Nominal disimpan rupiah penuh (bigint), konsisten dgn biaya_pendaftaran.
-- Angka 36/39.6 jt tidak pernah di-hardcode di kode.
-- ============================================================================
CREATE TABLE IF NOT EXISTS `biaya_cicilan_admission` (
  `id_cicilan` INT UNSIGNED NOT NULL AUTO_INCREMENT,
  `jenjang` VARCHAR(20) NOT NULL COMMENT 'SD | P1 | P2 | K1 | K2',
  `tipe` VARCHAR(10) NOT NULL DEFAULT 'eksternal' COMMENT 'internal | eksternal',
  `term` TINYINT UNSIGNED NOT NULL COMMENT '1|2|3',
  `nominal` BIGINT UNSIGNED NOT NULL COMMENT 'nominal term, rupiah penuh',
  `basis_diskon` VARCHAR(20) NOT NULL DEFAULT 'sesudah_diskon' COMMENT 'sebelum_diskon | sesudah_diskon — total pembanding validasi',
  `updated_by` VARCHAR(150) NOT NULL DEFAULT '',
  `updated_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  PRIMARY KEY (`id_cicilan`),
  UNIQUE KEY `uq_jenjang_tipe_term` (`jenjang`, `tipe`, `term`),
  KEY `idx_jenjang_tipe` (`jenjang`, `tipe`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- ---- Seed dokumen (idempotent: skip bila kombinasi sudah ada) ---------------
INSERT INTO `biaya_cicilan_admission` (`jenjang`, `tipe`, `term`, `nominal`, `basis_diskon`)
SELECT x.jenjang, x.tipe, x.term, x.nominal, x.basis
FROM (
  SELECT 'SD' jenjang, 'internal'  tipe, 1 term, 10000000 nominal, 'sesudah_diskon'  basis UNION ALL
  SELECT 'SD', 'internal',  2, 10000000, 'sesudah_diskon'  UNION ALL
  SELECT 'SD', 'internal',  3, 16000000, 'sesudah_diskon'  UNION ALL
  SELECT 'SD', 'eksternal', 1, 10000000, 'sesudah_diskon'  UNION ALL
  SELECT 'SD', 'eksternal', 2, 10000000, 'sesudah_diskon'  UNION ALL
  SELECT 'SD', 'eksternal', 3, 19600000, 'sesudah_diskon'  UNION ALL
  SELECT 'P1', 'eksternal', 1,  5000000, 'sebelum_diskon'  UNION ALL
  SELECT 'P1', 'eksternal', 2,  4750000, 'sebelum_diskon'  UNION ALL
  SELECT 'P1', 'eksternal', 3,  4750000, 'sebelum_diskon'  UNION ALL
  SELECT 'P2', 'eksternal', 1,  5000000, 'sebelum_diskon'  UNION ALL
  SELECT 'P2', 'eksternal', 2,  5250000, 'sebelum_diskon'  UNION ALL
  SELECT 'P2', 'eksternal', 3,  5250000, 'sebelum_diskon'  UNION ALL
  SELECT 'K1', 'eksternal', 1,  5000000, 'sebelum_diskon'  UNION ALL
  SELECT 'K1', 'eksternal', 2,  7250000, 'sebelum_diskon'  UNION ALL
  SELECT 'K1', 'eksternal', 3,  7250000, 'sebelum_diskon'  UNION ALL
  SELECT 'K2', 'eksternal', 1,  5000000, 'sebelum_diskon'  UNION ALL
  SELECT 'K2', 'eksternal', 2,  7750000, 'sebelum_diskon'  UNION ALL
  SELECT 'K2', 'eksternal', 3,  7750000, 'sebelum_diskon'
) x
WHERE NOT EXISTS (
  SELECT 1 FROM biaya_cicilan_admission b
  WHERE b.jenjang = x.jenjang AND b.tipe = x.tipe AND b.term = x.term
);

-- Verifikasi: 18 baris (6 SD + 12 P/K eksternal), 0 baris P/K internal
SELECT jenjang, tipe, GROUP_CONCAT(CONCAT(term,':',FORMAT(nominal,0)) ORDER BY term SEPARATOR ' | ') AS cicilan
FROM biaya_cicilan_admission GROUP BY jenjang, tipe ORDER BY jenjang, tipe;

-- ============ ROLLBACK (jalankan manual bila perlu) ============
-- DROP TABLE IF EXISTS `biaya_cicilan_admission`;
