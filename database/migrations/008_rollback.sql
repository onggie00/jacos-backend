-- 008 rollback: hapus kolom password & tabel pimpinan baru
SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION';

ALTER TABLE siswa_ft    DROP COLUMN password, DROP COLUMN password_ortu;
ALTER TABLE siswa_sd    DROP COLUMN password, DROP COLUMN password_ortu;
ALTER TABLE siswa_smp   DROP COLUMN password, DROP COLUMN password_ortu;
ALTER TABLE siswa_sma   DROP COLUMN password, DROP COLUMN password_ortu;
ALTER TABLE guru_ft     DROP COLUMN password;
ALTER TABLE guru_sd     DROP COLUMN password;
ALTER TABLE guru_smp    DROP COLUMN password;
ALTER TABLE guru_sma    DROP COLUMN password;
ALTER TABLE guru_tk     DROP COLUMN password;
ALTER TABLE pegawai     DROP COLUMN password;
ALTER TABLE pimpinan_sd DROP COLUMN password;
ALTER TABLE pimpinan_smp DROP COLUMN password;
ALTER TABLE pimpinan_sma DROP COLUMN password;
DROP TABLE IF EXISTS pimpinan_kb;
DROP TABLE IF EXISTS pimpinan_tk;
DROP TABLE IF EXISTS pimpinan_non_unit;
