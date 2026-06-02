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
</style>
<?php
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
?>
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
							<div class="col-sm-4">
								<div class="form-group">
									<label>Bidang</label>
									<?=form_dropdown('pelaksana_bidang_id',$list_unit_bidang,set_value('pelaksana_bidang_id',isset($default['pelaksana_bidang_id']) ? $default['pelaksana_bidang_id'] : $pelaksana_bidang_id),'', "id='pelaksana_bidang_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Tanggal Mulai</label>
									<div class="input-group date" id="start_date" data-target-input="nearest">
										<input type="text" value="<?=$start_date?>" name="start_date" class="form-control datetimepicker-input" data-target="#start_date" />
										<div class="input-group-append" data-target="#start_date" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Tanggal Selesai</label>
									<div class="input-group date" id="end_date" data-target-input="nearest">
										<input type="text" value="<?=$end_date?>" name="end_date" class="form-control datetimepicker-input" data-target="#end_date" />
										<div class="input-group-append" data-target="#end_date" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Jenis</label>
									<?=form_dropdown('jenis',$list_jenis,set_value('jenis',isset($default['jenis']) ? $default['jenis'] : $jenis),'', "id='jenis' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>Kategori</label>
									<?php
									$list_kategori = array(
										'' 			=> 'Pilih Semua', 
										'pending'   => 'Pending', 
										'terima'    => 'Disetujui', 
										'tolak'     => 'Ditolak', 
										'revisi'    => 'Revisi', 
										'realisasi' => 'Realisasi', 
									);
									?>
									<?=form_dropdown('kategori',$list_kategori,set_value('kategori',isset($default['kategori']) ? $default['kategori'] : $kategori),'', "id='kategori' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<label>&nbsp;</label>
								<button class="btn btn-secondary" type="submit" value="cari" name="cari" style="width: 100%;border-color: #b9b9b9;font-weight: 800;color: #5f5f5f;background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);">Submit <i class="fa fa-search"></i></button>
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
			<?php
			if ($unit_id == 1) 
			{
				foreach ($unit_bidang as $row_bidang) 
				{
					$this->db->select("COUNT(a.id) as jumlah_plan", false);
					$this->db->from("z_audit_internal_plan a");
					$this->db->join("z_parameter_pegawai_inspektorat_bidang b","a.pelaksana_bidang_id = b.id","LEFT");
					$this->db->where("a.deleted", 0);
					$this->db->where("a.pelaksana_id", $unit_id);
					$this->db->where("a.tahun", $tahun);
					$this->db->where("a.pelaksana_bidang_id", $row_bidang->id);
					if ($jenis != '') 
					{
						$this->db->where("a.tipe_id", $jenis);
					}
					else
					{
						$this->db->where("a.tipe_id !=", 0);
					}
					if ($kategori != '') 
					{
						if ($kategori == 'revisi') 
						{
							$this->db->where("a.revisi", 1);
						}
						else if ($kategori == 'realisasi') 
						{
							$this->db->where("a.revisi", 0);
							$this->db->where("a.status", 2);
						}
						else if ($kategori == 'pending') 
						{
							$this->db->where("a.revisi", 0);
							$this->db->where("a.status IN('0','1')");
						}
					}
					else
					{
						$this->db->where("a.revisi", 0);
					}
					$this->db->order_by("a.pelaksana_id");
					$this->db->order_by("a.pelaksana_bidang_id");
					$jumlah = $this->db->get()->row();
					?>
					<div class="col-sm-3">
						<div class="small-box bg-info" style="background-color: #0064FF94 !important">
							<div class="inner">
								<h3><?=rupiah($jumlah->jumlah_plan)?></h3>
								<p style="margin: 0px;"><?=$row_bidang->nama?></p>
							</div>
							<div class="icon">
								<i class="ion ion-stats-bars"></i>
							</div>
						</div>
					</div>
					<?php
				}
			}
			?>
		</div>
	</div>
</section>

<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-building"></i> Daftar Usulan PKPT/PKPP TA <?=$tahun?> <b style="color: red;"><?=$unit_kerja->nama?></b></h3>
						<div class="card-tools">
							<div class="btn-group">
								<?php
								if ($unit_id == 1) 
								{
									?>
									<button type="button" id="add-pkpp" class="btn btn-sm btn-success"><i class="fa fa-plus"></i> Tambah PKPP</button>
									<button type="button" id="add-pkpt" class="btn btn-sm btn-info"><i class="fa fa-plus"></i> Tambah PKPT</button>
									<?php
								}
								else
								{
									?>
									<button type="button" id="add-pkpt" class="btn btn-sm btn-success"><i class="fa fa-plus"></i> Tambah <?=$label?></button>
									<?php
								}
								?>
								<button type="button" id="pengajuan" class="btn btn-sm btn-warning"><i class="ion-android-checkmark-circle"></i> Pengajuan PKPP/PKPT</button>
								<button type="button" id="duplicate" class="btn btn-sm btn-info"><i class="fa fa-refresh"></i> Duplikasi PKPP/PKPT</button>
							</div>
						</div>
					</div>
					<div class="card-body">
						<div class="form-group row">
							<div class="col-sm-12">
								<div class="card card-navy card-outline card-outline-tabs">
									<div class="card-header p-0 border-bottom-0">
										<ul class="nav nav-tabs" id="custom-tabs-four-tab" role="tablist">
											<li class="pt-2 px-3" style="padding-top: 0.8rem!important;"><h3 class="card-title"><i class="ion-android-done-all" style="color: green;"></i> Kategori Usulan :</h3></li>
											<?php
											if ($unit_id == 1) 
											{
												?>
												<li class="nav-item">
													<a class="nav-link active" id="pkpp-tab" data-toggle="pill" href="#pkpp" role="tab" aria-controls="pkpp" aria-selected="true"><b>PKPP</b></a>
												</li>
												<li class="nav-item">
													<a class="nav-link" id="pkpt-tab" data-toggle="pill" href="#pkpt" role="tab" aria-controls="pkpt" aria-selected="false"><b>PKPT</b></a>
												</li>
												<?php
											}
											else
											{
												?>
												<li class="nav-item">
													<a class="nav-link active" id="pkpt-tab" data-toggle="pill" href="#pkpt" role="tab" aria-controls="pkpt" aria-selected="true"><b>PKPT</b></a>
												</li>
												<?php
											}
											?>
										</ul>
									</div>
									<div class="card-body" style="padding: 10px;">
										<div class="tab-content" id="custom-tabs-four-tabContent">
											<?php
											if ($unit_id == 1) 
											{
												?>
												<div class="tab-pane fade active show" id="pkpp" role="tabpanel" aria-labelledby="pkpp-tab">
													<?php Template::block('transaksi', '../view/list_pkpp'); ?>
												</div>
												<div class="tab-pane fade" id="pkpt" role="tabpanel" aria-labelledby="pkpt-tab">
													<?php Template::block('transaksi', '../view/list_pkpt'); ?>
												</div>
												<?php
											}
											else
											{
												?>
												<div class="tab-pane fade active show" id="pkpt" role="tabpanel" aria-labelledby="pkpt-tab">
													<?php Template::block('transaksi', '../view/list_pkpt'); ?>
												</div>
												<?php
											}
											?>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-12">
								<button type="button" id="back" class="btn btn-default" style="width: 100%;margin-bottom: 15px;"><i class="fa fa-arrow-left"></i> Kembali</button>
							</div>
						</div>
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
		$('#start_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#end_date').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#add-pkpt').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_add/<?=base64_encode($unit_id)?>/<?=base64_encode($tahun)?>/<?=base64_encode('PKPT')?>");
		});	
		$('#add-pkpp').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_add/<?=base64_encode($unit_id)?>/<?=base64_encode($tahun)?>/<?=base64_encode('PKPP')?>");
		});	
		$('#pengajuan').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_pengajuan/<?=base64_encode($unit_id)?>/<?=base64_encode($tahun)?>");
		});	
		$('#duplicate').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan_duplicate/<?=base64_encode($unit_id)?>/<?=base64_encode($tahun)?>");
		});	
		$('#back').bind('click', function(e) {
			e.preventDefault();
			window.location.replace("<?php echo site_url();?>audit/transaksi/perencanaan");
		});	
		oTable_pkpt = $("#datatable-pkpt").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});
		oTable_pkpp = $("#datatable-pkpp").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": true,
			"autoWidth": false,
			"fixedHeader": true,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			'print'
			],
		});
	});
</script>