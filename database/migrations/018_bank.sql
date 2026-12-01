-- Migration 018: tabel `bank` — master bank VA (BNI, BRI, BSI, ...).
-- Idempotent. Rollback: 018_rollback.sql.
--
-- Kolom:
--   id_bank    PK
--   nama_bank  nama tampilan + nilai yang disimpan di transaksi.nama_bank /
--              transaksi_spp.nama_bank (huruf besar, sama pola lama: 'BNI','BRI','BSI')
--   kode_bank  kode bank (persiapan; BI code / kode internal, boleh kosong)
--   img_bank   path logo di /uploads (relatif, dipakai utk tampilan app/web)
--   is_show    1 = tampil & bisa dipilih user
--   urutan     urutan tampil di list bank
--   warna_bank hex warna badge admin (opsional; NULL = default JACOS navy #2E3192)
--
-- CATATAN: kredensial VA (client_id/secret_key/url/prefix) TIDAK di tabel ini —
-- tetap di pengaturan_akun (pola lama). Bank dgn konfigurasi kosong
-- disembunyikan (difilter di API Get_bank & form pendaftaran).

CREATE TABLE IF NOT EXISTS `bank` (
  `id_bank` int NOT NULL AUTO_INCREMENT,
  `nama_bank` varchar(100) NOT NULL,
  `kode_bank` varchar(20) DEFAULT NULL,
  `img_bank` varchar(255) DEFAULT NULL,
  `is_show` tinyint(1) NOT NULL DEFAULT '1',
  `urutan` int NOT NULL DEFAULT '0',
  `warna_bank` varchar(9) DEFAULT NULL COMMENT 'hex warna badge admin, NULL = default JACOS #2E3192',
  PRIMARY KEY (`id_bank`),
  UNIQUE KEY `uk_bank_nama` (`nama_bank`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci;

-- Seed bank lama + BSI baru (img: uploads/logo_bni.png, logo_bri.png, BSI.png)
INSERT INTO `bank` (`nama_bank`, `kode_bank`, `img_bank`, `is_show`, `urutan`, `warna_bank`)
SELECT 'BNI', '009', 'logo_bni.png', 1, 1, '#f37021'
WHERE NOT EXISTS (SELECT 1 FROM `bank` WHERE nama_bank = 'BNI');

INSERT INTO `bank` (`nama_bank`, `kode_bank`, `img_bank`, `is_show`, `urutan`, `warna_bank`)
SELECT 'BRI', '002', 'logo_bri.png', 1, 2, '#003d79'
WHERE NOT EXISTS (SELECT 1 FROM `bank` WHERE nama_bank = 'BRI');

INSERT INTO `bank` (`nama_bank`, `kode_bank`, `img_bank`, `is_show`, `urutan`, `warna_bank`)
SELECT 'BSI', '451', 'BSI.png', 1, 3, NULL
WHERE NOT EXISTS (SELECT 1 FROM `bank` WHERE nama_bank = 'BSI');

-- Seed placeholder konfigurasi VA BSI (pengaturan_akun).
-- NAMA KEY FINAL menunggu dokumen integrasi BSI — kalau beda, cukup ganti
-- name_setting di sini + di pemakai (helper) tanpa ubah struktur.
-- value kosong = belum terkonfigurasi → BSI otomatis disembunyikan dr list bank.
INSERT INTO `pengaturan_akun` (`name_setting`, `value`, `updated_at`)
SELECT 'bsi_client_id', '', NOW()
WHERE NOT EXISTS (SELECT 1 FROM `pengaturan_akun` WHERE name_setting = 'bsi_client_id');

INSERT INTO `pengaturan_akun` (`name_setting`, `value`, `updated_at`)
SELECT 'bsi_secret_key', '', NOW()
WHERE NOT EXISTS (SELECT 1 FROM `pengaturan_akun` WHERE name_setting = 'bsi_secret_key');

INSERT INTO `pengaturan_akun` (`name_setting`, `value`, `updated_at`)
SELECT 'bsi_api_prod_url', '', NOW()
WHERE NOT EXISTS (SELECT 1 FROM `pengaturan_akun` WHERE name_setting = 'bsi_api_prod_url');

INSERT INTO `pengaturan_akun` (`name_setting`, `value`, `updated_at`)
SELECT 'bsi_prefix', '', NOW()
WHERE NOT EXISTS (SELECT 1 FROM `pengaturan_akun` WHERE name_setting = 'bsi_prefix');
