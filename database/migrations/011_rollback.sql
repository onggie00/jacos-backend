-- 011 rollback: hapus perm menu kelulusan + menu Kelulusan KB & TK
DELETE FROM aauth_perm_to_group WHERE perm_id IN (SELECT id FROM aauth_perms WHERE name LIKE 'menu_kelulusan%');
DELETE FROM aauth_perms WHERE name LIKE 'menu_kelulusan%';
DELETE FROM `menu` WHERE label IN ('Kelulusan KB', 'Kelulusan TK') AND parent = (SELECT id FROM (SELECT id FROM `menu` WHERE label = 'Kelulusan PSB' AND parent = 0 LIMIT 1) x);
