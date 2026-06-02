<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}
	.dt-buttons.btn-group{
		width: auto !important;
		float: left;
		margin-right: 2%;
	}
	.dataTables_filter {
		float: left;
		margin-top: 4px;
		margin-right: 2%;
		text-align: left;
	}
	.dataTables_info {
		float: right;
	}
	.dataTables_length{
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}
	.dropdown-menu>.active>a, .dropdown-menu>.active>a:focus, .dropdown-menu>.active>a:hover {
		color: #fff;
		text-decoration: none;
		background-color: #dc3a4a;
		outline: 0;
	}
	.dropdown-menu>li>a {
		display: block;
		padding: 3px 20px;
		clear: both;
		font-weight: 400;
		line-height: 1.42857143;
		color: #333;
		white-space: nowrap;
	}
	dl, ol, ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}
	p {
		margin-top: 0;
		margin-bottom: 0rem !important;
	}
</style>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<?php
							if ($this->auth->role_id() == 1) 
							{
								$colom = 'col-sm-3';
							}
							else
							{
								$colom = 'col-sm-4';
							}
							?>
							<div class="<?=$colom?>">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="<?=$colom?>">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<?php
							if ($this->auth->role_id() == 1) 
							{
								?>
								<div class="<?=$colom?>">
									<div class="form-group">
										<label>Satuan Kerja</label>
										<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control select2' style='width: 100%;' required")?>
									</div>
								</div>
								<?php
							}
							else
							{
								?>
								<input type="hidden" name="satker_id" value="<?=$satker_id?>" class="form-control"/>
								<?php
							}
							?>
							<div class="<?=$colom?>">
								<label>&nbsp;</label>
								<button class="btn btn-secondary" type="submit" value="submit" name="submit" style="width: 100%;border-color: #b9b9b9;font-weight: 800;color: #5f5f5f;background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
