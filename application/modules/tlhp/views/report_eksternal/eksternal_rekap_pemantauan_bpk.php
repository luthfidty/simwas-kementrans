<style type="text/css">
	.dt-buttons {
		width: 100%;
		margin-bottom: 10px;
	}

	.dt-buttons.btn-group {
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

	.dataTables_length {
		float: right;
		margin-top: 4px;
		margin-left: 2%;
	}

	.dropdown-menu>.active>a,
	.dropdown-menu>.active>a:focus,
	.dropdown-menu>.active>a:hover {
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

	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #ffc107;
	}

	.middle-align {
		vertical-align: middle !important;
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

	@-webkit-keyframes glowing {
		0% { background-color: #ffff98; -webkit-box-shadow: 0 0 3px #ffff98; }
		50% { background-color: #ffff45; -webkit-box-shadow: 0 0 20px #ffff45; }
		100% { background-color: #ffff98; -webkit-box-shadow: 0 0 3px #ffff98; }
	}

	@-moz-keyframes glowing {
		0% { background-color: #ffff98; -moz-box-shadow: 0 0 3px #ffff98; }
		50% { background-color: #ffff45; -moz-box-shadow: 0 0 20px #ffff45; }
		100% { background-color: #ffff98; -moz-box-shadow: 0 0 3px #ffff98; }
	}

	@-o-keyframes glowing {
		0% { background-color: #ffff98; box-shadow: 0 0 3px #ffff98; }
		50% { background-color: #ffff45; box-shadow: 0 0 20px #ffff45; }
		100% { background-color: #ffff98; box-shadow: 0 0 3px #ffff98; }
	}

	@keyframes glowing {
		0% { background-color: #ffff98; box-shadow: 0 0 3px #ffff98; }
		50% { background-color: #ffff45; box-shadow: 0 0 20px #ffff45; }
		100% { background-color: #ffff98; box-shadow: 0 0 3px #ffff98; }
	}
</style>
<?php
$list_tahun = array(
	date('Y', strtotime('-20 years')) => date('Y', strtotime('-20 years')),
	date('Y', strtotime('-19 years')) => date('Y', strtotime('-19 years')),
	date('Y', strtotime('-18 years')) => date('Y', strtotime('-18 years')),
	date('Y', strtotime('-17 years')) => date('Y', strtotime('-17 years')),
	date('Y', strtotime('-16 years')) => date('Y', strtotime('-16 years')),
	date('Y', strtotime('-15 years')) => date('Y', strtotime('-15 years')),
	date('Y', strtotime('-14 years')) => date('Y', strtotime('-14 years')),
	date('Y', strtotime('-13 years')) => date('Y', strtotime('-13 years')),
	date('Y', strtotime('-12 years')) => date('Y', strtotime('-12 years')),
	date('Y', strtotime('-11 years')) => date('Y', strtotime('-11 years')),
	date('Y', strtotime('-10 years')) => date('Y', strtotime('-10 years')),
	date('Y', strtotime('-9 years')) => date('Y', strtotime('-9 years')),
	date('Y', strtotime('-8 years')) => date('Y', strtotime('-8 years')),
	date('Y', strtotime('-7 years')) => date('Y', strtotime('-7 years')),
	date('Y', strtotime('-6 years')) => date('Y', strtotime('-6 years')),
	date('Y', strtotime('-5 years')) => date('Y', strtotime('-5 years')),
	date('Y', strtotime('-4 years')) => date('Y', strtotime('-4 years')),
	date('Y', strtotime('-3 years')) => date('Y', strtotime('-3 years')),
	date('Y', strtotime('-2 years')) => date('Y', strtotime('-2 years')),
	date('Y', strtotime('-1 years')) => date('Y', strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y', strtotime('+1 years')) => date('Y', strtotime('+1 years'))
);

function custom_echo($x, $length)
{
	if (strlen($x) <= $length) {
		echo $x;
	} else {
		$y = substr($x, 0, $length) . '...';
		echo $y;
	}
}
?>

<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?= $toolbar_title ?></h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group">
									<label>LHP</label>
									<?= form_dropdown('eksternal_id', $list_lhp, set_value('eksternal_id', isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id), '', "id='eksternal_id' class='form-control select2' style='width: 100%;' required") ?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Status Tindak Lanjut</label>
									<?= form_dropdown('status_tl', $list_status_tl, set_value('status_tl', isset($default['status_tl']) ? $default['status_tl'] : $status_tl), '', "id='status_tl' class='form-control select2' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tanggal Tindak Lanjut</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>&nbsp;</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<button class="btn btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php
if ($result)
{
	?>
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-header">
							<h3 class="card-title"><i class="fa fa-list-alt"></i> <?= $toolbar_title ?></h3>
							<div class="card-tools">
								<div class="btn-group">
									<button type="submit" name="cetak" value="cetak" class="btn btn-sm btn-default" style="width: 100%;">Export Excel <i class="ion-ios-printer-outline"></i></button>
								</div>
							</div>
						</div>
						<div class="card-body" style="overflow: auto;">
							<table id="datatable" class="table table-bordered table-sm" style="font-size: 14px;width: 150%;">
								<thead class="fw800" style="background: #17a2b845;">
									<tr>
										<td rowspan="3" align="center" class="middle-align" width="1%" style="border: 1px solid white;">No</td>
										<td rowspan="2" colspan="3" align="center" class="middle-align" width="15%" style="border: 1px solid white;">Temuan Pemeriksaan</td>
										<td rowspan="2" colspan="3" align="center" class="middle-align" width="15%" style="border: 1px solid white;">Rekomendasi</td>
										<td rowspan="3" align="center" class="middle-align" width="25%" style="border: 1px solid white;">Tindak Lanjut Entitas yang Diperiksa</td>
										<td colspan="8" align="center" width="20%">Hasil Pemantauan Tindak Lanjut</td>
										<td rowspan="3" align="center" class="middle-align" width="5%" style="border: 1px solid white;">Kesimpulan</td>
										<td rowspan="3" align="center" class="middle-align" width="5%" style="border: 1px solid white;">Nilai Penyerahan Aset atau Penyetoran Uang ke Kas Negara/ Daerah/ Perusahaan</td>
									</tr>
									<tr>
										<td align="center" colspan="2" style="border: 1px solid white;">Sesuai dengan Rekomendasi</td>
										<td align="center" colspan="2" style="border: 1px solid white;">Belum Sesuai dan dalam Proses Tindak Lanjut</td>
										<td align="center" colspan="2" style="border: 1px solid white;">Belum Ditindaklanjuti</td>
										<td align="center" colspan="2" style="border: 1px solid white;">Tidak Dapat Ditindaklanjuti dgn Alasan yang Sah</td>
									</tr>
									<tr>
										<td align="center" style="border: 1px solid white;">Judul</td>
										<td align="center" width="1%" style="border: 1px solid white;">Jml</td>
										<td align="center" width="5%" style="border: 1px solid white;">Nilai (Rp)</td>

										<td align="center" style="border: 1px solid white;">Uraian</td>
										<td align="center" width="1%" style="border: 1px solid white;">Jml</td>
										<td align="center" width="5%" style="border: 1px solid white;">Nilai (Rp)</td>

										<td align="center" width="1%" style="border: 1px solid white;">Jml</td>
										<td align="center" width="5%" style="border: 1px solid white;">Nilai (Rp)</td>
										<td align="center" width="1%" style="border: 1px solid white;">Jml</td>
										<td align="center" width="5%" style="border: 1px solid white;">Nilai (Rp)</td>
										<td align="center" width="1%" style="border: 1px solid white;">Jml</td>
										<td align="center" width="5%" style="border: 1px solid white;">Nilai (Rp)</td>
										<td align="center" width="1%" style="border: 1px solid white;">Jml</td>
										<td align="center" width="5%" style="border: 1px solid white;">Nilai (Rp)</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no 				   = 1;
									$judul_lhp             = '';
									$judul_temuan          = '';
									$rekomendasi_deskripsi = '';

									$t_jml_rekomendasi            = 0;
									$t_nilai_rekomendasi          = 0;
									$t_jml_sesuai_itjen           = 0;
									$t_nilai_sesuai_itjen         = 0;
									$t_jml_belum_sesuai_itjen     = 0;
									$t_nilai_belum_sesuai_itjen   = 0;
									$t_jml_belum_tl_itjen         = 0;
									$t_nilai_belum_tl_itjen       = 0;
									$t_jml_tidak_dapat_tl_itjen   = 0;
									$t_nilai_tidak_dapat_tl_itjen = 0;

									$t_nilai_aset                 = 0;
									foreach ($result as $row)
									{
										if ($row->status_itjen == 4)
										{
											$status_sesuai_itjen         = 1;
											$status_belum_sesuai_itjen   = '';
											$status_belum_tl_itjen       = '';
											$status_tidak_dapat_tl_itjen = '';
										}
										else if ($row->status_itjen == 2)
										{
											$status_sesuai_itjen         = '';
											$status_belum_sesuai_itjen   = 1;
											$status_belum_tl_itjen       = '';
											$status_tidak_dapat_tl_itjen = '';
										}
										else if ($row->status_itjen == 3)
										{
											$status_sesuai_itjen         = '';
											$status_belum_sesuai_itjen   = '';
											$status_belum_tl_itjen       = '';
											$status_tidak_dapat_tl_itjen = 1;
										}
										else
										{
											$status_sesuai_itjen         = '';
											$status_belum_sesuai_itjen   = '';
											$status_belum_tl_itjen       = 1;
											$status_tidak_dapat_tl_itjen = '';
										}

										$this->db->select("b.*, e.kode as eselon_kode");
										$this->db->from("z_audit_eksternal_satker_rekomendasi a");
										$this->db->join("z_audit_eksternal_tindak_lanjut b","b.rekomendasi_satker_id = a.id AND b.deleted = 0");
										$this->db->join("z_audit_eksternal_rekomendasi c","a.rekomendasi_id = c.id AND c.deleted = 0");
										$this->db->join("z_manajemen_auditee d","a.satker_id = d.id","LEFT");
										$this->db->join("z_manajemen_auditee e","d.esselon_id = e.id","LEFT");
										$this->db->where("a.rekomendasi_id",$row->rekomendasi_id);
										$this->db->where("a.deleted",0);
										if ($status_tl != 'ALL')
										{
											$this->db->where("b.status", $status_tl);
										}
										$this->db->where("b.tanggal BETWEEN '$tanggal_awal' AND '$tanggal_akhir'");
										$this->db->order_by("tanggal", "DESC");
										$this->db->order_by("e.kode");
										$tindaklanjut = $this->db->get()->result();
										if ($tindaklanjut)
										{
											$t_jml_rekomendasi            += 1;
											$t_nilai_rekomendasi          += $row->nilai_rekomendasi;
											$t_jml_sesuai_itjen           += $status_sesuai_itjen;
											$t_nilai_sesuai_itjen         += $row->sesuai_itjen;
											$t_jml_belum_sesuai_itjen     += $status_belum_sesuai_itjen;
											$t_nilai_belum_sesuai_itjen   += $row->belum_sesuai_itjen;
											$t_jml_belum_tl_itjen         += $status_belum_tl_itjen;
											$t_nilai_belum_tl_itjen       += $row->belum_tl_itjen;
											$t_jml_tidak_dapat_tl_itjen   += $status_tidak_dapat_tl_itjen;
											$t_nilai_tidak_dapat_tl_itjen += $row->tidak_dapat_tl_itjen;

											$t_nilai_aset                 += $row->sesuai_itjen;
											?>
											<?php
											if ($judul_lhp != $row->judul_lhp)
											{
												?>
												<tr>
													<td></td>
													<td colspan="18"><b class="fcred"><?=$row->judul_lhp?></b></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
													<td style="display: none;"></td>
												</tr>
												<?php
											}
											?>
											<tr>
												<td align="center">
													<?php
													if ($judul_temuan != $row->judul_temuan)
													{
														echo $no++;
													}
													?>
												</td>
												<td>
													<?php
													if ($judul_temuan != $row->judul_temuan)
													{
														echo strip_tags($row->judul_temuan);
													}
													?>
												</td>
												<td align="center">
													<?php
													if ($judul_temuan != $row->judul_temuan)
													{
														echo "1";
													}
													?>
												</td>
												<td align="right">
													<?php
													if ($judul_temuan != $row->judul_temuan)
													{
														echo rupiah($row->nilai_temuan);
													}
													?>
												</td>
												<td><?=strip_tags($row->rekomendasi_deskripsi_bpk)?></td>
												<td align="center">1</td>
												<td align="right"><?=rupiah($row->nilai_rekomendasi)?></td>
												<td>
													<?php
													$eselon_kode = '';
													foreach ($tindaklanjut as $row_tl)
													{
														$this->db->select("*", false);
														$this->db->from("z_audit_eksternal_lampiran");
														$this->db->where("kategori", "TINDAKLANJUT");
														$this->db->where("kode", $row_tl->id);
														$this->db->where("deleted", 0);
														$lampiran = $this->db->get()->result();

														if ($row_tl->status == 9)
														{
															$background = '#ffff98';
															$class = 'alert-box';
														}
														else
														{
															$background = '';
															$class = '';
														}

														?>
														<div class="<?=$class?>" style="background: <?=$background?>">
															<?php
															if ($eselon_kode != $row_tl->eselon_kode)
															{
																?>
																<b><?=$row_tl->eselon_kode?></b><br>
																<?php
															}
															?>
															<b><?=tanggal($row_tl->tanggal)?></b><br>
															<?php
															if (trim($row_tl->deskripsi) != '')
															{
																echo $row_tl->deskripsi.'<br>';
															}
															else
															{
																echo $row_tl->deskripsi_usulan.'<br>';
															}
															?>

															<?php
															if ($lampiran)
															{
																foreach ($lampiran as $row_lampiran)
																{
																	?>
																	<i class="fa fa-paperclip"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lampiran->file_pendukung?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 60) ?></a><br>
																	<?php
																}
															}
															?>
															<br>
														</div>
														<?php
														$eselon_kode = $row_tl->eselon_kode;
													}
													?>
												</td>
												<td align="center"><?=$status_sesuai_itjen?></td>
												<td align="right"><?=rupiah($row->sesuai_itjen)?></td>
												<td align="center"><?=$status_belum_sesuai_itjen?></td>
												<td align="right"><?=rupiah($row->belum_sesuai_itjen)?></td>
												<td align="center"><?=$status_belum_tl_itjen?></td>
												<td align="right"><?=rupiah($row->belum_tl_itjen)?></td>
												<td align="center"><?=$status_tidak_dapat_tl_itjen?></td>
												<td align="right"><?=rupiah($row->tidak_dapat_tl_itjen)?></td>
												<td></td>
												<td align="right"><?=rupiah($row->sesuai_itjen)?></td>
											</tr>
											<?php
											$judul_lhp             = $row->judul_lhp;
											$judul_temuan          = $row->judul_temuan;
											$rekomendasi_deskripsi = $row->rekomendasi_deskripsi;
										}
									}
									?>
								</tbody>
								<tfoot class="fw800">
									<tr class="tb-header-bg">
										<td colspan="5" align="center">TOTAL</td>
										<td align="right"><?=rupiah($t_jml_rekomendasi)?></td>
										<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
										<td></td>
										<td align="right"><?=rupiah($t_jml_sesuai_itjen)?></td>
										<td align="right"><?=rupiah($t_nilai_sesuai_itjen)?></td>
										<td align="right"><?=rupiah($t_jml_belum_sesuai_itjen)?></td>
										<td align="right"><?=rupiah($t_nilai_belum_sesuai_itjen)?></td>
										<td align="right"><?=rupiah($t_jml_belum_tl_itjen)?></td>
										<td align="right"><?=rupiah($t_nilai_belum_tl_itjen)?></td>
										<td align="right"><?=rupiah($t_jml_tidak_dapat_tl_itjen)?></td>
										<td align="right"><?=rupiah($t_nilai_tidak_dapat_tl_itjen)?></td>
										<td></td>
										<td align="right"><?=rupiah($t_nilai_aset)?></td>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
}
?>
<?php echo form_close() ?>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function() {
		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"paging": false,
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": false,
			"aaSorting": [],
			"buttons": [
			'print'
			],
		});
	});
</script>
