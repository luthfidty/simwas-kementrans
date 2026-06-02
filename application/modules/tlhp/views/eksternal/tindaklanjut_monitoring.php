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

	dl,
	ol,
	ul {
		padding: 0px 0px 0px 15px;
		margin-top: 0;
		margin-bottom: 0rem;
	}

	p {
		margin-top: 0;
		margin-bottom: 0rem;
	}

	.timeline {
		width: 100%;
		max-width: 800px;
		background: #fff;
		padding: 0px;
		margin: 0px;
		position: relative;
	}

	.timeline:before {
		content: "";
		position: absolute;
		top: 0px;
		left: calc(33% + 15px);
		bottom: 0px;
		width: 4px;
		background: #ddd;
	}

	.timeline:after {
		content: "";
		display: table;
		clear: both;
	}

	.entry {
		clear: both;
		text-align: left;
		position: relative;
	}

	.entry .title {
		margin-bottom: 0.5em;
		float: left;
		width: 33%;
		padding-right: 0px;
		text-align: right;
		position: relative;
	}

	.entry .title:before {
		content: "";
		position: absolute;
		width: 8px;
		height: 8px;
		border: 4px solid salmon;
		background-color: #fff;
		border-radius: 100%;
		top: 15%;
		right: -24px;
		z-index: 99;
	}

	.entry .title h3 {
		margin: 0;
		font-size: 100%;
	}

	.entry .title p {
		margin: 0;
		font-size: 100%;
	}

	.entry .body {
		margin: 0 0 2em;
		float: right;
		width: 66%;
		padding-left: 30px;
	}

	.entry .body p {
		line-height: 1.4em;
	}

	.entry .body p:first-child {
		margin-top: 0;
		font-weight: 400;
	}

	.entry .body ul {
		color: #aaa;
		padding-left: 0;
		list-style-type: none;
	}

	.entry .body ul li:before {
		content: "–";
		margin-right: 0.5em;
	}
</style>
<?php
function custom_echo($x, $length)
{
	if (strlen($x) <= $length) {
		echo $x;
	} else {
		$y = substr($x, 0, $length) . '...';
		echo $y;
	}
}

