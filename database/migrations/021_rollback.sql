-- Rollback migration 021: hapus perm + grup-mapping tagihan lain KB/TK.

DELETE pg FROM `aauth_perm_to_group` pg
JOIN `aauth_perms` p ON p.`id` = pg.`perm_id`
WHERE p.`name` LIKE 'transaksi\_lain\_kb\_%' OR p.`name` LIKE 'transaksi\_lain\_tk\_%';

DELETE FROM `aauth_perms`
WHERE `name` LIKE 'transaksi\_lain\_kb\_%' OR `name` LIKE 'transaksi\_lain\_tk\_%';
