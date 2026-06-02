<style type="text/css">
	.btn-secondary:not(:disabled):not(.disabled).active, .btn-secondary:not(:disabled):not(.disabled):active, .show>.btn-secondary.dropdown-toggle {
		color: #fff;
		background-color: #001f3f;
		border-color: #001f3f;
	}

	.btn-secondary {
		color: #fff;
		background-color: #c5c5c5;
		color: #001f3f;
		border-color: #ababab;
		border-radius: 5px !important;
		box-shadow: none;
	}

	.btn-group, .btn-group-vertical {
		position: relative;
		display: -ms-inline-flexbox;
		display: grid;
		vertical-align: middle;
	}
</style>
<div class="modal fade" id="form_modal">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header bg-navy">
				<h5 class="modal-title"><i class="fa fa-angle-double-right"></i> <?=$toolbar_title?></h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<?php echo form_open($this->uri->uri_string(), 'class="form-horizontal form-validation" '); ?>
			<div class="modal-body">
				<div class="row">
					<div class="col-sm-12">
						<div class="form-group row">
							<div class="col-12">
								<center>
									<h6><i class="fa fa-tasks mr-1" style="color: green;"></i> Penetapan Status TL Final</h6>
									<hr style="border-top: 1px dashed #c1c1c1" class="mt-0 mb-0">
								</center>
							</div>
						</div>
						<div class="form-group row">
							<div class="col-sm-12">
								<div class="btn-group btn-group-toggle" data-toggle="buttons">
									<?php
									foreach ($tindaklanjut_detail as $row) 
									{
										?>
										<label class="btn btn-secondary action-status" id="options-<?=$row->id?>" style="margin: 5px;">
											<input type="radio" name="options" autocomplete="off" checked=""> <?=$row->unit?>
										</label>
										<input type="hidden" id="status-<?=$row->id?>" value="<?=$row->status?>">
										<input type="hidden" id="sesuai-<?=$row->id?>" value="<?=$row->sesuai * 1?>">
										<input type="hidden" id="belumsesuai-<?=$row->id?>" value="<?=$row->belum_sesuai * 1?>">
										<input type="hidden" id="belumtl-<?=$row->id?>" value="<?=$row->belum_tl * 1?>">
										<input type="hidden" id="tidakdapattl-<?=$row->id?>" value="<?=$row->tidak_dapat_tl * 1?>">
										<?php
									}
									?>
								</div>
							</div>
						</div>
						<hr style="border-top: 1px dashed #c1c1c1;margin-top: -7px;">
						<div id="penetapan_status" style="display: none;">
							<div class="col-sm-12">
								<div class="row">
									<div class="col-sm-6">
										<table class="table table-bordered table-sm" style="font-size: 14px;">
											<tr>
												<td width="35%">Penetapan Status</td>
												<td width="1%">:</td>
												<td><span id="status_final"></span></td>
											</tr>
											<tr>
												<td>Nilai Sesuai</td>
												<td width="1%">:</td>
												<td style="color: green;font-weight: 800;"><span id="nilai_sesuai"></span></td>
											</tr>
											<tr>
												<td>Nilai Belum Sesuai</td>
												<td width="1%">:</td>
												<td style="color: orange;font-weight: 800;"><span id="nilai_belum_sesuai"></span></td>
											</tr>
											<tr>
												<td>Nilai Belum TL</td>
												<td width="1%">:</td>
												<td style="color: gray;font-weight: 800;"><span id="nilai_belum_tl"></span></td>
											</tr>
											<tr>
												<td>Nilai Tidak Dapat TL</td>
												<td width="1%">:</td>
												<td style="color: red;font-weight: 800;"><span id="nilai_tidak_dapat_tl"></span></td>
											</tr>
										</table>
									</div>
									<div class="col-sm-6">
										<div class="form-group row">
											<label class="col-sm-5 col-form-label">Tanggal Closing</label>
											<div class="col-sm-7">
												<div class="input-group date" id="tanggal_closing" data-target-input="nearest">
													<input type="text" value="<?=date('Y-m-d')?>" name="tanggal" class="form-control datetimepicker-input" data-target="#tanggal_closing" />
													<div class="input-group-append" data-target="#tanggal_closing" data-toggle="datetimepicker">
														<div class="input-group-text"><i class="fa fa-calendar-alt"></i></div>
													</div>
												</div>
											</div>
										</div>
										<hr style="border-top: 1px dashed #c1c1c1;">
										<div class="form-group row">
											<label class="col-sm-5 col-form-label">Keterangan</label>
											<div class="col-sm-7">
												<textarea name="keterangan" class="form-control" placeholder="Keterangan"></textarea>
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="modal-footer justify-content-between">
				<input type="hidden" name="rekomendasi_id" value="<?=$rekomendasi_id?>">
				<input type="hidden" name="tindaklanjut_id" value="<?=$tindaklanjut_id?>">
				<input type="hidden" id="status" name="status" value="" required>
				<input type="hidden" id="sesuai" name="sesuai" value="" required>
				<input type="hidden" id="belum_sesuai" name="belum_sesuai" value="" required>
				<input type="hidden" id="belum_tl" name="belum_tl" value="" required>
				<input type="hidden" id="tidak_dapat_tl" name="tidak_dapat_tl" value="" required>
				<div class="col-lg-12">
					<div class="form-group row">
						<div class="col-sm-6">
							<button type="button" class="btn btn-default" data-dismiss="modal" style="width: 100%;">Close</button>
						</div>
						<div class="col-lg-6">
							<button type="submit" onclick="return confirm('Apakah anda yakin data sudah benar?')" class="btn btn-success" name="submit" value="submit" style="width: 100%;">Closing Tindak Lanjut <i class="fa fa-check"></i></button>
						</div>
					</div>
				</div>
			</div>
			<?php echo form_close()?>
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

		$('.action-status').bind('click', function(e) {
			$('#penetapan_status').show();
			var currentId    		 = $(this).attr('id');
			var res          		 = currentId.substr(8, currentId.length);
			var status_final 		 = $('#status-'+res).val();
			var nilai_sesuai 		 = $('#sesuai-'+res).val();
			var nilai_belum_sesuai   = $('#belumsesuai-'+res).val();
			var nilai_belum_tl 		 = $('#belumtl-'+res).val();
			var nilai_tidak_dapat_tl = $('#tidakdapattl-'+res).val();
			if (status_final == 1) 
			{
				status_final_show = '<span class="badge" style="background:green;color:white;font-weight:800;">Sesuai</span>';
			} 
			else if (status_final == 2) 
			{
				status_final_show = '<span class="badge" style="background:orange;color:black;font-weight:800;">Belum Sesuai</span>';
			}
			else if (status_final == 3) 
			{
				status_final_show = '<span class="badge" style="background:gray;color:black;font-weight:800;">Belum Di Tindaklanjuti</span>';
			}
			else if (status_final == 4) 
			{
				status_final_show = '<span class="badge" style="background:red;color:white;font-weight:800;">Tidak Dapat Di Tindaklanjuti</span>';
			}
			$("#status_final").html(status_final_show);
			$("#nilai_sesuai").html(toRp(nilai_sesuai));
			$("#nilai_belum_sesuai").html(toRp(nilai_belum_sesuai));
			$("#nilai_belum_tl").html(toRp(nilai_belum_tl));
			$("#nilai_tidak_dapat_tl").html(toRp(nilai_tidak_dapat_tl));

			$("#status").val(status_final);
			$("#sesuai").val(nilai_sesuai);
			$("#belum_sesuai").val(nilai_belum_sesuai);
			$("#belum_tl").val(nilai_belum_tl);
			$("#tidak_dapat_tl").val(nilai_tidak_dapat_tl);
		});

		$('#tanggal_closing').datetimepicker({
			format: 'Y-MM-DD'
		});
	});
</script>