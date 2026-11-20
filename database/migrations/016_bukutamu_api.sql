-- ============================================================================
-- Migration 016: pelengkap API modul buku_tamu (2026-11-20)
--   1. Kolom audit status di buku_tamu (PRD §8: semua perubahan status
--      tercatat waktu + user admin).
--   2. Tabel bukutamu_attempts — rate limit publik per-IP
--      (PRD FR-10: maks 5 submit sukses/jam, 20 percobaan/jam → 429).
--   3. Perm Aauth bukutamu_view / bukutamu_update / bukutamu_export,
--      grant ke grup Admin (1) (PRD §6.2.5).
-- Rollback: database/migrations/016_rollback.sql
-- ============================================================================

-- 1. Kolom audit status -------------------------------------------------------
ALTER TABLE `buku_tamu`
  ADD COLUMN `status_changed_at` DATETIME DEFAULT NULL COMMENT 'waktu terakhir perubahan status' AFTER `status`,
  ADD COLUMN `status_changed_by` INT UNSIGNED DEFAULT NULL COMMENT 'id user admin yang terakhir mengubah status' AFTER `status_changed_at`;

-- 2. Tabel rate limit ----------------------------------------------------------
CREATE TABLE IF NOT EXISTS `bukutamu_attempts` (
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,
  `ip_address` VARCHAR(45) NOT NULL COMMENT 'IPv4/IPv6 klien',
  `action` VARCHAR(20) NOT NULL DEFAULT 'submit' COMMENT 'jenis percobaan (submit)',
  `succeeded` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '1 = percobaan sukses',
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (`id`),
  KEY `ix_bukutamu_attempts_ip_action_created` (`ip_address`, `action`, `created_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
  COMMENT='Log percobaan publik buku tamu untuk rate limit per-IP';

-- 3. Perm + grant grup Admin (1) ------------------------------------------------
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'bukutamu_view', 'Lihat daftar & detail buku tamu (API admin)'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'bukutamu_view');

INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'bukutamu_update', 'Ubah status/catatan/checkin buku tamu (API admin)'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'bukutamu_update');

INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'bukutamu_export', 'Export Excel buku tamu (API admin)'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'bukutamu_export');

INSERT IGNORE INTO aauth_perm_to_group (perm_id, group_id)
SELECT p.id, 1
FROM aauth_perms p
WHERE p.name IN ('bukutamu_view', 'bukutamu_update', 'bukutamu_export');
