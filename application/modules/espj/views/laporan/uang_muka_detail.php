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
							<td class="tvalign" align="center" colspan="5">Jenis Uang Muka</td>
							<td class="tvalign" rowspan="2" align="center" width="10%">Total</td>
						</tr>
						<tr>
							<td class="tvalign" align="center" width="10%">Tunai</td>
							<td class="tvalign" align="center" width="10%">Tiket</td>
							<td class="tvalign" align="center" width="10%">Transport</td>
							<td class="tvalign" align="center" width="10%">Penginapan</td>
							<td class="tvalign" align="center" width="10%">Lainnya</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no          = 1;
						$ttunai      = 0;
						$ttiket      = 0;
						$ttransport  = 0;
						$tpenginapan = 0;
						$tlainnya    = 0;
						$ttotal      = 0;
						foreach ($result as $row) 
						{
							$uangmuka_tunai      = $this->spj_model->get_penugasan_uangmuka_jenis($internal_id, $spj_id, $row->id, 'Uang Muka Tunai');
							$uangmuka_tiket      = $this->spj_model->get_penugasan_uangmuka_jenis($internal_id, $spj_id, $row->id, 'Uang Muka Tiket');
							$uangmuka_transport  = $this->spj_model->get_penugasan_uangmuka_jenis($internal_id, $spj_id, $row->id, 'Uang Muka Transport');
							$uangmuka_penginapan = $this->spj_model->get_penugasan_uangmuka_jenis($internal_id, $spj_id, $row->id, 'Uang Muka Penginapan');
							$uangmuka_lainnya    = $this->spj_model->get_penugasan_uangmuka_jenis($internal_id, $spj_id, $row->id, 'Uang Muka Lainnya');
							$lokasi    			 = $this->spj_model->get_lokasi($row->id);

							$uangmuka_total      = ($uangmuka_tunai->jumlah + $uangmuka_tiket->jumlah + $uangmuka_transport->jumlah + $uangmuka_penginapan->jumlah + $uangmuka_lainnya->jumlah) * 1;

							if ($uangmuka_total > 0) 
							{
								$ttunai              += $uangmuka_tunai->jumlah;
								$ttiket              += $uangmuka_tiket->jumlah;
								$ttransport          += $uangmuka_transport->jumlah;
								$tpenginapan         += $uangmuka_penginapan->jumlah;
								$tlainnya            += $uangmuka_lainnya->jumlah;
								$ttotal              += $uangmuka_total;
								?>
								<tr>
									<td align="center"><?=$no++?>.</td>
									<td><?=$row->nama?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_tunai->jumlah)?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_tiket->jumlah)?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_transport->jumlah)?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_penginapan->jumlah)?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_lainnya->jumlah)?></td>
									<td class="fcgreen fw400" align="right"><?=rupiah($uangmuka_total)?></td>
								</tr>
								<?php
							}
						}
						?>
					</tbody>
					<tfoot class="fw800" style="background:azure;">
						<tr>
							<td align="center" colspan="2">Grand Total</td>
							<td class="fcgreen fw400" align="right"><?=rupiah($ttunai)?></td>
							<td class="fcgreen fw400" align="right"><?=rupiah($ttiket)?></td>
							<td class="fcgreen fw400" align="right"><?=rupiah($ttransport)?></td>
							<td class="fcgreen fw400" align="right"><?=rupiah($tpenginapan)?></td>
							<td class="fcgreen fw400" align="right"><?=rupiah($tlainnya)?></td>
							<td class="fcgreen fw400" align="right"><?=rupiah($ttotal)?></td>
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