<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

ERROR - 2026-06-04 09:44:23 --> Query error: Data too long for column 'nomor' at row 1 - Invalid query: UPDATE `z_bmn_pengembalian` SET `nomor` = '11/T/LHP/DJPKN-III/PPN.02/01/2026', `tanggal` = '2026-06-04', `menerima_pegawai_id` = '1', `pengajuan_status` = 4, `mengetahui_pegawai_id` = '1', `mengetahui_pegawai_jabatan` = 'Pranata Komputer Ahli Pertama', `verifikasi` = 1, `verifikasi_by` = 1, `verifikasi_on` = '2026-06-04 09:44:23', `modified_by` = 1, `modified_username` = 'admin', `modified_on` = '2026-06-04 09:44:23'
WHERE `id` = '2'
ERROR - 2026-06-04 11:13:52 --> Query error: Data too long for column 'mengetahui_pegawai_jabatan' at row 1 - Invalid query: UPDATE `z_bmn_peminjaman` SET `nomor` = '11/T/LHP/DJPKN-III/PPN.02/01/2026', `internal_id` = '0', `tanggal_peminjaman` = '2026-06-04', `tanggal_pengembalian` = '2026-06-06', `tanggal_pengambilan` = '2026-06-04', `keterangan` = 'Penunjang tugas Operasional', `keterangan_tambahan` = '', `memvalidasi_pegawai_id` = 31, `menyetujui_pegawai_id` = 56, `mengetahui_pegawai_id` = '5', `mengetahui_pegawai_jabatan` = 'Kepala Bagian Fasilitasi Tindak Lanjut Hasil Pengawasan dan Umum', `status_master` = 0, `pengajuan_status` = 1, `verifikasi` = 0, `verifikasi_by` = NULL, `verifikasi_on` = NULL, `modified_by` = 1, `modified_username` = 'admin', `modified_on` = '2026-06-04 11:13:52'
WHERE `id` = '18'
ERROR - 2026-06-04 14:14:27 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 14:14:32 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 14:14:37 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 14:14:40 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 14:14:44 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 14:14:52 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 14:14:54 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 14:14:56 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 14:14:58 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 14:14:59 --> Severity: error --> Exception: syntax error, unexpected '<', expecting end of file C:\xampp\htdocs\simwas_kementrans\application\modules\ebmn\views\approval\verifikasi_pesanan_proses.php 187
ERROR - 2026-06-04 15:01:47 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:01:52 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-902'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:05:00 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:05:01 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-902'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:05:02 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:06:40 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:06:41 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:08:23 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:08:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:08:24 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:08:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:08:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:08:25 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:08:26 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:08:26 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`dele' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.nip as nip_mengetahui
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `a`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `a`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `a`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `f` ON `a`.`internal_id` = `f`.`internal_id`
WHERE `a`.`deleted` =0
AND `a`.`kode_pengajuan` = 'P-BMN-901'
AND `a`.`pengajuan_status` = '7'
AND a.nomor  = '11/T/LHP/DJPKN-III/PPN.02/01/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:47:29 --> Query error: Unknown column 'b.internal_id' in 'field list' - Invalid query: SELECT a.*, b.internal_id, b.aset_kategori, b.aset_id, b.pegawai_nip, b.pegawai_nama, b.pegawai_jabatan, c.signature as signature_pemakai, d.signature as signature_memvalidasi, d.nama as nama_memvalidasi, e.signature as signature_menyetujui, e.nama as nama_menyetujui, f.signature as signature_mengetahui, f.nama as nama_mengetahui, f.nip as nip_mengetahui, f.jabatan as jabatan_mengetahui, g.signature as signature_menerima, g.nama as nama_menerima, g.nip as nip_menerima, g.jabatan as jabatan_menerima
FROM `z_bmn_peminjaman` `a`
JOIN `z_bmn_pengembalian` `x` ON `a`.`id` = `x`.`peminjaman_id` AND `x`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `x`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `x`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `x`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `f` ON `x`.`menerima_pegawai_id` = `f`.`id` AND `f`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `g` ON `a`.`internal_id` = `g`.`internal_id`
WHERE `a`.`deleted` =0
AND `x`.`kode` = '576/R-BMN/06/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:49:47 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'JOIN `z_bmn_pengembalian` `x` ON `a`.`id` = `x`.`peminjaman_id` AND `x`.`deleted' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, c.jabatan as jabatan_memvalidasi, c.nip as nip_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.jabatan as jabatan_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.jabatan as jabatan_mengetahui, e.nip as nip_mengetahui, f.signature as signature_menerima, f.nama as nama_menerima, f.jabatan as jabatan_menerima, f.nip as nip_menerima, x.nomor as nomor_surat, x.kode as kode_pengembalian, x.tanggal as tanggal_penyerahan, x.pengajuan_status as pengajuan_status_pengembalian, x.mengetahui_pegawai_jabatan as mengetahui_pegawai_jabatan_pengembalian, g.nomor as nomor_st, g.tanggal as tanggal_st
JOIN `z_bmn_pengembalian` `x` ON `a`.`id` = `x`.`peminjaman_id` AND `x`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `x`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `x`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `x`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `f` ON `x`.`menerima_pegawai_id` = `f`.`id` AND `f`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `g` ON `a`.`internal_id` = `g`.`internal_id`
WHERE `a`.`deleted` =0
AND `x`.`kode` = '576/R-BMN/06/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:49:48 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'JOIN `z_bmn_pengembalian` `x` ON `a`.`id` = `x`.`peminjaman_id` AND `x`.`deleted' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, c.jabatan as jabatan_memvalidasi, c.nip as nip_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.jabatan as jabatan_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.jabatan as jabatan_mengetahui, e.nip as nip_mengetahui, f.signature as signature_menerima, f.nama as nama_menerima, f.jabatan as jabatan_menerima, f.nip as nip_menerima, x.nomor as nomor_surat, x.kode as kode_pengembalian, x.tanggal as tanggal_penyerahan, x.pengajuan_status as pengajuan_status_pengembalian, x.mengetahui_pegawai_jabatan as mengetahui_pegawai_jabatan_pengembalian, g.nomor as nomor_st, g.tanggal as tanggal_st
JOIN `z_bmn_pengembalian` `x` ON `a`.`id` = `x`.`peminjaman_id` AND `x`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `x`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `x`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `x`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `f` ON `x`.`menerima_pegawai_id` = `f`.`id` AND `f`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `g` ON `a`.`internal_id` = `g`.`internal_id`
WHERE `a`.`deleted` =0
AND `x`.`kode` = '576/R-BMN/06/2026'
ORDER BY `a`.`aset_kategori` ASC
ERROR - 2026-06-04 15:49:48 --> Query error: You have an error in your SQL syntax; check the manual that corresponds to your MariaDB server version for the right syntax to use near 'JOIN `z_bmn_pengembalian` `x` ON `a`.`id` = `x`.`peminjaman_id` AND `x`.`deleted' at line 2 - Invalid query: SELECT a.*, b.signature as signature_pemakai, c.signature as signature_memvalidasi, c.nama as nama_memvalidasi, c.jabatan as jabatan_memvalidasi, c.nip as nip_memvalidasi, d.signature as signature_menyetujui, d.nama as nama_menyetujui, d.jabatan as jabatan_menyetujui, d.nip as nip_menyetujui, e.signature as signature_mengetahui, e.nama as nama_mengetahui, e.jabatan as jabatan_mengetahui, e.nip as nip_mengetahui, f.signature as signature_menerima, f.nama as nama_menerima, f.jabatan as jabatan_menerima, f.nip as nip_menerima, x.nomor as nomor_surat, x.kode as kode_pengembalian, x.tanggal as tanggal_penyerahan, x.pengajuan_status as pengajuan_status_pengembalian, x.mengetahui_pegawai_jabatan as mengetahui_pegawai_jabatan_pengembalian, g.nomor as nomor_st, g.tanggal as tanggal_st
JOIN `z_bmn_pengembalian` `x` ON `a`.`id` = `x`.`peminjaman_id` AND `x`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `b` ON `a`.`pegawai_id` = `b`.`id` AND `b`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `c` ON `x`.`memvalidasi_pegawai_id` = `c`.`id` AND `c`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `d` ON `x`.`menyetujui_pegawai_id` = `d`.`id` AND `d`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `e` ON `x`.`mengetahui_pegawai_id` = `e`.`id` AND `e`.`deleted` = 0
LEFT JOIN `z_manajemen_auditor` `f` ON `x`.`menerima_pegawai_id` = `f`.`id` AND `f`.`deleted` = 0
LEFT JOIN `z_audit_internal_surat_tugas` `g` ON `a`.`internal_id` = `g`.`internal_id`
WHERE `a`.`deleted` =0
AND `x`.`kode` = '576/R-BMN/06/2026'
ORDER BY `a`.`aset_kategori` ASC
