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
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation"'); ?>
				<div class="row">
					<div class="col-lg-12">
						<table class="table table-striped table-sm">
							<tr>
								<th width="20%">Nomor Pengajuan</th>
								<td width="1%">:</td>
								<td><?=$header->kode?></td>
							</tr>
							<tr>
								<th width="20%">Tanggal Pengajuan</th>
								<td width="1%">:</td>
								<td><?=tanggal($header->tanggal)?></td>
							</tr>
							<tr>
								<th width="20%">Keterangan</th>
								<td width="1%">:</td>
								<td><?=$header->keterangan?></td>
							</tr>
							<tr>
								<th width="20%">Status</th>
								<td width="1%">:</td>
								<td>
									<?php
									if ($header->status == 0) {
										echo "<span class='badge badge-secondary'>Belum Diajukan</span>";
									} else if ($header->status == 1) {
										echo "<span class='badge badge-warning'>Sedang Diajukan</span>";
									} else if ($header->status == 2) {
										echo "<span class='badge badge-success'>Telah Disetujui</span>";
									} else if ($header->status == 3) {
										echo "<span class='badge badge-success'>Telah Ditolak</span>";
									}
									?>
								</td>
							</tr>
						</table>
					</div>
					<div class="col-lg-12">
						<div class="form-group row">
							<div class="col-sm-12">
								<table class="table table-striped table-sm" id="datatable3" style="font-size: 14px;">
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
						
						<div class="form-group row mb-0">
							<input type="hidden" name="tahun" value="<?=$header->tahun?>">
							<input type="hidden" name="pelaksana_id" value="<?=$header->unit_id?>">
							<input type="hidden" name="kode_pengajuan" value="<?=$kode_pengajuan?>">
							<input type="hidden" name="pengajuan_id" value="<?=$header->id?>">
							<input type="hidden" name="revisi_ke" value="<?=$header->revisi_ke?>">
							<?php
							if ($header->status == 1) {
								if ($this->auth->user_id() == 1 || $this->auth->user_id() == 158 || $this->auth->user_id() == 231 || $this->auth->user_id() == 250) {
									?>
									<div class="col-sm-6">
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block btn-sm btn-danger" name="tolak" value="submit"><i class="fa fa-times"></i> Tolak</button>
									</div>
									<div class="col-sm-6">
										<button type="submit" onclick="return confirm('Apakah anda yakin data yang dimasukan sudah benar?')" class="btn btn-block btn-sm btn-success" name="setuju" value="submit"><i class="fa fa-check"></i> Setujui</button>
									</div>
									<?php
								} else {
									?>
									<div class="col-sm-12">
										<button type="button" class="btn btn-block btn-sm btn-default" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i> Tutup</button>
									</div>
									<?php
								}
							} else {
								?>
								<div class="col-sm-12">
									<button type="button" class="btn btn-block btn-sm btn-default" data-dismiss="modal" aria-label="Close"><i class="fa fa-times"></i> Tutup</button>
								</div>
								<?php
							}
							?>
						</div>

					</div>
				</div>
				<?php echo form_close()?>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	
		$("#datatable3").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"paging": false,
			"buttons": [
				'colvis',
				'copyHtml5',
				],
		});
	});
</script>