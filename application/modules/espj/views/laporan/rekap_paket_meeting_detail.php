<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title fs18 fw200 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
			</div>
			<div class="modal-body p-2" style="overflow: auto;">
				<table id="datatable2" class="table table-bordered table-striped table-sm fs14 ffRoboto">
					<thead class="fw800">
						<tr>
							<td align="center" width="1%">No</td>
							<td align="center" width="60%">Kategori SPJ</td>
							<td align="center" width="10%">Pax</td>
							<td align="center" width="10%">Harga</td>
							<td align="center" width="10%">Jumlah</td>
							<td align="center" width="10%">Hari</td>
							<td align="center" width="10%">Total</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no      = 1;
						$tjumlah = 0;
						$ttotal  = 0;
						foreach ($detail_rinci as $row)
						{
							if ($row->kategori == 1)
							{
								$kategori_spj = 'Fullboard';
							}
							else if ($row->kategori == 2)
							{
								$kategori_spj = 'Fullday';
							}
							else if ($row->kategori == 3)
							{
								$kategori_spj = 'Halfday';
							}
							else if ($row->kategori == 4)
							{
								$kategori_spj = 'Room Only';
							}
							else if ($row->kategori == 5)
							{
								$kategori_spj = 'Additional';
							}
							else
							{
								$kategori_spj = 'Non Perjadin';
							}

							if ($row->keterangan != '')
							{
								$keterangan_spj = '<i class="fcgrey ml-1">('.$row->keterangan.')</i>';
							}
							else
							{
								$keterangan_spj = '';
							}

							$jumlah_biaya = ($row->kuantitas * 1) * ($row->harga * 1);
							$total_biaya  = $jumlah_biaya * ($row->hari * 1);
							$tjumlah += $row->jumlah * 1;
							$ttotal  += $total_biaya;
							?>
							<tr>
								<td align="center"><?=$no++?></td>
								<td>
									<?php if ($header->kategori == 1) { echo $row->jenis_belanja.' - ('.$row->jenis_belanja_sub_akun.') '.$row->jenis_belanja_sub.' - '.$row->jenis_belanja_sub_detail; } else { echo $kategori_spj.''.$keterangan_spj; } ?>
								</td>
								<td align="center"><?=rupiah2($row->kuantitas * 1)?> Qty</td>
								<td align="right"><?=rupiah2($row->harga * 1)?></td>
								<td align="right"><?=rupiah2($jumlah_biaya)?></td>
								<td align="center"><?=rupiah2($row->hari * 1)?> Hari</td>
								<td align="right"><?=rupiah2($total_biaya)?></td>
							</tr>
							<?php
						}
						?>
					</tbody>
					<tfoot class="fw800" style="background:azure;">
						<tr>
							<td align="center" colspan="6">Grand Total</td>
							<td class="fcgreen fw600" align="right"><?=rupiah($ttotal)?></td>
						</tr>
					</tfoot>
				</table>
			</div>
			<div class="modal-footer p-2 justify-content-between">
				<div class="col-lg-12">
					<button type="button" class="btn btn-default btn-block" data-dismiss="modal">&#10005; Close</button>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function(){
		$("#form_modal").modal({
			show:true
		});

		$("#datatable2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"info": false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
			"iDisplayLength": -1
		});
	});
</script>
