-- Migration 019: kolom nama_bank di transaksi_lain_sd — bank pilihan user saat generate VA.
-- Idempotent. Rollback: 019_rollback.sql.
-- Bank lain (smp/sma/ft) menyusul kalau diinginkan — pola sama.

ALTER TABLE `transaksi_lain_sd`
  ADD COLUMN `nama_bank` varchar(100) NOT NULL DEFAULT '' COMMENT 'bank pilihan user (Generate_tagihan); kosong = ikut tipe_bank manajemen'
  AFTER `va_number`;
