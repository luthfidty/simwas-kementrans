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
									<label>Tahun</label>
									<?= form_dropdown('tahun[]', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>LHP</label>
									<?= form_dropdown('eksternal_id[]', $list_lhp, set_value('eksternal_id', isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id), '', "id='eksternal_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Eselon I</label>
									<?= form_dropdown('eselon_id[]', $list_eselon, set_value('eselon_id', isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id), '', "id='eselon_id' class='form-control select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-3">
								<label>&nbsp;</label>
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
if ($this->input->post("cari")) 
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
								<thead class="fw800">
									<tr>
										<td rowspan="3" align="center" class="middle-align" width="1%">No</td>
										<td rowspan="3" align="center" class="middle-align" width="5%">Eselon I</td>
										<td rowspan="2" colspan="3" align="center" class="middle-align" width="15%">Temuan Pemeriksaan</td>
										<td rowspan="2" colspan="3" align="center" class="middle-align" width="15%">Rekomendasi</td>
										<td rowspan="3" align="center" class="middle-align">Tindak Lanjut Entitas yang Diperiksa</td>
										<td colspan="8" align="center" width="20%">Hasil Pemantauan Tindak Lanjut</td>
										<td rowspan="3" align="center" class="middle-align" width="5%">Kesimpulan</td>
										<td rowspan="3" align="center" class="middle-align" width="5%">Nilai Penyerahan Aset atau Penyetoran Uang ke Kas Negara/ Daerah/ Perusahaan</td>
									</tr>
									<tr>
										<td align="center" colspan="2">Sesuai dengan Rekomendasi</td>
										<td align="center" colspan="2">Belum Sesuai dan dalam Proses Tindak Lanjut</td>
										<td align="center" colspan="2">Belum Ditindaklanjuti</td>
										<td align="center" colspan="2">Tidak Dapat Ditindaklanjuti dgn Alasan yang Sah</td>
									</tr>
									<tr>
										<td align="center">Judul</td>
										<td align="center" width="1%">Jml</td>
										<td align="center" width="5%">Nilai (Rp)</td>

										<td align="center">Uraian</td>
										<td align="center" width="1%">Jml</td>
										<td align="center" width="5%">Nilai (Rp)</td>

										<td align="center" width="1%">Jml</td>
										<td align="center" width="5%">Nilai (Rp)</td>
										<td align="center" width="1%">Jml</td>
										<td align="center" width="5%">Nilai (Rp)</td>
										<td align="center" width="1%">Jml</td>
										<td align="center" width="5%">Nilai (Rp)</td>
										<td align="center" width="1%">Jml</td>
										<td align="center" width="5%">Nilai (Rp)</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no 				   = 1;
									$eselon_kode           = '';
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

										$this->db->select("*");
										$this->db->from("z_audit_eksternal_tindak_lanjut");
										$this->db->where("rekomendasi_satker_id",$row->rekomendasi_satker_id);
										$this->db->where("deleted",0);
										$this->db->order_by("tanggal","DESC");
										$tindaklanjut = $this->db->get()->result();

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
												<td colspan="18"><b class="fcred"><?=$row->judul_lhp?></b> <!-- <i>(<?=$row->eselon_kode?>)</i> --></td>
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
											<td align="center">
												<?php
												if ($judul_temuan != $row->judul_temuan) 
												{
													if ($row->eselon_kode != '') 
													{
														echo $row->eselon_kode;
													}
													else
													{
														echo 'BLANK';
													}
												}
												?>
											</td>
											<td>
												<?php
												if ($judul_temuan != $row->judul_temuan) 
												{
													if ($row->judul_temuan != '') 
													{
														echo $row->judul_temuan;
													}
													else
													{
														echo 'BLANK';
													}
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
											<td><?=$row->rekomendasi_deskripsi?></td>
											<td align="center">1</td>
											<td align="right"><?=rupiah($row->nilai_rekomendasi)?></td>
											<td>
												<?php
												foreach ($tindaklanjut as $row_tl) 
												{
													$this->db->select("*", false);
													$this->db->from("z_audit_eksternal_lampiran");
													$this->db->where("kategori", "TINDAKLANJUT");
													$this->db->where("kode", $row_tl->id);
													$this->db->where("deleted", 0);
													$lampiran = $this->db->get()->result();
													?>
													<?php
													if (trim($row_tl->deskripsi) != '') 
													{
														echo strip_tags($row_tl->deskripsi).'<br>';
													}
													else
													{
														echo strip_tags($row_tl->deskripsi_usulan).'<br>';
													}
													?>
													<?php
													if ($lampiran) 
													{
														foreach ($lampiran as $row_lampiran) 
														{
															?>
															<i class="fa fa-paperclip"></i> <a href="<?=base_url().'uploads/lampiran/tlhp/'.$row_lampiran->file_pendukung?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 40) ?></a><br>
															<?php
														}
													}
													?>
													<br>
													<?php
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
										$eselon_kode           = $row->eselon_kode;
										$judul_lhp             = $row->judul_lhp;
										$judul_temuan          = $row->judul_temuan;
										$rekomendasi_deskripsi = $row->rekomendasi_deskripsi;
									}
									?>
								</tbody>
								<tfoot class="fw800">
									<tr class="tb-header-bg">
										<td colspan="6" align="center">TOTAL</td>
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
			'colvis',
			'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'print'
			],
		});
	});
</script>