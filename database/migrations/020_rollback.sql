-- Rollback migration 020: hapus tabel + menu tagihan lain KB/TK.

DROP TABLE IF EXISTS `transaksi_lain_kb`;
DROP TABLE IF EXISTS `transaksi_lain_kb_manajemen`;
DROP TABLE IF EXISTS `transaksi_lain_tk`;
DROP TABLE IF EXISTS `transaksi_lain_tk_manajemen`;

DELETE FROM `menu` WHERE `link` IN (
  'administrator/tagihan_kb',
  'administrator/tagihan_tk',
  'administrator/transaksi_lain_kb_manajemen',
  'administrator/transaksi_lain_kb',
  'administrator/transaksi_lain_tk_manajemen',
  'administrator/transaksi_lain_tk'
);
