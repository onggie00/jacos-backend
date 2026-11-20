-- ============================================================================
-- Migration 015: tabel buku_tamu (2026-11-20)
--   Buku tamu open house / kunjungan calon peserta didik (KB/TK, konsultasi).
--   Kolom inti sesuai form referensi; kolom ekstensi nullable (form bertahap);
--   kolom admin untuk alur scheduling & checkin/checkout.
--   Semua nilai terbatas (jenjang_minat, tahun_ajaran, status, sumber_info)
--   divalidasi di aplikasi (VARCHAR, bukan ENUM) agar mudah diubah.
-- Rollback: database/migrations/015_rollback.sql
-- ============================================================================

CREATE TABLE IF NOT EXISTS `buku_tamu` (
  -- PK
  `id` BIGINT UNSIGNED NOT NULL AUTO_INCREMENT,

  -- Kolom inti (form referensi)
  `nama_orangtua` VARCHAR(150) NOT NULL COMMENT 'nama orang tua/wali pengisi form',
  `nama_panggilan_anak` VARCHAR(100) NOT NULL COMMENT 'nama panggilan anak calon peserta didik',
  `usia_anak_tahun` TINYINT UNSIGNED NOT NULL COMMENT 'usia anak - bagian tahun',
  `usia_anak_bulan` TINYINT UNSIGNED NOT NULL DEFAULT 0 COMMENT 'usia anak - sisa bulan',
  `jenjang_minat` VARCHAR(20) NOT NULL COMMENT 'KB | TK_A | TK_B | KONSULTASI (validasi di aplikasi)',
  `tahun_ajaran` VARCHAR(20) NOT NULL COMMENT '2027/2028 | TAHUN_BERIKUTNYA | BELUM_MENENTUKAN (validasi di aplikasi)',

  -- Kolom ekstensi (form bertahap, boleh NULL)
  `no_whatsapp` VARCHAR(20) DEFAULT NULL COMMENT 'nomor WhatsApp kontak',
  `email` VARCHAR(150) DEFAULT NULL,
  `topik_ditanyakan` JSON DEFAULT NULL COMMENT 'array topik yang ditanyakan (JSON)',
  `pertanyaan_lain` TEXT DEFAULT NULL COMMENT 'isi bebas bila topik = lainnya',
  `ingin_tour` TINYINT(1) NOT NULL DEFAULT 0 COMMENT '0=ingin tour sekolah',
  `tanggal_kunjungan` DATE DEFAULT NULL,
  `sesi_kunjungan` VARCHAR(20) DEFAULT NULL COMMENT 'pagi | siang | sore (validasi di aplikasi)',
  `jumlah_peserta` TINYINT UNSIGNED DEFAULT NULL,
  `anak_ikut` TINYINT(1) DEFAULT NULL COMMENT '1=anak ikut saat kunjungan',
  `sumber_info` VARCHAR(30) DEFAULT NULL COMMENT 'sumber tahu sekolah (validasi di aplikasi)',
  `sumber_info_lainnya` VARCHAR(100) DEFAULT NULL COMMENT 'isi bebas bila sumber_info = lainnya',
  `pesan` TEXT DEFAULT NULL,
  `consent_at` DATETIME DEFAULT NULL COMMENT 'waktu persetujuan kebijakan data',

  -- Kolom sistem/admin
  `kode_tiket` VARCHAR(20) NOT NULL COMMENT 'kode unik tiket kunjungan',
  `status` VARCHAR(20) NOT NULL DEFAULT 'baru' COMMENT 'baru|terjadwal|hadir|selesai|batal|tidak_hadir (validasi di aplikasi)',
  `catatan_admin` TEXT DEFAULT NULL,
  `checkin_at` DATETIME DEFAULT NULL,
  `checkout_at` DATETIME DEFAULT NULL,
  `ip_address` VARCHAR(45) DEFAULT NULL COMMENT 'IPv4/IPv6 pengisi form',
  `user_agent` VARCHAR(255) DEFAULT NULL,
  `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
  `updated_at` DATETIME DEFAULT NULL ON UPDATE CURRENT_TIMESTAMP,
  `deleted_at` DATETIME DEFAULT NULL COMMENT 'soft delete',

  PRIMARY KEY (`id`),
  UNIQUE KEY `uk_buku_tamu_kode_tiket` (`kode_tiket`),
  KEY `ix_buku_tamu_created_at` (`created_at`),
  KEY `ix_buku_tamu_tanggal_kunjungan` (`tanggal_kunjungan`),
  KEY `ix_buku_tamu_jenjang_minat` (`jenjang_minat`),
  KEY `ix_buku_tamu_status` (`status`),
  KEY `ix_buku_tamu_tahun_ajaran` (`tahun_ajaran`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_0900_ai_ci
  COMMENT='Buku tamu open house / kunjungan calon peserta didik';
