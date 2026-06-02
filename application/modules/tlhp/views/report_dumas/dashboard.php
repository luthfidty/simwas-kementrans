<?php
$list_tahun = array(
	'ALL' => 'Pilih Semua',
	date('Y',strtotime('-1 years')) => date('Y',strtotime('-1 years')),
	date('Y') => date('Y'),
	date('Y',strtotime('+1 years')) => date('Y',strtotime('+1 years'))
);
$list_bulan = array(
	'ALL' => 'Pilih Semua',
	'01'  => 'Januari',
	'02'  => 'Februari',
	'03'  => 'Maret',
	'04'  => 'April',
	'05'  => 'Mei',
	'06'  => 'Juni',
	'07'  => 'Juli',
	'08'  => 'Agustus',
	'09'  => 'September',
	'10'  => 'Oktober',
	'11'  => 'November',
	'12'  => 'Desember',
);
?>
<style type="text/css">
	.td-valign {
		vertical-align: middle !important;
	}
	.fs28 {
		font-size: 28px;
	}
	.action-detail {
		cursor: pointer;
		color: green !important;
	}
	.sidebar_tlhp {
		width: 100% !important;
		max-width: -webkit-fill-available !important;
	}
</style>
<?php
$tkk_unit1_jumlah_all     = 0;
$tkk_unit1_jumlah_selesai = 0;
$tkk_unit1_jumlah_proses  = 0;
$tkk_unit1_jumlah_belumtl = 0;

$tkk_unit2_jumlah_all     = 0;
$tkk_unit2_jumlah_selesai = 0;
$tkk_unit2_jumlah_proses  = 0;
$tkk_unit2_jumlah_belumtl = 0;

$tkk_unit3_jumlah_all     = 0;
$tkk_unit3_jumlah_selesai = 0;
$tkk_unit3_jumlah_proses  = 0;
$tkk_unit3_jumlah_belumtl = 0;

