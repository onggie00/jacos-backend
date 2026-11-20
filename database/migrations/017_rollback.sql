-- Rollback migration 017: hapus menu "Buku Tamu", perm menu_buku_tamu.

DELETE FROM aauth_perm_to_group
WHERE perm_id IN (SELECT id FROM aauth_perms WHERE name = 'menu_buku_tamu');

DELETE FROM aauth_perms WHERE name = 'menu_buku_tamu';

DELETE FROM `menu` WHERE link = 'administrator/buku_tamu';
