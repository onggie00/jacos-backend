-- Migration 022: catatan penuh response bank di webhook BNI.
-- bni_res.text_decrypt = payload hasil decrypt (raw sudah ada di kolom text).
-- payment_response_bni.payment_response = json lengkap hasil decrypt.
-- Idempotent. Rollback: 022_rollback.sql.

ALTER TABLE `bni_res`
  ADD COLUMN `text_decrypt` text NULL COMMENT 'payload hasil decrypt BniEnc; NULL bila decrypt gagal'
  AFTER `text`;

ALTER TABLE `payment_response_bni`
  ADD COLUMN `payment_response` text NULL COMMENT 'json lengkap hasil decrypt webhook BNI'
  AFTER `trx_id`;