if ($lhp) 
{
	$jumlah = COUNT($lhp);
	?>
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h3 class="card-title"><i class="ion ion-clipboard"></i> <?=$toolbar_title?> - <b><?=tanggal($tanggal_awal)?> s/d <?=tanggal($tanggal_akhir)?></b> (<b style="color: green;"><?=$satker->nama?></b>)</h3>
							<div class="card-tools">
								<div class="btn-group">
									<button type="button" class="btn btn-default btn-sm"><i class="ion-android-settings"></i> Action</button>
									<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
										<span class="sr-only">Toggle Dropdown</span>
										<div class="dropdown-menu" role="menu">
											<a class="dropdown-item action-print" title="Cetak Berita Acara TL" style="font-size: 14px;border-bottom: 1px dashed #c1c1c1;"><i class="fa fa-print" style="color: green;"></i> &nbsp;&nbsp;Cetak Berita Acara TL</a>
										</div>
									</button>
								</div>
							</div>
						</div>
						<div class="card-body">
							<div class="row">
								<div class="col-12">
									<table align="center" width="100%">
										<tr>
											<td colspan="7" align="left"><strong style="font-size: 14px;">KEMENTERIAN KOMUNIKASI DAN INFORMATIKA <br>INSPEKTORAT JENDERAL</strong></td>
										</tr>
									</table>
									<table align="center" width="100%">
										<tr>
											<td colspan="7" align="center"><strong>BERITA ACARA HASIL PEMANTAUAN TINDAK LANJUT <br>ATAS HASIL PEMERIKSAAN APIP</strong></td>
										</tr>
									</table>
									<br>
									<?php
									$no_lhp = 1;
									foreach ($lhp as $row_lhp) 
									{
										?>
										<table align="center" width="100%">
											<tr>
												<td valign="top" style="float: left;">
													<table style="margin:0 auto;font-family: arial; font-size: x-small;" border="1" cellspacing="0" cellpadding="0">
														<tr>
															<td><b>Obyek Yang Diperiksa</b></td>
															<td><?=$satker->nama?></td>
														</tr>
														<tr>
															<td><b>Nomor LHP</b></td>
															<td><?=$row_lhp->nomor?></td>
														</tr>
														<tr>
															<td><b>Tahun Anggaran</b></td>
															<td><?=$row_lhp->tahun_anggaran?></td>
														</tr>
													</table>
												</td>
												<td colspan="5">
													&nbsp;
												</td>
												<td valign="top" style="float: right;">
													<?php
													if ($no_lhp == 1) 
													{
														?>
														<table style="margin:0 auto;font-family: arial; font-size: x-small;" border="0" cellspacing="0" cellpadding="0">
															<tr>
																<td colspan="3"><b>Tanggal Pemantauan : <?=tanggal2($tanggal_awal)?> s/d <?=tanggal2($tanggal_akhir)?></b></td>
															</tr>
															<tr>
																<td colspan="3"><b>Kode status TL</b></td>
															</tr>
															<tr>
																<td align="center"><b>S</b></td>
																<td width="10%" align="center">:</td>
																<td>Sesuai</td>
															</tr>
															<tr>
																<td align="center"><b>B</b></td>
																<td width="10%" align="center">:</td>
																<td>Belum sesuai dan masih dalam proses</td>
															</tr>
															<tr>
																<td align="center"><b>BT</b></td>
																<td width="10%" align="center">:</td>
																<td>Belum ditindaklanjuti</td>
															</tr>
															<tr>
																<td align="center"><b>TT</b></td>
																<td width="10%" align="center">:</td>
																<td>Tidak dapat tindak lanjut dengan alasan yang sah</td>
															</tr>
														</table>
														<?php
													}
													?>
												</td>
											</tr>
										</table>
										<br>
										<table style="width: 100%;font-family: arial; font-size: x-small;" border="1" cellspacing="0" cellpadding="0">
											<tr>
												<td rowspan="2" align="center">NO URUT</td>
												<td align="center">TEMUAN PEMERIKSAAN DISERTAI PENYEBAB KONDISI TIDAK SESUAI KRITERIA</td>
												<td align="center">REKOMENDASI</td>
												<td align="center" colspan="6">TINDAK LANJUT</td>
											</tr>
											<tr>
												<td align="center">URAIAN RINGKASAN</td>
												<td align="center">URAIAN RINGKASAN</td>
												<td align="center">URAIAN</td>
												<td align="center">Nilai TL</td>
												<td align="center">Tanggal TL</td>
												<td align="center">Tanggal Penetapan</td>
												<td align="center">Status TL</td>
												<td align="center">Keterangan</td>
											</tr>
											<tr>
												<td align="center">1</td>
												<td align="center">2</td>
												<td align="center">3</td>
												<td align="center">4</td>
												<td align="center">5</td>
												<td align="center">6</td>
												<td align="center">7</td>
												<td align="center">8</td>
												<td align="center">9</td>
											</tr>
											<?php
											$this->db->select("a.*, a.status_tl as tindaklanjut_status, a.deskripsi as tindaklanjut_deskripsi, c.rekomendasi_deskripsi, d.judul as temuan_deskripsi", false);
											$this->db->from("z_audit_internal_tlhp_tindaklanjut a");
											$this->db->join("z_audit_internal_tlhp b","a.internal_tlhp_id = b.id");
											$this->db->join("z_audit_internal_tlhp_rekomendasi_satker c","a.internal_tlhp_rekomendasi_id = c.id");
											$this->db->join("z_audit_internal_tlhp_temuan d","a.internal_tlhp_temuan_id = d.id");
											$this->db->where("DATE(a.closing_on) BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
											$this->db->where("a.deleted", 0);
											$this->db->where("b.deleted", 0);
											$this->db->where("c.deleted", 0);
											$this->db->where("d.deleted", 0);
											$this->db->where("a.closing", 1);
											$this->db->where("a.internal_tlhp_id", $row_lhp->id);
											$this->db->where("c.satker_id", $satker_id);
											$this->db->order_by("a.tanggal","ASC");
											$tindaklanjut = $this->db->get()->result();
											$no_tindaklanjut = 1;
											if ($tindaklanjut) 
											{
												foreach ($tindaklanjut as $row_tl) 
												{
													if ($row_tl->tindaklanjut_status == 1) 
													{
														$status_tl = 'S';
													}
													else if ($row_tl->tindaklanjut_status == 2) 
													{
														$status_tl = 'B';
													}
													else if ($row_tl->tindaklanjut_status == 3) 
													{
														$status_tl = 'BT';
													}
													else if ($row_tl->tindaklanjut_status == 4) 
													{
														$status_tl = 'TT';
													}
													else
													{
														$status_tl = 'BT';
													}
													?>
													<tr>
														<td align="center" valign="top" width="1%"><?=$no_tindaklanjut++?></td>
														<td valign="top" width="22%"><?=$row_tl->temuan_deskripsi?></td>
														<td valign="top" width="22%"><?=$row_tl->rekomendasi_deskripsi?></td>
														<td valign="top" width="22%"><?=$row_tl->tindaklanjut_deskripsi?></td>
														<td valign="top" align="right"><?=rupiah($row_tl->nilai)?></td>
														<td valign="top" align="center"><?=tanggal2($row_tl->tanggal)?></td>
														<td valign="top" align="center"><?=tanggal2($row_tl->closing_on)?></td>
														<td align="center" valign="top"><?=$status_tl?></td>
														<td valign="top" width="22%">
															<?php
															if ($row_tl->propose == 1) 
															{
																?>
																<li><?=tanggal2($row_tl->propose_on)?> - TL diajukan ke ITJEN Kementrans.</li>
																<?php
															}
															?>
															<?php
															if ($row_tl->pengajuan_revisi == 1) 
															{
																?>
																<li><?=tanggal2($row_tl->pengajuan_revisi_on)?> - Mengajukan revisi perubahan data tindak lanjut ke Inspektorat Jenderal KEMENTRANS.</li>
																<?php
															}
															?>
															<?php
															if ($row_tl->pengembalian == 1) 
															{
																?>
																<li><?=tanggal2($row_tl->pengembalian_on)?> - Data tindak lanjut telah dikembalikan ke Satuan Kerja terkait untuk di revisi.</li>
																<li><?=tanggal2($row_tl->propose_on)?> - TL diajukan kembali ke ITJEN Kementrans.</li>
																<?php
															}
															?>
															<?php
															if ($row_tl->pengajuan_ses == 1) 
															{
																?>
																<li><?=tanggal2($row_tl->pengajuan_ses_on)?> - Mengajukan data tindak lanjut ke Inspektorat KEMENTRANS.</li>
																<?php
															}
															?>
															<?php
															if ($row_tl->pengajuan == 1) 
															{
																?>
																<li><?=tanggal2($row_tl->pengajuan_on)?> - Telah ditetapkan status TL dan diajukan kepada Satker Terkait.</li>
																<?php
															}
															?>
															<?php
															if ($row_tl->penolakan == 1) 
															{
																?>
																<li><?=tanggal2($row_tl->penolakan_on)?> - Satker tidak setuju dengan status yang sudah ditetapkan, data TL telah dikembalikan <?php if($row_tl->penolakan_keterangan != '') { echo "dengan keterangan : ".$row_tl->penolakan_keterangan; } ?></li>
																<?php
															}
															?>
															<?php
															if ($row_tl->closing == 1) 
															{
																if ($row_tl->penolakan == 0) 
																{
																	?>
																	<li><?=tanggal2($row_tl->closing_on)?> - Satker telah menyetujui penetapan status TL yang sudah di tetapkan oleh ITJEN Kementrans.</li>
																	<?php
																}
																else
																{
																	?>
																	<li><?=tanggal2($row_tl->closing_on)?> - ITJEN Kementrans telah menetapkan status TL yang sudah dikembalikan oleh Satker.</li>
																	<?php
																}
															}
															?>
														</td>
													</tr>
													<?php
												}
											}
											?>
										</table>
										<br>
										<?php
										if ($no_lhp == $jumlah) 
										{
											?>
											<table style="width: 100%;font-family: arial; font-size: x-small;" border="0" cellspacing="0" cellpadding="0">
												<tr>
													<td align="center"><strong>Satuan Kerja</strong></td>
													<td colspan="5" width="30%">&nbsp;</td>
													<td align="center"><strong>Inspektorat Jenderal</strong></td>
												</tr>
												<tr>
													<td colspan="7" width="100%">&nbsp;</td>
												</tr>
												<tr>
													<td colspan="7" width="100%">&nbsp;</td>
												</tr>
												<tr>
													<td colspan="7" width="100%">&nbsp;</td>
												</tr>
												<tr>
													<td align="center"><strong>Difasilitasi Oleh Sistem</strong></td>
													<td colspan="5" width="30%">&nbsp;</td>
													<td align="center"><strong>Difasilitasi Oleh Sistem</strong></td>
												</tr>
											</table>
											<?php
										}
										$no_lhp++;
									}
									?>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
}
?>

<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.action-print').bind('click', function(e) {
			e.preventDefault();
			window.open("<?php echo site_url();?>tlhp/internal/cetak_ba_print/<?=base64_encode($tanggal_awal)?>/<?=base64_encode($tanggal_akhir)?>/<?=base64_encode($satker_id)?>","_blank");
		});

		$('.select2').select2();	

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>