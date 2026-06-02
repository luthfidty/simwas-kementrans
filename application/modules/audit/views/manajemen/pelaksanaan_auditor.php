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
		background-color: #dc3545;
		color: white;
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
if ($detail->start_date == $detail->end_date) 
{
	$tanggal_pelaksanaan = tanggal2($detail->start_date);
}
else
{
	$tanggal_pelaksanaan = tanggal2($detail->start_date).' sd '.tanggal2($detail->end_date);
}

if ($header_spd) 
{
	$tanggal_pengajuan = $header_spd->tanggal_pengajuan;
	$keterangan = $header_spd->keterangan;
}
else
{
	$tanggal_pengajuan = date('Y-m-d');
	$keterangan = 'Melaksanakan ..... pada tanggal '.$tanggal_pelaksanaan.' di ....';
}
?>
<!-- <div id="floatmenu" class="label label-inverse">  
	<button type="button" class="btn btn-block bg-gradient-navy action-tambah" title="Tambah Tim" ><i class="fa fa-plus"></i></button>
</div>
-->

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
						<?php
						if ($header_spd) 
						{
							if ($header_spd->status == 0) 
							{
								$badge = 'secondary';
								$label = 'Belum Diajukan';
								$readonly = '';
							}
							else if ($header_spd->status == 1) 
							{
								$badge = 'warning';
								$label = 'Sedang Diajukan';
								$readonly = 'readonly';
							}
							else if ($header_spd->status == 2) 
							{
								$badge = 'success';
								$label = 'Sudah Diverifikasi';
								$readonly = 'readonly';
							}
							?>
							<div class="card-tools">
								<label style="margin: 0px;"> <i class="icon fas fa-info-circle"></i> <i style="color: #17a2b8;">Status Pengajuan</i> : <span class="badge badge-<?=$badge?>"><?=$label?></span></label>
							</div>
							<?php
						}
						?>
						
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="col-sm-12">
							<div class="row">
								<div class="col-sm-12">
									<table align="center" class="table table-bordered table-striped table-sm">
										<tr style="background: #00112336;">
											<td colspan="8" align="center">
												<strong>SURAT TUGAS</strong>
												<br>
												<span><?=$surat_tugas->nomor?></span>
											</td>
										</tr>
										<?php
										if(trim($header->menimbang) != "")
										{
											?>
											<tr style="font-size: 14px;">
												<td align="center" valign="top" width="1%"><i class="ion-ios-copy-outline"></i></td>
												<td valign="top" width="10%">Menimbang</td>
												<td align="center" valign="top" width="2%">:</td>
												<td colspan="4"><?=$header->menimbang?></td>
											</tr>
											<?php
										}
										?>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-flag"></i></td>
											<td valign="top" width="10%">Dasar</td>
											<td align="center" valign="top" width="2%">:</td>
											<td colspan="4"><?=$header->dasar?></td>
										</tr>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-arrow-swap"></i></td>
											<td valign="top">Untuk</td>
											<td align="center" valign="top">:</td>
											<td colspan="4" valign="top"><?=$header->tugas?></td>
										</tr>
										<tr style="font-size: 14px;">
											<td align="center" valign="top" width="1%"><i class="ion-calendar"></i></td>
											<td valign="top">Tanggal</td>
											<td align="center" valign="top">:</td>
											<td colspan="4" valign="top"><?=$tanggal_pelaksanaan?></td>
										</tr>
									</table>
								</div>
								<div class="col-sm-6">
									<div class="row">
										<div class="col-sm-12">
											<div class="form-group">
												<label>Tanggal Pengajuan</label>
												<div class="input-group date" id="tanggal_pengajuan" data-target-input="nearest">
													<input type="text" name="tanggal_pengajuan" value="<?=$tanggal_pengajuan?>" class="form-control datetimepicker-input" data-target="#tanggal_pengajuan" <?=$readonly?>/>
													<div class="input-group-append" data-target="#tanggal_pengajuan" data-toggle="datetimepicker">
														<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
													</div>
												</div>
											</div>
										</div>
										<div class="col-sm-12">
											<div class="form-group">
												<label>Judul Kegiatan</label>
												<textarea class="form-control" name="keterangan" placeholder="Keterangan Pembayaran" required <?=$readonly?>><?=$keterangan?></textarea>
											</div>
										</div>
										<?php
										if ($header_spd->status != 0) 
										{
											?>
											<div class="col-sm-12">
												<label>Diajukan Oleh : <i style="color: orange;"><?=$header_spd->proposed?></i></label>
											</div>
											<?php
										}
										?>
										<input type="hidden" name="internal_id" value="<?=$id?>">
										<?php
										if ($header_spd) 
										{
											if ($header_spd->status == 0) 
											{
												?>
												<input type="hidden" name="spd_id" value="<?=$header_spd->id?>">
												<div class="col-sm-6">
													<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-info" type="submit" value="ubah" name="ubah" style="width: 100%;">Ubah <i class="fa fa-edit"></i></button>
												</div>
												<div class="col-sm-6">
													<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-success" type="submit" value="ajukan" name="ajukan" style="width: 100%;">Ajukan <i class="fa fa-check"></i></button>
												</div>
												<?php
											}
										}
										else
										{
											?>
											<div class="col-sm-12">
												<button onclick="return confirm('Apakah anda yakin data sudah benar?');" class="btn btn-success" type="submit" value="simpan" name="simpan" style="width: 100%;">Simpan <i class="fa fa-check"></i></button>
											</div>
											<?php
										}
										?>
									</div>
								</div>
								<div class="col-sm-6">
									<div class="row">
										<div class="col-sm-12">
											<div class="alert alert-warning alert-dismissible" style="margin-top: 30px;background: antiquewhite;">
												<button type="button" class="close" data-dismiss="alert" aria-hidden="true">×</button>
												<h5><i class="icon fas fa-info"></i> Info!</h5>
												<?php
												if ($header_spd) 
												{
													if ($header_spd->status == 0) 
													{
														if (!$detail_spd) 
														{
															?>
															Silahkan masukan SBM dibawah ini, dengan cara mengklik pada icon <i class="ion-social-usd" style="color: green;"></i>, atau menginputnya secara langsung keseluruhan dengan cara klik<a class="btn bg-gradient-default btn-md action-add-sbm-all" title="Tambah SBM" style="font-weight: 800;color: red;padding: 0px 0px 3px 5px;">disini</a>
															<?php
														}
														else
														{
															?>
															Untuk merubah SBM silahkan dengan cara mengklik pada icon <i class="ion-social-usd" style="color: green;"></i> dibawah, atau merubahnya secara langsung keseluruhan dengan cara klik<a class="btn bg-gradient-default btn-md action-edit-sbm-all" title="Ubah SBM" style="font-weight: 800;color: red;padding: 0px 0px 3px 5px;">disini</a>
															<?php
														}
													}
													else
													{
														?>
														SPJ sudah berhasil diajukan sedang menunggu verifikasi, silahkan hubungi bagian terkait untuk melanjutkan ke tahap pencetakan SPJ. 
														<?php
													}
												}
												else
												{
													?>
													Pengajuan SPJ belum tersedia, silahkan isi tanggal pengajuan dan judul kegiatan sesuai dengan penugasannya. Kemudian klik tombol simpan untuk melanjutkan ke tahap pengisian SBM.
													<?php
												}
												?>
											</div>
										</div>
									</div>
								</div>
								
							</div>
						</div>
						<?php echo form_close()?>
						<div class="col-sm-12">
							<table id="datatable" class="table table-bordered table-sm">
								<thead>
									<tr class="tb-header-bg">
										<td align="center" width="1%">No</td>
										<td>Nama Auditor</td>
										<td>Posisi</td>
										<td>Jumlah Biaya</td>
										<td>Aksi</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no = 1;
									$total_biaya = 0;
									foreach ($result as $row) 
									{
										if ($row->kategori == 'INTERNAL') 
										{
											$nip = $row->nip;
										}
										else
										{
											$nip = $row->eksternal_nip;
										}
										$this->db->select("SUM(a.total) as total_biaya, a.jumlah_hari", false);
										$this->db->from("z_audit_internal_spd_detail a");
										$this->db->join("z_audit_internal_spd_pegawai b","a.internal_spd_pegawai_id = b.id AND b.jenis = 'SPJ'","LEFT");
										$this->db->where("a.internal_id", $id);
										$this->db->where("b.nip", $nip);
										$this->db->where("a.deleted", 0);
										$this->db->where("b.deleted", 0);
										$spd = $this->db->get()->row();
										$total_biaya += $spd->total_biaya * 1;
										?>
										<tr>
											<td align="center"><?=$no++?></td>
											<?php
											if ($row->kategori == 'EKSTERNAL') 
											{
												?>
												<td><?=$row->eksternal_nama?></td>
												<?php
											}
											else
											{
												?>
												<td><?=$row->auditor_nama?></td>
												<?php
											}
											?>
											<td><?=$row->posisi_nama?></td>
											<td align="right"><?=rupiah($spd->total_biaya)?></td>
											<td width="15%" align="center">
												<a class="btn bg-gradient-default btn-md action-detail-<?=$row->id?>" title="Detail SBM"><i class="fa fa-info-circle" style="color: gray;"></i></a>
												<?php
												if ($header_spd) 
												{
													if ($header_spd->status == 0) 
													{
														?>
														<a class="btn bg-gradient-default btn-md action-ubah-<?=$row->id?>" title="Manage SBM"><i class="ion-social-usd" style="color: green;"></i></a>
														<?php
													}
												}
												?>
											</td>
										</tr>
										<script type="text/javascript">
											$(document).ready(function () {
												$('.action-ubah-<?=$row->id?>').bind('click', function(e) {
													e.preventDefault();
													window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_auditor_add/<?=base64_encode($id)?>/<?=base64_encode('edit')?>/<?=base64_encode($row->id)?>");
												});	
											});
										</script>
										<?php
									}
									?>
								</tbody>
								<tfoot>
									<tr class="tb-header-bg">
										<td colspan="3" align="center">Total Biaya</td>
										<td align="right"><?=rupiah($total_biaya)?></td>
										<td colspan="1">&nbsp;</td>
									</tr>
								</tfoot>
							</table>
						</div>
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
		
		$('.select2').select2();	

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"iDisplayLength": 100,
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'pdfHtml5',
			// 'print'
			],
		});

		$('.action-add-sbm-all').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_auditor_add_all/<?=base64_encode($id)?>',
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

		$('.action-edit-sbm-all').bind('click', function(e) {
			e.preventDefault();
			$.ajax({
				url: '<?php echo site_url();?>audit/manajemen/pelaksanaan_auditor_add_all/<?=base64_encode($id)?>',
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

		$('.action-tambah').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan_auditor_add/<?=base64_encode($detail->id)?>/<?=base64_encode('insert')?>");
		});	

		$('#tanggal_pengajuan').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/manajemen/pelaksanaan");
		});	
	});
</script>