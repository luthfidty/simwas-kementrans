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
$list_status_tl = array(
	'ALL' => 'Pilih Semua',
	'0'   => 'Draft',
	'1'   => 'Diajukan Ke APIP',
	'2'   => 'Verifikasi Oleh APIP',
	'3'   => 'Dikembalikan Oleh APIP',
	'4'   => 'Telah Ditetapkan Status TL',
	'5'   => 'Proses Pengajuan Selesai',
);

$list_status = array(
	// 'ALL' => 'Pilih Semua',
	'1' => 'Sesuai',
	'2' => 'Belum Sesuai',
	'3' => 'Belum Ditindaklanjuti',
	'4' => 'Tidak Dapat Ditindaklanjuti',
);

$list_status_tl2 = array(
	'PENDING' => 'Proses Pengajuan',
	'DONE'    => 'Proses Selesai',
	'ALL'     => 'Seluruh Tindak Lanjut',
);

$list_status_ba = array(
	'ALL'  => 'Pilih Semua',
	'NONE' => 'Belum Tersedia',
	'0'    => 'Draft',
	'1'    => 'Final',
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
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card fs14 ffRoboto">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun</label>
									<?=form_dropdown('tahun',$list_tahun,set_value('tahun',isset($default['tahun']) ? $default['tahun'] : $tahun),'', "id='tahun' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>LHP</label>
									<?=form_dropdown('internal_tlhp_id',$list_lhp,set_value('internal_tlhp_id',isset($default['internal_tlhp_id']) ? $default['internal_tlhp_id'] : $internal_tlhp_id),'', "id='internal_tlhp_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<?php
							if ($this->session->userdata('role_id') == 1 || $this->session->userdata('role_id') == 2 || $this->session->userdata('role_id') == 23 || $this->session->userdata('role_id') == 24) {
								?>
								<div class="col-sm-2">
									<div class="form-group">
										<label>Mitra Kerja</label>
										<?=form_dropdown('inspektorat_id',$list_inspektorat,set_value('inspektorat_id',isset($default['inspektorat_id']) ? $default['inspektorat_id'] : $inspektorat_id),'', "id='inspektorat_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
									</div>
								</div>
								<?php
							} else {
								?>
								<input type="hidden" name="inspektorat_id" value="<?=$inspektorat_id?>" />
								<?php
							}
							?>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Eselon I</label>
									<?=form_dropdown('eselon_id',$list_eselon,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Satuan Kerja</label>
									<?=form_dropdown('satker_id',$list_satker,set_value('satker_id',isset($default['satker_id']) ? $default['satker_id'] : $satker_id),'', "id='satker_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Informasi Data Tindak Lanjut</label>
									<?=form_dropdown('status_tl2',$list_status_tl2,set_value('status_tl2',isset($default['status_tl2']) ? $default['status_tl2'] : $status_tl2),'', "id='status_tl2' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Tindak Lanjut</label>
									<?=form_dropdown('status_tl',$list_status_tl,set_value('status_tl',isset($default['status_tl']) ? $default['status_tl'] : $status_tl),'', "id='status_tl' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Berita Acara</label>
									<?=form_dropdown('status_ba',$list_status_ba,set_value('status_ba',isset($default['status_ba']) ? $default['status_ba'] : $status_ba),'', "id='status_ba' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Status Rekomendasi</label>
									<?= form_dropdown('status_rekomendasi[]', $list_status, set_value('status_rekomendasi', isset($default['status_rekomendasi']) ? $default['status_rekomendasi'] : $status_rekomendasi), '', "id='status_rekomendasi' class='form-control form-control-sm select2' multiple='multiple' data-placeholder='Pilih Semua' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Program Prioritas</label>
									<?=form_dropdown('program_prioritas',$list_program_prioritas,set_value('program_prioritas',isset($default['program_prioritas']) ? $default['program_prioritas'] : $program_prioritas),'', "id='program_prioritas' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-2">
								<label>&nbsp;</label>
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
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card fs14 ffRoboto">
					<div class="card-header">
						<h3 class="card-title fs14"><i class="fa fa-list-alt"></i> <?=$toolbar_title?></h3>
					</div>
					<!-- /.card-header -->
					<div class="card-body">
						<table id="datatable" class="table table-bordered table-striped table-sm">
							<thead>
								<tr class="tb-header-bg">
									<td align="center" width="1%">No</td>
									<td>Tahun</td>
									<td>Satuan Kerja</td>
									<td>No Temuan</td>
									<td>Judul Temuan</td>
									<td>Rekomendasi Satker</td>
									<td>Nilai Rekomendasi</td>
									<td>Nilai Outstanding</td>
									<td>Status Rekomendasi</td>
									<td>Jumlah Tindak Lanjut</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								$t_nilai_rekomendasi = 0;
								$t_nilai_outstanding = 0;
								foreach ($result as $row)
								{
									$this->db->select("COUNT(id) as jumlah_tindak_lanjut", false);
									$this->db->from("z_audit_internal_tlhp_tindaklanjut");
									$this->db->where("internal_tlhp_rekomendasi_id", $row->id);
									$this->db->where("deleted", 0);
									$tindaklanjut = $this->db->get()->row();

									$nilai_outstanding = $row->nilai - ($row->sesuai + $row->tidak_dapat_tl);

									$t_nilai_rekomendasi += $row->nilai * 1;
									$t_nilai_outstanding += $nilai_outstanding * 1;
									if($row->status == 1){
										$status = "Sesuai";
										$background = "#28a745";
									}else if($row->status == 2){
										$status = "Belum Sesuai";
										$background = "#dc3545";
									}else if($row->status == 3){
										$status = "Belum Ditindaklanjuti";
										$background = "#808080";
									}else if($row->status == 4){
										$status = "Tidak Dapat Ditindak Lanjuti";
										$background = "#17a2b8";
									}else{
										$status = "Belum Ditindaklanjuti";
										$background = "#808080";
									}
									?>
									<tr>
										<td align="center"><?=$no++?>.</td>
										<td>
											<?=$row->tahun_audit?>
											<br>
											<br>
											<b style="color: green;"><?=$row->nomor_lhp?></b>
											<br>
											<?=$row->judul_lhp?>
										</td>
										<td>
											<b><?=$row->eselon?></b>
											<br>
											<br>
											<?=$row->satker?>
										</td>
										<td align="center"><?=$row->nomor_temuan?></td>
										<td><?=$row->judul_temuan?></td>
										<td><?=$row->rekomendasi_deskripsi?></td>
										<td align="right"><?=rupiah($row->nilai)?></td>
										<td align="right"><?=rupiah($nilai_outstanding)?></td>
										<td align="center" style="background: <?=$background?>;color: white;font-weight: 800;">
											<?=$status?>
										</td>
										<td align="center">
											<b><?=rupiah($tindaklanjut->jumlah_tindak_lanjut)?></b>
											<br><a class="btn bg-gradient-warning btn-xs action-detail-tindaklanjut-<?=$row->id?>" title="Lihat Tindak Lanjut Satker"><i class="fa fa-search"></i></a>
										</td>
									</tr>
									<script type="text/javascript">
										$(document).ready(function () {
											$('.action-detail-tindaklanjut-<?=$row->id?>').bind('click', function(e) {
												e.preventDefault();
												window.open("<?php echo site_url();?>tlhp/internal/lhp_detail/<?=base64_encode($row->internal_tlhp_id)?>/<?=base64_encode($row->id)?>", "_blank");
											});
										});
									</script>
									<?php
								}
								?>
							</tbody>
							<tfoot>
								<tr style="font-weight: 800;background-image: -webkit-linear-gradient(top,#ffffff,#e0e0e0);">
									<td colspan="6" align="center">Total Nilai Rekomendasi</td>
									<td align="right"><?=rupiah($t_nilai_rekomendasi)?></td>
									<td align="right"><?=rupiah($t_nilai_outstanding)?></td>
									<td colspan="2">&nbsp;</td>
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

		$('#eselon_id').on('change', function() {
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
					$('#satker_id').html(html);
				},
			});
		});
	});
</script>
