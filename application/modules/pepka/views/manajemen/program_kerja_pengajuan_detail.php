<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content fs14 ffRoboto">
			<div class="modal-header">
				<h5 class="modal-title fs16"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body pt-2" style="overflow: auto;">
				<table class="table table-striped table-sm" id="datatable2">
					<thead>
						<tr class="tb-header-bg">
							<th>No</th>
							<th>Satuan Kerja</th>
							<th>Indikator PK</th>
							<th>Risiko Kejadian</th>
							<th>Rincian Tahapan</th>
							<th>Output</th>
							<th>Tanggal Rencana Penugasan</th>
							<th>Anggaran</th>
						</tr>
					</thead>
					<tbody>
						<?php
						$no = 1;
						$t_anggaran = 0;
						foreach ($result as $row) 
						{
							$t_anggaran += $row->anggaran_nominal * 1;
							?>
							<tr>
								<td width="1%" align="center"><?=$no++?>.</td>
								<td><?=$row->satuan_kerja?></td>
								<td><?=$row->indikator_pk?></td>
								<td><?=$row->risiko_kejadian?></td>
								<td><?=$row->rincian_tahapan?></td>
								<td><?=$row->output?></td>
								<td><?php if ($row->start_date == $row->end_date) { echo tanggal2($row->start_date); } else { echo tanggal2($row->start_date).' - '.tanggal2($row->end_date); } ?></td>
								<td align="right"><?=rupiah2($row->anggaran_nominal)?></td>
							</tr>
							<?php
						}
						?>
					</tbody>
					<tfoot>
						<tr class="tb-header-bg">
							<td colspan="7" align="center">Total Rencana Anggaran</td>
							<td align="right"><?=rupiah2($t_anggaran)?></td>
						</tr>
					</tfoot>
				</table>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	
		$("#datatable2").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});
	});
</script>