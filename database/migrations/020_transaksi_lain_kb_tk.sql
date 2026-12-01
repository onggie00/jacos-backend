-- Migration 020: tabel tagihan lain KB/TK (clone struktur SD, nama_bank langsung ada)
-- + menu admin "Tagihan KB"/"Tagihan TK" di bawah parent "Tagihan Lainnya" (id 311).
-- Idempotent (CREATE TABLE IF NOT EXISTS, menu cek duplikat).

CREATE TABLE IF NOT EXISTS `transaksi_lain_kb` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_siswa_aktif` int NOT NULL,
  `id_transaksi_lain` int NOT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `va_number` varchar(30) NOT NULL,
  `nama_bank` varchar(100) NOT NULL DEFAULT '' COMMENT 'bank pilihan user (Generate_tagihan); kosong = ikut tipe_bank manajemen',
  `kode_tagihan` varchar(100) NOT NULL,
  `file_kwitansi` varchar(255) NOT NULL,
  `nominal_bayar` bigint NOT NULL,
  `status_transaksi` tinyint(1) NOT NULL DEFAULT '0',
  `expired_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `transaksi_lain_kb_manajemen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_kategori` int NOT NULL,
  `nama_transaksi` varchar(100) NOT NULL,
  `keterangan` text NOT NULL,
  `nominal` bigint NOT NULL,
  `id_tahun_ajaran` int NOT NULL,
  `id_tingkatan` varchar(100) NOT NULL,
  `id_kelas` varchar(100) NOT NULL,
  `id_siswa` varchar(255) DEFAULT NULL,
  `tanggal_tagihan_mulai` datetime NOT NULL,
  `tanggal_tagihan_selesai` datetime NOT NULL,
  `tipe_bank` varchar(3) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `transaksi_lain_tk` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_siswa_aktif` int NOT NULL,
  `id_transaksi_lain` int NOT NULL,
  `tanggal_bayar` datetime DEFAULT NULL,
  `va_number` varchar(30) NOT NULL,
  `nama_bank` varchar(100) NOT NULL DEFAULT '' COMMENT 'bank pilihan user (Generate_tagihan); kosong = ikut tipe_bank manajemen',
  `kode_tagihan` varchar(100) NOT NULL,
  `file_kwitansi` varchar(255) NOT NULL,
  `nominal_bayar` bigint NOT NULL,
  `status_transaksi` tinyint(1) NOT NULL DEFAULT '0',
  `expired_at` datetime DEFAULT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` datetime DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

CREATE TABLE IF NOT EXISTS `transaksi_lain_tk_manajemen` (
  `id` int NOT NULL AUTO_INCREMENT,
  `id_kategori` int NOT NULL,
  `nama_transaksi` varchar(100) NOT NULL,
  `keterangan` text NOT NULL,
  `nominal` bigint NOT NULL,
  `id_tahun_ajaran` int NOT NULL,
  `id_tingkatan` varchar(100) NOT NULL,
  `id_kelas` varchar(100) NOT NULL,
  `id_siswa` varchar(255) DEFAULT NULL,
  `tanggal_tagihan_mulai` datetime NOT NULL,
  `tanggal_tagihan_selesai` datetime NOT NULL,
  `tipe_bank` varchar(3) NOT NULL,
  `created_at` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `created_by` int NOT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- menu: anak "Tagihan Lainnya" (parent 311), pola sama seperti jenjang lain
INSERT INTO `menu` (`label`, `type`, `icon_color`, `link`, `sort`, `parent`, `icon`, `menu_type_id`, `active`)
SELECT 'Tagihan KB', 'menu', 'text-yellow', 'administrator/tagihan_kb', 94, 311, '', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM (SELECT 1 FROM `menu` WHERE `link` = 'administrator/tagihan_kb') x);

INSERT INTO `menu` (`label`, `type`, `icon_color`, `link`, `sort`, `parent`, `icon`, `menu_type_id`, `active`)
SELECT 'Tagihan TK', 'menu', 'text-yellow', 'administrator/tagihan_tk', 95, 311, '', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM (SELECT 1 FROM `menu` WHERE `link` = 'administrator/tagihan_tk') x);

INSERT INTO `menu` (`label`, `type`, `icon_color`, `link`, `sort`, `parent`, `icon`, `menu_type_id`, `active`)
SELECT 'Buat Tagihan', 'menu', 'text-red', 'administrator/transaksi_lain_kb_manajemen', 96, (SELECT id FROM (SELECT id FROM `menu` WHERE `link` = 'administrator/tagihan_kb') x), '', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM (SELECT 1 FROM `menu` WHERE `link` = 'administrator/transaksi_lain_kb_manajemen') x);

INSERT INTO `menu` (`label`, `type`, `icon_color`, `link`, `sort`, `parent`, `icon`, `menu_type_id`, `active`)
SELECT 'List Tagihan Siswa', 'menu', 'default', 'administrator/transaksi_lain_kb', 97, (SELECT id FROM (SELECT id FROM `menu` WHERE `link` = 'administrator/tagihan_kb') x), '', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM (SELECT 1 FROM `menu` WHERE `link` = 'administrator/transaksi_lain_kb') x);

INSERT INTO `menu` (`label`, `type`, `icon_color`, `link`, `sort`, `parent`, `icon`, `menu_type_id`, `active`)
SELECT 'Buat Tagihan', 'menu', 'text-red', 'administrator/transaksi_lain_tk_manajemen', 98, (SELECT id FROM (SELECT id FROM `menu` WHERE `link` = 'administrator/tagihan_tk') x), '', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM (SELECT 1 FROM `menu` WHERE `link` = 'administrator/transaksi_lain_tk_manajemen') x);

INSERT INTO `menu` (`label`, `type`, `icon_color`, `link`, `sort`, `parent`, `icon`, `menu_type_id`, `active`)
SELECT 'List Tagihan Siswa', 'menu', 'default', 'administrator/transaksi_lain_tk', 99, (SELECT id FROM (SELECT id FROM `menu` WHERE `link` = 'administrator/tagihan_tk') x), '', 1, 1
WHERE NOT EXISTS (SELECT 1 FROM (SELECT 1 FROM `menu` WHERE `link` = 'administrator/transaksi_lain_tk') x);