$tkk_unit4_jumlah_all     = 0;
$tkk_unit4_jumlah_selesai = 0;
$tkk_unit4_jumlah_proses  = 0;
$tkk_unit4_jumlah_belumtl = 0;
foreach ($eselon as $row) 
{
	// Row 1
	$unit1_jumlah_all     = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "ALL", "ALL", "ALL"));
	$unit1_jumlah_selesai = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "ALL", "ALL", "2"));
	$unit1_jumlah_proses  = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "ALL", "ALL", "1"));
	$unit1_jumlah_belumtl = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "ALL", "ALL", "0"));

	// Row 2
	$unit2_jumlah_all     = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "DUMAS", "ALL", "ALL"));
	$unit2_jumlah_selesai = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "DUMAS", "ALL", "2"));
	$unit2_jumlah_proses  = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "DUMAS", "ALL", "1"));
	$unit2_jumlah_belumtl = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "DUMAS", "ALL", "0"));

	// Row 3
	$unit3_jumlah_all     = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 3, "ALL", "ALL"));
	$unit3_jumlah_selesai = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 3, "ALL", "2"));
	$unit3_jumlah_proses  = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 3, "ALL", "1"));
	$unit3_jumlah_belumtl = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 3, "ALL", "0"));

	// Row 4
	$unit4_jumlah_all     = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 4, "ALL", "ALL"));
	$unit4_jumlah_selesai = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 4, "ALL", "2"));
	$unit4_jumlah_proses  = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 4, "ALL", "1"));
	$unit4_jumlah_belumtl = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 4, "ALL", "0"));

	// Total
	$tkk_unit1_jumlah_all     += $unit1_jumlah_all;
	$tkk_unit1_jumlah_selesai += $unit1_jumlah_selesai;
	$tkk_unit1_jumlah_proses  += $unit1_jumlah_proses;
	$tkk_unit1_jumlah_belumtl += $unit1_jumlah_belumtl;

	$tkk_unit2_jumlah_all     += $unit2_jumlah_all;
	$tkk_unit2_jumlah_selesai += $unit2_jumlah_selesai;
	$tkk_unit2_jumlah_proses  += $unit2_jumlah_proses;
	$tkk_unit2_jumlah_belumtl += $unit2_jumlah_belumtl;

	$tkk_unit3_jumlah_all     += $unit3_jumlah_all;
	$tkk_unit3_jumlah_selesai += $unit3_jumlah_selesai;
	$tkk_unit3_jumlah_proses  += $unit3_jumlah_proses;
	$tkk_unit3_jumlah_belumtl += $unit3_jumlah_belumtl;

	$tkk_unit4_jumlah_all     += $unit4_jumlah_all;
	$tkk_unit4_jumlah_selesai += $unit4_jumlah_selesai;
	$tkk_unit4_jumlah_proses  += $unit4_jumlah_proses;
	$tkk_unit4_jumlah_belumtl += $unit4_jumlah_belumtl;
}
?>
<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-12">
				<div class="card">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-bullhorn"></i> <?=$toolbar_title?> <b class="fcorange">(<?=$eselon_user->nama?>)</b></h3>
						<div style="width:30%;float: right;">
							<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
							<div class="row">
								<div class="col-sm-4">
									<?= form_dropdown('tahun', $list_tahun, set_value('tahun', isset($default['tahun']) ? $default['tahun'] : $tahun), '', "id='tahun' class='form-control form-control-sm' style='width: 100%;'") ?>
								</div>
								<div class="col-sm-5">
									<?= form_dropdown('bulan', $list_bulan, set_value('bulan', isset($default['bulan']) ? $default['bulan'] : $bulan), '', "id='bulan' class='form-control form-control-sm' style='width: 100%;'") ?>
								</div>
								<div class="col-sm-3">
									<button class="btn btn-sm btn-default" type="submit" value="cari" name="cari" style="width:100%;">Cari</button>
								</div>
							</div>
							<?php echo form_close() ?>
						</div>
					</div>
					<div class="card-body" style="overflow:auto;">
						<div class="row">
							<div class="col-sm-12" style="text-align: -webkit-center;">
								<?php
								$sum_jumlah_all     = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $eselon_id, $satker_id, "DUMAS", "ALL", "ALL"));
								$sum_jumlah_selesai = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $eselon_id, $satker_id, "DUMAS", "ALL", "2"));
								$sum_jumlah_proses  = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $eselon_id, $satker_id, "DUMAS", "ALL", "1"));
								$sum_jumlah_belumtl = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $eselon_id, $satker_id, "DUMAS", "ALL", "0"));
								?>
								<table class="table table-sm table-bordered" style="width: 70%;">
									<thead>
										<tr class="ffRoboto fs14" align="center" valign="middle">
											<td class="td-valign fw800" width="25%">Total Dumas</td>
											<td class="td-valign fw800" width="25%">Selesai</td>
											<td class="td-valign fw800" width="25%">Dalam Proses</td>
											<td class="td-valign fw800" width="25%">Belum Ditindaklanjuti</td>
										</tr>
									</thead>
									<tbody>
										<tr>
											<td class="td-valign fw800 fs28" align="center" style="background:#b4c6e7;"><?=$sum_jumlah_all?></td>
											<td class="td-valign fw800 fs28" align="center" style="background:#70ad47;"><?=$sum_jumlah_selesai?></td>
											<td class="td-valign fw800 fs28" align="center" style="background:#ffff00;"><?=$sum_jumlah_proses?></td>
											<td class="td-valign fw800 fs28" align="center" style="background:#ff0000;"><?=$sum_jumlah_belumtl?></td>
										</tr>
									</tbody>
								</table>
							</div>

							<div class="col-sm-12 mt-4 mb-4">
								<center>
									<h5><b style="background: #6777ef;color: white;padding: 5px 10px;">Rekapitulasi Penanganan DUMAS Kementrans TA <?=date('Y')?></b></h5>
								</center>
							</div>

							<div class="col-sm-12" style="text-align: -webkit-center;">
								<table class="table table-sm table-bordered ffRoboto fs14 mb-0" id="datatable">
									<thead>
										<tr align="center" valign="middle" style="background:#ffd965;">
											<td class="td-valign fw800" width="1%">No</td>
											<td class="td-valign fw800">Satuan Kerja</td>
											<td class="td-valign fw800" width="20%">Jumlah</td>
											<td class="td-valign fw800" width="20%">Selesai</td>
											<td class="td-valign fw800" width="20%">Dalam Proses</td>
											<td class="td-valign fw800" width="20%">Belum Ditindaklanjuti</td>
										</tr>
										<tr class="fw800" style="background: aliceblue;">
											<td align="center">&nbsp;</td>
											<td class="td-valign">TOTAL KEMENTERIAN</td>
											<td class="td-valign" align="center"><?=$tkk_unit1_jumlah_all?></td>
											<td class="td-valign" align="center"><?=$tkk_unit1_jumlah_selesai?></td>
											<td class="td-valign" align="center"><?=$tkk_unit1_jumlah_proses?></td>
											<td class="td-valign" align="center"><?=$tkk_unit1_jumlah_belumtl?></td>
										</tr>
										<tr class="fw800" style="background: aliceblue;">
											<td align="center"></td>
											<td class="td-valign">Dumas</td>
											<td class="td-valign" align="center"><?=$tkk_unit2_jumlah_all?></td>
											<td class="td-valign" align="center"><?=$tkk_unit2_jumlah_selesai?></td>
											<td class="td-valign" align="center"><?=$tkk_unit2_jumlah_proses?></td>
											<td class="td-valign" align="center"><?=$tkk_unit2_jumlah_belumtl?></td>
										</tr>
										<tr class="fw800" style="background: aliceblue;">
											<td align="center"></td>
											<td class="td-valign">Permintaan Informasi</td>
											<td class="td-valign" align="center"><?=$tkk_unit3_jumlah_all?></td>
											<td class="td-valign" align="center"><?=$tkk_unit3_jumlah_selesai?></td>
											<td class="td-valign" align="center"><?=$tkk_unit3_jumlah_proses?></td>
											<td class="td-valign" align="center"><?=$tkk_unit3_jumlah_belumtl?></td>
										</tr>
										<tr class="fw800" style="background: aliceblue;">
											<td align="center"></td>
											<td class="td-valign">Aspirasi</td>
											<td class="td-valign" align="center"><?=$tkk_unit4_jumlah_all?></td>
											<td class="td-valign" align="center"><?=$tkk_unit4_jumlah_selesai?></td>
											<td class="td-valign" align="center"><?=$tkk_unit4_jumlah_proses?></td>
											<td class="td-valign" align="center"><?=$tkk_unit4_jumlah_belumtl?></td>
										</tr>
									</thead>
									<tbody>
										<?php
										$no = 1;
										foreach ($eselon as $row) 
										{
											// Row 1
											$unit1_jumlah_all     = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "ALL", "ALL", "ALL"));
											$unit1_jumlah_selesai = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "ALL", "ALL", "2"));
											$unit1_jumlah_proses  = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "ALL", "ALL", "1"));
											$unit1_jumlah_belumtl = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "ALL", "ALL", "0"));

											// Row 2
											$unit2_jumlah_all     = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "DUMAS", "ALL", "ALL"));
											$unit2_jumlah_selesai = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "DUMAS", "ALL", "2"));
											$unit2_jumlah_proses  = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "DUMAS", "ALL", "1"));
											$unit2_jumlah_belumtl = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, "DUMAS", "ALL", "0"));

											// Row 3
											$unit3_jumlah_all     = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 3, "ALL", "ALL"));
											$unit3_jumlah_selesai = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 3, "ALL", "2"));
											$unit3_jumlah_proses  = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 3, "ALL", "1"));
											$unit3_jumlah_belumtl = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 3, "ALL", "0"));

											// Row 4
											$unit4_jumlah_all     = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 4, "ALL", "ALL"));
											$unit4_jumlah_selesai = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 4, "ALL", "2"));
											$unit4_jumlah_proses  = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 4, "ALL", "1"));
											$unit4_jumlah_belumtl = COUNT($this->dumas_model->get_data_jumlah_aduan($tahun, $bulan, $row->id, $satker_id, 4, "ALL", "0"));
											?>
											<tr>
												<td align="center"><?=$no++?></td>
												<td class="td-valign"><b><?=$row->kode?></b></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-ALL-ALL-ALL"><?=$unit1_jumlah_all?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-ALL-ALL-2"><?=$unit1_jumlah_selesai?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-ALL-ALL-1"><?=$unit1_jumlah_proses?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-ALL-ALL-0"><?=$unit1_jumlah_belumtl?></a></td>
											</tr>
											<tr>
												<td align="center"></td>
												<td class="td-valign">Dumas</td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-DUMAS-ALL-ALL"><?=$unit2_jumlah_all?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-DUMAS-ALL-2"><?=$unit2_jumlah_selesai?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-DUMAS-ALL-1"><?=$unit2_jumlah_proses?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-DUMAS-ALL-0"><?=$unit2_jumlah_belumtl?></a></td>
											</tr>
											<tr>
												<td align="center"></td>
												<td class="td-valign">Permintaan Informasi</td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-3-ALL-ALL"><?=$unit3_jumlah_all?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-3-ALL-2"><?=$unit3_jumlah_selesai?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-3-ALL-1"><?=$unit3_jumlah_proses?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-3-ALL-0"><?=$unit3_jumlah_belumtl?></a></td>
											</tr>
											<tr>
												<td align="center"></td>
												<td class="td-valign">Aspirasi</td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-4-ALL-ALL"><?=$unit4_jumlah_all?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-4-ALL-2"><?=$unit4_jumlah_selesai?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-4-ALL-1"><?=$unit4_jumlah_proses?></a></td>
												<td class="td-valign" align="center"><a class="open-detail-aduan-sidebar action-detail" title="Rincian Data" id="<?=$tahun?>-<?=$bulan?>-<?=$row->id?>-<?=$satker_id?>-4-ALL-0"><?=$unit4_jumlah_belumtl?></a></td>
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

		$('.open-detail-aduan-sidebar').bind('click', function(e) {
			e.preventDefault();
			var ex                = $(this).attr("id").split("-");
			var tahun             = ex[0];
			var bulan             = ex[1];
			var eselon_id         = ex[2];
			var satker_id         = ex[3];
			var jenis_aduan_id    = ex[4];
			var kategori_aduan_id = ex[5];
			var status_aduan      = ex[6];
			$.ajax({
				url: '<?php echo site_url(); ?>tlhp/report_dumas/matriks_detail/'+btoa(tahun)+'/'+btoa(bulan)+'/'+btoa(eselon_id)+'/'+btoa(satker_id)+'/'+btoa(jenis_aduan_id)+'/'+btoa(kategori_aduan_id)+'/'+btoa(status_aduan),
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

		oTable = $("#datatable").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"responsive": false,
			"autoWidth": false,
			"fixedHeader": true,
			"pageLength": 100,
			"ordering": false,
			"info": false,
			"buttons": [
			'colvis',
			'copyHtml5',
			'csvHtml5',
			'excelHtml5',
			// 'pdfHtml5',
			// 'print'
			],
		});
	});
</script>