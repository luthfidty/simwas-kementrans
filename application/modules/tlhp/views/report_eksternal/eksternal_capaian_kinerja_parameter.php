<?php
$list_tahun = array(
	'' => 'Pilih Tahun',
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
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-xl">
		<div class="modal-content">
			<div class="modal-header bg-primary">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<div class="form-group row">
					<div class="col-lg-12 col-sm-12" style="overflow: auto;">
						<div class="card card-primary card-outline card-outline-tabs">
							<div class="card-header p-0 border-bottom-0">
								<ul class="nav nav-tabs" id="custom-tabs-three-tab" role="tablist">
									<li class="nav-item">
										<a class="nav-link active" id="custom-tabs-three-form-tab" data-toggle="pill" href="#custom-tabs-three-form" role="tab" aria-controls="custom-tabs-three-form" aria-selected="true">Form</a>
									</li>
									<li class="nav-item">
										<a class="nav-link" id="custom-tabs-three-parameter-tab" data-toggle="pill" href="#custom-tabs-three-parameter" role="tab" aria-controls="custom-tabs-three-parameter" aria-selected="false">Daftar Parameter</a>
									</li>
								</ul>
							</div>
							<div class="card-body">
								<div class="tab-content" id="custom-tabs-three-tabContent">
									<div class="tab-pane fade show active" id="custom-tabs-three-form" role="tabpanel" aria-labelledby="custom-tabs-three-form-tab">
										<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-tindaklanjut" '); ?>
										<div class="form-group row">
											<label class="col-sm-1 col-form-label">Tahun</label>
											<div class="col-sm-2">
												<?= form_dropdown('tahun_capaian', $list_tahun, set_value('tahun_capaian', isset($default['tahun_capaian']) ? $default['tahun_capaian'] : $detail->tahun_capaian), '', "id='tahun_capaian' class='form-control select2' style='width: 100%;' required") ?>
											</div>
										</div>
										<hr class="hr-dash">
										<div class="form-group row">
											<div class="col-sm-12">
												<table class="table table-bordered table-striped table-sm fs14" style="width:100%;">
													<thead class="fw800">
														<tr>
															<td width="1%" rowspan="2" align="center">No.</td>
															<td rowspan="2" align="center">Unit Kerja</td>
															<td colspan="2" align="center">Belum Sesuai</td>
															<td colspan="2" align="center">Belum Di Tindaklanjuti</td>
															<td colspan="2" align="center">Pesentase</td>
														</tr>
														<tr>
															<td align="center" width="5%">Jumlah</td>
															<td align="center">Nilai</td>
															<td align="center" width="5%">Jumlah</td>
															<td align="center">Nilai</td>
															<td align="center" width="5%">Sebelum</td>
															<td align="center" width="5%">Berjalan</td>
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
																if ($row->id != '') 
																{
																	$eselon_id = $row->id;
																}
																else
																{
																	$eselon_id = '0';
																}
																?>
																<tr>
																	<td align="center"><?=$no++?>.</td>
																	<td align="center">
																		<b class="fcgreen"><?php if (trim($row->kode) != '') {
																			echo $row->kode;
																		} else {
																			echo "BLANK";
																		} ?></b>
																		<input type="hidden" name="capaian_id[]" class="capaian_id" value="" id="capaian_id_<?=$eselon_id?>">
																		<input type="hidden" name="eselon_id[]" value="<?=$eselon_id?>">
																	</td>
																	<td><input type="text" class="form-control belum_sesuai_jumlah" name="belum_sesuai_jumlah[]" value="0" alt="integer" id="belum_sesuai_jumlah_<?=$eselon_id?>" required></td>
																	<td><input type="text" class="form-control belum_sesuai_nilai" name="belum_sesuai_nilai[]" value="0" alt="integer" id="belum_sesuai_nilai_<?=$eselon_id?>" required></td>
																	<td><input type="text" class="form-control belum_tl_jumlah" name="belum_tl_jumlah[]" value="0" alt="integer" id="belum_tl_jumlah_<?=$eselon_id?>" required></td>
																	<td><input type="text" class="form-control belum_tl_nilai" name="belum_tl_nilai[]" value="0" alt="integer" id="belum_tl_nilai_<?=$eselon_id?>" required></td>
																	<td><input type="text" class="form-control persentase_target" name="persentase_target[]" value="30" alt="integer" id="persentase_target_<?=$eselon_id?>" required></td>
																	<td><input type="text" class="form-control persentase_target2" name="persentase_target2[]" value="70" alt="integer" id="persentase_target2_<?=$eselon_id?>" required></td>
																</tr>
																<?php
															}
														}
														?>
													</tbody>
												</table>
											</div>
										</div>

										<div class="form-group row">
											<div class="col-lg-12">
												<button type="submit" class="btn btn-success" name="simpan_parameter" value="submit" style="width: 100%;">Simpan <i class="fa fa-check-circle"></i></button>
											</div>
										</div>
										<?php echo form_close()?>
									</div>
									<div class="tab-pane fade" id="custom-tabs-three-parameter" role="tabpanel" aria-labelledby="custom-tabs-three-parameter-tab">
										<!-- <table id="dtParameter" class="table table-bordered table-striped table-sm fs14" style="width:100%;">
											<thead class="fw800">
												<tr>
													<td width="1%" rowspan="2" align="center">No.</td>
													<td rowspan="2" align="center">Tahun</td>
													<td rowspan="2" align="center">Unit Kerja</td>
													<td colspan="2" align="center">Sesuai</td>
													<td colspan="2" align="center">Belum Sesuai</td>
													<td colspan="2" align="center">Belum TL</td>
													<td colspan="2" align="center">Tidak Dapat TL</td>
													<td colspan="2" align="center">Pesentase</td>
												</tr>
												<tr>
													<td align="center">Jumlah</td>
													<td align="center">Nilai</td>
													<td align="center">Jumlah</td>
													<td align="center">Nilai</td>
													<td align="center">Jumlah</td>
													<td align="center">Nilai</td>
													<td align="center">Jumlah</td>
													<td align="center">Nilai</td>
													<td align="center">Tahun Sebelum</td>
													<td align="center">Tahun Berjalan</td>
												</tr>
											</thead>
											<tbody>
												<?php
												$no = 1;
												foreach ($result as $row) 
												{
													?>
													<tr>
														<td align="center"><?=$no++?></td>
														<td align="center"><?=$row->tahun?></td>
														<td align="center">
															<?php if (trim($row->unit_kerja) != '') {
																echo $row->unit_kerja;
															} else {
																echo "BLANK";
															} ?>
														</td>
														<td align="center"><?=rupiah($row->sesuai_jumlah)?></td>
														<td align="right"><?=rupiah($row->sesuai_nilai)?></td>
														<td align="center"><?=rupiah($row->belum_sesuai_jumlah)?></td>
														<td align="right"><?=rupiah($row->belum_sesuai_nilai)?></td>
														<td align="center"><?=rupiah($row->belum_tl_jumlah)?></td>
														<td align="right"><?=rupiah($row->belum_tl_nilai)?></td>
														<td align="center"><?=rupiah($row->tidak_dapat_tl_jumlah)?></td>
														<td align="right"><?=rupiah($row->tidak_dapat_tl_nilai)?></td>
														<td align="center"><?=rupiah($row->persentase_target)?>%</td>
														<td align="center"><?=rupiah($row->persentase_target2)?>%</td>
													</tr>
													<?php
												}
												?>
											</tbody>
										</table> -->
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	function toRp(angka){
		var rev     = parseInt(angka, 10).toString().split('').reverse().join('');
		var rev2    = '';
		for(var i = 0; i < rev.length; i++){
			rev2  += rev[i];
			if((i + 1) % 3 === 0 && i !== (rev.length - 1)){
				rev2 += '.';
			}
		}
		return rev2.split('').reverse().join('');
	}

	$(document).ready(function(){
		$('#form_modal').modal('show');	

		$('.select2').select2();

		$('input[type="text"]').setMask();

		$("#dtParameter").dataTable({
			"dom": '<"dt-buttons"Bfli>rtp',
			"paging": false,
			"info": false,
			"responsive": false,
			"autoWidth": false,
			"ordering": false,
			"fixedHeader": false,
			"aaSorting": [],
			"buttons": [
			'colvis',
			// 'copyHtml5',
			// 'csvHtml5',
			// 'excelHtml5',
			// 'print'
			],
		});

		$('#tahun_capaian').on('change', function() {
			var tahun = $(this).val();
			$.ajax({
				type: "POST",
				url: "<?php echo site_url('/tlhp/report_eksternal/get_capaian_kinerja_parameter') ?>",
				dataType: "json",
				data: {
					tahun: tahun
				},
				success: function(data) {
					if (data.status == 'success') 
					{
						$.each(data.data, function(i, value) {
							$("#capaian_id_"+value.eselon_id).val(value.id);
							$("#belum_sesuai_jumlah_"+value.eselon_id).val(toRp(value.belum_sesuai_jumlah * 1));
							$("#belum_sesuai_nilai_"+value.eselon_id).val(toRp(value.belum_sesuai_nilai * 1));
							$("#belum_tl_jumlah_"+value.eselon_id).val(toRp(value.belum_tl_jumlah * 1));
							$("#belum_tl_nilai_"+value.eselon_id).val(toRp(value.belum_tl_nilai * 1));
							$("#persentase_target_"+value.eselon_id).val(toRp(value.persentase_target * 1));
							$("#persentase_target2_"+value.eselon_id).val(toRp(value.persentase_target2 * 1));
						});
					}
					else
					{
						$(".capaian_id").val('');
						$(".belum_sesuai_jumlah").val(0);
						$(".belum_sesuai_nilai").val(0);
						$(".belum_tl_jumlah").val(0);
						$(".belum_tl_nilai").val(0);
						$(".persentase_target").val(0);
						$(".persentase_target2").val(0);
					}
				},
			});
		});
	});
</script>