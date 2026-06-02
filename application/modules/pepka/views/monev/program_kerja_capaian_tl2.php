<section class="content">
	<div class="container-fluid">
		<div class="row">
			<div class="col-12">
				<div class="card border shadow-none ffRoboto">
					<div class="card-header">
						<h3 class="card-title"><i class="fa fa-filter"></i> Filter <?=$toolbar_title?></h3>
					</div>
					<div class="card-body">
						<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
						<div class="row">
							<div class="col-sm-4">
								<div class="form-group">
									<label>Unit Kerja</label>
									<?=form_dropdown('eselon_id',$list_unit_kerja,set_value('eselon_id',isset($default['eselon_id']) ? $default['eselon_id'] : $eselon_id),'', "id='eselon_id' class='form-control form-control-sm select2' style='width: 100%;'")?>
								</div>
							</div>
							<div class="col-sm-4">
								<div class="form-group">
									<label>LHP</label>
									<?= form_dropdown('eksternal_id', $list_lhp, set_value('eksternal_id', isset($default['eksternal_id']) ? $default['eksternal_id'] : $eksternal_id), '', "id='eksternal_id' class='form-control form-control-sm select2' style='width: 100%;' required") ?>
								</div>
							</div>
							<div class="col-sm-4">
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
<?php
if ($this->input->post('cari'))
{
	?>
	<section class="content">
		<div class="container-fluid">
			<div class="row">
				<div class="col-12">
					<div class="card border shadow-none">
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
											if ($nilai > 0)
											{
												$persentase = ($nilai / $param_nilai) * 100;
											}
											else
											{
												$persentase = 0;
											}
											?>
											<tr>
												<td align="center" class="fw800 middle-align"><?=$no++?>.</td>
												<td align="center" class="fw800 middle-align fcgreen"><?=$eselon?></td>
												<td align="right" class="middle-align"><?=rupiah($param_nilai)?></td>
												<td align="center" class="middle-align"><?=$target?></td>
												<td align="right" class="middle-align"><?=rupiah($param_nilai_persentase)?></td>
												<td align="center" class="middle-align"><?=round($persentase, 2)?>%</td>
												<td align="right" class="middle-align"><?=rupiah($nilai)?></td>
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
	});
</script>
