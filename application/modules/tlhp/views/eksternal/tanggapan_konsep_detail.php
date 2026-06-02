<script src='https://cdnjs.cloudflare.com/ajax/libs/tinymce/5.10.9/tinymce.min.js' referrerpolicy="origin"></script>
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
	.table>tbody>tr.active>td, .table>tbody>tr.active>th, .table>tbody>tr>td.active, .table>tbody>tr>th.active, .table>tfoot>tr.active>td, .table>tfoot>tr.active>th, .table>tfoot>tr>td.active, .table>tfoot>tr>th.active, .table>thead>tr.active>td, .table>thead>tr.active>th, .table>thead>tr>td.active, .table>thead>tr>th.active {
		background-color: #00152c;
		color: white;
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
</style>
<section class="content fs14 ffRoboto">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<button type="button" id="back" class="btn btn-sm btn-default mb-3" style="width: 100%;"><i class="ion-ios-arrow-back mr-1"></i> Kembali</button>
			</div>
			<div class="col-sm-5">
				<div class="card">
					<div class="card-header py-2" style="background: #e7e7e7;">
						<h3 class="card-title fw800 fs14">Konsep Pemeriksaan</h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-bordered table-sm">
									<tr>
										<th width="30%">Nomor ST</th>
										<td width="1%">:</td>
										<td><?=$header->nomor_st?></td>
									</tr>
									<tr>
										<th>Tanggal ST</th>
										<td>:</td>
										<td><?=$header->tanggal_st?></td>
									</tr>
									<tr>
										<th>Judul</th>
										<td>:</td>
										<td><?=$header->judul?></td>
									</tr>
									<tr>
										<th>Instansi Pemeriksa</th>
										<td>:</td>
										<td><?=$header->instansi_pemeriksaan?></td>
									</tr>
									<tr>
										<th>Jenis Pemeriksaan</th>
										<td>:</td>
										<td><?=$header->jenis_pemeriksaan_nama?></td>
									</tr>
									<tr>
										<th>Tahun Anggaran</th>
										<td>:</td>
										<td><?=$header->tahun_anggaran_awal?> s.d. <?=$header->tahun_anggaran_akhir?></td>
									</tr>
									<tr>
										<th>Tahun Audit</th>
										<td>:</td>
										<td><?=$header->tahun_audit?> (<?=tanggal($header->tanggal_audit_awal)?> s.d. <?=tanggal($header->tanggal_audit_akhir)?>)</td>
									</tr>
								</table>
							</div>
							<div class="col-sm-12">
								<div class="card card-primary card-outline card-outline-tabs mb-0">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="dasar-lhp-tab" data-toggle="pill" href="#dasar-lhp" role="tab" aria-controls="dasar-lhp" aria-selected="true">Dasar</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="tujuan-lhp-tab" data-toggle="pill" href="#tujuan-lhp" role="tab" aria-controls="tujuan-lhp" aria-selected="false">Tujuan</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="lingkup-lhp-tab" data-toggle="pill" href="#lingkup-lhp" role="tab" aria-controls="lingkup-lhp" aria-selected="false">Ruang Lingkup</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="tim-pelaksana-tab" data-toggle="pill" href="#tim-pelaksana" role="tab" aria-controls="tim-pelaksana" aria-selected="false">Tim Pelaksana</a>
											</li>
										</ul>
									</div>
									<div class="card-body py-2" style="max-height: 300px;overflow: auto;">
										<div class="tab-content" id="custom-tabs-four-tabContent">
											<div class="tab-pane fade show active" id="dasar-lhp" role="tabpanel" aria-labelledby="dasar-lhp-tab">
												<?php if (trim($header->dasar_pemeriksaan) == '') echo "-"; else { echo $header->dasar_pemeriksaan; } ?>
											</div>
											<div class="tab-pane fade" id="tujuan-lhp" role="tabpanel" aria-labelledby="tujuan-lhp-tab">
												<?php if (trim($header->tujuan_pemeriksaan) == '') echo "-"; else { echo $header->tujuan_pemeriksaan; } ?>
											</div>
											<div class="tab-pane fade" id="lingkup-lhp" role="tabpanel" aria-labelledby="lingkup-lhp-tab">
												<?php if (trim($header->ruang_lingkup) == '') echo "-"; else { echo $header->ruang_lingkup; } ?>
											</div>
											<div class="tab-pane fade" id="tim-pelaksana" role="tabpanel" aria-labelledby="tim-pelaksana-tab">
												<?php
												if ($pelaksana)
												{
													?>
													<?php
												}
												?>
												<table class="table table-bordered table-sm mb-0">
													<thead>
														<tr>
															<th align="center" width="1%">No</th>
															<th>Nama</th>
															<th>Posisi</th>
														</tr>
													</thead>
													<tbody>
														<?php
														$no_pelaksana = 1;
														if ($pelaksana)
														{
															foreach ($pelaksana as $row)
															{
																?>
																<tr>
																	<td align="center"><?=$no_pelaksana++?>.</td>
																	<td><?=$row->nama?></td>
																	<td><?=$row->posisi?></td>
																</tr>
																<?php
															}
														}
														else
														{
															?>
															<tr>
																<td colspan="3" align="center">No data available</td>
															</tr>
															<?php
														}
														?>
													</tbody>
												</table>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>

				<div class="card">
					<div class="card-header py-2" style="background: #e7e7e7;">
						<h3 class="card-title fw800 fs14">Konsep Temuan</h3>
					</div>
					<div class="card-body">
						<div class="row">
							<div class="col-sm-12">
								<table class="table table-bordered table-sm">
									<tr>
										<th width="25%">Nomor</th>
										<td width="1%">:</td>
										<td><?=$temuan->nomor?></td>
									</tr>
									<tr>
										<th>Judul</th>
										<td>:</td>
										<td><?=$temuan->judul?></td>
									</tr>
									<tr>
										<th>Satuan Kerja Yang Terlibat</th>
										<td>:</td>
										<td>
											<?php
											if ($satker)
											{
												echo "<ul style='padding-left: 20px;margin-bottom:0;'>";
												foreach ($satker as $row)
												{
													?>
													<li><?=$row->nama?></li>
													<?php
												}
												echo "</ul>";
											}
											else
											{
												echo "-";
											}
											?>
										</td>
									</tr>
									<tr>
										<th>Batas Waktu</th>
										<td>:</td>
										<td><?=tanggal($temuan->batas_waktu)?></td>
									</tr>
									<tr>
										<th>Nilai Temuan</th>
										<td>:</td>
										<td><?=rupiah($temuan->nilai)?></td>
									</tr>
								</table>
							</div>
							<div class="col-sm-12">
								<div class="card card-primary card-outline card-outline-tabs mb-0">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
											<li class="nav-item">
												<a class="nav-link active" id="kondisi-temuan-tab" data-toggle="pill" href="#kondisi-temuan" role="tab" aria-controls="kondisi-temuan" aria-selected="true">Kondisi</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="kriteria-temuan-tab" data-toggle="pill" href="#kriteria-temuan" role="tab" aria-controls="kriteria-temuan" aria-selected="false">Kriteria</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="sebab-temuan-tab" data-toggle="pill" href="#sebab-temuan" role="tab" aria-controls="sebab-temuan" aria-selected="false">Sebab</a>
											</li>
											<li class="nav-item">
												<a class="nav-link" id="akibat-temuan-tab" data-toggle="pill" href="#akibat-temuan" role="tab" aria-controls="akibat-temuan" aria-selected="false">Akibat</a>
											</li>
										</ul>
									</div>
									<div class="card-body py-2" style="max-height: 300px;overflow: auto;">
										<div class="tab-content" id="custom-tabs-four-tabContent">
											<div class="tab-pane fade show active" id="kondisi-temuan" role="tabpanel" aria-labelledby="kondisi-temuan-tab">
												<?php if (trim($temuan->kondisi) == '') echo "-"; else { echo $temuan->kondisi; } ?>
											</div>
											<div class="tab-pane fade" id="kriteria-temuan" role="tabpanel" aria-labelledby="kriteria-temuan-tab">
												<?php if (trim($temuan->kriteria) == '') echo "-"; else { echo $temuan->kriteria; } ?>
											</div>
											<div class="tab-pane fade" id="sebab-temuan" role="tabpanel" aria-labelledby="sebab-temuan-tab">
												<?php if (trim($temuan->sebab) == '') echo "-"; else { echo $temuan->sebab; } ?>
											</div>
											<div class="tab-pane fade" id="akibat-temuan" role="tabpanel" aria-labelledby="akibat-temuan-tab">
												<?php if (trim($temuan->akibat) == '') echo "-"; else { echo $temuan->akibat; } ?>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="col-sm-7">
				<div class="card">
					<div class="card-header py-2" style="background: #e7e7e7;">
						<h3 class="card-title fw800 fs14"><?=$toolbar_title?>
						<?php
						if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35) {
								// code...
						} else {
							?>
							<button type="button" class="btn btn-xs btn-primary edit-tanggapan" title="Ubah Tanggapan"><i class="fa fa-pencil"></i></button>
							<?php
						}
						?>
					</h3>
					<div class="card-tools">
						<i class="fa fa-calendar"></i> <?=tanggal($detail->tanggal)?>
					</div>
				</div>
				<!-- /.card-header -->
				<div class="card-body">
					<i class="fas fa-bank"></i><b class="fw800"> Satuan Kerja</b>
					<br>
					<?=$detail->eselon?> - <?=$detail->satker?>
					<hr class="hr-dash">
					<i class="ion-ios-person"></i><b class="fw800"> Penanggung Jawab</b>
					<br>
					<?php if (trim($detail->penanggung_jawab) == '') { echo "-"; } else { echo $detail->penanggung_jawab; } ?>
					<hr class="hr-dash">
					<i class="fa fa-money"></i><b class="fw800"> Nilai Tanggapan</b>
					<br>
					Rp <?php echo rupiah2($detail->nilai) ?>
					<hr class="hr-dash">
					<i class="ion-ios-paper"></i><b class="fw800"> Uraian Tanggapan</b>
					<?php if (trim($detail->tanggapan) == '') { echo "-"; } else { echo $detail->tanggapan; } ?>
					<hr class="hr-dash">
					<i class="ion-link"></i><b class="fw800"> Lampiran</b>
					<?php
					if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35) {
							// code...
					} else {
						?>
						<button type="button" class="btn btn-xs btn-success add-lampiran" title="Tambah Lampiran"><i class="fa fa-plus"></i></button>
						<?php
					}
					?>
					<br>
					<?php
					if ($lampiran)
					{
						?>
						<table class="table table-bordered table-sm mt-2">
							<thead>
								<tr>
									<th align="center" width="1%">No</th>
									<th>Judul</th>
									<th>File</th>
									<th>Aksi</th>
								</tr>
							</thead>
							<tbody>
								<?php
								$no_lampiran = 1;
								foreach ($lampiran as $row)
								{
									?>
									<tr>
										<td align="center"><?=$no_lampiran++?>.</td>
										<td><?=$row->keterangan?></td>
										<td><a href="<?= base_url() . 'uploads/lampiran/tlhp/' . $row->file_pendukung ?>" target="_blank" title="<?= $row->file_pendukung ?>"><?=$row->file_pendukung?></a></td>
										<td align="center">
											<button type="button" class="btn btn-xs btn-primary edit-lampiran" id="<?=$row->id?>" title="Edit Lampiran"><i class="fa fa-pencil"></i></button>
											<a onclick="return confirm('Anda yakin mau menghapus lampiran ini?')" href="<?php echo site_url(); ?>tlhp/eksternal/tanggapan_konsep_lampiran_delete/<?= base64_encode($eksternal_konsep_id) ?>/<?= base64_encode($eksternal_konsep_temuan_id) ?>/<?= base64_encode($eksternal_konsep_temuan_tanggapan_id) ?>/<?= base64_encode($row->id) ?>" class="btn btn-xs btn-danger" title="Hapus Lampiran" style="font-size: 12px;"><i class="fa fa-trash"></i></a>
										</td>
									</tr>
									<?php
								}
								?>
							</tbody>
						</table>
						<?php
					}
					else
					{
						echo "<i>Lampiran belum tersedia</i>";
					}
					?>
					<hr class="hr-dash">
					<i class="fa fa-sticky-note-o"></i><b class="fw800"> Telaah / Catatan BPK</b>
					<?php
					if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35) {
							// code...
					} else {
						?>
						<button type="button" class="btn btn-xs btn-success add-catatan-bpk" title="Kelola Catatan"><i class="fa fa-edit"></i></button>
						<?php
					}
					?>
					<br>
					<?php
					if (trim($detail->catatan_bpk) != '') {
						?>
						<div class="alert alert-default alert-dismissible mt-2 mb-0 bg-gray-light">
							<?= $detail->catatan_bpk ?>
						</div>
						<?php
					} else {
						?>
						<div class="alert alert-default alert-dismissible mt-2 mb-0 bg-gray-light">
							<i class="fa fa-info mr-2"></i>Belum ada telaah / catatan BPK
						</div>
						<?php
					}
					?>
					<?php
					if ($this->session->userdata('role_id') == 31 || $this->session->userdata('role_id') == 19 || $this->session->userdata('role_id') == 35) {
							// code...
					} else {
						?>
						<hr class="hr-dash">
						<i class="fa fa-heart-o"></i><b class="fw800"> Pernyataan Satuan Kerja</b>
						<div class="form-group mb-0 mt-2 row">
							<div class="col-sm-4">
								<button type="button" id="<?=$eksternal_konsep_temuan_tanggapan_id?>:1" class="btn <?php if ($detail->pernyataan == 1) { echo 'btn-success'; } else { echo 'btn-default border-0'; } ?> btn-md btn-block pernyataan rounded-pill fs14">Sepakat <i class="ml-1 fa fa-thumbs-o-up" style="font-size: 18px;"></i></button>
							</div>
							<div class="col-sm-4">
								<button type="button" id="<?=$eksternal_konsep_temuan_tanggapan_id?>:2" class="btn <?php if ($detail->pernyataan == 2) { echo 'btn-warning'; } else { echo 'btn-default border-0'; } ?> btn-md btn-block pernyataan rounded-pill fs14">Tidak Sepenuhnya Sepakat <i class="ml-1 fa fa-hand-stop-o" style="font-size: 18px;"></i></button>
							</div>
							<div class="col-sm-4">
								<button type="button" id="<?=$eksternal_konsep_temuan_tanggapan_id?>:3" class="btn <?php if ($detail->pernyataan == 3) { echo 'btn-danger'; } else { echo 'btn-default border-0'; } ?> btn-md btn-block pernyataan rounded-pill fs14">Tidak Sepakat <i class="ml-1 fa fa-thumbs-o-down" style="font-size: 18px;"></i></button>
							</div>
						</div>
						<?php
					}
					?>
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
			"fixedHeader": true,
			"paging":   false,
			"buttons": [
				'colvis',
				'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
				],
		});

		$('.add-lampiran').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/tanggapan_konsep_lampiran_add/<?=base64_encode($eksternal_konsep_id)?>/<?=base64_encode($eksternal_konsep_temuan_id)?>/<?=base64_encode($eksternal_konsep_temuan_tanggapan_id)?>',
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.edit-lampiran').bind('click', function(e) {
			e.preventDefault();
			var id = $(this).attr('id');
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/tanggapan_konsep_lampiran_add/<?=base64_encode($eksternal_konsep_id)?>/<?=base64_encode($eksternal_konsep_temuan_id)?>/<?=base64_encode($eksternal_konsep_temuan_tanggapan_id)?>/'+btoa(id),
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.add-catatan-bpk').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/eksternal/tanggapan_konsep_catatan_add/<?=base64_encode($eksternal_konsep_id)?>/<?=base64_encode($eksternal_konsep_temuan_id)?>/<?=base64_encode($eksternal_konsep_temuan_tanggapan_id)?>',
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('.pernyataan').bind('click', function(e) {
			var id 		   = $(this).attr('id').split(':')[0];
			var pernyataan = $(this).attr('id').split(':')[1];
			if (setuju == 1) {
				var setuju = confirm('Apakah anda yakin sepakat dengan pernyataan ini?');
			} else if (setuju == 2) {
				var setuju = confirm('Apakah anda yakin tidak sepenuhnya sepakat dengan pernyataan ini?');
			} else {
				var setuju = confirm('Apakah anda yakin tidak sepakat dengan pernyataan ini?');
			}
			if(setuju==true)
			{
				$.ajax({
					url: '<?php echo site_url(); ?>tlhp/eksternal/tanggapan_konsep_pernyataan',
					type: 'POST',
					dataType: 'json',
					data: {
						id: id,
						pernyataan: pernyataan,
					},
					success: function(dt) {
						Toast.fire({
							icon: dt.status,
							title: dt.msg
						});
						setTimeout(function() {
							location.reload();
						}, 1000);
					}
				});
			}
			e.preventDefault();
		});

		$('.edit-tanggapan').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?=site_url()?>tlhp/eksternal/tanggapan_konsep_add/<?=base64_encode($eksternal_konsep_id)?>/<?=base64_encode($eksternal_konsep_temuan_id)?>/<?=base64_encode($eksternal_konsep_temuan_tanggapan_id)?>',
				dataType: 'html',
				beforeSend: function() {
					$.blockUI({
						css: {
							border: 'none',
							backgroundColor: '#000',
							'-webkit-border-radius': '10px',
							'-moz-border-radius': '10px',
							opacity: .5,
							color: '#fff'
						}
					});
				},
				success: function(data) {
					setTimeout(function() {
						$.unblockUI();
						$('#activator').html(data);
					}, 500);
				}
			});
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.href = "<?php echo site_url();?>tlhp/eksternal/tanggapan_konsep/<?=base64_encode($eksternal_konsep_id)?>/<?=base64_encode($eksternal_konsep_temuan_id)?>";
		});
	});
</script>
