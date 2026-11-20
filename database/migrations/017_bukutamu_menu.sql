-- Migration 017: menu + perm menu halaman admin "Buku Tamu"
-- Idempotent. Rollback: 017_rollback.sql.
-- Perm modul bukutamu_view/update/export SUDAH ada di 016.
--
-- 1. Menu "Buku Tamu" di bawah parent dengan label "Data PSB" (dicari via
--    label, bukan hardcode id). Sort = max(sort) sibling + 1.
-- 2. Perm sidebar menu_buku_tamu + grant grup Admin (id 1).
--    Halaman tetap di-guard bukutamu_view di controller.

INSERT INTO `menu` (`label`, `type`, `icon_color`, `link`, `sort`, `parent`, `icon`, `menu_type_id`, `active`)
SELECT 'Buku Tamu', 'menu', 'default', 'administrator/buku_tamu',
       (SELECT COALESCE(MAX(m.sort), 0) + 1 FROM `menu` m WHERE m.parent = p.id),
       p.id, '', 1, 1
FROM `menu` p
WHERE p.label = 'Data PSB' AND p.menu_type_id = 1 AND p.parent = 0
  AND NOT EXISTS (SELECT 1 FROM `menu` x WHERE x.link = 'administrator/buku_tamu');

INSERT INTO aauth_perms (`name`, `definition`)
SELECT 'menu_buku_tamu', 'Tampil menu Buku Tamu (sidebar)'
WHERE NOT EXISTS (SELECT 1 FROM aauth_perms WHERE name = 'menu_buku_tamu');

-- Grant menu ke grup Admin (id 1)
INSERT IGNORE INTO aauth_perm_to_group (perm_id, group_id)
SELECT pm.id, 1
FROM aauth_perms pm
WHERE pm.name = 'menu_buku_tamu';
