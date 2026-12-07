-- =====================================================================
-- Tabel: form_kendala_app
-- Form publik "Form Kendala JACOS Hub" (tanpa login — endpoint Play
-- Store & app mobile JACOS). Port dari labschool form_kendala_app.
-- Dibuat: 2026-12-07  |  Modul: form_kendala_app
-- Catatan: MySQL 5.7+ compatible (aman untuk production)
-- =====================================================================

CREATE TABLE IF NOT EXISTS `form_kendala_app` (
  `id_kendala` int(11) NOT NULL AUTO_INCREMENT,
  `nama` varchar(100) NOT NULL,
  `email` varchar(150) DEFAULT NULL,
  `no_hp` varchar(30) DEFAULT NULL,
  `peran` varchar(30) NOT NULL,
  `jenis_kendala` varchar(50) NOT NULL,
  `modul` varchar(100) DEFAULT NULL,
  `deskripsi` text NOT NULL,
  `screenshot` varchar(255) DEFAULT NULL,
  `versi_app` varchar(30) DEFAULT NULL,
  `ip_address` varchar(45) DEFAULT NULL,
  `status` varchar(20) NOT NULL DEFAULT 'baru',
  `created_at` datetime DEFAULT NULL,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id_kendala`),
  KEY `idx_status` (`status`),
  KEY `idx_created_at` (`created_at`),
  KEY `idx_ip` (`ip_address`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- Contoh query operasional (baca laporan kendala):
--   SELECT * FROM form_kendala_app WHERE status = 'baru' ORDER BY created_at DESC;
--   UPDATE form_kendala_app SET status = 'diproses' WHERE id_kendala = 12;
