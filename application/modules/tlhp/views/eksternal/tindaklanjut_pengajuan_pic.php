<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<div class="card card-danger card-outline card-outline-tabs" style="margin: 0px;">
							<div class="card-header p-0 border-bottom-0">
								<ul class="nav nav-tabs" id="pengajuan" role="tablist">
									<li class="nav-item">
										<a class="nav-link" id="lhp-tab" data-toggle="pill" href="#lhp" role="tab" aria-controls="lhp" aria-selected="false"><i class="fa fa-list-alt"></i> LHP</a>
									</li>
									<li class="nav-item">
										<a class="nav-link active" id="tl-tab" data-toggle="pill" href="#tl" role="tab" aria-controls="tl" aria-selected="true"><i class="fa fa-info-circle"></i> Tindak Lanjut</a>
									</li>
								</ul>
							</div>
							<div class="card-body">
								<div class="tab-content" id="pengajuanContent">
									<div class="tab-pane fade" id="lhp" role="tabpanel" aria-labelledby="lhp-tab">
										<table class="table table-striped table-sm" style="font-size: 14px;">
											<tr>
												<th width="20%">Tahun</th>
												<td width="1%">:</td>
												<td><?=$header->tahun_audit?></td>
											</tr>
											<tr>
												<th width="20%">No LHP</th>
												<td width="1%">:</td>
												<td><?=$header->nomor_lhp?></td>
											</tr>
											<tr>
												<th width="20%">Judul LHP</th>
												<td width="1%">:</td>
												<td><?=$header->judul_lhp?></td>
											</tr>
											<tr>
												<th width="20%">Judul Temuan</th>
												<td width="1%">:</td>
												<td><?=$header->judul_temuan?></td>
											</tr>
											<tr>
												<th width="20%">Nilai Temuan</th>
												<td width="1%">:</td>
												<td><?=rupiah($header->nilai_temuan)?></td>
											</tr>
											<tr>
												<th width="20%">Rekomendasi BPK</th>
												<td width="1%">:</td>
												<td><?=$header->judul_rekomendasi?></td>
											</tr>
											<tr>
												<th width="20%">Nilai Rekomendasi BPK</th>
												<td width="1%">:</td>
												<td><?=rupiah($header->nilai_rekomendasi)?></td>
											</tr>
											<tr>
												<th width="20%">Rekomendasi Satker</th>
												<td width="1%">:</td>
												<td><?=$header->judul_rekomendasi_satker?></td>
											</tr>
											<tr>
												<th width="20%">Nilai Rekomendasi Satker</th>
												<td width="1%">:</td>
												<td><?=rupiah($header->nilai_rekomendasi_satker)?></td>
											</tr>
											<tr>
												<th width="20%">Nama Eselon</th>
												<td width="1%">:</td>
												<td><?=$header->eselon?></td>
											</tr>
											<tr>
												<th width="20%">Nama Satker</th>
												<td width="1%">:</td>
												<td><?=$header->satker?></td>
											</tr>
										</table>
									</div>
									<div class="tab-pane fade show active" id="tl" role="tabpanel" aria-labelledby="tl-tab">
										<?php
										if ($tindaklanjut) 
										{
											?>
											<center>
												<h5 style="font-size: 14px;background: #dee2e6;font-weight: 800;padding: 10px;"><i class="ion ion-clipboard mr-1"></i> Daftar Tindak Lanjut Sebelumnya</h5>
											</center>
											<table class="table table-sm table-striped" style="font-size: 14px;">
												<thead>
													<tr>
														<th>No</th>
														<th>Tindak Lanjut</th>
														<th>Nilai</th>
														<th>Tanggal</th>
														<th>Created By</th>
													</tr>
												</thead>
												<tbody>
													<?php
													$no = 1;
													foreach ($tindaklanjut as $row_tindaklanjut) 
													{
														?>
														<tr>
															<td align="center" width="1%"><?=$no++?></td>
															<td><?=$row_tindaklanjut->deskripsi?></td>
															<td width="15%" align="right"><?=rupiah($row_tindaklanjut->nilai)?></td>
															<td width="10%"><?=tanggal($row_tindaklanjut->tanggal)?></td>
															<td width="10%"><i class="fa fa-user-alt" style="color: #dc3545;"></i> <?=$row_tindaklanjut->display_name?></td>
														</tr>
														<?php
													}
													?>
												</tbody>
											</table>
											<?php
										}
										?>
										<center>
											<h5 style="font-size: 14px;background: #dee2e6;font-weight: 800;padding: 10px;"><i class="ion ion-clipboard mr-1"></i> Rincian Tindak Lanjut</h5>
										</center>
										<table class="table table-sm" style="font-size: 14px;">
											<tr>
												<th width="20%">Tindak Lanjut</th>
												<td width="1%">:</td>
												<td><?=$detail->deskripsi?></td>
											</tr>
											<tr>
												<th width="20%">Rencana Aksi</th>
												<td width="1%">:</td>
												<td>
													<?php
													$renaksi_list = $this->db->query("SELECT uraian FROM z_audit_eksternal_rencana_aksi WHERE rekomendasi_satker_id = '$detail->rekomendasi_satker_id' AND deleted = 0 ORDER BY id ASC")->result();
													
													if ($renaksi_list) {
														$no_ra = 1;
														foreach ($renaksi_list as $ra) {
															// Memunculkan format "1. Uraian rencana aksi..."
															echo $no_ra . '. ' . $ra->uraian . '<br>';
															$no_ra++;
														}
													} else {
														echo "-";
													}
													?>
												</td>
											</tr>
											<tr>
												<th width="20%">Nilai Tindak Lanjut</th>
												<td width="1%">:</td>
												<td><?=rupiah($detail->nilai)?></td>
											</tr>
											<tr>
												<th width="20%">Tanggal</th>
												<td width="1%">:</td>
												<td><?=tanggal($detail->tanggal)?></td>
											</tr>
											<tr>
												<th width="20%">Tanggal Rencana Aksi</th>
												<td width="1%">:</td>
												<td><?=tanggal($detail->tanggal_rencana_aksi)?></td>
											</tr>
											<tr>
												<th width="20%">lampiran</th>
												<td width="1%">:</td>
												<td>
													<table class="table table-bordered table-sm">
														<thead>
															<tr style="background: #00679e;color: white;">
																<th width="1%">No</th>
																<th>Nama File</th>
																<th>Waktu Upload</th>
															</tr>
														</thead>
														<tbody>
															<?php
															if ($lampiran) 
															{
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

																$no_lampiran = 1;
																foreach ($lampiran as $row_lampiran) 
																{
																	?>
																	<tr style="font-size: 11pt;">
																		<td align="center"><?=$no_lampiran++?></td>
																		<td><a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lampiran->file_pendukung?>" target="_blank"><?=custom_echo($row_lampiran->file_pendukung, 60)?></a></td>
																		<td><i class="fa fa-calendar" style="color: darkgray;"></i> <?=tanggal($row_lampiran->created_on)?> <i class="fa fa-clock" style="color: darkgray;"></i> <?=date('h:i', strtotime($row_lampiran->created_on))?> <?=date('A', strtotime($row_lampiran->created_on))?></td>
																	</tr>
																	<?php
																}
															}
															else
															{
																?>
																<tr>
																	<td colspan="3" align="center" style="color: grey;font-size: 11pt;">Lampiran tidak tersedia</td>
																</tr>
																<?php
															}
															?>
														</tbody>
													</table>
												</td>
											</tr>
											<tr>
												<th width="20%">Catatan</th>
												<td width="1%">:</td>
												<td>
													<textarea type="text" rows="4" class="form-control" name="catatan" id="catatan" placeholder="Catatan"></textarea>
												</td>
											</tr>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="id" value="<?=$id?>">
				<input type="hidden" name="rekomendasi_satker_id" value="<?=$header->rekomendasi_satker_id?>">
				<div class="col-sm-12 row">
					<?php
					if ($detail->status == 1) 
					{
						?>
						<div class="col-sm-4">
							<button type="submit" class="btn btn-primary" name="terima" value="submit" style="width: 100%;">Terima <i class="fa fa-hand-paper"></i></button>
						</div>
						<div class="col-sm-4">
							<button type="button" class="btn btn-secondary" name="verifikasi" value="submit" style="width: 100%;" disabled>Verifikasi <i class="fa fa-check"></i></button>
						</div>
						<div class="col-sm-4">
							<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan dikembalikan?')" class="btn btn-danger" name="kembalikan" value="submit" style="width: 100%;"> Kembalikan Ke Satker <i class="fa fa-times"></i></button>
						</div>
						<?php
					} 
					else if ($detail->status == 2) 
					{
						?>
						<div class="col-sm-4">
							<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diajukan ke APIP?')" class="btn btn-warning" name="ajukan" value="submit" style="width: 100%;">Ajukan Ke APIP <i class="fa fa-arrow-right"></i></button>
						</div>
						<div class="col-sm-4">
							<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diverifikasi?')" class="btn btn-success" name="verifikasi" value="submit" style="width: 100%;"> Verifikasi <i class="fa fa-check"></i></button>
						</div>
						<div class="col-sm-4">
							<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan dikembalikan?')" class="btn btn-danger" name="kembalikan" value="submit" style="width: 100%;">Kembalikan Ke Satker <i class="fa fa-times"></i></button>
						</div>
						<?php
					}
					else if ($detail->status == 3) 
					{
						?>
						<div class="col-sm-6">
							<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan diajukan ke APIP?')" class="btn btn-warning" name="ajukan" value="submit" style="width: 100%;">Ajukan Ke APIP <i class="fa fa-arrow-right"></i></button>
						</div>
						<div class="col-sm-6">
							<button type="submit" onclick="return confirm('Apakah anda yakin tindak lanjut akan dikembalikan?')" class="btn btn-danger" name="kembalikan" value="submit" style="width: 100%;">Kembalikan Ke Satker <i class="fa fa-times"></i></button>
						</div>
						<?php
					}
					else
					{
						?>
						<div class="col-sm-12">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close <i class="fa fa-times"></i></button>
						</div>
						<?php
					}
					?>
				</div>
			</div>
			<?php echo form_close()?>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#form_modal').modal('show');	
	});
</script>