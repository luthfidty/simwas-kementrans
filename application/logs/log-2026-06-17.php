<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-06-17 09:59:57 --> 404 Page Not Found: uploads/lampiran/ebmn/scanac372bce657852cb4ea3d6577b182ca6.pdf
ERROR - 2026-06-17 10:00:26 --> 404 Page Not Found: uploads/lampiran/ebmn/scanac372bce657852cb4ea3d6577b182ca6.pdf
ERROR - 2026-06-17 11:14:28 --> 404 Page Not Found: ../../application/modules/ebmn/controllers/Manajemen/dokumen
ERROR - 2026-06-17 11:19:57 --> Query error: Unknown column 'u.pegawai_nama' in 'field list' - Invalid query: SELECT `a`.*, `u`.`pegawai_nama` as `nama_peminjam`
FROM `z_bmn_peminjaman` `a`
LEFT JOIN `users` `u` ON `a`.`created_by` = `u`.`id`
WHERE `a`.`deleted` =0
AND `a`.`file_scan_surat` != ''
AND `a`.`file_scan_surat` IS NOT NULL
ORDER BY `a`.`id` DESC
