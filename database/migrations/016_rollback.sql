-- Rollback migration 016_bukutamu_api.sql
DELETE p2 FROM aauth_perm_to_group p2
JOIN aauth_perms p ON p.id = p2.perm_id
WHERE p.name IN ('bukutamu_view','bukutamu_update','bukutamu_export');
DELETE FROM aauth_perms WHERE name IN ('bukutamu_view','bukutamu_update','bukutamu_export');
DROP TABLE IF EXISTS `bukutamu_attempts`;
ALTER TABLE `buku_tamu`
  DROP COLUMN `status_changed_by`,
  DROP COLUMN `status_changed_at`;
