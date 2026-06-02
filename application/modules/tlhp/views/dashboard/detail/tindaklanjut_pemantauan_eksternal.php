<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
		width: auto !important;
		float: left;
		margin-right: 2%;
	}
	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}
	.dataTables_info {
		float: right;
	}
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
</style>
<?php
function custom_echo($x, $length)
{
	if(strlen($x)<=$length)
	{
		echo $x;
	}
	else
	{
		$y=substr($x,0,$length) . '...';
		echo $y;
	}
}
?>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content fs14 ffRoboto">
			<div class="modal-header bg-info">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<?php
						if ($tindaklanjut)
						{
							?>
							<table class="table table-bordered table-sm" id="datatable-pemantauan" style="font-size: 14px;">
								<thead>
									<tr>
										<th>No</th>
										<th>Eselon I</th>
										<th>Satker</th>
										<th>Judul Temuan</th>
										<th>Rekomendasi</th>
										<th>Nilai Rekomendasi</th>
										<th>Tanggal TL</th>
										<th>Deskripsi TL</th>
										<th>Nilai TL</th>
										<th>Status</th>
										<th>Aksi</th>
									</tr>
								</thead>
								<tbody>
									<?php
									$no_tindaklanjut = 1;
									foreach ($tindaklanjut as $row_tindaklanjut)
									{
										?>
										<tr>
											<td width="1%" align="center"><?=$no_tindaklanjut++?></td>
											<td><?=$row_tindaklanjut->eselon1_kode?></td>
											<td><?=$row_tindaklanjut->obrik?></td>
											<td title="<?=strip_tags($row_tindaklanjut->temuan_deskripsi)?>"><?=strip_tags($row_tindaklanjut->temuan_deskripsi)?></td>
											<td title="<?=$row_tindaklanjut->rekomendasi_deskripsi?>"><?=strip_tags($row_tindaklanjut->rekomendasi_deskripsi)?></td>
											<td align="right"><?=rupiah($row_tindaklanjut->rekomendasi_nilai)?></td>
											<td><?=tanggal($row_tindaklanjut->tanggal)?></td>
											<td title="<?=$row_tindaklanjut->deskripsi?>"><?=strip_tags($row_tindaklanjut->deskripsi)?></td>
											<td align="right"><b style="color: green;"><?=$row_tindaklanjut->currency?></b> <?=rupiah($row_tindaklanjut->nilai)?></td>
											<td align="center">
												<span class="badge badge-<?=$row_tindaklanjut->class_label?>"><?=$row_tindaklanjut->status_label?></span>
											</td>
											<td align="center"><a href="<?=site_url()?>tlhp/eksternal/tindaklanjut/<?=base64_encode($row_tindaklanjut->rekomendasi_satker_id)?>" class="btn bg-gradient-warning btn-xs" title="Rincian Data" target="_blank">Detail <i class="fa fa-arrow-right"></i></a></td>
										</tr>
										<?php
									}
									?>
								</tbody>
							</table>
							<?php
						}
						else
						{
							?>
							<div class="alert alert-warning alert-dismissible" style="background: antiquewhite;margin-top: 10px;">
								<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
								<p style="margin: 0;"><i class="icon fas fa-info"></i> Data <?=$tipe?> tidak tersedia</p>
							</div>
							<?php
						}
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');

		oTable = $("#datatable-pemantauan").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"pageLength" : 100,
			"buttons": [
			'colvis',
			],
		});
	});
</script>
