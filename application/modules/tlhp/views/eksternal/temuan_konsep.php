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

	.table>tbody>tr.active>td,
	.table>tbody>tr.active>th,
	.table>tbody>tr>td.active,
	.table>tbody>tr>th.active,
	.table>tfoot>tr.active>td,
	.table>tfoot>tr.active>th,
	.table>tfoot>tr>td.active,
	.table>tfoot>tr>th.active,
	.table>thead>tr.active>td,
	.table>thead>tr.active>th,
	.table>thead>tr>td.active,
	.table>thead>tr>th.active {
		background-color: #6a6a6a;
		color: white;
	}
</style>
<?php
if ($this->session->userdata('role_id') == 1) {
?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Temuan Eksternal"><i class="fa fa-plus"></i></button>
		<button type="button" class="btn btn-block bg-gradient-navy action-ubah" title="Ubah Temuan Eksternal"><i class="fa fa-pencil"></i></button>
		<button type="button" class="btn btn-block bg-gradient-red action-hapus" title="Hapus Temuan Eksternal"><i class="fa fa-trash"></i></button>
		<!-- <button type="button" class="btn btn-block bg-gradient-navy action-detail" title="Detail Temuan Eksternal"><i class="fa fa-info-circle"></i></button> -->
	</div>
<?php
}
?>
<?php
$list_status = array(
	'ALL' => 'Pilih Semua',
	'4' => 'Sesuai',
	'2' => 'Belum Sesuai',
	'0' => 'Belum Ditindaklanjuti',
	'3' => 'Tidak Dapat Ditindaklanjuti',
);
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-8">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail Konsep LHP Eksternal</h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-striped table-bordered table-sm fs14 ffRoboto">
									<tr>
										<th width="15%">Nomor Surat Tugas Pemeriksaan</th>
										<td width="1%">:</td>
										<td><?= $detail->nomor_st ?></td>
									</tr>
									<tr>
										<th width="15%">Tanggal ST</th>
										<td width="1%">:</td>
										<td><?= tanggal($detail->tanggal_st) ?></td>
									</tr>
									<tr>
										<th width="15%">Tahun</th>
										<td width="1%">:</td>
										<td><?= $detail->tahun_audit ?></td>
									</tr>
									<tr>
										<th width="15%">Judul</th>
										<td width="1%">:</td>
										<td><?= $detail->judul ?></td>
									</tr>
								</table>
							</div>
						</div>
					</div>
				</div>
			</div>

			<div class="col-4">
				<div class="card card-widget collapsed-card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?= $toolbar_title ?></h3>
						<div class="card-tools">
							<button type="button" class="btn btn-tool" data-card-widget="collapse"><i class="fas fa-plus"></i>
							</button>
							<button type="button" class="btn btn-tool" data-card-widget="remove"><i class="fas fa-times"></i>
							</button>
						</div>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-12">
								<div class="form-group">
									<label>Eselon I</label>
									<?= form_dropdown('eselon', $list_eselon, set_value('eselon', isset($default['eselon']) ? $default['eselon'] : $eselon), '', "id='eselon' class='form-control select2' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-12">
								<label>&nbsp;</label>
								<button class="btn btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
							</div>
						</div>
						<?php echo form_close() ?>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?= $toolbar_title ?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14 ffRoboto">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">ID</td>
									<td>No Konsep Temuan</td>
									<td>Judul Temuan</td>
									<td>Nilai Temuan</td>
									<td>Satuan Kerja</td>
									<td>Jumlah Tanggapan</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$t_nilai_temuan = 0;
								$t_jumlah_tanggapan = 0;
								foreach ($result as $row) {

									$this->db->select("*", false);
									$this->db->from("z_audit_eksternal_konsep_lampiran");
									$this->db->where("deleted", 0);
									$this->db->where("kode", $row->id);
									$this->db->where("kategori", "KONSEP TEMUAN");
									$lampiran = $this->db->get()->result();

									$this->db->select('sum(nilai) as nilai_tanggapan');
									$this->db->from('z_audit_eksternal_konsep_temuan_tanggapan');
									$this->db->where('eksternal_konsep_temuan_id', $row->id);
									$result_temuan_summary = $this->db->get()->row();

									$this->db->select("a.*", false);
									$this->db->from("z_audit_eksternal_konsep_temuan a");
									$this->db->join("z_audit_eksternal_konsep_temuan_satker b", "a.id = b.eksternal_konsep_temuan_id", "LEFT");
									$this->db->where("a.eksternal_konsep_id", $row->id);
									$this->db->order_by("a.nomor", "ASC");
									$this->db->group_by("a.id");
									$result_temuan = $this->db->get()->result();

									$this->db->select("*", false);
									$this->db->from("z_audit_eksternal_konsep_temuan");
									$this->db->where("id", $row->id);
									$detail_temuan = $this->db->get()->row();

									$this->db->select("a.*, b.kode as satker, b.nama as satker_nama", false);
									$this->db->from("z_audit_eksternal_konsep_temuan_satker a");
									$this->db->join("z_manajemen_auditee b", "a.satker_id = b.id AND b.deleted = 0", "LEFT");
									$this->db->where("a.eksternal_konsep_temuan_id", $row->id);
									if ($this->session->userdata('role_id') != 1) {
										if ($this->session->userdata('role_id') != 31) {
											if ($this->session->userdata('role_id') != 19) {
												if ($this->session->userdata('role_id') != 35) {
													if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
														$this->db->where("b.esselon_id = '$eselon'");
													} else {
														if ($eselon != 'ALL') {
															$this->db->where("b.esselon_id = '$eselon'");
														} else {
															$this->db->where("b.esselon_id IN ($impeselon)");
														}
													}
												}
											}
										}
									}
									$this->db->where("a.deleted", 0);
									$this->db->order_by("b.kode");
									$satker = $this->db->get()->result();

									$this->db->select("COUNT(a.id) as jumlah_tanggapan", false);
									$this->db->from("z_audit_eksternal_konsep_temuan_tanggapan a");
									$this->db->join("z_manajemen_auditee b", "a.satker_id = b.id AND b.deleted = 0", "LEFT");
									if ($this->session->userdata('role_id') != 1) {
										if ($this->session->userdata('role_id') != 31) {
											if ($this->session->userdata('role_id') != 19) {
												if ($this->session->userdata('role_id') != 35) {
													if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12) {
														$this->db->where("b.esselon_id = '$eselon'");
													} else {
														if ($eselon != 'ALL') {
															$this->db->where("b.esselon_id = '$eselon'");
														} else {
															$this->db->where("b.esselon_id IN ($impeselon)");
														}
													}
												}
											}
										}
									}
									$this->db->where("a.eksternal_konsep_id", $detail->id);
									$this->db->where("a.eksternal_konsep_temuan_id", $row->id);
									$this->db->where("a.deleted", 0);
									$tanggapan = $this->db->get()->row();

									$t_nilai_temuan += $row->nilai * 1;
									$t_jumlah_tanggapan += $tanggapan->jumlah_tanggapan;
									?>
									<tr data-toggle="collapse" data-target="#tr-temuan-<?= $row->id ?>" aria-expanded="false" aria-controls="tr-temuan-<?= $row->id ?>" class="accordion-toggle cpointer">
										<td align="center"><?= $row->id ?></td>
										<td align="center"><?= $row->nomor ?></td>
										<td width="40%"><?= $row->judul ?></td>
										<td align="right"><?= rupiah($row->nilai) ?></td>
										<td width="35%">
											<?php
											if ($satker) {
											?>
												<table class="table table-bordered table-sm">
													<?php
													foreach ($satker as $row_satker) {
														$this->db->select("COUNT(id) as jumlah_tanggapan", false);
														$this->db->from("z_audit_eksternal_konsep_temuan_tanggapan");
														$this->db->where("eksternal_konsep_id", $detail->id);
														$this->db->where("eksternal_konsep_temuan_id", $row->id);
														$this->db->where("satker_id", $row_satker->satker_id);
														$this->db->where("deleted", 0);
														$tanggapan_satker = $this->db->get()->row();
													?>
														<tr>
															<td><i class="fa fa-building"></i> <span style="font-style: italic;"><?= $row_satker->satker_nama ?></span></td>
															<td width="10%">
																<b><?= rupiah($tanggapan_satker->jumlah_tanggapan) ?></b>
																<a class="btn bg-gradient-warning btn-xs action-detail-tanggapan-satker-<?= $row_satker->id ?>" title="View Tanggapan <?= $row_satker->satker_nama ?>"><i class="fa fa-search"></i></a>
															</td>
														</tr>
														<script type="text/javascript">
															$(document).ready(function() {
																$('.action-detail-tanggapan-satker-<?= $row_satker->id ?>').bind('click', function(e) {
																	e.preventDefault();
																	window.location.href = "<?php echo site_url(); ?>tlhp/eksternal/tanggapan_konsep/<?= base64_encode($detail->id) ?>/<?= base64_encode($row->id) ?>/<?= base64_encode($row_satker->satker_id) ?>";
																});
															});
														</script>
													<?php
													}
													?>
												</table>
											<?php
											} else {
												echo "-";
											}
											?>
										</td>
										<td align="center">
											<b><?= rupiah($tanggapan->jumlah_tanggapan) ?></b>
											<br><a class="btn bg-gradient-warning btn-xs action-detail-tanggapan-<?= $row->id ?>" title="View Rekomendasi"><i class="fa fa-search"></i></a>
										</td>
									</tr>
									<tr>
										<td class="hiddenRow" colspan="9" style="padding: 0;">
											<div class="accordian-body collapse" id="tr-temuan-<?= $row->id ?>" data-parent="#datatable">
												<table class="table table-bordered table-sm mb-0">
													<tr>
														<td>
															<?php if ($row_temuan->kode_kelompok != 0) { ?>
																<b>Kelompok Temuan :</b>
																<br>
																<span class="badge badge-default fs14 mb-1" style="background:#e8e8e8;"><?= $row_temuan->kode_kelompok ?> - <?= $row_temuan->kelompok_nama ?></span>
															<?php } ?>
															<?php if ($row_temuan->kode_kelompok_sub != 0) { ?>
																<br>
																<span class="badge badge-default fs14 mb-1" style="background:#e8e8e8;"><?= $row_temuan->kode_kelompok_sub ?> - <?= $row_temuan->kelompok_sub_nama ?></span>
															<?php } ?>
															<?php if ($row_temuan->kode_kelompok_sub_jenis != 0) { ?>
																<br>
																<span class="badge badge-default fs14" style="background:#e8e8e8;"><?= $row_temuan->kode_kelompok_sub_jenis ?> - <?= $row_temuan->kelompok_jenis_nama ?></span>
																<br>
															<?php } ?>
															<!-- <b>Kondisi :</b> -->
														</td>
													</tr>
												</table>
												<table class="table table-bordered table-sm fs14 ffRoboto mb-0">
													<tr style="background:#f2f2f2;">
														<td colspan="2"><i class="fa fa-angle-double-right"></i> Kondisi</td>
													</tr>
													<?php
													if ($detail_temuan->kondisi) {
													?>
														<tr>
															<td><?= $detail_temuan->kondisi ?></td>
														</tr>
													<?php
													} else {
													?>
														<tr>
															<td colspan="2" align="center">
																<i class="fa fa-info-circle"></i> Kondisi belum tersedia
															</td>
														</tr>
													<?php
													}
													?>
													<tr style="background:#f2f2f2;">
														<td colspan="2"><i class="fa fa-angle-double-right"></i> Kriteria</td>
													</tr>
													<?php
													if ($detail_temuan->kriteria) {
													?>
														<tr>
															<td><?= $detail_temuan->kriteria ?></td>
														</tr>
													<?php
													} else {
													?>
														<tr>
															<td colspan="2" align="center">
																<i class="fa fa-info-circle"></i> Kriteria belum tersedia
															</td>
														</tr>
													<?php
													}
													?>
													<tr style="background:#f2f2f2;">
														<td colspan="2"><i class="fa fa-angle-double-right"></i> Sebab</td>
													</tr>
													<?php
													if ($detail_temuan->sebab) {
													?>
														<tr>
															<td><?= $detail_temuan->sebab ?></td>
														</tr>
													<?php
													} else {
													?>
														<tr>
															<td colspan="2" align="center">
																<i class="fa fa-info-circle"></i> Sebab belum tersedia
															</td>
														</tr>
													<?php
													}
													?>
													<tr style="background:#f2f2f2;">
														<td colspan="2"><i class="fa fa-angle-double-right"></i> Akibat</td>
													</tr>
													<?php
													if ($detail_temuan->akibat) {
													?>
														<tr>
															<td><?= $detail_temuan->akibat ?></td>
														</tr>
													<?php
													} else {
													?>
														<tr>
															<td colspan="2" align="center">
																<i class="fa fa-info-circle"></i> Akibat belum tersedia
															</td>
														</tr>
													<?php
													}
													?>
													<tr style="background:#f2f2f2;">
														<td colspan="2"><i class="fa fa-angle-double-right"></i> Nilai Tanggapan</td>
													</tr>
													<tr>
														<td><?= rupiah2($result_temuan_summary->nilai_tanggapan) ?></td>
													</tr>
													<tr style="background:#f2f2f2;">
														<td colspan="2"><i class="fa fa-angle-double-right"></i> Dokumen Pendukung</td>
													</tr>
													<?php
													foreach ($lampiran as $row_lampiran) {
													?>
														<tr>
															<td>
																<a class="fs14" href="<?= base_url() . 'uploads/lampiran/tlhp/' . $row_lampiran->file_pendukung ?>" target="_blank" style="overflow-wrap: anywhere;">
																	<?= $row_lampiran->file_pendukung ?>
																</a>
															</td>
														</tr>
													<?php
													}
													?>
												</table>
											</div>
										</td>
										<td class="d-none"></td>
										<td class="d-none"></td>
										<td class="d-none"></td>
										<td class="d-none"></td>
										<td class="d-none"></td>
										<td class="d-none"></td>
										<td class="d-none"></td>
										<td class="d-none"></td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function() {
											$('.action-detail-tanggapan-<?= $row->id ?>').bind('click', function(e) {
												e.preventDefault();
												window.location.href = "<?php echo site_url(); ?>tlhp/eksternal/tanggapan_konsep/<?= base64_encode($detail->id) ?>/<?= base64_encode($row->id) ?>";
											});
										});
									</script>
								<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr class="tb-header-bg">
									<td colspan="3" align="center">Total Nilai Temuan</td>
									<td align="right"><?= rupiah($t_nilai_temuan) ?></td>
									<td>&nbsp;</td>
									<td align="center"><?= rupiah($t_jumlah_tanggapan) ?></td>
								</tr>
							</tfoot>
						</table>
					</div>
				</div>
			</div>
			<div class="col-12">
				<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	var oTable;
	$(document).ready(function() {
		const Toast = Swal.mixin({
			toast: true,
			position: 'bottom-end',
			showConfirmButton: false,
			timer: 3000
		});

		$('.select2').select2();

		$('.swalDefaultSuccess').click(function() {
			Toast.fire({
				icon: 'success',
				title: 'Lorem ipsum dolor sit amet, consetetur sadipscing elitr.'
			})
		});

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": false,
			"paging": false,
			"aaSorting": [],
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
				// 'pdfHtml5',
				'print'
			],
		});

		$("#datatable tbody").delegate("tr", "click", function() {
			if ($(this).hasClass('active')) {
				$(this).removeClass('active');
			} else {
				oTable.$('tr.active').removeClass('active');
				$(this).addClass('active');
			}
		});

		function fnGetSelected(oTableconfirmLocal) {
			return oTableconfirmLocal.$('tr.active');
		}

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.href = "<?php echo site_url(); ?>tlhp/eksternal/temuan_konsep_add/<?= base64_encode($detail->id) ?>";
		});

		$('.action-ubah').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected(oTable);
			if (anSelected.length !== 0) {
				var data = oTable.fnGetData(anSelected[0]);
				document.location.href = "<?= site_url() ?>tlhp/eksternal/temuan_konsep_add/<?= base64_encode($detail->id) ?>/" + btoa(data[0]);
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		// $('.action-detail').bind('click', function(e) {
		// 	e.preventDefault();
		// 	var anSelected = fnGetSelected( oTable );
		// 	if ( anSelected.length !== 0 ) {
		// 		var data = oTable.fnGetData(anSelected[0]);
		// 		$.ajax({
		// 			url: '<?php echo site_url(); ?>tlhp/eksternal/temuan_konsep_detail/<?= base64_encode($detail->id) ?>/'+ btoa(data[0]),
		// 			dataType: 'html',
		// 			beforeSend: function() {
		// 				$.blockUI({ css: {
		// 					border: 'none',
		// 					backgroundColor: '#000',
		// 					'-webkit-border-radius': '10px',
		// 					'-moz-border-radius': '10px',
		// 					opacity: .5,
		// 					color: '#fff'
		// 				} });
		// 			},
		// 			success: function (data) {
		// 				setTimeout(function(){
		// 					$.unblockUI();
		// 					$('#activator').html(data);
		// 				}, 500);
		// 			}
		// 		});
		// 	} else {
		// 		alert("Pilih Baris Terlebih Dahulu");
		// 	}
		// });

		$('.action-hapus').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected(oTable);
			if (anSelected.length !== 0) {
				var data = oTable.fnGetData(anSelected[0]);
				var setuju = confirm('Apakah anda yakin akan menghapus temuan ini?');
				if (setuju == true) {
					document.location.href = "<?= site_url() ?>tlhp/eksternal/temuan_konsep_delete/<?= base64_encode($detail->id) ?>/" + btoa(data[0]);
				}
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.href = "<?php echo site_url(); ?>tlhp/eksternal/lhp_konsep";
		});
	});
</script>