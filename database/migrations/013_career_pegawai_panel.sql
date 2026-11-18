-- ============================================================================
-- Migration 013: perbaikan audit panel career (2026-11-18)
--   1. UNIQUE emp_code di pegawai (anti-dup race konversi; email tetap
--      app-level karena 11 pegawai lama tanpa email — UNIQUE '' bakal
--      tabrakan sendiri).
--   2. Perm menu "Pelamar Karyawan" (career_pegawai) + perm export/detail.
--   3. Menu anak Karier: Pelamar Karyawan → administrator/career_pegawai.
-- Rollback: database/migrations/013_rollback.sql
-- ============================================================================

-- 1. UNIQUE emp_code ---------------------------------------------------------
-- Pre-check duplikat sudah dijalankan manual sebelum jalan: 0 baris duplikat,
-- semua emp_code terisi. Kalau di DB lain masih ada dup, ALTER di bawah akan
-- gagal dengan error 1062 (aman, tidak setengah-jalan).
ALTER TABLE `pegawai`
    ADD UNIQUE KEY `uq_pegawai_emp_code` (`emp_code`);

-- 2. Perm --------------------------------------------------------------------
INSERT INTO aauth_perms (name, definition)
SELECT 'menu_pelamar_karyawan', 'Tampil menu Pelamar Karyawan (sidebar)'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'menu_pelamar_karyawan');

INSERT INTO aauth_perms (name, definition)
SELECT 'career_lowongan_export', 'Export excel daftar lowongan'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'career_lowongan_export');

INSERT INTO aauth_perms (name, definition)
SELECT 'career_pelamar_export', 'Export excel daftar pelamar'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'career_pelamar_export');

INSERT INTO aauth_perms (name, definition)
SELECT 'career_kandidat_detail', 'Lihat detail kandidat (PII profil & dokumen)'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'career_kandidat_detail');

INSERT INTO aauth_perms (name, definition)
SELECT 'career_kandidat_export', 'Export excel daftar kandidat'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'career_kandidat_export');

-- Grant mengikuti grup pemegang perm induk masing-masing.
INSERT IGNORE INTO aauth_perm_to_group (perm_id, group_id)
SELECT p2.id, pm.group_id
FROM aauth_perms p2
JOIN aauth_perm_to_group pm
  ON pm.perm_id = (SELECT id FROM aauth_perms WHERE name = 'career_pegawai_list')
WHERE p2.name = 'menu_pelamar_karyawan';

INSERT IGNORE INTO aauth_perm_to_group (perm_id, group_id)
SELECT p2.id, pm.group_id
FROM aauth_perms p2
JOIN aauth_perm_to_group pm
  ON pm.perm_id = (SELECT id FROM aauth_perms WHERE name = 'career_lowongan_list')
WHERE p2.name = 'career_lowongan_export';

INSERT IGNORE INTO aauth_perm_to_group (perm_id, group_id)
SELECT p2.id, pm.group_id
FROM aauth_perms p2
JOIN aauth_perm_to_group pm
  ON pm.perm_id = (SELECT id FROM aauth_perms WHERE name = 'career_pelamar_list')
WHERE p2.name = 'career_pelamar_export';

INSERT IGNORE INTO aauth_perm_to_group (perm_id, group_id)
SELECT p2.id, pm.group_id
FROM aauth_perms p2
JOIN aauth_perm_to_group pm
  ON pm.perm_id = (SELECT id FROM aauth_perms WHERE name = 'career_kandidat_list')
WHERE p2.name IN ('career_kandidat_detail', 'career_kandidat_export');

-- 3. Menu anak Karier ---------------------------------------------------------
INSERT INTO menu (label, type, icon_color, link, sort, parent, icon, menu_type_id, active)
SELECT 'Pelamar Karyawan', 'menu', '', '{admin_url}/career_pegawai', 906,
       (SELECT id FROM (SELECT id FROM menu WHERE label = 'Karier' AND parent = 0 LIMIT 1) t),
       '', 1, 1
FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE label = 'Pelamar Karyawan' AND parent <> 0);
