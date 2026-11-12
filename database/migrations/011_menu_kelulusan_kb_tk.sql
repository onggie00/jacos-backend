-- 011: Menu Kelulusan KB & TK (dashboard_psb) untuk jacos
-- Lanjutan 009: menambah anak "Kelulusan KB" & "Kelulusan TK" di grup "Kelulusan PSB" (sort 4-5).
-- Tabel menu jacos: kolom (label, type, icon_color, link, sort, parent, icon, menu_type_id, active)

SET @id_kelulusan := (SELECT id FROM `menu` WHERE label = 'Kelulusan PSB' AND parent = 0 LIMIT 1);

INSERT INTO `menu` (`label`, `type`, `icon_color`, `link`, `sort`, `parent`, `icon`, `menu_type_id`, `active`)
VALUES
	('Kelulusan KB', 'menu', NULL, 'administrator/dashboard_psb/kelulusan_kb', 4, @id_kelulusan, '', 1, 1),
	('Kelulusan TK', 'menu', NULL, 'administrator/dashboard_psb/kelulusan_tk', 5, @id_kelulusan, '', 1, 1);

-- 2. Permissions menu (sidebar memfilter dgn perm menu_<label_lower_underscore>) ------
-- 009 kelupaan membuat perm menu kelulusan (grup "Kelulusan PSB" tidak terlihat) -> ikut dibereskan di sini.
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'menu_kelulusan_psb', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'menu_kelulusan_psb');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'menu_kelulusan_ft', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'menu_kelulusan_ft');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'menu_kelulusan_ppsbb_ft', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'menu_kelulusan_ppsbb_ft');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'menu_kelulusan_sd', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'menu_kelulusan_sd');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'menu_kelulusan_kb', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'menu_kelulusan_kb');
INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'menu_kelulusan_tk', '' FROM DUAL WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'menu_kelulusan_tk');

-- 3. Beri grup Admin (1), Admin PSB (25), Keuangan (10) utk semua perm menu kelulusan --
INSERT INTO aauth_perm_to_group (`perm_id`, `group_id`)
SELECT p.id, g.id
FROM aauth_perms p
JOIN (SELECT 1 AS id UNION SELECT 25 AS id UNION SELECT 10 AS id) g
WHERE p.name LIKE 'menu_kelulusan%'
  AND NOT EXISTS (
    SELECT 1 FROM aauth_perm_to_group pg
    WHERE pg.perm_id = p.id AND pg.group_id = g.id
  );
