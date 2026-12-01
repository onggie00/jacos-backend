-- Rollback migration 022.

ALTER TABLE `bni_res` DROP COLUMN `text_decrypt`;
ALTER TABLE `payment_response_bni` DROP COLUMN `payment_response`;
