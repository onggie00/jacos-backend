-- ============================================================================
-- KARW.1 — 012_career_karyawan.sql  (idempoten; MySQL 8)
-- Dukungan rekrutmen karyawan (non-guru) di modul career:
--   1) job_type ('guru'|'karyawan') di career_job_postings — default 'guru',
--      lowongan lama otomatis guru.
--   2) job_type di career_stages + seed 4 tahap karyawan (tanpa Microteaching).
--      UNIQUE stage_order dilebarkan jadi (stage_order, job_type) supaya
--      kedua tipe punya urutan 1..N sendiri.
--   3) Tabel career_pegawai_link (mirror career_guru_link) — tautan lamaran
--      accepted → baris pegawai. Konversi adalah SALIN (bukan pindah).
--   4) Perm konversi + daftar: career_pelamar_to_pegawai, career_pegawai_list
--      — menu tetap "Pelamar" (pola sama dengan career_pelamar_to_guru).
-- Rollback: database/migrations/012_rollback.sql (data pegawai hasil konversi
--   TIDAK dihapus oleh rollback).
-- ============================================================================

-- 1. job_type lowongan --------------------------------------------------------
ALTER TABLE `career_job_postings`
	ADD COLUMN `job_type` ENUM('guru','karyawan') NOT NULL DEFAULT 'guru'
	AFTER `education_level`;

-- 2. job_type tahap + seed tahap karyawan ------------------------------------
ALTER TABLE `career_stages`
	ADD COLUMN `job_type` ENUM('guru','karyawan') NOT NULL DEFAULT 'guru'
	AFTER `mode`;

-- Lebarkan UNIQUE stage_order → per (stage_order, job_type).
ALTER TABLE `career_stages`
	DROP INDEX `uq_stages_order`,
	ADD UNIQUE KEY `uq_stages_order_type` (`stage_order`, `job_type`);

INSERT INTO `career_stages` (`stage_order`, `name`, `mode`, `is_active`, `job_type`)
SELECT t.stage_order, t.name, t.mode, 1, 'karyawan' FROM (
	SELECT 1 AS stage_order, 'Seleksi Berkas' AS name, 'online' AS mode UNION ALL
	SELECT 2, 'Psikotes', 'offline' UNION ALL
	SELECT 3, 'Tes Psikolog', 'offline' UNION ALL
	SELECT 4, 'Interview Pimpinan', 'offline'
) t
WHERE NOT EXISTS (
	SELECT 1 FROM `career_stages` s
	WHERE s.job_type = 'karyawan' AND s.stage_order = t.stage_order AND s.name = t.name
);

-- 3. career_pegawai_link -------------------------------------------------------
CREATE TABLE IF NOT EXISTS `career_pegawai_link` (
  `id_link` int unsigned NOT NULL AUTO_INCREMENT,
  `id_application` int unsigned NOT NULL,
  `id_candidate` int unsigned NOT NULL,
  `id_pegawai` int NOT NULL,
  `converted_by` int DEFAULT NULL,
  `converted_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `snapshot_json` json DEFAULT NULL,
  PRIMARY KEY (`id_link`),
  UNIQUE KEY `uq_peglink_application` (`id_application`),
  KEY `idx_peglink_candidate` (`id_candidate`),
  KEY `idx_peglink_pegawai` (`id_pegawai`),
  CONSTRAINT `fk_peglink_application` FOREIGN KEY (`id_application`) REFERENCES `career_applications` (`id_application`) ON DELETE RESTRICT,
  CONSTRAINT `fk_peglink_candidate` FOREIGN KEY (`id_candidate`) REFERENCES `career_candidates` (`id_candidate`) ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- 4. Perm (menu tetap Pelamar, tanpa menu baru) -------------------------------
INSERT INTO aauth_perms (name, definition)
SELECT 'career_pegawai_list', 'Daftar pelamar karyawan & konversi ke pegawai'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'career_pegawai_list');

INSERT INTO aauth_perms (name, definition)
SELECT 'career_pelamar_to_pegawai', 'Konversi pelamar accepted menjadi pegawai'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'career_pelamar_to_pegawai');

-- Grant: grup pemegang career_pelamar_list / career_pelamar_decide
INSERT IGNORE INTO aauth_perm_to_group (perm_id, group_id)
SELECT p2.id, pm.group_id
FROM aauth_perms p2
JOIN aauth_perm_to_group pm
  ON pm.perm_id = (SELECT id FROM aauth_perms WHERE name = 'career_pelamar_list')
WHERE p2.name = 'career_pegawai_list';

INSERT IGNORE INTO aauth_perm_to_group (perm_id, group_id)
SELECT p2.id, pm.group_id
FROM aauth_perms p2
JOIN aauth_perm_to_group pm
  ON pm.perm_id = (SELECT id FROM aauth_perms WHERE name = 'career_pelamar_decide')
WHERE p2.name = 'career_pelamar_to_pegawai';
