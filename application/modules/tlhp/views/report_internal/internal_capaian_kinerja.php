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
	.action-detail {
		color: orange !important;
		font-weight: 800;
		cursor: pointer;
	}
	.middle-align {
		vertical-align: middle !important;
	}
	.bg-thead {
		background: #d1d1d1;
	}
	.bg-tfoot {
		background: #28a745;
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
	.card-header>.card-tools {
		margin: 0;
	}
	.select2-container--default .select2-selection--multiple .select2-selection__choice {
		background-color: #ffc107;
	}
</style>
<?php
$list_tingkat = array(
	'0' => 'Tingkat UPT',
	'1' => 'Tingkat Kementerian',
);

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
?>
<?php
if ($this->auth->role_id() == 1)
{
	?>
	<div id="floatmenu" class="label label-inverse">
		<button type="button" class="btn btn-block bg-gradient-navy action-parameter" title="Parameter Capaian Kinerja" ><i class="fa fa-bar-chart"></i></button>
	</div>
	<?php
}
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card ffRoboto">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tahun</label>
									<?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control select2' style='width: 100%;'") ?>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Awal</label>
									<div class="input-group date" id="tanggal_awal" data-target-input="nearest">
										<input type="text" name="tanggal_awal" value="<?=$tanggal_awal?>" class="form-control datetimepicker-input" data-target="#tanggal_awal"/>
										<div class="input-group-append" data-target="#tanggal_awal" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Tanggal Akhir</label>
									<div class="input-group date" id="tanggal_akhir" data-target-input="nearest">
										<input type="text" name="tanggal_akhir" value="<?=$tanggal_akhir?>" class="form-control datetimepicker-input" data-target="#tanggal_akhir"/>
										<div class="input-group-append" data-target="#tanggal_akhir" data-toggle="datetimepicker">
											<div class="input-group-text"><i class="far fa-calendar-alt"></i></div>
										</div>
									</div>
								</div>
							</div>
							<div class="col-sm-2">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_unit_kerja,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
              				<div class="col-sm-4">
								<div class="form-group">
                  					<label>&nbsp;</label>
                  					<button class="btn btn-default" type="submit" value="cari" name="cari" style="width: 100%;">Cari <i class="fa fa-search"></i></button>
								</div>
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
					<div class="card-body" style="overflow:auto;">
						<center>
							<h5 class="fw800" style="background: #0058b4;color: white;padding: 8px;">CAPAIAN KINERJA PENYELESAIAN TLHP APIP</h5>
						</center>
						<table id="datatable" class="table table-bordered table-sm fs14 ffRoboto" style="width:100%;">
							<thead class="fw800">
								<tr>
									<td rowspan="2" align="center" class="middle-align" width="1%">No</td>
									<td rowspan="2" align="center" class="middle-align">Satuan Kerja</td>
									<td colspan="3" align="center" class="middle-align">Rekomendasi Yang Belum Selesai</td>
									<td rowspan="2" align="center" class="middle-align" width="10%">Target Kinerja Penyelesaian TLHP</td>
									<td colspan="3" align="center" class="middle-align">Capaian Penyelesaian TLHP</td>
								</tr>
								<tr>
									<td align="center" class="middle-align" width="20%">Keterangan</td>
									<td colspan="2" align="center" class="middle-align">Rekomendasi</td>
									<td align="center" class="middle-align">Jumlah & Nilai</td>
									<td align="center" class="middle-align">%</td>
									<td align="center" class="middle-align">%</td>
								</tr>
							</thead>
							<tbody>
								<?php
								$no = 1;
								foreach ($unit_kerja as $row)
								{
									if ($row->id == '' || $row->id == '147')
									{

									}
									else
									{
										//PARAMETER CAPAIAN KINERJA
										if ($row->id != '')
										{
											$eselon = $row->kode;
											$val_eselon_id = $row->id;
										}
										else
										{
											$eselon = 'BLANK';
											$val_eselon_id = '0';
										}
										$result_parameter = $this->audit_internal_tlhp_model->get_parameter_capaian_kinerja($tahun, $val_eselon_id);
										if ($result_parameter)
										{
											$param_jumlah = $result_parameter->belum_tl_jumlah + $result_parameter->belum_sesuai_jumlah;
											$param_nilai  = $result_parameter->belum_tl_nilai + $result_parameter->belum_sesuai_nilai;
											$target1      = $result_parameter->persentase_target.'%';
											$target2      = $result_parameter->persentase_target2.'%';
										}
										else
										{
											$param_jumlah = 0;
											$param_nilai  = 0;
											$target1      = 'Parameter Belum Di Input';
											$target2      = 'Parameter Belum Di Input';
										}

										//CAPAIAN 30% LHP TAHUN SEBELUM YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
										$result_jumlah_sebelum     = $this->audit_internal_tlhp_model->get_rekomendasi_jumlah_satker_sebelum($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
										$result_nilai_sebelum      = $this->audit_internal_tlhp_model->get_rekomendasi_nilai_satker_sebelum($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
										$jumlah_sebelum            = $result_jumlah_sebelum->jumlah_rekomendasi;
										$nilai_sebelum             = $result_nilai_sebelum->nilai_rekomendasi;
										if ($jumlah_sebelum == 0 || $param_jumlah == 0)
										{
											if ($param_jumlah && $jumlah_sebelum == 0)
											{
												$jumlah_persentase_sebelum = 0;
											}
											else
											{
												$jumlah_persentase_sebelum = 100;
											}
										}
										else
										{
											$jumlah_persentase_sebelum = ($jumlah_sebelum / $param_jumlah) * 100;
										}
										if ($nilai_sebelum == 0 || $param_nilai == 0)
										{
											$nilai_persentase_sebelum = 0;
										}
										else
										{
											$nilai_persentase_sebelum = ($nilai_sebelum / $param_nilai) * 100;
										}

										//CAPAIAN 70% LHP TAHUN BERJALAN YANG BELUM ADA TL (BELUM SESUAI & BELUM DI TL)
										$result_jumlah_sesudah3     = $this->audit_internal_tlhp_model->get_rekomendasi_jumlah_satker_notl_sesudah($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
										$result_nilai_sesudah3      = $this->audit_internal_tlhp_model->get_rekomendasi_nilai_satker_notl_sesudah($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
										$jumlah_sesudah3            = $result_jumlah_sesudah3->jumlah_rekomendasi;
										$nilai_sesudah3             = $result_nilai_sesudah3->nilai_rekomendasi;

										//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (BELUM SESUAI & BELUM DI TL)
										$result_jumlah_sesudah     = $this->audit_internal_tlhp_model->get_rekomendasi_jumlah_satker_sesudah($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
										$result_nilai_sesudah      = $this->audit_internal_tlhp_model->get_rekomendasi_nilai_satker_sesudah($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
										$jumlah_sesudah            = $result_jumlah_sesudah->jumlah_rekomendasi + $jumlah_sesudah3;
										$nilai_sesudah             = $result_nilai_sesudah->nilai_rekomendasi + $nilai_sesudah3;

										//CAPAIAN 70% LHP TAHUN BERJALAN YANG DI AJUKAN DI TAHUN BERJALAN (SESUAI & TIDAK DAPAT DI TL)
										$result_jumlah_sesudah2     = $this->audit_internal_tlhp_model->get_rekomendasi_jumlah_satker_sesudah2($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
										$result_nilai_sesudah2      = $this->audit_internal_tlhp_model->get_rekomendasi_nilai_satker_sesudah2($tahun, $val_eselon_id, $tanggal_awal, $tanggal_akhir);
										$jumlah_sesudah2            = $result_jumlah_sesudah2->jumlah_rekomendasi;
										$nilai_sesudah2             = $result_nilai_sesudah2->nilai_rekomendasi;

										$nilai_sesudah_all          = $nilai_sesudah + $nilai_sesudah3;
										if ($jumlah_sesudah2 == 0 && $jumlah_sesudah == 0 || $jumlah_sesudah == 0)
										{
											$jumlah_persentase_sesudah = 100;
										}
										else
										{
											$jumlah_persentase_sesudah = ($jumlah_sesudah2 / ($jumlah_sesudah)) * 100;
										}
										if ($nilai_sesudah2 == 0 || $nilai_sesudah == 0)
										{
											$nilai_persentase_sesudah = 0;
										}
										else
										{
											$nilai_persentase_sesudah = ($nilai_sesudah2 / ($nilai_sesudah)) * 100;
										}

										if ($jumlah_persentase_sebelum > 0 && $nilai_persentase_sebelum > 0 || $jumlah_persentase_sebelum > 0 && $param_nilai > 0)
										{
											$persentase_all_sebelum    = (($jumlah_persentase_sebelum + $nilai_persentase_sebelum) / 2);
										}
										else
										{
											if ($jumlah_persentase_sebelum == 0)
											{
												$persentase_all_sebelum    = $nilai_persentase_sebelum;
											}
											else
											{
												$persentase_all_sebelum    = $jumlah_persentase_sebelum;
											}
										}

										if ($jumlah_persentase_sesudah > 0 && $nilai_persentase_sesudah > 0 || $jumlah_persentase_sesudah > 0 && $nilai_sesudah_all > 0)
										{
											$persentase_all_sesudah    = (($jumlah_persentase_sesudah + $nilai_persentase_sesudah) / 2);
										}
										else
										{
											if ($jumlah_persentase_sesudah == 0)
											{
												$persentase_all_sesudah    = $nilai_persentase_sesudah;
											}
											else
											{
												$persentase_all_sesudah    = $jumlah_persentase_sesudah;
											}
										}
										?>
										<tr>
											<td align="center" rowspan="4" class="fw800 middle-align"><?=$no++?>.</td>
											<td align="center" rowspan="4" class="fw800 middle-align fcgreen"><?=$eselon?></td>
											<td align="center" rowspan="2" class="middle-align">Temuan APIP < Tahun <?=$tahun?></td>
											<td align="center" class="middle-align">Jumlah</td>
											<td align="right" class="middle-align"><?=rupiah($param_jumlah)?></td>
											<td align="center" rowspan="2" class="middle-align"><?=$target1?></td>
											<td align="right" class="middle-align"><a class="open-detail-rekomendasi-sebelum action-detail" title="Rincian Data" id="<?=$tahun?>:<?=$val_eselon_id?>:<?=$tanggal_awal?>:<?=$tanggal_akhir?>"><?=rupiah($jumlah_sebelum)?></a></td>
											<td align="center" class="middle-align"><?=round($jumlah_persentase_sebelum, 2)?>%</td>
											<td align="center" rowspan="2" class="middle-align"><?=round($persentase_all_sebelum, 2)?>%</td>
										</tr>
										<tr>
											<td align="center" class="middle-align">Nilai</td>
											<td align="right" class="middle-align"><?=rupiah($param_nilai)?></td>
											<td align="right" class="middle-align"><?=rupiah($nilai_sebelum)?></td>
											<td align="center" class="middle-align"><?=round($nilai_persentase_sebelum, 2)?>%</td>
										</tr>
										<tr>
											<td align="center" rowspan="2" class="middle-align">Temuan Tahun <?=$tahun?></td>
											<td align="center" class="middle-align">Jumlah</td>
											<td align="right" class="middle-align"><a class="open-detail-rekomendasi-sesudah action-detail" title="Rincian Data" id="<?=$tahun?>:<?=$val_eselon_id?>:<?=$tanggal_awal?>:<?=$tanggal_akhir?>"><?=rupiah($jumlah_sesudah)?></a></td>
											<td align="center" rowspan="2" class="middle-align"><?=$target2?></td>
											<td align="right" class="middle-align"><a class="open-detail-rekomendasi-sesudah2 action-detail" title="Rincian Data" id="<?=$tahun?>:<?=$val_eselon_id?>:<?=$tanggal_awal?>:<?=$tanggal_akhir?>"><?=rupiah($jumlah_sesudah2)?></a></td>
											<td align="center" class="middle-align"><?=round($jumlah_persentase_sesudah, 2)?>%</td>
											<td align="center" rowspan="2" class="middle-align"><?=round($persentase_all_sesudah, 2)?>%</td>
										</tr>
										<tr>
											<td align="center" class="middle-align">Nilai</td>
											<td align="right" class="middle-align"><?=rupiah($nilai_sesudah_all)?></td>
											<td align="right" class="middle-align"><?=rupiah($nilai_sesudah2)?></td>
											<td align="center" class="middle-align"><?=round($nilai_persentase_sesudah, 2)?>%</td>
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

		// oTable = $("#datatable").dataTable({
		// 	"dom": '<"dt-buttons"Bfli>rtp',
		// 	"paging": false,
		// 	"info": false,
		// 	"responsive": false,
		// 	"autoWidth": false,
		// 	"ordering": false,
		// 	"fixedHeader": true,
		// 	"aaSorting": [],
		// 	"buttons": [
		// 	'colvis',
		// 	'copyHtml5',
		// 	// 'csvHtml5',
		// 	// 'excelHtml5',
		// 	// 'print'
		// 	],
		// });

		$('#tanggal_awal').datetimepicker({
			format: 'Y-MM-DD'
		});
		$('#tanggal_akhir').datetimepicker({
			format: 'Y-MM-DD'
		});

		$('body').on('click', '.action-parameter', function () {
			$.ajax({
				url: '<?php echo site_url();?>tlhp/report_internal/internal_capaian_kinerja_parameter',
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

		$('.open-detail-rekomendasi-sebelum').bind('click', function(e) {
			e.preventDefault();
			var exId 			   = $(this).attr("id").split(":");
			var tahun              = exId[0];
			var val_eselon_id      = exId[1];
			var tanggal_awal       = exId[2];
			var tanggal_akhir      = exId[3];
			var kategori           = 'sebelum';
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_internal/internal_capaian_kinerja_detail/'+btoa(kategori)+'/'+btoa(tahun)+'/'+btoa(val_eselon_id)+'/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir),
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
						$('.sidebar_tlhp').html(data);
						$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
					}, 500);
				}
			});
		});

		$('.open-detail-rekomendasi-sesudah').bind('click', function(e) {
			e.preventDefault();
			var exId 			   = $(this).attr("id").split(":");
			var tahun              = exId[0];
			var val_eselon_id      = exId[1];
			var tanggal_awal       = exId[2];
			var tanggal_akhir      = exId[3];
			var kategori           = 'sesudah';
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_internal/internal_capaian_kinerja_detail/'+btoa(kategori)+'/'+btoa(tahun)+'/'+btoa(val_eselon_id)+'/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir),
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
						$('.sidebar_tlhp').html(data);
						$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
					}, 500);
				}
			});
		});

		$('.open-detail-rekomendasi-sesudah2').bind('click', function(e) {
			e.preventDefault();
			var exId 			   = $(this).attr("id").split(":");
			var tahun              = exId[0];
			var val_eselon_id      = exId[1];
			var tanggal_awal       = exId[2];
			var tanggal_akhir      = exId[3];
			var kategori           = 'sesudah2';
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_internal/internal_capaian_kinerja_detail/'+btoa(kategori)+'/'+btoa(tahun)+'/'+btoa(val_eselon_id)+'/'+btoa(tanggal_awal)+'/'+btoa(tanggal_akhir),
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
						$('.sidebar_tlhp').html(data);
						$(".sidebar_tlhp").toggleClass('is-shift-sidebar-tlhp');
					}, 500);
				}
			});
		});
	});
</script>
