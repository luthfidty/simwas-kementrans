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
	<div class="modal-dialog modal-md">
		<div class="modal-content">
			<div class="modal-header bg-primary">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body">
				<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" id="form-tindaklanjut" '); ?>
				<div class="form-group row">
					<label class="col-sm-3 col-form-label">Tahun</label>
					<div class="col-sm-9">
						<?= form_dropdown('tahun_capaian', $list_tahun, set_value('tahun_capaian', isset($default['tahun_capaian']) ? $default['tahun_capaian'] : $detail->tahun_capaian), '', "id='tahun_capaian' class='form-control select2' style='width: 100%;' required") ?>
					</div>
				</div>
				<hr class="hr-dash">
				<div class="form-group row">
					<div class="col-sm-12">
						<table class="table table-bordered table-striped table-sm fs14" style="width:100%;">
							<thead class="fw800">
								<tr>
									<td width="1%" align="center">No.</td>
									<td align="center">Unit Kerja</td>
									<td align="center">Nilai Realisasi Anggaran</td>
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
											<td><input type="number" class="form-control realisasi_anggaran" name="realisasi_anggaran[]" value="0" id="realisasi_anggaran_<?=$eselon_id?>" required></td>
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
				url: "<?php echo site_url('/tlhp/report_eksternal/get_capaian_1persen_parameter') ?>",
				dataType: "json",
				data: {
					tahun: tahun
				},
				success: function(data) {
					if (data.status == 'success') 
					{
						$.each(data.data, function(i, value) {
							$("#capaian_id_"+value.eselon_id).val(value.id);
							$("#realisasi_anggaran_"+value.eselon_id).val(value.realisasi_anggaran * 1);
						});
					}
					else
					{
						$(".capaian_id").val('');
						$(".realisasi_anggaran").val(0);
					}
				},
			});
		});
	});
</script>