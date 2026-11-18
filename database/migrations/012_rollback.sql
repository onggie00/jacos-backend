-- ============================================================================
-- 012_rollback.sql — rollback 012_career_karyawan.sql
-- Data pegawai hasil konversi TIDAK dihapus oleh rollback (konversi = salin).
-- ============================================================================

-- Hapus perm career_pegawai
DELETE FROM aauth_perm_to_group
WHERE perm_id IN (SELECT id FROM aauth_perms WHERE name IN ('career_pegawai_list', 'career_pelamar_to_pegawai'));
DELETE FROM aauth_perms
WHERE name IN ('career_pegawai_list', 'career_pelamar_to_pegawai');

-- Hapus tahap karyawan yang belum terpakai (tanpa application_stages)
DELETE s FROM `career_stages` s
LEFT JOIN career_application_stages ast ON ast.id_stage = s.id_stage
WHERE s.job_type = 'karyawan' AND ast.id_stage IS NULL;

ALTER TABLE `career_stages`
	DROP INDEX `uq_stages_order_type`,
	ADD UNIQUE KEY `uq_stages_order` (`stage_order`);
ALTER TABLE `career_stages` DROP COLUMN `job_type`;
ALTER TABLE `career_job_postings` DROP COLUMN `job_type`;

DROP TABLE IF EXISTS `career_pegawai_link`;
