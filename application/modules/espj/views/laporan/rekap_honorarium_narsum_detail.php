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
							<td align="center" class="tvalign" width="1%">No</td>
							<td align="center" class="tvalign">Nama Penerima Honor</td>
							<td align="center" class="tvalign">Jabatan Penerima Honor</td>
							<td align="center" class="tvalign">Unit Kerja</td>
							<td align="center" class="tvalign">Jumlah Honor (Rp)</td>
							<td align="center" class="tvalign">PPh (Rp)</td>
							<td align="center" class="tvalign">Jumlah Dibayarkan (Rp)</td>
						</tr>
					</thead>
					<tbody>
						<?php
						$no             = 1;
						$thonor         = 0;
						$tpph           = 0;
						$tdibayarkan    = 0;
						foreach ($result as $row)
						{
							$jumlah_honor      = $row->tarif_total * 1;
							$jumlah_pph        = $row->tarif_pph * 1;
							$jumlah_dibayarkan = $jumlah_honor - $jumlah_pph;

							$thonor           += $jumlah_honor;
							$tpph             += $jumlah_pph;
							$tdibayarkan      += $jumlah_dibayarkan;
							?>
							<tr>
								<td align="center"><?=$no++?></td>
								<td><?=$row->nama?></td>
								<td><?=$row->jabatan?></td>
								<td><?=$row->instansi?></td>
								<td align="right"><?=rupiah2($jumlah_honor)?></td>
								<td align="right"><?=rupiah2($jumlah_pph)?></td>
								<td align="right"><?=rupiah2($jumlah_dibayarkan)?></td>
							</tr>
							<?php
						}
						?>
					</tbody>
					<tfoot class="fw800" style="background:azure;">
						<tr>
							<td align="center" colspan="4">Grand Total</td>
							<td class="fcgreen fw600" align="right"><?=rupiah2($thonor)?></td>
							<td class="fcgreen fw600" align="right"><?=rupiah2($tpph)?></td>
							<td class="fcgreen fw600" align="right"><?=rupiah2($tdibayarkan)?></td>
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
