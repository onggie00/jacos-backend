-- rollback 010_is_login_app.sql
SET SESSION sql_mode = 'NO_ENGINE_SUBSTITUTION';

ALTER TABLE siswa_ft    DROP is_login_app, DROP is_login_app_ortu;
ALTER TABLE siswa_sd    DROP is_login_app, DROP is_login_app_ortu;
ALTER TABLE siswa_smp   DROP is_login_app, DROP is_login_app_ortu;
ALTER TABLE siswa_sma   DROP is_login_app, DROP is_login_app_ortu;

ALTER TABLE guru_ft      DROP is_login_app;
ALTER TABLE guru_sd      DROP is_login_app;
ALTER TABLE guru_smp     DROP is_login_app;
ALTER TABLE guru_sma     DROP is_login_app;
ALTER TABLE guru_tk      DROP is_login_app;

ALTER TABLE pegawai      DROP is_login_app;

ALTER TABLE pimpinan_sd       DROP is_login_app;
ALTER TABLE pimpinan_smp      DROP is_login_app;
ALTER TABLE pimpinan_sma      DROP is_login_app;
ALTER TABLE pimpinan_kb       DROP is_login_app;
ALTER TABLE pimpinan_tk       DROP is_login_app;
ALTER TABLE pimpinan_non_unit DROP is_login_app;
