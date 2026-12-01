-- Rollback migration 019: hapus kolom nama_bank transaksi_lain_sd.

ALTER TABLE `transaksi_lain_sd` DROP COLUMN `nama_bank`;
