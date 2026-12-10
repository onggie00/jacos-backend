-- Mock BNI eCollection (UAT) — tabel state billing tiruan.
-- Dipakai controller apiapp/Mock_bni_api.php. Jalankan sekali:
--   mysql -u <user> -p <dbname> < database/mock_bni_billing_migration.sql
-- Catatan: ini endpoint MOCK untuk uji TC-01..TC-22 (dok BA UAT BNI).
-- HAPUS tabel + file controller setelah UAT selesai (lihat README collection Bruno).
CREATE TABLE IF NOT EXISTS mock_bni_billing (
  id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,
  client_id VARCHAR(20) NOT NULL,
  type VARCHAR(20) NOT NULL,
  trx_id VARCHAR(100) NOT NULL,
  virtual_account VARCHAR(32) NOT NULL,
  trx_amount BIGINT NOT NULL DEFAULT 0,
  cumulative_payment_amount BIGINT NOT NULL DEFAULT 0,
  billing_type CHAR(1) NOT NULL,
  datetime_expired VARCHAR(40) NOT NULL,
  description TEXT,
  customer_name VARCHAR(100),
  customer_email VARCHAR(100),
  customer_phone VARCHAR(30),
  va_status VARCHAR(10) NOT NULL DEFAULT 'active',
  created_at DATETIME NOT NULL,
  updated_at DATETIME NOT NULL,
  UNIQUE KEY uk_trx_id (trx_id),
  KEY idx_va (virtual_account)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
