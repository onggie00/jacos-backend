-- Rollback migration 013_career_pegawai_panel.sql
DELETE FROM menu WHERE label = 'Pelamar Karyawan' AND parent <> 0;
DELETE p2 FROM aauth_perm_to_group p2
JOIN aauth_perms p ON p.id = p2.perm_id
WHERE p.name IN ('menu_pelamar_karyawan','career_lowongan_export','career_pelamar_export','career_kandidat_detail','career_kandidat_export');
DELETE FROM aauth_perms WHERE name IN ('menu_pelamar_karyawan','career_lowongan_export','career_pelamar_export','career_kandidat_detail','career_kandidat_export');
ALTER TABLE `pegawai` DROP INDEX `uq_pegawai_emp_code`;
