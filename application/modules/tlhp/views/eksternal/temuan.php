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
</style>
<?php
if ($this->session->userdata('role_id') == 1)
{
	?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Temuan Eksternal" ><i class="fa fa-plus"></i></button>
		<button type="button" class="btn btn-block bg-gradient-navy action-ubah" title="Ubah Temuan Eksternal"><i class="fa fa-pencil"></i></button>
		<button type="button" class="btn btn-block bg-gradient-navy action-hapus" title="Hapus Temuan Eksternal"><i class="fa fa-trash"></i></button>
		<button type="button" class="btn btn-block bg-gradient-navy action-detail" title="Detail Temuan Eksternal"><i class="fa fa-info-circle"></i></button>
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
						<h3 class="card-title"><i class="fa fa-bookmark"></i> Detail LHP Eksternal</h3>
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
										<th width="15%">Nomor</th>
										<td width="1%">:</td>
										<td><?=$detail->nomor?></td>
									</tr>
									<tr>
										<th width="15%">Tahun</th>
										<td width="1%">:</td>
										<td><?=$detail->tahun_audit?></td>
									</tr>
									<tr>
										<th width="15%">Tanggal LHP</th>
										<td width="1%">:</td>
										<td><?=tanggal($detail->tanggal_lhp)?></td>
									</tr>
									<tr>
										<th width="15%">Judul</th>
										<td width="1%">:</td>
										<td><?=$detail->judul?></td>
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
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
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
									<?=form_dropdown('eselon',$list_eselon,set_value('eselon',isset($default['eselon']) ? $default['eselon'] : $eselon),'', "id='eselon' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<div class="form-group">
									<label>Status Temuan</label>
									<?=form_dropdown('status',$list_status,set_value('status',isset($default['status']) ? $default['status'] : $status),'', "id='status' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-12">
								<label>&nbsp;</label>
								<button class="btn btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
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
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-sm fs14 ffRoboto">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">ID</td>
									<td>No Temuan LHP</td>
									<td align="center" class="tvalign" colspan="3">Kode</td>
									<td>Kategori</td>
									<td>Judul Temuan</td>
									<td>Nilai Temuan</td>
									<td>Satuan Kerja Eselon I</td>
									<td>Status Temuan</td>
									<td>Jumlah Rekomendasi</td>
									<td>Nilai Rekomendasi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$t_nilai_temuan = 0;
								$t_nilai_rekomendasi = 0;
								$t_jumlah_rekomendasi = 0;
								foreach ($result as $row)
								{
									$this->db->select("a.*, g.kode as satker", false);
									$this->db->from("z_audit_eksternal_satker a");
									$this->db->join("z_audit_eksternal_temuan f", "a.temuan_id = f.id AND f.deleted = 0", "LEFT");
									$this->db->join("z_audit_eksternal_rekomendasi c", "f.id = c.eksternal_temuan_id AND c.deleted = 0", "LEFT");
									$this->db->join("z_audit_eksternal_satker_rekomendasi d", "f.id = d.eksternal_temuan_id AND c.id = d.rekomendasi_id AND d.deleted = 0", "LEFT");
									$this->db->join("z_manajemen_auditee e", "d.satker_id = e.id AND e.deleted = 0", "LEFT");
									$this->db->join("z_manajemen_auditee g", "e.esselon_id = g.id AND g.deleted = 0", "LEFT");
									$this->db->where("a.temuan_id", $row->id);
									if ($this->session->userdata('role_id') != 1)
									{
										if ($this->session->userdata('role_id') != 31)
										{
											if ($this->session->userdata('role_id') != 19)
											{
												if ($this->session->userdata('role_id') != 35)
												{
													if ($this->session->userdata('role_id') != 22) {
														if ($this->session->userdata('role_id') != 25) {
															if ($this->session->userdata('role_id') == 11 || $this->session->userdata('role_id') == 12)
															{
																$this->db->where("e.esselon_id = '$eselon'");
															}
															else
															{
																if ($eselon != 'ALL')
																{
																	$this->db->where("e.esselon_id = '$eselon'");
																}
																else
																{
																	$this->db->where("e.esselon_id IN ($impeselon)");
																}
															}
														}
													}
												}
											}
										}
									}
									$this->db->where("a.deleted", 0);
									$this->db->order_by("g.kode");
									$this->db->group_by("g.id");
									$satker = $this->db->get()->result();

									$this->db->select("COUNT(id) as jumlah_rekomendasi", false);
									$this->db->from("z_audit_eksternal_rekomendasi");
									$this->db->where("eksternal_id", $detail->id);
									$this->db->where("eksternal_temuan_id", $row->id);
									$this->db->where("deleted", 0);
									$rekomendasi = $this->db->get()->row();

									$this->db->select("COUNT(id) as jumlah_rekomendasi", false);
									$this->db->from("z_audit_eksternal_rekomendasi");
									$this->db->where("eksternal_id", $detail->id);
									$this->db->where("eksternal_temuan_id", $row->id);
									$this->db->where("deleted", 0);
									$this->db->where("status", 4);
									$rekomendasi_done = $this->db->get()->row();

									$t_nilai_temuan += $row->nilai * 1;
									$persentase = ($rekomendasi_done->jumlah_rekomendasi / $rekomendasi->jumlah_rekomendasi) * 100;

									$this->db->select("SUM(nilai) as nilai_rekomendasi", false);
									$this->db->from("z_audit_eksternal_rekomendasi");
									$this->db->where("eksternal_id", $detail->id);
									$this->db->where("eksternal_temuan_id", $row->id);
									$this->db->where("deleted", 0);
									$rekomendasi_nilai = $this->db->get()->row();
									$t_nilai_rekomendasi += $rekomendasi_nilai->nilai_rekomendasi * 1;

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

									$t_jumlah_rekomendasi += $rekomendasi->jumlah_rekomendasi;
									?>
									<tr>
										<td align="center"><?=$row->id?></td>
										<td align="center"><?=$row->nomor?></td>
										<td align="center" width="1%" title="<?=$row->kelompok_nama?>">
											<?php if ($row->kode_kelompok != 0) { echo $row->kode_kelompok; } else { echo "-"; } ?>
										</td>
										<td align="center" width="1%" title="<?=$row->kelompok_sub_nama?>">
											<?php if ($row->kode_kelompok_sub != 0) { echo $row->kode_kelompok_sub; } else { echo "-"; } ?>
										</td>
										<td align="center" width="1%" title="<?=$row->kelompok_jenis_nama?>">
											<?php if ($row->kode_kelompok_sub_jenis != 0) { echo $row->kode_kelompok_sub_jenis; } else { echo "-"; } ?>
										</td>
										<td align="center">
											<?= !empty($row->tipe) ? $row->tipe : '-' ?>
										</td>
										<td width="50%">
											<?=$row->judul?>
											<?php
											if ($this->session->userdata('role_id') == 1)
											{
												?>
												<br>
												<br>
												<b>Progres :</b>
												<div class="progress" style="background: #d8d8d8;">
													<div class="progress-bar progress-bar-success progress-bar-striped active" role="progressbar" aria-valuenow="<?=round($persentase)?>" aria-valuemin="0" aria-valuemax="100" style="width:<?=round($persentase)?>%">
														<b><?=round($persentase)?>%</b>
													</div>
												</div>
												<?php
											}
											?>
										</td>
										<td align="right"><?=rupiah($row->nilai)?></td>
										<td width="15%">
											<?php
											if ($satker)
											{
												foreach ($satker as $row_satker)
												{
													?>
													<i class="fa fa-building"></i> <span style="font-style: italic;"><?=$row_satker->satker?></span><br>
													<?php
												}
											}
											else
											{
												echo "-";
											}
											?>
										</td>
										<td align="center" style="background: <?=$background?>;color: white;font-weight: 800;">
											<?=$status?>
										</td>
										<td align="center">
											<b><?=rupiah($rekomendasi->jumlah_rekomendasi)?></b>
											<br><a class="btn bg-gradient-warning btn-xs action-detail-rekomendasi-<?=$row->id?>" title="View Rekomendasi"><i class="fa fa-search"></i></a>
										</td>
										<td align="right">
											<?=rupiah($rekomendasi_nilai->nilai_rekomendasi)?>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-detail-rekomendasi-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.location.replace("<?php echo site_url();?>tlhp/eksternal/rekomendasi/<?=base64_encode($detail->id)?>/<?=base64_encode($row->id)?>");
											});
										});
									</script>
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr class="tb-header-bg">
									<td colspan="6" align="center">Total Nilai Temuan</td>
									<td colspan="3">&nbsp;</td>
									<td align="center"><?=rupiah($t_jumlah_rekomendasi)?></td>
									<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
									<td>&nbsp;</td>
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

		$("#datatable tbody").delegate("tr", "click", function()
		{
			if ( $(this).hasClass('active') )
			{
				$(this).removeClass('active');
			}
			else
			{
				oTable.$('tr.active').removeClass('active');
				$(this).addClass('active');
			}
		});

		function fnGetSelected(oTableconfirmLocal)
		{
			return oTableconfirmLocal.$('tr.active');
		}

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/temuan_add/<?=base64_encode($detail->id)?>");
		});

		$('.action-ubah').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected( oTable );
			if ( anSelected.length !== 0 ) {
				var data = oTable.fnGetData(anSelected[0]);
				document.location.href = "<?=site_url()?>tlhp/eksternal/temuan_add/<?=base64_encode($detail->id)?>/" + btoa(data[0]);
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('.action-detail').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected( oTable );
			if ( anSelected.length !== 0 ) {
				var data = oTable.fnGetData(anSelected[0]);
				$.ajax({
					url: '<?php echo site_url();?>tlhp/eksternal/temuan_detail/<?=base64_encode($detail->id)?>/'+ btoa(data[0]),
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
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('.action-hapus').bind('click', function(e) {
			e.preventDefault();
			var anSelected = fnGetSelected( oTable );
			if ( anSelected.length !== 0 ) {
				var data = oTable.fnGetData(anSelected[0]);
				var setuju = confirm('Apakah anda yakin akan menghapus temuan ini?');
				if(setuju==true)
				{
					document.location.href = "<?=site_url()?>tlhp/eksternal/temuan_delete/<?=base64_encode($detail->id)?>/" + btoa(data[0]);
				}
			} else {
				alert("Pilih Baris Terlebih Dahulu");
			}
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>tlhp/eksternal/lhp");
		});
	});
</script>
