<?php
if ($jumlah_pka_done == $jumlah_pka_all) { $bg_badget_pka = 'success'; } else { $bg_badget_pka = 'danger'; }
if ($jumlah_obrik_done == $jumlah_obrik_all) { $bg_badget_obrik = 'success'; } else { $bg_badget_obrik = 'danger'; }
if ($jumlah_tao_done == $jumlah_tao_all) { $bg_badget_tao = 'success'; } else { $bg_badget_tao = 'danger'; }
if ($jumlah_kksar1_done == $jumlah_kksar1_all) { $bg_badget_kksar1 = 'success'; } else { $bg_badget_kksar1 = 'danger'; }
if ($jumlah_kksar2_done == $jumlah_kksar2_all) { $bg_badget_kksar2 = 'success'; } else { $bg_badget_kksar2 = 'danger'; }
if ($jumlah_kksar3_done == $jumlah_kksar3_all) { $bg_badget_kksar3 = 'success'; } else { $bg_badget_kksar3 = 'danger'; }
if ($jumlah_tanggapan_done == $jumlah_tanggapan_all) { $bg_badget_tanggapan = 'success'; } else { $bg_badget_tanggapan = 'danger'; }
if ($jumlah_lhp_konsep_done > 0) { $bg_badget_lhp_konsep = 'success'; } else { $bg_badget_lhp_konsep = 'danger'; }
if ($jumlah_lhp_final_done > 0) { $bg_badget_lhp_final = 'success'; } else { $bg_badget_lhp_final = 'danger'; }
?>
<table class="table table-sm fs14 ffRoboto">
	<tbody>
		<tr>
			<td>Program Kerja Audit</td>
			<td align="right"><span class="badge badge-<?=$bg_badget_pka?>"><?=$jumlah_pka_done?>/<?=$jumlah_pka_all?></span></td>
		</tr>
		<tr>
			<td>Obyek Pemeriksaan (Satuan Kerja)</td>
			<td align="right"><span class="badge badge-<?=$bg_badget_obrik?>"><?=$jumlah_obrik_done?>/<?=$jumlah_obrik_all?></span></td>
		</tr>
		<tr>
			<td>Kertas Kerja Audit</td>
			<td align="right"><span class="badge badge-<?=$bg_badget_tao?>"><?=$jumlah_tao_done?>/<?=$jumlah_tao_all?></span></td>
		</tr>
		<tr>
			<td>KKSAR Sebelum Tanggapan</td>
			<td align="right"><span class="badge badge-<?=$bg_badget_kksar1?>"><?=$jumlah_kksar1_done?>/<?=$jumlah_kksar1_all?></span></td>
		</tr>
		<tr>
			<td>Tanggapan Satuan Kerja</td>
			<td align="right"><span class="badge badge-<?=$bg_badget_tanggapan?>"><?=$jumlah_tanggapan_done?>/<?=$jumlah_tanggapan_all?></span></td>
		</tr>
		<tr>
			<td>Konsep LHP</td>
			<td align="right"><span class="badge badge-<?=$bg_badget_lhp_konsep?>"><?=$jumlah_lhp_konsep_done?>/<?=$jumlah_lhp_konsep_all?></span></td>
		</tr>
		<tr>
			<td>LHP Final</td>
			<td align="right"><span class="badge badge-<?=$bg_badget_lhp_final?>"><?=$jumlah_lhp_final_done?>/<?=$jumlah_lhp_final_all?></span></td>
		</tr>
		<tr>
			<td>KKSAR Sesuai LHP Final</td>
			<td align="right"><span class="badge badge-<?=$bg_badget_kksar3?>"><?=$jumlah_kksar3_done?>/<?=$jumlah_kksar3_all?></span></td>
		</tr>
	</tbody>
	<tfoot>
		<tr>
			<td colspan="2" align="center">
				<a href="<?=site_url()?>audit/manajemen/pelaksanaan_detail/<?=base64_encode($internal_id)?>" class="btn btn-sm btn-default btn-block" target="_blank">Rincian Pelaksanaan Pengawasan <i class="fa fa-search"></i></a>
			</td>
		</tr>
	</tfoot>
</table>
