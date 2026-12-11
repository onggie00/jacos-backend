-- ============================================================================
-- FASE 1 migrasi 04 — menu + permission modul admin Biaya Cicilan Admission
-- Pola sama dgn pengaturan_diskon_spp_menu_perms.sql; group 10 (Keuangan) + 25 (Admin PSB).
-- Idempotent.
-- ============================================================================

-- 1. Permissions
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'biaya_cicilan_admission_list', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'biaya_cicilan_admission_list');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'biaya_cicilan_admission_add', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'biaya_cicilan_admission_add');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'biaya_cicilan_admission_update', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'biaya_cicilan_admission_update');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'biaya_cicilan_admission_delete', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'biaya_cicilan_admission_delete');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'biaya_cicilan_admission_view', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'biaya_cicilan_admission_view');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'menu_biaya_cicilan_admission', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'menu_biaya_cicilan_admission');

-- 2. Group access (10 = Keuangan, 25 = Admin PSB)
INSERT INTO aauth_perm_to_group (`perm_id`, `group_id`)
SELECT p.id, g.id
FROM aauth_perms p
JOIN (SELECT 10 AS id UNION SELECT 25 AS id) g
WHERE (p.name LIKE 'biaya_cicilan_admission_%' OR p.name = 'menu_biaya_cicilan_admission')
  AND NOT EXISTS (
    SELECT 1 FROM aauth_perm_to_group pg
    WHERE pg.perm_id = p.id AND pg.group_id = g.id
  );

-- 3. Menu: anak dari parent yang sama dgn modul biaya_pendaftaran
SET @parent := (SELECT parent FROM menu WHERE link = 'administrator/biaya_pendaftaran' LIMIT 1);
SET @parent := IF(@parent IS NULL, 389, @parent);
SET @sort := IFNULL((SELECT MAX(sort) + 1 FROM menu WHERE parent = @parent), 60);

INSERT INTO menu (`label`, `type`, `icon_color`, `link`, `sort`, `parent`, `icon`, `menu_type_id`, `active`)
SELECT 'Biaya Cicilan Admission', 'menu', 'default', 'administrator/biaya_cicilan_admission', @sort, @parent, '', 1, 1 FROM DUAL
WHERE NOT EXISTS (SELECT 1 FROM menu WHERE link = 'administrator/biaya_cicilan_admission');

-- ============ ROLLBACK (jalankan manual bila perlu) ============
-- DELETE FROM menu WHERE link = 'administrator/biaya_cicilan_admission';
-- DELETE FROM aauth_perm_to_group WHERE perm_id IN (SELECT id FROM aauth_perms WHERE name LIKE 'biaya_cicilan_admission_%' OR name = 'menu_biaya_cicilan_admission');
-- DELETE FROM aauth_perms WHERE name LIKE 'biaya_cicilan_admission_%' OR name = 'menu_biaya_cicilan_admission';
