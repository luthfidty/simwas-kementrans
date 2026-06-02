<style type="text/css">
	canvas {
		border: 2px dashed red;
	}
</style>
<div id="signature-pad" class="signature-pad ffRoboto">
	<div class="modal fade" id="form_modal">
		<div class="modal-dialog modal-lg">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title fs16 fw800 width-available"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				</div>
				<div class="modal-body p-2" style="min-height: 500px;max-height: 500px;overflow: auto;">
					<?php
					if ($result)
					{
						$today = date('Y-m-d');
						$time  = date('G');
						foreach ($result as $row)
						{
							$this->db->select("COUNT(*) as jumlah");
							$this->db->from("z_audit_internal_auditor");
							$this->db->where("internal_id",$row->id);
							$this->db->where("deleted",0);
							$this->db->group_by("internal_id");
							$auditor = $this->db->get()->row();

							$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama");
							$this->db->from("z_audit_internal_lokasi a");
							$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
							$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
							$this->db->where("a.internal_id",$row->id);
							$this->db->where("a.deleted",0);
							$lokasi = $this->db->get()->result();

							if ($row->tipe_pengawasan == 'Audit') { $bg_tipe = '#001F3F'; } else if ($row->tipe_pengawasan == 'Reviu') { $bg_tipe = '#605ca8'; } else if ($row->tipe_pengawasan == 'Evaluasi') { $bg_tipe = '#0073b7'; } else if ($row->tipe_pengawasan == 'Pemantauan/Monitoring') { $bg_tipe = '#F012BE'; } else if ($row->tipe_pengawasan == 'Non Audit') { $bg_tipe = '#00a65a'; } else if ($row->tipe_pengawasan == 'Pengawasan Lainnya') { $bg_tipe = '#FF851B'; } else { $bg_tipe = '#777'; }

							if ($row->start_date == $row->end_date)
							{
								$tanggal_pelaksanaan = tanggal($row->start_date);
							}
							else
							{
								$tanggal_pelaksanaan = tanggal($row->start_date).' s.d '.tanggal($row->end_date);
							}

							if ($row->status_spj == '0')
							{
								$status_spj       = '<i class="fa fa-info-circle"></i> Belum Diajukan';
								$status_spj_cl = '#6c757d';
							}
							else if ($row->status_spj == '1')
							{
								$status_spj       = '<i class="fa fa-clock-o"></i> Menunggu Persetujuan PPK';
								$status_spj_cl = 'orange';
							}
							else if ($row->status_spj == '2')
							{
								$status_spj       = '<i class="fa fa-check-circle"></i> Diterima PPK';
								$status_spj_cl = '#3c8dbc';
							}
							else if ($row->status_spj == '3')
							{
								$status_spj       = '<i class="fa fa-star"></i> Menunggu Persetujuan Bendahara';
								$status_spj_cl = '#28a745';
							}
							else if ($row->status_spj == '4')
							{
								$status_spj       = '<i class="fa fa-times-circle"></i> Dikembalikan PPK';
								$status_spj_cl = '#dc3545';
							}
							else if ($row->status_spj == '5')
							{
								$status_spj       = '<i class="fa fa-clock-o"></i> Proses Pembayaran';
								$status_spj_cl = '#ffc107';
							}
							else if ($row->status_spj == '6')
							{
								$status_spj       = '<i class="fa fa-thumbs-up"></i> Telah Dibayar';
								$status_spj_cl = '#28a745';
							}
							else if ($row->status_spj == '7')
							{
								$status_spj       = '<i class="fa fa-ban"></i> Dikembalikan Bendahara';
								$status_spj_cl = '#dc3545';
							}
							else
							{
								if ($row->sppd_verifikasi == 0)
								{
									$status_spj       = '<i class="fa fa-info-circle"></i> SPD Belum Terbit';
									$status_spj_cl = '#6c757d';
								}
								else
								{
									$status_spj       = '<i class="fa fa-info-circle"></i> SPJ Belum Dibuat';
									$status_spj_cl = '#6c757d';
								}
							}

							if ($row->ttd == '0')
							{
								if ($row->tipe_id == '5')
								{
									if ($row->end_date == $today)
									{
										if ($time >= '12')
										{
											$ttd = true;
											$ttd_ket = '';
										}
										else
										{
											$ttd = false;
											$ttd_ket = '<br><b class="fcred">*</b><i class="fs12">Tanda tangan sudah bisa dilakukan pada pukul <b class="fcorange">12:00</b> PM</i><br><br>';
										}
									}
									else if ($row->end_date < $today)
									{
										$ttd     = true;
										$ttd_ket = '';
									}
									else
									{
										$ttd     = false;
										$ttd_ket = '<br><b class="fcred">*</b><i class="fs12">Tanda tangan sudah bisa dilakukan pada tanggal <b class="fcorange">'.tanggal($row->end_date).'</b></i><br><br>';
									}
								}
								else
								{
									$ttd     = true;
									$ttd_ket = '';
								}
							}
							else
							{
								$ttd     = false;
								$ttd_ket = '';
							}
							?>
							<div class="card width-available box-border ffRoboto m-2">
								<div class="card-header pd0" id="heading-kegiatan-<?=$row->id?>">
									<div class="row m-0">
										<div class="col-12">
											<button class="btn btn-link deskripsi-tugas width-available pd0 fs14" id="<?=$row->id?>" type="button" style="text-align: left;">
												<span class="ribbon"><i class="ion-radio-waves mr-1"></i> <?=$row->pelaksana?></span>
												<span class="ribbon-second" style="background: <?=$bg_tipe?>;"><i class="fas fa-tags fs10 mr-1"></i> <?=$row->tipe_pengawasan?></span>
												<span class="ribbon-third"><?=$row->nomor_st?></span>
												<div class="row mt-2 fw200">
													<div class="col-sm-12 mb-2">
														<span class="fcgrey"><?php if ($row->judul_spj != null) { echo $row->judul_spj; } elseif ($row->judul != '') { echo $row->judul; } else { echo $row->tugas; }?></span>
													</div>
												</div>
											</button>
											<div class="row">
												<div class="col-sm-12 fs12">
													<div class="ribbon-bottom" style="display: inline-flex;background: white;border: 1px dashed #ccc;color: <?=$status_spj_cl?>;">
														<span class="fw800">
															<?=$status_spj?>
														</span>
													</div>
													<?php
													if ($row->spj_id != null)
													{
														?>
														<span style="padding:5px;cursor: pointer;border-radius: 5px;" class="open-detail-<?=$row->id?> bgorange ml-2" title="Rincian SPJ"><i class="fa fa-angle-double-right fcwhite"></i> <b class="fcwhite">Rincian SPJ</b></span>
														<?php
													}
													?>
													<?php
													if ($row->status_spj == '0' || $row->status_spj == '4')
													{
														?>
														<span style="padding:5px;cursor: pointer;border-radius: 5px;" class="open-bukti-<?=$row->id?> bgorange ml-2" title="Upload Bukti"><i class="fa fa-cloud-upload fcwhite"></i> <b class="fcwhite">Upload Bukti</b></span>
														<?php
													}
													?>
													<?php
													if ($ttd == true)
													{
														?>
														<span style="padding:5px;cursor: pointer;border-radius: 5px;" class="alert-box open-ttd-<?=$row->id?> ml-2" title="Tanda Tangan Disini"><i class="fas fa-signature fcwhite"></i> <b class="fcwhite">Butuh Tanda Tangan</b></span>
														<?php
													}
													else
													{
														echo $ttd_ket;
													}
													?>
													<div class="ribbon-bottom">
														<span><i class="ion-android-calendar fcred"></i> <b class="fcdarkblue"><?=$tanggal_pelaksanaan?></b></span>
													</div>
													<div class="ribbon-bottom">
														<span>
															<i class="ion-android-pin fcred"></i>
															<?php
															if ($lokasi)
															{
																foreach ($lokasi as $row_lokasi)
																{
																	?>
																	<b class="fcdarkblue"><?=$row_lokasi->provinsi_nama.', '.$row_lokasi->kota_nama?><?php if (COUNT($lokasi) > 1) { echo " - "; } else { echo ""; } ?></b>
																	<?php
																}
															}
															else
															{
																?>
																<b class="fcdarkblue"><?=$row->provinsi.', '.$row->lokasi?></b>
																<?php
															}
															?>
														</span>
														<span class="ml-1 mr-1"> | </span>
														<span><i class="ion-clipboard fcred"></i> <b class="fcdarkblue"><?=$row->sub_tipe_pengawasan?></b></span>
														<span class="ml-1 mr-1"> | </span>
														<span><i class="ion-android-people fcred"></i> <b class="fcdarkblue"><?=rupiah($auditor->jumlah)?> Orang</b></span>
													</div>
												</div>
											</div>
										</div>
									</div>
								</div>
							</div>
							<script type="text/javascript">
								$('.open-detail-<?=$row->id?>').on('click', function() {
									var url = '<?=site_url()?>espj/transaksi/pengajuan_review/<?=base64_encode($row->id)?>/<?=base64_encode($row->spj_id)?>';
									window.open(url, "_blank");
								});

								$('.open-bukti-<?=$row->id?>').on('click', function() {
									var url = '<?=site_url()?>espj/transaksi/pengajuan_upload/<?=base64_encode($row->id)?>/<?=base64_encode($row->spj_id)?>/<?=base64_encode($row->spj_pelaksana_id)?>';
									window.open(url, "_blank");
								});

								// TANDA TANGAN DIGITAL
								$('.open-ttd-<?=$row->id?>').on('click', function() {
									var spj_pelaksana_id = $(this).attr("id");
									var url = '<?=site_url()?>api/espj/spj_pelaksana_ttd/<?=base64_encode($row->id)?>/<?=base64_encode($row->spj_id)?>/<?=base64_encode($row->spj_pelaksana_id)?>';
									window.open(url, "_self");
								});
							</script>
							<?php
						}
					}
					else
					{
						?>
						<h5 class="fs14 p-2 m-0 fcred" style="background:antiquewhite;text-align: center;"><i class="fa fa-info-circle"></i> Data Penugasan Tidak Tersedia</h5>
						<?php
					}
					?>
				</div>
				<div class="modal-footer p-2 justify-content-between">
					<div class="col-lg-12">
						<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>
<script type="text/javascript">
	$(document).ready(function () {
		$("#form_modal").modal({
			show:true,
			backdrop:'static'
		});
	});
</script>
