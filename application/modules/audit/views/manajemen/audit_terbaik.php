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
	.dropdown-menu-style {
		font-size: 14px;
		border-bottom: 1px dashed #c1c1c1;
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

	.alert-danger {
		color: white;
		-webkit-animation: danger 1000ms infinite;
		-moz-animation: danger 1000ms infinite;
		-o-animation: danger 1000ms infinite;
		animation: danger 1000ms infinite;
	}

	@-webkit-keyframes danger {
		0% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; -webkit-box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; -webkit-box-shadow: 0 0 3px #f86d7a; }
	}

	@-moz-keyframes danger {
		0% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; -moz-box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; -moz-box-shadow: 0 0 3px #f86d7a; }
	}

	@-o-keyframes danger {
		0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
	}

	@keyframes danger {
		0% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
		50% { background-color: #dc3545; box-shadow: 0 0 20px #dc3545; }
		100% { background-color: #f86d7a; box-shadow: 0 0 3px #f86d7a; }
	}
</style>
<section class="content ffRoboto fs14">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-hover table-sm fs14">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Tugas</td>
									<td>Pelaksana Penugasan</td>
									<td>Surat Tugas</td>
									<td>Tim Penilai</td>
									<td align="center">Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($result as $row)
								{
									$this->db->select("a.*, b.nama as provinsi_nama, c.nama as kota_nama, d.nama as negara_nama");
									$this->db->from("z_audit_internal_lokasi a");
									$this->db->join("z_parameter_satker_provinsi b","a.provinsi_id = b.id","LEFT");
									$this->db->join("z_parameter_satker_kabkota c","a.kabkota_id = c.id","LEFT");
									$this->db->join("z_parameter_satker_negara d","a.negara_id = d.id","LEFT");
									$this->db->where("a.internal_id",$row->id);
									$this->db->where("a.deleted",0);
									$lokasi = $this->db->get()->result();

									$tampil = false;
									if ($this->auth->role_id() == 1 || $this->auth->role_id() == 36) {
										$tampil = true;
									} else {
										if (trim($row->nomor_st) == '315/IJ.2/KP.01.06/11/2024') {
											if ($this->auth->user_id() == 231 || $this->auth->user_id() == 208 || $this->auth->user_id() == 202 || $this->auth->user_id() == 205) {
												$tampil = true;
											}
										} else if (trim($row->nomor_st) == '39/IJ.3/KP.01.06/02/2025') {
											if ($this->auth->user_id() == 231 || $this->auth->user_id() == 182 || $this->auth->user_id() == 202 || $this->auth->user_id() == 190) {
												$tampil = true;
											}
										} else if (trim($row->nomor_st) == '293/IJ.3/KP.01.06/10/2024') {
											if ($this->auth->user_id() == 231 || $this->auth->user_id() == 182 || $this->auth->user_id() == 205 || $this->auth->user_id() == 203) {
												$tampil = true;
											}
										} else if (trim($row->nomor_st) == '30/IJ.4/KP.01.06/02/2025') {
											if ($this->auth->user_id() == 231 || $this->auth->user_id() == 182 || $this->auth->user_id() == 190 || $this->auth->user_id() == 203) {
												$tampil = true;
											}
										} else if (trim($row->nomor_st) == '32/IJ.4/KP.01.06/02/2025') {
											if ($this->auth->user_id() == 231 || $this->auth->user_id() == 208 || $this->auth->user_id() == 190 || $this->auth->user_id() == 203) {
												$tampil = true;
											}
										} else if (trim($row->nomor_st) == '34/IJ.5/KP.01.06/02/2025') {
											if ($this->auth->user_id() == 231 || $this->auth->user_id() == 208 || $this->auth->user_id() == 202 || $this->auth->user_id() == 205) {
												$tampil = true;
											}
										}
									}

									// 231 Doddy Setiadi
									// 182 Dyah Permana Erawaty
									// 202 Sinta Damayanti
									// 208 Rizki Mardhatillah
									// 190 Jhony Mangiring
									// 203 Sonya Fransiskus	
									// 205 Tri Janu Astuti	

									if (trim($row->nomor_st) == '315/IJ.2/KP.01.06/11/2024') {
										$tim_penilai = 'Ketua Tim: Doddy Setiadi<br>Anggota:<br>1. Rizki Mardhatillah<br>2. Sinta Damayanti<br>3. Tri Janu Astuti';
									} else if (trim($row->nomor_st) == '39/IJ.3/KP.01.06/02/2025') {
										$tim_penilai = 'Ketua Tim: Doddy Setiadi<br>Anggota:<br>1. Dyah Permana Erawaty<br>2. Sinta Damayanti<br>3. Jhony Mangiring';
									} else if (trim($row->nomor_st) == '293/IJ.3/KP.01.06/10/2024') {
										$tim_penilai = 'Ketua Tim: Doddy Setiadi<br>Anggota:<br>1. Dyah Permana Erawaty<br>2. Tri Janu Astuti<br>3. Sonya Fransiskus';
									} else if (trim($row->nomor_st) == '30/IJ.4/KP.01.06/02/2025') {
										$tim_penilai = 'Ketua Tim: Doddy Setiadi<br>Anggota:<br>1. Dyah Permana Erawaty<br>2. Jhony Mangiring<br>3. Sonya Fransiskus';
									} else if (trim($row->nomor_st) == '32/IJ.4/KP.01.06/02/2025') {
										$tim_penilai = 'Ketua Tim: Doddy Setiadi<br>Anggota:<br>1. Rizki Mardhatillah<br>2. Jhony Mangiring<br>3. Sonya Fransiskus';
									} else if (trim($row->nomor_st) == '34/IJ.5/KP.01.06/02/2025') {
										$tim_penilai = 'Ketua Tim: Doddy Setiadi<br>Anggota:<br>1. Rizki Mardhatillah<br>2. Sinta Damayanti<br>3. Tri Janu Astuti';
									} else {
										$tim_penilai = '-';
									}

									if ($tampil) {
										?>
										<tr>
											<td align="center"><?=$no++?>.</td>
											<td width="35%">
												<b>ST :</b> <?=$row->tugas?>
											</td>
											<td width="25%">
												<span class="badge badge-secondary" style="font-weight: 500;font-size: small;background: <?=$bg_tipe?>"><i class="fas fa-tags"></i> <?=$row->tipe_pengawasan?></span>
												<br>
												<i class="ion-clipboard"></i> <?=$row->sub_tipe_pengawasan?>
												<br>
												<i class="ion-radio-waves fcgreen"></i> <?=$row->pelaksana?>
												<br>
												<i class="ion-android-calendar"></i> <?=tanggal2($row->start_date)?> s/d <?=tanggal2($row->end_date)?>
												<br>
												<i class="ion-social-usd fcgreen"></i> <?php if ($row->jenis_anggaran == 1) { echo "Anggaran Itjen"; } else if ($row->jenis_anggaran == 2) { echo "Anggaran Non Itjen"; } else { echo "Tanpa Anggaran"; } ?>
												<?php
												if ($lokasi)
												{
													foreach ($lokasi as $row_lokasi)
													{
														if ($row->jenis_perjadin == 1)
														{
															?>
															<br>
															<i class="ion-android-pin fcorange"></i> <?=$row_lokasi->negara_nama?>
															<?php
														}
														else
														{
															?>
															<br>
															<i class="ion-android-pin fcorange"></i> <?=$row_lokasi->provinsi_nama?><?php if ($row_lokasi->kota_nama != '') { echo ", ".$row_lokasi->kota_nama; } ?>
															<?php
														}
													}
												}
												else
												{
													if ($row->provinsi != '')
													{
														?>
														<br>
														<i class="ion-android-pin fcorange"></i> <?=$row->provinsi.', '.$row->lokasi?>
														<?php
													}
												}
												?>
											</td>
											<td align="center" width="20%">
												<b style="color:green;cursor:pointer;"><?=$row->nomor_st?></b>
												<br><a class="btn bg-gradient-warning btn-xs action-st" id="<?=$row->id?>" title="View Surat Tugas"><i class="fa fa-search"></i></a>
											</td>
											<td width="15%"><?=$tim_penilai?></td>
											<td align="center">
												<div class="btn-group">
													<button type="button" class="btn btn-default btn-sm">Action</button>
													<button type="button" class="btn btn-default dropdown-toggle dropdown-icon btn-sm" data-toggle="dropdown">
														<span class="sr-only">Toggle Dropdown</span>
														<div class="dropdown-menu" role="menu">
															<a class="dropdown-item dropdown-menu-style action-detail" id="<?=$row->id?>" title="Detail Pelaksanaan Pengawasan"><i class="fa fa-info-circle fcgrey"></i> Detail Pelaksanaan Pengawasan</a>
														</div>
													</button>
												</div>
											</td>
										</tr>
										<?php
									}
								}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<div id="activator"></div>
<script type="text/javascript">
	$(document).ready(function () {
		$('.select2').select2();

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
				'colvis',
			// 'copyHtml5',
				'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
				],
		});

		$('.action-st').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/surat_tugas_modal/'+btoa(id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({ css: {
						border: 'none',
						backgroundColor: '#000',
						'-webkit-border-radius': '10px',
						'-moz-border-radius': '10px',
						opacity: .5,
						color: '#fff'
					} });
				},
				success: function (data) {
					setTimeout(function(){
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		
		$('.action-detail').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			window.open("<?php echo site_url();?>audit/manajemen/pelaksanaan_detail/"+btoa(id), "_blank").focus();
		});
	});
</script>