$list_status = array(
	'ALL' => 'Pilih Semua',
	'0' => 'Belum Ditindaklanjuti',
	'2' => 'Belum Sesuai',
	'3' => 'Tidak Dapat Ditindaklanjuti',
	'4' => 'Sudah Sesuai',
);
$list_status_tl2 = array(
	'PENDING' => 'Proses Pengajuan',
	'DONE'    => 'Proses Selesai',
	'ALL'     => 'Seluruh Tindak Lanjut',
);
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-20 years')) => date('Y',strtotime('-20 years')),
	date('Y',strtotime('-19 years')) => date('Y',strtotime('-19 years')),
	date('Y',strtotime('-18 years')) => date('Y',strtotime('-18 years')),
	date('Y',strtotime('-17 years')) => date('Y',strtotime('-17 years')),
	date('Y',strtotime('-16 years')) => date('Y',strtotime('-16 years')),
	date('Y',strtotime('-15 years')) => date('Y',strtotime('-15 years')),
	date('Y',strtotime('-14 years')) => date('Y',strtotime('-14 years')),
	date('Y',strtotime('-13 years')) => date('Y',strtotime('-13 years')),
	date('Y',strtotime('-12 years')) => date('Y',strtotime('-12 years')),
	date('Y',strtotime('-11 years')) => date('Y',strtotime('-11 years')),
	date('Y',strtotime('-10 years')) => date('Y',strtotime('-10 years')),
	date('Y',strtotime('-9 years')) => date('Y',strtotime('-9 years')),
	date('Y',strtotime('-8 years')) => date('Y',strtotime('-8 years')),
	date('Y',strtotime('-7 years')) => date('Y',strtotime('-7 years')),
	date('Y',strtotime('-6 years')) => date('Y',strtotime('-6 years')),
	date('Y',strtotime('-5 years')) => date('Y',strtotime('-5 years')),
	date('Y',strtotime('-4 years')) => date('Y',strtotime('-4 years')),
	date('Y',strtotime('-3 years')) => date('Y',strtotime('-3 years')),
	date('Y',strtotime('-2 years')) => date('Y',strtotime('-2 years')),
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-3">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>LHP</label>
									<?=form_dropdown('eksternal_id',$list_lhp,set_value('eksternal_id',isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id),'', "id='eksternal_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Eselon I</label>
									<?=form_dropdown('eselon',$list_eselon,set_value('eselon',isset($default['eselon']) ? $default['eselon'] : $eselon),'', "id='eselon' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker',$list_satker,set_value('satker',isset($default['satker']) ? $default['satker'] : $satker),'', "id='satker' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Informasi Data Tindak Lanjut</label>
									<?=form_dropdown('status_tl2',$list_status_tl2,set_value('status_tl2',isset($default['status_tl2']) ? $default['status_tl2'] : $status_tl2),'', "id='status_tl2' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Status Tindak Lanjut</label>
									<?=form_dropdown('status_tl',$list_status_tl,set_value('status_tl',isset($default['status_tl']) ? $default['status_tl'] : $status_tl),'', "id='status_tl' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Status Rekomendasi ITJEN</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Status Rekomendasi BPK</label>
									<?=form_dropdown('status_bpk',$list_status,set_value('status_bpk',isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk),'', "id='status_bpk' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>
										<input type="checkbox" class="form-control form-control-sm cb-tanggal-tl" style="width: 17px;height: 17px;cursor: pointer;display: -webkit-inline-box;" <?php if ($tanggal_tindaklanjut != 'ALL') { echo "checked"; } ?>>
										Tanggal Tindak Lanjut
									</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control form-control-sm tanggal_tindaklanjut datetimepicker-input" data-target="#tanggal_awal" <?php if ($tanggal_tindaklanjut == 'ALL') { echo "readonly='readonly'"; } ?>/>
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
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control form-control-sm tanggal_tindaklanjut datetimepicker-input" data-target="#tanggal_akhir" <?php if ($tanggal_tindaklanjut == 'ALL') { echo "readonly='readonly'"; } ?>/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>
										<input type="checkbox" class="form-control form-control-sm cb-tanggal-rekon" style="width: 17px;height: 17px;cursor: pointer;display: -webkit-inline-box;" <?php if ($tanggal_rekonsiliasi != 'ALL') { echo "checked"; } ?>>
										Tanggal Rekonsiliasi
									</label>
									<div class="input-group date" id="tanggal_rekonsiliasi_awal" data-target-input="nearest">
										<input type="text" name="tanggal_rekonsiliasi_awal" value="<?=$tanggal_rekonsiliasi_awal?>" class="form-control form-control-sm tanggal_rekonsiliasi datetimepicker-input" data-target="#tanggal_rekonsiliasi_awal" <?php if ($tanggal_rekonsiliasi == 'ALL') { echo "readonly='readonly'"; } ?>/>
										<div class="input-group-append" data-target="#tanggal_rekonsiliasi_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>&nbsp;</label>
									<div class="input-group date" id="tanggal_rekonsiliasi_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_rekonsiliasi_akhir" value="<?=$tanggal_rekonsiliasi_akhir?>" class="form-control form-control-sm tanggal_rekonsiliasi datetimepicker-input" data-target="#tanggal_rekonsiliasi_akhir" <?php if ($tanggal_rekonsiliasi == 'ALL') { echo "readonly='readonly'"; } ?>/>
										<div class="input-group-append" data-target="#tanggal_rekonsiliasi_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
								<input type="hidden" name="tanggal_rekonsiliasi" value="<?=$tanggal_rekonsiliasi?>" id="tanggal_rekonsiliasi">
								<input type="hidden" name="tanggal_tindaklanjut" value="<?=$tanggal_tindaklanjut?>" id="tanggal_tindaklanjut">
								<button class="btn btn-sm btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close()?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<section class="content">
	<div class="container-fluid fs14 ffRoboto">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title fs16"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
						<?php
						if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35) {
							// code...
						} else {
							?>
							<div class="card-tools">
								<a class="btn btn-sm btn-success" href="<?php echo site_url();?>tlhp/eksternal/tindaklanjut_form"><i class="fas fa-plus-circle"></i> Tambah Tindaklanjut</a>
							</div>
							<?php
						}
						?>
					</div>
					<!-- /.card-header -->
					<div class="card-body" style="overflow: auto;font-size: 14px;">
						<table id="datatable" class="table table-bordered table-sm">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Tahun</td>
									<td>Satuan Kerja</td>
									<td>Deskripsi</td>
									<td>Nilai Rekomendasi</td>
									<td>Nilai Tindak Lanjut</td>
									<td>Status Rekomendasi Oleh ITJEN</td>
									<td>Status Rekomendasi Oleh BPK</td>
									<td>Status Tindak Lanjut</td>
									<td align="center">Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no                  = 1;
								$t_nilai_rekomendasi = 0;
								$t_nilai_tl          = 0;
								foreach ($result as $row)
								{
									if($row->status == 1){
										$status = "On Progress";
										$background = "#efb300";
									}else if($row->status == 2){
										$status = "Belum Sesuai";
										$background = "#dc3545";
									}else if($row->status == 3){
										$status = "Tidak Dapat Ditindak Lanjuti";
										$background = "#17a2b8";
									}else if($row->status == 4){
										$status = "Sudah Sesuai";
										$background = "#28a745";
									}else{
										$status = "Belum Ditindaklanjuti";
										$background = "#808080";
									}

									if($row->status_bpk == 1){
										$status_bpk = "On Progress";
										$background_bpk = "#efb300";
									}else if($row->status_bpk == 2){
										$status_bpk = "Belum Sesuai";
										$background_bpk = "#dc3545";
									}else if($row->status_bpk == 3){
										$status_bpk = "Tidak Dapat Ditindak Lanjuti";
										$background_bpk = "#17a2b8";
									}else if($row->status_bpk == 4){
										$status_bpk = "Sudah Sesuai";
										$background_bpk = "#28a745";
									}else{
										$status_bpk = "Belum Ditindaklanjuti";
										$background_bpk = "#808080";
									}

									$this->db->select("a.*, b.nama as created_nama", false);
									$this->db->from("z_notifications a");
									$this->db->join("z_manajemen_auditor b", "a.created_by = b.users_id", "LEFT");
									$this->db->where("a.kategori", "KOMENTAR");
									$this->db->where("a.tentang", "TINDAKLANJUT");
									$this->db->where("a.kode", $row->id_tl);
									$this->db->where("a.deleted", 0);
									$this->db->order_by("a.created_on", "DESC");
									$this->db->limit(1);
									$histori = $this->db->get()->result();

									$this->db->select("*", false);
									$this->db->from("z_audit_eksternal_lampiran");
									$this->db->where("kategori", "TINDAKLANJUT");
									$this->db->where("kode", $row->id_tl);
									$this->db->where("deleted", 0);
									$lampiran = $this->db->get()->result();

									$t_nilai_rekomendasi += $row->nilai * 1;
									$t_nilai_tl          += $row->nilai_tl * 1;
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td>
											<?=$row->tahun_audit?>
											<br>
											<br>
											<?=$row->judul_lhp?>
										</td>
										<td>
											<b><?=$row->eselon?></b>
											<br>
											<br>
											<?=$row->satker?>
										</td>
										<td>
											<b class="fcgreen">Judul Temuan :</b>
											<br>
											<?=$row->nomor_lhp?> <?=$row->judul_temuan?>
											<br>
											<br>
											<b class="fcgreen">Uraian Rekomendasi :</b>
											<br>
											<?=$row->rekomendasi_deskripsi?>
											<br>
											<br>
											<b class="fcgreen">Uraian Tindak Lanjut :</b>
											<br>
											<span><b><?=tanggal($row->tanggal_tl)?></b></span>
											<br>
											<?php
											if (trim($row->uraian_tl) != '')
											{
												echo $row->uraian_tl;
											}
											else
											{
												echo $row->deskripsi_usulan;
											}
											?>
											<br>
											<br>
											<?php
											if ($histori) {
												?>
												<div class="fcgrey" style="background: aliceblue;">
													<i class="fa fa-clock mr-1"></i><i>Last update on <?=$histori[0]->created_on?></i>
													<br>
													<i class="ion-android-people mr-1"></i><i><?= $histori[0]->created_nama ?></i>
													<br>
													<i class="fa fa-comment mr-1"></i><i><?= $histori[0]->message ?></i>
												</div>
												<?php
											}
											?>
											<!-- <br>
											<?php
											if ($lampiran) {
												foreach ($lampiran as $row_lampiran) {
													?>
													<i class="fa fa-paperclip"></i> <a href="<?= base_url() . 'uploads/lampiran/tlhp/' . $row_lampiran->file_pendukung ?>" target="_blank" title="<?= $row_lampiran->file_pendukung ?>"><?= custom_echo($row_lampiran->file_pendukung, 60) ?></a>
													<br>
													<?php
												}
											} else {
												echo "Tidak ada bukti lampiran";
											}
											?>
											<br>
											<center>
												<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
												<h6><i class="fas fa-tasks mr-1" style="color: green;"></i> Histori Pengajuan TL</h6>
												<hr style="border-top: 1px dashed #c1c1c1;margin-bottom: 10px !important;" class="mt-0 mb-0">
											</center>
											<div class="container" style="max-height: 300px;overflow: auto;font-size: 14px;padding: 0px;">
												<?php
												if ($histori) {
													?>
													<div class="timeline">
														<?php
														foreach ($histori as $row_histori) {
															?>
															<div class="entry">
																<div class="title">
																	<h3 style="color: orange;"><i class="fa fa-clock mr-1"></i><?=$row_histori->created_on?></h3>
																	<p style="color: green;"><i class="ion-android-people mr-1"></i><?= $row_histori->created_nama ?></p>
																</div>
																<div class="body">
																	<p><i><?= $row_histori->message ?></i></p>
																</div>
															</div>
															<?php
														}
														?>
													</div>
													<?php
												} else {
													?>
													<center>
														<h6 style="background-image: -webkit-linear-gradient(top,#ffbbbb,#ff4545);padding: 10px;font-weight: 800;color: white;border-radius: 5px;"><i class="fa fa-info-circle"></i> Histori belum tersedia</h6>
													</center>
													<?php
												}
												?>

											</div> -->
										</td>
										<td align="right"><?=rupiah($row->nilai)?></td>
										<td align="right"><?=rupiah($row->nilai_tl)?></td>
										<td align="center" style="background: <?=$background?>;color: white;font-weight: 800;">
											<?=$status?>
										</td>
										<td align="center" style="background: <?=$background_bpk?>;color: white;font-weight: 800;">
											<?=$status_bpk?>
										</td>
										<td align="center">
											<span class="badge badge-<?=$row->class_label?>"><?=$row->status_label?></span>
										</td>
										<td align="center">
											<a href="<?php echo site_url();?>tlhp/eksternal/tindaklanjut/<?=base64_encode($row->id)?>" class="btn bg-gradient-warning btn-xs" title="View Tindak Lanjut Satker" target="_blank"><i class="fa fa-search"></i>
											</td>
										</tr>
										<?php
									}
									?>
								</tbody>
								<tfoot>
									<tr class="tb-header-bg">
										<td colspan="4" align="center"><b>Total</b></td>
										<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
										<td align="right"><?=rupiah($t_nilai_tl)?></td>
										<td colspan="4">&nbsp;</td>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<div id="activator"></div>
	<script type="text/javascript">
		var oTable;
		$(document).ready(function () {
			const Toast = Swal.mixin({
				toast: true,
				position: 'bottom-end',
				showConfirmButton: false,
				timer: 3000
			});

			$('.select2').select2();

			$('#tanggal_awal').datetimepicker({
				format: 'Y-MM-DD'
			});
			$('#tanggal_akhir').datetimepicker({
				format: 'Y-MM-DD'
			});

			$('#tanggal_rekonsiliasi_awal').datetimepicker({
				format: 'Y-MM-DD'
			});
			$('#tanggal_rekonsiliasi_akhir').datetimepicker({
				format: 'Y-MM-DD'
			});

			$('.swalDefaultSuccess').click(function() {
				Toast.fire({
					icon: 'success',
					title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
				})
			});

			oTable = $("#datatable").dataTable({
				"dom": '<"dt-buttons"Bfli>rtp',
				"responsive": false,
				"autoWidth": false,
				"fixedHeader": true,
				"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			// 'print'
			],
		});

			$('#eselon').on('change', function() {
				var esselon_id = $(this).val();
				var html = '<option value="ALL">Pilih Semua</option>';
				$.ajax({
					type: "POST",
					url : "<?php echo site_url('/tlhp/eksternal/get_satker')?>",
					dataType: "json",
					data: {esselon_id: esselon_id},
					success: function(json){
						$.each(json, function(i, value) {
							html +='<option value="'+value.id+'">'+value.nama+'</option>';
						});
						$('#satker').html(html);
					},
				});
			});

			$('body').on('change', '.cb-tanggal-tl', function() {
				if (this.checked) {
					$("#tanggal_tindaklanjut").val("");
					$(".tanggal_tindaklanjut").removeAttr("readonly");
				} else {
					$("#tanggal_tindaklanjut").val("ALL");
					$(".tanggal_tindaklanjut").attr("readonly", "readonly");
				}
			});

			$('body').on('change', '.cb-tanggal-rekon', function() {
				if (this.checked) {
					$("#tanggal_rekonsiliasi").val("");
					$(".tanggal_rekonsiliasi").removeAttr("readonly");
				} else {
					$("#tanggal_rekonsiliasi").val("ALL");
					$(".tanggal_rekonsiliasi").attr("readonly", "readonly");
				}
			});
		});
	</script>
