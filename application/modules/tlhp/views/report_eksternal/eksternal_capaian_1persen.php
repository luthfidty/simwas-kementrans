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
		<button type="button" class="btn btn-block bg-gradient-navy action-parameter" title="Parameter Realisasi Anggaran" ><i class="fa fa-bar-chart"></i></button>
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
							<div class="col-sm-4">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_unit_kerja,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>LHP</label>
									<?= form_dropdown('eksternal_id', $list_lhp, set_value('eksternal_id', isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id), '', "id='eksternal_id' class='form-control select2' style='width: 100%;' required") ?>
								</div>
							</div>
							<div class="col-sm-4">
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
<?php
if ($this->input->post('cari'))
{
	?>
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card">
						<div class="card-body" style="overflow:auto;">
							<center>
								<h5 class="fw800" style="background: #0058b4;color: white;padding: 8px;">CAPAIAN KINERJA ATAS TEMUAN HASIL PEMERIKSAAN BPK RI TERHADAP REALISASI ANGGARAN KEMENTERIAN TAHUN <?=$lhp->tahun_anggaran?></h5>
							</center>
							<table id="datatable" class="table table-bordered table-sm fs14 ffRoboto" style="width:100%;">
								<thead class="fw800">
									<tr>
										<td rowspan="2" align="center" class="middle-align" width="1%">No</td>
										<td rowspan="2" align="center" class="middle-align" width="30">Satuan Kerja</td>
										<td rowspan="2" align="center" class="middle-align" width="10%">Realisasi Anggaran</td>
										<td colspan="2" align="center" class="middle-align" width="30%">Target Maksimal Temuan BPK RI</td>
										<td colspan="2" align="center" class="middle-align" width="30%">Capaian Realisasi Temuan BPK RI</td>
									</tr>
									<tr>
										<td align="center" class="middle-align">Persentase</td>
										<td align="center" class="middle-align">Nilai Temuan</td>
										<td align="center" class="middle-align">Persentase</td>
										<td align="center" class="middle-align">Nilai Temuan</td>
									</tr>
								</thead>
								<tbody>
									<?php
									$no = 1;
									$total_param_nilai = 0;
									$total_param_nilai_persentase = 0;
									$total_nilai = 0;
									$total_persentase = 0;
									$total_row = 0;
									foreach ($unit_kerja as $row)
									{
										if ($row->id == '' || $row->id == '147')
										{

										}
										else
										{
											//PARAMETER CAPAIAN 1%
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

											$result_parameter = $this->audit_eksternal_model->get_parameter_capaian_1persen($tahun, $val_eselon_id);
											if ($result_parameter)
											{
												$param_nilai            = $result_parameter->realisasi_anggaran * 1;
												$target                 = '1%';
												$param_nilai_persentase = ($param_nilai * 1) / 100;
											}
											else
											{
												$param_nilai            = 0;
												$target                 = 'Parameter Belum Di Input';
												$param_nilai_persentase = 0;
											}

											$result_nilai = $this->audit_eksternal_model->get_rekomendasi_nilai_satker_1persen($tahun, $val_eselon_id, $eksternal_id);
											$nilai        = $result_nilai->nilai * 1;
											if ($param_nilai > 0 && $nilai > 0)
											{
												$persentase = ($nilai / $param_nilai) * 100;
												// Jika hasilnya INF, set ke 0
												if (!is_finite($persentase)) $persentase = 0;
											}
											else
											{
												$persentase = 0;
											}

											// Akumulasi total
											$total_param_nilai += $param_nilai;
											$total_param_nilai_persentase += $param_nilai_persentase;
											$total_nilai += $nilai;
											$total_persentase += $persentase;
											$total_row++;

											?>
											<tr>
												<td align="center" class="fw800 middle-align"><?=$no++?>.</td>
												<td align="center" class="fw800 middle-align fcgreen"><?=$eselon?></td>
												<td align="right" class="middle-align"><?=rupiah2($param_nilai)?></td>
												<td align="center" class="middle-align"><?=$target?></td>
												<td align="right" class="middle-align"><?=rupiah2($param_nilai_persentase)?></td>
												<td align="center" class="middle-align"><?=round($persentase, 2)?>%</td>
												<td align="right" class="middle-align"><?=rupiah2($nilai)?></td>
											</tr>
											<?php
										}
									}
									?>
								</tbody>
								<tfoot>
									<tr class="bg-tfoot fw800">
										<td colspan="2" align="center">TOTAL</td>
										<td align="right"><?=rupiah2($total_param_nilai)?></td>
										<td align="center">1%</td>
										<td align="right"><?=rupiah2($total_param_nilai_persentase)?></td>
										<td align="center">
											<?php
											$total_persentase_fix = ($total_param_nilai > 0 && $total_nilai > 0) ? ($total_nilai / $total_param_nilai) * 100 : 0;
											// Jika hasilnya INF, set ke 0
											if (!is_finite($total_persentase_fix)) $total_persentase_fix = 0;
											echo round($total_persentase_fix, 2) . '%';
											?>
										</td>
										<td align="right"><?=rupiah2($total_nilai)?></td>
									</tr>
								</tfoot>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>
	</section>
	<?php
}
?>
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
				url: '<?php echo site_url();?>tlhp/report_eksternal/eksternal_capaian_1persen_parameter',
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
