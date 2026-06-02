<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
			</div>
			<div class="modal-body">
				<div class="table-responsive">
					<table class="table table-bordered table-striped table-sm mb-0">
						<thead>
							<tr>
								<th>No</th>
								<th>Diklat</th>
								<th>Tempat Diklat</th>
								<th>Penyelenggara</th>
								<th>Angkatan</th>
								<th>Tahun Diklat</th>
								<th>Tanggal Mulai</th>
								<th>Tanggal Selesai</th>
								<th>No STTP</th>
								<th>JP</th>
								<th>Lampiran</th>
							</tr>
						</thead>
						<tbody>
							<?php
							if ($result) 
							{
								$j_jp      = 0;
								$no_diklat = 1;
								$kategori  = '';
								foreach ($result as $row) 
								{
									$j_jp += $row->jumlah_jam;

									if ($row->kategori != $kategori) {
										$no_diklat = 1;
										?>
										<tr style="background: aliceblue;">
											<td colspan="11" align="center">DIKLAT <?=$row->kategori?></td>
										</tr>
										<?php
									}
									?>
									<tr>
										<td width="1%" align="center"><?=$no_diklat++?>.</td>
										<td><?=$row->diklat?></td>
										<td><?=$row->tempat?></td>
										<td><?=$row->penyelenggara?></td>
										<td><?=$row->angkatan?></td>
										<td><?=$row->tahun?></td>
										<td><?=tanggal2($row->tgl_mulai)?></td>
										<td><?=tanggal2($row->tgl_selesai)?></td>
										<td><?=$row->no_sttp?></td>
										<td align="center"><?=$row->jumlah_jam?></td>
										<td><?=$row->arsip_sertifikat?></td>
									</tr>
									<?php
									$kategori  = $row->kategori;
								}
							}
							else
							{
								?>
								<tr>
									<td colspan="11" align="center">No data available in table</td>
								</tr>
								<?php
							}
							?>
						</tbody>
						<tfoot>
							<tr class="fw800">
								<td align="center" colspan="9">Total Jam Pelajaran</td>
								<td align="center"><?=$j_jp?></td>
								<td align="center">&nbsp;</td>
							</tr>
						</tfoot>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	
	});
</script>