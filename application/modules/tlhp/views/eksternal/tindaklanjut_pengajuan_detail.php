<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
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
										<table class="table table-sm table-striped">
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
												<h5 style="background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);padding: 10px"><i class="ion ion-clipboard mr-1"></i> Daftar Tindak Lanjut Sebelumnya</h5>
											</center>
											<table class="table table-sm table-striped">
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
															<td align="right"><?=rupiah($row_tindaklanjut->nilai)?></td>
															<td><?=tanggal($row_tindaklanjut->tanggal)?></td>
															<td><i class="fa fa-user-alt" style="color: #dc3545;"></i> <?=$row_tindaklanjut->display_name?></td>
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
											<h5 style="background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);padding: 10px"><i class="ion ion-clipboard mr-1"></i> Rincian Tindak Lanjut</h5>
										</center>
										<table class="table table-sm">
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
																<th>Keterangan</th>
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
																		<td><a href="<?=base_url().'uploads/lampiran/'.$row_lampiran->file_pendukung?>" target="_blank"><?=custom_echo($row_lampiran->file_pendukung, 60)?></a></td>
																		<td><i class="fa fa-calendar" style="color: darkgray;"></i> <?=tanggal($row_lampiran->created_on)?> <i class="fa fa-clock" style="color: darkgray;"></i> <?=date('h:i', strtotime($row_lampiran->created_on))?></td>
																		<td><?=$row_lampiran->keterangan?></td>
																	</tr>
																	<?php
																}
															}
															else
															{
																?>
																<tr>
																	<td colspan="4" align="center" style="color: grey;font-size: 11pt;">Lampiran tidak tersedia</td>
																</tr>
																<?php
															}
															?>
														</tbody>
													</table>
												</td>
											</tr>
										</table>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="form-group row">
					<div class="col-lg-12 col-sm-12">
						<div class="card direct-chat direct-chat-primary">
							<div class="card-header">
								<h3 class="card-title"><i class="fa fa-comment-alt"></i> List Komentar</h3>
								<div class="card-tools">
									<span data-toggle="tooltip" title="3 New Messages" class="badge badge-primary"><?=$komentar->jumlah_komentar?></span>
									<button type="button" class="btn btn-tool" data-card-widget="collapse">
										<i class="fas fa-minus"></i>
									</button>
								</div>
							</div>
							<div class="card-body">
								<div class="direct-chat-messages" style="max-height: 250px;height: auto;">
									<?php
									if ($komentar_result) 
									{
										foreach ($komentar_result as $row) 
										{
											if ($row->created_by == $this->auth->user_id()) 
											{
												$position  = 'right';
												$position2 = 'right';
												$position3 = 'left';
											}
											else
											{
												$position  = '';
												$position2 = 'left';
												$position3 = 'right';
											}

											$exOn  = explode(" ", $row->created_on);
											$exJam = explode(":", $exOn[1]);

											if ($exJam[0] <= 12) 
											{
												$time_format = 'AM';
											}
											else
											{
												$time_format = 'PM';
											}

											if ($row->foto != '') 
											{
												$foto = $row->foto;
											}
											else
											{
												$foto = base_url().'/assets/simwas-assets/dist/img/user2-160x160.jpg';
											}

											if ($row->nama != '') 
											{
												$sender_name = $row->nama;
											}
											else
											{
												$sender_name = $row->display_name;
											}
											?>
											<div class="direct-chat-msg <?=$position?>">
												<div class="direct-chat-infos clearfix">
													<span class="direct-chat-name float-<?=$position2?>"><?=$sender_name?></span>
													<span class="direct-chat-timestamp float-<?=$position3?>"><?=tanggal($row->created_on)?> <?=$exJam[0]?> : <?=$exJam[1]?> <?=$time_format?></span>
												</div>
												<img class="direct-chat-img" src="<?=$foto?>" alt="message user image">
												<div class="direct-chat-text">
													<?=$row->message?>
												</div>
											</div>
											<?php
										}
									}
									else
									{
										?>
										<center>
											<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Data komentar tidak tersedia :(</h6>
										</center>
										<?php
									}
									?>
								</div>
							</div>
						</div>
					</div>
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