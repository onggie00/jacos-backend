-- 008: Login password semua role (siswa, ortu, guru, pegawai, pimpinan)
-- Default password akun tanpa password: JACOS25 (bcrypt di bawah).
-- Eksekusi di server produksi: mysql -u <user> -p jacos_db < 008_login_password_semua_role.sql
-- Rollback: 008_rollback.sql

-- Beberapa tabel lama punya default '0000-00-00' (tgl_lahir) — strict mode MySQL 8.4
-- menolak ALTER. Longgarkan sql_mode hanya untuk sesi migration ini.
SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION';

-- === 1. Kolom password ===
ALTER TABLE siswa_ft    ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE siswa_sd    ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE siswa_smp   ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE siswa_sma   ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE siswa_ft    ADD COLUMN password_ortu varchar(255) NULL AFTER token_expired_ortu;
ALTER TABLE siswa_sd    ADD COLUMN password_ortu varchar(255) NULL AFTER token_expired_ortu;
ALTER TABLE siswa_smp   ADD COLUMN password_ortu varchar(255) NULL AFTER token_expired_ortu;
ALTER TABLE siswa_sma   ADD COLUMN password_ortu varchar(255) NULL AFTER token_expired_ortu;
ALTER TABLE guru_ft     ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE guru_sd     ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE guru_smp    ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE guru_sma    ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE guru_tk     ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE pegawai     ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE pimpinan_sd ADD COLUMN password      varchar(255) NULL AFTER token_expired;
ALTER TABLE pimpinan_smp ADD COLUMN password     varchar(255) NULL AFTER token_expired;
ALTER TABLE pimpinan_sma ADD COLUMN password     varchar(255) NULL AFTER token_expired;

-- === 2. Tabel pimpinan baru: KB, TK, Non-Unit (persiapan, struktur = pimpinan_sma) ===
-- CREATE TABLE LIKE sudah ikut kolom password (dibuat setelah ALTER section 1)
CREATE TABLE pimpinan_kb LIKE pimpinan_sma;

CREATE TABLE pimpinan_tk LIKE pimpinan_sma;

CREATE TABLE pimpinan_non_unit LIKE pimpinan_sma;

-- === 3. Default password JACOS25 untuk semua akun tanpa password ===
-- bcrypt(JACOS25) = $2y$10$NufQlp77RdL72hMfxVvQf.We0hx4O7WHKb.DpzgnEsq2plxNAdGIq
SET @jacos25_hash = '$2y$10$NufQlp77RdL72hMfxVvQf.We0hx4O7WHKb.DpzgnEsq2plxNAdGIq';

UPDATE siswa_ft     SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE siswa_sd     SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE siswa_smp    SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE siswa_sma    SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE siswa_ft     SET password_ortu = @jacos25_hash WHERE password_ortu IS NULL;
UPDATE siswa_sd     SET password_ortu = @jacos25_hash WHERE password_ortu IS NULL;
UPDATE siswa_smp    SET password_ortu = @jacos25_hash WHERE password_ortu IS NULL;
UPDATE siswa_sma    SET password_ortu = @jacos25_hash WHERE password_ortu IS NULL;
UPDATE guru_ft      SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE guru_sd      SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE guru_smp     SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE guru_sma     SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE guru_tk      SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE pegawai      SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE pimpinan_sd  SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE pimpinan_smp SET password      = @jacos25_hash WHERE password      IS NULL;
UPDATE pimpinan_sma SET password      = @jacos25_hash WHERE password      IS NULL;

-- Catatan: password_ortu juga default JACOS25 (disetujui user).
-- KEAMANAN: semua akun lama punya password sama (JACOS25). Disarankan mass-reset
-- atau wajib ganti password saat login pertama sebelum produksi.
