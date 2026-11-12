-- 010: kolom is_login_app (boleh login mobile app via Login_password)
-- Keputusan: hanya Login_password difilter (SSO Login_v2 bebas); baris existing = 1 (aktif);
-- ortu = kolom terpisah is_login_app_ortu di tabel siswa.
SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION';

ALTER TABLE siswa_ft    ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1, ADD is_login_app_ortu TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE siswa_sd    ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1, ADD is_login_app_ortu TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE siswa_smp   ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1, ADD is_login_app_ortu TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE siswa_sma   ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1, ADD is_login_app_ortu TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE guru_ft      ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE guru_sd      ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE guru_smp     ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE guru_sma     ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE guru_tk      ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE pegawai      ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;

ALTER TABLE pimpinan_sd       ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE pimpinan_smp      ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE pimpinan_sma      ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE pimpinan_kb       ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE pimpinan_tk       ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
ALTER TABLE pimpinan_non_unit ADD is_login_app TINYINT(1) NOT NULL DEFAULT 1;
