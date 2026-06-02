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
	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #0158b4;
	}
</style>
<?php
$list_status = array(
	'0' => 'Belum Ditindaklanjuti',
	'2' => 'Belum Sesuai',
	'3' => 'Tidak Dapat Ditindaklanjuti',
	'4' => 'Sudah Sesuai',
);

$list_status_tl2 = array(
	'NONE'    => 'Belum Ada Pemutakhiran',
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
									<?= form_dropdown('status[]', $list_status, set_value('status', isset($default['status']) ? $default['status'] : $status), '', "id='status' class='form-control form-control-sm select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-3">
								<div class="form-group">
									<label>Status Rekomendasi BPK</label>
									<?= form_dropdown('status_bpk[]', $list_status, set_value('status_bpk', isset($default['status_bpk']) ? $default['status_bpk'] : $status_bpk), '', "id='status_bpk' class='form-control form-control-sm select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>

							<div class="col-sm-3">
								<div class="form-group">
									<label>
										<input type="checkbox" class="form-control form-control-sm cb-tanggal-tl" style="width: 17px;height: 17px;cursor: pointer;display: -webkit-inline-box;" <?php if ($tanggal_tindaklanjut != 'ALL') { echo "checked"; } ?>>
										Periode Tindak Lanjut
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
							<div class="col-sm-12">
								<!-- <label>&nbsp;</label> -->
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
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-striped table-sm">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Tahun</td>
									<td>Satuan Kerja</td>
									<td>Judul Temuan</td>
									<td>Rekomendasi Satker</td>
									<td>Nilai Rekomendasi</td>
									<td>Status Rekomendasi Oleh ITJEN</td>
									<td>Status Rekomendasi Oleh BPK</td>
									<td>Jumlah Tindak Lanjut</td>
									<td align="center">Aksi</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$t_nilai_rekomendasi = 0;
								foreach ($result as $row)
								{
									$this->db->select("COUNT(id) as jumlah_tindak_lanjut", false);
									$this->db->from("z_audit_eksternal_tindak_lanjut");
									$this->db->where("rekomendasi_satker_id", $row->id);
									if ($status_tl2 != 'ALL') {
										if ($status_tl2 == 'DONE')
										{
											$this->db->where("status", 11);
										}
										else if ($status_tl2 == 'PENDING')
										{
											$this->db->where("status != ", 11);
										}
									}
									$this->db->where("deleted", 0);
									$tindaklanjut = $this->db->get()->row();

									$t_nilai_rekomendasi += $row->nilai * 1;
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
										<td><?=$row->nomor_lhp?> <?=$row->judul_temuan?></td>
										<td><?=$row->rekomendasi_deskripsi?></td>
										<td align="right"><?=rupiah($row->nilai)?></td>
										<td align="center" style="background: <?=$background?>;color: white;font-weight: 800;">
											<?=$status?>
										</td>
										<td align="center" style="background: <?=$background_bpk?>;color: white;font-weight: 800;">
											<?=$status_bpk?>
										</td>
										<td align="center">
											<b><?=rupiah($tindaklanjut->jumlah_tindak_lanjut)?></b>
											<br><a href="<?php echo site_url();?>tlhp/eksternal/tindaklanjut/<?=base64_encode($row->id)?>" class="btn btn-sm bg-gradient-warning btn-xs" title="View Tindak Lanjut Satker" target="_blank"><i class="fa fa-search"></i></a>
											<!-- <?php
											if ($this->session->userdata('role_id') != 31)
											{
												?>
												<a class="btn btn-sm bg-gradient-success btn-xs action-tambah-tindaklanjut-<?=$row->id?>" title="Tambah Tindak Lanjut Satker"><i class="fa fa-plus"></i></a>
												<?php
											}
										?> -->
									</td>
									<td align="center">
										<a class="btn btn-sm bg-gradient-default btn-md action-detail-tindaklanjut-modal-<?=$row->id?>" title="Rincian Data"><i class="fa fa-info-circle" style="color: gray;"></i></a>
									</td>
								</tr>
								<script type="text/javascript">
									$(document).ready(function () {
											// $('.action-detail-tindaklanjut-<?=$row->id?>').bind('click', function(e) {
											// 	e.preventDefault();
											// 	window.location.replace("<?php echo site_url();?>tlhp/eksternal/tindaklanjut/<?=base64_encode($row->id)?>");
											// });

										$('.action-tambah-tindaklanjut-<?=$row->id?>').bind('click', function(e) {
											e.preventDefault();
											$.ajax({
												url: '<?php echo site_url();?>tlhp/eksternal/tindaklanjut_add_modal/<?=base64_encode($row->id)?>',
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

										$('.action-detail-tindaklanjut-modal-<?=$row->id?>').bind('click', function(e) {
											e.preventDefault();
											$.ajax({
												url: '<?php echo site_url();?>tlhp/eksternal/rekomendasi_satker_detail/<?=base64_encode($row->id)?>',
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

									});
								</script>
								<?php
							}
							?>
						</tbody>
						<tfoot>
							<tr style="font-weight: 800;background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);">
								<td colspan="5" align="center">Total Nilai Rekomendasi</td>
								<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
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
			"buttons": [
				'colvis',
				'copyHtml5',
				'csvHtml5',
				'excelHtml5',
			// 'pdfHtml5',
				'print'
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
	});
</script>
