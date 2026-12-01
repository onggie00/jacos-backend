-- Migration 021: klon permission aauth modul tagihan lain SD -> KB/TK
-- + mapping grup sama seperti SD. Idempotent (cek NOT EXISTS).

INSERT INTO `aauth_perms` (`name`, `definition`)
SELECT REPLACE(p.`name`, 'transaksi_lain_sd', CONCAT('transaksi_lain_', j.`j`)), p.`definition`
FROM `aauth_perms` p
CROSS JOIN (SELECT 'kb' AS `j` UNION ALL SELECT 'tk') j
WHERE NOT EXISTS (
  SELECT 1 FROM `aauth_perms` q
  WHERE q.`name` = REPLACE(p.`name`, 'transaksi_lain_sd', CONCAT('transaksi_lain_', j.`j`))
);

-- grup yang punya perm SD (semua group_id di aauth_perm_to_group utk perm SD)
INSERT INTO `aauth_perm_to_group` (`perm_id`, `group_id`)
SELECT np.`id`, pg.`group_id`
FROM (SELECT 'kb' AS `j` UNION ALL SELECT 'tk') jc
JOIN `aauth_perms` op ON op.`name` LIKE 'transaksi\_lain\_sd\_%'
JOIN `aauth_perm_to_group` pg ON pg.`perm_id` = op.`id`
JOIN `aauth_perms` np ON np.`name` = REPLACE(op.`name`, 'transaksi_lain_sd', CONCAT('transaksi_lain_', jc.`j`))
WHERE NOT EXISTS (SELECT 1 FROM `aauth_perm_to_group` x WHERE x.`perm_id` = np.`id` AND x.`group_id` = pg.`group_id`);
