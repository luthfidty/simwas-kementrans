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
							<td class="tvalign" rowspan="2" align="center" widtd="1%">No</td>
							<td class="tvalign" rowspan="2" align="center">Nama Pelaksana</td>
							<td class="tvalign" align="center" colspan="4">Komponen Biaya</td>
							<td class="tvalign" rowspan="2" align="center" width="10%">Total</td>
						</tr>
						<tr>
							<td class="tvalign" align="center" width="10%">Biaya Transportasi</td>
							<td class="tvalign" align="center" width="10%">Uang Harian</td>
							<td class="tvalign" align="center" width="10%">Biaya Penginapan</td>
							<td class="tvalign" align="center" width="10%">Uang Representasi</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no            = 1;
						$ttransportasi = 0;
						$tuangharian   = 0;
						$tpenginapan   = 0;
						$trepresentasi = 0;
						$tuangmuka     = 0;
						$ttotal        = 0;
						foreach ($result as $row)
						{
							$biaya_transportasi = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 1);
							$uang_harian        = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 2);
							$biaya_penginapan   = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 3);
							$uang_representasi  = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 4);
              				// $uang_muka          = $this->spj_model->sum_biaya_spj($spj_id, $row->id, 5);
							$biaya_total        = (($biaya_transportasi->sub_total + $uang_harian->sub_total + $biaya_penginapan->sub_total + $uang_representasi->sub_total) - $uang_muka->sub_total) * 1;

							if ($biaya_total > 0)
							{
								$ttransportasi += $biaya_transportasi->sub_total;
								$tuangharian   += $uang_harian->sub_total;
								$tpenginapan   += $biaya_penginapan->sub_total;
								$trepresentasi += $uang_representasi->sub_total;
								$tuangmuka     += $uang_muka->sub_total;
								$ttotal        += $biaya_total;
								?>
								<tr>
									<td align="center"><?=$no++?>.</td>
									<td><?=$row->nama?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($biaya_transportasi->sub_total)?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($uang_harian->sub_total)?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($biaya_penginapan->sub_total)?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($uang_representasi->sub_total)?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($biaya_total)?></td>
								</tr>
								<?php
							}
						}
						?>
					</tbody>
					<tfoot class="fw800" style="background:azure;">
						<tr>
							<td align="center" colspan="2">Grand Total</td>
							<td class="fcgreen fw600" align="right"><?=rupiah($ttransportasi)?></td>
							<td class="fcgreen fw600" align="right"><?=rupiah($tuangharian)?></td>
							<td class="fcgreen fw600" align="right"><?=rupiah($tpenginapan)?></td>
							<td class="fcgreen fw600" align="right"><?=rupiah($trepresentasi)?></td>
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
