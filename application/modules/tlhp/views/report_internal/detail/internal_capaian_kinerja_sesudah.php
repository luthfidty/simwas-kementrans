<style type="text/css">
.close-item {
	width: 18px;
	height: 18px;
	cursor: pointer;
	margin-top: 4px;
}
.bg-tb-itjen {
	background: #e1fad7;
}
.bg-tb-bpk {
	background: #fbffc5;
}
</style>
<div class="card-header" style="padding: 10px 20px 10px 10px;color: #001f3f;">
	<h3 class="card-title fw200"><?=$toolbar_title?></h3>
	<div class="card-tools">
		<span class="close_sidebar" title="Close" style="cursor: pointer;">&#x2715;</span>
	</div>
</div>
<div class="card-body" style="padding: 0px 7px;">
	<div class="row">
		<?php
		if ($result)
		{
			?>
			<div class="col-sm-12">
				<table id="dt-rekomendasi" class="table table-bordered table-sm fs14">
					<thead style="background: aliceblue;" class="fw800">
						<tr>
							<td class="middle-align" rowspan="2" align="center" width="1%">No</td>
							<td class="middle-align" rowspan="2" align="center">Unit / Satuan Kerja</td>
							<td class="middle-align" colspan="2" align="center">Rekomendasi</td>
							<td class="middle-align" colspan="4" align="center">Hasil Pemantauan APIP</td>
						</tr>
						<tr>
							<td class="middle-align" align="center">Uraian Rekomendasi</td>
							<td class="middle-align" align="center">Nilai Rekomendasi</td>

							<td class="middle-align" align="center">Sesuai</td>
							<td class="middle-align" align="center">Belum Sesuai</td>
							<td class="middle-align" align="center">Belum Ditindaklanjuti</td>
							<td class="middle-align" align="center">Tidak Dapat TL</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						$judul_lhp    = '';
						$judul_temuan = '';

						$t_rekomendasi                = 0;
						$t_rekomendasi_sesuai         = 0;
						$t_rekomendasi_belum_sesuai   = 0;
						$t_rekomendasi_belum_tl       = 0;
						$t_rekomendasi_tidak_dapat_tl = 0;
						foreach ($result as $row)
						{
							$jumlah_aktual = ($row->sesuai + $row->belum_sesuai + $row->belum_tl + $row->tidak_dapat_tl) * 1;
							if ($jumlah_aktual != $row->nilai)
							{
								$bg_color = '#ffbdbd';
								$bg = '';
								$bg_bpk   = '';
							}
							else
							{
								$bg_color = '';
								$bg = 'bg-tb-itjen';
								$bg_bpk   = 'bg-tb-bpk';
							}
							?>
							<?php
							if ($judul_lhp != $row->judul_lhp)
							{
								?>
								<tr style="background: aliceblue;">
									<td colspan="12"><b class="fcred"><i class="fa fa-dot-circle-o mr-1"></i> <?=$row->judul_lhp?></b></td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
								</tr>
								<?php
							}
							?>
							<?php
							if ($judul_temuan != $row->judul_temuan)
							{
								?>
								<tr style="background: aliceblue;">
									<td colspan="12" class="fcgreen"><b><i class="fa fa-caret-right mr-1"></i> </b><?=$row->judul_temuan?> <b>(<?=rupiah($row->nilai_temuan)?>)</b></td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
									<td style="display: none;">&nbsp;</td>
								</tr>
								<?php
							}
							?>
							<tr style="background:<?=$bg_color?>;">
								<td align="center"><?=$no++?>.</td>
								<td>
									<b><?=$row->eselon?></b>
									<br>
									<br>
									<?=$row->satker?>
								</td>
								<td><?=$row->rekomendasi_deskripsi?></td>
								<td align="right"><?=rupiah($row->nilai)?></td>
								<td align="right" class="<?=$bg?> fcgreen fw800"><?=rupiah($row->sesuai)?></span></td>
								<td align="right" class="<?=$bg?> fcgreen fw800"><?=rupiah($row->belum_sesuai)?></span></td>
								<td align="right" class="<?=$bg?> fcgreen fw800"><?=rupiah($row->belum_tl)?></span></td>
								<td align="right" class="<?=$bg?> fcgreen fw800"><?=rupiah($row->tidak_dapat_tl)?></span></td>
							</tr>
							<?php
							$judul_lhp    = $row->judul_lhp;
							$judul_temuan = $row->judul_temuan;

							$t_rekomendasi                += $row->nilai * 1;
							$t_rekomendasi_sesuai         += $row->sesuai * 1;
							$t_rekomendasi_belum_sesuai   += $row->belum_sesuai * 1;
							$t_rekomendasi_belum_tl       += $row->belum_tl * 1;
							$t_rekomendasi_tidak_dapat_tl += $row->tidak_dapat_tl * 1;
						}
						?>
					</tbody>
					<tfoot style="background: aliceblue;color: #0d8131;">
						<tr class="fw800">
							<td colspan="3" align="center">Total</td>
							<td align="right"><?=rupiah($t_rekomendasi)?></td>
							<td align="right"><?=rupiah($t_rekomendasi_sesuai)?></td>
							<td align="right"><?=rupiah($t_rekomendasi_belum_sesuai)?></td>
							<td align="right"><?=rupiah($t_rekomendasi_belum_tl)?></td>
							<td align="right"><?=rupiah($t_rekomendasi_tidak_dapat_tl)?></td>
						</tr>
					</tfoot>
				</table>
			</div>
			<?php
		}
		else
		{
			?>
			<div class="col-sm-12">
				<h6 class="ffRoboto fs14" style="margin: 5px;">No data items available</h6>
			</div>
			<?php
		}
		?>
	</div>
</div>
<script type="text/javascript">

	document.onkeydown = function(evt) {
		evt = evt || window.event;
		if (evt.keyCode == 27) {
			$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
		}
	};

	$(document).ready(function(){
		$('.close_sidebar').bind('click', function(e) {
			e.preventDefault();
			$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
		});

		$("#dt-rekomendasi").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"paging":   false,
			"ordering":   false,
			"info": false,
			"scrollY": 450,
			"scrollX": true,
			"buttons": [
			'colvis',
			],
		});
	});
</script>
